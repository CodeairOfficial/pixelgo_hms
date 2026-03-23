import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class EventPackagesScreen extends StatefulWidget {
  const EventPackagesScreen({super.key});

  @override
  State<EventPackagesScreen> createState() => _EventPackagesScreenState();
}

class _EventPackagesScreenState extends State<EventPackagesScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _packages = [];

  @override
  void initState() {
    super.initState();
    _fetchPackages();
  }

  Future<void> _fetchPackages() async {
    try {
      final response = await _api.get('/features/events/packages');
      if (mounted) {
        setState(() {
          _packages = response['packages']['data'] ?? response['packages'] ?? [];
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

  void _showPackageForm({dynamic package}) {
    final nameController = TextEditingController(text: package?['name']);
    final priceController = TextEditingController(text: package?['price']?.toString());
    final descriptionController = TextEditingController(text: package?['description']);
    bool isActive = package?['status'] == 1 || package == null;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(package == null ? 'Add Package' : 'Edit Package'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    TextField(
                      controller: nameController,
                      decoration: const InputDecoration(labelText: 'Package Name', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: priceController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(labelText: 'Price', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: descriptionController,
                      maxLines: 3,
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
                    try {
                      final endpoint = package == null ? '/features/events/packages/store' : '/features/events/packages/update/${package['id']}';
                      await _api.post(endpoint, {
                        'name': nameController.text,
                        'price': priceController.text,
                        'description': descriptionController.text,
                        'status': isActive ? 1 : 0,
                      });
                      if (context.mounted) {
                        Navigator.pop(context);
                        _fetchPackages();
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
        onPressed: () => _showPackageForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Manage Packages', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _packages.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final package = _packages[index];
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: package['status'] == 1 ? Colors.green.shade100 : Colors.red.shade100,
                        child: Icon(Icons.inventory_2, color: package['status'] == 1 ? Colors.green : Colors.red),
                      ),
                      title: Text(package['name'] ?? 'Unnamed Package'),
                      subtitle: Text('Price: \$${package['price'] ?? '0.00'}'),
                      trailing: IconButton(
                        icon: const Icon(Icons.edit, color: Colors.blue),
                        onPressed: () => _showPackageForm(package: package),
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
