import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

class RestaurantItemsScreen extends StatefulWidget {
  const RestaurantItemsScreen({super.key});

  @override
  State<RestaurantItemsScreen> createState() => _RestaurantItemsScreenState();
}

class _RestaurantItemsScreenState extends State<RestaurantItemsScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _loadError;
  List<Map<String, dynamic>> _items = [];
  List<Map<String, dynamic>> _categories = [];
  List<Map<String, dynamic>> _groups = [];
  // predefinedItems is a deeply-nested map { cuisine: { type: { dish: price }}}
  // flattened to a list of {label, name, price} entries for the picker.
  List<Map<String, dynamic>> _predefinedFlat = [];
  List<String> _allowedVariants = const ['Half', 'Full', 'Plate', 'Item', 'Butter', 'Plain'];
  Map<String, dynamic> _itemVariants = {};
  int _page = 1;
  bool _hasMore = true;
  bool _paging = false;

  @override
  void initState() {
    super.initState();
    _fetchItems();
  }

  /// Walk the cuisine → type → name:price tree the backend ships and
  /// produce a flat list the dialog can render.
  List<Map<String, dynamic>> _flattenPredefined(dynamic raw) {
    final out = <Map<String, dynamic>>[];
    if (raw is! Map) return out;
    raw.forEach((cuisine, byType) {
      if (byType is Map) {
        byType.forEach((type, items) {
          if (items is Map) {
            items.forEach((name, price) {
              out.add({
                'name': name.toString(),
                'price': _toNum(price),
                'label': '$cuisine • $type',
              });
            });
          }
        });
      }
    });
    return out;
  }

  static num _toNum(dynamic v) {
    if (v is num) return v;
    return num.tryParse(v?.toString() ?? '0') ?? 0;
  }

  Future<void> _fetchItems() async {
    try {
      final response = await _api.get('/restaurant/item?page=$_page');
      final list = response is Map ? response['items'] : null;
      final rows = asMapList(list);
      final bounds = paginatorBounds(list, defaultPage: _page);
      final currentPage = bounds.currentPage;
      final lastPage = bounds.lastPage;
      if (!mounted) return;
      setState(() {
        if (_page == 1) {
          _items = rows;
        } else {
          _items = [..._items, ...rows];
        }
        if (response is Map) {
          _categories = asMapList(response['categories']);
          _groups = asMapList(response['groups']);
          _predefinedFlat = _flattenPredefined(response['predefinedItems']);
          final av = response['allowedVariants'];
          _allowedVariants = av is List
              ? av.map((e) => e.toString()).toList()
              : _allowedVariants;
          final iv = response['itemVariants'];
          _itemVariants = iv is Map ? Map<String, dynamic>.from(iv) : {};
        }
        _hasMore = currentPage < lastPage;
        _isLoading = false;
        _paging = false;
        _loadError = null;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _isLoading = false;
        _paging = false;
        _loadError = e.toString();
      });
    }
  }

  Future<void> _refresh() async {
    setState(() {
      _isLoading = true;
      _page = 1;
      _hasMore = true;
    });
    await _fetchItems();
  }

  Future<void> _loadMore() async {
    if (_paging || !_hasMore) return;
    setState(() {
      _paging = true;
      _page += 1;
    });
    await _fetchItems();
  }

  Future<void> _toggle(dynamic id) async {
    if (id == null) return;
    try {
      await _api.post('/restaurant/item/status/$id', {});
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _delete(dynamic id) async {
    if (id == null) return;
    try {
      await _api.post('/restaurant/item/delete/$id', {});
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _generate() async {
    if (_predefinedFlat.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('No predefined items available.')),
      );
      return;
    }
    final selected = <String>{};
    final searchCtrl = TextEditingController();
    String query = '';

    final ok = await showDialog<bool>(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) {
          final filtered = query.isEmpty
              ? _predefinedFlat
              : _predefinedFlat.where((p) {
                  final n = (p['name'] ?? '').toString().toLowerCase();
                  final l = (p['label'] ?? '').toString().toLowerCase();
                  final q = query.toLowerCase();
                  return n.contains(q) || l.contains(q);
                }).toList();
          return AlertDialog(
            backgroundColor: const Color(0xFF1A1F3B),
            title: const Text('Generate Items', style: TextStyle(color: Colors.white)),
            content: SizedBox(
              width: 520,
              height: 420,
              child: Column(
                children: [
                  TextField(
                    controller: searchCtrl,
                    style: const TextStyle(color: Colors.white),
                    decoration: _darkInputDecoration('Search'),
                    onChanged: (v) => setModal(() => query = v),
                  ),
                  const SizedBox(height: 8),
                  Expanded(
                    child: ListView.builder(
                      itemCount: filtered.length,
                      itemBuilder: (ctx, i) {
                        final it = filtered[i];
                        final name = it['name']?.toString() ?? '';
                        final isSelected = selected.contains(name);
                        return CheckboxListTile(
                          dense: true,
                          value: isSelected,
                          activeColor: const Color(0xFF6366F1),
                          checkColor: Colors.white,
                          title: Text(name, style: const TextStyle(color: Colors.white)),
                          subtitle: Text(
                            '${it['label'] ?? ''} • ₹${_fmt(it['price'])}',
                            style: const TextStyle(color: Colors.white60, fontSize: 12),
                          ),
                          onChanged: (v) => setModal(() {
                            if (v == true) {
                              selected.add(name);
                            } else {
                              selected.remove(name);
                            }
                          }),
                        );
                      },
                    ),
                  ),
                  if (selected.isNotEmpty)
                    Padding(
                      padding: const EdgeInsets.only(top: 8),
                      child: Text(
                        '${selected.length} selected',
                        style: const TextStyle(color: Colors.lightBlueAccent, fontSize: 12),
                      ),
                    ),
                ],
              ),
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
              ElevatedButton(
                style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFF6366F1), foregroundColor: Colors.white),
                onPressed: selected.isEmpty ? null : () => Navigator.pop(c, true),
                child: const Text('Generate'),
              ),
            ],
          );
        },
      ),
    );
    searchCtrl.dispose();
    if (ok != true || selected.isEmpty) return;
    try {
      await _api.post('/restaurant/item/generate', {'items': selected.toList()});
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  static String _fmt(dynamic n) {
    final d = (n is num) ? n.toDouble() : (double.tryParse(n?.toString() ?? '0') ?? 0);
    return d.toStringAsFixed(2);
  }

  InputDecoration _darkInputDecoration(String label) {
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

  void _showItemForm({Map<String, dynamic>? item}) {
    final nameController = TextEditingController(text: item?['name']?.toString() ?? '');
    final priceController = TextEditingController(text: item?['price']?.toString() ?? '');
    String? selectedCategory = item?['category_id']?.toString();
    String? selectedGroup = item?['group_id']?.toString();
    bool hasVariants = (item?['has_variants'] ?? 0) == 1 || (item?['has_variants'] == true);
    final selectedVariants = <String>{};
    final variantPriceCtrls = <String, TextEditingController>{};

    final existingVariants = _itemVariants[item?['id']?.toString()] ?? _itemVariants[item?['id']];
    if (existingVariants is List) {
      for (final v in existingVariants) {
        if (v is Map) {
          final name = v['name']?.toString();
          if (name != null) {
            selectedVariants.add(name);
            variantPriceCtrls[name] = TextEditingController(text: _fmt(v['price']));
          }
        }
      }
    }

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              backgroundColor: const Color(0xFF1A1F3B),
              title: Text(item == null ? 'Add Item' : 'Edit Item', style: const TextStyle(color: Colors.white)),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    TextField(
                      controller: nameController,
                      style: const TextStyle(color: Colors.white),
                      decoration: _darkInputDecoration('Item Name'),
                    ),
                    const SizedBox(height: 12),
                    DropdownButtonFormField<String>(
                      isExpanded: true,
                      initialValue: selectedCategory,
                      dropdownColor: const Color(0xFF1A1F3B),
                      style: const TextStyle(color: Colors.white),
                      decoration: _darkInputDecoration('Category'),
                      items: _categories
                          .where((cat) => cat['id'] != null)
                          .map((cat) {
                        return DropdownMenuItem<String>(
                          value: cat['id'].toString(),
                          child: Text(cat['name']?.toString() ?? '', style: const TextStyle(color: Colors.white)),
                        );
                      }).toList(),
                      onChanged: (val) => setDialogState(() => selectedCategory = val),
                    ),
                    const SizedBox(height: 12),
                    DropdownButtonFormField<String>(
                      isExpanded: true,
                      initialValue: selectedGroup,
                      dropdownColor: const Color(0xFF1A1F3B),
                      style: const TextStyle(color: Colors.white),
                      decoration: _darkInputDecoration('Group'),
                      items: _groups
                          .where((group) => group['id'] != null)
                          .map((group) {
                        return DropdownMenuItem<String>(
                          value: group['id'].toString(),
                          child: Text(group['name']?.toString() ?? '', style: const TextStyle(color: Colors.white)),
                        );
                      }).toList(),
                      onChanged: (val) => setDialogState(() => selectedGroup = val),
                    ),
                    const SizedBox(height: 12),
                    SwitchListTile(
                      contentPadding: EdgeInsets.zero,
                      title: const Text('Has Variants', style: TextStyle(color: Colors.white)),
                      value: hasVariants,
                      onChanged: (val) => setDialogState(() => hasVariants = val),
                    ),
                    if (!hasVariants) ...[
                      TextField(
                        controller: priceController,
                        keyboardType: const TextInputType.numberWithOptions(decimal: true),
                        style: const TextStyle(color: Colors.white),
                        decoration: _darkInputDecoration('Price'),
                      ),
                    ] else ...[
                      const SizedBox(height: 4),
                      const Align(
                        alignment: Alignment.centerLeft,
                        child: Text('Variants', style: TextStyle(fontWeight: FontWeight.bold, color: Colors.white)),
                      ),
                      ..._allowedVariants.map((v) {
                        final selected = selectedVariants.contains(v);
                        variantPriceCtrls.putIfAbsent(v, () => TextEditingController(text: '0'));
                        return Column(
                          children: [
                            CheckboxListTile(
                              contentPadding: EdgeInsets.zero,
                              value: selected,
                              activeColor: const Color(0xFF6366F1),
                              checkColor: Colors.white,
                              title: Text(v, style: const TextStyle(color: Colors.white)),
                              onChanged: (val) => setDialogState(() {
                                if (val == true) {
                                  selectedVariants.add(v);
                                } else {
                                  selectedVariants.remove(v);
                                }
                              }),
                            ),
                            if (selected)
                              Padding(
                                padding: const EdgeInsets.only(left: 16, bottom: 8),
                                child: TextField(
                                  controller: variantPriceCtrls[v],
                                  keyboardType: const TextInputType.numberWithOptions(decimal: true),
                                  style: const TextStyle(color: Colors.white),
                                  decoration: _darkInputDecoration('$v price'),
                                ),
                              ),
                          ],
                        );
                      }),
                    ]
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                ElevatedButton(
                  style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFF6366F1), foregroundColor: Colors.white),
                  onPressed: () async {
                    if (nameController.text.trim().isEmpty) {
                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Name is required')));
                      return;
                    }
                    if (selectedCategory == null) {
                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please select a category')));
                      return;
                    }
                    if (selectedGroup == null) {
                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please select a group')));
                      return;
                    }
                    try {
                      final endpoint = item == null ? '/restaurant/item/save' : '/restaurant/item/save/${item['id']}';
                      final payload = <String, dynamic>{
                        'name': nameController.text.trim(),
                        'category_id': selectedCategory,
                        'group_id': selectedGroup,
                        if (hasVariants) 'has_variants': '1',
                        if (!hasVariants) 'price': priceController.text.trim(),
                        if (hasVariants) 'variants': selectedVariants.toList(),
                        if (hasVariants)
                          'variant_prices': {
                            for (final v in selectedVariants) v: variantPriceCtrls[v]?.text.trim(),
                          },
                      };
                      await _api.post(endpoint, payload);
                      if (context.mounted) {
                        Navigator.pop(context);
                        _refresh();
                      }
                    } catch (e) {
                      if (context.mounted) {
                        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                      }
                    }
                  },
                  child: const Text('Save'),
                ),
              ],
            );
          },
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      floatingActionButton: FloatingActionButton(
        backgroundColor: const Color(0xFF6366F1),
        onPressed: () => _showItemForm(),
        child: const Icon(Icons.add, color: Colors.white),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _loadError != null
              ? _ErrorView(message: _loadError!, onRetry: _refresh)
              : Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Expanded(
                            child: Text(
                              'Manage Food Items',
                              style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold, color: Colors.white),
                            ),
                          ),
                          OutlinedButton.icon(
                            onPressed: _generate,
                            icon: const Icon(Icons.auto_fix_high, color: Colors.lightBlueAccent),
                            label: const Text('Generate', style: TextStyle(color: Colors.lightBlueAccent)),
                            style: OutlinedButton.styleFrom(
                              side: BorderSide(color: Colors.lightBlueAccent.withOpacity(0.5)),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 12),
                      Expanded(
                        child: _items.isEmpty
                            ? _buildEmptyState()
                            : RefreshIndicator(
                                onRefresh: _refresh,
                                child: ListView.separated(
                                  itemCount: _items.length + (_hasMore ? 1 : 0),
                                  separatorBuilder: (context, index) =>
                                      Divider(height: 1, color: Colors.white.withOpacity(0.08)),
                                  itemBuilder: (context, index) {
                                    if (index >= _items.length) {
                                      return Padding(
                                        padding: const EdgeInsets.all(16),
                                        child: Center(
                                          child: _paging
                                              ? const CircularProgressIndicator()
                                              : OutlinedButton(
                                                  onPressed: _loadMore,
                                                  child: const Text('Load more', style: TextStyle(color: Colors.lightBlueAccent)),
                                                ),
                                        ),
                                      );
                                    }
                                    return _buildItemTile(_items[index]);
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
            const Icon(Icons.restaurant_menu, color: Colors.white24, size: 64),
            const SizedBox(height: 12),
            const Text(
              'No menu items yet',
              style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 6),
            const Text(
              'Add manually with + or use Generate to seed from the predefined catalog.',
              textAlign: TextAlign.center,
              style: TextStyle(color: Colors.white70, fontSize: 13),
            ),
            const SizedBox(height: 16),
            Wrap(
              spacing: 12,
              children: [
                ElevatedButton.icon(
                  onPressed: () => _showItemForm(),
                  icon: const Icon(Icons.add),
                  label: const Text('Add item'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: const Color(0xFF6366F1),
                    foregroundColor: Colors.white,
                  ),
                ),
                OutlinedButton.icon(
                  onPressed: _generate,
                  icon: const Icon(Icons.auto_fix_high, color: Colors.lightBlueAccent),
                  label: const Text('Generate', style: TextStyle(color: Colors.lightBlueAccent)),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildItemTile(Map<String, dynamic> item) {
    final active = (item['is_active'] ?? 1) == 1;
    final hasVar = (item['has_variants'] ?? 0) == 1;
    final categoryName = (item['category'] is Map ? item['category']['name']?.toString() : null) ?? 'N/A';
    final groupName = (item['group'] is Map ? item['group']['name']?.toString() : null) ?? 'N/A';
    return ListTile(
      leading: CircleAvatar(
        backgroundColor: active ? Colors.green.shade700.withOpacity(0.25) : Colors.red.shade700.withOpacity(0.25),
        child: Icon(Icons.fastfood, color: active ? Colors.lightGreenAccent : Colors.redAccent),
      ),
      title: Text(item['name']?.toString() ?? 'Unnamed Item',
          style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w600)),
      subtitle: Text(
        '${hasVar ? "Variants" : "Price: \${_fmt(item['price'])}"} • Category: $categoryName • Group: $groupName',
        style: const TextStyle(color: Colors.white70, fontSize: 12),
      ),
      trailing: PopupMenuButton<String>(
        icon: const Icon(Icons.more_vert, color: Colors.white70),
        color: const Color(0xFF1A1F3B),
        itemBuilder: (c) => const [
          PopupMenuItem(value: 'edit', child: Text('Edit', style: TextStyle(color: Colors.white))),
          PopupMenuItem(value: 'toggle', child: Text('Toggle status', style: TextStyle(color: Colors.white))),
          PopupMenuItem(value: 'delete', child: Text('Delete', style: TextStyle(color: Colors.redAccent))),
        ],
        onSelected: (v) async {
          if (v == 'edit') {
            _showItemForm(item: item);
          } else if (v == 'toggle') {
            await _toggle(item['id']);
          } else if (v == 'delete') {
            final ok = await showDialog<bool>(
              context: context,
              builder: (c) => AlertDialog(
                backgroundColor: const Color(0xFF1A1F3B),
                title: const Text('Delete Item', style: TextStyle(color: Colors.white)),
                content: const Text('Are you sure?', style: TextStyle(color: Colors.white70)),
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
            if (ok == true) await _delete(item['id']);
          }
        },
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
            const Icon(Icons.error_outline, color: Colors.redAccent, size: 48),
            const SizedBox(height: 12),
            const Text('Could not load items',
                style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            Text(message,
                textAlign: TextAlign.center,
                style: const TextStyle(color: Colors.white70, fontSize: 12)),
            const SizedBox(height: 16),
            ElevatedButton.icon(
                onPressed: onRetry, icon: const Icon(Icons.refresh), label: const Text('Retry')),
          ],
        ),
      ),
    );
  }
}
