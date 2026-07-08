import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:intl/intl.dart';
import 'package:shared_core/core/api/api_client.dart';

class BookingRequestScreen extends StatefulWidget {
  final int ownerId;
  final int roomTypeId;
  final String roomTypeName;
  final num fare;
  final int maxAdult;
  final int maxChild;
  final String? initialCheckIn;
  final String? initialCheckOut;
  final int initialAdults;
  final int initialChildren;
  final int initialRooms;

  const BookingRequestScreen({
    super.key,
    required this.ownerId,
    required this.roomTypeId,
    required this.roomTypeName,
    required this.fare,
    required this.maxAdult,
    required this.maxChild,
    this.initialCheckIn,
    this.initialCheckOut,
    this.initialAdults = 2,
    this.initialChildren = 0,
    this.initialRooms = 1,
  });

  @override
  State<BookingRequestScreen> createState() => _BookingRequestScreenState();
}

class _BookingRequestScreenState extends State<BookingRequestScreen> {
  final ApiClient _api = ApiClient();
  final _formKey = GlobalKey<FormState>();
  final _dateFmt = DateFormat('yyyy-MM-dd');

  DateTime? _checkIn;
  DateTime? _checkOut;
  late int _totalRooms;
  late int _adults;
  late int _children;
  final _contactNameCtrl = TextEditingController();
  final _contactNumberCtrl = TextEditingController();
  bool _submitting = false;

  @override
  void initState() {
    super.initState();
    if (widget.initialCheckIn != null) {
      _checkIn = DateTime.tryParse(widget.initialCheckIn!);
    }
    if (widget.initialCheckOut != null) {
      _checkOut = DateTime.tryParse(widget.initialCheckOut!);
    }
    _totalRooms = widget.initialRooms.clamp(1, 10);
    _adults = widget.initialAdults.clamp(1, widget.maxAdult * 10);
    _children = widget.initialChildren.clamp(0, widget.maxChild * 10);
  }

  @override
  void dispose() {
    _contactNameCtrl.dispose();
    _contactNumberCtrl.dispose();
    super.dispose();
  }

  int get _nights {
    if (_checkIn == null || _checkOut == null) return 0;
    return _checkOut!.difference(_checkIn!).inDays.abs();
  }

  num get _estimatedTotal => widget.fare * _totalRooms * (_nights == 0 ? 1 : _nights);

  Future<void> _pickDates() async {
    final now = DateTime.now();
    final range = await showDateRangePicker(
      context: context,
      firstDate: now,
      lastDate: now.add(const Duration(days: 365)),
      initialDateRange: _checkIn != null && _checkOut != null
          ? DateTimeRange(start: _checkIn!, end: _checkOut!)
          : DateTimeRange(start: now, end: now.add(const Duration(days: 1))),
    );
    if (range != null) {
      setState(() {
        _checkIn = range.start;
        _checkOut = range.end;
      });
    }
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    if (_checkIn == null || _checkOut == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Please pick check-in and check-out dates')),
      );
      return;
    }

    setState(() => _submitting = true);

