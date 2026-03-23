import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class BarItemsScreen extends StatefulWidget {
  const BarItemsScreen({super.key});

  @override
  State<BarItemsScreen> createState() => _BarItemsScreenState();
}

class _BarItemsScreenState extends State<BarItemsScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _items = [];

  @override
  void initState() {
    super.initState();
    _fetchItems();
  }

  Future<void> _fetchItems() async {
    try {
      final response = await _api.get('/features/bar/items');
      if (mounted) {
        setState(() {
          _items = response['items']['data'] ?? response['items'] ?? [];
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
    final stockController = TextEditingController(text: item?['stock']?.toString());
    bool isActive = item?['status'] == 1 || item == null;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(item == null ? 'Add Bar Item' : 'Edit Bar Item'),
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
                    TextField(
                      controller: stockController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(labelText: 'Stock', border: OutlineInputBorder()),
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
                      final endpoint = item == null ? '/features/bar/items/store' : '/features/bar/items/update/${item['id']}';
                      await _api.post(endpoint, {
                        'name': nameController.text,
                        'price': priceController.text,
                        'stock': stockController.text,
                        'status': isActive ? 1 : 0,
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
            const Text('Bar Inventory Items', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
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
                        backgroundColor: item['status'] == 1 ? Colors.purple.shade100 : Colors.red.shade100,
                        child: Icon(Icons.local_bar, color: item['status'] == 1 ? Colors.purple : Colors.red),
                      ),
                      title: Text(item['name'] ?? 'Unnamed Item'),
                      subtitle: Text('Price: \$${item['price'] ?? 0} • Stock: ${item['stock'] ?? 0}'),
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
