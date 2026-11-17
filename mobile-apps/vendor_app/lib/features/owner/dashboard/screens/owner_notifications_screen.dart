import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:go_router/go_router.dart';
import 'package:url_launcher/url_launcher.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/config/app_config.dart';
import 'package:shared_core/core/services/notification_service.dart';

class OwnerNotificationsScreen extends StatefulWidget {
  const OwnerNotificationsScreen({super.key});

  @override
  State<OwnerNotificationsScreen> createState() => _OwnerNotificationsScreenState();
}

class _OwnerNotificationsScreenState extends State<OwnerNotificationsScreen> {
  final NotificationService _notificationService = NotificationService();
  final ApiClient _api = ApiClient();
  List<dynamic> _notifications = [];
  bool _isLoading = true;

  @override
  void initState() {
    super.initState();
    _loadNotifications();
  }

  Future<void> _loadNotifications() async {
    setState(() => _isLoading = true);
    final notifications = await _notificationService.fetchNotifications();
    if (mounted) {
      setState(() {
        _notifications = notifications;
        _isLoading = false;
      });
    }
  }

  Future<void> _markAllRead() async {
    try {
      await _api.post('/notifications/read-all', {});
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('All notifications marked as read')),
      );
      _loadNotifications();
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  Future<void> _onNotificationTap(Map<String, dynamic> notif) async {
    final id = notif['id'];
    final wasUnread = notif['is_read'] != 1 && notif['is_read'] != true;

    if (id != null && wasUnread) {
      try {
        await _api.post('/notifications/read/$id', {});
        setState(() {
          notif['is_read'] = 1;
        });
      } catch (_) {
        // best-effort — don't block redirect on read-marker failure
      }
    }

    if (!mounted) return;

    final clickUrl = (notif['click_url'] ?? notif['url'] ?? notif['link'])?.toString();
    if (clickUrl != null && clickUrl.isNotEmpty) {
      final fullUrl = clickUrl.startsWith('http')
          ? clickUrl
          : '${AppConfig.baseDomain}${clickUrl.startsWith('/') ? '' : '/'}$clickUrl';
      final uri = Uri.tryParse(fullUrl);
      if (uri != null) {
        await launchUrl(uri, mode: LaunchMode.externalApplication);
        return;
      }
    }

    // Fallback in-app routing by type + reference_id
    final type = notif['type']?.toString();
    final refId = notif['reference_id'] ?? notif['booking_id'];
    if (type != null && refId != null && mounted) {
      final lower = type.toLowerCase();
      if (lower.contains('booking')) {
        context.push('/owner/bookings/$refId');
        return;
      }
      if (lower.contains('payment') || lower.contains('transaction')) {
        context.push('/owner/transactions');
        return;
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Notifications'),
        actions: [
          IconButton(
            tooltip: 'Mark all read',
            icon: const Icon(Icons.done_all),
            onPressed: _notifications.isEmpty ? null : _markAllRead,
          ),
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: _loadNotifications,
          ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _notifications.isEmpty
              ? const Center(child: Text('No notifications found'))
              : RefreshIndicator(
                  onRefresh: _loadNotifications,
                  child: ListView.builder(
                    physics: const AlwaysScrollableScrollPhysics(),
                    itemCount: _notifications.length,
                    itemBuilder: (context, index) {
                      final notif = Map<String, dynamic>.from(_notifications[index] as Map);
                      final isRead = notif['is_read'] == 1 || notif['is_read'] == true;

                      return Card(
                        margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                        elevation: isRead ? 0 : 2,
                        color: isRead ? MistralColors.bgSoft : MistralColors.surface,
                        child: ListTile(
                          leading: CircleAvatar(
                            backgroundColor: isRead ? MistralColors.muted : MistralColors.blue,
                            child: const Icon(Icons.notifications, color: Colors.white),
                          ),
                          title: Text(
                            notif['title'] ?? 'Notification',
                            style: TextStyle(
                              fontWeight: isRead ? FontWeight.normal : FontWeight.bold,
                            ),
                          ),
                          subtitle: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              const SizedBox(height: 4),
                              Text(notif['message'] ?? ''),
                              const SizedBox(height: 4),
                              Text(
                                notif['created_at']?.toString().split('T').first ?? '',
                                style: const TextStyle(fontSize: 12, color: MistralColors.muted),
                              ),
                            ],
                          ),
                          onTap: () => _onNotificationTap(_notifications[index] as Map<String, dynamic>),
                        ),
                      );
                    },
                  ),
                ),
    );
  }
}
