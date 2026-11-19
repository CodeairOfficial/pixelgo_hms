import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import '../../auth/providers/auth_provider.dart';
import 'discovery/home_feed_screen.dart';
import 'guest_bookings_screen.dart';
import 'guest_orders_screen.dart';
import 'guest_profile_screen.dart';

/// Unified Meta-grade guest navigation shell with Astryx Design principles.
/// 5 Bottom Nav items:
///   1. Explore (Discover feeds & properties)
///   2. Bookings (Stay reservations & room details)
///   3. Orders (Dining & in-stay room service orders)
///   4. Menu (Bottom sheet menu linking ALL customer screens)
///   5. Profile / Auth (Account details or Sign In)
class GuestMainNavigation extends StatefulWidget {
  final int initialIndex;
  const GuestMainNavigation({super.key, this.initialIndex = 0});

  @override
  State<GuestMainNavigation> createState() => _GuestMainNavigationState();
}

class _GuestMainNavigationState extends State<GuestMainNavigation> {
  late int _currentIndex;

  final List<Widget> _screens = [
    const HomeFeedScreen(),
    const GuestBookingsScreen(),
    const GuestOrdersScreen(),
    const GuestProfileScreen(),
  ];

  @override
  void initState() {
    super.initState();
    _currentIndex = widget.initialIndex.clamp(0, 3);
  }

