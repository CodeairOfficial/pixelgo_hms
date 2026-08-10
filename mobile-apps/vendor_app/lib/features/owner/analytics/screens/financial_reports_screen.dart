import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class FinancialReportsScreen extends StatefulWidget {
  const FinancialReportsScreen({super.key});

  @override
  State<FinancialReportsScreen> createState() => _FinancialReportsScreenState();
}

class _FinancialReportsScreenState extends State<FinancialReportsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  Map<String, dynamic> _data = {};

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/financial');
      setState(() {
        _data = res;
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
      appBar: AppBar(title: const Text('Financial Reports')),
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
                      _Stat('Total Revenue', _data['total_revenue']),
                      _Stat('Restaurant Revenue', _data['restaurant_revenue']),
                      _Stat('Bar Revenue', _data['bar_revenue']),
                      _Stat('Pending Receivables', _data['pending_receivables']),
                      _Stat('Refunds', _data['refunds']),
                    ],
                  ),
                  const SizedBox(height: 16),
                  if (_data['recent_transactions'] is List)
                    Card(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Padding(
                            padding: EdgeInsets.all(12.0),
                            child: Text('Recent Transactions', style: TextStyle(fontWeight: FontWeight.bold)),
                          ),
                          const Divider(height: 1),
                          ListView.separated(
                            shrinkWrap: true,
                            physics: const NeverScrollableScrollPhysics(),
                            itemCount: (_data['recent_transactions'] as List).length,
                            separatorBuilder: (_, __) => const Divider(height: 1),
                            itemBuilder: (ctx, i) {
                              final t = _data['recent_transactions'][i];
                              return ListTile(
                                dense: true,
                                title: Text('${t['trx'] ?? ''} • ${t['amount'] ?? 0}'),
                                subtitle: Text('${t['details'] ?? ''} • ${t['created_at'] ?? ''}'),
                              );
                            },
                          ),
                        ],
                      ),
                    )
                ],
              ),
            ),
    );
  }
}

class _Stat extends StatelessWidget {
  final String label;
  final dynamic value;
  const _Stat(this.label, this.value);
  @override
  Widget build(BuildContext context) {
    return Chip(label: Text('$label: ${value ?? 0}'));
  }
}
