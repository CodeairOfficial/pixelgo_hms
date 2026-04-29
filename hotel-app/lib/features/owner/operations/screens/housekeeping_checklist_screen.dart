import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class HousekeepingChecklistScreen extends StatefulWidget {
  const HousekeepingChecklistScreen({super.key});

  @override
  State<HousekeepingChecklistScreen> createState() => _HousekeepingChecklistScreenState();
}

class _HousekeepingChecklistScreenState extends State<HousekeepingChecklistScreen> {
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
      final res = await _api.get('/housekeeping/checklist');
      setState(() {
        _items = res['checklistItems']?['data'] ?? res['checklistItems'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm({Map<String, dynamic>? item}) async {
    final nameCtrl = TextEditingController(text: item?['task_name']?.toString() ?? '');
    await showDialog(
      context: context,
      builder: (c) => AlertDialog(
        title: Text(item == null ? 'Add Checklist Item' : 'Edit Checklist Item'),
        content: TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Task Name')),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              try {
                if (item == null) {
                  await _api.post('/housekeeping/checklist/store', {'task_name': nameCtrl.text.trim()});
                } else {
                  await _api.post('/housekeeping/checklist/update/${item['id']}', {'task_name': nameCtrl.text.trim()});
                }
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

  Future<void> _delete(int id) async {
    try {
      await _api.post('/housekeeping/checklist/delete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Housekeeping Checklist'), actions: [IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add))]),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _items.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final it = _items[i];
                  return CheckboxListTile(
                    value: (it['is_active'] ?? 1) == 1,
                    onChanged: (_) => _openForm(item: it),
                    title: Text(it['task_name'] ?? ''),
                    secondary: IconButton(
                      icon: const Icon(Icons.delete, color: Colors.redAccent),
                      onPressed: () async {
                        final ok = await showDialog<bool>(
                          context: context,
                          builder: (c) => AlertDialog(
                            title: const Text('Delete Item'),
                            content: const Text('Are you sure?'),
                            actions: [
                              TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                              ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Delete')),
                            ],
                          ),
                        );
                        if (ok == true) _delete(it['id']);
                      },
                    ),
                  );
                },
              ),
            ),
    );
  }
}
