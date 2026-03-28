import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantDamageLogScreen extends StatefulWidget {
  const RestaurantDamageLogScreen({super.key});

  @override
  State<RestaurantDamageLogScreen> createState() => _RestaurantDamageLogScreenState();
}

class _RestaurantDamageLogScreenState extends State<RestaurantDamageLogScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _rows = [];
  List<dynamic> _inventory = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/restaurant/damage');
      setState(() {
        _rows = res['damageLogs']?['data'] ?? res['damageLogs'] ?? [];
        _inventory = res['inventoryItems'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm({Map<String, dynamic>? row}) async {
    String? selectedItemId = row?['inventory_item_id']?.toString();
    final qtyCtrl = TextEditingController(text: row?['quantity']?.toString() ?? '');
    final reasonCtrl = TextEditingController(text: row?['reason']?.toString() ?? '');
    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: Text(row == null ? 'Add Damage' : 'Edit Damage'),
          content: Column(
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
              TextField(controller: reasonCtrl, decoration: const InputDecoration(labelText: 'Reason')),
            ],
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
                    'reason': reasonCtrl.text.trim(),
                  };
                  if (row == null) {
                    await _api.post('/restaurant/damage/save', payload);
                  } else {
                    await _api.post('/restaurant/damage/save/${row['id']}', payload);
                  }
                  if (mounted) Navigator.pop(c);
                  await _fetch();
                } catch (e) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
                }
              },
              child: Text(row == null ? 'Add' : 'Save'),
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
        title: const Text('Damage Log'),
        actions: [IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add))],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _rows.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final r = _rows[i];
                  return ListTile(
                    title: Text('${r['item']?['name'] ?? 'Item'} • Qty ${r['quantity'] ?? 0}'),
                    subtitle: Text(r['reason'] ?? ''),
                    trailing: IconButton(icon: const Icon(Icons.edit), onPressed: () => _openForm(row: r)),
                  );
                },
              ),
            ),
    );
  }
}
