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

  DateTime _from = DateTime(DateTime.now().year, DateTime.now().month, 1);
  DateTime _to = DateTime.now();

  String _fmt(DateTime d) =>
      '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

  Future<void> _pickDate(bool isFrom) async {
    final picked = await showDatePicker(
      context: context,
      initialDate: isFrom ? _from : _to,
      firstDate: DateTime(2020),
      lastDate: DateTime.now().add(const Duration(days: 365)),
    );
    if (picked != null) {
      setState(() {
        if (isFrom) {
          _from = picked;
        } else {
          _to = picked;
        }
      });
    }
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/financial?from=${_fmt(_from)}&to=${_fmt(_to)}');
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
                  Row(
                    children: [
                      OutlinedButton(
                        onPressed: () => _pickDate(true),
                        child: Text('From: ${_fmt(_from)}'),
                      ),
                      const SizedBox(width: 8),
                      OutlinedButton(
                        onPressed: () => _pickDate(false),
                        child: Text('To: ${_fmt(_to)}'),
                      ),
                      const SizedBox(width: 8),
                      ElevatedButton(
                          onPressed: _fetch, child: const Text('Apply')),
                    ],
                  ),
                  const SizedBox(height: 16),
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
