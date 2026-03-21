import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:hotel_app/features/operations/presentation/providers/operations_provider.dart';

class HousekeepingScreen extends ConsumerStatefulWidget {
  const HousekeepingScreen({super.key});

  @override
  ConsumerState<HousekeepingScreen> createState() => _HousekeepingScreenState();
}

class _HousekeepingScreenState extends ConsumerState<HousekeepingScreen> {
  int? _statusFilter;

  @override
  Widget build(BuildContext context) {
    final tasksAsync = ref.watch(housekeepingTasksProvider(_statusFilter));

    return Scaffold(
      appBar: AppBar(
        title: const Text('Housekeeping'),
        actions: [
          PopupMenuButton<int?>(
            onSelected: (val) => setState(() => _statusFilter = val),
            itemBuilder: (context) => [
              const PopupMenuItem(value: null, child: Text('All')),
              const PopupMenuItem(value: 0, child: Text('Pending')),
              const PopupMenuItem(value: 1, child: Text('In Progress')),
              const PopupMenuItem(value: 2, child: Text('Completed')),
            ],
            icon: const Icon(Icons.filter_list),
          ),
        ],
      ),
      body: tasksAsync.when(
        data: (data) {
          final tasks = (data['tasks']?['data'] ?? []) as List;
          if (tasks.isEmpty) {
            return const Center(child: Text('No tasks found'));
          }
          return ListView.builder(
            padding: EdgeInsets.all(16.w),
            itemCount: tasks.length,
            itemBuilder: (context, index) {
              final task = tasks[index];
              final status = task['status'];
              return Card(
                child: ListTile(
                  title: Text(task['title'] ?? 'Task'),
                  subtitle: Text('Room: ${task['room']?['room_number'] ?? '-'}'),
                  trailing: _buildStatusChip(status),
                  onTap: () => _showTaskDialog(context, task),
                ),
              );
            },
          );
        },
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => Center(child: Text('Error: $e')),
      ),
    );
  }

  Widget _buildStatusChip(int status) {
    Color color;
    String label;
    switch (status) {
      case 0: color = Colors.orange; label = 'Pending'; break;
      case 1: color = Colors.blue; label = 'In Progress'; break;
      case 2: color = Colors.green; label = 'Completed'; break;
      default: color = Colors.grey; label = 'Unknown';
    }
    return Chip(label: Text(label, style: const TextStyle(color: Colors.white)), backgroundColor: color);
  }

  void _showTaskDialog(BuildContext context, Map<String, dynamic> task) {
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text(task['title'] ?? ''),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('Room: ${task['room']?['room_number'] ?? '-'}'),
            SizedBox(height: 8.h),
            Text(task['instructions'] ?? 'No instructions'),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Close')),
          if (task['status'] != 2)
            ElevatedButton(
              onPressed: () async {
                try {
                  final ds = ref.read(operationsDataSourceProvider);
                  await ds.updateTaskStatus(task['id'], 2); // Mark completed
                  ref.invalidate(housekeepingTasksProvider);
                  if (ctx.mounted) Navigator.pop(ctx);
                } catch (e) {
                  // Handle error
                }
              },
              child: const Text('Mark Completed'),
            ),
        ],
      ),
    );
  }
}
