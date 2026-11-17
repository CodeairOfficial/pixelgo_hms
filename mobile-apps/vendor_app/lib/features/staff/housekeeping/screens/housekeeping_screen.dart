import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

// Group 9: rebuilt on the real staff housekeeping API. The old screen
// showed three hardcoded rooms (101/102/205, "Sunita Housekeeper") with
// local-only checklist toggles. This lists the tasks assigned to the
// logged-in staff member (GET /housekeeping) and drives the real
// lifecycle: pending -> in_progress -> completed, with checklist items
// toggled on the server (GET /housekeeping/{id}, POST status/{id},
// POST {id}/checklist/{checklistId}).
class HousekeepingScreen extends StatefulWidget {
  const HousekeepingScreen({super.key});

  @override
  State<HousekeepingScreen> createState() => _HousekeepingScreenState();
}

class _HousekeepingScreenState extends State<HousekeepingScreen> {
  final ApiClient _api = ApiClient();
  List<Map<String, dynamic>> _tasks = [];
  bool _loading = true;
  String? _error;
  // task id -> checklist rows loaded from GET /housekeeping/{id}.
  final Map<int, List<Map<String, dynamic>>> _checklists = {};
  final Set<int> _expanded = {};

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/housekeeping');
      if (!mounted) return;
      setState(() {
        _tasks = asMapList(res is Map ? res['tasks'] : null);
        _loading = false;
        _error = null;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _error = e.toString();
      });
    }
  }

  Future<void> _loadChecklist(int taskId) async {
    if (_checklists.containsKey(taskId)) return;
    try {
      final res = await _api.get('/housekeeping/$taskId');
      if (!mounted) return;
      setState(() {
        _checklists[taskId] = asMapList(res is Map ? res['checklists'] : null);
      });
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString())),
        );
      }
    }
  }

  Future<void> _setStatus(Map<String, dynamic> task, String status) async {
    try {
      await _api.post('/housekeeping/status/${task['id']}', {'status': status});
      if (mounted) await _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString())),
        );
      }
    }
  }

  Future<void> _toggleChecklist(int taskId, Map<String, dynamic> row) async {
    final itemId = row['checklist_item_id'];
    if (itemId == null) return;
    try {
      final res = await _api.post('/housekeeping/$taskId/checklist/$itemId', {});
      if (!mounted) return;
      final done = res is Map ? res['is_completed'] : null;
      setState(() {
        row['is_completed'] = done == 1 || done == true ? 1 : 0;
      });
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString())),
        );
      }
    }
  }

  String _roomLabel(Map<String, dynamic> task) {
    final room = task['room'];
    if (room is Map && room['room_number'] != null) {
      return 'Room ${room['room_number']}';
    }
    return task['title']?.toString() ?? 'Task ${task['id']}';
  }

  String _roomType(Map<String, dynamic> task) {
    final room = task['room'];
    if (room is Map) {
      final type = room['room_type'];
      if (type is Map && type['name'] != null) return type['name'].toString();
      if (room['room_type_id'] != null) return 'Type ${room['room_type_id']}';
    }
    return task['title']?.toString() ?? '';
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Housekeeping & Room Cleaning'),
        backgroundColor: MistralColors.greenDeep,
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh_rounded),
            tooltip: 'Refresh',
            onPressed: () => _fetch(),
          ),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Text(_error!, style: const TextStyle(color: MistralColors.muted)),
                      const SizedBox(height: 12),
                      ElevatedButton(onPressed: () => _fetch(), child: const Text('Retry')),
                    ],
                  ),
                )
              : _tasks.isEmpty
                  ? const Center(child: Text('No housekeeping tasks assigned to you.'))
                  : ListView.builder(
                      padding: const EdgeInsets.all(12),
                      itemCount: _tasks.length,
                      itemBuilder: (context, idx) {
                        final task = _tasks[idx];
                        final status = task['status']?.toString() ?? 'pending';
                        final taskId = task['id'] as int?;

                        Color statusColor = status == 'pending'
                            ? MistralColors.red
                            : status == 'in_progress'
                                ? MistralColors.yellow
                                : MistralColors.green;

                        String statusLabel = status == 'pending'
                            ? 'DIRTY'
                            : status == 'in_progress'
                                ? 'CLEANING'
                                : 'CLEAN';

                        final staff = task['staff'];
                        final assignedTo = staff is Map
                            ? ((staff['firstname']?.toString() ?? '') +
                                    ' ' +
                                    (staff['lastname']?.toString() ?? ''))
                                .trim()
                            : '';
                        final checklist = taskId != null ? (_checklists[taskId] ?? []) : [];

                        return Card(
                          elevation: 2,
                          margin: const EdgeInsets.only(bottom: 12),
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                          child: ExpansionTile(
                            leading: CircleAvatar(
                              backgroundColor: statusColor.withOpacity(0.15),
                              child: Icon(
                                status == 'completed' ? Icons.cleaning_services_rounded : Icons.bed_rounded,
                                color: statusColor,
                              ),
                            ),
                            title: Text(_roomLabel(task),
                                style: const TextStyle(fontWeight: FontWeight.bold)),
                            subtitle: Text(
                              [_roomType(task), if (assignedTo.isNotEmpty) 'Assigned: $assignedTo']
                                  .where((s) => s.isNotEmpty)
                                  .join(' • '),
                            ),
                            trailing: Container(
                              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                              decoration: BoxDecoration(
                                color: statusColor.withOpacity(0.12),
                                borderRadius: BorderRadius.circular(8),
                              ),
                              child: Text(statusLabel,
                                  style: TextStyle(color: statusColor, fontWeight: FontWeight.bold, fontSize: 11)),
                            ),
                            onExpansionChanged: (open) {
                              if (open && taskId != null) {
                                setState(() => _expanded.add(taskId));
                                _loadChecklist(taskId);
                              }
                            },
                            children: [
                              if (task['notes'] != null && (task['notes'] as String).isNotEmpty)
                                Padding(
                                  padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
                                  child: Align(
                                    alignment: Alignment.centerLeft,
                                    child: Text(task['notes'].toString(),
                                        style: const TextStyle(fontStyle: FontStyle.italic)),
                                  ),
                                ),
                              ...checklist.map((row) {
                                final done = row['is_completed'] == 1 || row['is_completed'] == true;
                                final item = row['checklist_item'];
                                final label = item is Map
                                    ? (item['name']?.toString() ?? item['title']?.toString() ?? 'Checklist item')
                                    : 'Checklist item';
                                return CheckboxListTile(
                                  title: Text(label,
                                      style: TextStyle(
                                          decoration: done ? TextDecoration.lineThrough : null)),
                                  value: done,
                                  onChanged: (_) {
                                    if (taskId != null) _toggleChecklist(taskId, row);
                                  },
                                );
                              }),
                              Padding(
                                padding: const EdgeInsets.fromLTRB(16, 4, 16, 12),
                                child: Row(
                                  children: [
                                    if (status == 'pending')
                                      ElevatedButton(
                                        onPressed: () => _setStatus(task, 'in_progress'),
                                        child: const Text('Start Cleaning'),
                                      ),
                                    if (status == 'in_progress')
                                      ElevatedButton(
                                        onPressed: () => _setStatus(task, 'completed'),
                                        child: const Text('Mark Clean'),
                                      ),
                                    if (status == 'completed')
                                      const Text('Done', style: TextStyle(color: MistralColors.green, fontWeight: FontWeight.bold)),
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
