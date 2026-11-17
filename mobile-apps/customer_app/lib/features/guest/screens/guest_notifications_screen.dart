import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/i18n/app_strings.dart';

/// In-app notification center. Backend endpoints (confirmed in
/// `routes/api.php` and `Api/UserController`):
///   GET  /api/push-notifications        → paginated NotificationLog rows
///   POST /api/push-notifications/read/{id}
///
/// Each row has: id, title, message, user_read (0/1), created_at, sender.
class GuestNotificationsScreen extends StatefulWidget {
  const GuestNotificationsScreen({super.key});
  @override
  State<GuestNotificationsScreen> createState() => _GuestNotificationsScreenState();
}

class _GuestNotificationsScreenState extends State<GuestNotificationsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  List<dynamic> _notifications = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final res = await _api.get('/push-notifications');
      if (!mounted) return;
      // Backend returns {notifications: {data: [...], current_page, ...}} via
      // the standard paginate() envelope. Tolerate flat lists too.
      final raw = res['notifications'];
      List<dynamic> list;
      if (raw is Map && raw['data'] is List) {
        list = List<dynamic>.from(raw['data']);
      } else if (raw is List) {
        list = raw;
      } else {
        list = [];
      }
      setState(() {
        _notifications = list;
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString();
        _loading = false;
      });
    }
  }

  Future<void> _markRead(int id, int index) async {
    try {
      await _api.post('/push-notifications/read/$id', {});
      if (!mounted) return;
      setState(() {
        final row = Map<String, dynamic>.from(_notifications[index] as Map);
        row['user_read'] = 1;
        _notifications[index] = row;
      });
    } catch (_) {
      // Non-fatal; silent.
    }
  }

  String _formatDate(String? raw) {
    if (raw == null) return '';
    final d = DateTime.tryParse(raw);
    if (d == null) return raw;
    return '${d.day.toString().padLeft(2, '0')}-${d.month.toString().padLeft(2, '0')}-${d.year} '
        '${d.hour.toString().padLeft(2, '0')}:${d.minute.toString().padLeft(2, '0')}';
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(AppStrings.t(context, 'notif.title')),
        actions: [
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetch),
        ],
      ),
      body: RefreshIndicator(
        onRefresh: _fetch,
        child: _loading
            ? const Center(child: CircularProgressIndicator())
            : _error != null
                ? Center(
                    child: Padding(
                      padding: const EdgeInsets.all(24),
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          const Icon(Icons.error_outline, size: 48, color: MistralColors.red),
                          const SizedBox(height: 12),
                          Text('${AppStrings.t(context, 'notif.failed_to_load')}: $_error',
                              textAlign: TextAlign.center),
                          const SizedBox(height: 12),
                          ElevatedButton.icon(
                            icon: const Icon(Icons.refresh),
                            label: Text(AppStrings.t(context, 'common.retry')),
                            onPressed: _fetch,
                          ),
                        ],
                      ),
                    ),
                  )
                : _notifications.isEmpty
                    ? ListView(
                        physics: const AlwaysScrollableScrollPhysics(),
                        children: [
                          const SizedBox(height: 80),
                          const Icon(Icons.notifications_off_outlined, size: 64, color: MistralColors.muted),
                          const SizedBox(height: 12),
                          Center(child: Text(AppStrings.t(context, 'notif.empty'))),
                        ],
                      )
                    : ListView.separated(
                        itemCount: _notifications.length,
                        separatorBuilder: (_, _) => const Divider(height: 1),
                        itemBuilder: (context, i) {
                          final n = Map<String, dynamic>.from(_notifications[i] as Map);
                          final isRead = n['user_read'] == 1 || n['user_read'] == true;
                          final id = n['id'] is int
                              ? n['id'] as int
                              : int.tryParse(n['id']?.toString() ?? '') ?? 0;
                          return ListTile(
                            tileColor: isRead ? null : MistralColors.blue.withValues(alpha: 0.04),
                            leading: CircleAvatar(
                              backgroundColor: isRead
                                  ? MistralColors.line
                                  : MistralColors.blue.withValues(alpha: 0.18),
                              child: Icon(
                                isRead ? Icons.notifications_none : Icons.notifications_active,
                                color: isRead ? MistralColors.ink2 : MistralColors.blue,
                              ),
                            ),
                            title: Text(
                              n['title']?.toString() ?? 'Notification',
                              style: TextStyle(
                                fontWeight: isRead ? FontWeight.normal : FontWeight.bold,
                              ),
                            ),
                            subtitle: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                if (n['message'] != null)
                                  Text(n['message'].toString(),
                                      maxLines: 2, overflow: TextOverflow.ellipsis),
                                Text(
                                  _formatDate(n['created_at']?.toString()),
                                  style: TextStyle(color: MistralColors.muted, fontSize: 11),
                                ),
                              ],
                            ),
                            onTap: isRead ? null : () => _markRead(id, i),
                          );
                        },
                      ),
      ),
    );
  }
}
