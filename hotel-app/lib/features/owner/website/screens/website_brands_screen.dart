import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class WebsiteBrandsScreen extends StatefulWidget {
  const WebsiteBrandsScreen({super.key});

  @override
  State<WebsiteBrandsScreen> createState() => _WebsiteBrandsScreenState();
}

class _WebsiteBrandsScreenState extends State<WebsiteBrandsScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _brands = [];

  @override
  void initState() {
    super.initState();
    _fetchBrands();
  }

  Future<void> _fetchBrands() async {
    try {
      final response = await _api.post('/website-builder/brands-index', {});
      if (mounted) {
        setState(() {
          _brands = response['brands']['data'] ?? response['brands'] ?? [];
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

  void _showBrandForm({dynamic brand}) {
    final nameController = TextEditingController(text: brand?['name']);
    final urlController = TextEditingController(text: brand?['url']);
    final positionController = TextEditingController(text: brand?['position']?.toString() ?? '0');
    bool isActive = brand?['is_active'] == 1 || brand == null;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(brand == null ? 'Add Brand' : 'Edit Brand'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    TextField(
                      controller: nameController,
                      decoration: const InputDecoration(labelText: 'Brand Name', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: urlController,
                      decoration: const InputDecoration(labelText: 'Website URL (Optional)', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: positionController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(labelText: 'Sort Position', border: OutlineInputBorder()),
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
                      final endpoint = brand == null 
                          ? '/website-builder/store-brand' 
                          : '/website-builder/update-brand/\${brand['id']}';
                      await _api.post(endpoint, {
                        'name': nameController.text,
                        'url': urlController.text,
                        'position': positionController.text,
                        if (isActive) 'is_active': '1',
                      });
                      if (context.mounted) {
                        Navigator.pop(context);
                        _fetchBrands();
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

  void _deleteBrand(int id) async {
    try {
      await _api.delete('/website-builder/delete-brand/$id');
      _fetchBrands();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showBrandForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Manage Brands/Partners', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _brands.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final brand = _brands[index];
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: brand['is_active'] == 1 ? Colors.blue.shade100 : Colors.grey.shade300,
                        child: Icon(Icons.business, color: brand['is_active'] == 1 ? Colors.blue : Colors.grey),
                      ),
                      title: Text(brand['name'] ?? 'Unnamed Brand'),
                      subtitle: Text(brand['url'] ?? 'No URL provided'),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(
                            icon: const Icon(Icons.image, color: Colors.purple),
                            tooltip: 'Update Logo',
                            onPressed: () {
                              ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Image upload coming soon...')));
                            },
                          ),
                          IconButton(
                            icon: const Icon(Icons.edit, color: Colors.blue),
                            onPressed: () => _showBrandForm(brand: brand),
                          ),
                          IconButton(
                            icon: const Icon(Icons.delete, color: Colors.red),
                            onPressed: () {
                              showDialog(
                                context: context,
                                builder: (context) => AlertDialog(
                                  title: const Text('Confirm Deletion'),
                                  content: const Text('Are you sure you want to delete this brand?'),
                                  actions: [
                                    TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                                    TextButton(
                                      onPressed: () {
                                        Navigator.pop(context);
                                        _deleteBrand(brand['id']);
                                      },
                                      child: const Text('Delete', style: TextStyle(color: Colors.red)),
                                    ),
                                  ],
                                ),
                              );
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
}
