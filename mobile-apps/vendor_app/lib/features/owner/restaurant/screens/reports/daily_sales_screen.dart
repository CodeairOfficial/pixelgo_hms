import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class DailySalesScreen extends StatefulWidget {
  const DailySalesScreen({super.key});

  @override
  State<DailySalesScreen> createState() => _DailySalesScreenState();
}

class _DailySalesScreenState extends State<DailySalesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _date;
  Map<String, dynamic> _data = {};

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final qs = (_date != null && _date!.isNotEmpty) ? '?date=${Uri.encodeComponent(_date!)}' : '';
      final res = await _api.get('/restaurant/report/daily-sales$qs');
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
    final totals = _data['totals'] ?? {};
    final orders = List<Map<String, dynamic>>.from(_data['orders'] ?? []);
    return SingleChildScrollView(
      padding: const EdgeInsets.all(24.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('Restaurant Daily Sales', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
          const SizedBox(height: 12),
          Row(
            children: [
              Expanded(
                child: TextField(
                  decoration: const InputDecoration(labelText: 'Date (YYYY-MM-DD)', border: OutlineInputBorder()),
                  onChanged: (v) => _date = v,
                ),
              ),
              const SizedBox(width: 12),
              ElevatedButton(onPressed: () { setState(() => _loading = true); _fetch(); }, child: const Text('Filter')),
            ],
          ),
          const SizedBox(height: 16),
          Wrap(
            spacing: 16,
            runSpacing: 16,
            children: [
              _StatChip(label: 'Total Orders', value: '${totals['count'] ?? orders.length}'),
              _StatChip(label: 'Gross', value: '${totals['gross'] ?? 0}'),
              _StatChip(label: 'Discounts', value: '${totals['discounts'] ?? 0}'),
              _StatChip(label: 'Net', value: '${totals['net'] ?? 0}'),
            ],
          ),
          const SizedBox(height: 16),
          Card(
            child: ListView.separated(
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              itemCount: orders.length,
              separatorBuilder: (c, i) => const Divider(height: 1),
              itemBuilder: (context, index) {
                final o = orders[index];
                return ListTile(
                  leading: const CircleAvatar(child: Icon(Icons.receipt_long)),
                  title: Text('Order #${o['id'] ?? ''}'),
                  subtitle: Text('Items: ${o['items_count'] ?? 0}'),
                  trailing: Text('${o['grand_total'] ?? o['total_amount'] ?? 0}', style: const TextStyle(fontWeight: FontWeight.bold)),
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}

class _StatChip extends StatelessWidget {
  final String label;
  final String value;
  const _StatChip({required this.label, required this.value});
  @override
  Widget build(BuildContext context) {
    return Chip(label: Text('$label: $value'));
  }
}
