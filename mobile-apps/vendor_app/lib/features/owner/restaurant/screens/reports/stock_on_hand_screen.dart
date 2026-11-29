import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class StockOnHandScreen extends StatefulWidget {
  const StockOnHandScreen({super.key});

  @override
  State<StockOnHandScreen> createState() => _StockOnHandScreenState();
}

class _StockOnHandScreenState extends State<StockOnHandScreen> {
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
      final res = await _api.get('/restaurant/report/stock-on-hand');
      if (mounted) {
        setState(() {
          // Backend returns a paginator under 'items'; the rows
          // carry name/current_qty, the table reads item_name /
          // qty_on_hand.
          final it = res['items'];
          final list = it is Map ? it['data'] : it;
          _rows = List<Map<String, dynamic>>.from((list ?? []).map((r) => {
                'item_name': r['name'],
                'qty_on_hand': r['current_qty'],
                'unit': r['unit'],
              }));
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
          const Text('Stock On Hand', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
          const SizedBox(height: 16),
          Card(
            child: _rows.isEmpty
                ? const Padding(padding: EdgeInsets.all(24.0), child: Text('No data available'))
                : DataTable(
                    columns: const [
                      DataColumn(label: Text('Item')),
                      DataColumn(label: Text('On Hand')),
                      DataColumn(label: Text('Unit')),
                    ],
                    rows: _rows
                        .map(
                          (r) => DataRow(cells: [
                            DataCell(Text(r['item_name']?.toString() ?? '')),
                            DataCell(Text(r['qty_on_hand']?.toString() ?? '0')),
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
