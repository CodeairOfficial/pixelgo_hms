import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class GuestAnalyticsScreen extends StatefulWidget {
  const GuestAnalyticsScreen({super.key});

  @override
  State<GuestAnalyticsScreen> createState() => _GuestAnalyticsScreenState();
}

class _GuestAnalyticsScreenState extends State<GuestAnalyticsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _from;
  String? _to;
  Map<String, dynamic> _data = {};

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final params = <String, String>{};
      if (_from != null && _from!.isNotEmpty) params['from'] = _from!;
      if (_to != null && _to!.isNotEmpty) params['to'] = _to!;
      final qs = params.entries.map((e) => '${Uri.encodeComponent(e.key)}=${Uri.encodeComponent(e.value)}').join('&');
      final res = await _api.get('/analytics/guests${qs.isNotEmpty ? '?$qs' : ''}');
      if (mounted) {
        setState(() {
          _data = res;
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

    final totalGuests = _data['totalGuests']?.toString() ?? '0';
    final repeatGuests = _data['repeatGuests']?.toString() ?? '0';
    final avgSpend = _data['avgSpend']?.toString() ?? '0';
    final topGuests = List<Map<String, dynamic>>.from(_data['topGuests'] ?? []);

    return SingleChildScrollView(
      padding: const EdgeInsets.all(24.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('Guest Analytics', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
          const SizedBox(height: 16),
          Row(
            children: [
              Expanded(
                child: TextField(
                  decoration: const InputDecoration(labelText: 'From (YYYY-MM-DD)', border: OutlineInputBorder()),
                  onChanged: (v) => _from = v,
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: TextField(
                  decoration: const InputDecoration(labelText: 'To (YYYY-MM-DD)', border: OutlineInputBorder()),
                  onChanged: (v) => _to = v,
                ),
              ),
              const SizedBox(width: 12),
              ElevatedButton(onPressed: () { setState(() => _loading = true); _fetch(); }, child: const Text('Filter')),
            ],
          ),
          const SizedBox(height: 24),
          GridView.count(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            crossAxisCount: MediaQuery.of(context).size.width > 800 ? 3 : 1,
            crossAxisSpacing: 16,
            mainAxisSpacing: 16,
            childAspectRatio: 2.4,
            children: [
              _StatCard(title: 'Total Guests', value: totalGuests, icon: Icons.groups, color: MistralColors.blue),
              _StatCard(title: 'Repeat Guests', value: repeatGuests, icon: Icons.repeat, color: MistralColors.orange),
              _StatCard(title: 'Average Spend', value: avgSpend, icon: Icons.attach_money, color: MistralColors.green),
            ],
          ),
          const SizedBox(height: 24),
          const Text('Top Guests', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
          const SizedBox(height: 8),
          Card(
            child: ListView.separated(
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              itemCount: topGuests.length,
              separatorBuilder: (c, i) => const Divider(height: 1),
              itemBuilder: (context, index) {
                final g = topGuests[index];
                return ListTile(
                  leading: CircleAvatar(child: Text('${index + 1}')),
                  title: Text('Guest #${g['guest_id']}'),
                  trailing: Text('${g['total_paid'] ?? 0}'),
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}

class _StatCard extends StatelessWidget {
  final String title;
  final String value;
  final IconData icon;
  final Color color;
  const _StatCard({required this.title, required this.value, required this.icon, required this.color});
  @override
  Widget build(BuildContext context) {
    return Card(
      elevation: 2,
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(color: color.withAlpha(25), borderRadius: BorderRadius.circular(12)),
              child: Icon(icon, color: color, size: 32),
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Text(title, style: const TextStyle(color: MistralColors.muted, fontSize: 14)),
                  const SizedBox(height: 4),
                  Text(value, style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
