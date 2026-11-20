import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/services/razorpay_service.dart';
import '../../auth/providers/auth_provider.dart';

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
  DateTime? _checkoutDate;
  int _adults = 1;
  int _kids = 0;
  final Map<int, int> _selectedActivities = {}; // activity_id -> qty
  bool _isSubmitting = false;
  // A2: capacity-aware availability for the picked date.
  int? _remainingPlaces;
  int? _capacity;
  double? _pricePerAdult;
  bool _checkingAvailability = false;

  bool get _isOvernight => widget.package['type']?.toString() == 'overnight';
  int get _totalGuests => _adults + _kids;

  String _dateStr(DateTime d) =>
      '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

  Future<void> _checkAvailability() async {
    if (_selectedDate == null) return;
    setState(() => _checkingAvailability = true);
    try {
      final res = await _api.getPublic(
          'public/resorts/${widget.ownerId}/availability?package_id=${widget.package['id']}&date=${_dateStr(_selectedDate!)}');
      final data = res is Map ? res['data'] : null;
      if (!mounted) return;
      setState(() {
        _remainingPlaces = (data?['remaining_places'] as num?)?.toInt();
        _capacity = (data?['capacity'] as num?)?.toInt();
        _pricePerAdult = (data?['price_per_adult'] as num?)?.toDouble();
      });
    } catch (_) {
      if (mounted) {
        setState(() {
          _remainingPlaces = null;
          _capacity = null;
          _pricePerAdult = null;
        });
      }
    } finally {
      if (mounted) setState(() => _checkingAvailability = false);
    }
  }

  void _selectDate(BuildContext context) async {
    final picked = await showDatePicker(
      context: context,
      initialDate: DateTime.now().add(const Duration(days: 1)),
      firstDate: DateTime.now(),
      lastDate: DateTime.now().add(const Duration(days: 365)),
      builder: (context, child) {
        return Theme(
          data: ThemeData.light().copyWith(
            colorScheme: const ColorScheme.light(primary: MistralColors.green),
          ),
          child: child!,
        );
      },
    );
    if (picked != null) {
      setState(() => _selectedDate = picked);
      await _checkAvailability();
    }
  }

  void _selectCheckoutDate(BuildContext context) async {
    if (_selectedDate == null) return;
    final picked = await showDatePicker(
      context: context,
      initialDate: _selectedDate!.add(const Duration(days: 1)),
      firstDate: _selectedDate!.add(const Duration(days: 1)),
      lastDate: DateTime.now().add(const Duration(days: 365)),
      builder: (context, child) {
        return Theme(
          data: ThemeData.light().copyWith(
            colorScheme: const ColorScheme.light(primary: MistralColors.green),
          ),
          child: child!,
        );
      },
    );
    if (picked != null) {
      setState(() => _checkoutDate = picked);
    }
  }

  // S4-13/S4-31: resort checkout. Login is required before booking.
  // Payment runs on the Razorpay order the server pre-created for this
  // resort booking (PaymentScreen is hotel-booking-only and must never
  // see a resort booking id). A failed or cancelled payment offers a
  // retry that re-launches Razorpay with the SAME stored order id — the
  // booking already exists, so no new booking is created. A verification
  // failure offers a verification retry with the same payment data.
  // Missing payment data routes to My Bookings naming the booking number.
  void _submitBooking() async {
    if (!context.read<AuthProvider>().isAuthenticated) {
      context.push('/login');
      return;
    }
    if (_selectedDate == null) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please select a date')));
      return;
    }
    if (_isOvernight && _checkoutDate == null) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Overnight packages need a checkout date')));
      }
      return;
    }
    // A2: capacity-aware guard — the server re-checks, this stops a
    // doomed submit early with a clear message.
    if (_capacity != null && _totalGuests > _capacity!) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(
            content: Text(
                'This package takes at most $_capacity guests; you have $_totalGuests.')));
      }
      return;
    }
    if (_remainingPlaces != null && _totalGuests > _remainingPlaces!) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(
            content: Text(
                'Only $_remainingPlaces places are left on ${_dateStr(_selectedDate!)}. Please pick another date.')));
      }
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
        if (_isOvernight && _checkoutDate != null)
          'checkout_date': _checkoutDate!.toIso8601String().split('T')[0],
        'total_adults': _adults,
        'total_kids': _kids,
        'activities': activitiesList,
      });

      if (!mounted) return;

      final booking = response is Map && response['booking'] is Map
          ? Map<String, dynamic>.from(response['booking'])
          : <String, dynamic>{};
      final bookingId = booking['id'];
      final bookingNumber = booking['booking_number']?.toString() ?? '';
      final rzpOrderId = response is Map ? response['rzp_order_id']?.toString() : null;
      final amount = response is Map
          ? (response['amount'] as num?)?.toDouble() ?? _calculateTotal()
          : _calculateTotal();
      final key = response is Map ? response['razorpay_key']?.toString() : null;

      if (bookingId == null || rzpOrderId == null || key == null) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(
              'Booking${bookingNumber.isNotEmpty ? ' #$bookingNumber' : ''} is saved, but payment could not start. '
              'You can pay from My Bookings.',
            ),
          ),
        );
        context.go('/guest/bookings');
        return;
      }

      await _launchRazorpay(
        bookingId: bookingId,
        bookingNumber: bookingNumber,
        booking: booking,
        rzpOrderId: rzpOrderId,
        key: key,
        amount: amount,
      );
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

  Future<void> _launchRazorpay({
    required dynamic bookingId,
    required String bookingNumber,
    required Map<String, dynamic> booking,
    required String rzpOrderId,
    required String key,
    required double amount,
  }) async {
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
        final verified = await _verifyPayment(bookingId, result);
        if (!mounted) return;
        if (verified) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text('Payment successful — booking confirmed.'),
              backgroundColor: MistralColors.green,
            ),
          );
          if (bookingNumber.isNotEmpty) {
            context.go('/guest/booking/$bookingNumber', extra: <String, dynamic>{
              'hotel_name': widget.package['name'],
              'check_in': _dateStr(_selectedDate!),
              if (_checkoutDate != null) 'check_out': _dateStr(_checkoutDate!),
              'total_amount': amount,
            });
          } else {
            context.go('/guest/bookings');
          }
        } else {
          final retry = await _showRetryDialog(
            title: 'Payment verification failed',
            message:
                'Your payment went through but we could not confirm it yet. Retry verification, or check My Bookings — do not pay again.',
            retryLabel: 'Retry verification',
          );
          if (retry == true && mounted) {
            await _verifyPayment(bookingId, result);
            if (mounted) context.go('/guest/bookings');
          } else if (mounted) {
            context.go('/guest/bookings');
          }
        }
        break;
      case RazorpayResultStatus.failure:
      case RazorpayResultStatus.externalWallet:
        final reason = result.status == RazorpayResultStatus.failure
            ? (result.errorMessage ?? 'cancelled')
            : 'external wallet selected';
        final retry = await _showRetryDialog(
          title: 'Payment did not go through',
          message: 'Payment failed ($reason). Your booking'
              '${bookingNumber.isNotEmpty ? ' #$bookingNumber' : ''} is held — retry payment with the same order, or view My Bookings.',
          retryLabel: 'Retry payment',
        );
        if (retry == true && mounted) {
          await _launchRazorpay(
            bookingId: bookingId,
            bookingNumber: bookingNumber,
            booking: booking,
            rzpOrderId: rzpOrderId,
            key: key,
            amount: amount,
          );
        } else if (mounted) {
          context.go('/guest/bookings');
        }
        break;
    }
  }

  Future<bool> _verifyPayment(dynamic bookingId, RazorpayResult result) async {
    try {
      await _api.post('/resorts/verify-payment', {
        'resort_booking_id': bookingId,
        'razorpay_order_id': result.orderId,
        'razorpay_payment_id': result.paymentId,
        'razorpay_signature': result.signature,
      });
      return true;
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Verification failed: $e')),
        );
      }
      return false;
    }
  }

  Future<bool?> _showRetryDialog({
    required String title,
    required String message,
    required String retryLabel,
  }) {
    return showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text(title),
        content: Text(message),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('View My Bookings'),
          ),
          ElevatedButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: Text(retryLabel),
          ),
        ],
      ),
    );
  }


  double _calculateTotal() {
    // A2: per-night resolved price when the availability check returned
    // one; otherwise the package list price. Kids are free by default
    // (config marketplace.resort.kids_price_factor = 0).
    final perAdult = _pricePerAdult ??
        (double.tryParse(widget.package['price'].toString()) ?? 0);
    final nights = _isOvernight && _checkoutDate != null && _selectedDate != null
        ? _checkoutDate!.difference(_selectedDate!).inDays.clamp(1, 365)
        : 1;
    double total = perAdult * _adults * nights;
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
        title: const Text('Checkout', style: TextStyle(color: MistralColors.ink2)),
        backgroundColor: MistralColors.surface,
        iconTheme: const IconThemeData(color: MistralColors.ink2),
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
                  Text('Price: ₹${widget.package['price']} per adult', style: const TextStyle(fontSize: 16, color: MistralColors.green)),
                  if (_capacity != null)
                    Text('Capacity: $_capacity guests per day',
                        style: const TextStyle(fontSize: 13, color: MistralColors.muted)),
                  const Text('Kids stay free (package default)',
                      style: TextStyle(fontSize: 13, color: MistralColors.muted)),
                  const Divider(height: 40),

                  // Date Selection
                  const Text('Select Date', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 10),
                  InkWell(
                    onTap: () => _selectDate(context),
                    child: Container(
                      padding: const EdgeInsets.all(16),
                      decoration: BoxDecoration(
                        border: Border.all(color: MistralColors.line),
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(_selectedDate == null ? 'Choose a Date' : _selectedDate!.toIso8601String().split('T')[0], style: const TextStyle(fontSize: 16)),
                          const Icon(Icons.calendar_today, color: MistralColors.green),
                        ],
                      ),
                    ),
                  ),
                  // A2: capacity-aware availability for the picked date.
                  if (_checkingAvailability)
                    const Padding(
                      padding: EdgeInsets.only(top: 8),
                      child: Text('Checking availability…',
                          style: TextStyle(fontSize: 13, color: MistralColors.muted)),
                    ),
                  if (!_checkingAvailability && _remainingPlaces != null) ...[
                    const SizedBox(height: 8),
                    Semantics(
                      label: _remainingPlaces! > 0
                          ? '$_remainingPlaces places left on this date'
                          : 'Fully booked on this date',
                      child: Container(
                        width: double.infinity,
                        padding: const EdgeInsets.all(12),
                        decoration: BoxDecoration(
                          color: _remainingPlaces! > 0
                              ? MistralColors.mint
                              : MistralColors.errorTint,
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Text(
                          _remainingPlaces! > 0
                              ? '$_remainingPlaces of $_capacity places left on ${_dateStr(_selectedDate!)}'
                              : 'Fully booked on ${_dateStr(_selectedDate!)} — please pick another date.',
                          style: TextStyle(
                              fontSize: 14,
                              fontWeight: FontWeight.w600,
                              color: _remainingPlaces! > 0
                                  ? MistralColors.greenDeep
                                  : MistralColors.redDark),
                        ),
                      ),
                    ),
                  ],
                  // A2: checkout date for overnight packages.
                  if (_isOvernight) ...[
                    const SizedBox(height: 20),
                    const Text('Checkout Date', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 10),
                    InkWell(
                      onTap: () => _selectCheckoutDate(context),
                      child: Container(
                        padding: const EdgeInsets.all(16),
                        decoration: BoxDecoration(
                          border: Border.all(color: MistralColors.line),
                          borderRadius: BorderRadius.circular(10),
                        ),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text(_checkoutDate == null ? 'Choose checkout date' : _dateStr(_checkoutDate!), style: const TextStyle(fontSize: 16)),
                            const Icon(Icons.calendar_today, color: MistralColors.green),
                          ],
                        ),
                      ),
                    ),
                  ],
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
                      final priceStr = isPaid ? '₹${act['price']}' : 'Free';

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
                                  Text(priceStr, style: TextStyle(fontSize: 14, color: isPaid ? MistralColors.green : MistralColors.green)),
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
                color: MistralColors.surface,
                boxShadow: [BoxShadow(color: MistralColors.ink.withValues(alpha: 0.05), blurRadius: 10, offset: const Offset(0, -5))],
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('Total', style: TextStyle(color: MistralColors.muted, fontSize: 14)),
                      Text('₹${_calculateTotal().toStringAsFixed(2)}', style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                    ],
                  ),
                  ElevatedButton(
                    onPressed: _isSubmitting ? null : _submitBooking,
                    style: ElevatedButton.styleFrom(
                      backgroundColor: MistralColors.orange,
                      foregroundColor: Colors.black,
                      padding: const EdgeInsets.symmetric(horizontal: 32, vertical: 15),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    ),
                    child: _isSubmitting
                        ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(color: Colors.black, strokeWidth: 2))
                        : const Text('Confirm Booking', style: TextStyle(fontSize: 15, fontWeight: FontWeight.bold)),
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
