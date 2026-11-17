import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class HousekeepingScreen extends StatefulWidget {
  const HousekeepingScreen({super.key});

  @override
  State<HousekeepingScreen> createState() => _HousekeepingScreenState();
}

class _HousekeepingScreenState extends State<HousekeepingScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  bool _loadingMore = false;
  List<dynamic> _tasks = [];
  List<dynamic> _rooms = [];
  List<dynamic> _staff = [];
  List<dynamic> _products = [];
  List<dynamic> _checklistItems = [];
  int _page = 1;
  bool _hasMore = true;

  @override
  void initState() {
    super.initState();
    _fetchTasks();
  }

  Future<void> _fetchTasks({bool refresh = false}) async {
    if (_loadingMore) return;
    if (refresh) {
      _page = 1;
      _hasMore = true;
    }
    if (!_hasMore) return;
    try {
      if (!refresh && !_isLoading) setState(() => _loadingMore = true);
      final response = await _api.get('/housekeeping?page=$_page');
      final next = response['tasks']?['data'] ?? response['tasks'] ?? [];
      if (mounted) {
        setState(() {
          if (_page == 1) {
            _tasks = next;
          } else {
            _tasks.addAll(next);
          }
          final lastPage = response['tasks']?['last_page'];
          if (lastPage is int) {
            _hasMore = _page < lastPage;
          } else {
            _hasMore = next.isNotEmpty;
          }
          _page += 1;
          _isLoading = false;
          _loadingMore = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _isLoading = false;
          _loadingMore = false;
        });
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _fetchCreateMeta() async {
    final res = await _api.get('/housekeeping/create');
    _rooms = res['rooms'] ?? [];
    _staff = res['staff'] ?? [];
    _products = res['products'] ?? [];
    _checklistItems = res['checklistItems'] ?? [];
  }

  Future<void> _openCreateTask() async {
    try {
      await _fetchCreateMeta();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
      return;
    }

    String type = 'room_cleaning';
    String priority = 'medium';
    int? roomId = _rooms.isNotEmpty ? _rooms.first['id'] : null;
    int? staffId = _staff.isNotEmpty ? _staff.first['id'] : null;
    final titleCtrl = TextEditingController(text: 'Cleaning Task');
    final instructionsCtrl = TextEditingController();
    final floorCtrl = TextEditingController();
    DateTime? scheduledFor;

    final selectedChecklist = <int>{};
    final selectedProducts = <int, int>{};

    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: const Text('Create Housekeeping Task'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                DropdownButtonFormField<String>(
                  value: type,
                  decoration: const InputDecoration(labelText: 'Type'),
                  items: const [
                    DropdownMenuItem(value: 'room_cleaning', child: Text('Room Cleaning')),
                    DropdownMenuItem(value: 'floor_cleaning', child: Text('Floor Cleaning')),
                    DropdownMenuItem(value: 'floor_all_rooms', child: Text('All Rooms on Floor')),
                  ],
                  onChanged: (v) => setModal(() => type = v ?? type),
                ),
                const SizedBox(height: 8),
                TextField(controller: titleCtrl, decoration: const InputDecoration(labelText: 'Title')),
                const SizedBox(height: 8),
                TextField(controller: instructionsCtrl, decoration: const InputDecoration(labelText: 'Instructions')),
                const SizedBox(height: 8),
                if (type == 'room_cleaning')
                  DropdownButtonFormField<int>(
                    value: roomId,
                    decoration: const InputDecoration(labelText: 'Room'),
                    items: _rooms
                        .map<DropdownMenuItem<int>>((r) => DropdownMenuItem<int>(
                              value: r['id'],
                              child: Text(r['room_number']?.toString() ?? ''),
                            ))
                        .toList(),
                    onChanged: (v) => setModal(() => roomId = v),
                  ),
                if (type != 'room_cleaning')
                  TextField(controller: floorCtrl, decoration: const InputDecoration(labelText: 'Floor (optional)')),
                const SizedBox(height: 8),
                DropdownButtonFormField<String>(
                  value: priority,
                  decoration: const InputDecoration(labelText: 'Priority'),
                  items: const [
                    DropdownMenuItem(value: 'low', child: Text('Low')),
                    DropdownMenuItem(value: 'medium', child: Text('Medium')),
                    DropdownMenuItem(value: 'high', child: Text('High')),
                  ],
                  onChanged: (v) => setModal(() => priority = v ?? priority),
                ),
                if (_staff.isNotEmpty) ...[
                  const SizedBox(height: 8),
                  DropdownButtonFormField<int>(
                    value: staffId,
                    decoration: const InputDecoration(labelText: 'Assign Staff (optional)'),
                    items: [
                      const DropdownMenuItem<int>(value: null, child: Text('Unassigned')),
                      ..._staff.map<DropdownMenuItem<int>>(
                        (s) => DropdownMenuItem<int>(
                          value: s['id'],
                          child: Text('${s['firstname'] ?? ''} ${s['lastname'] ?? ''}'.trim()),
                        ),
                      ),
                    ],
                    onChanged: (v) => setModal(() => staffId = v),
                  ),
                ],
                const SizedBox(height: 8),
                OutlinedButton.icon(
                  icon: const Icon(Icons.schedule),
                  label: Text(scheduledFor == null ? 'Schedule (optional)' : scheduledFor.toString().split('.').first),
                  onPressed: () async {
                    final d = await showDatePicker(
                      context: context,
                      firstDate: DateTime.now(),
                      lastDate: DateTime.now().add(const Duration(days: 365)),
                      initialDate: scheduledFor ?? DateTime.now(),
                    );
                    if (d == null) return;
                    if (!mounted) return;
                    final t = await showTimePicker(context: context, initialTime: const TimeOfDay(hour: 10, minute: 0));
                    if (t == null) return;
                    setModal(() => scheduledFor = DateTime(d.year, d.month, d.day, t.hour, t.minute));
                  },
                ),
                const SizedBox(height: 12),
                if (_checklistItems.isNotEmpty) ...[
                  const Align(alignment: Alignment.centerLeft, child: Text('Checklist', style: TextStyle(fontWeight: FontWeight.bold))),
                  const SizedBox(height: 6),
                  ..._checklistItems.take(6).map((it) {
                    final id = it['id'];
                    final name = it['task_name']?.toString() ?? '';
                    final selected = selectedChecklist.contains(id);
                    return CheckboxListTile(
                      value: selected,
                      onChanged: (v) => setModal(() {
                        if (v == true) {
                          selectedChecklist.add(id);
                        } else {
                          selectedChecklist.remove(id);
                        }
                      }),
                      title: Text(name),
                      dense: true,
                      controlAffinity: ListTileControlAffinity.leading,
                      contentPadding: EdgeInsets.zero,
                    );
                  }),
                ],
                if (_products.isNotEmpty) ...[
                  const SizedBox(height: 8),
                  const Align(alignment: Alignment.centerLeft, child: Text('Consumables', style: TextStyle(fontWeight: FontWeight.bold))),
                  const SizedBox(height: 6),
                  ..._products.take(6).map((p) {
                    final id = p['id'];
                    final name = p['product_name']?.toString() ?? '';
                    final qty = selectedProducts[id] ?? 0;
                    return Row(
                      children: [
                        Expanded(child: Text(name)),
                        IconButton(
                          onPressed: () => setModal(() {
                            final next = (selectedProducts[id] ?? 0) - 1;
                            if (next <= 0) {
                              selectedProducts.remove(id);
                            } else {
                              selectedProducts[id] = next;
                            }
                          }),
                          icon: const Icon(Icons.remove_circle_outline),
                        ),
                        Text(qty.toString()),
                        IconButton(
                          onPressed: () => setModal(() => selectedProducts[id] = (selectedProducts[id] ?? 0) + 1),
                          icon: const Icon(Icons.add_circle_outline),
                        ),
                      ],
                    );
                  }),
                ],
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                try {
                  final payload = <String, dynamic>{
                    'type': type,
                    'title': titleCtrl.text.trim(),
                    'instructions': instructionsCtrl.text.trim().isEmpty ? null : instructionsCtrl.text.trim(),
                    'priority': priority,
                    'assigned_staff_id': staffId,
                    'scheduled_for': scheduledFor?.toIso8601String(),
                    'room_id': type == 'room_cleaning' ? roomId : null,
                    'floor': type == 'room_cleaning' ? null : floorCtrl.text.trim().isEmpty ? null : floorCtrl.text.trim(),
                    'checklist_items': selectedChecklist.toList(),
                    'products': selectedProducts.keys.toList(),
                    'product_quantities': selectedProducts.values.toList(),
                  };
                  await _api.post('/housekeeping/store', payload);
                  if (mounted) Navigator.pop(c);
                  await _fetchTasks();
                } catch (e) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
                }
              },
              child: const Text('Create'),
            ),
          ],
        ),
      ),
    );
  }

  Color _getStatusColor(String? status) {
    switch (status?.toLowerCase()) {
      case 'pending': return MistralColors.orange;
      case 'in_progress': return MistralColors.blue;
      case 'completed': return MistralColors.green;
      default: return MistralColors.muted;
    }
  }

  void _showTaskDetails(dynamic task) {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: Text('Task #${task['id']}'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('Room: ${task['room']?['room_number'] ?? 'N/A'}'),
            const SizedBox(height: 8),
            Text('Status: ${task['status']?.toString().toUpperCase() ?? 'N/A'}'),
            const SizedBox(height: 8),
            Text('Assigned To: ${task['staff']?['firstname'] ?? 'Unassigned'}'),
            const SizedBox(height: 8),
            Text('Notes: ${task['notes'] ?? 'None'}'),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context), child: const Text('Close')),
          if (task['status'] != 'completed') ...[
            TextButton(
              onPressed: () async {
                try {
                  await _api.post('/housekeeping/requests/${task['id']}/status', {'status': 'in_progress'});
                  if (context.mounted) {
                    Navigator.pop(context);
                    _fetchTasks();
                  }
                } catch (e) {
                  if (context.mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                }
              },
              child: const Text('In Progress'),
            ),
            ElevatedButton(
              onPressed: () async {
                try {
                  await _api.post('/housekeeping/requests/${task['id']}/status', {'status': 'completed'});
                  if (context.mounted) {
                    Navigator.pop(context);
                    _fetchTasks();
                  }
                } catch (e) {
                  if (context.mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                }
              },
              child: const Text('Mark Completed'),
            ),
          ],
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: _openCreateTask,
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Housekeeping Tasks', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: _tasks.isEmpty
                    ? const Center(child: Text('No housekeeping tasks found.'))
                    : RefreshIndicator(
                        onRefresh: () => _fetchTasks(refresh: true),
                        child: ListView.separated(
                          itemCount: _tasks.length + (_hasMore ? 1 : 0),
                          separatorBuilder: (context, index) => const Divider(height: 1),
                          itemBuilder: (context, index) {
                            if (index >= _tasks.length) {
                              return Padding(
                                padding: const EdgeInsets.all(16),
                                child: Center(
                                  child: _loadingMore
                                      ? const CircularProgressIndicator()
                                      : OutlinedButton(
                                          onPressed: () => _fetchTasks(),
                                          child: const Text('Load more'),
                                        ),
                                ),
                              );
                            }
                            final task = _tasks[index];
                            final status = task['status']?.toString() ?? 'unknown';
                            return ListTile(
                              leading: CircleAvatar(
                                backgroundColor: _getStatusColor(status).withOpacity(0.2),
                                child: Icon(Icons.cleaning_services, color: _getStatusColor(status)),
                              ),
                              title: Text('Room ${task['room']?['room_number'] ?? 'N/A'}'),
                              subtitle: Text('Assigned: ${task['staff']?['firstname'] ?? 'Unassigned'}'),
                              trailing: Chip(
                                label: Text(status.toUpperCase(), style: const TextStyle(color: MistralColors.ink, fontSize: 10)),
                                backgroundColor: _getStatusColor(status),
                              ),
                              onTap: () => _showTaskDetails(task),
                            );
                          },
                        ),
                      ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
