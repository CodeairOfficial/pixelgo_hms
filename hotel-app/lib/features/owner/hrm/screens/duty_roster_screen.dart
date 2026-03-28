import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class DutyRosterScreen extends StatefulWidget {
  const DutyRosterScreen({super.key});

  @override
  State<DutyRosterScreen> createState() => _DutyRosterScreenState();
}

class _DutyRosterScreenState extends State<DutyRosterScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _entries = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/hrm/roster/');
      setState(() {
        _entries = res['rosters']?['data'] ?? res['rosters'] ?? res['entries'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm({Map<String, dynamic>? row}) async {
    final staffCtrl = TextEditingController(text: row?['staff_name']?.toString() ?? '');
    final dateCtrl = TextEditingController(text: row?['date']?.toString() ?? '');
    final shiftCtrl = TextEditingController(text: row?['shift']?.toString() ?? '');
    await showDialog(
      context: context,
      builder: (c) => AlertDialog(
        title: Text(row == null ? 'Add Roster Entry' : 'Edit Roster Entry'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(controller: staffCtrl, decoration: const InputDecoration(labelText: 'Staff Name / ID')),
            TextField(controller: dateCtrl, decoration: const InputDecoration(labelText: 'Date (YYYY-MM-DD)')),
            TextField(controller: shiftCtrl, decoration: const InputDecoration(labelText: 'Shift (e.g., Morning)')),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              try {
                final payload = {
                  'staff_name': staffCtrl.text.trim(),
                  'date': dateCtrl.text.trim(),
                  'shift': shiftCtrl.text.trim(),
                };
                if (row == null) {
                  await _api.post('/hrm/roster/store', payload);
                } else {
                  await _api.post('/hrm/roster/update/${row['id']}', payload);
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
      await _api.post('/hrm/roster/delete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Duty Roster'), actions: [IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add))]),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _entries.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final r = _entries[i];
                  return ListTile(
                    leading: const CircleAvatar(child: Icon(Icons.schedule)),
                    title: Text('${r['staff']?['name'] ?? r['staff_name'] ?? 'Staff'} • ${r['date'] ?? ''}'),
                    subtitle: Text('Shift: ${r['shift'] ?? ''}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(icon: const Icon(Icons.edit), onPressed: () => _openForm(row: r)),
                        IconButton(
                          icon: const Icon(Icons.delete, color: Colors.redAccent),
                          onPressed: () async {
                            final ok = await showDialog<bool>(
                              context: context,
                              builder: (c) => AlertDialog(
                                title: const Text('Delete Entry'),
                                content: const Text('Are you sure?'),
                                actions: [
                                  TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                                  ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Delete')),
                                ],
                              ),
                            );
                            if (ok == true) _delete(r['id']);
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
