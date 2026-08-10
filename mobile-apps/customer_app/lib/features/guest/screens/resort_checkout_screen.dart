import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/razorpay_service.dart';

class ResortCheckoutScreen extends StatefulWidget {
  final int ownerId;
  final Map<String, dynamic> package;
  final List<dynamic> activities;

  const ResortCheckoutScreen({super.key, required this.ownerId, required this.package, required this.activities});

  @override
  State<ResortCheckoutScreen> createState() => _ResortCheckoutScreenState();
}

class _ResortCheckoutScreenState extends State<ResortCheckoutScreen> {
  final ApiClient _api = ApiClient();
  DateTime? _selectedDate;
  int _adults = 1;
  int _kids = 0;
  final Map<int, int> _selectedActivities = {}; // activity_id -> qty
  bool _isSubmitting = false;

  void _selectDate(BuildContext context) async {
    final picked = await showDatePicker(
      context: context,
      initialDate: DateTime.now().add(const Duration(days: 1)),
      firstDate: DateTime.now(),
      lastDate: DateTime.now().add(const Duration(days: 365)),
      builder: (context, child) {
        return Theme(
          data: ThemeData.light().copyWith(
            colorScheme: const ColorScheme.light(primary: Colors.teal),
          ),
          child: child!,
        );
      },
    );
    if (picked != null) {
      setState(() => _selectedDate = picked);
    }
  }

  void _submitBooking() async {
    if (_selectedDate == null) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please select a date')));
      return;
    }

    setState(() => _isSubmitting = true);

    List<Map<String, dynamic>> activitiesList = [];
    _selectedActivities.forEach((id, qty) {
      if (qty > 0) activitiesList.add({'id': id, 'qty': qty});
    });

