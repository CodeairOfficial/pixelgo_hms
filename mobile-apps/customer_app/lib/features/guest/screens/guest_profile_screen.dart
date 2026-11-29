import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/widgets/astryx_components.dart';
import '../../auth/providers/auth_provider.dart';
import 'guest_profile_edit_screen.dart';

/// Meta-grade Guest Profile Screen using Astryx design principles.
/// Clean grouped surface cards, border-divided rows, crisp typography.
class GuestProfileScreen extends StatefulWidget {
  const GuestProfileScreen({super.key});

  @override
  State<GuestProfileScreen> createState() => _GuestProfileScreenState();
}

class _GuestProfileScreenState extends State<GuestProfileScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = false;
  String? _error;
  Map<String, dynamic>? _user;

  @override
  void initState() {
    super.initState();
    final auth = context.read<AuthProvider>();
    if (auth.user != null) {
      _user = auth.user;
    } else if (auth.isAuthenticated) {
      _loading = true;
    }
    _fetch();
  }

  Future<void> _fetch() async {
    final auth = context.read<AuthProvider>();
    if (!auth.isAuthenticated) {
      if (mounted) {
        setState(() {
          _loading = false;
          _user = null;
          _error = null;
        });
      }
      return;
    }

    if (_user == null) {
      setState(() {
        _loading = true;
        _error = null;
      });
    }
    try {
      final res = await _api.get('/user-info');
      if (!mounted) return;
      setState(() {
        _user = res is Map && res['user'] is Map
            ? Map<String, dynamic>.from(res['user'])
            : (res is Map ? Map<String, dynamic>.from(res) : _user);
        _loading = false;
      });
    } catch (e) {
      if (mounted) {
        final err = e.toString().replaceFirst('Exception: ', '');
        if (err.toLowerCase().contains('session expired') ||
            err.toLowerCase().contains('unauthor') ||
            err.toLowerCase().contains('unauth')) {
          setState(() {
            _user = null;
            _error = null;
            _loading = false;
          });
        } else {
          setState(() {
            // If we already have cached user, keep showing it instead of showing an error page
            if (_user == null) {
              _error = err;
            }
            _loading = false;
          });
        }
      }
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
  String? _displayMobile() => _user?['mobile']?.toString();

  String _langLabel(String code) {
    switch (code) {
      case 'hi':
        return 'हिन्दी (Hindi)';
      case 'ta':
        return 'தமிழ் (Tamil)';
      default:
        return 'English';
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        title: const Text('Account & Profile'),
        elevation: 0,
        backgroundColor: MistralColors.bg,
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh_rounded),
            onPressed: _fetch,
            tooltip: 'Refresh',
          ),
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
                        const Icon(Icons.error_outline_rounded, size: 48, color: MistralColors.red),
                        const SizedBox(height: 12),
                        Text('Could not load profile: $_error', textAlign: TextAlign.center, style: MistralType.body),
                        const SizedBox(height: 16),
                        AstryxButton(
                          label: 'Retry',
                          isFullWidth: false,
                          onPressed: _fetch,
                        ),
                      ],
                    ),
                  ),
                )
              : RefreshIndicator(
                  onRefresh: _fetch,
                  child: SingleChildScrollView(
                    physics: const AlwaysScrollableScrollPhysics(),
                    padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        // User Header Card
                        _buildUserHeaderCard(),
                        const SizedBox(height: 20),

                        // Section 1: Stay & Bookings
                        const AstryxSectionHeader(
                          title: 'Stays & Keys',
                          padding: EdgeInsets.only(bottom: 8),
                        ),
                        AstryxCard(
                          padding: EdgeInsets.zero,
                          child: Column(
                            children: [
                              AstryxRowItem(
                                leading: _circleIcon(Icons.hotel_rounded, MistralColors.orange),
                                title: 'My Stay Hub',
                                subtitle: 'Active check-in, room service & live folio',
                                trailing: const AstryxStatusBadge(
                                  label: 'ACTIVE',
                                  variant: AstryxStatusVariant.success,
                                  isDense: true,
                                ),
                                onTap: () => context.push('/guest/my-stay'),
                              ),
                              AstryxRowItem(
                                leading: _circleIcon(Icons.key_rounded, MistralColors.green),
                                title: 'Digital Room Key',
                                subtitle: 'Unlock your room directly from your phone',
                                onTap: () => context.push('/guest/digital-key'),
                              ),
                              AstryxRowItem(
                                leading: _circleIcon(Icons.confirmation_number_outlined, MistralColors.blue),
                                title: AppStrings.t(context, 'booking.my_bookings'),
                                subtitle: 'Past stays, upcoming trips & receipts',
                                onTap: () => context.push('/guest/bookings'),
                              ),
                              AstryxRowItem(
                                leading: _circleIcon(Icons.workspace_premium_outlined, MistralColors.yellow),
                                title: 'Loyalty & Rewards',
                                subtitle: 'Tier points, cashbacks & exclusive perks',
                                showDivider: false,
                                onTap: () => context.push('/guest/loyalty'),
                              ),
                            ],
                          ),
                        ),
                        const SizedBox(height: 24),

                        // Section 2: Account Settings
                        const AstryxSectionHeader(
                          title: 'Account Settings',
                          padding: EdgeInsets.only(bottom: 8),
                        ),
                        AstryxCard(
                          padding: EdgeInsets.zero,
                          child: Column(
                            children: [
                              AstryxRowItem(
                                leading: _circleIcon(Icons.person_outline_rounded, MistralColors.steel950),
                                title: AppStrings.t(context, 'profile.edit_profile'),
                                subtitle: 'Name, address, contact preferences',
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
                              AstryxRowItem(
                                leading: _circleIcon(Icons.lock_outline_rounded, MistralColors.muted),
                                title: 'Security & Password',
                                subtitle: 'Update account password',
                                onTap: () => context.push('/guest/change-password'),
                              ),
                              AstryxRowItem(
                                leading: _circleIcon(Icons.notifications_none_rounded, MistralColors.steel950),
                                title: 'Push Notifications',
                                subtitle: 'Stay updates, order alerts & promotions',
                                onTap: () => context.push('/guest/notifications'),
                              ),
                              AstryxRowItem(
                                leading: _circleIcon(Icons.language_rounded, MistralColors.blue),
                                title: 'App Language',
                                subtitle: 'English, हिन्दी, தமிழ்',
                                showDivider: false,
                                onTap: () => _showLanguageModal(context),
                              ),
                            ],
                          ),
                        ),
                        const SizedBox(height: 24),

                        // Section 3: More & Host
                        const AstryxSectionHeader(
                          title: 'Explore & Host',
                          padding: EdgeInsets.only(bottom: 8),
                        ),
                        AstryxCard(
                          padding: EdgeInsets.zero,
                          child: Column(
                            children: [
                              AstryxRowItem(
                                leading: _circleIcon(Icons.beach_access_rounded, MistralColors.orangeDeep),
                                title: 'Resort Packages & Day Stays',
                                subtitle: 'Curated wellness, weekend passes & activities',
                                onTap: () => context.push('/guest/resorts'),
                              ),
                              AstryxRowItem(
                                leading: _circleIcon(Icons.storefront_rounded, MistralColors.green),
                                title: 'List Your Property',
                                subtitle: 'Hotels, resorts, restaurants, banquets & bars',
                                showDivider: false,
                                onTap: () => context.push('/guest/demo-request'),
                              ),
                            ],
                          ),
                        ),
                        const SizedBox(height: 24),

                        // Section 4: About & Legal
                        const AstryxSectionHeader(
                          title: 'About & Legal',
                          padding: EdgeInsets.only(bottom: 8),
                        ),
                        AstryxCard(
                          padding: EdgeInsets.zero,
                          child: Column(
                            children: [
                              AstryxRowItem(
                                leading: _circleIcon(Icons.info_outline_rounded, const Color(0xFF2563EB)),
                                title: 'About PixelGo & Credits',
                                subtitle: 'Designed & Developed by CodeAir Software Solutions',
                                onTap: () => context.push('/about'),
                              ),
                              AstryxRowItem(
                                leading: _circleIcon(Icons.shield_outlined, MistralColors.green),
                                title: 'Privacy Policy & Terms',
                                subtitle: 'DPDP Act, refund rules & terms of service',
                                showDivider: false,
                                onTap: () => context.push('/policies'),
                              ),
                            ],
                          ),
                        ),
                        const SizedBox(height: 24),

                        // Section 5: Support & Session
                        const AstryxSectionHeader(
                          title: 'Support & Session',
                          padding: EdgeInsets.only(bottom: 8),
                        ),
                        AstryxCard(
                          padding: EdgeInsets.zero,
                          child: Column(
                            children: [
                              AstryxRowItem(
                                leading: _circleIcon(Icons.help_outline_rounded, MistralColors.steel950),
                                title: 'Help & Support Desk',
                                subtitle: 'Direct contact with concierge & support',
                                onTap: () => context.push('/guest/support'),
                              ),
                              if (context.watch<AuthProvider>().isAuthenticated) ...[
                                AstryxRowItem(
                                  leading: _circleIcon(Icons.logout_rounded, MistralColors.muted),
                                  title: AppStrings.t(context, 'auth.logout'),
                                  subtitle: 'End this session securely',
                                  onTap: () async {
                                    await context.read<AuthProvider>().logout();
                                    if (context.mounted) context.go('/login');
                                  },
                                ),
                                AstryxRowItem(
                                  leading: _circleIcon(Icons.delete_outline_rounded, MistralColors.red),
                                  title: 'Delete Account',
                                  subtitle: 'Permanently remove your personal profile',
                                  showDivider: false,
                                  onTap: () => _deleteAccount(context),
                                ),
                              ] else ...[
                                AstryxRowItem(
                                  leading: _circleIcon(Icons.login_rounded, MistralColors.orange),
                                  title: 'Sign In to Account',
                                  subtitle: 'Access your full profile and bookings',
                                  showDivider: false,
                                  onTap: () => context.push('/login'),
                                ),
                              ],
                            ],
                          ),
                        ),
                        const SizedBox(height: 32),
                        Center(
                          child: Text(
                            'PixelGo HMS v5.2.0 · Powered by Meta-grade Astryx',
                            style: MistralType.caption.copyWith(fontSize: 11),
                          ),
                        ),
                        const SizedBox(height: 20),
                      ],
                    ),
                  ),
                ),
    );
  }

  Widget _buildUserHeaderCard() {
    final auth = context.watch<AuthProvider>();
    if (!auth.isAuthenticated) {
      return AstryxCard(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Row(
              children: [
                CircleAvatar(
                  radius: 28,
                  backgroundColor: MistralColors.orange.withValues(alpha: 0.15),
                  child: const Icon(Icons.person_outline_rounded, size: 30, color: MistralColors.orange),
                ),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'Welcome, Guest',
                        style: TextStyle(
                          fontFamily: 'packages/shared_core/Inter Tight',
                          fontSize: 18,
                          fontWeight: FontWeight.w800,
                          color: MistralColors.ink,
                        ),
                      ),
                      const SizedBox(height: 2),
                      Text(
                        'Sign in to access stays, keys & rewards',
                        style: MistralType.caption.copyWith(fontSize: 12),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),
            ElevatedButton(
              onPressed: () => context.push('/login'),
              style: ElevatedButton.styleFrom(
                backgroundColor: MistralColors.orange,
                foregroundColor: Colors.white,
                padding: const EdgeInsets.symmetric(vertical: 12),
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                elevation: 0,
              ),
              child: const Text('Sign In / Register', style: TextStyle(fontWeight: FontWeight.w700)),
            ),
          ],
        ),
      );
    }

    return AstryxCard(
      padding: const EdgeInsets.all(18),
      child: Row(
        children: [
          CircleAvatar(
            radius: 32,
            backgroundColor: MistralColors.steel950,
            child: Text(
              _displayName().isNotEmpty ? _displayName()[0].toUpperCase() : 'G',
              style: const TextStyle(
                fontFamily: 'packages/shared_core/Inter Tight',
                fontSize: 26,
                fontWeight: FontWeight.w700,
                color: Colors.white,
              ),
            ),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  _displayName(),
                  style: MistralType.screen.copyWith(fontSize: 18),
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                ),
                if (_displayEmail() != null) ...[
                  const SizedBox(height: 2),
                  Text(
                    _displayEmail()!,
                    style: MistralType.caption,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                  ),
                ],
                if (_displayMobile() != null && _displayMobile()!.isNotEmpty) ...[
                  const SizedBox(height: 2),
                  Text(
                    _displayMobile()!,
                    style: MistralType.mono.copyWith(fontSize: 12, color: MistralColors.muted),
                  ),
                ],
              ],
            ),
          ),
          const AstryxStatusBadge(
            label: 'VERIFIED',
            variant: AstryxStatusVariant.accent,
            icon: Icons.verified_rounded,
            isDense: true,
          ),
        ],
      ),
    );
  }

  Widget _circleIcon(IconData icon, Color color) {
    return Container(
      width: 36,
      height: 36,
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.10),
        borderRadius: BorderRadius.circular(8),
      ),
      child: Icon(icon, size: 20, color: color),
    );
  }

  void _showLanguageModal(BuildContext context) {
    showModalBottomSheet<void>(
      context: context,
      backgroundColor: MistralColors.surface,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(16)),
      ),
      builder: (ctx) {
        final lp = LocaleProvider.of(ctx);
        return SafeArea(
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 16),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text('Choose Language', style: MistralType.section),
                const SizedBox(height: 12),
                for (final loc in AppStrings.supportedLocales)
                  AstryxRowItem(
                    title: _langLabel(loc.languageCode),
                    trailing: lp?.locale.languageCode == loc.languageCode
                        ? const Icon(Icons.check_circle_rounded, color: MistralColors.orange)
                        : null,
                    onTap: () {
                      lp?.setLocale(loc);
                      Navigator.pop(ctx);
                    },
                  ),
              ],
            ),
          ),
        );
      },
    );
  }

  Future<void> _deleteAccount(BuildContext context) async {
    final confirm = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Delete Account?'),
        content: const Text(
          'Your account profile and active sessions will be permanently removed. Your confirmed bookings remain with the properties.',
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red),
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Delete Account'),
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
        SnackBar(content: Text('Failed: ${e.toString().replaceFirst('Exception: ', '')}')),
      );
    }
  }
}
