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

  Widget _dateFilterRow() {
    return Row(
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
        ElevatedButton(onPressed: _fetch, child: const Text('Apply')),
      ],
    );
  }

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get(
          '/restaurant/report/movement-summary?from=${_fmt(_from)}&to=${_fmt(_to)}');
      setState(() {
        // Backend returns one row per item under 'summary'.
        _rows = res['summary'] ?? [];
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
          : Column(
              children: [
                Padding(
                  padding: const EdgeInsets.all(12.0),
                  child: _dateFilterRow(),
                ),
                Expanded(
                  child: ListView.separated(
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
                ),
              ],
            ),
    );
  }
}
