import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class DutyRosterScreen extends StatefulWidget {
  const DutyRosterScreen({super.key});

  @override
  State<DutyRosterScreen> createState() => _DutyRosterScreenState();
}

class _DutyRosterScreenState extends State<DutyRosterScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  bool _loadingMore = false;
  List<dynamic> _entries = [];
  List<dynamic> _staffs = [];
  int _page = 1;
  bool _hasMore = true;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch({bool refresh = false}) async {
    if (_loadingMore) return;
    if (refresh) {
      _page = 1;
      _hasMore = true;
    }
    if (!_hasMore) return;
    try {
      if (!refresh && !_loading) setState(() => _loadingMore = true);
      final res = await _api.get('/hrm/roster?page=$_page');
      final next = res['rosters']?['data'] ?? res['rosters'] ?? res['entries'] ?? [];
      setState(() {
        if (_page == 1) {
          _entries = next;
        } else {
          _entries.addAll(next);
        }
        _staffs = res['staffs'] ?? [];
        final lastPage = res['rosters']?['last_page'];
        if (lastPage is int) {
          _hasMore = _page < lastPage;
        } else {
          _hasMore = next.isNotEmpty;
        }
        _page += 1;
        _loading = false;
        _loadingMore = false;
      });
    } catch (e) {
      setState(() {
        _loading = false;
        _loadingMore = false;
      });
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm({Map<String, dynamic>? row}) async {
    final isEdit = row != null;
    String? staffId = row?['staff_id']?.toString() ?? row?['staff']?['id']?.toString();
    final startCtrl = TextEditingController(text: row?['start_time']?.toString() ?? '');
    final endCtrl = TextEditingController(text: row?['end_time']?.toString() ?? '');
    final shiftCtrl = TextEditingController(text: row?['shift_name']?.toString() ?? '');
    final descCtrl = TextEditingController(text: row?['description']?.toString() ?? '');
    int status = int.tryParse(row?['status']?.toString() ?? '1') ?? 1;
    await showDialog(
      context: context,
      builder: (c) => AlertDialog(
        title: Text(row == null ? 'Add Roster Entry' : 'Edit Roster Entry'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            DropdownButtonFormField<String>(
              value: staffId,
              isExpanded: true,
              decoration: const InputDecoration(labelText: 'Staff', border: OutlineInputBorder()),
              items: _staffs
                  .map(
                    (s) => DropdownMenuItem<String>(
                      value: s['id']?.toString(),
                      child: Text('${s['firstname'] ?? ''} ${s['lastname'] ?? ''}'.trim()),
                    ),
                  )
                  .toList(),
              onChanged: (v) => staffId = v,
            ),
            const SizedBox(height: 12),
            TextField(controller: startCtrl, decoration: const InputDecoration(labelText: 'Start Time (YYYY-MM-DD HH:MM)')),
            const SizedBox(height: 12),
            TextField(controller: endCtrl, decoration: const InputDecoration(labelText: 'End Time (YYYY-MM-DD HH:MM)')),
            const SizedBox(height: 12),
            TextField(controller: shiftCtrl, decoration: const InputDecoration(labelText: 'Shift Name (optional)')),
            const SizedBox(height: 12),
            TextField(controller: descCtrl, decoration: const InputDecoration(labelText: 'Description (optional)'), maxLines: 2),
            if (isEdit) ...[
              const SizedBox(height: 12),
              DropdownButtonFormField<int>(
                value: status,
                decoration: const InputDecoration(labelText: 'Status', border: OutlineInputBorder()),
                items: const [
                  DropdownMenuItem(value: 1, child: Text('Active')),
                  DropdownMenuItem(value: 0, child: Text('Inactive')),
                ],
                onChanged: (v) => status = v ?? 1,
              ),
            ],
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              try {
                final Map<String, dynamic> payload = {
                  'staff_id': staffId,
                  'start_time': startCtrl.text.trim(),
                  'end_time': endCtrl.text.trim(),
                  'shift_name': shiftCtrl.text.trim().isEmpty ? null : shiftCtrl.text.trim(),
                  'description': descCtrl.text.trim().isEmpty ? null : descCtrl.text.trim(),
                };
                if (row == null) {
                  await _api.post('/hrm/roster/store', payload);
                } else {
                  payload['status'] = status;
                  await _api.post('/hrm/roster/update/${row['id']}', payload);
                }
                if (mounted) Navigator.pop(c);
                await _fetch(refresh: true);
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
              onRefresh: () => _fetch(refresh: true),
              child: ListView.separated(
                itemCount: _entries.length + (_hasMore ? 1 : 0),
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  if (i >= _entries.length) {
                    return Padding(
                      padding: const EdgeInsets.all(16),
                      child: Center(
                        child: _loadingMore
                            ? const CircularProgressIndicator()
                            : OutlinedButton(
                                onPressed: () => _fetch(),
                                child: const Text('Load more'),
                              ),
                      ),
                    );
                  }
                  final r = _entries[i];
                  final staff = r['staff'];
                  final name = staff != null ? '${staff['firstname'] ?? ''} ${staff['lastname'] ?? ''}'.trim() : 'Staff';
                  final start = r['start_time']?.toString() ?? '';
                  final end = r['end_time']?.toString() ?? '';
                  return ListTile(
                    leading: const CircleAvatar(child: Icon(Icons.schedule)),
                    title: Text('$name • ${r['shift_name'] ?? ''}'.trim()),
                    subtitle: Text([start, end].where((s) => s.isNotEmpty).join(' → ')),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(icon: const Icon(Icons.edit), onPressed: () => _openForm(row: r)),
                        IconButton(
                          icon: const Icon(Icons.delete, color: MistralColors.red),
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
