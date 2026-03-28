import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class ParkingHistoryScreen extends StatefulWidget {
  const ParkingHistoryScreen({super.key});

  @override
  State<ParkingHistoryScreen> createState() => _ParkingHistoryScreenState();
}

class _ParkingHistoryScreenState extends State<ParkingHistoryScreen> {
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
      final res = await _api.get('/parking/history');
      setState(() {
        _items = res['history']?['data'] ?? res['history'] ?? res['items'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Parking History')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _items.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final h = _items[i];
                  final plate = h['plate'] ?? h['vehicle_plate'] ?? 'Vehicle';
                  final slot = h['slot']?['name'] ?? h['slot_name'] ?? '';
                  return ListTile(
                    leading: const CircleAvatar(child: Icon(Icons.history)),
                    title: Text('$plate • $slot'),
                    subtitle: Text('In: ${h['entry_time'] ?? ''}\nOut: ${h['exit_time'] ?? ''}'),
                  );
                },
              ),
            ),
    );
  }
}
