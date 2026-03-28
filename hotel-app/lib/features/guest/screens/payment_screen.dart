import 'package:flutter/material.dart';

class PaymentScreen extends StatefulWidget {
  final Map<String, dynamic> bookingData;
  
  const PaymentScreen({super.key, required this.bookingData});

  @override
  State<PaymentScreen> createState() => _PaymentScreenState();
}

class _PaymentScreenState extends State<PaymentScreen> {
  bool _isProcessing = false;
  bool _paymentSuccess = false;
  String _bookingId = '';

  // Simulated Razorpay integration
  Future<void> _launchRazorpay() async {
    setState(() => _isProcessing = true);
    
    // In real implementation, this would:
    // 1. Call backend to create Razorpay order
    // 2. Initialize Razorpay SDK with order details
    // 3. Open Razorpay checkout
    // 4. Handle payment callback
    
    // Simulate API call delay
    await Future.delayed(const Duration(seconds: 2));
    
    // Simulate successful payment
    setState(() {
      _isProcessing = false;
      _paymentSuccess = true;
      _bookingId = 'BK${DateTime.now().millisecondsSinceEpoch.toString().substring(7)}';
    });
  }

  Widget _buildPaymentSuccess() {
    return Column(
      mainAxisAlignment: MainAxisAlignment.center,
      children: [
        const Icon(Icons.check_circle, size: 80, color: Colors.green),
        const SizedBox(height: 20),
        const Text(
          'Payment Successful!',
          style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
        ),
        const SizedBox(height: 12),
        Text(
          'Booking ID: $_bookingId',
          style: const TextStyle(fontSize: 18, color: Colors.blue),
        ),
        const SizedBox(height: 24),
        
        // Booking Details Card
        Card(
          margin: const EdgeInsets.symmetric(horizontal: 20),
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Booking Details',
                  style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 12),
                _buildDetailRow('Hotel', widget.bookingData['hotelName'] ?? 'Unknown Hotel'),
                _buildDetailRow('Room', widget.bookingData['roomType'] ?? 'Standard Room'),
                _buildDetailRow('Check-in', widget.bookingData['checkIn'] ?? 'Not set'),
                _buildDetailRow('Check-out', widget.bookingData['checkOut'] ?? 'Not set'),
                _buildDetailRow('Rooms', '${widget.bookingData['roomCount'] ?? 1}'),
                const Divider(height: 24),
                _buildDetailRow(
                  'Total Paid',
                  '\$${widget.bookingData['totalAmount'] ?? '0.00'}',
                  isBold: true,
                ),
              ],
            ),
          ),
        ),
        const SizedBox(height: 24),
        
        // Action Buttons
        Padding(
          padding: const EdgeInsets.symmetric(horizontal: 20),
          child: Column(
            children: [
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: () {
                    // Share receipt functionality
                  },
                  child: const Text('Share Receipt'),
                ),
              ),
              const SizedBox(height: 12),
              SizedBox(
                width: double.infinity,
                child: OutlinedButton(
                  onPressed: () {
                    Navigator.popUntil(context, (route) => route.isFirst);
                  },
                  child: const Text('Back to Home'),
                ),
              ),
            ],
          ),
        ),
      ],
    );
  }

  Widget _buildDetailRow(String label, String value, {bool isBold = false}) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: TextStyle(color: Colors.grey.shade600)),
          Text(
            value,
            style: TextStyle(
              fontWeight: isBold ? FontWeight.bold : FontWeight.normal,
              fontSize: isBold ? 16 : 14,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildPaymentForm() {
    return Column(
      mainAxisAlignment: MainAxisAlignment.center,
      children: [
        const Icon(Icons.payment, size: 64, color: Colors.blue),
        const SizedBox(height: 20),
        const Text(
          'Complete Payment',
          style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
        ),
        const SizedBox(height: 12),
        Text(
          '\$${widget.bookingData['totalAmount'] ?? '0.00'}',
          style: const TextStyle(fontSize: 36, fontWeight: FontWeight.bold, color: Colors.blue),
        ),
        const SizedBox(height: 8),
        const Text(
          'Total Amount',
          style: TextStyle(color: Colors.grey),
        ),
        const SizedBox(height: 32),
        
        // Payment Method Selection (simplified - only Razorpay)
        Card(
          margin: const EdgeInsets.symmetric(horizontal: 20),
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Payment Method',
                  style: TextStyle(fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 12),
                ListTile(
                  leading: Container(
                    padding: const EdgeInsets.all(8),
                    decoration: BoxDecoration(
                      color: Colors.blue.shade50,
                      borderRadius: BorderRadius.circular(8),
                    ),
                    child: const Icon(Icons.credit_card, color: Colors.blue),
                  ),
                  title: const Text('Razorpay'),
                  subtitle: const Text('Credit/Debit Card, UPI, NetBanking'),
                  trailing: const Icon(Icons.check_circle, color: Colors.blue),
                ),
              ],
            ),
          ),
        ),
        const SizedBox(height: 24),
        
        // Pay Now Button
        Padding(
          padding: const EdgeInsets.symmetric(horizontal: 20),
          child: SizedBox(
            width: double.infinity,
            height: 56,
            child: ElevatedButton(
              onPressed: _isProcessing ? null : _launchRazorpay,
              style: ElevatedButton.styleFrom(
                backgroundColor: Colors.blue,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              ),
              child: _isProcessing
                  ? const SizedBox(
                      width: 24,
                      height: 24,
                      child: CircularProgressIndicator(color: Colors.white),
                    )
                  : const Text(
                      'Pay with Razorpay',
                      style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                    ),
            ),
          ),
        ),
        const SizedBox(height: 16),
        
        // Booking Summary
        Card(
          margin: const EdgeInsets.symmetric(horizontal: 20),
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text(
                  'Booking Summary',
                  style: TextStyle(fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 12),
                _buildDetailRow('Hotel', widget.bookingData['hotelName'] ?? 'Unknown Hotel'),
                _buildDetailRow('Room Type', widget.bookingData['roomType'] ?? 'Standard Room'),
                _buildDetailRow('Duration', '${widget.bookingData['nights'] ?? 1} night(s)'),
                _buildDetailRow('Rooms', '${widget.bookingData['roomCount'] ?? 1}'),
              ],
            ),
          ),
        ),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Payment'),
      ),
      body: SingleChildScrollView(
        child: SizedBox(
          height: MediaQuery.of(context).size.height * 0.9,
          child: _paymentSuccess ? _buildPaymentSuccess() : _buildPaymentForm(),
        ),
      ),
    );
  }
}