import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class LeaveRequestsScreen extends StatefulWidget {
  const LeaveRequestsScreen({super.key});

  @override
  State<LeaveRequestsScreen> createState() => _LeaveRequestsScreenState();
}

class _LeaveRequestsScreenState extends State<LeaveRequestsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _items = [];
  List<dynamic> _staffs = [];
  List<dynamic> _types = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/hrm/leave/');
      if (mounted) {
        setState(() {
          _items = res['leaves']['data'] ?? res['leaves'] ?? [];
          _staffs = res['staffs'] ?? [];
          _types = res['types'] ?? [];
          _loading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showForm({dynamic item}) {
    String? staffId = item?['staff_id']?.toString();
    String? typeId = item?['type_id']?.toString();
    final startController = TextEditingController(text: item?['start_date'] ?? '');
    final endController = TextEditingController(text: item?['end_date'] ?? '');
    final reasonController = TextEditingController(text: item?['reason'] ?? '');
    String status = item?['status']?.toString() ?? 'pending';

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
                  const SizedBox(height: 16),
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
                  const SizedBox(height: 16),
                  DropdownButtonFormField<String>(
                    value: status,
                    decoration: const InputDecoration(labelText: 'Status', border: OutlineInputBorder()),
                    items: const [
                      DropdownMenuItem(value: 'pending', child: Text('Pending')),
                      DropdownMenuItem(value: 'approved', child: Text('Approved')),
                      DropdownMenuItem(value: 'rejected', child: Text('Rejected')),
                    ],
                    onChanged: (v) => setDialogState(() => status = v ?? 'pending'),
                  ),
                ],
              ),
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
              ElevatedButton(
                onPressed: () async {
                  if (staffId == null || typeId == null) {
                    ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Select staff and leave type')));
                    return;
                  }
                  try {
                    final endpoint = item == null ? '/hrm/leave/store' : '/hrm/leave/update/${item['id']}';
                    await _api.post(endpoint, {
                      'staff_id': staffId,
                      'type_id': typeId,
                      'start_date': startController.text,
                      'end_date': endController.text,
                      'reason': reasonController.text,
                      'status': status,
                    });
                    if (context.mounted) {
                      Navigator.pop(context);
                      _fetch();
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
    switch ((s ?? '').toLowerCase()) {
      case 'approved':
        return Colors.green;
      case 'rejected':
        return Colors.red;
      default:
        return Colors.orange;
    }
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
                child: ListView.separated(
                  itemCount: _items.length,
                  separatorBuilder: (c, i) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final r = _items[index];
                    final staff = r['staff'];
                    final name = staff != null ? '${staff['firstname'] ?? ''} ${staff['lastname'] ?? ''}'.trim() : 'Staff #${r['staff_id']}';
                    final status = r['status']?.toString() ?? 'pending';
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: _statusColor(status).withAlpha(30),
                        child: Icon(Icons.event_busy, color: _statusColor(status)),
                      ),
                      title: Text('$name • ${r['start_date']} → ${r['end_date']}'),
                      subtitle: Text(r['reason'] ?? ''),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(icon: const Icon(Icons.edit, color: Colors.blue), onPressed: () => _showForm(item: r)),
                          IconButton(
                            icon: const Icon(Icons.delete, color: Colors.red),
                            onPressed: () {
                              showDialog(
                                context: context,
                                builder: (context) => AlertDialog(
                                  title: const Text('Confirm Deletion'),
                                  content: const Text('Delete this request?'),
                                  actions: [
                                    TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                                    TextButton(onPressed: () { Navigator.pop(context); _delete(r['id']); }, child: const Text('Delete', style: TextStyle(color: Colors.red))),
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
          ],
        ),
      ),
    );
  }
}
