import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminChangelogScreen extends StatefulWidget {
  const AdminChangelogScreen({super.key});

  @override
  State<AdminChangelogScreen> createState() => _AdminChangelogScreenState();
}

class _AdminChangelogScreenState extends State<AdminChangelogScreen> {
  bool _isLoading = true;
  List<dynamic> _changelogs = [];
  Map<String, dynamic> _statistics = {};

  @override
  void initState() {
    super.initState();
    _fetchChangelogs();
  }

  Future<void> _fetchChangelogs() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/changelog');
      setState(() {
        _changelogs = res['data']?['changelogs']?['data'] ?? [];
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showStatistics() async {
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/changelog/statistics');
      final stats = res['data']?['statistics'];
      if (mounted && stats != null) {
        showDialog(
          context: context,
          builder: (context) {
            return AlertDialog(
              title: const Text('Changelog Statistics'),
              content: SingleChildScrollView(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Text('Total Changelogs: ${stats['total_changelogs']}'),
                    Text('Published: ${stats['published_changelogs']}'),
                    Text('Drafts: ${stats['draft_changelogs']}'),
                    Text('Critical: ${stats['critical_changelogs']}'),
                    const Divider(),
                    Text('Total Views: ${stats['total_views']}'),
                    Text('Admin Views: ${stats['admin_views']}'),
                    Text('Owner Views: ${stats['owner_views']}'),
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Close')),
              ],
            );
          },
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showChangelogForm([Map<String, dynamic>? changelog]) {
    final isEditing = changelog != null;
    final versionCtrl = TextEditingController(text: changelog?['version'] ?? '');
    final titleCtrl = TextEditingController(text: changelog?['title'] ?? '');
    final typeCtrl = TextEditingController(text: changelog?['type'] ?? 'minor');
    final statusCtrl = TextEditingController(text: changelog?['status'] ?? 'draft');
    final releaseDateCtrl = TextEditingController(text: changelog?['release_date'] ?? DateTime.now().toIso8601String().split('T')[0]);
    final contentCtrl = TextEditingController(text: changelog?['content'] ?? '');
    
    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(builder: (context, setDialogState) {
          return AlertDialog(
            title: Text(isEditing ? 'Edit Changelog' : 'Add Changelog'),
            content: SingleChildScrollView(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  TextField(controller: versionCtrl, decoration: const InputDecoration(labelText: 'Version (e.g. 1.0.0)')),
                  TextField(controller: titleCtrl, decoration: const InputDecoration(labelText: 'Title')),
                  DropdownButtonFormField<String>(
                    value: typeCtrl.text,
                    decoration: const InputDecoration(labelText: 'Type'),
                    items: const [
                      DropdownMenuItem(value: 'major', child: Text('Major')),
                      DropdownMenuItem(value: 'minor', child: Text('Minor')),
                      DropdownMenuItem(value: 'patch', child: Text('Patch')),
                      DropdownMenuItem(value: 'hotfix', child: Text('Hotfix')),
                    ],
                    onChanged: (val) { if (val != null) setDialogState(() => typeCtrl.text = val); },
                  ),
                  DropdownButtonFormField<String>(
                    value: statusCtrl.text,
                    decoration: const InputDecoration(labelText: 'Status'),
                    items: const [
                      DropdownMenuItem(value: 'draft', child: Text('Draft')),
                      DropdownMenuItem(value: 'published', child: Text('Published')),
                    ],
                    onChanged: (val) { if (val != null) setDialogState(() => statusCtrl.text = val); },
                  ),
                  TextField(controller: releaseDateCtrl, decoration: const InputDecoration(labelText: 'Release Date (YYYY-MM-DD)')),
                  TextField(controller: contentCtrl, decoration: const InputDecoration(labelText: 'Content'), maxLines: 5),
                ],
              ),
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
              ElevatedButton(
                onPressed: () async {
                  if (versionCtrl.text.isEmpty || titleCtrl.text.isEmpty) return;
                  try {
                    final api = context.read<ApiClient>();
                    final endpoint = isEditing ? '/changelog/update/${changelog['id']}' : '/changelog/store';
                    final data = {
                      'version': versionCtrl.text,
                      'title': titleCtrl.text,
                      'type': typeCtrl.text,
                      'status': statusCtrl.text,
                      'release_date': releaseDateCtrl.text,
                      'content': contentCtrl.text,
                    };
                    await api.post(endpoint, data);
                    if (mounted) {
                      Navigator.pop(context);
                      _fetchChangelogs();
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
        });
      },
    );
  }

  void _showChangelogDetail(String version) async {
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/changelog/show/$version');
      final log = res['data']?['changelog'];
      if (mounted && log != null) {
        showDialog(
          context: context,
          builder: (context) {
            return AlertDialog(
              title: Text('${log['version']} - ${log['title']}'),
              content: SingleChildScrollView(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Text('Type: ${log['type']} | Status: ${log['status']}'),
                    Text('Released: ${log['release_date']}'),
                    const Divider(),
                    const Text('Content:', style: TextStyle(fontWeight: FontWeight.bold)),
                    Text(log['content'] ?? 'No content'),
                    if (log['features_added'] != null) ...[
                      const SizedBox(height: 8),
                      const Text('Added:', style: TextStyle(fontWeight: FontWeight.bold)),
                      Text(log['features_added']),
                    ]
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Close')),
              ],
            );
          },
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        title: const Text('Changelog Management'),
        actions: [
          IconButton(icon: const Icon(Icons.bar_chart), onPressed: _showStatistics, tooltip: 'Statistics'),
          IconButton(icon: const Icon(Icons.add), onPressed: _showChangelogForm, tooltip: 'Add New'),
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetchChangelogs),
        ],
      ),
      body: _changelogs.isEmpty
          ? const Center(child: Text('No changelogs found'))
          : ListView.builder(
              itemCount: _changelogs.length,
              itemBuilder: (context, index) {
                final log = _changelogs[index];
                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    title: Text('${log['version']} - ${log['title']}'),
                    subtitle: Text('Type: ${log['type']} | Date: ${log['release_date']}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.info, color: Colors.blue),
                          onPressed: () => _showChangelogDetail(log['version']),
                        ),
                        IconButton(
                          icon: const Icon(Icons.edit, color: Colors.green),
                          onPressed: () => _showChangelogForm(log),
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