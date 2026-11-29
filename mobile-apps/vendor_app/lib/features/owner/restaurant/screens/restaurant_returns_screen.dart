import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

import '../../widgets/admin_primitives.dart';

/// Restaurant inventory returns — items returned to suppliers.
class RestaurantReturnsScreen extends StatefulWidget {
  const RestaurantReturnsScreen({super.key});

  @override
  State<RestaurantReturnsScreen> createState() => _RestaurantReturnsScreenState();
}

class _RestaurantReturnsScreenState extends State<RestaurantReturnsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<Map<String, dynamic>> _rows = [];
  List<Map<String, dynamic>> _inventory = [];
  List<Map<String, dynamic>> _suppliers = [];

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
      final res = await _api.get('/restaurant/return');
      if (!mounted) return;
      setState(() {
        _rows = asMapList(res is Map ? (res['returnLog']) : null);
        _inventory = asMapList(res is Map ? res['items'] : null);
        _suppliers = asMapList(res is Map ? res['suppliers'] : null);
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

  Future<void> _openForm({Map<String, dynamic>? row}) async {
    String? selectedItemId = row?['inventory_item_id']?.toString();
    String? selectedSupplierId = row?['supplier_id']?.toString();
    final qtyCtrl = TextEditingController(text: row?['qty']?.toString() ?? '');
    final reasonCtrl = TextEditingController(text: row?['reason']?.toString() ?? '');
    // Backend contract: type is required, 'in' (stock back) or 'out'
    // (stock to supplier). The old form never sent it, so every save 422d.
    String type = row?['type']?.toString() ?? 'in';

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
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    row == null ? 'Log Return' : 'Edit Return',
                    style: const TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                  IconButton(
                    icon: const Icon(Icons.close, color: MistralColors.muted),
                    onPressed: () => Navigator.pop(c),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              DropdownButtonFormField<String>(
                initialValue: selectedItemId,
                dropdownColor: kSheetBg,
                style: const TextStyle(color: MistralColors.ink),
                decoration: adminInput('Inventory Item *'),
                items: _inventory
                    .where((it) => it['id'] != null)
                    .map<DropdownMenuItem<String>>(
                      (it) => DropdownMenuItem(
                        value: it['id'].toString(),
                        child: Text(
                          it['name']?.toString() ?? 'Item',
                          style: const TextStyle(color: MistralColors.ink),
                        ),
                      ),
                    )
                    .toList(),
                onChanged: (v) => setSheet(() => selectedItemId = v),
              ),
              const SizedBox(height: 10),
              if (_suppliers.isNotEmpty)
                DropdownButtonFormField<String>(
                  initialValue: selectedSupplierId,
                  dropdownColor: kSheetBg,
                  style: const TextStyle(color: MistralColors.ink),
                  decoration: adminInput('Supplier (optional)'),
                  items: _suppliers
                      .where((s) => s['id'] != null)
                      .map<DropdownMenuItem<String>>(
                        (s) => DropdownMenuItem(
                          value: s['id'].toString(),
                          child: Text(
                            s['name']?.toString() ?? 'Supplier',
                            style: const TextStyle(color: MistralColors.ink),
                          ),
                        ),
                      )
                      .toList(),
                  onChanged: (v) => setSheet(() => selectedSupplierId = v),
                ),
              if (_suppliers.isNotEmpty) const SizedBox(height: 10),
              TextField(
                controller: qtyCtrl,
                style: const TextStyle(color: MistralColors.ink),
                keyboardType: const TextInputType.numberWithOptions(decimal: true),
                decoration: adminInput('Quantity *'),
              ),
              const SizedBox(height: 10),
              DropdownButtonFormField<String>(
                initialValue: type,
                dropdownColor: kSheetBg,
                style: const TextStyle(color: MistralColors.ink),
                decoration: adminInput('Direction *'),
                items: const [
                  DropdownMenuItem(value: 'in', child: Text('Stock In (back to inventory)', style: TextStyle(color: MistralColors.ink))),
                  DropdownMenuItem(value: 'out', child: Text('Stock Out (to supplier)', style: TextStyle(color: MistralColors.ink))),
                ],
                onChanged: (v) => setSheet(() => type = v ?? 'in'),
              ),
              const SizedBox(height: 10),
              TextField(
                controller: reasonCtrl,
                style: const TextStyle(color: MistralColors.ink),
                decoration: adminInput('Reason'),
              ),
              const SizedBox(height: 18),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  icon: const Icon(Icons.save),
                  label: Text(row == null ? 'Log Return' : 'Save Changes'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: kAccent,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 14),
                  ),
                  onPressed: () async {
                    if (selectedItemId == null || qtyCtrl.text.trim().isEmpty) {
                      ScaffoldMessenger.of(c).showSnackBar(
                        const SnackBar(content: Text('Item and quantity are required')),
                      );
                      return;
                    }
                    try {
                      final payload = <String, dynamic>{
                        'item_id': int.tryParse(selectedItemId!),
                        'type': type,
                        'quantity': double.tryParse(qtyCtrl.text.trim()) ?? 0,
                        'reason': reasonCtrl.text.trim(),
                        if (selectedSupplierId != null)
                          'supplier_id': int.tryParse(selectedSupplierId!),
                      };
                      final endpoint = row == null
                          ? '/restaurant/return/save'
                          : '/restaurant/return/save/${row['id']}';
                      await _api.post(endpoint, payload);
                      if (!mounted) return;
                      Navigator.pop(c);
                      await _fetch();
                    } catch (e) {
                      if (mounted) {
                        ScaffoldMessenger.of(c).showSnackBar(SnackBar(content: Text(e.toString())));
                      }
                    }
                  },
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      floatingActionButton: FloatingActionButton(
        backgroundColor: kAccent,
        onPressed: () => _openForm(),
        child: const Icon(Icons.add, color: Colors.white),
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _loadError != null
              ? AdminErrorView(title: 'Could not load returns', message: _loadError!, onRetry: _fetch)
              : Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const AdminSectionTitle(title: 'Inventory Returns'),
                      Expanded(
                        child: _rows.isEmpty
                            ? const AdminEmptyState(
                                icon: Icons.assignment_return,
                                title: 'No returns logged',
                                message: 'Track inventory returned to suppliers here.',
                              )
                            : RefreshIndicator(
                                onRefresh: _fetch,
                                child: ListView.separated(
                                  itemCount: _rows.length,
                                  padding: const EdgeInsets.only(bottom: 80),
                                  separatorBuilder: (_, _) => Divider(
                                    height: 1,
                                    color: MistralColors.line,
                                  ),
                                  itemBuilder: (ctx, i) {
                                    final r = _rows[i];
                                    final itemName =
                                        (r['inventory_item'] is Map ? r['inventory_item']['name']?.toString() : null) ?? (r['item'] is Map ? r['item']['name']?.toString() : null) ?? 'Item';
                                    final supplier = (r['supplier'] is Map
                                            ? r['supplier']['name']?.toString()
                                            : null) ??
                                        '';
                                    return AdminListTile(
                                      leading: CircleAvatar(
                                        backgroundColor:
                                            MistralColors.orange.withValues(alpha: 0.25),
                                        child: const Icon(Icons.assignment_return,
                                            color: MistralColors.orange),
                                      ),
                                      title: '$itemName • Qty ${r['qty'] ?? 0}',
                                      subtitle: [
                                        if (supplier.isNotEmpty) 'Supplier: $supplier',
                                        if (r['reason'] != null) r['reason'].toString(),
                                      ].join(' • '),
                                      trailing: IconButton(
                                        icon: const Icon(Icons.edit, color: MistralColors.orange),
                                        onPressed: () => _openForm(row: r),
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
