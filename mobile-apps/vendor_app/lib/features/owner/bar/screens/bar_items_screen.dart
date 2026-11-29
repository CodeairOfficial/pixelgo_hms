import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

class BarItemsScreen extends StatefulWidget {
  const BarItemsScreen({super.key});

  @override
  State<BarItemsScreen> createState() => _BarItemsScreenState();
}

class _BarItemsScreenState extends State<BarItemsScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _loadError;
  List<Map<String, dynamic>> _items = [];

  @override
  void initState() {
    super.initState();
    _fetchItems();
  }

  Future<void> _fetchItems() async {
    setState(() {
      _isLoading = true;
      _loadError = null;
    });
    try {
      final response = await _api.get('/features/bar/items');
      if (!mounted) return;
      setState(() {
        _items = asMapList(response is Map ? response['items'] : null);
        _isLoading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _isLoading = false;
        _loadError = e.toString();
      });
    }
  }

  InputDecoration _dark(String label) {
    return InputDecoration(
      isDense: true,
      labelText: label,
      labelStyle: const TextStyle(color: MistralColors.muted, fontSize: 13),
      filled: true,
      fillColor: MistralColors.bgSoft,
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(8),
        borderSide: BorderSide(color: MistralColors.line),
      ),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(8),
        borderSide: BorderSide(color: MistralColors.line),
      ),
    );
  }

  void _showItemForm({Map<String, dynamic>? item}) {
    final nameController = TextEditingController(text: item?['name']?.toString() ?? '');
    final categoryController = TextEditingController(text: item?['category']?.toString() ?? '');
    final priceController = TextEditingController(text: item?['price']?.toString() ?? '');
    final stockController = TextEditingController(
      text: (item?['stock_qty'] ?? item?['stock'] ?? '').toString(),
    );
    // Sprint 6.1 — peg-level POS controls.
    final volumeMlController = TextEditingController(text: item?['volume_ml']?.toString() ?? '');
    final abvController = TextEditingController(text: item?['abv_percent']?.toString() ?? '');
    final stockMlController = TextEditingController(text: item?['stock_ml']?.toString() ?? '');
    // pour_sizes is stored as JSON array (e.g. ["30","60","90"]); show as a
    // comma-separated list, parse back on save.
    final pourSizesController = TextEditingController(
      text: (item?['pour_sizes'] is List)
          ? (item!['pour_sizes'] as List).join(', ')
          : (item?['pour_sizes']?.toString() ?? ''),
    );
    bool isActive = item?['status'] == 1 || item == null;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: MistralColors.surface,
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
                      item == null ? 'Add Bar Item' : 'Edit Bar Item',
                      style: const TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    IconButton(icon: const Icon(Icons.close, color: MistralColors.muted), onPressed: () => Navigator.pop(c)),
                  ],
                ),
                const SizedBox(height: 12),
                TextField(controller: nameController, style: const TextStyle(color: MistralColors.ink), decoration: _dark('Item name *')),
                const SizedBox(height: 10),
                TextField(
                  controller: categoryController,
                  style: const TextStyle(color: MistralColors.ink),
                  decoration: _dark('Category * (whiskey / vodka / beer / cocktail / mixer)'),
                ),
                const SizedBox(height: 10),
                TextField(
                  controller: priceController,
                  style: const TextStyle(color: MistralColors.ink),
                  keyboardType: const TextInputType.numberWithOptions(decimal: true),
                  decoration: _dark('Price per pour *'),
                ),
                const SizedBox(height: 10),
                Row(children: [
                  Expanded(child: TextField(
                    controller: stockController,
                    style: const TextStyle(color: MistralColors.ink),
                    keyboardType: TextInputType.number,
                    decoration: _dark('Stock (bottles / units)'),
                  )),
                  const SizedBox(width: 10),
                  Expanded(child: TextField(
                    controller: stockMlController,
                    style: const TextStyle(color: MistralColors.ink),
                    keyboardType: TextInputType.number,
                    decoration: _dark('Stock (ml — for peg variance)'),
                  )),
                ]),
                const SizedBox(height: 10),
                Row(children: [
                  Expanded(child: TextField(
                    controller: volumeMlController,
                    style: const TextStyle(color: MistralColors.ink),
                    keyboardType: TextInputType.number,
                    decoration: _dark('Bottle size (ml)'),
                  )),
                  const SizedBox(width: 10),
                  Expanded(child: TextField(
                    controller: abvController,
                    style: const TextStyle(color: MistralColors.ink),
                    keyboardType: const TextInputType.numberWithOptions(decimal: true),
                    decoration: _dark('ABV %'),
                  )),
                ]),
                const SizedBox(height: 10),
                TextField(
                  controller: pourSizesController,
                  style: const TextStyle(color: MistralColors.ink),
                  decoration: _dark('Pour sizes (ml, comma-separated) — e.g. 30, 60, 90'),
                ),
                SwitchListTile(
                  contentPadding: EdgeInsets.zero,
                  title: const Text('Active', style: TextStyle(color: MistralColors.ink)),
                  value: isActive,
                  onChanged: (val) => setSheet(() => isActive = val),
                ),
                const SizedBox(height: 12),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton.icon(
                    icon: const Icon(Icons.save),
                    label: Text(item == null ? 'Add Item' : 'Save Changes'),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: MistralColors.steel950,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                    ),
                    onPressed: () async {
                      if (nameController.text.trim().isEmpty ||
                          categoryController.text.trim().isEmpty) {
                        ScaffoldMessenger.of(c).showSnackBar(
                          const SnackBar(content: Text('Name + category required.')),
                        );
                        return;
                      }
                      // Parse the comma-separated pour sizes into a list
                      // of integers — anything non-numeric gets dropped.
                      final pourSizes = pourSizesController.text
                          .split(RegExp(r'[,;\s]+'))
                          .map((s) => int.tryParse(s.trim()))
                          .whereType<int>()
                          .where((n) => n > 0)
                          .toList();
                      try {
                        final endpoint = item == null
                            ? '/features/bar/items/store'
                            : '/features/bar/items/update/${item['id']}';
                        await _api.post(endpoint, {
                          'name': nameController.text.trim(),
                          'category': categoryController.text.trim(),
                          'price': double.tryParse(priceController.text.trim()) ?? 0,
                          // Backend validates against `stock_quantity` (the
                          // request key) and writes to the `stock_qty` DB
                          // column in BarItemController.
                          'stock_quantity': int.tryParse(stockController.text.trim()) ?? 0,
                          if (volumeMlController.text.trim().isNotEmpty)
                            'volume_ml': int.tryParse(volumeMlController.text.trim()),
                          if (abvController.text.trim().isNotEmpty)
                            'abv_percent': double.tryParse(abvController.text.trim()),
                          if (stockMlController.text.trim().isNotEmpty)
                            'stock_ml': int.tryParse(stockMlController.text.trim()),
                          if (pourSizes.isNotEmpty) 'pour_sizes': pourSizes,
                          'status': isActive ? 1 : 0,
                        });
                        if (!mounted) return;
                        Navigator.pop(c);
                        await _fetchItems();
                      } catch (e) {
                        if (mounted) {
                          ScaffoldMessenger.of(c).showSnackBar(SnackBar(content: Text('Error: $e')));
                        }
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

  static String _fmt(dynamic v) {
    final d = (v is num) ? v.toDouble() : (double.tryParse(v?.toString() ?? '0') ?? 0);
    return d.toStringAsFixed(2);
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      floatingActionButton: FloatingActionButton.extended(
        backgroundColor: MistralColors.steel950,
        foregroundColor: Colors.white,
        icon: const Icon(Icons.add),
        label: const Text('Add Item'),
        onPressed: () => _showItemForm(),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _loadError != null
              ? _ErrorView(message: _loadError!, onRetry: _fetchItems)
              : Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'Bar Inventory Items',
                        style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold, color: MistralColors.ink),
                      ),
                      const SizedBox(height: 12),
                      Expanded(
                        child: _items.isEmpty
                            ? _buildEmptyState()
                            : RefreshIndicator(
                                onRefresh: _fetchItems,
                                child: ListView.separated(
                                  itemCount: _items.length,
                                  padding: const EdgeInsets.only(bottom: 80),
                                  separatorBuilder: (context, index) =>
                                      Divider(height: 1, color: MistralColors.line),
                                  itemBuilder: (context, index) {
                                    final item = _items[index];
                                    final isActive = item['status'] == 1;
                                    return ListTile(
                                      leading: CircleAvatar(
                                        backgroundColor: (isActive ? MistralColors.blue : MistralColors.red).withOpacity(0.25),
                                        child: Icon(Icons.local_bar,
                                            color: isActive ? MistralColors.blue : MistralColors.red),
                                      ),
                                      title: Text(
                                        item['name']?.toString() ?? 'Unnamed Item',
                                        style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.w600),
                                      ),
                                      subtitle: Text(
                                        'Price: ₹${_fmt(item['price'])} • Stock: ${item['stock_qty'] ?? item['stock'] ?? 0}',
                                        style: const TextStyle(color: MistralColors.muted, fontSize: 12),
                                      ),
                                      // Group 9 (sweep): wire the
                                      // destroy + toggle-status endpoints
                                      // — they existed but no screen
                                      // called them.
                                      trailing: Row(
                                        mainAxisSize: MainAxisSize.min,
                                        children: [
                                          IconButton(
                                            icon: Icon(
                                              isActive ? Icons.toggle_on : Icons.toggle_off,
                                              color: isActive ? MistralColors.green : MistralColors.muted,
                                            ),
                                            tooltip: isActive ? 'Deactivate' : 'Activate',
                                            onPressed: () async {
                                              await _api.post(
                                                  '/features/bar/items/status/${item['id']}', {});
                                              await _fetchItems();
                                            },
                                          ),
                                          IconButton(
                                            icon: const Icon(Icons.edit, color: MistralColors.orange),
                                            onPressed: () => _showItemForm(item: item),
                                          ),
                                          IconButton(
                                            icon: const Icon(Icons.delete, color: MistralColors.red),
                                            onPressed: () async {
                                              final ok = await showDialog<bool>(
                                                context: context,
                                                builder: (c) => AlertDialog(
                                                  title: const Text('Delete item?'),
                                                  content: Text('Delete ${item['name'] ?? 'this item'}?'),
                                                  actions: [
                                                    TextButton(
                                                        onPressed: () => Navigator.pop(c, false),
                                                        child: const Text('Cancel')),
                                                    TextButton(
                                                        onPressed: () => Navigator.pop(c, true),
                                                        child: const Text('Delete')),
                                                  ],
                                                ),
                                              );
                                              if (ok == true) {
                                                await _api.post(
                                                    '/features/bar/items/destroy/${item['id']}', {});
                                                await _fetchItems();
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

  Widget _buildEmptyState() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.liquor, color: MistralColors.line, size: 64),
            const SizedBox(height: 12),
            const Text('No bar items yet',
                style: TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold)),
            const SizedBox(height: 6),
            const Text(
              'Add drinks and consumables you sell at the bar.',
              textAlign: TextAlign.center,
              style: TextStyle(color: MistralColors.muted, fontSize: 13),
            ),
            const SizedBox(height: 16),
            ElevatedButton.icon(
              onPressed: () => _showItemForm(),
              icon: const Icon(Icons.add),
              label: const Text('Add first item'),
              style: ElevatedButton.styleFrom(
                backgroundColor: MistralColors.steel950,
                foregroundColor: Colors.white,
              ),
            ),
          ],
        ),
      ),
    );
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
            const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
            const SizedBox(height: 12),
            const Text('Could not load bar items',
                style: TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            Text(message, textAlign: TextAlign.center, style: const TextStyle(color: MistralColors.muted, fontSize: 12)),
            const SizedBox(height: 16),
            ElevatedButton.icon(onPressed: onRetry, icon: const Icon(Icons.refresh), label: const Text('Retry')),
          ],
        ),
      ),
    );
  }
}
