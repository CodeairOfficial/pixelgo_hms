import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:hotel_app/features/hrm/presentation/providers/hrm_provider.dart';

class AttendanceScreen extends ConsumerWidget {
  const AttendanceScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final attendanceAsync = ref.watch(attendanceProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Attendance')),
      body: Column(
        children: [
          _buildActionButtons(context, ref),
          Expanded(
            child: attendanceAsync.when(
              data: (data) {
                final list = (data['attendance']?['data'] ?? []) as List;
                if (list.isEmpty) {
                  return const Center(child: Text('No attendance records'));
                }
                return ListView.builder(
                  padding: EdgeInsets.all(16.w),
                  itemCount: list.length,
                  itemBuilder: (context, index) {
                    final item = list[index];
                    return Card(
                      child: ListTile(
                        title: Text(item['date'] ?? ''),
                        subtitle: Text('In: ${item['clock_in'] ?? '-'} | Out: ${item['clock_out'] ?? '-'}'),
                        trailing: Icon(
                          item['clock_out'] != null ? Icons.check_circle : Icons.access_time,
                          color: item['clock_out'] != null ? Colors.green : Colors.orange,
                        ),
                      ),
                    );
                  },
                );
              },
              loading: () => const Center(child: CircularProgressIndicator()),
              error: (e, _) => Center(child: Text('Error: $e')),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildActionButtons(BuildContext context, WidgetRef ref) {
    return Padding(
      padding: EdgeInsets.all(16.w),
      child: Row(
        children: [
          Expanded(
            child: ElevatedButton.icon(
              onPressed: () => _handleClock(context, ref, true),
              icon: const Icon(Icons.login),
              label: const Text('Clock In'),
              style: ElevatedButton.styleFrom(backgroundColor: Colors.green, foregroundColor: Colors.white),
            ),
          ),
          SizedBox(width: 16.w),
          Expanded(
            child: ElevatedButton.icon(
              onPressed: () => _handleClock(context, ref, false),
              icon: const Icon(Icons.logout),
              label: const Text('Clock Out'),
              style: ElevatedButton.styleFrom(backgroundColor: Colors.red, foregroundColor: Colors.white),
            ),
          ),
        ],
      ),
    );
  }

  Future<void> _handleClock(BuildContext context, WidgetRef ref, bool isIn) async {
    try {
      final ds = ref.read(hrmDataSourceProvider);
      if (isIn) {
        await ds.clockIn();
      } else {
        await ds.clockOut();
      }
      ref.invalidate(attendanceProvider);
      if (context.mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(
          content: Text(isIn ? 'Clocked In' : 'Clocked Out'),
          backgroundColor: Colors.green,
        ));
      }
    } catch (e) {
      if (context.mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }
}
