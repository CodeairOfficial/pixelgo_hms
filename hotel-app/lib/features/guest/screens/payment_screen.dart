import 'dart:io';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:url_launcher/url_launcher.dart';
import 'package:go_router/go_router.dart';
import '../../../core/api/api_client.dart';
import '../../../core/config/app_config.dart';

class PaymentScreen extends StatefulWidget {
  final int bookingId;
  const PaymentScreen({super.key, required this.bookingId});

  @override
  State<PaymentScreen> createState() => _PaymentScreenState();
}

class _PaymentScreenState extends State<PaymentScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  bool _isProcessing = false;

  Map<String, dynamic> _booking = {};
  List<dynamic> _methods = [];
  List<dynamic> _vendorGateways = [];
  String? _imagePath;

  String? _selectedMethod;
  String? _selectedCurrency;
  bool _isVendorMethod = false;
  File? _paymentProof;
  final _amountCtrl = TextEditingController();
  final _transactionIdCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetchMethods();
  }

  @override
  void dispose() {
    _amountCtrl.dispose();
    _transactionIdCtrl.dispose();
    super.dispose();
  }

  Future<void> _fetchMethods() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final res = await _api.getRaw('/api/payment/methods/${widget.bookingId}');
      if (!mounted) return;
      setState(() {
        _booking = res is Map && res['booking'] is Map ? Map<String, dynamic>.from(res['booking']) : {};
        _methods = res is Map && res['methods'] is List ? res['methods'] : [];
        _vendorGateways = res is Map && res['vendor_gateways'] is List ? res['vendor_gateways'] : [];
        _imagePath = res is Map ? res['image_path']?.toString() : null;
        _amountCtrl.text = (_booking['due_amount'] ?? '0').toString();
        _loading = false;
      });
    } catch (e) {
      if (mounted) {
        setState(() {
          _loading = false;
          _error = e.toString().replaceFirst('Exception: ', '');
        });
      }
    }
  }

  Future<void> _pickImage() async {
    final picker = ImagePicker();
    final pickedFile = await picker.pickImage(source: ImageSource.gallery, imageQuality: 85);
    if (pickedFile != null) {
      setState(() => _paymentProof = File(pickedFile.path));
    }
  }

  Future<void> _launchUPI(String upiId, String merchantName, String amount) async {
    final uri = Uri.parse('upi://pay?pa=$upiId&pn=$merchantName&am=$amount&cu=INR');
    if (await canLaunchUrl(uri)) {
      await launchUrl(uri);
    } else {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('No UPI app found on device')),
        );
      }
    }
  }

  Future<void> _submitPayment() async {
    if (_selectedMethod == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Please select a payment method')),
      );
      return;
    }
    final amount = num.tryParse(_amountCtrl.text.trim()) ?? 0;
    if (amount <= 0) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Enter a valid amount')),
      );
      return;
    }

    setState(() => _isProcessing = true);

    final fields = <String, String>{
      'amount': amount.toString(),
      'method_code': _selectedMethod!,
      'currency': _selectedCurrency ?? 'INR',
      'booking_id': widget.bookingId.toString(),
      'is_vendor_gateway': _isVendorMethod ? '1' : '0',
      if (_transactionIdCtrl.text.trim().isNotEmpty) 'transaction_id': _transactionIdCtrl.text.trim(),
    };

    try {
      final response = _paymentProof != null
          ? await _api.multipartPostRaw('/api/payment/insert', 'payment_proof', _paymentProof!, additionalFields: fields)
          : await _api.postRaw('/api/payment/insert', fields);

      if (!mounted) return;
      setState(() => _isProcessing = false);

      final redirectUrl = response is Map ? response['redirect_url']?.toString() : null;
      if (redirectUrl != null && redirectUrl.isNotEmpty) {
        await _openGatewayUrl(redirectUrl);
      } else {
        _showSuccessDialog();
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isProcessing = false);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString().replaceFirst('Exception: ', ''))),
        );
      }
    }
  }

  Future<void> _openGatewayUrl(String url) async {
    final uri = Uri.tryParse(url);
    if (uri != null && await canLaunchUrl(uri)) {
      await launchUrl(uri, mode: LaunchMode.externalApplication);
    }
    _showSuccessDialog();
  }

  void _showSuccessDialog() {
    showDialog(
      context: context,
      barrierDismissible: false,
      builder: (ctx) => AlertDialog(
        icon: const Icon(Icons.check_circle, color: Colors.green, size: 48),
        title: const Text('Payment Submitted'),
        content: const Text('Your payment has been recorded. For manual payments, it is pending vendor approval.'),
        actions: [
          TextButton(
            onPressed: () {
              Navigator.pop(ctx);
              context.go('/guest/bookings');
            },
            child: const Text('View Bookings'),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return const Scaffold(body: Center(child: CircularProgressIndicator()));
    }
    if (_error != null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Payment')),
        body: Center(
          child: Padding(
            padding: const EdgeInsets.all(24),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                const Icon(Icons.error_outline, color: Colors.red, size: 48),
                const SizedBox(height: 12),
                Text(_error!, textAlign: TextAlign.center),
                const SizedBox(height: 12),
                ElevatedButton(onPressed: _fetchMethods, child: const Text('Retry')),
              ],
            ),
          ),
        ),
      );
    }

    final dueAmount = _booking['due_amount'] ?? 0;
    final totalAmount = _booking['total_amount'] ?? 0;

    return Scaffold(
      appBar: AppBar(title: const Text('Complete Payment')),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Card(
              color: Colors.blue.shade50,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text('Booking #${widget.bookingId}',
                        style: const TextStyle(fontSize: 12, color: Colors.grey)),
                    const SizedBox(height: 4),
                    Text('Total: $totalAmount',
                        style: const TextStyle(fontSize: 14, color: Colors.black87)),
                    Text('Due: $dueAmount',
                        style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold, color: Colors.blue)),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 16),
            TextField(
              controller: _amountCtrl,
              keyboardType: const TextInputType.numberWithOptions(decimal: true),
              decoration: const InputDecoration(
                labelText: 'Amount to pay',
                border: OutlineInputBorder(),
                prefixIcon: Icon(Icons.payments),
              ),
            ),
            if (_vendorGateways.isNotEmpty) ...[
              const SizedBox(height: 20),
              const Text('Vendor Direct Payment',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
              const SizedBox(height: 8),
              ..._vendorGateways.map((gw) {
                final gwMap = gw is Map ? gw : {};
                final gwName = gwMap['gateway_name']?.toString() ?? '';
                final isManual = gwName == 'upi' || gwName == 'bank_transfer';
                final isSelected = _selectedMethod == gwName && _isVendorMethod;
                final creds = gwMap['credentials'] is Map ? gwMap['credentials'] as Map : {};
                return Card(
                  color: isSelected ? Colors.blue.shade50 : null,
                  child: Column(
                    children: [
                      ListTile(
                        title: Text(gwName.toUpperCase()),
                        subtitle: Text(isManual ? 'Manual verification required' : 'Instant checkout'),
                        leading: Radio<String>(
                          value: gwName,
                          groupValue: _isVendorMethod ? _selectedMethod : null,
                          onChanged: (val) => setState(() {
                            _selectedMethod = val;
                            _isVendorMethod = true;
                            _selectedCurrency = 'INR';
                          }),
                        ),
                      ),
                      if (isSelected && gwName == 'upi' && creds['upi_id'] != null)
                        Padding(
                          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                          child: SizedBox(
                            width: double.infinity,
                            child: OutlinedButton.icon(
                              icon: const Icon(Icons.open_in_new),
                              label: const Text('Open UPI app'),
                              onPressed: () => _launchUPI(
                                creds['upi_id'].toString(),
                                creds['merchant_name']?.toString() ?? 'Hotel',
                                _amountCtrl.text.trim(),
                              ),
                            ),
                          ),
                        ),
                    ],
                  ),
                );
              }),
            ],
            if (_methods.isNotEmpty) ...[
              const SizedBox(height: 20),
              const Text('Online Gateways',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
              const SizedBox(height: 8),
              ..._methods.map((gw) {
                final gwMap = gw is Map ? gw : {};
                final code = gwMap['method_code']?.toString() ?? '';
                final currency = gwMap['currency']?.toString() ?? 'INR';
                final isSelected = _selectedMethod == code && !_isVendorMethod && _selectedCurrency == currency;
                final logo = gwMap['method'] is Map ? gwMap['method']['image']?.toString() : null;
                return Card(
                  color: isSelected ? Colors.blue.shade50 : null,
                  child: ListTile(
                    title: Text(gwMap['name']?.toString() ?? code),
                    subtitle: Text('$currency · min ${gwMap['min_amount'] ?? '?'} / max ${gwMap['max_amount'] ?? '?'}'),
                    leading: Radio<String>(
                      value: '$code|$currency',
                      groupValue: !_isVendorMethod ? '${_selectedMethod ?? ''}|${_selectedCurrency ?? ''}' : null,
                      onChanged: (val) => setState(() {
                        _selectedMethod = code;
                        _selectedCurrency = currency;
                        _isVendorMethod = false;
                      }),
                    ),
                    trailing: (logo != null && logo.isNotEmpty && _imagePath != null)
                        ? SizedBox(
                            width: 40, height: 40,
                            child: Image.network('${AppConfig.baseDomain}/$_imagePath/$logo',
                                errorBuilder: (_, __, ___) => const SizedBox.shrink()),
                          )
                        : null,
                  ),
                );
              }),
            ],
            if (_isVendorMethod && (_selectedMethod == 'upi' || _selectedMethod == 'bank_transfer')) ...[
              const SizedBox(height: 20),
              TextField(
                controller: _transactionIdCtrl,
                decoration: const InputDecoration(
                  labelText: 'Transaction ID (optional)',
                  border: OutlineInputBorder(),
                  prefixIcon: Icon(Icons.confirmation_number_outlined),
                ),
              ),
              const SizedBox(height: 12),
              const Text('Upload Payment Proof', style: TextStyle(fontWeight: FontWeight.bold)),
              const SizedBox(height: 8),
              InkWell(
                onTap: _pickImage,
                child: Container(
                  height: 150,
                  width: double.infinity,
                  decoration: BoxDecoration(
                    border: Border.all(color: Colors.grey.shade400),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: _paymentProof != null
                      ? ClipRRect(
                          borderRadius: BorderRadius.circular(8),
                          child: Image.file(_paymentProof!, fit: BoxFit.cover),
                        )
                      : Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Icon(Icons.upload_file, size: 40, color: Colors.grey.shade500),
                            const SizedBox(height: 8),
                            const Text('Tap to upload screenshot'),
                          ],
                        ),
                ),
              ),
            ],
            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              height: 52,
              child: ElevatedButton.icon(
                onPressed: _isProcessing ? null : _submitPayment,
                icon: _isProcessing
                    ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                    : const Icon(Icons.check_circle_outline),
                label: Text(_isProcessing ? 'Processing…' : 'Submit Payment'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
