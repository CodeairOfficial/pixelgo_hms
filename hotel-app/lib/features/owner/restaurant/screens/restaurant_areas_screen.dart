import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantAreasScreen extends StatefulWidget {
  const RestaurantAreasScreen({super.key});

  @override
  State<RestaurantAreasScreen> createState() => _RestaurantAreasScreenState();
}

class _RestaurantAreasScreenState extends State<RestaurantAreasScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _areas = [];

  @override
  void initState() {
    super.initState();
    _fetchAreas();
  }

  Future<void> _fetchAreas() async {
    try {
      final response = await _api.get('/restaurant/area');
      if (mounted) {
        setState(() {
          _areas = response['areas']['data'] ?? response['areas'] ?? [];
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

  void _showAreaForm({dynamic area}) {
    final nameController = TextEditingController(text: area?['name']);
    bool isActive = area?['status'] == 1 || area == null;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(area == null ? 'Add Area' : 'Edit Area'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    TextField(
                      controller: nameController,
                      decoration: const InputDecoration(labelText: 'Area Name', border: OutlineInputBorder()),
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
                      final endpoint = area == null ? '/restaurant/area/save' : '/restaurant/area/save/${area['id']}';
                      await _api.post(endpoint, {
                        'name': nameController.text,
                        'status': isActive ? 1 : 0,
                      });
                      if (context.mounted) {
                        Navigator.pop(context);
                        _fetchAreas();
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
        onPressed: () => _showAreaForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Manage Areas', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _areas.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final area = _areas[index];
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: area['status'] == 1 ? Colors.green.shade100 : Colors.red.shade100,
                        child: Icon(Icons.map, color: area['status'] == 1 ? Colors.green : Colors.red),
                      ),
                      title: Text(area['name'] ?? 'Unnamed Area'),
                      subtitle: Text(area['status'] == 1 ? 'Active' : 'Inactive'),
                      trailing: IconButton(
                        icon: const Icon(Icons.edit, color: Colors.blue),
                        onPressed: () => _showAreaForm(area: area),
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
