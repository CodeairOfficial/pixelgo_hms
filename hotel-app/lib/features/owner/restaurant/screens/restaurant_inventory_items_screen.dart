import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantInventoryItemsScreen extends StatefulWidget {
  const RestaurantInventoryItemsScreen({super.key});

  @override
  State<RestaurantInventoryItemsScreen> createState() => _RestaurantInventoryItemsScreenState();
}

class _RestaurantInventoryItemsScreenState extends State<RestaurantInventoryItemsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _items = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/restaurant/inventory-item');
      setState(() {
        _items = res['inventoryItems']?['data'] ?? res['inventoryItems'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm({Map<String, dynamic>? item}) async {
    final nameCtrl = TextEditingController(text: item?['name']?.toString() ?? '');
    final unitCtrl = TextEditingController(text: item?['unit']?.toString() ?? '');
    final minStockCtrl = TextEditingController(text: item?['min_stock']?.toString() ?? '0');
    final maxStockCtrl = TextEditingController(text: item?['max_stock']?.toString() ?? '0');
    await showDialog(
      context: context,
      builder: (c) => AlertDialog(
        title: Text(item == null ? 'Add Inventory Item' : 'Edit Inventory Item'),
        content: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Name')),
              TextField(controller: unitCtrl, decoration: const InputDecoration(labelText: 'Unit (e.g., kg, pcs)')),
              Row(
                children: [
                  Expanded(child: TextField(controller: minStockCtrl, decoration: const InputDecoration(labelText: 'Min Stock'), keyboardType: TextInputType.number)),
                  const SizedBox(width: 8),
                  Expanded(child: TextField(controller: maxStockCtrl, decoration: const InputDecoration(labelText: 'Max Stock'), keyboardType: TextInputType.number)),
                ],
              ),
            ],
          ),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              try {
                if (nameCtrl.text.trim().isEmpty) {
                  ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Name is required')));
                  return;
                }
                final payload = {
                  'name': nameCtrl.text.trim(),
                  'unit': unitCtrl.text.trim(),
                  'min_stock': double.tryParse(minStockCtrl.text.trim()) ?? 0,
                  'max_stock': double.tryParse(maxStockCtrl.text.trim()) ?? 0,
                };
                if (item == null) {
                  await _api.post('/restaurant/inventory-item/save', payload);
                } else {
                  await _api.post('/restaurant/inventory-item/save/${item['id']}', payload);
                }
                if (mounted) Navigator.pop(c);
                await _fetch();
              } catch (e) {
                if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
              }
            },
            child: Text(item == null ? 'Add' : 'Save'),
          ),
        ],
      ),
    );
  }

  Future<void> _delete(int id) async {
    try {
      await _api.post('/restaurant/inventory-item/delete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Inventory Items'),
        actions: [
          IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add)),
          IconButton(
            tooltip: 'Seed From Menu',
            onPressed: () async {
              try {
                await _api.post('/restaurant/inventory-item/seed-from-menu', {});
                await _fetch();
                if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Seeded from menu')));
              } catch (e) {
                if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
              }
            },
            icon: const Icon(Icons.auto_fix_high),
          ),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _items.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final it = _items[i];
                  return ListTile(
                    title: Text(it['name'] ?? ''),
                    subtitle: Text('Unit: ${it['unit'] ?? ''} • Min: ${it['min_stock'] ?? 0} • Max: ${it['max_stock'] ?? 0}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(onPressed: () => _openForm(item: it), icon: const Icon(Icons.edit)),
                        IconButton(
                          icon: const Icon(Icons.delete, color: Colors.redAccent),
                          onPressed: () async {
                            final ok = await showDialog<bool>(
                              context: context,
                              builder: (c) => AlertDialog(
                                title: const Text('Delete Item'),
                                content: const Text('Are you sure you want to delete this inventory item?'),
                                actions: [
                                  TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                                  ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Delete')),
                                ],
                              ),
                            );
                            if (ok == true) _delete(it['id']);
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
