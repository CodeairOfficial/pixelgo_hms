import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class InventoryConsumptionScreen extends StatefulWidget {
  const InventoryConsumptionScreen({super.key});

  @override
  State<InventoryConsumptionScreen> createState() => _InventoryConsumptionScreenState();
}

class _InventoryConsumptionScreenState extends State<InventoryConsumptionScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<Map<String, dynamic>> _rows = [];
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
          '/restaurant/report/inventory-consumption?from=${_fmt(_from)}&to=${_fmt(_to)}');
      if (mounted) {
        setState(() {
          // Backend returns a paginator under 'movements'.
          final mv = res['movements'];
          final list = mv is Map ? mv['data'] : mv;
          _rows = List<Map<String, dynamic>>.from(list ?? []);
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
    return Padding(
      padding: const EdgeInsets.all(24.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('Inventory Consumption', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
          const SizedBox(height: 12),
          _dateFilterRow(),
          const SizedBox(height: 16),
          Card(
            child: _rows.isEmpty
                ? const Padding(padding: EdgeInsets.all(24.0), child: Text('No data available'))
                : DataTable(
                    columns: const [
                      DataColumn(label: Text('Item')),
                      DataColumn(label: Text('Qty Used')),
                      DataColumn(label: Text('Unit')),
                    ],
                    rows: _rows
                        .map(
                          (r) => DataRow(cells: [
                            DataCell(Text(r['item_name']?.toString() ?? '')),
                            DataCell(Text(r['qty_used']?.toString() ?? '0')),
                            DataCell(Text(r['unit']?.toString() ?? '')),
                          ]),
                        )
                        .toList(),
                  ),
          ),
        ],
      ),
    );
  }
}
