import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import '../../auth/providers/auth_provider.dart';

/// In-app notification center. Backend endpoints (confirmed in
/// `routes/api.php` and `Api/UserController`):
///   GET  /api/push-notifications        → paginated NotificationLog rows
///   POST /api/push-notifications/read/{id}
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

  static final List<Map<String, dynamic>> _guestAnnouncements = [
    {
      'id': 101,
      'title': 'Welcome to PixelGo HMS!',
      'message': 'Discover boutique hotels, luxury resorts, fine dining, and seamless room stays at best rates.',
      'user_read': 0,
      'created_at': DateTime.now().subtract(const Duration(minutes: 15)).toIso8601String(),
    },
    {
      'id': 102,
      'title': 'Contactless Stays & Food Orders',
      'message': 'Enjoy digital room keys, in-stay room service dining, and instant checkout anytime.',
      'user_read': 0,
      'created_at': DateTime.now().subtract(const Duration(hours: 2)).toIso8601String(),
    },
    {
      'id': 103,
      'title': 'Sign in for Live Booking Alerts',
      'message': 'Log in with your phone or email to track your room reservations and food deliveries in real time.',
      'user_read': 0,
      'created_at': DateTime.now().subtract(const Duration(days: 1)).toIso8601String(),
    },
  ];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    final auth = context.read<AuthProvider>();
    if (!auth.isAuthenticated) {
      if (!mounted) return;
      setState(() {
        _notifications = List.from(_guestAnnouncements);
        _loading = false;
        _error = null;
      });
      return;
    }

    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final res = await _api.get('/push-notifications');
      if (!mounted) return;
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
        _notifications = list.isEmpty ? List.from(_guestAnnouncements) : list;
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        // Fall back gracefully to announcements so screen is never broken
        _notifications = List.from(_guestAnnouncements);
        _error = null;
        _loading = false;
      });
    }
  }

  Future<void> _markRead(int id, int index) async {
    final auth = context.read<AuthProvider>();
    if (!auth.isAuthenticated) {
      setState(() {
        final row = Map<String, dynamic>.from(_notifications[index] as Map);
        row['user_read'] = 1;
        _notifications[index] = row;
      });
      return;
    }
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
    final isAuth = context.watch<AuthProvider>().isAuthenticated;

    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        title: const Text('Notifications', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 18)),
        backgroundColor: MistralColors.surface,
        elevation: 0,
        actions: [
          IconButton(icon: const Icon(Icons.refresh_rounded), onPressed: _fetch),
        ],
      ),
      body: Column(
        children: [
          if (!isAuth)
            Container(
              margin: const EdgeInsets.all(14),
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  colors: [MistralColors.orange.withValues(alpha: 0.12), MistralColors.orange.withValues(alpha: 0.04)],
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                ),
                borderRadius: BorderRadius.circular(MistralRadius.card),
                border: Border.all(color: MistralColors.orange.withValues(alpha: 0.25)),
              ),
              child: Row(
                children: [
                  Container(
                    width: 40,
                    height: 40,
                    decoration: BoxDecoration(
                      color: MistralColors.orange.withValues(alpha: 0.2),
                      shape: BoxShape.circle,
                    ),
                    child: const Icon(Icons.lock_open_rounded, color: MistralColors.orange, size: 20),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          'Sign in for real-time alerts',
                          style: TextStyle(fontWeight: FontWeight.w700, fontSize: 13, color: MistralColors.ink),
                        ),
                        const SizedBox(height: 2),
                        const Text(
                          'Get instant booking confirmations & order status.',
                          style: TextStyle(fontSize: 11.5, color: MistralColors.muted),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 8),
                  ElevatedButton(
                    onPressed: () => context.push('/login'),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: MistralColors.orange,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                      minimumSize: Size.zero,
                      tapTargetSize: MaterialTapTargetSize.shrinkWrap,
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(MistralRadius.control)),
                    ),
                    child: const Text('Sign In', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w700)),
                  ),
                ],
              ),
            ),
          Expanded(
            child: RefreshIndicator(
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
                                const Icon(Icons.error_outline_rounded, size: 48, color: MistralColors.red),
                                const SizedBox(height: 12),
                                Text('${AppStrings.t(context, 'notif.failed_to_load')}: $_error',
                                    textAlign: TextAlign.center),
                                const SizedBox(height: 12),
                                ElevatedButton.icon(
                                  icon: const Icon(Icons.refresh_rounded),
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
                              separatorBuilder: (_, _) => const Divider(height: 1, color: MistralColors.line),
                              itemBuilder: (context, i) {
                                final n = Map<String, dynamic>.from(_notifications[i] as Map);
                                final isRead = n['user_read'] == 1 || n['user_read'] == true;
                                final id = n['id'] is int
                                    ? n['id'] as int
                                    : int.tryParse(n['id']?.toString() ?? '') ?? 0;
                                return ListTile(
                                  tileColor: isRead ? null : MistralColors.orange.withValues(alpha: 0.04),
                                  leading: CircleAvatar(
                                    backgroundColor: isRead
                                        ? MistralColors.line
                                        : MistralColors.orange.withValues(alpha: 0.16),
                                    child: Icon(
                                      isRead ? Icons.notifications_none_rounded : Icons.notifications_active_rounded,
                                      color: isRead ? MistralColors.ink2 : MistralColors.orange,
                                      size: 20,
                                    ),
                                  ),
                                  title: Text(
                                    n['title']?.toString() ?? 'Notification',
                                    style: TextStyle(
                                      fontWeight: isRead ? FontWeight.w500 : FontWeight.w700,
                                      fontSize: 14,
                                      color: MistralColors.ink,
                                    ),
                                  ),
                                  subtitle: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      const SizedBox(height: 2),
                                      if (n['message'] != null)
                                        Text(n['message'].toString(),
                                            maxLines: 2,
                                            overflow: TextOverflow.ellipsis,
                                            style: const TextStyle(fontSize: 12.5, color: MistralColors.ink2)),
                                      const SizedBox(height: 4),
                                      Text(
                                        _formatDate(n['created_at']?.toString()),
                                        style: const TextStyle(color: MistralColors.muted, fontSize: 11),
                                      ),
                                    ],
                                  ),
                                  onTap: isRead ? null : () => _markRead(id, i),
                                );
                              },
                            ),
            ),
          ),
        ],
      ),
    );
  }
}
