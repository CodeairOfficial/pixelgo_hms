import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class SubscriptionScreen extends StatefulWidget {
  const SubscriptionScreen({super.key});

  @override
  State<SubscriptionScreen> createState() => _SubscriptionScreenState();
}

class _SubscriptionScreenState extends State<SubscriptionScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  Map<String, dynamic> _financial = {};
  List<dynamic> _withdraws = [];
  Map<String, dynamic> _pricing = {};

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final fin = await _api.get('/financial/');
      final wh = await _api.get('/withdraw/history');
      final pr = await _api.get('/pricing');
      setState(() {
        _financial = fin;
        _withdraws = wh['history']?['data'] ?? wh['history'] ?? [];
        _pricing = pr;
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
      appBar: AppBar(title: const Text('Subscription & Billing')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : SingleChildScrollView(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Wrap(
                    spacing: 12,
                    runSpacing: 12,
                    children: [
                      Chip(label: Text('Total Revenue: ${_financial['total_revenue'] ?? 0}')),
                      Chip(label: Text('Pending Receivables: ${_financial['pending_receivables'] ?? 0}')),
                      Chip(label: Text('Refunds: ${_financial['refunds'] ?? 0}')),
                    ],
                  ),
                  const SizedBox(height: 16),
                  Card(
                    child: ListTile(
                      leading: const Icon(Icons.workspace_premium),
                      title: Text('Plan: ${_pricing['plan_name'] ?? 'N/A'}'),
                      subtitle: Text('Active Modules: ${_pricing['active_modules']?.toString() ?? 'N/A'}'),
                    ),
                  ),
                  const SizedBox(height: 16),
                  const Text('Payout History', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  Card(
                    child: ListView.separated(
                      shrinkWrap: true,
                      physics: const NeverScrollableScrollPhysics(),
                      itemCount: _withdraws.length,
                      separatorBuilder: (_, __) => const Divider(height: 1),
                      itemBuilder: (ctx, i) {
                        final h = _withdraws[i];
                        return ListTile(
                          dense: true,
                          title: Text('${h['amount'] ?? 0} • ${h['method']?['name'] ?? h['method_name'] ?? ''}'),
                          subtitle: Text(h['created_at']?.toString() ?? ''),
                          trailing: Chip(label: Text(h['status_text']?.toString() ?? h['status']?.toString() ?? '')),
                        );
                      },
                    ),
                  )
                ],
              ),
            ),
    );
  }
}
