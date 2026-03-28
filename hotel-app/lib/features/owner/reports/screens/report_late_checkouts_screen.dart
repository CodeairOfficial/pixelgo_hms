import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class ReportLateCheckoutsScreen extends StatefulWidget {
  const ReportLateCheckoutsScreen({super.key});

  @override
  State<ReportLateCheckoutsScreen> createState() => _ReportLateCheckoutsScreenState();
}

class _ReportLateCheckoutsScreenState extends State<ReportLateCheckoutsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _rows = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/report/late-checkouts');
      setState(() {
        _rows = res['bookings']?['data'] ?? res['bookings'] ?? [];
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
      appBar: AppBar(title: const Text('Late Checkouts')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _rows.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final b = _rows[i];
                  final guest = b['guest']?['name'] ?? b['user']?['fullname'] ?? b['guest_name_snapshot'] ?? 'Guest';
                  final hrs = b['late_checkout_hours'] ?? b['grace_exceeded_hours'] ?? '';
                  return ListTile(
                    leading: const CircleAvatar(child: Icon(Icons.timer_off)),
                    title: Text('$guest • ${b['room_numbers'] ?? ''}'),
                    subtitle: Text('Exceeded by ${hrs.toString()} hours • ${b['checkout_time'] ?? ''}'),
                    trailing: Text('#${b['id'] ?? ''}'),
                  );
                },
              ),
            ),
    );
  }
}
