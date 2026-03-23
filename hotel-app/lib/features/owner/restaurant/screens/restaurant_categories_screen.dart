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

  @override
  void initState() {
    super.initState();
    _fetchCategories();
  }

  Future<void> _fetchCategories() async {
    try {
      final response = await _api.get('/restaurant/category');
      if (mounted) {
        setState(() {
          _categories = response['categories']['data'] ?? response['categories'] ?? [];
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showCategoryForm({dynamic category}) {
    final nameController = TextEditingController(text: category?['name']);
    bool isActive = category?['status'] == 1 || category == null;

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
                    const SizedBox(height: 16),
                    SwitchListTile(
                      title: const Text('Active Status'),
                      value: isActive,
                      onChanged: (val) => setDialogState(() => isActive = val),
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
                        'status': isActive ? 1 : 0,
                      });
                      if (context.mounted) {
                        Navigator.pop(context);
                        _fetchCategories();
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
            const Text('Manage Categories', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _categories.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final category = _categories[index];
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: category['status'] == 1 ? Colors.green.shade100 : Colors.red.shade100,
                        child: Icon(Icons.category, color: category['status'] == 1 ? Colors.green : Colors.red),
                      ),
                      title: Text(category['name'] ?? 'Unnamed Category'),
                      subtitle: Text(category['status'] == 1 ? 'Active' : 'Inactive'),
                      trailing: IconButton(
                        icon: const Icon(Icons.edit, color: Colors.blue),
                        onPressed: () => _showCategoryForm(category: category),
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
