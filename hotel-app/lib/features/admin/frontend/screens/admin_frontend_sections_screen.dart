import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminFrontendSectionsScreen extends StatefulWidget {
  final String sectionKey;
  const AdminFrontendSectionsScreen({super.key, required this.sectionKey});

  @override
  State<AdminFrontendSectionsScreen> createState() => _AdminFrontendSectionsScreenState();
}

class _AdminFrontendSectionsScreenState extends State<AdminFrontendSectionsScreen> {
  bool _isLoading = true;
  Map<String, dynamic> _section = {};
  Map<String, dynamic>? _content;
  List<dynamic> _elements = [];

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  @override
  void didUpdateWidget(covariant AdminFrontendSectionsScreen oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.sectionKey != widget.sectionKey) {
      _fetchData();
    }
  }

  Future<void> _fetchData() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/frontend/frontend-sections/${widget.sectionKey}');
      setState(() {
        _section = Map<String, dynamic>.from(res['data']?['section'] ?? {});
        _content = res['data']?['content'];
        _elements = res['data']?['elements'] ?? [];
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _deleteElement(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/frontend/remove/$id', {});
      _fetchData();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showElementForm([Map<String, dynamic>? element]) async {
    // A complex form based on section keys would go here.
    // For now, we simulate navigating to the frontendElement view.
    try {
      final api = context.read<ApiClient>();
      final endpoint = element != null 
          ? '/frontend/frontend-element/${widget.sectionKey}/${element['id']}'
          : '/frontend/frontend-element/${widget.sectionKey}';
      await api.get(endpoint);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Element form loaded (UI Placeholder)')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error loading element: $e')));
      }
    }
  }

  void _showSeoForm(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.get('/frontend/frontend-element-seo/${widget.sectionKey}/$id');
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('SEO Form loaded (UI Placeholder)')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error loading SEO: $e')));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    final contentData = _content?['data_values'] ?? {};

    return Scaffold(
      appBar: AppBar(
        title: Text('Manage ${_section['name'] ?? widget.sectionKey}'),
        actions: [
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetchData),
        ],
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Static Content', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            Card(
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    ...contentData.entries.map<Widget>((e) {
                      return Padding(
                        padding: const EdgeInsets.only(bottom: 8.0),
                        child: Text('${e.key}: ${e.value}'),
                      );
                    }).toList(),
                    const SizedBox(height: 16),
                    ElevatedButton(
                      onPressed: () {
                        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Submit Static Content (Form)')));
                      },
                      child: const Text('Update Content'),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('Dynamic Elements', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                ElevatedButton.icon(
                  onPressed: () => _showElementForm(),
                  icon: const Icon(Icons.add),
                  label: const Text('Add New'),
                ),
              ],
            ),
            const SizedBox(height: 8),
            if (_elements.isEmpty) const Text('No dynamic elements found') else ..._elements.map((el) {
              final val = el['data_values'] ?? {};
              final title = val['title'] ?? val['name'] ?? 'Element #${el['id']}';
              return Card(
                child: ListTile(
                  title: Text(title),
                  trailing: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      IconButton(
                        icon: const Icon(Icons.search, color: Colors.green),
                        onPressed: () => _showSeoForm(el['id']),
                        tooltip: 'SEO Settings',
                      ),
                      IconButton(
                        icon: const Icon(Icons.edit, color: Colors.blue),
                        onPressed: () => _showElementForm(el),
                        tooltip: 'Edit Element',
                      ),
                      IconButton(
                        icon: const Icon(Icons.delete, color: Colors.red),
                        onPressed: () => _deleteElement(el['id']),
                        tooltip: 'Delete Element',
                      ),
                    ],
                  ),
                ),
              );
            }).toList(),
          ],
        ),
      ),
    );
  }
}
