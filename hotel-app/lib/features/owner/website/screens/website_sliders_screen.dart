import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class WebsiteSlidersScreen extends StatefulWidget {
  const WebsiteSlidersScreen({super.key});

  @override
  State<WebsiteSlidersScreen> createState() => _WebsiteSlidersScreenState();
}

class _WebsiteSlidersScreenState extends State<WebsiteSlidersScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _sliders = [];

  @override
  void initState() {
    super.initState();
    _fetchSliders();
  }

  Future<void> _fetchSliders() async {
    try {
      final response = await _api.post('/website-builder/sliders-index', {});
      if (mounted) {
        setState(() {
          _sliders = response['sliders']['data'] ?? response['sliders'] ?? [];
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

  void _showSliderForm({dynamic slider}) {
    final nameController = TextEditingController(text: slider?['name']);
    final titleController = TextEditingController(text: slider?['title']);
    final subtitleController = TextEditingController(text: slider?['subtitle']);
    final descriptionController = TextEditingController(text: slider?['description']);
    String sliderType = slider?['slider_type'] ?? 'home';
    bool isActive = slider?['is_active'] == 1 || slider == null;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(slider == null ? 'Add Slider' : 'Edit Slider'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    TextField(
                      controller: nameController,
                      decoration: const InputDecoration(labelText: 'Slider Name (Internal)', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: titleController,
                      decoration: const InputDecoration(labelText: 'Heading/Title', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: subtitleController,
                      decoration: const InputDecoration(labelText: 'Sub Title', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: descriptionController,
                      maxLines: 2,
                      decoration: const InputDecoration(labelText: 'Description', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    DropdownButtonFormField<String>(
                      value: sliderType,
                      decoration: const InputDecoration(labelText: 'Slider Type/Location', border: OutlineInputBorder()),
                      items: const [
                        DropdownMenuItem(value: 'home', child: Text('Home Page')),
                        DropdownMenuItem(value: 'about', child: Text('About Page')),
                        DropdownMenuItem(value: 'rooms', child: Text('Rooms Page')),
                      ],
                      onChanged: (val) => setDialogState(() => sliderType = val!),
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
                      final endpoint = slider == null 
                          ? '/website-builder/store-slider' 
                          : '/website-builder/update-slider/\${slider['id']}';
                      await _api.post(endpoint, {
                        'name': nameController.text,
                        'title': titleController.text,
                        'subtitle': subtitleController.text,
                        'description': descriptionController.text,
                        'slider_type': sliderType,
                        if (isActive) 'is_active': '1',
                      });
                      if (context.mounted) {
                        Navigator.pop(context);
                        _fetchSliders();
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

  void _deleteSlider(int id) async {
    try {
      await _api.delete('/website-builder/delete-slider/$id');
      _fetchSliders();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showSliderForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Manage Website Sliders', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _sliders.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final slider = _sliders[index];
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: slider['is_active'] == 1 ? Colors.green.shade100 : Colors.red.shade100,
                        child: Icon(Icons.view_carousel, color: slider['is_active'] == 1 ? Colors.green : Colors.red),
                      ),
                      title: Text(slider['name'] ?? 'Unnamed Slider'),
                      subtitle: Text('Type: \${slider['slider_type']?.toUpperCase() ?? 'N/A'} • Images: \${slider['images']?.length ?? 0}'),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(
                            icon: const Icon(Icons.image, color: Colors.purple),
                            tooltip: 'Manage Images',
                            onPressed: () {
                              ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Image management opening...')));
                            },
                          ),
                          IconButton(
                            icon: const Icon(Icons.edit, color: Colors.blue),
                            onPressed: () => _showSliderForm(slider: slider),
                          ),
                          IconButton(
                            icon: const Icon(Icons.delete, color: Colors.red),
                            onPressed: () {
                              showDialog(
                                context: context,
                                builder: (context) => AlertDialog(
                                  title: const Text('Confirm Deletion'),
                                  content: const Text('Are you sure you want to delete this slider?'),
                                  actions: [
                                    TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                                    TextButton(
                                      onPressed: () {
                                        Navigator.pop(context);
                                        _deleteSlider(slider['id']);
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