  void _onTabSelected(int index) {
    if (index == 3) {
      // Index 3 is the Menu action: open comprehensive bottom sheet
      _showCustomerMenuBottomSheet(context);
      return;
    }

    final screenIndex = index > 3 ? index - 1 : index;
    if (_currentIndex != screenIndex) {
      setState(() => _currentIndex = screenIndex);
    }
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthProvider>();
    final isAuth = auth.isAuthenticated;

    return Scaffold(
      backgroundColor: MistralColors.bg,
      body: IndexedStack(
        index: _currentIndex,
        children: _screens,
      ),
      bottomNavigationBar: Container(
        decoration: const BoxDecoration(
          color: MistralColors.surface,
          border: Border(
            top: BorderSide(color: MistralColors.line, width: 1.0),
          ),
          boxShadow: [
            BoxShadow(
              color: Color(0x0A000000),
              blurRadius: 10,
              offset: Offset(0, -3),
            ),
          ],
        ),
        child: SafeArea(
          top: false,
          child: SizedBox(
            height: 64,
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceAround,
              children: [
                _buildNavItem(
                  index: 0,
                  isActive: _currentIndex == 0,
                  icon: Icons.explore_outlined,
                  selectedIcon: Icons.explore_rounded,
                  label: 'Explore',
                ),
                _buildNavItem(
                  index: 1,
                  isActive: _currentIndex == 1,
                  icon: Icons.calendar_month_outlined,
                  selectedIcon: Icons.calendar_month_rounded,
                  label: 'Bookings',
                ),
                _buildNavItem(
                  index: 2,
                  isActive: _currentIndex == 2,
                  icon: Icons.restaurant_menu_outlined,
                  selectedIcon: Icons.restaurant_menu_rounded,
                  label: 'Orders',
                ),
                _buildNavItem(
                  index: 3,
                  isActive: false, // Menu triggers bottom sheet
                  icon: Icons.grid_view_outlined,
                  selectedIcon: Icons.grid_view_rounded,
                  label: 'Menu',
                  isMenuTrigger: true,
                ),
                _buildNavItem(
                  index: 4,
                  isActive: _currentIndex == 3,
                  icon: isAuth ? Icons.person_outline_rounded : Icons.login_rounded,
                  selectedIcon: isAuth ? Icons.person_rounded : Icons.login_rounded,
                  label: isAuth ? 'Profile' : 'Sign In',
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildNavItem({
    required int index,
    required bool isActive,
    required IconData icon,
    required IconData selectedIcon,
    required String label,
    bool isMenuTrigger = false,
  }) {
    return Expanded(
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: () => _onTabSelected(index),
          splashColor: MistralColors.orange.withValues(alpha: 0.12),
          highlightColor: Colors.transparent,
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              AnimatedContainer(
                duration: const Duration(milliseconds: 200),
                padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 4),
                decoration: BoxDecoration(
                  color: isMenuTrigger
                      ? MistralColors.orange.withValues(alpha: 0.08)
                      : isActive
                          ? MistralColors.orange.withValues(alpha: 0.14)
                          : Colors.transparent,
                  borderRadius: BorderRadius.circular(MistralRadius.pill),
                ),
                child: Icon(
                  isActive ? selectedIcon : icon,
                  size: isMenuTrigger ? 23 : 21,
                  color: isMenuTrigger
                      ? MistralColors.orange
                      : isActive
                          ? MistralColors.orange
                          : MistralColors.muted,
                ),
              ),
              const SizedBox(height: 2),
              Text(
                label,
                style: TextStyle(
                  fontFamily: 'packages/shared_core/Inter',
                  fontSize: 10.5,
                  fontWeight: isActive || isMenuTrigger ? FontWeight.w700 : FontWeight.w500,
                  color: isMenuTrigger
                      ? MistralColors.orange
                      : isActive
                          ? MistralColors.ink
                          : MistralColors.muted,
                  letterSpacing: 0.1,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  /// Comprehensive Bottom Sheet Menu with ALL Customer Screens Linked
  void _showCustomerMenuBottomSheet(BuildContext context) {
    final auth = context.read<AuthProvider>();
    final isAuth = auth.isAuthenticated;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) {
        return Container(
          height: MediaQuery.of(ctx).size.height * 0.88,
          decoration: const BoxDecoration(
            color: MistralColors.surface,
            borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
          ),
          child: Column(
            children: [
              // Drag Handle
              Container(
                margin: const EdgeInsets.only(top: 12, bottom: 8),
                width: 44,
                height: 4.5,
                decoration: BoxDecoration(
                  color: MistralColors.line,
                  borderRadius: BorderRadius.circular(2),
                ),
              ),

              // Header: User Info / Quick Auth
              Padding(
                padding: const EdgeInsets.fromLTRB(20, 8, 20, 16),
                child: Row(
                  children: [
                    Container(
                      width: 48,
                      height: 48,
                      decoration: BoxDecoration(
                        gradient: LinearGradient(
                          colors: [MistralColors.orange, MistralColors.orange.withValues(alpha: 0.8)],
                          begin: Alignment.topLeft,
                          end: Alignment.bottomRight,
                        ),
                        shape: BoxShape.circle,
                        boxShadow: [
                          BoxShadow(
                            color: MistralColors.orange.withValues(alpha: 0.3),
                            blurRadius: 10,
                            offset: const Offset(0, 3),
                          ),
                        ],
                      ),
                      child: Icon(
                        isAuth ? Icons.person_rounded : Icons.person_outline_rounded,
                        color: Colors.white,
                        size: 26,
                      ),
                    ),
                    const SizedBox(width: 14),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            isAuth ? 'Welcome Back!' : 'Welcome, Guest',
                            style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 16, color: MistralColors.ink),
                          ),
                          const SizedBox(height: 2),
                          Text(
                            isAuth ? 'Manage bookings & orders' : 'Explore hospitality services',
                            style: const TextStyle(fontSize: 12, color: MistralColors.muted),
                          ),
                        ],
                      ),
                    ),
                    if (!isAuth)
                      ElevatedButton(
                        onPressed: () {
                          Navigator.pop(ctx);
                          context.push('/login');
                        },
                        style: ElevatedButton.styleFrom(
                          backgroundColor: MistralColors.orange,
                          foregroundColor: Colors.white,
                          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(MistralRadius.control)),
                        ),
                        child: const Text('Sign In', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 12.5)),
                      )
                    else
                      OutlinedButton(
                        onPressed: () {
                          Navigator.pop(ctx);
                          setState(() => _currentIndex = 3);
                        },
                        style: OutlinedButton.styleFrom(
                          foregroundColor: MistralColors.ink,
                          side: const BorderSide(color: MistralColors.line),
                          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(MistralRadius.control)),
                        ),
                        child: const Text('My Profile', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600)),
                      ),
                  ],
                ),
              ),

              const Divider(height: 1, color: MistralColors.line),

              // Menu Content: Categorized list of all customer screens
              Expanded(
                child: ListView(
                  padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                  children: [
                    // Section 1: Stays & Hotel Management
                    _buildSectionHeader('🏨 Stays & Accommodations'),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.hotel_rounded,
                      title: 'Browse Hotels & Outlets',
                      subtitle: 'Find verified hotel stays, room types & offers',
                      color: const Color(0xFF4634FF),
                      onTap: () {
                        Navigator.pop(ctx);
                        setState(() => _currentIndex = 0);
                      },
                    ),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.confirmation_number_outlined,
                      title: 'My Bookings',
                      subtitle: 'Active, completed & upcoming reservations',
                      color: const Color(0xFF0D9488),
                      onTap: () {
                        Navigator.pop(ctx);
                        setState(() => _currentIndex = 1);
                      },
                    ),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.search_rounded,
                      title: 'Lookup Booking (No Login)',
                      subtitle: 'Find any booking by booking code & mobile number',
                      color: const Color(0xFF2563EB),
                      onTap: () {
                        Navigator.pop(ctx);
                        context.push('/lookup-booking');
                      },
                    ),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.key_rounded,
                      title: 'Digital Room Key',
                      subtitle: 'Contactless door access for active hotel stay',
                      color: const Color(0xFFF59E0B),
                      onTap: () {
                        Navigator.pop(ctx);
                        context.push('/guest/digital-key');
                      },
                    ),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.meeting_room_outlined,
                      title: 'Active Stay Hub (My Stay)',
                      subtitle: 'In-stay controls, room charges, WiFi & service',
                      color: const Color(0xFF10B981),
                      onTap: () {
                        Navigator.pop(ctx);
                        context.push('/guest/my-stay');
                      },
                    ),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.map_outlined,
                      title: 'Interactive Map Search',
                      subtitle: 'Explore properties with prices on live map',
                      color: const Color(0xFF6366F1),
                      onTap: () {
                        Navigator.pop(ctx);
                        context.push('/discover/map');
                      },
                    ),

                    const SizedBox(height: 16),
                    // Section 2: Dining & Food
                    _buildSectionHeader('🍽️ Food & Dining'),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.receipt_long_rounded,
                      title: 'My Orders & Reservations',
                      subtitle: 'Room service food orders & table reservations',
                      color: const Color(0xFFEA580C),
                      onTap: () {
                        Navigator.pop(ctx);
                        setState(() => _currentIndex = 2);
                      },
                    ),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.room_service_rounded,
                      title: 'Order Room Service (In-Stay)',
                      subtitle: 'Charge snacks, food & beverages to room bill',
                      color: const Color(0xFFD97706),
                      onTap: () {
                        Navigator.pop(ctx);
                        context.push('/guest/in-stay-order');
                      },
                    ),

