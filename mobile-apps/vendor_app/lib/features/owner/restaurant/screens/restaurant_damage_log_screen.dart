import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

import '../../widgets/dark_admin.dart';

class RestaurantDamageLogScreen extends StatefulWidget {
  const RestaurantDamageLogScreen({super.key});

  @override
  State<RestaurantDamageLogScreen> createState() => _RestaurantDamageLogScreenState();
}

class _RestaurantDamageLogScreenState extends State<RestaurantDamageLogScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<Map<String, dynamic>> _rows = [];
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
      final res = await _api.get('/restaurant/damage');
      if (!mounted) return;
      setState(() {
        _rows = asMapList(res is Map ? res['damageLog'] : null);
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

  Future<void> _openForm({Map<String, dynamic>? row}) async {
    String? selectedItemId = row?['inventory_item_id']?.toString();
    final qtyCtrl = TextEditingController(text: row?['qty']?.toString() ?? '');
    final reasonCtrl = TextEditingController(text: row?['reason']?.toString() ?? '');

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
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    row == null ? 'Log Damage' : 'Edit Damage',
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
              TextField(
                controller: reasonCtrl,
                style: const TextStyle(color: Colors.white),
                decoration: darkInput('Reason'),
              ),
              const SizedBox(height: 18),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  icon: const Icon(Icons.save),
                  label: Text(row == null ? 'Log Damage' : 'Save Changes'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: kAccent,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 14),
                  ),
                  onPressed: () async {
                    if (selectedItemId == null || qtyCtrl.text.trim().isEmpty || reasonCtrl.text.trim().isEmpty) {
                      ScaffoldMessenger.of(c).showSnackBar(const SnackBar(content: Text('Item, quantity and reason are required')));
                      return;
                    }
                    try {
                      // Backend contract: item_id + quantity + description.
                      final payload = {
                        'item_id': int.tryParse(selectedItemId!),
                        'quantity': double.tryParse(qtyCtrl.text.trim()) ?? 0,
                        'description': reasonCtrl.text.trim(),
                      };
                      final endpoint = row == null
                          ? '/restaurant/damage/save'
                          : '/restaurant/damage/save/${row['id']}';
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
              ? DarkErrorView(title: 'Could not load damage log', message: _loadError!, onRetry: _fetch)
              : Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const DarkSectionTitle(title: 'Damage Log'),
                      Expanded(
                        child: _rows.isEmpty
                            ? const DarkEmptyState(
                                icon: Icons.report_problem_outlined,
                                title: 'No damage logged',
                                message: 'Record broken / damaged inventory items here.',
                              )
                            : RefreshIndicator(
                                onRefresh: _fetch,
                                child: ListView.separated(
                                  itemCount: _rows.length,
                                  padding: const EdgeInsets.only(bottom: 80),
                                  separatorBuilder: (_, __) => Divider(height: 1, color: Colors.white.withOpacity(0.08)),
                                  itemBuilder: (ctx, i) {
                                    final r = _rows[i];
                                    final itemName =
                                        (r['inventory_item'] is Map ? r['inventory_item']['name']?.toString() : null) ??
                                            (r['item'] is Map ? r['item']['name']?.toString() : null) ??
                                            'Item';
                                    return DarkListTile(
                                      leading: CircleAvatar(
                                        backgroundColor: Colors.redAccent.withOpacity(0.25),
                                        child: const Icon(Icons.report_problem, color: Colors.redAccent),
                                      ),
                                      title: '$itemName • Qty ${r['qty'] ?? 0}',
                                      subtitle: r['reason']?.toString() ?? '',
                                      trailing: IconButton(
                                        icon: const Icon(Icons.edit, color: Colors.lightBlueAccent),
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
