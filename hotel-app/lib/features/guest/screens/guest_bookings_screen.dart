import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../../../core/api/api_client.dart';

class GuestBookingsScreen extends StatefulWidget {
  const GuestBookingsScreen({super.key});

  @override
  State<GuestBookingsScreen> createState() => _GuestBookingsScreenState();
}

class _GuestBookingsScreenState extends State<GuestBookingsScreen>
    with SingleTickerProviderStateMixin {
  final ApiClient _api = ApiClient();
  late final TabController _tab;

  bool _loadingRequests = true;
  bool _loadingBookings = true;
  String? _requestError;
  String? _bookingError;
  List<dynamic> _requests = [];
  List<dynamic> _bookings = [];

  @override
  void initState() {
    super.initState();
    _tab = TabController(length: 2, vsync: this);
    _loadAll();
  }

  @override
  void dispose() {
    _tab.dispose();
    super.dispose();
  }

  Future<void> _loadAll() => Future.wait([_loadRequests(), _loadBookings()]).then((_) {});

  Future<void> _loadRequests() async {
    setState(() {
      _loadingRequests = true;
      _requestError = null;
    });
    try {
      final res = await _api.getRaw('/api/booking-request/history');
      final list = res is Map && res['booking_requests'] is List
          ? res['booking_requests']
          : (res is List ? res : []);
      if (mounted) {
        setState(() {
          _requests = list;
          _loadingRequests = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _loadingRequests = false;
          _requestError = e.toString().replaceFirst('Exception: ', '');
        });
      }
    }
  }

  Future<void> _loadBookings() async {
    setState(() {
      _loadingBookings = true;
      _bookingError = null;
    });
    try {
      final res = await _api.getRaw('/api/booking/history');
      final list = res is Map
          ? (res['bookings'] is Map && res['bookings']['data'] is List
              ? res['bookings']['data']
              : (res['bookings'] is List ? res['bookings'] : []))
          : (res is List ? res : []);
      if (mounted) {
        setState(() {
          _bookings = list;
          _loadingBookings = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _loadingBookings = false;
          _bookingError = e.toString().replaceFirst('Exception: ', '');
        });
      }
    }
  }

  Future<void> _cancelRequest(int id) async {
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Cancel Request?'),
        content: const Text('This will withdraw your booking request.'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Keep')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: Colors.red),
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Cancel'),
          ),
        ],
      ),
    );
    if (confirmed != true) return;

    try {
      await _api.postRaw('/api/booking-request/delete/$id', {});
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Request canceled')));
      _loadRequests();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString().replaceFirst('Exception: ', ''))),
        );
      }
    }
  }

  String _fmtDate(dynamic raw) {
    if (raw == null) return '';
    final dt = DateTime.tryParse(raw.toString());
    return dt == null ? raw.toString() : DateFormat('d MMM y').format(dt);
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('My Bookings'),
        bottom: TabBar(
          controller: _tab,
          tabs: const [
            Tab(text: 'Requests'),
            Tab(text: 'Confirmed'),
          ],
        ),
      ),
      body: TabBarView(
        controller: _tab,
        children: [
          _buildRequestsList(),
          _buildBookingsList(),
        ],
      ),
    );
  }

  Widget _buildRequestsList() {
    if (_loadingRequests) return const Center(child: CircularProgressIndicator());
    if (_requestError != null) return _errorView(_requestError!, _loadRequests);
    if (_requests.isEmpty) return _emptyView('No booking requests yet');

    return RefreshIndicator(
      onRefresh: _loadRequests,
      child: ListView.builder(
        padding: const EdgeInsets.all(16),
        itemCount: _requests.length,
        itemBuilder: (ctx, i) {
          final r = _requests[i] as Map;
          final owner = r['owner'] is Map ? r['owner'] as Map : {};
          final setting = owner['hotel_setting'] is Map ? owner['hotel_setting'] as Map : {};
          final name = setting['name']?.toString() ?? owner['fullname']?.toString() ?? 'Hotel';
          final status = (r['status']?.toString() ?? '0');
          final isPending = status == '0' || status == '2';

          return Card(
            margin: const EdgeInsets.only(bottom: 12),
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Expanded(child: Text(name, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16))),
                      _statusChip(status),
                    ],
                  ),
                  const SizedBox(height: 8),
                  Row(children: [
                    const Icon(Icons.calendar_today, size: 14, color: Colors.grey),
                    const SizedBox(width: 6),
                    Text('${_fmtDate(r['check_in'])} → ${_fmtDate(r['check_out'])}'),
                  ]),
                  const SizedBox(height: 4),
                  Row(children: [
                    const Icon(Icons.person, size: 14, color: Colors.grey),
                    const SizedBox(width: 6),
                    Text('${r['total_adult']} adults · ${r['total_child']} children'),
                  ]),
                  const Divider(height: 20),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text('Total: ${r['total_amount'] ?? '0'}',
                          style: const TextStyle(fontWeight: FontWeight.bold)),
                      if (isPending)
                        TextButton(
                          onPressed: () => _cancelRequest(r['id'] as int),
                          child: const Text('Cancel', style: TextStyle(color: Colors.red)),
                        ),
                    ],
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }

  Widget _buildBookingsList() {
    if (_loadingBookings) return const Center(child: CircularProgressIndicator());
    if (_bookingError != null) return _errorView(_bookingError!, _loadBookings);
    if (_bookings.isEmpty) return _emptyView('No confirmed bookings yet');

    return RefreshIndicator(
      onRefresh: _loadBookings,
      child: ListView.builder(
        padding: const EdgeInsets.all(16),
        itemCount: _bookings.length,
        itemBuilder: (ctx, i) {
          final b = _bookings[i] as Map;
          final owner = b['owner'] is Map ? b['owner'] as Map : {};
          final setting = owner['hotel_setting'] is Map ? owner['hotel_setting'] as Map : {};
          final name = setting['name']?.toString() ?? owner['fullname']?.toString() ?? 'Hotel';
          return Card(
            margin: const EdgeInsets.only(bottom: 12),
            child: ListTile(
              title: Text(name, style: const TextStyle(fontWeight: FontWeight.bold)),
              subtitle: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const SizedBox(height: 4),
                  Text('${_fmtDate(b['check_in'])} → ${_fmtDate(b['check_out'])}'),
                  if (b['total_amount'] != null) Text('Total: ${b['total_amount']}'),
                ],
              ),
              trailing: _statusChip(b['status']?.toString() ?? '1'),
            ),
          );
        },
      ),
    );
  }

  Widget _statusChip(String status) {
    Color color;
    String label;
    switch (status) {
      case '1':
        color = Colors.green;
        label = 'Confirmed';
        break;
      case '2':
        color = Colors.orange;
        label = 'Pending';
        break;
      case '3':
        color = Colors.red;
        label = 'Rejected';
        break;
      case '4':
        color = Colors.grey;
        label = 'Completed';
        break;
      default:
        color = Colors.blue;
        label = 'New';
    }
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.1),
        borderRadius: BorderRadius.circular(8),
      ),
      child: Text(label, style: TextStyle(color: color, fontSize: 12, fontWeight: FontWeight.w600)),
    );
  }

  Widget _emptyView(String msg) => Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.event_busy, size: 64, color: Colors.grey),
            const SizedBox(height: 12),
            Text(msg, style: const TextStyle(color: Colors.grey, fontSize: 15)),
          ],
        ),
      );

  Widget _errorView(String err, VoidCallback onRetry) => Center(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, color: Colors.red, size: 48),
              const SizedBox(height: 12),
              Text(err, textAlign: TextAlign.center, style: const TextStyle(color: Colors.red)),
              const SizedBox(height: 12),
              ElevatedButton(onPressed: onRetry, child: const Text('Retry')),
            ],
          ),
        ),
      );
}
