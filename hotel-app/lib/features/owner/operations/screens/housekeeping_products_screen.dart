import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class HousekeepingProductsScreen extends StatefulWidget {
  const HousekeepingProductsScreen({super.key});

  @override
  State<HousekeepingProductsScreen> createState() => _HousekeepingProductsScreenState();
}

class _HousekeepingProductsScreenState extends State<HousekeepingProductsScreen> {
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
      final res = await _api.get('/housekeeping/products');
      setState(() {
        _items = res['products']?['data'] ?? res['products'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm({Map<String, dynamic>? item}) async {
    final nameCtrl = TextEditingController(text: item?['product_name']?.toString() ?? '');
    final qtyCtrl = TextEditingController(text: item?['quantity']?.toString() ?? '');
    final unitCtrl = TextEditingController(text: item?['unit']?.toString() ?? '');
    await showDialog(
      context: context,
      builder: (c) => AlertDialog(
        title: Text(item == null ? 'Add Product' : 'Edit Product'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Product Name')),
            TextField(controller: qtyCtrl, decoration: const InputDecoration(labelText: 'Quantity'), keyboardType: TextInputType.number),
            TextField(controller: unitCtrl, decoration: const InputDecoration(labelText: 'Unit (optional)')),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              try {
                final payload = {
                  'product_name': nameCtrl.text.trim(),
                  'quantity': int.tryParse(qtyCtrl.text.trim()) ?? 0,
                  'unit': unitCtrl.text.trim().isEmpty ? null : unitCtrl.text.trim(),
                };
                if (item == null) {
                  await _api.post('/housekeeping/products/store', payload);
                } else {
                  await _api.post('/housekeeping/products/update/${item['id']}', payload);
                }
                if (mounted) Navigator.pop(c);
                await _fetch();
              } catch (e) {
                if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
              }
            },
            child: const Text('Save'),
          ),
        ],
      ),
    );
  }

  Future<void> _delete(int id) async {
    try {
      await _api.post('/housekeeping/products/delete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Housekeeping Products'), actions: [IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add))]),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _items.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final p = _items[i];
                  return ListTile(
                    title: Text(p['product_name']?.toString() ?? ''),
                    subtitle: Text('Qty: ${p['quantity'] ?? 0}${(p['unit'] != null && p['unit'].toString().isNotEmpty) ? ' ${p['unit']}' : ''}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(icon: const Icon(Icons.edit), onPressed: () => _openForm(item: p)),
                        IconButton(
                          icon: const Icon(Icons.delete, color: Colors.redAccent),
                          onPressed: () async {
                            final ok = await showDialog<bool>(
                              context: context,
                              builder: (c) => AlertDialog(
                                title: const Text('Delete Product'),
                                content: const Text('Are you sure?'),
                                actions: [
                                  TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                                  ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Delete')),
                                ],
                              ),
                            );
                            if (ok == true) _delete(p['id']);
                          },
                        ),
                      ],
                    ),
                  );
                },
              ),
            ),
    );
  }
}
