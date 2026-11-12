import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class TodaysCheckinScreen extends StatefulWidget {
  const TodaysCheckinScreen({super.key});

  @override
  State<TodaysCheckinScreen> createState() => _TodaysCheckinScreenState();
}

class _TodaysCheckinScreenState extends State<TodaysCheckinScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _items = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/booking/todays/check-in');
      if (mounted) {
        setState(() {
          _items = res['bookings']['data'] ?? res['bookings'] ?? [];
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

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    return Scaffold(
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Today\'s Check-Ins', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: _items.isEmpty
                    ? const Center(child: Text('No check-ins for today'))
                    : ListView.separated(
                        itemCount: _items.length,
                        separatorBuilder: (c, i) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          final b = _items[index];
                          final guest = b['guest']?['name'] ?? b['guest_name'] ?? 'Guest';
                          final rooms = b['total_room'] ?? b['activeBookedRooms']?.length ?? 0;
                          return ListTile(
                            leading: const CircleAvatar(child: Icon(Icons.login)),
                            title: Text(guest),
                            // Group 10 (VB-AK-04): the endpoint returns
                            // key_status (1 = given); key_handover_status
                            // does not exist anywhere, so every booking
                            // showed "Not Given".
                            subtitle: Text('Rooms: $rooms • Key: ${b['key_status'] == 1 ? 'Given' : 'Not Given'}'),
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
