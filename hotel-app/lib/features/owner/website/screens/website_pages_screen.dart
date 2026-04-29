import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class WebsitePagesScreen extends StatefulWidget {
  const WebsitePagesScreen({super.key});

  @override
  State<WebsitePagesScreen> createState() => _WebsitePagesScreenState();
}

class _WebsitePagesScreenState extends State<WebsitePagesScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _pages = [];

  @override
  void initState() {
    super.initState();
    _fetchPages();
  }

  Future<void> _fetchPages() async {
    try {
      final response = await _api.get('/website/pages');
      if (mounted) {
        setState(() {
          _pages = response['pages']['data'] ?? response['pages'] ?? [];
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

  void _showPageForm({dynamic page}) {
    final titleController = TextEditingController(text: page?['title']);
    final slugController = TextEditingController(text: page?['slug']);
    final contentController = TextEditingController(text: page?['content']);
    bool isPublished = page?['is_published'] == 1 || page == null;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(page == null ? 'Add Page' : 'Edit Page'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    TextField(
                      controller: titleController,
                      decoration: const InputDecoration(labelText: 'Page Title', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: slugController,
                      decoration: const InputDecoration(labelText: 'Slug (e.g., about-us)', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: contentController,
                      maxLines: 5,
                      decoration: const InputDecoration(labelText: 'Page Content (HTML allowed)', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    SwitchListTile(
                      title: const Text('Published Status'),
                      value: isPublished,
                      onChanged: (val) => setDialogState(() => isPublished = val),
                    ),
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                ElevatedButton(
                  onPressed: () async {
                    try {
                      final endpoint = page == null ? '/website/pages/store' : '/website/pages/update/${page['id']}';
                      final payload = <String, dynamic>{
                        'title': titleController.text,
                        'slug': slugController.text,
                        'content': contentController.text,
                        if (page != null) 'is_published': isPublished ? 1 : 0,
                      };
                      await _api.post(endpoint, payload);
                      if (context.mounted) {
                        Navigator.pop(context);
                        _fetchPages();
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

  void _deletePage(int id) async {
    try {
      await _api.post('/website/pages/delete/$id', {});
      _fetchPages();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showPageForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Manage Custom Pages', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _pages.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final page = _pages[index];
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: page['is_published'] == 1 ? Colors.green.shade100 : Colors.orange.shade100,
                        child: Icon(Icons.article, color: page['is_published'] == 1 ? Colors.green : Colors.orange),
                      ),
                      title: Text(page['title'] ?? 'Unnamed Page'),
                      subtitle: Text('/${page['slug'] ?? ''}'),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(
                            icon: const Icon(Icons.edit, color: Colors.blue),
                            onPressed: () => _showPageForm(page: page),
                          ),
                          IconButton(
                            icon: const Icon(Icons.delete, color: Colors.red),
                            onPressed: () {
                              showDialog(
                                context: context,
                                builder: (context) => AlertDialog(
                                  title: const Text('Confirm Deletion'),
                                  content: const Text('Are you sure you want to delete this page?'),
                                  actions: [
                                    TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                                    TextButton(
                                      onPressed: () {
                                        Navigator.pop(context);
                                        _deletePage(page['id']);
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
