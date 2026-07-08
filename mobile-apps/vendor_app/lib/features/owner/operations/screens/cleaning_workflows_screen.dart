import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class CleaningWorkflowsScreen extends StatefulWidget {
  const CleaningWorkflowsScreen({super.key});

  @override
  State<CleaningWorkflowsScreen> createState() => _CleaningWorkflowsScreenState();
}

class _CleaningWorkflowsScreenState extends State<CleaningWorkflowsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _items = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/cleaning');
      setState(() {
        _items = res['workflows']?['data'] ?? res['workflows'] ?? res['items'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm() async {
    final nameCtrl = TextEditingController();
    await showDialog(
      context: context,
      builder: (c) => AlertDialog(
        title: const Text('Add Cleaning Workflow'),
        content: TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Name / Description')),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              try {
                await _api.post('/cleaning', {'name': nameCtrl.text.trim()});
                if (mounted) Navigator.pop(c);
                await _fetch();
              } catch (e) {
                if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
              }
            },
            child: const Text('Save'),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Cleaning Workflows'), actions: [IconButton(onPressed: _openForm, icon: const Icon(Icons.add))]),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _items.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final it = _items[i];
                  return ListTile(
                    leading: const CircleAvatar(child: Icon(Icons.cleaning_services)),
                    title: Text(it['name']?.toString() ?? it['description']?.toString() ?? 'Cleaning Task'),
                    subtitle: Text(it['created_at']?.toString() ?? ''),
                  );
                },
              ),
            ),
    );
  }
}
