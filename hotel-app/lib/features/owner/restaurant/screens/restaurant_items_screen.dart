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

  @override
  void initState() {
    super.initState();
    _fetchItems();
  }

  Future<void> _fetchItems() async {
    try {
      final response = await _api.get('/restaurant/item');
      if (mounted) {
        setState(() {
          _items = response['items']['data'] ?? response['items'] ?? [];
          _categories = response['categories'] ?? [];
          _groups = response['groups'] ?? [];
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

  void _showItemForm({dynamic item}) {
    final nameController = TextEditingController(text: item?['name']);
    final priceController = TextEditingController(text: item?['price']?.toString());
    final descriptionController = TextEditingController(text: item?['description']);
    String? selectedCategory = item?['category_id']?.toString();
    String? selectedGroup = item?['group_id']?.toString();
    bool isActive = item?['is_active'] == 1 || item == null;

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
                    TextField(
                      controller: priceController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(labelText: 'Price', border: OutlineInputBorder()),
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
                      hint: const Text('Select Group (Optional)'),
                      items: _groups.map((group) {
                        return DropdownMenuItem<String>(
                          value: group['id'].toString(),
                          child: Text(group['name']),
                        );
                      }).toList(),
                      onChanged: (val) => setDialogState(() => selectedGroup = val),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: descriptionController,
                      maxLines: 2,
                      decoration: const InputDecoration(labelText: 'Description', border: OutlineInputBorder()),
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
                    if (selectedCategory == null) {
                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please select a category')));
                      return;
                    }
                    try {
                      final endpoint = item == null ? '/restaurant/item/save' : '/restaurant/item/save/${item['id']}';
                      await _api.post(endpoint, {
                        'name': nameController.text,
                        'price': priceController.text,
                        'category_id': selectedCategory,
                        'group_id': selectedGroup ?? '',
                        'description': descriptionController.text,
                        'is_active': isActive ? 1 : 0,
                      });
                      if (context.mounted) {
                        Navigator.pop(context);
                        _fetchItems();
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
            const Text('Manage Food Items', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _items.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final item = _items[index];
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: item['is_active'] == 1 ? Colors.green.shade100 : Colors.red.shade100,
                        child: Icon(Icons.fastfood, color: item['is_active'] == 1 ? Colors.green : Colors.red),
                      ),
                      title: Text(item['name'] ?? 'Unnamed Item'),
                      subtitle: Text('Price: \$${item['price'] ?? 0} • Category: ${item['category']?['name'] ?? 'N/A'}'),
                      trailing: IconButton(
                        icon: const Icon(Icons.edit, color: Colors.blue),
                        onPressed: () => _showItemForm(item: item),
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
