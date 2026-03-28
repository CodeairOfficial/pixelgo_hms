import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminManagePagesScreen extends StatefulWidget {
  const AdminManagePagesScreen({super.key});

  @override
  State<AdminManagePagesScreen> createState() => _AdminManagePagesScreenState();
}

class _AdminManagePagesScreenState extends State<AdminManagePagesScreen> {
  bool _isLoading = true;
  List<dynamic> _pages = [];

  @override
  void initState() {
    super.initState();
    _fetchPages();
  }

  Future<void> _fetchPages() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/frontend/manage-pages');
      setState(() {
        _pages = res['data']?['pData'] ?? [];
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _deletePage(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/frontend/manage-pages/delete/$id', {});
      _fetchPages();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showPageDialog([Map<String, dynamic>? page]) {
    final isEditing = page != null;
    final nameCtrl = TextEditingController(text: page?['name'] ?? '');
    final slugCtrl = TextEditingController(text: page?['slug'] ?? '');

    showDialog(
      context: context,
      builder: (context) {
        return AlertDialog(
          title: Text(isEditing ? 'Edit Page' : 'Add Page'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(
                controller: nameCtrl,
                decoration: const InputDecoration(labelText: 'Page Name'),
              ),
              const SizedBox(height: 16),
              TextField(
                controller: slugCtrl,
                decoration: const InputDecoration(labelText: 'Slug'),
              ),
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                if (nameCtrl.text.isEmpty || slugCtrl.text.isEmpty) return;
                try {
                  final api = context.read<ApiClient>();
                  final endpoint = isEditing ? '/frontend/manage-pages/update' : '/frontend/manage-pages';
                  final data = isEditing 
                    ? {'id': page['id'], 'name': nameCtrl.text, 'slug': slugCtrl.text}
                    : {'name': nameCtrl.text, 'slug': slugCtrl.text};
                  await api.post(endpoint, data);
                  if (mounted) {
                    Navigator.pop(context);
                    _fetchPages();
                  }
                } catch (e) {
                  if (mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                  }
                }
              },
              child: const Text('Save'),
            ),
          ],
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        title: const Text('Manage Pages'),
        actions: [
          IconButton(icon: const Icon(Icons.add), onPressed: _showPageDialog),
        ],
      ),
      body: _pages.isEmpty
          ? const Center(child: Text('No pages found'))
          : ListView.builder(
              itemCount: _pages.length,
              itemBuilder: (context, index) {
                final page = _pages[index];
                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    title: Text(page['name'] ?? ''),
                    subtitle: Text('Slug: ${page['slug']} | Default: ${page['is_default'] == 1 ? "Yes" : "No"}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.edit, color: Colors.blue),
                          onPressed: () => _showPageDialog(page),
                        ),
                        if (page['is_default'] != 1)
                          IconButton(
                            icon: const Icon(Icons.delete, color: Colors.red),
                            onPressed: () => _deletePage(page['id']),
                          ),
                      ],
                    ),
                  ),
                );
              },
            ),
    );
  }
}
