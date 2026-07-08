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

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/restaurant/report/inventory-consumption');
      if (mounted) {
        setState(() {
          _rows = List<Map<String, dynamic>>.from(res['rows'] ?? res['items'] ?? []);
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
