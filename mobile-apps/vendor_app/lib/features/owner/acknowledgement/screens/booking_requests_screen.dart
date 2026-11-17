import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class BookingRequestsScreen extends StatefulWidget {
  const BookingRequestsScreen({super.key});

  @override
  State<BookingRequestsScreen> createState() => _BookingRequestsScreenState();
}

class _BookingRequestsScreenState extends State<BookingRequestsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _requests = [];
  int _page = 1;
  bool _hasMore = true;
  bool _paging = false;
  final _searchCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  @override
  void dispose() {
    _searchCtrl.dispose();
    super.dispose();
  }

  Future<void> _fetch() async {
    try {
      final params = <String, String>{'page': _page.toString()};
      if (_searchCtrl.text.trim().isNotEmpty) params['search'] = _searchCtrl.text.trim();
      final qs = params.entries.map((e) => '${e.key}=${Uri.encodeComponent(e.value)}').join('&');
      final res = await _api.get('/booking/requests?$qs');
      final list = res['bookingRequests'] ?? {};
      final rows = list['data'] ?? [];
      final currentPage = int.tryParse(list['current_page']?.toString() ?? '') ?? _page;
      final lastPage = int.tryParse(list['last_page']?.toString() ?? '') ?? currentPage;
      if (mounted) {
        setState(() {
          if (_page == 1) {
            _requests = rows;
          } else {
            _requests = [..._requests, ...rows];
          }
          _hasMore = currentPage < lastPage;
          _loading = false;
          _paging = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _refresh() async {
    setState(() {
      _loading = true;
      _page = 1;
      _hasMore = true;
    });
    await _fetch();
  }

  Future<void> _loadMore() async {
    if (_paging || !_hasMore) return;
    setState(() {
      _paging = true;
      _page += 1;
    });
    await _fetch();
  }

  Future<void> _approve(int id) async {
    try {
      final data = await _api.get('/booking/request/detail/$id');
      final bookingRequest = data['bookingRequest'];
      final paymentSystems = (data['paymentSystems'] as List?) ?? [];
      final roomAvailability = (data['roomAvailability'] as Map?) ?? {};
      if (bookingRequest == null) {
        if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Invalid booking request')));
        return;
      }

      final paidAmountCtrl = TextEditingController(text: '0');
      int? selectedPaymentSystemId;
      if (paymentSystems.isNotEmpty) {
        selectedPaymentSystemId = paymentSystems.first['id'];
      }

      final ok = await showDialog<bool>(
        context: context,
        builder: (c) => StatefulBuilder(
          builder: (c, setModalState) => AlertDialog(
            title: const Text('Approve Request'),
            content: SingleChildScrollView(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text('Check-in: ${bookingRequest['check_in'] ?? ''}'),
                  Text('Check-out: ${bookingRequest['check_out'] ?? ''}'),
                  const SizedBox(height: 12),
                  TextField(
                    controller: paidAmountCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Paid Amount (optional)'),
                  ),
                  if (paymentSystems.isNotEmpty)
                    DropdownButtonFormField<int>(
                      value: selectedPaymentSystemId,
                      decoration: const InputDecoration(labelText: 'Payment System'),
                      items: paymentSystems
                          .map<DropdownMenuItem<int>>((ps) => DropdownMenuItem<int>(
                                value: ps['id'],
                                child: Text(ps['name']?.toString() ?? 'Payment System'),
                              ))
                          .toList(),
                      onChanged: (v) => setModalState(() => selectedPaymentSystemId = v),
                    ),
                  const SizedBox(height: 12),
                  const Text('Rooms will be auto-assigned based on availability.', style: TextStyle(color: MistralColors.muted)),
                ],
              ),
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
              ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Approve')),
            ],
          ),
        ),
      );
      if (ok != true) return;

      final checkIn = DateTime.tryParse(bookingRequest['check_in']?.toString() ?? '');
      final checkOut = DateTime.tryParse(bookingRequest['check_out']?.toString() ?? '');
      if (checkIn == null || checkOut == null) {
        if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Invalid date range')));
        return;
      }

      String mmddyyyy(DateTime d) {
        final mm = d.month.toString().padLeft(2, '0');
        final dd = d.day.toString().padLeft(2, '0');
        return '$mm/$dd/${d.year}';
      }

      String ymd(DateTime d) {
        final mm = d.month.toString().padLeft(2, '0');
        final dd = d.day.toString().padLeft(2, '0');
        return '${d.year}-$mm-$dd';
      }

      List<DateTime> nights = [];
      var day = DateTime(checkIn.year, checkIn.month, checkIn.day);
      final endExclusive = DateTime(checkOut.year, checkOut.month, checkOut.day);
      while (day.isBefore(endExclusive)) {
        nights.add(day);
        day = day.add(const Duration(days: 1));
      }

      final roomAssignments = <String>[];
      final requestDetails = (bookingRequest['booking_request_details'] as List?) ?? (bookingRequest['bookingRequestDetails'] as List?) ?? [];

      for (final rd in requestDetails) {
        final rtId = rd['room_type_id'];
        final requiredRooms = int.tryParse(rd['number_of_rooms']?.toString() ?? '') ?? 0;
        final availability = roomAvailability[rtId.toString()] ?? roomAvailability[rtId] ?? {};
        final rooms = (availability['rooms'] as List?) ?? [];
        for (final date in nights) {
          final dateKey = ymd(date);
          final availableForDate = rooms.where((r) {
            final booked = (r['booked_dates'] as List?) ?? [];
            return !booked.map((e) => e.toString()).contains(dateKey);
          }).toList();

          if (availableForDate.length < requiredRooms) {
            if (mounted) {
              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(content: Text('Not enough available rooms for room type $rtId on $dateKey')),
              );
            }
            return;
          }

          final selectedRooms = availableForDate.take(requiredRooms).toList();
          for (final r in selectedRooms) {
            roomAssignments.add('${r['id']}-${mmddyyyy(date)}');
          }
        }
      }

      final paidAmount = double.tryParse(paidAmountCtrl.text.trim()) ?? 0;
      final payload = <String, dynamic>{
        'booking_request_id': id,
        'room': roomAssignments,
      };
      if (paidAmount > 0) {
        payload['paid_amount'] = paidAmount;
        if (selectedPaymentSystemId != null) {
          payload['payment_system_id'] = selectedPaymentSystemId;
        }
      }

      await _api.post('/booking/assign-room', payload);
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  Future<void> _cancel(int id) async {
    try {
      await _api.post('/booking/request/cancel/$id', {});
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    return Scaffold(
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Booking Requests', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            TextField(
              controller: _searchCtrl,
              decoration: InputDecoration(
                hintText: 'Search guest (email/username)...',
                prefixIcon: const Icon(Icons.search),
                suffixIcon: IconButton(
                  icon: const Icon(Icons.clear),
                  onPressed: () {
                    _searchCtrl.clear();
                    _refresh();
                  },
                ),
              ),
              onSubmitted: (_) => _refresh(),
            ),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: _requests.isEmpty
                    ? const Center(child: Text('No booking requests found'))
                    : ListView.separated(
                        itemCount: _requests.length + (_hasMore ? 1 : 0),
                        separatorBuilder: (c, i) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          if (index >= _requests.length) {
                            return Padding(
                              padding: const EdgeInsets.all(16),
                              child: Center(
                                child: _paging
                                    ? const CircularProgressIndicator()
                                    : OutlinedButton(onPressed: _loadMore, child: const Text('Load more')),
                              ),
                            );
                          }
                          final r = _requests[index];
                          final guest = r['user']?['username'] ?? r['user']?['email'] ?? 'Guest';
                          final rooms = r['total_room'] ?? 0;
                          return ListTile(
                            leading: const CircleAvatar(child: Icon(Icons.mail_outline)),
                            title: Text('$guest'),
                            subtitle: Text('Check-in: ${r['check_in'] ?? '--'} • Check-out: ${r['check_out'] ?? '--'} • Rooms: $rooms'),
                            trailing: Wrap(
                              spacing: 8,
                              children: [
                                TextButton(
                                  onPressed: () => _cancel(r['id']),
                                  child: const Text('Reject', style: TextStyle(color: MistralColors.red)),
                                ),
                                ElevatedButton(
                                  onPressed: () => _approve(r['id']),
                                  child: const Text('Approve'),
                                ),
                              ],
                            ),
                          );
                        },
                      ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
