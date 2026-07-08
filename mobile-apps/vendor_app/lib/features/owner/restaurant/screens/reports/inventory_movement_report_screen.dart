import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class InventoryMovementReportScreen extends StatefulWidget {
  const InventoryMovementReportScreen({super.key});

  @override
  State<InventoryMovementReportScreen> createState() => _InventoryMovementReportScreenState();
}

class _InventoryMovementReportScreenState extends State<InventoryMovementReportScreen> {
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
      final res = await _api.get('/restaurant/report/movement-summary');
      setState(() {
        _rows = res['rows'] ?? res['items'] ?? [];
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
      appBar: AppBar(title: const Text('Inventory Movement Summary')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : ListView.separated(
              itemCount: _rows.length,
              separatorBuilder: (_, __) => const Divider(height: 1),
              itemBuilder: (ctx, i) {
                final r = _rows[i];
                final name = r['name'] ?? r['item_name'] ?? 'Item';
                final inQty = r['in_qty'] ?? r['stock_in'] ?? 0;
                final outQty = r['out_qty'] ?? r['stock_out'] ?? 0;
                final balance = r['balance'] ?? (inQty - outQty);
                return ListTile(
                  title: Text(name),
                  subtitle: Text('In: $inQty • Out: $outQty'),
                  trailing: Text('Bal: $balance', style: const TextStyle(fontWeight: FontWeight.bold)),
                );
              },
            ),
    );
  }
}
