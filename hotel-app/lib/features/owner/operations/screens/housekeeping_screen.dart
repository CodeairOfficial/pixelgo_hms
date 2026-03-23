import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class HousekeepingScreen extends StatefulWidget {
  const HousekeepingScreen({super.key});

  @override
  State<HousekeepingScreen> createState() => _HousekeepingScreenState();
}

class _HousekeepingScreenState extends State<HousekeepingScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _tasks = [];

  @override
  void initState() {
    super.initState();
    _fetchTasks();
  }

  Future<void> _fetchTasks() async {
    try {
      final response = await _api.get('/operations/housekeeping');
      if (mounted) {
        setState(() {
          _tasks = response['data'] ?? response['tasks'] ?? [];
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Color _getStatusColor(String? status) {
    switch (status?.toLowerCase()) {
      case 'pending': return Colors.orange;
      case 'in_progress': return Colors.blue;
      case 'completed': return Colors.green;
      default: return Colors.grey;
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
          if (task['status'] != 'completed')
            ElevatedButton(
              onPressed: () async {
                try {
                  await _api.post('/operations/housekeeping/update-status/${task['id']}', {'status': 'completed'});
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
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () {},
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
                    : ListView.separated(
                        itemCount: _tasks.length,
                        separatorBuilder: (context, index) => const Divider(height: 1),
                        itemBuilder: (context, index) {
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
                              label: Text(status.toUpperCase(), style: const TextStyle(color: Colors.white, fontSize: 10)),
                              backgroundColor: _getStatusColor(status),
                            ),
                            onTap: () => _showTaskDetails(task),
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
