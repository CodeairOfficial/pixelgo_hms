import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

// Group 9: rebuilt on the real staff POS data + KOT endpoint. The old
// screen had 6 hardcoded tables (T-01..P-02, fake order values), 6
// hardcoded menu items, and a FIRE button that only showed a success
// snackbar and cleared the cart — no order was ever created, so nothing
// reached the KDS. This loads live tables + menu, posts a real KOT
// (POST /pos/kot/fire), and shows the real KOT number from the response.
class PosKotScreen extends StatefulWidget {
  const PosKotScreen({super.key});

  @override
  State<PosKotScreen> createState() => _PosKotScreenState();
}

class _PosKotScreenState extends State<PosKotScreen> {
  final ApiClient _api = ApiClient();
  List<Map<String, dynamic>> _tables = [];
  List<Map<String, dynamic>> _menuItems = [];
  Map<int, String> _categories = {};
  // item id -> qty in the cart.
  final Map<int, int> _cart = {};
  int? _selectedTableId;
  bool _loading = true;
  String? _error;
  bool _firing = false;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/pos');
      if (!mounted) return;
      final cats = asMapList(res is Map ? res['categories'] : null);
      setState(() {
        _tables = asMapList(res is Map ? res['tables'] : null);
        _menuItems = asMapList(res is Map ? res['foodItems'] : null);
        _categories = {
          for (final c in cats)
            if (c['id'] is int) c['id'] as int: (c['name']?.toString() ?? ''),
        };
        _loading = false;
        _error = null;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _error = e.toString();
      });
    }
  }

  String _categoryOf(Map<String, dynamic> item) {
    final group = item['group'];
    if (group is Map && group['name'] != null) return group['name'].toString();
    final catId = item['category_id'];
    if (catId is int && _categories.containsKey(catId)) return _categories[catId]!;
    return '';
  }

  Map<String, dynamic>? _menuItem(int id) {
    for (final m in _menuItems) {
      if (m['id'] == id) return m;
    }
    return null;
  }

  double _cartTotal() {
    var total = 0.0;
    _cart.forEach((id, qty) {
      final item = _menuItem(id);
      if (item != null) {
        total += (double.tryParse(item['price']?.toString() ?? '') ?? 0) * qty;
      }
    });
    return total;
  }

  Future<void> _fireKot() async {
    if (_selectedTableId == null || _cart.isEmpty) return;
    setState(() => _firing = true);
    try {
      final res = await _api.post('/pos/kot/fire', {
        'table_id': _selectedTableId,
        'items': _cart.entries
            .map((e) => {'item_id': e.key, 'qty': e.value})
            .toList(),
      });
      if (!mounted) return;
      final kotNumber = (res is Map ? res['kot_number']?.toString() : null) ?? 'KOT';
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('$kotNumber fired to Kitchen Display System (KDS).'),
          backgroundColor: MistralColors.green,
        ),
      );
      setState(() {
        _cart.clear();
        _firing = false;
      });
      await _fetch();
    } catch (e) {
      if (!mounted) return;
      setState(() => _firing = false);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(e.toString())),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.steel950,
      appBar: AppBar(
        title: const Text('POS & KOT Table Operations'),
        backgroundColor: MistralColors.steel950,
        elevation: 0,
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh_rounded, color: MistralColors.yellow),
            tooltip: 'Refresh',
            onPressed: () => _fetch(),
          ),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Text(_error!, style: const TextStyle(color: MistralColors.muted)),
                      const SizedBox(height: 12),
                      ElevatedButton(onPressed: () => _fetch(), child: const Text('Retry')),
                    ],
                  ),
                )
              : Row(
                  children: [
                    // Left: Table Selector & Menu Grid
                    Expanded(
                      flex: 6,
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Padding(
                            padding: EdgeInsets.symmetric(horizontal: 14.0, vertical: 8.0),
                            child: Text('SELECT DINING TABLE:', style: TextStyle(color: MistralColors.yellow, fontWeight: FontWeight.bold, fontSize: 11, letterSpacing: 1.0)),
                          ),
                          SizedBox(
                            height: 90,
                            child: ListView.builder(
                              scrollDirection: Axis.horizontal,
                              padding: const EdgeInsets.symmetric(horizontal: 12),
                              itemCount: _tables.length,
                              itemBuilder: (context, index) {
                                final table = _tables[index];
                                final isSelected = _selectedTableId == table['id'];
                                final occupied = table['is_occupied'] == true ||
                                    table['is_occupied'] == 1 ||
                                    ((table['open_order_total'] as num?) ?? 0) > 0;
                                final orderVal = (table['open_order_total'] as num?) ?? 0;

                                Color borderColor = isSelected
                                    ? MistralColors.yellow
                                    : occupied
                                        ? MistralColors.red
                                        : MistralColors.green;

                                return GestureDetector(
                                  onTap: () => setState(() => _selectedTableId = table['id'] as int?),
                                  child: Container(
                                    width: 110,
                                    margin: const EdgeInsets.only(right: 10),
                                    padding: const EdgeInsets.all(10),
                                    decoration: BoxDecoration(
                                      color: isSelected ? MistralColors.surface : MistralColors.surface,
                                      border: Border.all(color: borderColor, width: isSelected ? 2.0 : 1.0),
                                      borderRadius: BorderRadius.circular(14),
                                    ),
                                    child: Column(
                                      crossAxisAlignment: CrossAxisAlignment.start,
                                      mainAxisAlignment: MainAxisAlignment.center,
                                      children: [
                                        Text(table['name']?.toString() ?? 'Table', style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold, fontSize: 12), maxLines: 1),
                                        const SizedBox(height: 4),
                                        Row(
                                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                          children: [
                                            Text('${table['capacity'] ?? ''} Seats', style: const TextStyle(color: MistralColors.muted, fontSize: 10)),
                                            Container(
                                              padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                                              decoration: BoxDecoration(
                                                color: borderColor.withOpacity(0.2),
                                                borderRadius: BorderRadius.circular(6),
                                              ),
                                              child: Text(occupied ? 'OCC' : 'VAC', style: TextStyle(color: borderColor, fontSize: 9, fontWeight: FontWeight.bold)),
                                            ),
                                          ],
                                        ),
                                        if (orderVal > 0)
                                          Text('₹${orderVal.toStringAsFixed(0)}', style: const TextStyle(color: MistralColors.yellow, fontSize: 10)),
                                      ],
                                    ),
                                  ),
                                );
                              },
                            ),
                          ),
                          const Divider(color: MistralColors.line),
                          const Padding(
                            padding: EdgeInsets.symmetric(horizontal: 14.0, vertical: 4.0),
                            child: Text('RESTAURANT MENU:', style: TextStyle(color: MistralColors.yellow, fontWeight: FontWeight.bold, fontSize: 11, letterSpacing: 1.0)),
                          ),
                          Expanded(
                            child: GridView.builder(
                              padding: const EdgeInsets.all(12),
                              gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                                crossAxisCount: 2,
                                childAspectRatio: 2.2,
                                crossAxisSpacing: 10,
                                mainAxisSpacing: 10,
                              ),
                              itemCount: _menuItems.length,
                              itemBuilder: (context, index) {
                                final item = _menuItems[index];
                                final cat = _categoryOf(item);
                                return InkWell(
                                  onTap: () {
                                    if (_selectedTableId == null) {
                                      ScaffoldMessenger.of(context).showSnackBar(
                                        const SnackBar(content: Text('Please select a dining table first!')),
                                      );
                                      return;
                                    }
                                    setState(() => _cart[item['id'] as int] = (_cart[item['id'] as int] ?? 0) + 1);
                                  },
                                  child: Container(
                                    padding: const EdgeInsets.all(10),
                                    decoration: BoxDecoration(
                                      color: MistralColors.surface,
                                      border: Border.all(color: MistralColors.line),
                                      borderRadius: BorderRadius.circular(14),
                                    ),
                                    child: Column(
                                      crossAxisAlignment: CrossAxisAlignment.start,
                                      mainAxisAlignment: MainAxisAlignment.center,
                                      children: [
                                        Text(item['name']?.toString() ?? '', style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold, fontSize: 12), maxLines: 1),
                                        const SizedBox(height: 4),
                                        Row(
                                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                          children: [
                                            Text('₹${item['price'] ?? 0}', style: const TextStyle(color: MistralColors.yellow, fontWeight: FontWeight.bold, fontSize: 13)),
                                            Text(cat, style: const TextStyle(color: MistralColors.muted, fontSize: 10)),
                                            const Icon(Icons.add_circle_rounded, size: 22, color: MistralColors.yellow),
                                          ],
                                        ),
                                      ],
                                    ),
                                  ),
                                );
                              },
                            ),
                          ),
                        ],
                      ),
                    ),

                    // Right: Active KOT Sidebar
                    Expanded(
                      flex: 4,
                      child: Container(
                        color: MistralColors.surface,
                        padding: const EdgeInsets.all(14),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              'Active KOT Cart (${_selectedTableId != null ? 'Table ${_tables.firstWhere((t) => t['id'] == _selectedTableId, orElse: () => <String, dynamic>{})['name'] ?? ''}' : 'No Table Selected'})',
                              style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold, fontSize: 14),
                            ),
                            const Divider(color: MistralColors.line),
                            Expanded(
                              child: _cart.isEmpty
                                  ? const Center(child: Text('No items in KOT cart.', style: TextStyle(color: MistralColors.muted)))
                                  : ListView.builder(
                                      itemCount: _cart.length,
                                      itemBuilder: (context, idx) {
                                        final id = _cart.keys.elementAt(idx);
                                        final qty = _cart[id]!;
                                        final item = _menuItem(id);
                                        return ListTile(
                                          dense: true,
                                          title: Text('${qty}x ${item?['name'] ?? 'Item'}', style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.w600)),
                                          subtitle: Text('₹${item?['price'] ?? 0} each', style: const TextStyle(color: MistralColors.yellow)),
                                          trailing: IconButton(
                                            icon: const Icon(Icons.delete_outline_rounded, color: MistralColors.red, size: 18),
                                            onPressed: () => setState(() => _cart.remove(id)),
                                          ),
                                        );
                                      },
                                    ),
                            ),
                            const Divider(color: MistralColors.line),
                            Text('Total: ₹${_cartTotal().toStringAsFixed(2)}', style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold)),
                            const SizedBox(height: 8),
                            ElevatedButton.icon(
                              style: ElevatedButton.styleFrom(
                                backgroundColor: MistralColors.yellow,
                                minimumSize: const Size(double.infinity, 48),
                              ),
                              icon: const Icon(Icons.local_fire_department_rounded, color: MistralColors.ink),
                              label: Text(_firing ? 'FIRING...' : 'FIRE KOT TO KITCHEN KDS', style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold, fontSize: 12)),
                              onPressed: (_cart.isEmpty || _selectedTableId == null || _firing) ? null : _fireKot,
                            ),
                          ],
                        ),
                      ),
                    ),
                  ],
                ),
    );
  }
}