    try {
      await _api.postRaw('/api/booking-request/send', {
        'owner_id': widget.ownerId,
        'check_in': _dateFmt.format(_checkIn!),
        'checkout': _dateFmt.format(_checkOut!),
        'total_adult': _adults,
        'total_child': _children,
        'contact_name': _contactNameCtrl.text.trim(),
        'contact_number': _contactNumberCtrl.text.trim(),
        'room_types': [
          {'type_id': widget.roomTypeId, 'total_room': _totalRooms},
        ],
      });

      if (!mounted) return;
      showDialog(
        context: context,
        builder: (ctx) => AlertDialog(
          icon: const Icon(Icons.check_circle, color: Colors.green, size: 48),
          title: const Text('Request Sent'),
          content: const Text('Your booking request was sent to the hotel. You can track its status under "My Bookings".'),
          actions: [
            TextButton(
              onPressed: () {
                Navigator.pop(ctx);
                context.go('/guest/dashboard');
              },
              child: const Text('Done'),
            ),
            ElevatedButton(
              onPressed: () {
                Navigator.pop(ctx);
                context.push('/guest/bookings');
              },
              child: const Text('View Bookings'),
            ),
          ],
        ),
      );
    } catch (e) {
      if (mounted) {
        setState(() => _submitting = false);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString().replaceFirst('Exception: ', ''))),
        );
      }
    }
  }

  Widget _counter(String label, int value, VoidCallback onMinus, VoidCallback onPlus) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(label, style: const TextStyle(fontSize: 15)),
        Row(
          children: [
            IconButton(icon: const Icon(Icons.remove_circle_outline), onPressed: onMinus),
            SizedBox(width: 36, child: Text('$value', textAlign: TextAlign.center, style: const TextStyle(fontSize: 16))),
            IconButton(icon: const Icon(Icons.add_circle_outline), onPressed: onPlus),
          ],
        ),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Booking Request')),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            Card(
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(widget.roomTypeName,
                        style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 4),
                    Text('${widget.fare} / room / night',
                        style: const TextStyle(color: Colors.blue, fontWeight: FontWeight.w600)),
                    Text('Capacity: ${widget.maxAdult} adults / ${widget.maxChild} children per room',
                        style: TextStyle(color: Colors.grey.shade700, fontSize: 13)),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 12),
            Card(
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text('Stay', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 8),
                    InkWell(
                      onTap: _pickDates,
                      child: Container(
                        padding: const EdgeInsets.all(12),
                        decoration: BoxDecoration(
                          border: Border.all(color: Colors.grey.shade300),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Row(
                          children: [
                            const Icon(Icons.calendar_today, size: 18),
                            const SizedBox(width: 12),
                            Expanded(
                              child: Text(
                                _checkIn != null && _checkOut != null
                                    ? '${DateFormat('d MMM y').format(_checkIn!)}  →  ${DateFormat('d MMM y').format(_checkOut!)}'
                                    : 'Pick check-in / check-out',
                              ),
                            ),
                            const Icon(Icons.chevron_right),
                          ],
                        ),
                      ),
                    ),
                    if (_nights > 0) ...[
                      const SizedBox(height: 4),
                      Text('$_nights night${_nights == 1 ? '' : 's'}',
                          style: TextStyle(color: Colors.grey.shade700, fontSize: 12)),
                    ],
                  ],
                ),
              ),
            ),
            const SizedBox(height: 12),
            Card(
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text('Guests & Rooms', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 4),
                    _counter('Rooms', _totalRooms,
                        () => setState(() => _totalRooms = (_totalRooms - 1).clamp(1, 10)),
                        () => setState(() => _totalRooms = (_totalRooms + 1).clamp(1, 10))),
                    _counter('Adults', _adults,
                        () => setState(() => _adults = (_adults - 1).clamp(1, 20)),
                        () => setState(() => _adults = (_adults + 1).clamp(1, 20))),
                    _counter('Children', _children,
                        () => setState(() => _children = (_children - 1).clamp(0, 10)),
                        () => setState(() => _children = (_children + 1).clamp(0, 10))),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 12),
            Card(
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text('Contact Details', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 12),
                    TextFormField(
                      controller: _contactNameCtrl,
                      decoration: const InputDecoration(
                        labelText: 'Full name',
                        prefixIcon: Icon(Icons.person_outline),
                        border: OutlineInputBorder(),
                      ),
                      validator: (v) => (v == null || v.trim().isEmpty) ? 'Required' : null,
                    ),
                    const SizedBox(height: 12),
                    TextFormField(
                      controller: _contactNumberCtrl,
                      keyboardType: TextInputType.phone,
                      decoration: const InputDecoration(
                        labelText: 'Phone number',
                        prefixIcon: Icon(Icons.phone_outlined),
                        border: OutlineInputBorder(),
                      ),
                      validator: (v) => (v == null || v.trim().isEmpty) ? 'Required' : null,
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 12),
            Card(
              color: Colors.blue.shade50,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text('Estimated total',
                        style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                    Text(_estimatedTotal.toStringAsFixed(2),
                        style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Colors.blue)),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 16),
            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton.icon(
                onPressed: _submitting ? null : _submit,
                icon: _submitting
                    ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                    : const Icon(Icons.send),
                label: Text(_submitting ? 'Sending…' : 'Send Booking Request'),
              ),
            ),
            const SizedBox(height: 12),
            Text(
              'You will receive confirmation after the hotel approves your request.',
              textAlign: TextAlign.center,
              style: TextStyle(color: Colors.grey.shade700, fontSize: 12),
            ),
          ],
        ),
      ),
    );
  }
}
