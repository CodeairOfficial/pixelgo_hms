import 'dart:io';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../../../core/api/api_client.dart';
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
  String? _selectedMethod;
  bool _isVendorMethod = false;
  File? _paymentProof;

  @override
  void initState() {
    super.initState();
    _fetchMethods();
  }

  Future<void> _fetchMethods() async {
    try {
      final res = await _api.get('/payment/methods/${widget.bookingId}');
      if (res != null) {
        setState(() {
          _methods = res['methods'] ?? [];
          _vendorGateways = res['vendor_gateways'] ?? [];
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
    final uri = Uri.parse('upi://pay?pa=$upiId&pn=$merchantName&am=$amount&cu=INR');
    if (await canLaunchUrl(uri)) {
      await launchUrl(uri);
    } else {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('No UPI app found on device')));
    }
  }

  Future<void> _submitPayment() async {
    if (_selectedMethod == null) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please select a payment method')));
      return;
    }

    setState(() => _isProcessing = true);

    try {
      Map<String, String> body = {
        'amount': widget.bookingData['totalAmount'].toString(),
        'method_code': _selectedMethod!,
        'currency': 'INR', // Example
        'booking_id': widget.bookingId,
        'is_vendor_gateway': _isVendorMethod ? '1' : '0',
      };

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
          title: const Text('Payment Submitted'),
          content: const Text('Your payment has been successfully recorded. For manual payments, it is pending vendor approval.'),
          actions: [
            TextButton(
              onPressed: () {
                context.go('/');
              },
              child: const Text('Back to Home'),
            )
          ],
        ),
      );
    } catch (e) {
      setState(() => _isProcessing = false);
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return const Scaffold(body: Center(child: CircularProgressIndicator()));
    }

    return Scaffold(
      appBar: AppBar(title: const Text('Complete Payment')),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('Amount Due: ${widget.bookingData['totalAmount']}', style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 24),
            const Text('Vendor Gateways', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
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
                          onPressed: () => _launchUPI(gw['credentials']['upi_id'] ?? '', gw['credentials']['merchant_name'] ?? '', widget.bookingData['totalAmount'].toString()),
                          child: const Text('Pay via App'),
                        )
                      : null,
                ),
              );
            }),
            
            const SizedBox(height: 24),
            const Text('Other Gateways', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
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
              const Text('Upload Payment Proof', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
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
                      : const Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Icon(Icons.upload_file, size: 48, color: Colors.grey),
                            Text('Tap to select screenshot'),
                          ],
                        ),
                ),
              )
            ],

            const SizedBox(height: 32),
            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: _isProcessing ? null : _submitPayment,
                child: _isProcessing ? const CircularProgressIndicator(color: Colors.white) : const Text('Submit Payment'),
              ),
            )
          ],
        ),
      ),
    );
  }
}
