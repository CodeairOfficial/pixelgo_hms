import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantCategoriesScreen extends StatefulWidget {
  const RestaurantCategoriesScreen({super.key});

  @override
  State<RestaurantCategoriesScreen> createState() => _RestaurantCategoriesScreenState();
}

class _RestaurantCategoriesScreenState extends State<RestaurantCategoriesScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _categories = [];
  List<dynamic> _predefined = [];
  int _page = 1;
  bool _hasMore = true;
  bool _paging = false;

  @override
  void initState() {
    super.initState();
    _fetchCategories();
  }

  Future<void> _fetchCategories() async {
    try {
      final response = await _api.get('/restaurant/category?page=$_page');
      final list = response['categories'] ?? {};
      final rows = list['data'] ?? list ?? [];
      final currentPage = int.tryParse(list['current_page']?.toString() ?? '') ?? _page;
      final lastPage = int.tryParse(list['last_page']?.toString() ?? '') ?? currentPage;
      if (mounted) {
        setState(() {
          if (_page == 1) {
            _categories = rows;
          } else {
            _categories = [..._categories, ...rows];
          }
          _predefined = response['predefinedCategories'] ?? _predefined;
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
    await _fetchCategories();
  }

  Future<void> _loadMore() async {
    if (_paging || !_hasMore) return;
    setState(() {
      _paging = true;
      _page += 1;
    });
    await _fetchCategories();
  }

  Future<void> _toggle(int id) async {
    try {
      await _api.post('/restaurant/category/status/$id', {});
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _delete(int id) async {
    try {
      await _api.post('/restaurant/category/delete/$id', {});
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
          title: const Text('Generate Categories'),
          content: SizedBox(
            width: 420,
            child: ListView(
              shrinkWrap: true,
              children: _predefined
                  .map((name) => CheckboxListTile(
                        value: selected.contains(name),
                        title: Text(name.toString()),
                        onChanged: (v) => setModal(() {
                          if (v == true) {
                            selected.add(name.toString());
                          } else {
                            selected.remove(name.toString());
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
      await _api.post('/restaurant/category/generate', {'categories': selected.toList()});
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  void _showCategoryForm({dynamic category}) {
    final nameController = TextEditingController(text: category?['name']);

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(category == null ? 'Add Category' : 'Edit Category'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    TextField(
                      controller: nameController,
                      decoration: const InputDecoration(labelText: 'Category Name', border: OutlineInputBorder()),
                    ),
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                ElevatedButton(
                  onPressed: () async {
                    try {
                      final endpoint = category == null ? '/restaurant/category/save' : '/restaurant/category/save/${category['id']}';
                      await _api.post(endpoint, {
                        'name': nameController.text,
                      });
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
        onPressed: () => _showCategoryForm(),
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
                const Text('Manage Categories', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                OutlinedButton.icon(onPressed: _generate, icon: const Icon(Icons.auto_fix_high), label: const Text('Generate')),
              ],
            ),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: RefreshIndicator(
                  onRefresh: _refresh,
                  child: ListView.separated(
                    itemCount: _categories.length + (_hasMore ? 1 : 0),
                    separatorBuilder: (context, index) => const Divider(height: 1),
                    itemBuilder: (context, index) {
                      if (index >= _categories.length) {
                        return Padding(
                          padding: const EdgeInsets.all(16),
                          child: Center(
                            child: _paging
                                ? const CircularProgressIndicator()
                                : OutlinedButton(onPressed: _loadMore, child: const Text('Load more')),
                          ),
                        );
                      }

                      final category = _categories[index];
                      final active = (category['is_active'] ?? 1) == 1;
                      return ListTile(
                        leading: CircleAvatar(
                          backgroundColor: active ? Colors.green.shade100 : Colors.red.shade100,
                          child: Icon(Icons.category, color: active ? Colors.green : Colors.red),
                        ),
                        title: Text(category['name'] ?? 'Unnamed Category'),
                        subtitle: Text(active ? 'Active' : 'Inactive'),
                        trailing: PopupMenuButton<String>(
                          itemBuilder: (c) => const [
                            PopupMenuItem(value: 'edit', child: Text('Edit')),
                            PopupMenuItem(value: 'toggle', child: Text('Toggle status')),
                            PopupMenuItem(value: 'delete', child: Text('Delete')),
                          ],
                          onSelected: (v) async {
                            if (v == 'edit') {
                              _showCategoryForm(category: category);
                            } else if (v == 'toggle') {
                              await _toggle(category['id']);
                            } else if (v == 'delete') {
                              final ok = await showDialog<bool>(
                                context: context,
                                builder: (c) => AlertDialog(
                                  title: const Text('Delete Category'),
                                  content: const Text('Are you sure?'),
                                  actions: [
                                    TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                                    ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Delete')),
                                  ],
                                ),
                              );
                              if (ok == true) await _delete(category['id']);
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
