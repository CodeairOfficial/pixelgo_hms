import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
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
  Map<String, dynamic>? _user;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/user-info');
      if (!mounted) return;
      setState(() {
        _user = res is Map && res['user'] is Map
            ? Map<String, dynamic>.from(res['user'])
            : null;
        _loading = false;
      });
    } catch (_) {
      if (mounted) setState(() => _loading = false);
    }
  }

  String _displayName() {
    if (_user == null) return 'Guest';
    final first = _user!['firstname']?.toString() ?? '';
    final last = _user!['lastname']?.toString() ?? '';
    final full = '$first $last'.trim();
    if (full.isNotEmpty) return full;
    return _user!['username']?.toString() ?? 'Guest';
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
          : SingleChildScrollView(
              child: Column(
                children: [
                  const SizedBox(height: 24),
                  CircleAvatar(
                    radius: 50,
                    backgroundColor: Colors.blue,
                    child: Text(
                      _displayName().isNotEmpty
                          ? _displayName()[0].toUpperCase()
                          : '?',
                      style: const TextStyle(
                          fontSize: 36, color: Colors.white, fontWeight: FontWeight.bold),
                    ),
                  ),
                  const SizedBox(height: 16),
                  Text(
                    _displayName(),
                    style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
                  ),
                  if (_displayEmail() != null) ...[
                    const SizedBox(height: 4),
                    Text(_displayEmail()!,
                        style: TextStyle(color: Colors.grey[700], fontSize: 14)),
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
                    Icons.workspace_premium_outlined,
                    'Loyalty & Rewards',
                    onTap: () => context.push('/guest/loyalty'),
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
                    leading: Icon(Icons.language, color: Colors.grey.shade700),
                    title: const Text('Language'),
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
                  const Divider(height: 32),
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
      leading: Icon(icon, color: isDestructive ? Colors.red : Colors.grey.shade700),
      title: Text(
        title,
        style: TextStyle(
          color: isDestructive ? Colors.red : Colors.black87,
          fontWeight: isDestructive ? FontWeight.bold : FontWeight.normal,
        ),
      ),
      subtitle: subtitle == null ? null : Text(subtitle, style: const TextStyle(fontSize: 12)),
      trailing: isDestructive ? null : const Icon(Icons.chevron_right),
      onTap: onTap,
    );
  }
}
