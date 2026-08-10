import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

class RestaurantCategoriesScreen extends StatefulWidget {
  const RestaurantCategoriesScreen({super.key});

  @override
  State<RestaurantCategoriesScreen> createState() => _RestaurantCategoriesScreenState();
}

class _RestaurantCategoriesScreenState extends State<RestaurantCategoriesScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _loadError;
  List<Map<String, dynamic>> _categories = [];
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
      final list = response is Map ? response['categories'] : null;
      final rows = asMapList(list);
      final bounds = paginatorBounds(list, defaultPage: _page);
      if (!mounted) return;
      setState(() {
        if (_page == 1) {
          _categories = rows;
        } else {
          _categories = [..._categories, ...rows];
        }
        if (response is Map) {
          final pre = response['predefinedCategories'];
          _predefined = pre is List ? pre : (pre is Map ? asList(pre) : _predefined);
        }
        _hasMore = bounds.currentPage < bounds.lastPage;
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

  Future<void> _toggle(dynamic id) async {
    if (id == null) return;
    try {
      await _api.post('/restaurant/category/status/$id', {});
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _delete(dynamic id) async {
    if (id == null) return;
    try {
      await _api.post('/restaurant/category/delete/$id', {});
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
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

  Future<void> _generate() async {
    if (_predefined.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('No predefined categories available.')),
      );
      return;
    }
    final selected = <String>{};
    final ok = await showDialog<bool>(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          backgroundColor: const Color(0xFF1A1F3B),
          title: const Text('Generate Categories', style: TextStyle(color: Colors.white)),
          content: SizedBox(
            width: 420,
            height: 400,
            child: ListView(
              children: _predefined
                  .map((name) => CheckboxListTile(
                        dense: true,
                        value: selected.contains(name),
                        activeColor: const Color(0xFF6366F1),
                        checkColor: Colors.white,
                        title: Text(name.toString(), style: const TextStyle(color: Colors.white)),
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
            ElevatedButton(
              style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFF6366F1), foregroundColor: Colors.white),
              onPressed: selected.isEmpty ? null : () => Navigator.pop(c, true),
              child: const Text('Generate'),
            ),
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

  void _showCategoryForm({Map<String, dynamic>? category}) {
    final nameController = TextEditingController(text: category?['name']?.toString() ?? '');

    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        backgroundColor: const Color(0xFF1A1F3B),
        title: Text(category == null ? 'Add Category' : 'Edit Category',
            style: const TextStyle(color: Colors.white)),
        content: TextField(
          controller: nameController,
          style: const TextStyle(color: Colors.white),
          decoration: _dark('Category Name'),
          autofocus: true,
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFF6366F1), foregroundColor: Colors.white),
            onPressed: () async {
              if (nameController.text.trim().isEmpty) return;
              try {
                final endpoint = category == null
                    ? '/restaurant/category/save'
                    : '/restaurant/category/save/${category['id']}';
                await _api.post(endpoint, {'name': nameController.text.trim()});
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
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      floatingActionButton: FloatingActionButton(
        backgroundColor: const Color(0xFF6366F1),
        onPressed: () => _showCategoryForm(),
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
                              'Manage Categories',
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
                        child: _categories.isEmpty
                            ? _buildEmpty()
                            : RefreshIndicator(
                                onRefresh: _refresh,
                                child: ListView.separated(
                                  itemCount: _categories.length + (_hasMore ? 1 : 0),
                                  separatorBuilder: (context, index) =>
                                      Divider(height: 1, color: Colors.white.withOpacity(0.08)),
                                  itemBuilder: (context, index) {
                                    if (index >= _categories.length) {
                                      return Padding(
                                        padding: const EdgeInsets.all(16),
                                        child: Center(
                                          child: _paging
                                              ? const CircularProgressIndicator()
                                              : OutlinedButton(
                                                  onPressed: _loadMore,
                                                  child: const Text('Load more',
                                                      style: TextStyle(color: Colors.lightBlueAccent)),
                                                ),
                                        ),
                                      );
                                    }
                                    return _buildTile(_categories[index]);
                                  },
                                ),
                              ),
                      ),
                    ],
                  ),
                ),
    );
  }

  Widget _buildEmpty() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.category_outlined, color: Colors.white24, size: 64),
            const SizedBox(height: 12),
            const Text('No categories yet',
                style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold)),
            const SizedBox(height: 6),
            const Text(
              'Categories group your menu items.₹nAdd one with + or seed common ones with Generate.',
              textAlign: TextAlign.center,
              style: TextStyle(color: Colors.white70, fontSize: 13),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildTile(Map<String, dynamic> category) {
    final active = (category['is_active'] ?? 1) == 1;
    return ListTile(
      leading: CircleAvatar(
        backgroundColor: (active ? Colors.green : Colors.red).withOpacity(0.25),
        child: Icon(Icons.category, color: active ? Colors.lightGreenAccent : Colors.redAccent),
      ),
      title: Text(category['name']?.toString() ?? 'Unnamed Category',
          style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w600)),
      subtitle: Text(active ? 'Active' : 'Inactive',
          style: const TextStyle(color: Colors.white70, fontSize: 12)),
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
            _showCategoryForm(category: category);
          } else if (v == 'toggle') {
            await _toggle(category['id']);
          } else if (v == 'delete') {
            final ok = await showDialog<bool>(
              context: context,
              builder: (c) => AlertDialog(
                backgroundColor: const Color(0xFF1A1F3B),
                title: const Text('Delete Category', style: TextStyle(color: Colors.white)),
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
            if (ok == true) await _delete(category['id']);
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
            const Text('Could not load categories',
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
