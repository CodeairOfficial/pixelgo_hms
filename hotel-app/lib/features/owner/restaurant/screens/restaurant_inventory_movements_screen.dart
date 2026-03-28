import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantInventoryMovementsScreen extends StatefulWidget {
  const RestaurantInventoryMovementsScreen({super.key});

  @override
  State<RestaurantInventoryMovementsScreen> createState() => _RestaurantInventoryMovementsScreenState();
}

class _RestaurantInventoryMovementsScreenState extends State<RestaurantInventoryMovementsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _movements = [];
  List<dynamic> _inventory = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/restaurant/inventory-movement');
      setState(() {
        _movements = res['movements']?['data'] ?? res['movements'] ?? [];
        _inventory = res['inventoryItems'] ?? res['items'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm({Map<String, dynamic>? movement}) async {
    String? selectedItemId = movement?['inventory_item_id']?.toString();
    final qtyCtrl = TextEditingController(text: movement?['quantity']?.toString() ?? '');
    String type = movement?['type']?.toString() ?? 'in';
    final noteCtrl = TextEditingController(text: movement?['note']?.toString() ?? '');
    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: Text(movement == null ? 'Add Movement' : 'Edit Movement'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                DropdownButtonFormField<String>(
                  value: selectedItemId,
                  items: _inventory.map<DropdownMenuItem<String>>((it) => DropdownMenuItem(value: it['id'].toString(), child: Text(it['name'] ?? 'Item'))).toList(),
                  onChanged: (v) => setModal(() => selectedItemId = v),
                  decoration: const InputDecoration(labelText: 'Inventory Item'),
                ),
                const SizedBox(height: 8),
                TextField(controller: qtyCtrl, decoration: const InputDecoration(labelText: 'Quantity'), keyboardType: TextInputType.number),
                const SizedBox(height: 8),
                DropdownButtonFormField<String>(
                  value: type,
                  items: const [
                    DropdownMenuItem(value: 'in', child: Text('Stock In')),
                    DropdownMenuItem(value: 'out', child: Text('Stock Out')),
                    DropdownMenuItem(value: 'adjust', child: Text('Adjustment')),
                  ],
                  onChanged: (v) => setModal(() => type = v ?? 'in'),
                  decoration: const InputDecoration(labelText: 'Type'),
                ),
                const SizedBox(height: 8),
                TextField(controller: noteCtrl, decoration: const InputDecoration(labelText: 'Note')),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                try {
                  if (selectedItemId == null || qtyCtrl.text.trim().isEmpty) {
                    ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('All fields are required')));
                    return;
                  }
                  final payload = {
                    'inventory_item_id': int.tryParse(selectedItemId!),
                    'quantity': double.tryParse(qtyCtrl.text.trim()) ?? 0,
                    'type': type,
                    'note': noteCtrl.text.trim(),
                  };
                  if (movement == null) {
                    await _api.post('/restaurant/inventory-movement/save', payload);
                  } else {
                    await _api.post('/restaurant/inventory-movement/save/${movement['id']}', payload);
                  }
                  if (mounted) Navigator.pop(c);
                  await _fetch();
                } catch (e) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
                }
              },
              child: Text(movement == null ? 'Add' : 'Save'),
            ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Inventory Movements'),
        actions: [IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add))],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _movements.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final m = _movements[i];
                  return ListTile(
                    title: Text('${m['item']?['name'] ?? m['inventory_item_name'] ?? 'Item'} • ${m['type']?.toString().toUpperCase() ?? ''}'),
                    subtitle: Text('Qty: ${m['quantity'] ?? 0} • ${m['note'] ?? ''}'),
                    trailing: IconButton(icon: const Icon(Icons.edit), onPressed: () => _openForm(movement: m)),
                  );
                },
              ),
            ),
    );
  }
}
