import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class ReportLoyaltyTrackingScreen extends StatefulWidget {
  const ReportLoyaltyTrackingScreen({super.key});

  @override
  State<ReportLoyaltyTrackingScreen> createState() => _ReportLoyaltyTrackingScreenState();
}

class _ReportLoyaltyTrackingScreenState extends State<ReportLoyaltyTrackingScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  Map<String, dynamic> _insights = {};
  List<dynamic> _guests = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/report/loyalty-tracking');
      setState(() {
        _insights = res['insights'] ?? {};
        _guests = res['loyalGuests']?['data'] ?? res['loyalGuests'] ?? [];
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
      appBar: AppBar(title: const Text('Loyalty Tracking')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Wrap(
                    spacing: 12,
                    runSpacing: 12,
                    children: [
                      Chip(label: Text('Loyal Guests: ${_insights['total_loyal_guests'] ?? 0}')),
                      Chip(label: Text('Repeat Bookings: ${_insights['total_repeat_bookings'] ?? 0}')),
                      Chip(label: Text('Total Waived: ${_insights['total_loyalty_waivers'] ?? 0}')),
                    ],
                  ),
                  const SizedBox(height: 12),
                  Expanded(
                    child: Card(
                      child: ListView.separated(
                        itemCount: _guests.length,
                        separatorBuilder: (_, __) => const Divider(height: 1),
                        itemBuilder: (ctx, i) {
                          final g = _guests[i];
                          final name = g['user']?['fullname'] ?? g['guest']?['name'] ?? 'Guest';
                          final count = g['booking_count'] ?? 0;
                          final waived = g['total_waived'] ?? 0;
                          return ListTile(
                            leading: CircleAvatar(child: Text('${i + 1}')),
                            title: Text(name),
                            subtitle: Text('Bookings: $count • Waived: $waived'),
                            trailing: Text(g['last_booking']?.toString() ?? ''),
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