                    const SizedBox(height: 16),
                    // Section 3: Banquets & Venues
                    _buildSectionHeader('🎉 Banquets & Events'),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.event_available_rounded,
                      title: 'Banquet Venues & Packages',
                      subtitle: 'Marriage halls, party venues & conference rooms',
                      color: const Color(0xFFDB2777),
                      onTap: () {
                        Navigator.pop(ctx);
                        context.push('/guest/book');
                      },
                    ),

                    const SizedBox(height: 16),
                    // Section 4: Resorts & Getaways
                    _buildSectionHeader('🌴 Resorts & Day Passes'),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.beach_access_rounded,
                      title: 'Explore Luxury Resorts',
                      subtitle: 'Weekend getaways, waterparks & day packages',
                      color: const Color(0xFF0D9488),
                      onTap: () {
                        Navigator.pop(ctx);
                        context.push('/guest/resorts');
                      },
                    ),

                    const SizedBox(height: 16),
                    // Section 5: Loyalty & Exclusive Offers
                    _buildSectionHeader('💎 Loyalty & Perks'),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.card_giftcard_rounded,
                      title: 'PixelGo Loyalty Club',
                      subtitle: 'Earn points on every stay, unlock tier discounts',
                      color: const Color(0xFF8B5CF6),
                      onTap: () {
                        Navigator.pop(ctx);
                        context.push('/guest/loyalty');
                      },
                    ),

                    const SizedBox(height: 16),
                    // Section 6: Support & Updates
                    _buildSectionHeader('🛎️ Support & Assistance'),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.notifications_active_outlined,
                      title: 'Notifications Center',
                      subtitle: 'Booking alerts, promos & service updates',
                      color: const Color(0xFFF97316),
                      onTap: () {
                        Navigator.pop(ctx);
                        context.push('/guest/notifications');
                      },
                    ),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.support_agent_rounded,
                      title: 'Support Tickets & Helpdesk',
                      subtitle: 'Contact hotel support or raise a help ticket',
                      color: const Color(0xFF3B82F6),
                      onTap: () {
                        Navigator.pop(ctx);
                        context.push('/guest/support');
                      },
                    ),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.contact_mail_outlined,
                      title: 'Request a Demo / Inquire',
                      subtitle: 'Get in touch with hospitality team',
                      color: const Color(0xFF64748B),
                      onTap: () {
                        Navigator.pop(ctx);
                        context.push('/guest/demo-request');
                      },
                    ),

                    const SizedBox(height: 16),
                    // Section 7: Account & Preferences
                    _buildSectionHeader('⚙️ Preferences & Security'),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.manage_accounts_rounded,
                      title: 'Profile Settings',
                      subtitle: 'Manage your contact details and KYC identity',
                      color: const Color(0xFF475569),
                      onTap: () {
                        Navigator.pop(ctx);
                        setState(() => _currentIndex = 3);
                      },
                    ),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.lock_reset_rounded,
                      title: 'Change Password',
                      subtitle: 'Update your account login security password',
                      color: const Color(0xFF6B7280),
                      onTap: () {
                        Navigator.pop(ctx);
                        context.push('/guest/change-password');
                      },
                    ),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.language_rounded,
                      title: 'App Language',
                      subtitle: 'English • हिंदी • தமிழ்',
                      color: const Color(0xFF059669),
                      onTap: () {
                        Navigator.pop(ctx);
                        _showLanguageDialog(context);
                      },
                    ),

                    const SizedBox(height: 16),
                    // Section 8: About & Legal Policies
                    _buildSectionHeader('📜 About & Legal Policies'),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.info_outline_rounded,
                      title: 'About PixelGo & Credits',
                      subtitle: 'Designed & Developed by CodeAir Software Solutions',
                      color: const Color(0xFF2563EB),
                      onTap: () {
                        Navigator.pop(ctx);
                        context.push('/about');
                      },
                    ),
                    _buildMenuTile(
                      ctx,
                      icon: Icons.shield_outlined,
                      title: 'Privacy & Terms of Service',
                      subtitle: 'DPDP Act 2023, refund policy & legal agreements',
                      color: const Color(0xFF10B981),
                      onTap: () {
                        Navigator.pop(ctx);
                        context.push('/policies');
                      },
                    ),

                    const SizedBox(height: 24),
                  ],
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  Widget _buildSectionHeader(String title) {
    return Padding(
      padding: const EdgeInsets.only(left: 4, bottom: 8, top: 4),
      child: Text(
        title,
        style: const TextStyle(
          fontSize: 12.5,
          fontWeight: FontWeight.w800,
          color: MistralColors.muted,
          letterSpacing: 0.3,
        ),
      ),
    );
  }

  Widget _buildMenuTile(
    BuildContext ctx, {
    required IconData icon,
    required String title,
    required String subtitle,
    required Color color,
    required VoidCallback onTap,
  }) {
    return Container(
      margin: const EdgeInsets.only(bottom: 6),
      decoration: BoxDecoration(
        color: MistralColors.bg,
        borderRadius: BorderRadius.circular(MistralRadius.card),
        border: Border.all(color: MistralColors.line.withValues(alpha: 0.6)),
      ),
      child: ListTile(
        onTap: onTap,
        dense: true,
        contentPadding: const EdgeInsets.symmetric(horizontal: 14, vertical: 2),
        leading: Container(
          width: 38,
          height: 38,
          decoration: BoxDecoration(
            color: color.withValues(alpha: 0.12),
            borderRadius: BorderRadius.circular(10),
          ),
          child: Icon(icon, color: color, size: 20),
        ),
        title: Text(
          title,
          style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 13.5, color: MistralColors.ink),
        ),
        subtitle: Text(
          subtitle,
          style: const TextStyle(fontSize: 11, color: MistralColors.muted),
          maxLines: 1,
          overflow: TextOverflow.ellipsis,
        ),
        trailing: const Icon(Icons.chevron_right_rounded, color: MistralColors.muted, size: 18),
      ),
    );
  }

  void _showLanguageDialog(BuildContext context) {
    final localeProvider = context.read<LocaleProvider>();
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(MistralRadius.card)),
        title: const Text('Select Language', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 16)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            _buildLangOption(ctx, localeProvider, 'English', 'en', '🇺🇸'),
            _buildLangOption(ctx, localeProvider, 'हिंदी (Hindi)', 'hi', '🇮🇳'),
            _buildLangOption(ctx, localeProvider, 'தமிழ் (Tamil)', 'ta', '🇮🇳'),
          ],
        ),
      ),
    );
  }

  Widget _buildLangOption(BuildContext ctx, LocaleProvider provider, String name, String code, String flag) {
    final isSelected = provider.locale.languageCode == code;
    return ListTile(
      leading: Text(flag, style: const TextStyle(fontSize: 22)),
      title: Text(name, style: TextStyle(fontWeight: isSelected ? FontWeight.w800 : FontWeight.w500, fontSize: 14)),
      trailing: isSelected ? const Icon(Icons.check_circle_rounded, color: MistralColors.orange) : null,
      onTap: () {
        provider.setLocale(Locale(code));
        Navigator.pop(ctx);
      },
    );
  }
}
