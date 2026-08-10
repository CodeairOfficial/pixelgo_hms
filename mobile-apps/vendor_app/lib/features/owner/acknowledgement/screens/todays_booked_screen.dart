import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class TodaysBookedScreen extends StatefulWidget {
  const TodaysBookedScreen({super.key});

  @override
  State<TodaysBookedScreen> createState() => _TodaysBookedScreenState();
}

class _TodaysBookedScreenState extends State<TodaysBookedScreen> {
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
      final res = await _api.get('/booking/todays/booked-room');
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
            const Text('Today\'s Booked Rooms', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: _items.isEmpty
                    ? const Center(child: Text('No bookings found for today'))
                    : ListView.separated(
                        itemCount: _items.length,
                        separatorBuilder: (c, i) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          final b = _items[index];
                          final guest = b['guest']?['name'] ?? b['guest_name'] ?? 'Guest';
                          final totalRooms = b['total_room'] ?? b['activeBookedRooms']?.length ?? 0;
                          return ListTile(
                            leading: const CircleAvatar(child: Icon(Icons.today)),
                            title: Text(guest),
                            subtitle: Text('Check-in: ${b['check_in'] ?? '--'} • Rooms: $totalRooms'),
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
