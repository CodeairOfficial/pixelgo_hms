import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class PendingCheckInsScreen extends StatefulWidget {
  const PendingCheckInsScreen({super.key});

  @override
  State<PendingCheckInsScreen> createState() => _PendingCheckInsScreenState();
}

class _PendingCheckInsScreenState extends State<PendingCheckInsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _items = [];
  String? _alertText;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/booking/pending/check-in');
      if (mounted) {
        setState(() {
          _items = res['bookings']['data'] ?? res['bookings'] ?? [];
          _alertText = res['alertText'];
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
            const Text('Pending Check-Ins', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            if (_alertText != null) Padding(padding: const EdgeInsets.only(top: 8.0, bottom: 8.0), child: Text(_alertText!, style: const TextStyle(color: MistralColors.orange))),
            const SizedBox(height: 8),
            Expanded(
              child: Card(
                child: _items.isEmpty
                    ? const Center(child: Text('No pending check-ins'))
                    : ListView.separated(
                        itemCount: _items.length,
                        separatorBuilder: (c, i) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          final b = _items[index];
                          final guest = b['guest']?['name'] ?? b['guest_name'] ?? 'Guest';
                          final rooms = b['total_room'] ?? b['activeBookedRooms']?.length ?? 0;
                          return ListTile(
                            leading: const CircleAvatar(child: Icon(Icons.report_gmailerrorred)),
                            title: Text(guest),
                            subtitle: Text('Check-in: ${b['check_in'] ?? '--'} • Rooms: $rooms'),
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
