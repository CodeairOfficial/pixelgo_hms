import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class WebsiteFeaturesScreen extends StatefulWidget {
  const WebsiteFeaturesScreen({super.key});

  @override
  State<WebsiteFeaturesScreen> createState() => _WebsiteFeaturesScreenState();
}

class _WebsiteFeaturesScreenState extends State<WebsiteFeaturesScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _features = [];

  @override
  void initState() {
    super.initState();
    _fetchFeatures();
  }

  Future<void> _fetchFeatures() async {
    try {
      final response = await _api.get('/website/features');
      if (mounted) {
        setState(() {
          _features = response['features'] ?? [];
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

  void _showFeatureForm({dynamic feature}) {
    final nameController = TextEditingController(text: feature?['name']);
    final iconController = TextEditingController(text: feature?['icon']);
    final descriptionController = TextEditingController(text: feature?['description']);
    final positionController = TextEditingController(text: feature?['position']?.toString() ?? '0');
    bool isActive = feature?['is_active'] == 1 || feature == null;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(feature == null ? 'Add Feature' : 'Edit Feature'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    TextField(
                      controller: nameController,
                      decoration: const InputDecoration(labelText: 'Feature Name', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: iconController,
                      decoration: const InputDecoration(labelText: 'Icon Class (e.g. fas fa-star)', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: positionController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(labelText: 'Sort Position', border: OutlineInputBorder()),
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
                      final endpoint = feature == null ? '/website/features/store' : '/website/features/update/${feature['id']}';
                      final payload = <String, dynamic>{
                        'name': nameController.text,
                        'icon': iconController.text,
                        'position': positionController.text,
                        'description': descriptionController.text,
                        if (isActive) 'is_active': '1',
                      };
                      await _api.post(endpoint, payload);
                      if (context.mounted) {
                        Navigator.pop(context);
                        _fetchFeatures();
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

  void _deleteFeature(int id) async {
    try {
      await _api.post('/website/features/delete/$id', {});
      _fetchFeatures();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showFeatureForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Manage Website Features', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _features.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final feature = _features[index];
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: feature['is_active'] == 1 ? MistralColors.sky : MistralColors.line,
                        child: Icon(Icons.star, color: feature['is_active'] == 1 ? MistralColors.blue : MistralColors.muted),
                      ),
                      title: Text(feature['name'] ?? 'Unnamed Feature'),
                      subtitle: Text(feature['description'] ?? 'No description'),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(
                            icon: const Icon(Icons.edit, color: MistralColors.blue),
                            onPressed: () => _showFeatureForm(feature: feature),
                          ),
                          IconButton(
                            icon: const Icon(Icons.delete, color: MistralColors.red),
                            onPressed: () {
                              showDialog(
                                context: context,
                                builder: (context) => AlertDialog(
                                  title: const Text('Confirm Deletion'),
                                  content: const Text('Are you sure you want to delete this feature?'),
                                  actions: [
                                    TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                                    TextButton(
                                      onPressed: () {
                                        Navigator.pop(context);
                                        _deleteFeature(feature['id']);
                                      },
                                      child: const Text('Delete', style: TextStyle(color: MistralColors.red)),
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