    try {
      final response = await _api.post('/resorts/book', {
        'owner_id': widget.ownerId,
        'resort_package_id': widget.package['id'],
        'date': _selectedDate!.toIso8601String().split('T')[0],
        'total_adults': _adults,
        'total_kids': _kids,
        'activities': activitiesList,
      });

      if (!mounted) return;

      // Backend (Api/ResortBookingController::book) returns the booking +
      // a pre-created Razorpay order. Launch native Razorpay immediately —
      // no need to redirect to /guest/payment for a flow that already has
      // the order. Previously this just showed a snackbar and popped to
      // root, leaving the customer with no way to pay.
      final booking = response is Map && response['booking'] is Map
          ? Map<String, dynamic>.from(response['booking'])
          : <String, dynamic>{};
      final bookingId = booking['id'];
      final rzpOrderId = response is Map ? response['rzp_order_id']?.toString() : null;
      final amount = response is Map
          ? (response['amount'] as num?)?.toDouble() ?? _calculateTotal()
          : _calculateTotal();
      final key = response is Map ? response['razorpay_key']?.toString() : null;

      if (bookingId == null || rzpOrderId == null || key == null) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Booking saved, but payment data missing. Contact support.')),
        );
        Navigator.of(context).popUntil((route) => route.isFirst);
        return;
      }

      final result = await RazorpayService.launchOnce(
        key: key,
        orderId: rzpOrderId,
        amountInPaise: (amount * 100).round(),
        currency: 'INR',
        name: widget.package['name']?.toString() ?? 'Resort Package',
        description: 'Resort booking for ${_selectedDate!.toIso8601String().split('T')[0]}',
        notes: {'resort_booking_id': bookingId.toString()},
      );

      if (!mounted) return;

      switch (result.status) {
        case RazorpayResultStatus.success:
          try {
            await _api.post('/resorts/verify-payment', {
              'resort_booking_id': bookingId,
              'razorpay_order_id': result.orderId,
              'razorpay_payment_id': result.paymentId,
              'razorpay_signature': result.signature,
            });
            if (!mounted) return;
            ScaffoldMessenger.of(context).showSnackBar(
              const SnackBar(
                content: Text('Payment successful — booking confirmed.'),
                backgroundColor: Colors.green,
              ),
            );
            context.go('/guest/bookings');
          } catch (e) {
            if (!mounted) return;
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(content: Text('Verification failed: $e')),
            );
          }
          break;
        case RazorpayResultStatus.failure:
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('Payment failed: ${result.errorMessage ?? "cancelled"}'),
              backgroundColor: Colors.red,
            ),
          );
          break;
        case RazorpayResultStatus.externalWallet:
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text('External wallet selected: ${result.walletName ?? ""}')),
          );
          break;
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('An error occurred during booking: $e')),
        );
      }
    } finally {
      if (mounted) setState(() => _isSubmitting = false);
    }
  }

  double _calculateTotal() {
    double total = (double.tryParse(widget.package['price'].toString()) ?? 0) * _adults;
    _selectedActivities.forEach((id, qty) {
      if (qty > 0) {
        final act = widget.activities.firstWhere((a) => a['id'] == id);
        total += (double.tryParse(act['price'].toString()) ?? 0) * qty;
      }
    });
    return total;
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Checkout', style: TextStyle(color: Colors.black87)),
        backgroundColor: Colors.white,
        iconTheme: const IconThemeData(color: Colors.black87),
        elevation: 0,
      ),
      body: SafeArea(
        child: Column(
          children: [
            Expanded(
              child: ListView(
                padding: const EdgeInsets.all(20),
                children: [
                  Text(widget.package['name'], style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 5),
                  Text('Price: \$${widget.package['price']} per adult', style: const TextStyle(fontSize: 16, color: Colors.teal)),
                  const Divider(height: 40),

                  // Date Selection
                  const Text('Select Date', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 10),
                  InkWell(
                    onTap: () => _selectDate(context),
                    child: Container(
                      padding: const EdgeInsets.all(16),
                      decoration: BoxDecoration(
                        border: Border.all(color: Colors.grey.shade300),
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(_selectedDate == null ? 'Choose a Date' : _selectedDate!.toIso8601String().split('T')[0], style: const TextStyle(fontSize: 16)),
                          const Icon(Icons.calendar_today, color: Colors.teal),
                        ],
                      ),
                    ),
                  ),
                  const SizedBox(height: 20),

                  // Guests Selection
                  const Text('Guests', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 10),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text('Adults', style: TextStyle(fontSize: 16)),
                      Row(
                        children: [
                          IconButton(onPressed: () => setState(() => _adults = _adults > 1 ? _adults - 1 : 1), icon: const Icon(Icons.remove_circle_outline)),
                          Text('$_adults', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                          IconButton(onPressed: () => setState(() => _adults++), icon: const Icon(Icons.add_circle_outline)),
                        ],
                      ),
                    ],
                  ),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text('Kids', style: TextStyle(fontSize: 16)),
                      Row(
                        children: [
                          IconButton(onPressed: () => setState(() => _kids = _kids > 0 ? _kids - 1 : 0), icon: const Icon(Icons.remove_circle_outline)),
                          Text('$_kids', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                          IconButton(onPressed: () => setState(() => _kids++), icon: const Icon(Icons.add_circle_outline)),
                        ],
                      ),
                    ],
                  ),
                  const Divider(height: 40),

                  // Activities Add-ons
                  if (widget.activities.isNotEmpty) ...[
                    const Text('Add-on Activities', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 10),
                    ...widget.activities.map((act) {
                      final id = act['id'];
                      final qty = _selectedActivities[id] ?? 0;
                      final isPaid = act['type'] == 'paid';
                      final priceStr = isPaid ? '\$${act['price']}' : 'Free';

                      return Padding(
                        padding: const EdgeInsets.symmetric(vertical: 8.0),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(act['name'], style: const TextStyle(fontSize: 16)),
                                  Text(priceStr, style: TextStyle(fontSize: 14, color: isPaid ? Colors.teal : Colors.green)),
                                ],
                              ),
                            ),
                            Row(
                              children: [
                                IconButton(
                                  onPressed: () {
                                    if (qty > 0) {
                                      setState(() => _selectedActivities[id] = qty - 1);
                                    }
                                  },
                                  icon: const Icon(Icons.remove_circle_outline),
                                ),
                                Text('$qty', style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                                IconButton(
                                  onPressed: () {
                                    setState(() => _selectedActivities[id] = qty + 1);
                                  },
                                  icon: const Icon(Icons.add_circle_outline),
                                ),
                              ],
                            ),
                          ],
                        ),
                      );
                    }),
                  ],
                ],
              ),
            ),
            
            // Bottom Bar
            Container(
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                color: Colors.white,
                boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.05), blurRadius: 10, offset: const Offset(0, -5))],
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('Total', style: TextStyle(color: Colors.grey, fontSize: 14)),
                      Text('\$${_calculateTotal().toStringAsFixed(2)}', style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                    ],
                  ),
                  ElevatedButton(
                    onPressed: _isSubmitting ? null : _submitBooking,
                    style: ElevatedButton.styleFrom(
                      backgroundColor: Colors.teal,
                      padding: const EdgeInsets.symmetric(horizontal: 40, vertical: 15),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    ),
                    child: _isSubmitting
                        ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                        : const Text('Confirm Booking', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
