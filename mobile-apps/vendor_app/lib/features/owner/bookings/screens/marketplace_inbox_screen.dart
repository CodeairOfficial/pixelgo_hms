import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Phase 8 (A5): marketplace orders inbox.
///
/// Lists pending booking requests (request-mode vendors) and confirmed
/// marketplace bookings with guest details, from one call:
///   GET /marketplace-inbox
/// Reject posts to the existing cancel endpoint. Accept reuses the
/// existing room-assignment flow: fetch the request detail, auto-assign
/// the first free rooms per night, then POST /booking/assign-room.
class MarketplaceInboxScreen extends StatefulWidget {
  const MarketplaceInboxScreen({super.key});

  @override
  State<MarketplaceInboxScreen> createState() => _MarketplaceInboxScreenState();
}

class _MarketplaceInboxScreenState extends State<MarketplaceInboxScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<dynamic> _requests = [];
  List<dynamic> _bookings = [];
  Map<String, dynamic> _counts = {};

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _loadError = null;
    });
    try {
      final res = await _api.get('/marketplace-inbox');
      if (!mounted) return;
      final data = res is Map ? res : {};
      final bookings = data['bookings'];
      setState(() {
        _requests = (data['requests'] as List?) ?? [];
        _bookings = bookings is Map ? ((bookings['data'] as List?) ?? []) : [];
        _counts =
            (data['counts'] as Map?)?.map(
              (k, v) => MapEntry(k.toString(), v),
            ) ??
            {};
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _loadError = e.toString();
      });
    }
  }

  Future<void> _reject(int id) async {
    try {
      await _api.post('/booking/request/cancel/$id', {});
      if (!mounted) return;
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(const SnackBar(content: Text('Request rejected.')));
      await _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(
          context,
        ).showSnackBar(SnackBar(content: Text('Reject failed: $e')));
      }
    }
  }

  Future<void> _accept(Map<String, dynamic> req) async {
    final id = req['id'];
    try {
      final data = await _api.get('/booking/request/detail/$id');
      final bookingRequest = data is Map ? data['bookingRequest'] : null;
      final roomAvailability =
          (data is Map ? data['roomAvailability'] as Map? : null) ?? {};
      if (bookingRequest == null) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Could not load request detail.')),
          );
        }
        return;
      }
      final checkIn = DateTime.tryParse(
        bookingRequest['check_in']?.toString() ?? '',
      );
      final checkOut = DateTime.tryParse(
        bookingRequest['check_out']?.toString() ?? '',
      );
      if (checkIn == null || checkOut == null) return;
      String ymd(DateTime d) =>
          '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';
      String mdy(DateTime d) =>
          '${d.month.toString().padLeft(2, '0')}/${d.day.toString().padLeft(2, '0')}/${d.year}';

      final nights = <DateTime>[];
      var day = DateTime(checkIn.year, checkIn.month, checkIn.day);
      final end = DateTime(checkOut.year, checkOut.month, checkOut.day);
      while (day.isBefore(end)) {
        nights.add(day);
        day = day.add(const Duration(days: 1));
      }

      final assignments = <String>[];
      final details =
          (bookingRequest['booking_request_details'] as List?) ??
          (bookingRequest['bookingRequestDetails'] as List?) ??
          [];
      for (final rd in details) {
        final rtId = rd['room_type_id'];
        final required =
            int.tryParse(rd['number_of_rooms']?.toString() ?? '') ?? 0;
        final availability =
            roomAvailability[rtId.toString()] ?? roomAvailability[rtId] ?? {};
        final rooms = (availability['rooms'] as List?) ?? [];
        for (final date in nights) {
          final key = ymd(date);
          final free = rooms.where((r) {
            final booked = (r['booked_dates'] as List?) ?? [];
            return !booked.map((e) => e.toString()).contains(key);
          }).toList();
          if (free.length < required) {
            if (mounted) {
              ScaffoldMessenger.of(context).showSnackBar(
                SnackBar(
                  content: Text('No free rooms for type $rtId on $key.'),
                ),
              );
            }
            return;
          }
          for (final r in free.take(required)) {
            assignments.add('${r['id']}-${mdy(date)}');
          }
        }
      }

      await _api.post('/booking/assign-room', {
        'booking_request_id': id,
        'room': assignments,
      });
      if (!mounted) return;
      ScaffoldMessenger.of(
        context,
      ).showSnackBar(const SnackBar(content: Text('Request accepted.')));
      await _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(
          context,
        ).showSnackBar(SnackBar(content: Text('Accept failed: $e')));
      }
    }
  }

  String _guest(Map<String, dynamic> g) {
    final name = (g['name'] ?? '').toString();
    final email = (g['email'] ?? '').toString();
    return name.isEmpty ? email : '$name${email.isEmpty ? '' : ' · $email'}';
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    if (_loadError != null) {
      return Center(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Text('Could not load inbox: $_loadError'),
            const SizedBox(height: 12),
            ElevatedButton(onPressed: _fetch, child: const Text('Retry')),
          ],
        ),
      );
    }
    return Scaffold(
      body: RefreshIndicator(
        onRefresh: _fetch,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            const Text(
              'Marketplace Inbox',
              style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 4),
            Text(
              '${_counts['pending_requests'] ?? 0} pending requests · ${_counts['marketplace_bookings'] ?? 0} marketplace bookings',
              style: const TextStyle(color: Colors.grey),
            ),
            const SizedBox(height: 16),
            const Text(
              'Pending requests',
              style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
            ),
            const SizedBox(height: 8),
            if (_requests.isEmpty)
              const Card(child: ListTile(title: Text('No pending requests.')))
            else
              ..._requests.map((r) {
                final req = Map<String, dynamic>.from(r as Map);
                final guest = Map<String, dynamic>.from(req['guest'] ?? {});
                final rooms = (req['rooms'] as List?) ?? [];
                return Card(
                  child: Padding(
                    padding: const EdgeInsets.all(12),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          _guest(guest),
                          style: const TextStyle(fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(height: 4),
                        Text('${req['check_in']} → ${req['check_out']}'),
                        Text(
                          rooms
                              .map(
                                (e) =>
                                    '${e['rooms']} × ${e['room_type'] ?? 'Room'}',
                              )
                              .join(', '),
                        ),
                        const SizedBox(height: 8),
                        Row(
                          children: [
                            Expanded(
                              child: ElevatedButton(
                                onPressed: () => _accept(req),
                                child: const Text('Accept'),
                              ),
                            ),
                            const SizedBox(width: 8),
                            Expanded(
                              child: OutlinedButton(
                                onPressed: () => _reject(req['id'] as int),
                                child: const Text('Reject'),
                              ),
                            ),
                          ],
                        ),
                      ],
                    ),
                  ),
                );
              }),
            const SizedBox(height: 16),
            const Text(
              'Marketplace bookings',
              style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
            ),
            const SizedBox(height: 8),
            if (_bookings.isEmpty)
              const Card(
                child: ListTile(title: Text('No marketplace bookings yet.')),
              )
            else
              ..._bookings.map((b) {
                final booking = Map<String, dynamic>.from(b as Map);
                final guest = Map<String, dynamic>.from(booking['guest'] ?? {});
                return Card(
                  child: ListTile(
                    title: Text(_guest(guest)),
                    subtitle: Text(
                      '${booking['booking_number'] ?? ''} · ${booking['channel'] ?? ''}\n'
                      '${booking['check_in']} → ${booking['check_out']}',
                    ),
                    trailing: Text(
                      '₹${booking['total_amount'] ?? 0}',
                      style: const TextStyle(fontWeight: FontWeight.bold),
                    ),
                    isThreeLine: true,
                  ),
                );
              }),
          ],
        ),
      ),
    );
  }
}
