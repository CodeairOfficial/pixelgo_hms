import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

import '../../widgets/dark_admin.dart';

class RestaurantInventoryMovementsScreen extends StatefulWidget {
  const RestaurantInventoryMovementsScreen({super.key});

  @override
  State<RestaurantInventoryMovementsScreen> createState() => _RestaurantInventoryMovementsScreenState();
}

class _RestaurantInventoryMovementsScreenState extends State<RestaurantInventoryMovementsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<Map<String, dynamic>> _movements = [];
  List<Map<String, dynamic>> _inventory = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _loadError = null;
    });
    try {
      final res = await _api.get('/restaurant/inventory-movement');
      if (!mounted) return;
      setState(() {
        _movements = asMapList(res is Map ? res['inventories'] : null);
        if (res is Map) {
          _inventory = asMapList(res['inventoryItems'] ?? res['items']);
        } else {
          _inventory = <Map<String, dynamic>>[];
        }
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _loadError = e.toString();
      });
    }
  }

  Future<void> _openForm({Map<String, dynamic>? movement}) async {
    String? selectedItemId = movement?['inventory_item_id']?.toString();
    final qtyCtrl = TextEditingController(text: movement?['qty']?.toString() ?? '');
    // Backend contract: only purchase/sale. The old form sent
    // in/out/adjust, which the validator rejects (422) on every save.
    String type = movement?['type']?.toString() ?? 'purchase';
    final noteCtrl = TextEditingController(text: movement?['notes']?.toString() ?? '');

    await showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: kSheetBg,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (c) => StatefulBuilder(
        builder: (c, setSheet) => Padding(
          padding: EdgeInsets.only(
            left: 20,
            right: 20,
            top: 20,
            bottom: MediaQuery.of(c).viewInsets.bottom + 24,
          ),
          child: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      movement == null ? 'Add Movement' : 'Edit Movement',
                      style: const TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    IconButton(icon: const Icon(Icons.close, color: Colors.white70), onPressed: () => Navigator.pop(c)),
                  ],
                ),
                const SizedBox(height: 12),
                DropdownButtonFormField<String>(
                  initialValue: selectedItemId,
                  dropdownColor: kSheetBg,
                  style: const TextStyle(color: Colors.white),
                  decoration: darkInput('Inventory Item *'),
                  items: _inventory
                      .where((it) => it['id'] != null)
                      .map<DropdownMenuItem<String>>(
                        (it) => DropdownMenuItem(
                          value: it['id'].toString(),
                          child: Text(it['name']?.toString() ?? 'Item',
                              style: const TextStyle(color: Colors.white)),
                        ),
                      )
                      .toList(),
                  onChanged: (v) => setSheet(() => selectedItemId = v),
                ),
                const SizedBox(height: 10),
                TextField(
                  controller: qtyCtrl,
                  style: const TextStyle(color: Colors.white),
                  keyboardType: const TextInputType.numberWithOptions(decimal: true),
                  decoration: darkInput('Quantity *'),
                ),
                const SizedBox(height: 10),
                DropdownButtonFormField<String>(
                  initialValue: type,
                  dropdownColor: kSheetBg,
                  style: const TextStyle(color: Colors.white),
                  decoration: darkInput('Type'),
                  items: const [
                    DropdownMenuItem(value: 'purchase', child: Text('Purchase (Stock In)', style: TextStyle(color: Colors.white))),
                    DropdownMenuItem(value: 'sale', child: Text('Sale (Stock Out)', style: TextStyle(color: Colors.white))),
                  ],
                  onChanged: (v) => setSheet(() => type = v ?? 'purchase'),
                ),
                const SizedBox(height: 10),
                TextField(
                  controller: noteCtrl,
                  style: const TextStyle(color: Colors.white),
                  decoration: darkInput('Note'),
                ),
                const SizedBox(height: 18),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton.icon(
                    icon: const Icon(Icons.save),
                    label: Text(movement == null ? 'Add Movement' : 'Save Changes'),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: kAccent,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                    ),
                    onPressed: () async {
                      if (selectedItemId == null || qtyCtrl.text.trim().isEmpty) {
                        ScaffoldMessenger.of(c).showSnackBar(const SnackBar(content: Text('Item and quantity are required')));
                        return;
                      }
                      try {
                        final payload = {
                          'item_id': int.tryParse(selectedItemId!),
                          'quantity': double.tryParse(qtyCtrl.text.trim()) ?? 0,
                          'type': type,
                          'notes': noteCtrl.text.trim(),
                        };
                        final endpoint = movement == null
                            ? '/restaurant/inventory-movement/save'
                            : '/restaurant/inventory-movement/save/${movement['id']}';
                        await _api.post(endpoint, payload);
                        if (!mounted) return;
                        Navigator.pop(c);
                        await _fetch();
                      } catch (e) {
                        if (mounted) ScaffoldMessenger.of(c).showSnackBar(SnackBar(content: Text(e.toString())));
                      }
                    },
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      floatingActionButton: FloatingActionButton(
        backgroundColor: kAccent,
        onPressed: () => _openForm(),
        child: const Icon(Icons.add, color: Colors.white),
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _loadError != null
              ? DarkErrorView(title: 'Could not load movements', message: _loadError!, onRetry: _fetch)
              : Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const DarkSectionTitle(title: 'Inventory Movements'),
                      Expanded(
                        child: _movements.isEmpty
                            ? const DarkEmptyState(
                                icon: Icons.swap_vert,
                                title: 'No movements yet',
                                message: 'Track stock-ins, stock-outs, and manual adjustments here.',
                              )
                            : RefreshIndicator(
                                onRefresh: _fetch,
                                child: ListView.separated(
                                  itemCount: _movements.length,
                                  padding: const EdgeInsets.only(bottom: 80),
                                  separatorBuilder: (_, __) => Divider(height: 1, color: Colors.white.withOpacity(0.08)),
                                  itemBuilder: (ctx, i) {
                                    final m = _movements[i];
                                    final itemName = (m['inventory_item'] is Map ? m['inventory_item']['name']?.toString() : null) ?? (m['item'] is Map ? m['item']['name']?.toString() : null) ??
                                        m['inventory_item_name']?.toString() ??
                                        'Item';
                                    final type = m['type']?.toString() ?? '';
                                    final isIn = type == 'purchase' || type == 'return_in';
                                    return DarkListTile(
                                      leading: CircleAvatar(
                                        backgroundColor: (isIn ? Colors.green : Colors.orange).withOpacity(0.25),
                                        child: Icon(
                                          isIn ? Icons.arrow_downward : Icons.arrow_upward,
                                          color: isIn ? Colors.lightGreenAccent : Colors.orangeAccent,
                                        ),
                                      ),
                                      title: '$itemName • ${type.toUpperCase()}',
                                      subtitle: 'Qty: ${m['qty'] ?? 0}${m['notes']?.toString().isNotEmpty == true ? " • ${m['notes']}" : ""}',
                                      trailing: (type == 'purchase' || type == 'sale')
                                          ? IconButton(
                                              icon: const Icon(Icons.edit, color: Colors.lightBlueAccent),
                                              onPressed: () => _openForm(movement: m),
                                            )
                                          : null,
                                    );
                                  },
                                ),
                              ),
                      ),
                    ],
                  ),
                ),
    );
  }
}
