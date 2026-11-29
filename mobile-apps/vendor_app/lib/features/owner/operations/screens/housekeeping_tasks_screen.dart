import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:go_router/go_router.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/offline_outbox_service.dart';
import '../../../../core/widgets/offline_sync_badge.dart';

class HousekeepingTasksScreen extends StatefulWidget {
  const HousekeepingTasksScreen({super.key});

  @override
  State<HousekeepingTasksScreen> createState() => _HousekeepingTasksScreenState();
}

class _HousekeepingTasksScreenState extends State<HousekeepingTasksScreen> {
  final ApiClient _api = ApiClient();
  final _storage = const FlutterSecureStorage();
  bool _loading = true;
  bool _canCreate = true;
  List<dynamic> _tasks = [];
  List<dynamic> _rooms = [];
  List<dynamic> _staff = [];
  List<dynamic> _products = [];
  List<dynamic> _checklistItems = [];

  @override
  void initState() {
    super.initState();
    _init();
  }

  Future<void> _init() async {
    final roleStr = await _storage.read(key: 'user_role');
    if (!mounted) return;
    setState(() => _canCreate = roleStr != 'staff');
    await _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/housekeeping');
      setState(() {
        _tasks = res['tasks']?['data'] ?? res['tasks'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _fetchCreateMeta() async {
    final res = await _api.get('/housekeeping/create');
    _rooms = res['rooms'] ?? [];
    _staff = res['staff'] ?? [];
    _products = res['products'] ?? [];
    _checklistItems = res['checklistItems'] ?? [];
  }

  Future<void> _openForm() async {
    if (!_canCreate) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Not allowed')));
      return;
    }
    try {
      await _fetchCreateMeta();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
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
          title: const Text('Create Task'),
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
                  await _fetch();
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

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Housekeeping Tasks'),
        actions: [
          const OfflineSyncBadge(),
          IconButton(
            icon: const Icon(Icons.calendar_view_week),
            tooltip: '7-day room status',
            onPressed: () => context.push('/owner/room-status-week'),
          ),
          if (_canCreate) IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add)),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _tasks.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final t = _tasks[i];
                  final status = t['status']?.toString() ?? 'pending';
                  final roomNo = t['room']?['room_number']?.toString();
                  return ListTile(
                    leading: const CircleAvatar(child: Icon(Icons.room_service)),
                    title: Text(t['title']?.toString() ?? 'Task'),
                    subtitle: Text('${roomNo != null ? "Room $roomNo" : ""}${roomNo != null ? " • " : ""}${status.toUpperCase()}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        if (status != 'completed')
                          IconButton(
                            icon: const Icon(Icons.play_arrow),
                            onPressed: () async {
                              try {
                                final outcome = await OfflineOutboxService().postOrEnqueue(
                                  type: 'housekeeping',
                                  endpoint: '/housekeeping/requests/${t['id']}/status',
                                  payload: {'status': 'in_progress'},
                                );
                                if (outcome.queued && mounted) {
                                  ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('No internet - status queued, will sync when back online')));
                                }
                                await _fetch();
                              } catch (e) {
                                if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
                              }
                            },
                          ),
                        IconButton(
                          icon: const Icon(Icons.check_circle, color: MistralColors.green),
                          onPressed: status == 'completed'
                              ? null
                              : () async {
                                  try {
                                    final outcome = await OfflineOutboxService().postOrEnqueue(
                                      type: 'housekeeping',
                                      endpoint: '/housekeeping/requests/${t['id']}/status',
                                      payload: {'status': 'completed'},
                                    );
                                    if (outcome.queued && mounted) {
                                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('No internet - status queued, will sync when back online')));
                                    }
                                    await _fetch();
                                  } catch (e) {
                                    if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
                                  }
                                },
                        )
                      ],
                    ),
                  );
                },
              ),
            ),
    );
  }
}
