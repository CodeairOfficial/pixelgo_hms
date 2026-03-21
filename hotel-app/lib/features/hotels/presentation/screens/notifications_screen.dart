import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/hotels/presentation/providers/hotel_provider.dart';

class NotificationsScreen extends ConsumerWidget {
  const NotificationsScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final notifAsync = ref.watch(notificationsProvider);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Notifications'),
        actions: [
          TextButton(
            onPressed: () async {
              final ds = ref.read(notificationDataSourceProvider);
              await ds.markAllRead();
              ref.invalidate(notificationsProvider);
            },
            child: const Text('Read All'),
          ),
        ],
      ),
      body: notifAsync.when(
        data: (data) {
          final notifications = (data['notifications']?['data'] ?? data['notifications'] ?? []) as List;
          if (notifications.isEmpty) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(Icons.notifications_none, size: 64.sp, color: Colors.grey),
                  SizedBox(height: 16.h),
                  Text('No notifications', style: TextStyle(fontSize: 16.sp, color: Colors.grey)),
                ],
              ),
            );
          }
          return RefreshIndicator(
            onRefresh: () async => ref.invalidate(notificationsProvider),
            child: ListView.builder(
              padding: EdgeInsets.all(16.w),
              itemCount: notifications.length,
              itemBuilder: (context, index) {
                final notif = notifications[index] as Map<String, dynamic>;
                final isRead = notif['is_read'] == 1;
                return Card(
                  margin: EdgeInsets.only(bottom: 8.h),
                  color: isRead ? null : AppColors.primary.withOpacity(0.04),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12.r)),
                  child: ListTile(
                    leading: CircleAvatar(
                      backgroundColor: isRead ? Colors.grey.withOpacity(0.1) : AppColors.primary.withOpacity(0.1),
                      radius: 20.r,
                      child: Icon(
                        isRead ? Icons.notifications_outlined : Icons.notifications_active,
                        color: isRead ? Colors.grey : AppColors.primary,
                        size: 20.sp,
                      ),
                    ),
                    title: Text(
                      notif['title'] ?? notif['remark'] ?? 'Notification',
                      style: TextStyle(
                        fontWeight: isRead ? FontWeight.normal : FontWeight.w600,
                        fontSize: 14.sp,
                      ),
                    ),
                    subtitle: Text(
                      notif['message'] ?? notif['click_value'] ?? '',
                      style: TextStyle(fontSize: 12.sp, color: Colors.grey[600]),
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                    ),
                    trailing: Text(
                      _timeAgo(notif['created_at']),
                      style: TextStyle(fontSize: 11.sp, color: Colors.grey),
                    ),
                    onTap: () async {
                      if (!isRead && notif['id'] != null) {
                        final ds = ref.read(notificationDataSourceProvider);
                        await ds.markRead(notif['id']);
                        ref.invalidate(notificationsProvider);
                      }
                    },
                  ),
                );
              },
            ),
          );
        },
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => Center(child: Text('Error: $e')),
      ),
    );
  }

  String _timeAgo(String? dateStr) {
    if (dateStr == null) return '';
    try {
      final date = DateTime.parse(dateStr);
      final diff = DateTime.now().difference(date);
      if (diff.inDays > 0) return '${diff.inDays}d ago';
      if (diff.inHours > 0) return '${diff.inHours}h ago';
      return '${diff.inMinutes}m ago';
    } catch (_) {
      return '';
    }
  }
}
