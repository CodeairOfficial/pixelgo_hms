import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class UpcomingCheckoutsScreen extends StatefulWidget {
  const UpcomingCheckoutsScreen({super.key});

  @override
  State<UpcomingCheckoutsScreen> createState() => _UpcomingCheckoutsScreenState();
}

class _UpcomingCheckoutsScreenState extends State<UpcomingCheckoutsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  Map<String, dynamic> _grouped = {};

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/booking/upcoming/checkout');
      if (mounted) {
        setState(() {
          _grouped = Map<String, dynamic>.from(res['bookings'] ?? {});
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
    final dates = _grouped.keys.toList()..sort();
    return Scaffold(
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Upcoming Check-Outs', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: dates.isEmpty
                    ? const Center(child: Text('No upcoming check-outs'))
                    : ListView.builder(
                        itemCount: dates.length,
                        itemBuilder: (context, index) {
                          final date = dates[index];
                          final list = List<dynamic>.from(_grouped[date] ?? []);
                          return ExpansionTile(
                            title: Text(date),
                            children: list.map((b) {
                              final guest = b['guest']?['name'] ?? b['guest_name'] ?? 'Guest';
                              final rooms = b['total_room'] ?? b['activeBookedRooms']?.length ?? 0;
                              return ListTile(
                                title: Text(guest),
                                subtitle: Text('Rooms: $rooms'),
                              );
                            }).toList(),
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
