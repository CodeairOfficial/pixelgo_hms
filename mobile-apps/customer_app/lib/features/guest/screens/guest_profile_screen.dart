import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import '../../auth/providers/auth_provider.dart';
import 'guest_profile_edit_screen.dart';

/// Guest profile dashboard. Previously hardcoded "Guest" — now fetches the
/// real user object from `GET /api/user-info` and exposes edit + change
/// password. The backend update endpoint is `POST /api/profile-setting`
/// (firstname, lastname, address, city, state, zip).
class GuestProfileScreen extends StatefulWidget {
  const GuestProfileScreen({super.key});

  @override
  State<GuestProfileScreen> createState() => _GuestProfileScreenState();
}

class _GuestProfileScreenState extends State<GuestProfileScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  Map<String, dynamic>? _user;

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
      final res = await _api.get('/user-info');
      if (!mounted) return;
      setState(() {
        _user = res is Map && res['user'] is Map
            ? Map<String, dynamic>.from(res['user'])
            : null;
        _loading = false;
      });
    } catch (e) {
      if (mounted) {
        setState(() {
          _error = e.toString().replaceFirst('Exception: ', '');
          _loading = false;
        });
      }
    }
  }

  String _displayName() {
    if (_user == null) return '';
    final first = _user!['firstname']?.toString() ?? '';
    final last = _user!['lastname']?.toString() ?? '';
    final full = '$first $last'.trim();
    if (full.isNotEmpty) return full;
    return _user!['username']?.toString() ?? '';
  }

  String? _displayEmail() => _user?['email']?.toString();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Profile'),
        elevation: 0,
        actions: [
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetch),
        ],
      ),
      body: _loading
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
                        Text('Could not load your profile: $_error', textAlign: TextAlign.center),
                        const SizedBox(height: 12),
                        ElevatedButton.icon(
                          icon: const Icon(Icons.refresh),
                          label: const Text('Retry'),
                          onPressed: _fetch,
                        ),
                      ],
                    ),
                  ),
                )
              : SingleChildScrollView(
              child: Column(
                children: [
                  const SizedBox(height: 24),
                  CircleAvatar(
                    radius: 50,
                    backgroundColor: MistralColors.steel950,
                    child: Text(
                      _displayName().isNotEmpty
                          ? _displayName()[0].toUpperCase()
                          : '?',
                      style: MistralType.display.copyWith(
                          fontWeight: FontWeight.w700, color: Colors.white),
                    ),
                  ),
                  const SizedBox(height: 16),
                  Text(
                    _displayName(),
                    style: MistralType.display,
                  ),
                  if (_displayEmail() != null) ...[
                    const SizedBox(height: 4),
                    Text(_displayEmail()!, style: MistralType.body),
                  ],
                  const SizedBox(height: 24),
                  _menuItem(
                    context,
                    Icons.edit,
                    AppStrings.t(context, 'profile.edit_profile'),
                    onTap: () async {
                      final updated = await Navigator.push<bool>(
                        context,
                        MaterialPageRoute(
                          builder: (_) => GuestProfileEditScreen(user: _user ?? {}),
                        ),
                      );
                      if (updated == true) _fetch();
                    },
                  ),
                  _menuItem(
                    context,
                    Icons.hotel_outlined,
                    'My Stay',
                    subtitle: 'Your active booking — room service, digital key, folio.',
                    onTap: () => context.push('/guest/my-stay'),
                  ),
                  _menuItem(
                    context,
                    Icons.workspace_premium_outlined,
                    'Loyalty & Rewards',
                    onTap: () => context.push('/guest/loyalty'),
                  ),
                  _menuItem(
                    context,
                    Icons.lock_outline,
                    'Change password',
                    onTap: () => context.push('/guest/change-password'),
                  ),
                  _menuItem(
                    context,
                    Icons.support_agent_outlined,
                    'Support',
                    subtitle: 'Open a ticket — our team replies here.',
                    onTap: () => context.push('/guest/support'),
                  ),
                  _menuItem(
                    context,
                    Icons.book_outlined,
                    AppStrings.t(context, 'booking.my_bookings'),
                    onTap: () => context.push('/guest/bookings'),
                  ),
                  // Sprint 9.1 — language picker. Tapping a chip flips
                  // LocaleProvider, which persists and rebuilds MaterialApp.
                  ListTile(
                    leading: const Icon(Icons.language, color: MistralColors.muted),
                    title: const Text('Language', style: MistralType.bodyStrong),
                    subtitle: Builder(builder: (ctx) {
                      final lp = LocaleProvider.of(ctx);
                      return Wrap(
                        spacing: 4,
                        children: [
                          for (final loc in AppStrings.supportedLocales)
                            ChoiceChip(
                              label: Text(_langLabel(loc.languageCode)),
                              selected: lp?.locale.languageCode == loc.languageCode,
                              onSelected: (_) => lp?.setLocale(loc),
                            ),
                        ],
                      );
                    }),
                  ),
                  _menuItem(
                    context,
                    Icons.notifications_outlined,
                    'Notifications',
                    onTap: () => context.push('/guest/notifications'),
                  ),
                  _menuItem(
                    context,
                    Icons.beach_access_outlined,
                    'Resort Packages',
                    onTap: () => context.push('/guest/resorts'),
                  ),
                  _menuItem(
                    context,
                    Icons.storefront_outlined,
                    'List your property',
                    subtitle: 'Own a hotel, resort, restaurant, banquet or bar? Request a demo.',
                    onTap: () => context.push('/guest/demo-request'),
                  ),
                  const Divider(height: 24),
                  _menuItem(
                    context,
                    Icons.delete_forever_outlined,
                    'Delete account',
                    isDestructive: true,
                    onTap: () => _deleteAccount(context),
                  ),
                  _menuItem(
                    context,
                    Icons.logout,
                    AppStrings.t(context, 'auth.logout'),
                    isDestructive: true,
                    onTap: () async {
                      await context.read<AuthProvider>().logout();
                      if (context.mounted) context.go('/login');
                    },
                  ),
                ],
              ),
            ),
    );
  }

  // S4-39: delete account — POST /api/delete-account (no body; the
  // routed UserController action needs no password), then sign out.
  Future<void> _deleteAccount(BuildContext context) async {
    final confirm = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Delete account?'),
        content: const Text(
          'Your account will be permanently deleted. Your bookings stay on record with the hotels.',
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Keep account')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red),
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Delete account'),
          ),
        ],
      ),
    );
    if (confirm != true || !context.mounted) return;
    try {
      await _api.post('/delete-account', {});
      if (!context.mounted) return;
      await context.read<AuthProvider>().logout();
      if (context.mounted) context.go('/login');
    } catch (e) {
      if (!context.mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Could not delete account: ${e.toString().replaceFirst('Exception: ', '')}')),
      );
    }
  }

  String _langLabel(String code) {
    switch (code) {
      case 'hi':
        return 'हिन्दी';
      case 'ta':
        return 'தமிழ்';
      case 'en':
      default:
        return 'English';
    }
  }

  Widget _menuItem(
    BuildContext context,
    IconData icon,
    String title, {
    String? subtitle,
    bool isDestructive = false,
    VoidCallback? onTap,
  }) {
    return ListTile(
      leading: Icon(icon,
          color: isDestructive ? MistralColors.red : MistralColors.muted),
      title: Text(
        title,
        style: MistralType.bodyStrong
            .copyWith(color: isDestructive ? MistralColors.red : null),
      ),
      subtitle: subtitle == null ? null : Text(subtitle, style: MistralType.caption),
      trailing: isDestructive ? null : const Icon(Icons.chevron_right),
      onTap: onTap,
    );
  }
}
