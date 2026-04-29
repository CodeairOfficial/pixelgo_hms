import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantItemsScreen extends StatefulWidget {
  const RestaurantItemsScreen({super.key});

  @override
  State<RestaurantItemsScreen> createState() => _RestaurantItemsScreenState();
}

class _RestaurantItemsScreenState extends State<RestaurantItemsScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _items = [];
  List<dynamic> _categories = [];
  List<dynamic> _groups = [];
  List<dynamic> _predefinedItems = [];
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

  Future<void> _fetchItems() async {
    try {
      final response = await _api.get('/restaurant/item?page=$_page');
      final list = response['items'] ?? {};
      final rows = list['data'] ?? list ?? [];
      final currentPage = int.tryParse(list['current_page']?.toString() ?? '') ?? _page;
      final lastPage = int.tryParse(list['last_page']?.toString() ?? '') ?? currentPage;
      if (mounted) {
        setState(() {
          if (_page == 1) {
            _items = rows;
          } else {
            _items = [..._items, ...rows];
          }
          _categories = response['categories'] ?? [];
          _groups = response['groups'] ?? [];
          _predefinedItems = response['predefinedItems'] ?? [];
          _allowedVariants = (response['allowedVariants'] as List?)?.map((e) => e.toString()).toList() ?? _allowedVariants;
          _itemVariants = (response['itemVariants'] is Map) ? Map<String, dynamic>.from(response['itemVariants']) : {};
          _hasMore = currentPage < lastPage;
          _isLoading = false;
          _paging = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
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

  Future<void> _toggle(int id) async {
    try {
      await _api.post('/restaurant/item/status/$id', {});
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _delete(int id) async {
    try {
      await _api.post('/restaurant/item/delete/$id', {});
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _generate() async {
    final selected = <String>{};
    final ok = await showDialog<bool>(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: const Text('Generate Items'),
          content: SizedBox(
            width: 520,
            child: ListView(
              shrinkWrap: true,
              children: _predefinedItems
                  .map((it) => CheckboxListTile(
                        value: selected.contains(it.toString()),
                        title: Text(it.toString()),
                        onChanged: (v) => setModal(() {
                          if (v == true) {
                            selected.add(it.toString());
                          } else {
                            selected.remove(it.toString());
                          }
                        }),
                      ))
                  .toList(),
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
            ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Generate')),
          ],
        ),
      ),
    );
    if (ok != true || selected.isEmpty) return;
    try {
      await _api.post('/restaurant/item/generate', {'items': selected.toList()});
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  void _showItemForm({dynamic item}) {
    final nameController = TextEditingController(text: item?['name']);
    final priceController = TextEditingController(text: item?['price']?.toString());
    String? selectedCategory = item?['category_id']?.toString();
    String? selectedGroup = item?['group_id']?.toString();
    bool hasVariants = (item?['has_variants'] ?? 0) == 1;
    final selectedVariants = <String>{};
    final variantPriceCtrls = <String, TextEditingController>{};

    final existingVariants = _itemVariants[item?['id']?.toString()] ?? _itemVariants[item?['id']];
    if (existingVariants is List) {
      for (final v in existingVariants) {
        if (v is Map) {
          final name = v['name']?.toString();
          if (name != null) {
            selectedVariants.add(name);
            variantPriceCtrls[name] = TextEditingController(text: v['price']?.toString() ?? '0');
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
              title: Text(item == null ? 'Add Item' : 'Edit Item'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    TextField(
                      controller: nameController,
                      decoration: const InputDecoration(labelText: 'Item Name', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    DropdownButtonFormField<String>(
                      isExpanded: true,
                      value: selectedCategory,
                      hint: const Text('Select Category'),
                      items: _categories.map((cat) {
                        return DropdownMenuItem<String>(
                          value: cat['id'].toString(),
                          child: Text(cat['name']),
                        );
                      }).toList(),
                      onChanged: (val) => setDialogState(() => selectedCategory = val),
                    ),
                    const SizedBox(height: 16),
                    DropdownButtonFormField<String>(
                      isExpanded: true,
                      value: selectedGroup,
                      hint: const Text('Select Group'),
                      items: _groups.map((group) {
                        return DropdownMenuItem<String>(
                          value: group['id'].toString(),
                          child: Text(group['name']),
                        );
                      }).toList(),
                      onChanged: (val) => setDialogState(() => selectedGroup = val),
                    ),
                    const SizedBox(height: 16),
                    SwitchListTile(
                      title: const Text('Has Variants'),
                      value: hasVariants,
                      onChanged: (val) => setDialogState(() => hasVariants = val),
                    ),
                    if (!hasVariants) ...[
                      TextField(
                        controller: priceController,
                        keyboardType: TextInputType.number,
                        decoration: const InputDecoration(labelText: 'Price', border: OutlineInputBorder()),
                      ),
                    ] else ...[
                      const SizedBox(height: 8),
                      const Align(alignment: Alignment.centerLeft, child: Text('Variants', style: TextStyle(fontWeight: FontWeight.bold))),
                      ..._allowedVariants.map((v) {
                        final selected = selectedVariants.contains(v);
                        variantPriceCtrls.putIfAbsent(v, () => TextEditingController(text: '0'));
                        return Column(
                          children: [
                            CheckboxListTile(
                              value: selected,
                              title: Text(v),
                              onChanged: (val) => setDialogState(() {
                                if (val == true) {
                                  selectedVariants.add(v);
                                } else {
                                  selectedVariants.remove(v);
                                }
                              }),
                            ),
                            if (selected)
                              TextField(
                                controller: variantPriceCtrls[v],
                                keyboardType: TextInputType.number,
                                decoration: InputDecoration(labelText: '$v price'),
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
                  onPressed: () async {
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
                        'name': nameController.text,
                        'category_id': selectedCategory,
                        'group_id': selectedGroup,
                        if (hasVariants) 'has_variants': '1',
                        if (!hasVariants) 'price': priceController.text,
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
          }
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showItemForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('Manage Food Items', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                OutlinedButton.icon(onPressed: _generate, icon: const Icon(Icons.auto_fix_high), label: const Text('Generate')),
              ],
            ),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: RefreshIndicator(
                  onRefresh: _refresh,
                  child: ListView.separated(
                    itemCount: _items.length + (_hasMore ? 1 : 0),
                    separatorBuilder: (context, index) => const Divider(height: 1),
                    itemBuilder: (context, index) {
                      if (index >= _items.length) {
                        return Padding(
                          padding: const EdgeInsets.all(16),
                          child: Center(
                            child: _paging
                                ? const CircularProgressIndicator()
                                : OutlinedButton(onPressed: _loadMore, child: const Text('Load more')),
                          ),
                        );
                      }

                      final item = _items[index];
                      final active = (item['is_active'] ?? 1) == 1;
                      final hasVar = (item['has_variants'] ?? 0) == 1;
                      return ListTile(
                        leading: CircleAvatar(
                          backgroundColor: active ? Colors.green.shade100 : Colors.red.shade100,
                          child: Icon(Icons.fastfood, color: active ? Colors.green : Colors.red),
                        ),
                        title: Text(item['name'] ?? 'Unnamed Item'),
                        subtitle: Text('${hasVar ? "Variants" : "Price: \$${item['price'] ?? 0}"} • Category: ${item['category']?['name'] ?? 'N/A'} • Group: ${item['group']?['name'] ?? 'N/A'}'),
                        trailing: PopupMenuButton<String>(
                          itemBuilder: (c) => const [
                            PopupMenuItem(value: 'edit', child: Text('Edit')),
                            PopupMenuItem(value: 'toggle', child: Text('Toggle status')),
                            PopupMenuItem(value: 'delete', child: Text('Delete')),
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
                                  title: const Text('Delete Item'),
                                  content: const Text('Are you sure?'),
                                  actions: [
                                    TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                                    ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Delete')),
                                  ],
                                ),
                              );
                              if (ok == true) await _delete(item['id']);
                            }
                          },
                        ),
                      );
                    },
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
