import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class AttendanceScreen extends StatefulWidget {
  const AttendanceScreen({super.key});

  @override
  State<AttendanceScreen> createState() => _AttendanceScreenState();
}

class _AttendanceScreenState extends State<AttendanceScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _records = [];
  List<dynamic> _staffs = [];

  @override
  void initState() {
    super.initState();
    _fetchAttendance();
  }

  Future<void> _fetchAttendance() async {
    try {
      final res = await _api.get('/hrm/attendance/');
      if (mounted) {
        setState(() {
          _records = res['attendances']['data'] ?? res['attendances'] ?? [];
          _staffs = res['staffs'] ?? [];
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

  void _showForm({dynamic record}) {
    String? staffId = record?['staff_id']?.toString();
    final dateController = TextEditingController(text: record?['date'] ?? '');
    final inTimeController = TextEditingController(text: record?['in_time'] ?? '');
    final outTimeController = TextEditingController(text: record?['out_time'] ?? '');
    String status = record?['status']?.toString() ?? 'present';

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(record == null ? 'Add Attendance' : 'Edit Attendance'),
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
                    TextField(
                      controller: dateController,
                      decoration: const InputDecoration(labelText: 'Date (YYYY-MM-DD)', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    Row(
                      children: [
                        Expanded(
                          child: TextField(
                            controller: inTimeController,
                            decoration: const InputDecoration(labelText: 'In Time (HH:MM)', border: OutlineInputBorder()),
                          ),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: TextField(
                            controller: outTimeController,
                            decoration: const InputDecoration(labelText: 'Out Time (HH:MM)', border: OutlineInputBorder()),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),
                    DropdownButtonFormField<String>(
                      value: status,
                      decoration: const InputDecoration(labelText: 'Status', border: OutlineInputBorder()),
                      items: const [
                        DropdownMenuItem(value: 'present', child: Text('Present')),
                        DropdownMenuItem(value: 'absent', child: Text('Absent')),
                        DropdownMenuItem(value: 'leave', child: Text('On Leave')),
                      ],
                      onChanged: (v) => setDialogState(() => status = v ?? 'present'),
                    ),
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                ElevatedButton(
                  onPressed: () async {
                    if (staffId == null || dateController.text.isEmpty) {
                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Staff and Date are required')));
                      return;
                    }
                    try {
                      final endpoint = record == null ? '/hrm/attendance/store' : '/hrm/attendance/update/${record['id']}';
                      await _api.post(endpoint, {
                        'staff_id': staffId,
                        'date': dateController.text,
                        'in_time': inTimeController.text,
                        'out_time': outTimeController.text,
                        'status': status,
                      });
                      if (context.mounted) {
                        Navigator.pop(context);
                        _fetchAttendance();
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
          },
        );
      },
    );
  }

  void _delete(int id) async {
    try {
      await _api.post('/hrm/attendance/delete/$id', {});
      _fetchAttendance();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  Color _statusColor(String? s) {
    switch ((s ?? '').toLowerCase()) {
      case 'present':
        return Colors.green;
      case 'leave':
        return Colors.blue;
      default:
        return Colors.red;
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
            const Text('Attendance', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _records.length,
                  separatorBuilder: (c, i) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final r = _records[index];
                    final staff = r['staff'];
                    final name = staff != null ? '${staff['firstname'] ?? ''} ${staff['lastname'] ?? ''}'.trim() : 'Staff #${r['staff_id']}';
                    final status = r['status']?.toString() ?? 'present';
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: _statusColor(status).withAlpha(30),
                        child: Icon(Icons.schedule, color: _statusColor(status)),
                      ),
                      title: Text('$name • ${r['date'] ?? ''}'),
                      subtitle: Text('In: ${r['in_time'] ?? '--'} • Out: ${r['out_time'] ?? '--'}'),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(icon: const Icon(Icons.edit, color: Colors.blue), onPressed: () => _showForm(record: r)),
                          IconButton(icon: const Icon(Icons.delete, color: Colors.red), onPressed: () {
                            showDialog(
                              context: context,
                              builder: (context) => AlertDialog(
                                title: const Text('Confirm Deletion'),
                                content: const Text('Delete this attendance record?'),
                                actions: [
                                  TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                                  TextButton(onPressed: () { Navigator.pop(context); _delete(r['id']); }, child: const Text('Delete', style: TextStyle(color: Colors.red))),
                                ],
                              ),
                            );
                          }),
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
