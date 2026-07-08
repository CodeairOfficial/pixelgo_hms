import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

class RestaurantInventoryItemsScreen extends StatefulWidget {
  const RestaurantInventoryItemsScreen({super.key});

  @override
  State<RestaurantInventoryItemsScreen> createState() => _RestaurantInventoryItemsScreenState();
}

class _RestaurantInventoryItemsScreenState extends State<RestaurantInventoryItemsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<Map<String, dynamic>> _items = [];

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
      final res = await _api.get('/restaurant/inventory-item');
      if (!mounted) return;
      // Backend wraps items in a paginator under the `items` key (not
      // `inventoryItems`). asMapList handles both shapes either way.
      setState(() {
        _items = asMapList(res is Map ? (res['items'] ?? res['inventoryItems']) : null);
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

  InputDecoration _dark(String label) {
    return InputDecoration(
      isDense: true,
      labelText: label,
      labelStyle: const TextStyle(color: Colors.white70, fontSize: 13),
      filled: true,
      fillColor: Colors.white.withOpacity(0.06),
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(8),
        borderSide: BorderSide(color: Colors.white.withOpacity(0.15)),
      ),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(8),
        borderSide: BorderSide(color: Colors.white.withOpacity(0.15)),
      ),
    );
  }

  Future<void> _openForm({Map<String, dynamic>? item}) async {
    final nameCtrl = TextEditingController(text: item?['name']?.toString() ?? '');
    final unitCtrl = TextEditingController(text: item?['unit']?.toString() ?? '');
    final qtyCtrl = TextEditingController(text: (item?['current_qty'] ?? item?['quantity'] ?? 0).toString());
    final minAlertCtrl = TextEditingController(text: (item?['min_stock_alert'] ?? 0).toString());

    await showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: const Color(0xFF1A1F3B),
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (c) => Padding(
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
                    item == null ? 'Add Inventory Item' : 'Edit Inventory Item',
                    style: const TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                  IconButton(icon: const Icon(Icons.close, color: Colors.white70), onPressed: () => Navigator.pop(c)),
                ],
              ),
              const SizedBox(height: 12),
              TextField(controller: nameCtrl, style: const TextStyle(color: Colors.white), decoration: _dark('Name *')),
              const SizedBox(height: 10),
              TextField(controller: unitCtrl, style: const TextStyle(color: Colors.white), decoration: _dark('Unit (kg, pcs, ltr…)')),
              const SizedBox(height: 10),
              TextField(
                controller: qtyCtrl,
                style: const TextStyle(color: Colors.white),
                keyboardType: const TextInputType.numberWithOptions(decimal: true),
                decoration: _dark('Current quantity *'),
              ),
              const SizedBox(height: 10),
              TextField(
                controller: minAlertCtrl,
                style: const TextStyle(color: Colors.white),
                keyboardType: const TextInputType.numberWithOptions(decimal: true),
                decoration: _dark('Low-stock alert at'),
              ),
              const SizedBox(height: 18),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  icon: const Icon(Icons.save),
                  label: Text(item == null ? 'Add Item' : 'Save Changes'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: const Color(0xFF6366F1),
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 14),
                  ),
                  onPressed: () async {
                    if (nameCtrl.text.trim().isEmpty) {
                      ScaffoldMessenger.of(c).showSnackBar(const SnackBar(content: Text('Name is required')));
                      return;
                    }
                    final qty = double.tryParse(qtyCtrl.text.trim()) ?? 0;
                    final payload = {
                      'name': nameCtrl.text.trim(),
                      'unit': unitCtrl.text.trim(),
                      'quantity': qty,
                      'min_stock_alert': double.tryParse(minAlertCtrl.text.trim()) ?? 0,
                    };
                    try {
                      final endpoint = item == null
                          ? '/restaurant/inventory-item/save'
                          : '/restaurant/inventory-item/save/${item['id']}';
                      await _api.post(endpoint, payload);
                      if (!mounted) return;
                      Navigator.pop(c);
                      await _fetch();
                      ScaffoldMessenger.of(context).showSnackBar(
                        SnackBar(content: Text(item == null ? 'Inventory item added' : 'Inventory item updated')),
                      );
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

    nameCtrl.dispose();
    unitCtrl.dispose();
    qtyCtrl.dispose();
    minAlertCtrl.dispose();
  }

  Future<void> _delete(dynamic id) async {
    if (id == null) return;
    final ok = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        backgroundColor: const Color(0xFF1A1F3B),
        title: const Text('Delete Item', style: TextStyle(color: Colors.white)),
        content: const Text('Are you sure you want to delete this inventory item?',
            style: TextStyle(color: Colors.white70)),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: Colors.redAccent, foregroundColor: Colors.white),
            onPressed: () => Navigator.pop(c, true),
            child: const Text('Delete'),
          ),
        ],
      ),
    );
    if (ok != true) return;
    try {
      await _api.post('/restaurant/inventory-item/delete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _seedFromMenu() async {
    try {
      await _api.post('/restaurant/inventory-item/seed-from-menu', {});
      await _fetch();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Seeded from menu items')));
      }
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      floatingActionButton: FloatingActionButton.extended(
        backgroundColor: const Color(0xFF6366F1),
        foregroundColor: Colors.white,
        icon: const Icon(Icons.add),
        label: const Text('Add Item'),
        onPressed: () => _openForm(),
      ),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.fromLTRB(16, 12, 16, 8),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text(
                  'Inventory Items',
                  style: TextStyle(color: Colors.white, fontSize: 20, fontWeight: FontWeight.bold),
                ),
                OutlinedButton.icon(
                  onPressed: _seedFromMenu,
                  icon: const Icon(Icons.auto_fix_high, color: Colors.lightBlueAccent),
                  label: const Text('Seed from menu', style: TextStyle(color: Colors.lightBlueAccent)),
                  style: OutlinedButton.styleFrom(
                    side: BorderSide(color: Colors.lightBlueAccent.withOpacity(0.5)),
                  ),
                ),
              ],
            ),
          ),
          Expanded(
            child: _loading
                ? const Center(child: CircularProgressIndicator())
                : _loadError != null
                    ? _ErrorView(message: _loadError!, onRetry: _fetch)
                    : _items.isEmpty
                        ? _buildEmptyState()
                        : RefreshIndicator(
                            onRefresh: _fetch,
                            child: ListView.separated(
                              padding: const EdgeInsets.fromLTRB(12, 4, 12, 80),
                              itemCount: _items.length,
                              separatorBuilder: (_, __) => const SizedBox(height: 8),
                              itemBuilder: (ctx, i) => _buildItemTile(_items[i]),
                            ),
                          ),
          ),
        ],
      ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.inventory_2_outlined, color: Colors.white24, size: 64),
            const SizedBox(height: 12),
            const Text('No inventory items yet',
                style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold)),
            const SizedBox(height: 6),
            const Text(
              'Add raw ingredients and consumables you₹nstock — use "Seed from menu" to bootstrap₹nfrom your menu items.',
              textAlign: TextAlign.center,
              style: TextStyle(color: Colors.white70, fontSize: 13),
            ),
            const SizedBox(height: 16),
            Wrap(
              spacing: 12,
              children: [
                ElevatedButton.icon(
                  onPressed: () => _openForm(),
                  icon: const Icon(Icons.add),
                  label: const Text('Add manually'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: const Color(0xFF6366F1),
                    foregroundColor: Colors.white,
                  ),
                ),
                OutlinedButton.icon(
                  onPressed: _seedFromMenu,
                  icon: const Icon(Icons.auto_fix_high, color: Colors.lightBlueAccent),
                  label: const Text('Seed from menu', style: TextStyle(color: Colors.lightBlueAccent)),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildItemTile(Map<String, dynamic> it) {
    final qty = (it['current_qty'] ?? it['quantity'] ?? 0);
    final minAlert = (it['min_stock_alert'] ?? 0);
    final qtyNum = (qty is num) ? qty.toDouble() : (double.tryParse(qty.toString()) ?? 0);
    final minNum = (minAlert is num) ? minAlert.toDouble() : (double.tryParse(minAlert.toString()) ?? 0);
    final isLow = minNum > 0 && qtyNum <= minNum;

    return Card(
      color: Colors.white.withOpacity(0.05),
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(10),
        side: BorderSide(color: (isLow ? Colors.orange : Colors.white).withOpacity(isLow ? 0.4 : 0.08)),
      ),
      child: ListTile(
        leading: CircleAvatar(
          backgroundColor: (isLow ? Colors.orange : Colors.lightBlueAccent).withOpacity(0.2),
          child: Icon(
            isLow ? Icons.warning_amber_rounded : Icons.inventory_2,
            color: isLow ? Colors.orangeAccent : Colors.lightBlueAccent,
          ),
        ),
        title: Text(
          it['name']?.toString() ?? '',
          style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w600),
        ),
        subtitle: Text(
          'Unit: ${it['unit'] ?? '—'} • In stock: ${_fmt(qtyNum)} • Alert at: ${_fmt(minNum)}',
          style: TextStyle(color: isLow ? Colors.orangeAccent : Colors.white70, fontSize: 12),
        ),
        trailing: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            IconButton(
              tooltip: 'Edit',
              icon: const Icon(Icons.edit, color: Colors.lightBlueAccent),
              onPressed: () => _openForm(item: it),
            ),
            IconButton(
              tooltip: 'Delete',
              icon: const Icon(Icons.delete_outline, color: Colors.redAccent),
              onPressed: () => _delete(it['id']),
            ),
          ],
        ),
      ),
    );
  }

  static String _fmt(num n) {
    if (n == n.toInt()) return n.toInt().toString();
    return n.toStringAsFixed(2);
  }
}

class _ErrorView extends StatelessWidget {
  final String message;
  final VoidCallback onRetry;
  const _ErrorView({required this.message, required this.onRetry});

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.error_outline, color: Colors.redAccent, size: 48),
            const SizedBox(height: 12),
            const Text('Could not load inventory',
                style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            Text(message, textAlign: TextAlign.center, style: const TextStyle(color: Colors.white70, fontSize: 12)),
            const SizedBox(height: 16),
            ElevatedButton.icon(onPressed: onRetry, icon: const Icon(Icons.refresh), label: const Text('Retry')),
          ],
        ),
      ),
    );
  }
}
