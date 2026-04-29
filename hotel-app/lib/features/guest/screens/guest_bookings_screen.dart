import 'package:flutter/material.dart';
import '../../../core/api/api_client.dart';

class GuestBookingsScreen extends StatefulWidget {
  const GuestBookingsScreen({super.key});

  @override
  State<GuestBookingsScreen> createState() => _GuestBookingsScreenState();
}

class _GuestBookingsScreenState extends State<GuestBookingsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _bookings = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/booking/history');
      if (!mounted) return;
      setState(() {
        _bookings = res['bookings']?['data'] ?? res['bookings'] ?? [];
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  List<dynamic> _filterByTab(String type) {
    return _bookings.where((b) {
      final status = (b['status'] ?? '').toString().toLowerCase();
      if (type == 'Cancelled') return status.contains('cancel');
      if (type == 'Completed') return status.contains('complete') || status.contains('checked_out') || status.contains('checkedout');
      return !status.contains('cancel') && !status.contains('complete') && !status.contains('checked_out') && !status.contains('checkedout');
    }).toList();
  }

  Color _statusColor(String status) {
    final s = status.toLowerCase();
    if (s.contains('cancel')) return Colors.red;
    if (s.contains('complete') || s.contains('checked_out') || s.contains('checkedout')) return Colors.blueGrey;
    return Colors.green;
  }

  Future<void> _openDetails(dynamic booking) async {
    final id = booking['id'];
    if (id == null) return;
    try {
      final res = await _api.get('/booking/detail/$id');
      if (!mounted) return;
      final detail = res['booking'] ?? {};
      showDialog(
        context: context,
        builder: (ctx) => AlertDialog(
          title: Text((detail['booking_number'] ?? 'Booking').toString()),
          content: Text('Status: ${(detail['status'] ?? '').toString()}'),
          actions: [TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Close'))],
        ),
      );
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Widget _buildList(String type) {
    final list = _filterByTab(type);
    if (_loading) return const Center(child: CircularProgressIndicator());
    if (list.isEmpty) return const Center(child: Text('No bookings'));

    return RefreshIndicator(
      onRefresh: _fetch,
      child: ListView.builder(
        padding: const EdgeInsets.all(16),
        itemCount: list.length,
        itemBuilder: (context, index) {
          final b = list[index];
          final owner = b['owner'] ?? {};
          final setting = owner is Map ? (owner['hotel_setting'] ?? owner['hotelSetting'] ?? {}) : {};
          final hotelName = setting is Map ? (setting['name'] ?? 'Hotel').toString() : 'Hotel';
          final status = (b['status'] ?? '').toString();
          final checkIn = (b['check_in'] ?? '').toString();
          final checkOut = (b['check_out'] ?? '').toString();
          final total = (b['total_amount'] ?? '').toString();

          return Card(
            child: Padding(
              padding: const EdgeInsets.all(16.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Expanded(
                        child: Text(
                          hotelName,
                          style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 18),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                        decoration: BoxDecoration(
                          color: _statusColor(status).withOpacity(0.08),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Text(status.isEmpty ? 'N/A' : status, style: TextStyle(color: _statusColor(status), fontSize: 12)),
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      const Icon(Icons.calendar_today, size: 16, color: Colors.grey),
                      const SizedBox(width: 8),
                      Expanded(child: Text([checkIn, checkOut].where((s) => s.isNotEmpty).join(' → '))),
                    ],
                  ),
                  const Divider(height: 24),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text('Total: $total', style: const TextStyle(fontWeight: FontWeight.bold)),
                      OutlinedButton(
                        onPressed: () => _openDetails(b),
                        child: const Text('View Details'),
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

  @override
  Widget build(BuildContext context) {
    return DefaultTabController(
      length: 3,
      child: Scaffold(
        appBar: AppBar(
          title: const Text('My Bookings'),
          bottom: const TabBar(
            tabs: [
              Tab(text: 'Upcoming'),
              Tab(text: 'Completed'),
              Tab(text: 'Cancelled'),
            ],
          ),
        ),
        body: TabBarView(
          children: [
            _buildList('Upcoming'),
            _buildList('Completed'),
            _buildList('Cancelled'),
          ],
        ),
      ),
    );
  }
}
