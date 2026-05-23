import 'dart:io';
import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class AdminThemesScreen extends StatefulWidget {
  const AdminThemesScreen({super.key});

  @override
  State<AdminThemesScreen> createState() => _AdminThemesScreenState();
}

class _AdminThemesScreenState extends State<AdminThemesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _themes = [];

  @override
  void initState() {
    super.initState();
    _fetchThemes();
  }

  Future<void> _fetchThemes() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/themes/');
      if (mounted) {
        setState(() {
          _themes = res['templates'] ?? [];
          _loading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _activateTheme(String name) async {
    try {
      await _api.post('/themes/activate/$name', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Theme Activated')));
        _fetchThemes();
      }
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  Future<void> _showUploadDialog() async {
    final nameCtrl = TextEditingController();
    final slugCtrl = TextEditingController();
    File? selectedFile;
    String? selectedFileName;
    bool uploading = false;
    String? localError;

    await showDialog(
      context: context,
      barrierDismissible: false,
      builder: (dialogContext) {
        return StatefulBuilder(
          builder: (ctx, setLocal) {
            return AlertDialog(
              title: const Text('Upload Theme'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    TextField(
                      controller: nameCtrl,
                      decoration: const InputDecoration(
                        labelText: 'Display Name',
                        border: OutlineInputBorder(),
                      ),
                    ),
                    const SizedBox(height: 12),
                    TextField(
                      controller: slugCtrl,
                      decoration: const InputDecoration(
                        labelText: 'Slug (folder name, unique)',
                        helperText: 'lowercase, no spaces, e.g. ocean-breeze',
                        border: OutlineInputBorder(),
                      ),
                    ),
                    const SizedBox(height: 12),
                    OutlinedButton.icon(
                      onPressed: uploading
                          ? null
                          : () async {
                              final result = await FilePicker.platform.pickFiles(
                                type: FileType.custom,
                                allowedExtensions: ['zip'],
                              );
                              if (result != null && result.files.single.path != null) {
                                setLocal(() {
                                  selectedFile = File(result.files.single.path!);
                                  selectedFileName = result.files.single.name;
                                });
                              }
                            },
                      icon: const Icon(Icons.attach_file),
                      label: Text(selectedFileName ?? 'Pick theme zip'),
                    ),
                    if (localError != null) ...[
                      const SizedBox(height: 12),
                      Text(localError!, style: const TextStyle(color: Colors.red)),
                    ],
                  ],
                ),
              ),
              actions: [
                TextButton(
                  onPressed: uploading ? null : () => Navigator.pop(dialogContext),
                  child: const Text('Cancel'),
                ),
                ElevatedButton(
                  onPressed: uploading
                      ? null
                      : () async {
                          if (nameCtrl.text.trim().isEmpty || slugCtrl.text.trim().isEmpty || selectedFile == null) {
                            setLocal(() => localError = 'Name, slug and zip file are all required');
                            return;
                          }
                          setLocal(() {
                            uploading = true;
                            localError = null;
                          });
                          try {
                            await _api.multipartPost(
                              '/themes/store',
                              'theme_file',
                              selectedFile!,
                              additionalFields: {
                                'name': nameCtrl.text.trim(),
                                'slug': slugCtrl.text.trim(),
                              },
                            );
                            if (!mounted) return;
                            Navigator.pop(dialogContext);
                            ScaffoldMessenger.of(context).showSnackBar(
                              const SnackBar(content: Text('Theme uploaded')),
                            );
                            _fetchThemes();
                          } catch (e) {
                            setLocal(() {
                              uploading = false;
                              localError = e.toString().replaceFirst('Exception: ', '');
                            });
                          }
                        },
                  child: uploading
                      ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2))
                      : const Text('Upload'),
                ),
              ],
            );
          },
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      floatingActionButton: FloatingActionButton.extended(
        onPressed: _showUploadDialog,
        icon: const Icon(Icons.upload),
        label: const Text('Upload Theme'),
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : GridView.builder(
              padding: const EdgeInsets.all(16),
              gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                crossAxisCount: 3,
                crossAxisSpacing: 16,
                mainAxisSpacing: 16,
                childAspectRatio: 0.8,
              ),
              itemCount: _themes.length,
              itemBuilder: (context, index) {
                final theme = _themes[index];
                final isActive = theme['is_active'] == true || theme['is_active'] == 1;
                return Card(
                  clipBehavior: Clip.antiAlias,
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.stretch,
                    children: [
                      Expanded(
                        child: Container(
                          color: Colors.grey.shade200,
                          child: const Icon(Icons.web, size: 64, color: Colors.grey),
                        ),
                      ),
                      Padding(
                        padding: const EdgeInsets.all(8.0),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text(theme['name'] ?? 'Theme', style: const TextStyle(fontWeight: FontWeight.bold)),
                            if (isActive)
                              const Chip(label: Text('Active', style: TextStyle(fontSize: 10)), backgroundColor: Colors.greenAccent)
                            else
                              TextButton(
                                onPressed: () => _activateTheme(theme['name']),
                                child: const Text('Activate'),
                              ),
                          ],
                        ),
                      ),
                    ],
                  ),
                );
              },
            ),
    );
  }
}