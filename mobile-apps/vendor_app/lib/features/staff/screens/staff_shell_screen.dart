import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/providers/permission_provider.dart';
import 'package:shared_core/core/providers/scope_provider.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/shared/widgets/compact_scope_switcher.dart';
import '../../auth/providers/auth_provider.dart';
import '../auth/providers/staff_auth_provider.dart';
import '../../owner/widgets/login_as_banner.dart';
import '../pos/screens/pos_kot_screen.dart';
import '../kitchen/screens/kds_screen.dart';
import '../housekeeping/screens/housekeeping_screen.dart';
import '../operations/screens/guest_requests_screen.dart';

class StaffShellScreen extends StatefulWidget {
  const StaffShellScreen({Key? key}) : super(key: key);

  @override
  State<StaffShellScreen> createState() => _StaffShellScreenState();
}

class _StaffShellScreenState extends State<StaffShellScreen> {
  int _currentIndex = 0;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) async {
      final staffAuth = Provider.of<StaffAuthProvider>(context, listen: false);
      final scope = Provider.of<ScopeProvider>(context, listen: false);
      final perm = Provider.of<PermissionProvider>(context, listen: false);
      if (staffAuth.currentStaff == null) {
        // Real session restore: backend /me + real outlets.
        final ok = await staffAuth.loadFromSession();
        if (!ok && mounted) context.go('/login');
      }
      await scope.loadScope();
      if (mounted) {
        perm.setPermissions(
          permissions: scope.permissions,
          isSuperOwner: scope.isOwner,
          roleName: scope.userRole,
        );
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    final staffAuth = Provider.of<StaffAuthProvider>(context);
    final scope = Provider.of<ScopeProvider>(context);
    final perm = Provider.of<PermissionProvider>(context);
    final activeOutlet = staffAuth.activeOutlet;
    final outletType = (scope.activeModule.isNotEmpty ? scope.activeModule : (activeOutlet?.type ?? 'hotel')).toLowerCase();

    // DYNAMIC TAB ADAPTATION BASED ON ROLE PERMISSIONS & OUTLET MODULE TYPE
    List<Widget> screens = [];
    List<BottomNavigationBarItem> navItems = [];

    final canSeeRequests = perm.isSuperOwner || 
        perm.can('guest_requests.manage') || 
        perm.can('guest_requests.view') || 
        perm.can('bookings.view') ||
        perm.can('owner.guest.requests.*') ||
        perm.can('owner.booking.*');

    final canSeePos = perm.isSuperOwner || 
        perm.can('pos.view') || 
        perm.can('pos.sell') || 
        perm.can('owner.restaurant.pos.*');

    final canSeeKds = perm.isSuperOwner || 
        perm.can('kds.view') || 
        perm.can('kds.update') || 
        perm.can('owner.restaurant.kitchen.*');

    final canSeeHousekeeping = (outletType == 'hotel' || outletType == 'resort') && (
        perm.isSuperOwner || 
        perm.can('housekeeping.view') || 
        perm.can('housekeeping.manage') || 
        perm.can('housekeeping.own_tasks') || 
        perm.can('owner.housekeeping.*')
    );

    if (outletType == 'bar') {
      if (canSeePos) {
        screens.add(const PosKotScreen());
        navItems.add(const BottomNavigationBarItem(icon: Icon(Icons.local_bar_rounded), label: 'Bar Billing'));
      }
      if (canSeeRequests) {
        screens.add(const GuestRequestsScreen());
        navItems.add(const BottomNavigationBarItem(icon: Icon(Icons.table_restaurant_rounded), label: 'Bar VIP'));
      }
    } else if (outletType == 'restaurant') {
      if (canSeePos) {
        screens.add(const PosKotScreen());
        navItems.add(const BottomNavigationBarItem(icon: Icon(Icons.point_of_sale_rounded), label: 'POS & KOT'));
      }
      if (canSeeKds) {
        screens.add(const KdsScreen());
        navItems.add(const BottomNavigationBarItem(icon: Icon(Icons.soup_kitchen_rounded), label: 'Kitchen KDS'));
      }
      if (canSeeRequests) {
        screens.add(const GuestRequestsScreen());
        navItems.add(const BottomNavigationBarItem(icon: Icon(Icons.table_restaurant_rounded), label: 'Tables'));
      }
    } else if (outletType == 'banquet') {
      if (canSeeRequests) {
        screens.add(const GuestRequestsScreen());
        navItems.add(const BottomNavigationBarItem(icon: Icon(Icons.celebration_rounded), label: 'Banquet BEOs'));
      }
      if (canSeePos) {
        screens.add(const PosKotScreen());
        navItems.add(const BottomNavigationBarItem(icon: Icon(Icons.point_of_sale_rounded), label: 'POS'));
      }
    } else {
      // Standalone Hotel / Resort
      if (canSeeRequests) {
        screens.add(const GuestRequestsScreen());
        navItems.add(const BottomNavigationBarItem(icon: Icon(Icons.room_service_rounded), label: 'Requests'));
      }
      if (canSeePos) {
        screens.add(const PosKotScreen());
        navItems.add(const BottomNavigationBarItem(icon: Icon(Icons.point_of_sale_rounded), label: 'POS & KOT'));
      }
      if (canSeeKds) {
        screens.add(const KdsScreen());
        navItems.add(const BottomNavigationBarItem(icon: Icon(Icons.soup_kitchen_rounded), label: 'Kitchen KDS'));
      }
      if (canSeeHousekeeping) {
        screens.add(const HousekeepingScreen());
        navItems.add(const BottomNavigationBarItem(icon: Icon(Icons.cleaning_services_rounded), label: 'Housekeeping'));
      }
    }

    // Fallback if no specific tabs match
    if (screens.isEmpty) {
      screens.add(const GuestRequestsScreen());
      navItems.add(const BottomNavigationBarItem(icon: Icon(Icons.dashboard_rounded), label: 'Tasks'));
    }

    // Ensure index bounds safety
    if (_currentIndex >= screens.length) {
      _currentIndex = 0;
    }

    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        backgroundColor: MistralColors.surface,
        elevation: 0,
        titleSpacing: 16,
        toolbarHeight: 52,
        title: const CompactScopeRow(),
        actions: [
          IconButton(
            icon: const Icon(Icons.logout_rounded, color: MistralColors.muted, size: 20),
            tooltip: 'Log out',
            padding: EdgeInsets.zero,
            onPressed: () async {
              final auth = context.read<AuthProvider>();
              final staffAuth = context.read<StaffAuthProvider>();
              await auth.logout();
              await staffAuth.clearSession();
              if (context.mounted) context.go('/login');
            },
          ),
          const SizedBox(width: 8),
        ],
        bottom: const PreferredSize(
          preferredSize: Size.fromHeight(1),
          child: Divider(height: 1, color: MistralColors.line),
        ),
      ),
      body: Stack(
        children: [
          screens[_currentIndex],
          // B4: login-as banner floats over the body (adds no persistent
          // chrome height, so the 112px budget in B5 still holds).
          const Positioned(
            top: 8,
            left: 16,
            right: 16,
            child: LoginAsBanner(),
          ),
        ],
      ),
      bottomNavigationBar: BottomNavigationBar(
        currentIndex: _currentIndex,
        selectedItemColor: MistralColors.orange,
        unselectedItemColor: MistralColors.muted,
        backgroundColor: MistralColors.surface,
        type: BottomNavigationBarType.fixed,
        onTap: (index) => setState(() => _currentIndex = index),
        items: navItems,
      ),
    );
  }
}
