import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class BookingRequestsScreen extends StatefulWidget {
  const BookingRequestsScreen({super.key});

  @override
  State<BookingRequestsScreen> createState() => _BookingRequestsScreenState();
}

class _BookingRequestsScreenState extends State<BookingRequestsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _requests = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.post('/booking-requests', {});
      if (mounted) {
        setState(() {
          _requests = res['requests']['data'] ?? res['requests'] ?? [];
          _loading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _approve(int id) async {
    try {
      await _api.post('/approve-request/$id', {});
      _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  Future<void> _cancel(int id) async {
    try {
      await _api.post('/cancel-request/$id', {});
      _fetch();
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
            Expanded(
              child: Card(
                child: _requests.isEmpty
                    ? const Center(child: Text('No booking requests found'))
                    : ListView.separated(
                        itemCount: _requests.length,
                        separatorBuilder: (c, i) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          final r = _requests[index];
                          final guest = r['guest']?['name'] ?? r['guest_name'] ?? 'Guest';
                          final rooms = r['total_room'] ?? r['rooms']?.length ?? 0;
                          return ListTile(
                            leading: const CircleAvatar(child: Icon(Icons.mail_outline)),
                            title: Text('$guest'),
                            subtitle: Text('Check-in: ${r['check_in'] ?? '--'} • Check-out: ${r['check_out'] ?? '--'} • Rooms: $rooms'),
                            trailing: Wrap(
                              spacing: 8,
                              children: [
                                TextButton(
                                  onPressed: () => _cancel(r['id']),
                                  child: const Text('Reject', style: TextStyle(color: Colors.red)),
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
