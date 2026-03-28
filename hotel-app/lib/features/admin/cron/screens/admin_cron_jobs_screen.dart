import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminCronJobsScreen extends StatefulWidget {
  const AdminCronJobsScreen({super.key});

  @override
  State<AdminCronJobsScreen> createState() => _AdminCronJobsScreenState();
}

class _AdminCronJobsScreenState extends State<AdminCronJobsScreen> {
  bool _isLoading = true;
  List<dynamic> _crons = [];
  List<dynamic> _schedules = [];

  @override
  void initState() {
    super.initState();
    _fetchCrons();
  }

  Future<void> _fetchCrons() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/cron/index');
      setState(() {
        _crons = res['data']?['crons'] ?? [];
        _schedules = res['data']?['schedules'] ?? [];
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _deleteCron(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/cron/delete/$id', {});
      _fetchCrons();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error deleting cron: $e')));
      }
    }
  }

  void _showCronDialog([Map<String, dynamic>? cron]) {
    final isEditing = cron != null;
    final nameCtrl = TextEditingController(text: cron?['name'] ?? '');
    final urlCtrl = TextEditingController(text: cron?['url'] ?? '');
    final nextRunCtrl = TextEditingController(text: cron?['next_run'] ?? DateTime.now().toString());
    String? selectedScheduleId = cron != null ? cron['cron_schedule_id'].toString() : null;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(builder: (context, setDialogState) {
          return AlertDialog(
            title: Text(isEditing ? 'Edit Cron Job' : 'Add Cron Job'),
            content: SingleChildScrollView(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  TextField(
                    controller: nameCtrl,
                    decoration: const InputDecoration(labelText: 'Name'),
                  ),
                  const SizedBox(height: 16),
                  if (cron?['is_default'] != 1)
                    TextField(
                      controller: urlCtrl,
                      decoration: const InputDecoration(labelText: 'URL'),
                    ),
                  const SizedBox(height: 16),
                  TextField(
                    controller: nextRunCtrl,
                    decoration: const InputDecoration(labelText: 'Next Run (YYYY-MM-DD HH:MM:SS)'),
                  ),
                  const SizedBox(height: 16),
                  DropdownButtonFormField<String>(
                    decoration: const InputDecoration(labelText: 'Schedule'),
                    value: selectedScheduleId,
                    items: _schedules.map<DropdownMenuItem<String>>((s) {
                      return DropdownMenuItem<String>(
                        value: s['id'].toString(),
                        child: Text(s['name']),
                      );
                    }).toList(),
                    onChanged: (val) => setDialogState(() => selectedScheduleId = val),
                  ),
                ],
              ),
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
              ElevatedButton(
                onPressed: () async {
                  if (selectedScheduleId == null || nameCtrl.text.isEmpty) return;
                  try {
                    final api = context.read<ApiClient>();
                    final endpoint = isEditing ? '/cron/update' : '/cron/store';
                    final data = {
                      if (isEditing) 'id': cron['id'],
                      'name': nameCtrl.text,
                      'next_run': nextRunCtrl.text,
                      'cron_schedule_id': selectedScheduleId,
                      if (cron?['is_default'] != 1) 'url': urlCtrl.text,
                    };
                    await api.post(endpoint, data);
                    if (mounted) {
                      Navigator.pop(context);
                      _fetchCrons();
                    }
                  } catch (e) {
                    if (mounted) {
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

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        title: const Text('Cron Jobs'),
        actions: [
          IconButton(icon: const Icon(Icons.add), onPressed: _showCronDialog),
        ],
      ),
      body: _crons.isEmpty
          ? const Center(child: Text('No cron jobs found'))
          : ListView.builder(
              itemCount: _crons.length,
              itemBuilder: (context, index) {
                final cron = _crons[index];
                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    title: Text(cron['name'] ?? ''),
                    subtitle: Text('Next Run: ${cron['next_run']}\nSchedule: ${cron['schedule']?['name'] ?? 'None'}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.edit, color: Colors.blue),
                          onPressed: () => _showCronDialog(cron),
                        ),
                        if (cron['is_default'] != 1)
                          IconButton(
                            icon: const Icon(Icons.delete, color: Colors.red),
                            onPressed: () => _deleteCron(cron['id']),
                          ),
                      ],
                    ),
                  ),
                );
              },
            ),
    );
  }
}
