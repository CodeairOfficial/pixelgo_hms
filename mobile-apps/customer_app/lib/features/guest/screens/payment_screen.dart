import 'dart:io';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:url_launcher/url_launcher.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import 'package:shared_core/core/services/razorpay_service.dart';
import 'package:go_router/go_router.dart';

class PaymentScreen extends StatefulWidget {
  final Map<String, dynamic> bookingData;
  final String bookingId;
  
  const PaymentScreen({super.key, required this.bookingData, required this.bookingId});

  @override
  State<PaymentScreen> createState() => _PaymentScreenState();
}

class _PaymentScreenState extends State<PaymentScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  bool _isProcessing = false;
  List<dynamic> _methods = [];
  List<dynamic> _vendorGateways = [];
  String _upiId = '';
  String _upiName = '';
  String _upiUri = '';
  String _upiQrUrl = '';
  String _upiMessage = '';
  final TextEditingController _utrController = TextEditingController();
  String? _selectedMethod;
  bool _isVendorMethod = false;
  File? _paymentProof;

  // S4-33: the amount to pay. The route usually carries totalAmount, but
  // a deep-linked /guest/payment/:id has none — derive it from the
  // booking the methods endpoint returns (due_amount, else total_amount)
  // instead of submitting with a null/zero amount.
  double? _resolvedAmount;

  double? get _amount {
    if (_resolvedAmount != null) return _resolvedAmount;
    final raw = widget.bookingData['totalAmount'];
    final parsed = raw is num ? raw.toDouble() : double.tryParse(raw?.toString() ?? '');
    return parsed != null && parsed > 0 ? parsed : null;
  }

  @override
  void initState() {
    super.initState();
    _fetchMethods();
  }

  @override
  void dispose() {
    _utrController.dispose();
    super.dispose();
  }

  Future<void> _fetchMethods() async {
    try {
      final res = await _api.get('/payment/methods/${widget.bookingId}');
      if (res != null) {
        final booking = res['booking'] is Map ? Map<String, dynamic>.from(res['booking']) : <String, dynamic>{};
        final due = (booking['due_amount'] as num?)?.toDouble();
        final total = (booking['total_amount'] as num?)?.toDouble();
        setState(() {
          _methods = res['methods'] ?? [];
          _vendorGateways = res['vendor_gateways'] ?? [];
          // Prefer the caller's amount; fall back to the server booking.
          final caller = widget.bookingData['totalAmount'];
          final callerAmount = caller is num
              ? caller.toDouble()
              : double.tryParse(caller?.toString() ?? '');
          _resolvedAmount = (callerAmount != null && callerAmount > 0)
              ? callerAmount
              : ((due != null && due > 0) ? due : total);
          // Phase 1 defect (f): the server returns the outlet UPI id
          // as its own top-level field. Never read credentials (the
          // server never sends them); never launch with an empty payee.
          _upiId = (res['upi_id'] ?? '').toString();
          _upiName = (res['upi_name'] ?? '').toString();
          // Phase 3: server-built UPI intent (carries the booking
          // reference tr=BOOK{id}) and dynamic QR for this booking.
          _upiUri = (res['upi_uri'] ?? '').toString();
          _upiQrUrl = (res['upi_qr_url'] ?? '').toString();
          _upiMessage = (res['upi_message'] ?? '').toString();
          _loading = false;
        });
      }
    } catch (e) {
      setState(() => _loading = false);
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _pickImage() async {
    final picker = ImagePicker();
    final pickedFile = await picker.pickImage(source: ImageSource.gallery);
    if (pickedFile != null) {
      setState(() {
        _paymentProof = File(pickedFile.path);
      });
    }
  }

  Future<void> _launchUPI(String upiId, String merchantName, String amount) async {
    if (upiId.trim().isEmpty) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(_upiMessage.isNotEmpty ? _upiMessage : 'UPI ID is not available for this booking. Please pay by Razorpay or ask the hotel.')),
        );
      }
      return;
    }
    // Phase 3: prefer the server-built intent, which carries the
    // booking reference; fall back to a local intent without one.
    final uri = _upiUri.isNotEmpty
        ? Uri.parse(_upiUri)
        : Uri.parse('upi://pay?pa=$upiId&pn=$merchantName&am=$amount&cu=INR');
    if (await canLaunchUrl(uri)) {
      await launchUrl(uri);
    } else {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('No UPI app found on device')));
    }
  }

  bool get _isRazorpaySelected =>
      (_selectedMethod?.toLowerCase() ?? '') == 'razorpay';

  Future<void> _submitPayment() async {
    if (_selectedMethod == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(AppStrings.t(context, 'pay.select_method'))),
      );
      return;
    }
    final amount = _amount;
    if (amount == null || amount <= 0) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('No amount is due for this booking, or it could not be loaded. Please check My Bookings.')),
      );
      return;
    }

    if (_isRazorpaySelected) {
      await _payWithRazorpayNative();
      return;
    }

    setState(() => _isProcessing = true);

    try {
      Map<String, String> body = {
        'amount': _amount!.toStringAsFixed(2),
        'method_code': _selectedMethod!,
        'currency': 'INR', // Example
        'booking_id': widget.bookingId,
        'is_vendor_gateway': _isVendorMethod ? '1' : '0',
      };
      // Phase 3: UTR from the guest, checked server side (format +
      // duplicate). Empty stays allowed: the screenshot is evidence
      // too, and vendor approval still decides.
      final utr = _utrController.text.trim();
      if (_isVendorMethod && utr.isNotEmpty) {
        body['transaction_id'] = utr;
      }

      final response = _paymentProof != null
          ? await _api.multipartPost('/payment/insert', 'payment_proof', _paymentProof!, additionalFields: body)
          : await _api.post('/payment/insert', body);

      setState(() => _isProcessing = false);

      final redirectUrl = response is Map ? response['redirect_url']?.toString() : null;
      if (redirectUrl != null && redirectUrl.isNotEmpty) {
        final uri = Uri.tryParse(redirectUrl);
        if (uri != null && await canLaunchUrl(uri)) {
          await launchUrl(uri, mode: LaunchMode.externalApplication);
        }
      }

      if (!mounted) return;
      showDialog(
        context: context,
        barrierDismissible: false,
        builder: (ctx) => AlertDialog(
          title: Text(AppStrings.t(context, 'pay.submitted_title')),
          content: Text(AppStrings.t(context, 'pay.submitted_body')),
          actions: [
            TextButton(
              onPressed: () {
                context.go('/discover');
              },
              child: Text(AppStrings.t(context, 'common.back_home')),
            )
          ],
        ),
      );
    } catch (e) {
      setState(() => _isProcessing = false);
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  /// Razorpay native sheet path: create an order via the split-aware backend
  /// endpoint, open the checkout, then POST the signature back to verify.
  Future<void> _payWithRazorpayNative() async {
    final amount = _amount;
    if (amount == null || amount <= 0) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('No amount is due for this booking, or it could not be loaded. Please check My Bookings.')),
      );
      return;
    }

    setState(() => _isProcessing = true);
    Map<String, dynamic>? rp;
    try {
      final res = await _api.post('/payment/razorpay/init/${widget.bookingId}', {
        'amount': amount,
      });
      rp = res['razorpay'] != null
          ? Map<String, dynamic>.from(res['razorpay'])
          : null;
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Razorpay init failed: $e')),
        );
      }
      if (mounted) setState(() => _isProcessing = false);
      return;
    }

    if (!mounted) return;
    setState(() => _isProcessing = false);

    if (rp == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Razorpay init returned no payload.')),
      );
      return;
    }

    final guestName = (widget.bookingData['guestName'] ??
            widget.bookingData['guest_name'] ??
            '')
        .toString();
    final guestPhone = (widget.bookingData['guestPhone'] ??
            widget.bookingData['guest_phone'] ??
            '')
        .toString();
    final guestEmail = (widget.bookingData['guestEmail'] ??
            widget.bookingData['guest_email'] ??
            '')
        .toString();

    // Phase 5: when the booking charges through the vendor's OWN
    // gateway, the vendor is the merchant of record — show the vendor
    // business name on the checkout sheet, not the guest name.
    final merchantName = rp['merchant_name']?.toString() ?? '';
    final result = await RazorpayService.launchOnce(
      key: rp['key']?.toString() ?? '',
      orderId: rp['order_id']?.toString() ?? '',
      amountInPaise: (rp['amount_paise'] is int)
          ? rp['amount_paise'] as int
          : int.tryParse(rp['amount_paise']?.toString() ?? '') ??
              ((amount * 100).toInt()),
      currency: rp['currency']?.toString() ?? 'INR',
      name: merchantName.isNotEmpty
          ? merchantName
          : (guestName.isNotEmpty ? guestName : 'Hotel Booking'),
      description: rp['description']?.toString() ?? 'Booking payment',
      contact: guestPhone,
      email: guestEmail,
      notes: {
        'booking_id': widget.bookingId,
      },
    );

    if (!mounted) return;

    switch (result.status) {
      case RazorpayResultStatus.success:
        setState(() => _isProcessing = true);
        try {
          await _api.post('/payment/razorpay/verify/${widget.bookingId}', {
            'razorpay_order_id': result.orderId,
            'razorpay_payment_id': result.paymentId,
            'razorpay_signature': result.signature,
            'amount': amount,
          });
          if (!mounted) return;
          showDialog(
            context: context,
            barrierDismissible: false,
            builder: (ctx) => AlertDialog(
              title: Text(AppStrings.t(context, 'pay.success_title')),
              content: Text(AppStrings.t(context, 'pay.success_body')),
              actions: [
                TextButton(
                  onPressed: () => context.go('/discover'),
                  child: Text(AppStrings.t(context, 'common.back_home')),
                ),
              ],
            ),
          );
        } catch (e) {
          if (mounted) {
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(content: Text('Verification failed: $e')),
            );
          }
        } finally {
          if (mounted) setState(() => _isProcessing = false);
        }
        break;
      case RazorpayResultStatus.failure:
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(
              'Payment failed: ${result.errorMessage ?? "cancelled by user"}',
            ),
            backgroundColor: Colors.red,
          ),
        );
        break;
      case RazorpayResultStatus.externalWallet:
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('External wallet selected: ${result.walletName ?? ""}'),
          ),
        );
        break;
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return const Scaffold(body: Center(child: CircularProgressIndicator()));
    }

    return Scaffold(
      appBar: AppBar(title: Text(AppStrings.t(context, 'pay.complete_payment'))),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
                _amount != null
                    ? '${AppStrings.t(context, 'pay.amount_due')}: ₹${_amount!.toStringAsFixed(0)}'
                    : '${AppStrings.t(context, 'pay.amount_due')}: —',
                style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 24),
            Text(AppStrings.t(context, 'pay.vendor_gateways'),
                style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            ..._vendorGateways.map((gw) {
              final gwName = gw['gateway_name'];
              final isUpiOrBank = gwName == 'upi' || gwName == 'bank_transfer';
              return Card(
                color: _selectedMethod == gwName ? Colors.blue.shade50 : null,
                child: ListTile(
                  title: Text(gwName.toString().toUpperCase()),
                  subtitle: Text(isUpiOrBank ? 'Manual Verification Required' : 'Instant Checkout'),
                  leading: Radio<String>(
                    value: gwName,
                    groupValue: _selectedMethod,
                    onChanged: (val) {
                      setState(() {
                        _selectedMethod = val;
                        _isVendorMethod = true;
                      });
                    },
                  ),
                  trailing: gwName == 'upi' && _selectedMethod == gwName
                      ? TextButton(
                          onPressed: _amount == null ? null : () => _launchUPI(_upiId, _upiName, _amount!.toStringAsFixed(2)),
                          child: const Text('Pay via App'),
                        )
                      : null,
                ),
              );
            }),
            
            const SizedBox(height: 24),
            Text(AppStrings.t(context, 'pay.other_gateways'),
                style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            ..._methods.map((gw) {
              return Card(
                color: _selectedMethod == gw['method_code'].toString() ? Colors.blue.shade50 : null,
                child: ListTile(
                  title: Text(gw['name']),
                  leading: Radio<String>(
                    value: gw['method_code'].toString(),
                    groupValue: _selectedMethod,
                    onChanged: (val) {
                      setState(() {
                        _selectedMethod = val;
                        _isVendorMethod = false;
                      });
                    },
                  ),
                ),
              );
            }),

            if (_isVendorMethod && (_selectedMethod == 'upi' || _selectedMethod == 'bank_transfer')) ...[
              const SizedBox(height: 24),
              Text(AppStrings.t(context, 'pay.proof_title'),
                  style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
              const SizedBox(height: 8),
              InkWell(
                onTap: _pickImage,
                child: Container(
                  height: 150,
                  width: double.infinity,
                  decoration: BoxDecoration(
                    border: Border.all(color: Colors.grey),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: _paymentProof != null
                      ? Image.file(_paymentProof!, fit: BoxFit.cover)
                      : Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            const Icon(Icons.upload_file, size: 48, color: Colors.grey),
                            Text(AppStrings.t(context, 'pay.proof_pick')),
                          ],
                        ),
                ),
              ),
              // Phase 3: dynamic QR for this booking, and the UTR
              // field. The QR carries the booking reference.
              if (_selectedMethod == 'upi' && _upiQrUrl.isNotEmpty) ...[
                const SizedBox(height: 16),
                Center(child: Image.network(_upiQrUrl, width: 200, height: 200)),
              ],
              if (_selectedMethod == 'upi' && _upiQrUrl.isEmpty && _upiMessage.isNotEmpty) ...[
                const SizedBox(height: 8),
                Text(_upiMessage),
              ],
              const SizedBox(height: 16),
              TextField(
                controller: _utrController,
                keyboardType: _selectedMethod == 'upi' ? TextInputType.number : TextInputType.text,
                maxLength: _selectedMethod == 'upi' ? 12 : 22,
                decoration: InputDecoration(
                  labelText: 'UTR / transaction reference',
                  hintText: _selectedMethod == 'upi'
                      ? '12 digit UTR from your UPI app'
                      : 'Bank transaction reference',
                  border: const OutlineInputBorder(),
                ),
              ),
            ],

            const SizedBox(height: 32),
            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: (_isProcessing || _amount == null || _amount! <= 0) ? null : _submitPayment,
                child: _isProcessing
                    ? const CircularProgressIndicator(color: Colors.white)
                    : Text(AppStrings.t(context, 'pay.submit')),
              ),
            )
          ],
        ),
      ),
    );
  }
}
