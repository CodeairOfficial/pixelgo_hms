import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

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

  String _timeOnly(dynamic v) {
    if (v == null) return '--';
    final s = v.toString();
    if (s.contains(' ')) {
      final t = s.split(' ').last;
      return t.length >= 5 ? t.substring(0, 5) : t;
    }
    return s.length >= 5 ? s.substring(0, 5) : s;
  }

  @override
  void initState() {
    super.initState();
    _fetchAttendance();
  }

  Future<void> _fetchAttendance() async {
    try {
      final res = await _api.get('/hrm/attendance');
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
    final inTimeController = TextEditingController(text: _timeOnly(record?['clock_in']).replaceAll('--', ''));
    final outTimeController = TextEditingController(text: _timeOnly(record?['clock_out']).replaceAll('--', ''));
    String status = record?['status']?.toString() ?? 'present';
    final noteController = TextEditingController(text: record?['note']?.toString() ?? '');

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
                        DropdownMenuItem(value: 'late', child: Text('Late')),
                        DropdownMenuItem(value: 'absent', child: Text('Absent')),
                        DropdownMenuItem(value: 'on_leave', child: Text('On Leave')),
                      ],
                      onChanged: (v) => setDialogState(() => status = v ?? 'present'),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: noteController,
                      decoration: const InputDecoration(labelText: 'Note (optional)', border: OutlineInputBorder()),
                      maxLines: 2,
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
                        'clock_in': inTimeController.text.trim().isEmpty ? null : inTimeController.text.trim(),
                        'clock_out': outTimeController.text.trim().isEmpty ? null : outTimeController.text.trim(),
                        'status': status,
                        'note': noteController.text.trim().isEmpty ? null : noteController.text.trim(),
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
        return MistralColors.green;
      case 'leave':
        return MistralColors.blue;
      default:
        return MistralColors.red;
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
                      subtitle: Text('In: ${_timeOnly(r['clock_in'])} • Out: ${_timeOnly(r['clock_out'])}'),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(icon: const Icon(Icons.edit, color: MistralColors.blue), onPressed: () => _showForm(record: r)),
                          IconButton(icon: const Icon(Icons.delete, color: MistralColors.red), onPressed: () {
                            showDialog(
                              context: context,
                              builder: (context) => AlertDialog(
                                title: const Text('Confirm Deletion'),
                                content: const Text('Delete this attendance record?'),
                                actions: [
                                  TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                                  TextButton(onPressed: () { Navigator.pop(context); _delete(r['id']); }, child: const Text('Delete', style: TextStyle(color: MistralColors.red))),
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
