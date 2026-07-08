import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class OrderTypeSummaryScreen extends StatefulWidget {
  const OrderTypeSummaryScreen({super.key});

  @override
  State<OrderTypeSummaryScreen> createState() => _OrderTypeSummaryScreenState();
}

class _OrderTypeSummaryScreenState extends State<OrderTypeSummaryScreen> {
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
      final res = await _api.get('/restaurant/report/order-type-summary');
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
    final types = Map<String, dynamic>.from(_data['types'] ?? {});
    final entries = types.entries.toList();
    return Padding(
      padding: const EdgeInsets.all(24.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('Order Type Summary', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
          const SizedBox(height: 16),
          Card(
            child: ListView.separated(
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              itemCount: entries.length,
              separatorBuilder: (c, i) => const Divider(height: 1),
              itemBuilder: (context, index) {
                final e = entries[index];
                final name = e.key;
                final val = Map<String, dynamic>.from(e.value ?? {});
                return ListTile(
                  leading: const CircleAvatar(child: Icon(Icons.category)),
                  title: Text(name.toUpperCase()),
                  subtitle: Text('Orders: ${val['count'] ?? 0}'),
                  trailing: Text('${val['amount'] ?? 0}', style: const TextStyle(fontWeight: FontWeight.bold)),
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}
