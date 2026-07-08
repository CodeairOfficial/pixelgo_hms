import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class BookRoomScreen extends StatefulWidget {
  const BookRoomScreen({super.key});

  @override
  State<BookRoomScreen> createState() => _BookRoomScreenState();
}

class _BookRoomScreenState extends State<BookRoomScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _roomTypes = [];
  List<dynamic> _paymentSystems = [];
  List<dynamic> _guests = [];

  int _guestType = 1;
  int? _selectedGuestId;
  int? _selectedRoomTypeId;
  int? _selectedPaymentSystemId;
  DateTimeRange? _dateRange;

  final _nameCtrl = TextEditingController();
  final _emailCtrl = TextEditingController();
  final _mobileCtrl = TextEditingController();
  final _addressCtrl = TextEditingController();
  final _roomsCtrl = TextEditingController(text: '1');
  final _adultsCtrl = TextEditingController(text: '1');
  final _kidsCtrl = TextEditingController(text: '0');
  final _paidCtrl = TextEditingController(text: '0');

  @override
  void initState() {
    super.initState();
    _fetchMeta();
  }

  @override
  void dispose() {
    _nameCtrl.dispose();
    _emailCtrl.dispose();
    _mobileCtrl.dispose();
    _addressCtrl.dispose();
    _roomsCtrl.dispose();
    _adultsCtrl.dispose();
    _kidsCtrl.dispose();
    _paidCtrl.dispose();
    super.dispose();
  }

  Future<void> _fetchMeta() async {
    try {
      final data = await _api.get('/book-room');
      if (mounted) {
        setState(() {
          _roomTypes = data['roomTypes'] ?? [];
          _paymentSystems = data['paymentSystems'] ?? [];
          _guests = data['guests'] ?? [];
          if (_roomTypes.isNotEmpty) _selectedRoomTypeId = _roomTypes.first['id'];
          if (_paymentSystems.isNotEmpty) _selectedPaymentSystemId = _paymentSystems.first['id'];
          if (_guests.isNotEmpty) _selectedGuestId = _guests.first['id'];
          _loading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }

  String _mmddyyyy(DateTime d) {
    final mm = d.month.toString().padLeft(2, '0');
    final dd = d.day.toString().padLeft(2, '0');
    return '$mm/$dd/${d.year}';
  }

  Future<void> _pickDates() async {
    final picked = await showDateRangePicker(
      context: context,
      firstDate: DateTime.now(),
      lastDate: DateTime.now().add(const Duration(days: 365)),
      initialDateRange: _dateRange,
    );
    if (picked != null) {
      setState(() => _dateRange = picked);
    }
  }

  Future<void> _submit() async {
    if (_selectedRoomTypeId == null) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Room type is required')));
      return;
    }
    if (_dateRange == null) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please select dates')));
      return;
    }

    final requestedRooms = int.tryParse(_roomsCtrl.text.trim()) ?? 0;
    if (requestedRooms <= 0) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Invalid rooms count')));
      return;
    }

    if (_guestType == 1) {
      if (_nameCtrl.text.trim().isEmpty || _mobileCtrl.text.trim().isEmpty || _addressCtrl.text.trim().isEmpty) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Name, mobile and address are required')));
        return;
      }
    } else {
      if (_selectedGuestId == null) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Select a guest')));
        return;
      }
    }

    final start = DateTime(_dateRange!.start.year, _dateRange!.start.month, _dateRange!.start.day);
    final end = DateTime(_dateRange!.end.year, _dateRange!.end.month, _dateRange!.end.day);
    if (!start.isBefore(end)) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Invalid date range')));
      return;
    }

    setState(() => _loading = true);
    try {
      final availability = await _api.post('/available-rooms', {
        'room_type': _selectedRoomTypeId,
        'checkin_date': _mmddyyyy(start),
        'checkout_date': _mmddyyyy(end),
      });

      final rooms = (availability['rooms'] as List?) ?? [];
      if (rooms.length < requestedRooms) {
        if (mounted) {
          setState(() => _loading = false);
          ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Not enough rooms available')));
        }
        return;
      }

      final selectedRooms = rooms.take(requestedRooms).toList();
      final roomAssignments = <String>[];
      var day = start;
      while (day.isBefore(end)) {
        final dateStr = _mmddyyyy(day);
        for (final r in selectedRooms) {
          roomAssignments.add('${r['id']}-$dateStr');
        }
        day = day.add(const Duration(days: 1));
      }

      final paidAmount = double.tryParse(_paidCtrl.text.trim()) ?? 0;
      final payload = <String, dynamic>{
        'guest_type': _guestType,
        'room': roomAssignments,
        'total_adult': int.tryParse(_adultsCtrl.text.trim()) ?? 1,
        'total_child': int.tryParse(_kidsCtrl.text.trim()) ?? 0,
      };

      if (_guestType == 1) {
        payload['name'] = _nameCtrl.text.trim();
        payload['email'] = _emailCtrl.text.trim().isEmpty ? null : _emailCtrl.text.trim();
        payload['mobile'] = _mobileCtrl.text.trim();
        payload['address'] = _addressCtrl.text.trim();
      } else {
        payload['guest_id'] = _selectedGuestId;
      }

      if (paidAmount > 0) {
        payload['paid_amount'] = paidAmount;
        if (_selectedPaymentSystemId != null) {
          payload['payment_system_id'] = _selectedPaymentSystemId;
        }
      }

      await _api.post('/booking/save', payload);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Booking created')));
        Navigator.pop(context);
      }
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return const Scaffold(body: Center(child: CircularProgressIndicator()));
    }

    return Scaffold(
      appBar: AppBar(title: const Text('Book Room')),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          children: [
            SegmentedButton<int>(
              segments: const [
                ButtonSegment(value: 1, label: Text('Walk-in')),
                ButtonSegment(value: 2, label: Text('Registered')),
              ],
              selected: {_guestType},
              onSelectionChanged: (s) => setState(() => _guestType = s.first),
            ),
            const SizedBox(height: 16),
            if (_guestType == 1) ...[
              TextField(controller: _nameCtrl, decoration: const InputDecoration(labelText: 'Name')),
              TextField(controller: _emailCtrl, decoration: const InputDecoration(labelText: 'Email')),
              TextField(controller: _mobileCtrl, decoration: const InputDecoration(labelText: 'Mobile'), keyboardType: TextInputType.phone),
              TextField(controller: _addressCtrl, decoration: const InputDecoration(labelText: 'Address')),
            ] else ...[
              DropdownButtonFormField<int>(
                value: _selectedGuestId,
                decoration: const InputDecoration(labelText: 'Guest'),
                items: _guests
                    .map<DropdownMenuItem<int>>((g) => DropdownMenuItem<int>(
                          value: g['id'],
                          child: Text(g['name']?.toString() ?? g['email']?.toString() ?? 'Guest'),
                        ))
                    .toList(),
                onChanged: (v) => setState(() => _selectedGuestId = v),
              ),
            ],
            const SizedBox(height: 16),
            DropdownButtonFormField<int>(
              value: _selectedRoomTypeId,
              decoration: const InputDecoration(labelText: 'Room Type'),
              items: _roomTypes
                  .map<DropdownMenuItem<int>>((rt) => DropdownMenuItem<int>(
                        value: rt['id'],
                        child: Text(rt['name']?.toString() ?? 'Room Type'),
                      ))
                  .toList(),
              onChanged: (v) => setState(() => _selectedRoomTypeId = v),
            ),
            const SizedBox(height: 12),
            OutlinedButton.icon(
              icon: const Icon(Icons.date_range),
              label: Text(_dateRange == null ? 'Select Dates' : '${_mmddyyyy(_dateRange!.start)} - ${_mmddyyyy(_dateRange!.end)}'),
              onPressed: _pickDates,
            ),
            const SizedBox(height: 12),
            Row(
              children: [
                Expanded(
                  child: TextField(
                    controller: _roomsCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Rooms'),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: TextField(
                    controller: _adultsCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Adults'),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: TextField(
                    controller: _kidsCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Kids'),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 12),
            Row(
              children: [
                Expanded(
                  child: TextField(
                    controller: _paidCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Paid Amount (optional)'),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: DropdownButtonFormField<int>(
                    value: _selectedPaymentSystemId,
                    decoration: const InputDecoration(labelText: 'Payment System'),
                    items: _paymentSystems
                        .map<DropdownMenuItem<int>>((ps) => DropdownMenuItem<int>(
                              value: ps['id'],
                              child: Text(ps['name']?.toString() ?? 'Payment System'),
                            ))
                        .toList(),
                    onChanged: (v) => setState(() => _selectedPaymentSystemId = v),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              height: 48,
              child: ElevatedButton(
                onPressed: _submit,
                child: const Text('Create Booking'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
