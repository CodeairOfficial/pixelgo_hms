import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class LeaveRequestsScreen extends StatefulWidget {
  const LeaveRequestsScreen({super.key});

  @override
  State<LeaveRequestsScreen> createState() => _LeaveRequestsScreenState();
}

class _LeaveRequestsScreenState extends State<LeaveRequestsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  bool _loadingMore = false;
  List<dynamic> _items = [];
  List<dynamic> _staffs = [];
  List<dynamic> _types = [];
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
      final res = await _api.get('/hrm/leave/?page=$_page');
      final next = res['leaves']?['data'] ?? res['leaves'] ?? [];
      if (mounted) {
        setState(() {
          if (_page == 1) {
            _items = next;
          } else {
            _items.addAll(next);
          }
          _staffs = res['staffs'] ?? [];
          _types = res['leaveTypes'] ?? [];
          final lastPage = res['leaves']?['last_page'];
          if (lastPage is int) {
            _hasMore = _page < lastPage;
          } else {
            _hasMore = next.isNotEmpty;
          }
          _page += 1;
          _loading = false;
          _loadingMore = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _loading = false;
          _loadingMore = false;
        });
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showForm({dynamic item}) {
    final isEdit = item != null;
    String? staffId = item?['staff_id']?.toString();
    String? typeId = item?['leave_type_id']?.toString();
    final startController = TextEditingController(text: item?['start_date'] ?? '');
    final endController = TextEditingController(text: item?['end_date'] ?? '');
    final reasonController = TextEditingController(text: item?['reason'] ?? '');
    int status = int.tryParse(item?['status']?.toString() ?? '0') ?? 0;
    final remarkController = TextEditingController(text: item?['admin_remark']?.toString() ?? '');

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(builder: (context, setDialogState) {
          return AlertDialog(
            title: Text(item == null ? 'New Leave Request' : 'Edit Leave Request'),
            content: SingleChildScrollView(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  if (!isEdit) ...[
                    DropdownButtonFormField<String>(
                      value: staffId,
                      isExpanded: true,
                      decoration: const InputDecoration(labelText: 'Staff', border: OutlineInputBorder()),
                      items: _staffs.map((s) {
                        final name = '${s['firstname'] ?? ''} ${s['lastname'] ?? ''}'.trim();
                        return DropdownMenuItem<String>(
                          value: s['id'].toString(),
                          child: Text(name.isEmpty ? 'Staff #${s['id']}' : name),
                        );
                      }).toList(),
                      onChanged: (v) => setDialogState(() => staffId = v),
                    ),
                    const SizedBox(height: 16),
                    DropdownButtonFormField<String>(
                      value: typeId,
                      isExpanded: true,
                      decoration: const InputDecoration(labelText: 'Leave Type', border: OutlineInputBorder()),
                      items: _types.map((t) {
                        return DropdownMenuItem<String>(
                          value: t['id'].toString(),
                          child: Text(t['name']),
                        );
                      }).toList(),
                      onChanged: (v) => setDialogState(() => typeId = v),
                    ),
                  ],
                  const SizedBox(height: 16),
                  if (!isEdit) ...[
                    Row(
                      children: [
                        Expanded(
                          child: TextField(
                            controller: startController,
                            decoration: const InputDecoration(labelText: 'Start Date (YYYY-MM-DD)', border: OutlineInputBorder()),
                          ),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: TextField(
                            controller: endController,
                            decoration: const InputDecoration(labelText: 'End Date (YYYY-MM-DD)', border: OutlineInputBorder()),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: reasonController,
                      maxLines: 3,
                      decoration: const InputDecoration(labelText: 'Reason', border: OutlineInputBorder()),
                    ),
                  ],
                  const SizedBox(height: 16),
                  DropdownButtonFormField<int>(
                    value: status,
                    decoration: const InputDecoration(labelText: 'Status', border: OutlineInputBorder()),
                    items: const [
                      DropdownMenuItem(value: 0, child: Text('Pending')),
                      DropdownMenuItem(value: 1, child: Text('Approved')),
                      DropdownMenuItem(value: 2, child: Text('Rejected')),
                    ],
                    onChanged: (v) => setDialogState(() => status = v ?? 0),
                  ),
                  const SizedBox(height: 16),
                  TextField(
                    controller: remarkController,
                    maxLines: 2,
                    decoration: const InputDecoration(labelText: 'Admin Remark (optional)', border: OutlineInputBorder()),
                  ),
                ],
              ),
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
              ElevatedButton(
                onPressed: () async {
                  try {
                    if (!isEdit) {
                      if (staffId == null || typeId == null) {
                        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Select staff and leave type')));
                        return;
                      }
                      await _api.post('/hrm/leave/store', {
                        'staff_id': staffId,
                        'leave_type_id': typeId,
                        'start_date': startController.text,
                        'end_date': endController.text,
                        'reason': reasonController.text,
                        'status': status,
                        'admin_remark': remarkController.text.trim().isEmpty ? null : remarkController.text.trim(),
                      });
                    } else {
                      await _api.post('/hrm/leave/update/${item['id']}', {
                        'status': status,
                        'admin_remark': remarkController.text.trim().isEmpty ? null : remarkController.text.trim(),
                      });
                    }
                    if (context.mounted) {
                      Navigator.pop(context);
                      _fetch(refresh: true);
                    }
                  } catch (e) {
                    if (context.mounted) {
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

  void _delete(int id) async {
    try {
      await _api.post('/hrm/leave/delete/$id', {});
      _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  Color _statusColor(String? s) {
    final v = int.tryParse((s ?? '0').toString()) ?? 0;
    if (v == 1) return MistralColors.green;
    if (v == 2) return MistralColors.red;
    return MistralColors.orange;
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Leave Requests', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: RefreshIndicator(
                  onRefresh: () => _fetch(refresh: true),
                  child: ListView.separated(
                    itemCount: _items.length + (_hasMore ? 1 : 0),
                    separatorBuilder: (c, i) => const Divider(height: 1),
                    itemBuilder: (context, index) {
                      if (index >= _items.length) {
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
                      final r = _items[index];
                      final staff = r['staff'];
                      final name = staff != null ? '${staff['firstname'] ?? ''} ${staff['lastname'] ?? ''}'.trim() : 'Staff #${r['staff_id']}';
                      final status = r['status']?.toString() ?? '0';
                      final leaveType = r['leave_type'] ?? r['leaveType'];
                      final leaveTypeName = leaveType is Map ? (leaveType['name'] ?? '').toString() : '';
                      return ListTile(
                        leading: CircleAvatar(
                          backgroundColor: _statusColor(status).withAlpha(30),
                          child: Icon(Icons.event_busy, color: _statusColor(status)),
                        ),
                        title: Text('$name • ${r['start_date']} → ${r['end_date']}'),
                        subtitle: Text(leaveTypeName.isNotEmpty ? '$leaveTypeName • ${r['reason'] ?? ''}' : (r['reason'] ?? '')),
                        trailing: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            IconButton(icon: const Icon(Icons.edit, color: MistralColors.blue), onPressed: () => _showForm(item: r)),
                            IconButton(
                              icon: const Icon(Icons.delete, color: MistralColors.red),
                              onPressed: () {
                                showDialog(
                                  context: context,
                                  builder: (context) => AlertDialog(
                                    title: const Text('Confirm Deletion'),
                                    content: const Text('Delete this request?'),
                                    actions: [
                                      TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                                      TextButton(onPressed: () { Navigator.pop(context); _delete(r['id']); }, child: const Text('Delete', style: TextStyle(color: MistralColors.red))),
                                    ],
                                  ),
                                );
                              },
                            ),
                          ],
                        ),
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
