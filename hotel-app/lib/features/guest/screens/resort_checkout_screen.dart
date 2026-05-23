import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:intl/intl.dart';
import '../../../core/api/api_client.dart';

class ResortCheckoutScreen extends StatefulWidget {
  final int ownerId;
  final Map<String, dynamic> package;
  final List<dynamic> activities;

  const ResortCheckoutScreen({
    super.key,
    required this.ownerId,
    required this.package,
    required this.activities,
  });

  @override
  State<ResortCheckoutScreen> createState() => _ResortCheckoutScreenState();
}

class _ResortCheckoutScreenState extends State<ResortCheckoutScreen> {
  final ApiClient _api = ApiClient();
  final _dateFmt = DateFormat('yyyy-MM-dd');
  DateTime? _selectedDate;
  int _adults = 1;
  int _kids = 0;
  final Map<int, int> _selectedActivities = {};
  bool _isSubmitting = false;

  Future<void> _selectDate() async {
    final picked = await showDatePicker(
      context: context,
      initialDate: DateTime.now().add(const Duration(days: 1)),
      firstDate: DateTime.now(),
      lastDate: DateTime.now().add(const Duration(days: 365)),
    );
    if (picked != null) setState(() => _selectedDate = picked);
  }

  Future<void> _submitBooking() async {
    if (_selectedDate == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Please select a date')),
      );
      return;
    }

    setState(() => _isSubmitting = true);

    final activitiesList = <Map<String, dynamic>>[];
    _selectedActivities.forEach((id, qty) {
      if (qty > 0) activitiesList.add({'id': id, 'qty': qty});
    });

    try {
      final response = await _api.postRaw('/api/resorts/book', {
        'owner_id': widget.ownerId,
        'resort_package_id': widget.package['id'],
        'date': _dateFmt.format(_selectedDate!),
        'total_adults': _adults,
        'total_kids': _kids,
        if (activitiesList.isNotEmpty) 'activities': activitiesList,
      });

      if (!mounted) return;
      setState(() => _isSubmitting = false);

      showDialog(
        context: context,
        barrierDismissible: false,
        builder: (ctx) => AlertDialog(
          icon: const Icon(Icons.check_circle, color: Colors.green, size: 48),
          title: const Text('Booking Initiated'),
          content: Text(
            response is Map && response['message'] != null
                ? response['message'].toString()
                : 'Resort package booking initiated. Complete payment to confirm.',
          ),
          actions: [
            ElevatedButton(
              onPressed: () {
                Navigator.pop(ctx);
                context.go('/guest/dashboard');
              },
              child: const Text('Done'),
            ),
          ],
        ),
      );
    } catch (e) {
      if (mounted) {
        setState(() => _isSubmitting = false);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString().replaceFirst('Exception: ', ''))),
        );
      }
    }
  }

  double _calculateTotal() {
    double total = (double.tryParse(widget.package['price'].toString()) ?? 0) * _adults;
    _selectedActivities.forEach((id, qty) {
      if (qty > 0) {
        final act = widget.activities.firstWhere((a) => (a as Map)['id'] == id, orElse: () => null);
        if (act != null) {
          total += (double.tryParse((act as Map)['price'].toString()) ?? 0) * qty;
        }
      }
    });
    return total;
  }

  Widget _counter(String label, int value, VoidCallback onMinus, VoidCallback onPlus) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(label, style: const TextStyle(fontSize: 16)),
        Row(
          children: [
            IconButton(onPressed: onMinus, icon: const Icon(Icons.remove_circle_outline)),
            Text('$value', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            IconButton(onPressed: onPlus, icon: const Icon(Icons.add_circle_outline)),
          ],
        ),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Checkout')),
      body: SafeArea(
        child: Column(
          children: [
            Expanded(
              child: ListView(
                padding: const EdgeInsets.all(20),
                children: [
                  Text(widget.package['name']?.toString() ?? 'Package',
                      style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 4),
                  Text('${widget.package['price']} per adult',
                      style: const TextStyle(fontSize: 16, color: Colors.teal)),
                  const Divider(height: 32),
                  const Text('Date', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  InkWell(
                    onTap: _selectDate,
                    child: Container(
                      padding: const EdgeInsets.all(14),
                      decoration: BoxDecoration(
                        border: Border.all(color: Colors.grey.shade300),
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(_selectedDate == null
                              ? 'Choose a date'
                              : DateFormat('EEE, d MMM y').format(_selectedDate!)),
                          const Icon(Icons.calendar_today, color: Colors.teal),
                        ],
                      ),
                    ),
                  ),
                  const Divider(height: 32),
                  const Text('Guests', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                  _counter('Adults', _adults,
                      () => setState(() => _adults = (_adults - 1).clamp(1, 20)),
                      () => setState(() => _adults = (_adults + 1).clamp(1, 20))),
                  _counter('Kids', _kids,
                      () => setState(() => _kids = (_kids - 1).clamp(0, 10)),
                      () => setState(() => _kids = (_kids + 1).clamp(0, 10))),
                  if (widget.activities.isNotEmpty) ...[
                    const Divider(height: 32),
                    const Text('Add-on Activities',
                        style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 8),
                    ...widget.activities.map((a) {
                      final act = a as Map;
                      final id = act['id'] as int;
                      final qty = _selectedActivities[id] ?? 0;
                      final isPaid = act['type'] == 'paid';
                      final priceLabel = isPaid ? '${act['price']}' : 'Free';
                      return Padding(
                        padding: const EdgeInsets.symmetric(vertical: 6),
                        child: Row(
                          children: [
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(act['name']?.toString() ?? '',
                                      style: const TextStyle(fontSize: 15)),
                                  Text(priceLabel,
                                      style: TextStyle(
                                          fontSize: 13,
                                          color: isPaid ? Colors.teal : Colors.green)),
                                ],
                              ),
                            ),
                            IconButton(
                              icon: const Icon(Icons.remove_circle_outline),
                              onPressed: qty > 0
                                  ? () => setState(() => _selectedActivities[id] = qty - 1)
                                  : null,
                            ),
                            Text('$qty', style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                            IconButton(
                              icon: const Icon(Icons.add_circle_outline),
                              onPressed: () => setState(() => _selectedActivities[id] = qty + 1),
                            ),
                          ],
                        ),
                      );
                    }),
                  ],
                ],
              ),
            ),
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: Colors.white,
                boxShadow: [
                  BoxShadow(
                      color: Colors.black.withValues(alpha: 0.05),
                      blurRadius: 10,
                      offset: const Offset(0, -2)),
                ],
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('Total', style: TextStyle(color: Colors.grey, fontSize: 13)),
                      Text(_calculateTotal().toStringAsFixed(2),
                          style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
                    ],
                  ),
                  ElevatedButton(
                    onPressed: _isSubmitting ? null : _submitBooking,
                    style: ElevatedButton.styleFrom(
                      backgroundColor: Colors.teal,
                      padding: const EdgeInsets.symmetric(horizontal: 28, vertical: 14),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    ),
                    child: _isSubmitting
                        ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                        : const Text('Confirm Booking',
                            style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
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
