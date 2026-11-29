import 'dart:io';
import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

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
      final response = await _api.get('/website/sliders');
      if (mounted) {
        setState(() {
          _sliders = response['sliders'] ?? [];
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
                          ? '/website/sliders/store' 
                          : '/website/sliders/update/${slider['id']}';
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
      await _api.post('/website/sliders/delete/$id', {});
      _fetchSliders();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  Future<void> _manageImages(dynamic slider) async {
    final sliderId = slider['id'];
    if (sliderId == null) return;
    dynamic currentSlider = slider;

    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) {
          final images = (currentSlider['images'] is List) ? (currentSlider['images'] as List) : <dynamic>[];

          Future<void> refresh() async {
            await _fetchSliders();
            final updated = _sliders.firstWhere((s) => s['id'] == sliderId, orElse: () => currentSlider);
            setModal(() => currentSlider = updated);
          }

          Future<void> addImage() async {
            final positionCtrl = TextEditingController(text: '0');
            final pos = await showDialog<String?>(
              context: context,
              builder: (d) => AlertDialog(
                title: const Text('Image Position'),
                content: TextField(
                  controller: positionCtrl,
                  keyboardType: TextInputType.number,
                  decoration: const InputDecoration(labelText: 'Position'),
                ),
                actions: [
                  TextButton(onPressed: () => Navigator.pop(d), child: const Text('Cancel')),
                  ElevatedButton(onPressed: () => Navigator.pop(d, positionCtrl.text.trim()), child: const Text('Continue')),
                ],
              ),
            );
            if (pos == null) return;

            final picked = await FilePicker.platform.pickFiles(type: FileType.image);
            if (picked == null || picked.files.isEmpty) return;
            final path = picked.files.single.path;
            if (path == null) return;
            final file = File(path);
            try {
              await _api.multipartPost(
                '/website/sliders/$sliderId/image',
                'image',
                file,
                additionalFields: {'position': pos.isEmpty ? '0' : pos},
              );
              await refresh();
            } catch (e) {
              if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
            }
          }

          Future<void> deleteImage(int imageId) async {
            try {
              await _api.post('/website/sliders/image/delete/$imageId', {});
              await refresh();
            } catch (e) {
              if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
            }
          }

          Future<void> updateImagePosition(int imageId, dynamic currentPos) async {
            final ctrl = TextEditingController(text: currentPos?.toString() ?? '0');
            final nextPos = await showDialog<String?>(
              context: context,
              builder: (d) => AlertDialog(
                title: const Text('Update Position'),
                content: TextField(
                  controller: ctrl,
                  keyboardType: TextInputType.number,
                  decoration: const InputDecoration(labelText: 'Position'),
                ),
                actions: [
                  TextButton(onPressed: () => Navigator.pop(d), child: const Text('Cancel')),
                  ElevatedButton(onPressed: () => Navigator.pop(d, ctrl.text.trim()), child: const Text('Save')),
                ],
              ),
            );
            if (nextPos == null) return;
            try {
              await _api.post('/website/sliders/image/$imageId/update', {'position': nextPos});
              await refresh();
            } catch (e) {
              if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
            }
          }

          return AlertDialog(
            title: Text('Slider #$sliderId Images'),
            content: SizedBox(
              width: 420,
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Align(
                    alignment: Alignment.centerLeft,
                    child: OutlinedButton.icon(
                      icon: const Icon(Icons.add_photo_alternate),
                      label: const Text('Add Image'),
                      onPressed: addImage,
                    ),
                  ),
                  const SizedBox(height: 12),
                  if (images.isEmpty)
                    const Text('No images found.')
                  else
                    Flexible(
                      child: ListView.separated(
                        shrinkWrap: true,
                        itemCount: images.length,
                        separatorBuilder: (_, __) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          final img = images[index];
                          final id = img['id'];
                          final pos = img['position'] ?? 0;
                          return ListTile(
                            leading: const Icon(Icons.image),
                            title: Text('Image #${id ?? ''}'),
                            subtitle: Text('Position: $pos'),
                            trailing: Row(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                IconButton(
                                  icon: const Icon(Icons.swap_vert),
                                  onPressed: id == null ? null : () => updateImagePosition(id, pos),
                                ),
                                IconButton(
                                  icon: const Icon(Icons.delete, color: MistralColors.red),
                                  onPressed: id == null ? null : () => deleteImage(id),
                                ),
                              ],
                            ),
                          );
                        },
                      ),
                    ),
                ],
              ),
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(c), child: const Text('Close')),
            ],
          );
        },
      ),
    );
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
                        backgroundColor: slider['is_active'] == 1 ? MistralColors.mint : MistralColors.errorTint,
                        child: Icon(Icons.view_carousel, color: slider['is_active'] == 1 ? MistralColors.green : MistralColors.red),
                      ),
                      title: Text(slider['name'] ?? 'Unnamed Slider'),
                      subtitle: Text("Type: ${ (slider['slider_type'] ?? 'N/A').toString().toUpperCase() } • Images: ${ (slider['images'] is List) ? (slider['images'] as List).length : 0 }"),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(
                            icon: const Icon(Icons.image, color: MistralColors.blue),
                            tooltip: 'Manage Images',
                            onPressed: () {
                              _manageImages(slider);
                            },
                          ),
                          IconButton(
                            icon: const Icon(Icons.edit, color: MistralColors.blue),
                            onPressed: () => _showSliderForm(slider: slider),
                          ),
                          IconButton(
                            icon: const Icon(Icons.delete, color: MistralColors.red),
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
