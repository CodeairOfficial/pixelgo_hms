import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class HousekeepingTasksScreen extends StatefulWidget {
  const HousekeepingTasksScreen({super.key});

  @override
  State<HousekeepingTasksScreen> createState() => _HousekeepingTasksScreenState();
}

class _HousekeepingTasksScreenState extends State<HousekeepingTasksScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _tasks = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/housekeeping/');
      setState(() {
        _tasks = res['tasks']?['data'] ?? res['tasks'] ?? res['items'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm({Map<String, dynamic>? task}) async {
    final roomCtrl = TextEditingController(text: task?['room']?.toString() ?? '');
    final noteCtrl = TextEditingController(text: task?['note']?.toString() ?? '');
    bool done = (task?['status'] ?? '') == 'done' || (task?['is_done'] == 1);
    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: Text(task == null ? 'Add Task' : 'Edit Task'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(controller: roomCtrl, decoration: const InputDecoration(labelText: 'Room / Area')),
              const SizedBox(height: 8),
              TextField(controller: noteCtrl, decoration: const InputDecoration(labelText: 'Note')),
              SwitchListTile(value: done, onChanged: (v)=> setModal(()=> done=v), title: const Text('Completed')),
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                try {
                  final payload = {'room': roomCtrl.text.trim(), 'note': noteCtrl.text.trim(), 'is_done': done ? 1 : 0};
                  if (task == null) {
                    await _api.post('/housekeeping/store', payload);
                  } else {
                    await _api.post('/housekeeping/update/${task['id']}', payload);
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
      ),
    );
  }

  Future<void> _delete(int id) async {
    try {
      await _api.post('/housekeeping/delete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Housekeeping Tasks'), actions: [IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add))]),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _tasks.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final t = _tasks[i];
                  final status = (t['is_done'] == 1 || t['status'] == 'done') ? 'Done' : 'Pending';
                  return ListTile(
                    leading: const CircleAvatar(child: Icon(Icons.room_service)),
                    title: Text(t['room']?.toString() ?? t['title']?.toString() ?? 'Task'),
                    subtitle: Text('${t['note'] ?? ''} • $status'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(icon: const Icon(Icons.edit), onPressed: () => _openForm(task: t)),
                        IconButton(
                          icon: const Icon(Icons.delete, color: Colors.redAccent),
                          onPressed: () async {
                            final ok = await showDialog<bool>(
                              context: context,
                              builder: (c) => AlertDialog(
                                title: const Text('Delete Task'),
                                content: const Text('Are you sure?'),
                                actions: [
                                  TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                                  ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Delete')),
                                ],
                              ),
                            );
                            if (ok == true) _delete(t['id']);
                          },
                        ),
                      ],
                    ),
                  );
                },
              ),
            ),
    );
  }
}
