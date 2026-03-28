import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantPurchaseReceiptsScreen extends StatefulWidget {
  const RestaurantPurchaseReceiptsScreen({super.key});

  @override
  State<RestaurantPurchaseReceiptsScreen> createState() => _RestaurantPurchaseReceiptsScreenState();
}

class _RestaurantPurchaseReceiptsScreenState extends State<RestaurantPurchaseReceiptsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _purchases = [];
  List<dynamic> _suppliers = [];
  List<dynamic> _inventory = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/restaurant/purchase');
      setState(() {
        _purchases = res['purchases']?['data'] ?? res['purchases'] ?? [];
        _suppliers = res['suppliers'] ?? [];
        _inventory = res['inventoryItems'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm({Map<String, dynamic>? purchase}) async {
    int? supplierId = purchase?['supplier_id'];
    String? itemId;
    final qtyCtrl = TextEditingController();
    final costCtrl = TextEditingController();
    final noteCtrl = TextEditingController(text: purchase?['note']?.toString() ?? '');
    final items = <Map<String, dynamic>>[];
    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: Text(purchase == null ? 'Add Purchase' : 'Edit Purchase'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                DropdownButtonFormField<int>(
                  value: supplierId,
                  items: _suppliers.map<DropdownMenuItem<int>>((s) => DropdownMenuItem(value: s['id'], child: Text(s['name'] ?? 'Supplier'))).toList(),
                  onChanged: (v) => setModal(() => supplierId = v),
                  decoration: const InputDecoration(labelText: 'Supplier'),
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: DropdownButtonFormField<String>(
                        value: itemId,
                        items: _inventory.map<DropdownMenuItem<String>>((it) => DropdownMenuItem(value: it['id'].toString(), child: Text(it['name'] ?? 'Item'))).toList(),
                        onChanged: (v) => setModal(() => itemId = v),
                        decoration: const InputDecoration(labelText: 'Inventory Item'),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(child: TextField(controller: qtyCtrl, decoration: const InputDecoration(labelText: 'Qty'), keyboardType: TextInputType.number)),
                    const SizedBox(width: 8),
                    Expanded(child: TextField(controller: costCtrl, decoration: const InputDecoration(labelText: 'Cost'), keyboardType: TextInputType.number)),
                    IconButton(
                      icon: const Icon(Icons.add_circle, color: Colors.green),
                      onPressed: () {
                        if (itemId != null && qtyCtrl.text.isNotEmpty) {
                          setModal(() {
                            items.add({
                              'inventory_item_id': int.tryParse(itemId!),
                              'quantity': double.tryParse(qtyCtrl.text) ?? 0,
                              'cost': double.tryParse(costCtrl.text) ?? 0,
                            });
                            itemId = null;
                            qtyCtrl.clear();
                            costCtrl.clear();
                          });
                        }
                      },
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                if (items.isNotEmpty)
                  SizedBox(
                    height: 160,
                    child: ListView.builder(
                      itemCount: items.length,
                      itemBuilder: (ctx, i) {
                        final it = items[i];
                        final name = _inventory.firstWhere(
                          (x) => x['id'] == it['inventory_item_id'],
                          orElse: () => {'name': 'Item'},
                        )['name'];
                        return ListTile(
                          dense: true,
                          title: Text('$name • Qty ${it['quantity']} • Cost ${it['cost']}'),
                          trailing: IconButton(
                            icon: const Icon(Icons.close),
                            onPressed: () => setModal(() => items.removeAt(i)),
                          ),
                        );
                      },
                    ),
                  ),
                TextField(controller: noteCtrl, decoration: const InputDecoration(labelText: 'Note')),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                try {
                  if (supplierId == null || items.isEmpty) {
                    ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Supplier and at least one item are required')));
                    return;
                  }
                  final payload = {
                    'supplier_id': supplierId,
                    'items': items,
                    'note': noteCtrl.text.trim(),
                  };
                  if (purchase == null) {
                    await _api.post('/restaurant/purchase/save', payload);
                  } else {
                    await _api.post('/restaurant/purchase/update/${purchase['id']}', payload);
                  }
                  if (mounted) Navigator.pop(c);
                  await _fetch();
                } catch (e) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
                }
              },
              child: Text(purchase == null ? 'Add' : 'Save'),
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _delete(int id) async {
    try {
      await _api.post('/restaurant/purchase/delete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Purchase Receipts'),
        actions: [IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add))],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _purchases.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final p = _purchases[i];
                  final supplier = p['supplier']?['name'] ?? 'Supplier';
                  final total = p['total_cost'] ?? p['grand_total'] ?? 0;
                  return ListTile(
                    leading: const CircleAvatar(child: Icon(Icons.shopping_cart)),
                    title: Text('$supplier • $total'),
                    subtitle: Text(p['note'] ?? ''),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(icon: const Icon(Icons.edit), onPressed: () => _openForm(purchase: p)),
                        IconButton(
                          icon: const Icon(Icons.delete, color: Colors.redAccent),
                          onPressed: () async {
                            final ok = await showDialog<bool>(
                              context: context,
                              builder: (c) => AlertDialog(
                                title: const Text('Delete Purchase'),
                                content: const Text('Are you sure you want to delete this receipt?'),
                                actions: [
                                  TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                                  ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Delete')),
                                ],
                              ),
                            );
                            if (ok == true) _delete(p['id']);
                          },
                        )
                      ],
                    ),
                  );
                },
              ),
            ),
    );
  }
}
