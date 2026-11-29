import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

import '../../widgets/admin_primitives.dart';

class RestaurantPurchaseReceiptsScreen extends StatefulWidget {
  const RestaurantPurchaseReceiptsScreen({super.key});

  @override
  State<RestaurantPurchaseReceiptsScreen> createState() => _RestaurantPurchaseReceiptsScreenState();
}

class _RestaurantPurchaseReceiptsScreenState extends State<RestaurantPurchaseReceiptsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<Map<String, dynamic>> _purchases = [];
  List<Map<String, dynamic>> _suppliers = [];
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
      final res = await _api.get('/restaurant/purchase');
      if (!mounted) return;
      setState(() {
        _purchases = asMapList(res is Map ? res['receipts'] : null);
        _suppliers = asMapList(res is Map ? res['suppliers'] : null);
        _inventory = asMapList(res is Map ? res['items'] : null);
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

  Future<void> _openForm({Map<String, dynamic>? purchase}) async {
    int? supplierId = purchase?['supplier_id'] is int ? purchase!['supplier_id'] : null;
    String? itemId;
    final qtyCtrl = TextEditingController();
    final costCtrl = TextEditingController();
    final noteCtrl = TextEditingController(text: purchase?['notes']?.toString() ?? '');
    final items = <Map<String, dynamic>>[];
    if (purchase != null) {
      // Prefill the receipt's lines from the details endpoint, in the
      // backend's keys (qty / unit_cost).
      try {
        final res = await _api.get('/restaurant/purchase/details/${purchase['id']}');
        if (res is Map) {
          noteCtrl.text = (res['receipt'] is Map ? res['receipt']['notes']?.toString() : null) ?? noteCtrl.text;
          for (final row in asMapList(res['items'])) {
            items.add({
              'inventory_item_id': row['inventory_item_id'],
              'qty': row['qty'],
              'unit_cost': row['unit_cost'],
            });
          }
        }
      } catch (_) {
        // Prefill failure must not block editing: the user can re-add lines.
      }
    }

    await showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: kSheetBg,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(12))),
      builder: (c) => StatefulBuilder(
        builder: (c, setSheet) => Padding(
          padding: EdgeInsets.only(
            left: 20,
            right: 20,
            top: 20,
            bottom: MediaQuery.of(c).viewInsets.bottom + 24,
          ),
          child: SizedBox(
            height: MediaQuery.of(c).size.height * 0.85,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      purchase == null ? 'Add Purchase Receipt' : 'Edit Purchase Receipt',
                      style: const TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    IconButton(icon: const Icon(Icons.close, color: MistralColors.muted), onPressed: () => Navigator.pop(c)),
                  ],
                ),
                const SizedBox(height: 12),
                DropdownButtonFormField<int>(
                  initialValue: supplierId,
                  dropdownColor: kSheetBg,
                  style: const TextStyle(color: MistralColors.ink),
                  decoration: adminInput('Supplier *'),
                  items: _suppliers
                      .where((s) => s['id'] is int)
                      .map<DropdownMenuItem<int>>(
                        (s) => DropdownMenuItem(
                          value: s['id'] as int,
                          child: Text(s['name']?.toString() ?? 'Supplier',
                              style: const TextStyle(color: MistralColors.ink)),
                        ),
                      )
                      .toList(),
                  onChanged: (v) => setSheet(() => supplierId = v),
                ),
                const SizedBox(height: 12),
                const Text('Add line item', style: TextStyle(color: MistralColors.muted, fontSize: 12)),
                const SizedBox(height: 6),
                Row(
                  children: [
                    Expanded(
                      flex: 4,
                      child: DropdownButtonFormField<String>(
                        initialValue: itemId,
                        dropdownColor: kSheetBg,
                        style: const TextStyle(color: MistralColors.ink),
                        decoration: adminInput('Item'),
                        items: _inventory
                            .where((it) => it['id'] != null)
                            .map<DropdownMenuItem<String>>(
                              (it) => DropdownMenuItem(
                                value: it['id'].toString(),
                                child: Text(it['name']?.toString() ?? 'Item',
                                    style: const TextStyle(color: MistralColors.ink)),
                              ),
                            )
                            .toList(),
                        onChanged: (v) => setSheet(() => itemId = v),
                      ),
                    ),
                    const SizedBox(width: 6),
                    Expanded(
                      flex: 2,
                      child: TextField(
                        controller: qtyCtrl,
                        style: const TextStyle(color: MistralColors.ink),
                        keyboardType: const TextInputType.numberWithOptions(decimal: true),
                        decoration: adminInput('Qty'),
                      ),
                    ),
                    const SizedBox(width: 6),
                    Expanded(
                      flex: 2,
                      child: TextField(
                        controller: costCtrl,
                        style: const TextStyle(color: MistralColors.ink),
                        keyboardType: const TextInputType.numberWithOptions(decimal: true),
                        decoration: adminInput('Cost'),
                      ),
                    ),
                    IconButton(
                      icon: const Icon(Icons.add_circle, color: MistralColors.green, size: 32),
                      onPressed: () {
                        if (itemId != null && qtyCtrl.text.isNotEmpty) {
                          setSheet(() {
                            items.add({
                              'inventory_item_id': int.tryParse(itemId!),
                              'qty': double.tryParse(qtyCtrl.text) ?? 0,
                              'unit_cost': double.tryParse(costCtrl.text) ?? 0,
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
                const SizedBox(height: 12),
                if (items.isNotEmpty) ...[
                  const Text('Line items', style: TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 6),
                  Expanded(
                    child: ListView.builder(
                      itemCount: items.length,
                      itemBuilder: (ctx, i) {
                        final it = items[i];
                        final nameMap = _inventory.firstWhere(
                          (x) => x['id'] == it['inventory_item_id'],
                          orElse: () => <String, dynamic>{'name': 'Item'},
                        );
                        final name = nameMap['name']?.toString() ?? 'Item';
                        return Container(
                          margin: const EdgeInsets.only(bottom: 6),
                          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                          decoration: BoxDecoration(
                            color: MistralColors.bgSoft,
                            borderRadius: BorderRadius.circular(8),
                            border: Border.all(color: MistralColors.line),
                          ),
                          child: Row(
                            children: [
                              Expanded(
                                child: Text(
                                  '$name • Qty ${it['qty']} • Cost ₹${(it['unit_cost'] as num).toStringAsFixed(2)}',
                                  style: const TextStyle(color: MistralColors.ink),
                                ),
                              ),
                              IconButton(
                                icon: const Icon(Icons.close, color: MistralColors.muted, size: 18),
                                onPressed: () => setSheet(() => items.removeAt(i)),
                              ),
                            ],
                          ),
                        );
                      },
                    ),
                  ),
                ] else
                  const Expanded(child: SizedBox.shrink()),
                TextField(
                  controller: noteCtrl,
                  style: const TextStyle(color: MistralColors.ink),
                  decoration: adminInput('Note'),
                ),
                const SizedBox(height: 16),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton.icon(
                    icon: const Icon(Icons.save),
                    label: Text(purchase == null ? 'Save Receipt' : 'Save Changes'),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: kAccent,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                    ),
                    onPressed: () async {
                      if (supplierId == null || items.isEmpty) {
                        ScaffoldMessenger.of(c).showSnackBar(
                          const SnackBar(content: Text('Supplier and at least one item are required')),
                        );
                        return;
                      }
                      try {
                        final payload = {
                          'supplier_id': supplierId,
                          'items': items,
                          'notes': noteCtrl.text.trim(),
                        };
                        final endpoint = purchase == null
                            ? '/restaurant/purchase/save'
                            : '/restaurant/purchase/update/${purchase['id']}';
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

  Future<void> _delete(dynamic id) async {
    if (id == null) return;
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
      floatingActionButton: FloatingActionButton.extended(
        backgroundColor: kAccent,
        foregroundColor: Colors.white,
        icon: const Icon(Icons.add),
        label: const Text('New Receipt'),
        onPressed: () => _openForm(),
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _loadError != null
              ? AdminErrorView(title: 'Could not load purchases', message: _loadError!, onRetry: _fetch)
              : Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const AdminSectionTitle(title: 'Purchase Receipts'),
                      Expanded(
                        child: _purchases.isEmpty
                            ? const AdminEmptyState(
                                icon: Icons.receipt_long_outlined,
                                title: 'No purchase receipts',
                                message: 'Log goods received from suppliers to track cost and stock.',
                              )
                            : RefreshIndicator(
                                onRefresh: _fetch,
                                child: ListView.separated(
                                  itemCount: _purchases.length,
                                  padding: const EdgeInsets.only(bottom: 80),
                                  separatorBuilder: (_, __) => Divider(height: 1),
                                  itemBuilder: (ctx, i) {
                                    final p = _purchases[i];
                                    // Receipts are plain DB rows (no supplier
                                    // relation); the name is on supplier_name.
                                    final supplier = p['supplier_name']?.toString() ?? 'Supplier';
                                    final total = p['total_cost'] ?? p['grand_total'] ?? 0;
                                    final totalNum =
                                        (total is num) ? total.toDouble() : (double.tryParse(total.toString()) ?? 0);
                                    return AdminListTile(
                                      leading: CircleAvatar(
                                        backgroundColor: MistralColors.bgSoft,
                                        child: const Icon(Icons.shopping_cart, color: MistralColors.orange),
                                      ),
                                      title: '$supplier • \${totalNum.toStringAsFixed(2)}',
                                      subtitle: p['notes']?.toString() ?? '',
                                      trailing: Row(
                                        mainAxisSize: MainAxisSize.min,
                                        children: [
                                          IconButton(
                                            icon: const Icon(Icons.edit, color: MistralColors.orange),
                                            onPressed: () => _openForm(purchase: p),
                                          ),
                                          IconButton(
                                            icon: const Icon(Icons.delete_outline, color: MistralColors.red),
                                            onPressed: () async {
                                              if (await confirmDelete(context, title: 'Delete Receipt')) {
                                                await _delete(p['id']);
                                              }
                                            },
                                          ),
                                        ],
                                      ),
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
