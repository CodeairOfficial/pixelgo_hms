import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/providers/scope_provider.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/shared/widgets/compact_scope_switcher.dart';
import '../../auth/providers/auth_provider.dart';
import '../auth/providers/staff_auth_provider.dart';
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
      if (staffAuth.currentStaff == null) {
        // Real session restore: backend /me + real outlets.
        final ok = await staffAuth.loadFromSession();
        if (!ok && mounted) context.go('/login');
      }
      scope.loadScope();
    });
  }

  @override
  Widget build(BuildContext context) {
    final staffAuth = Provider.of<StaffAuthProvider>(context);
    final scope = Provider.of<ScopeProvider>(context);
    final activeOutlet = staffAuth.activeOutlet;
    final outletType = (scope.activeModule.isNotEmpty ? scope.activeModule : (activeOutlet?.type ?? 'hotel')).toLowerCase();

    // DYNAMIC TAB ADAPTATION BASED ON OUTLET MODULE TYPE
    List<Widget> screens = [];
    List<BottomNavigationBarItem> navItems = [];

    if (outletType == 'bar') {
      // 🍺 STANDALONE BAR OUTLET: Zero hotel/room clutter!
      screens = [
        const PosKotScreen(), // Bar Counter & Table Billing
        const GuestRequestsScreen(), // Bar VIP Guest Reservations
      ];
      navItems = const [
        BottomNavigationBarItem(icon: Icon(Icons.local_bar_rounded), label: 'Bar Billing'),
        BottomNavigationBarItem(icon: Icon(Icons.table_restaurant_rounded), label: 'Bar Tables'),
      ];
    } else if (outletType == 'restaurant') {
      // 🍽️ STANDALONE RESTAURANT OUTLET: Only POS, KOT, and Kitchen KDS!
      screens = [
        const PosKotScreen(), // POS Table Grid & KOT
        const KdsScreen(), // Kitchen KDS for Chefs
      ];
      navItems = const [
        BottomNavigationBarItem(icon: Icon(Icons.point_of_sale_rounded), label: 'POS & KOT'),
        BottomNavigationBarItem(icon: Icon(Icons.soup_kitchen_rounded), label: 'Kitchen KDS'),
      ];
    } else if (outletType == 'banquet') {
      // 🎪 STANDALONE BANQUET HALL OUTLET: Hall Booking & Event Sheets!
      screens = [
        const GuestRequestsScreen(), // Event Booking BEOs & Requests
      ];
      navItems = const [
        BottomNavigationBarItem(icon: Icon(Icons.celebration_rounded), label: 'Banquet BEOs'),
      ];
    } else {
      // 🏨 STANDALONE HOTEL / RESORT / HYBRID 5-IN-1 CHAIN
      screens = [
        const GuestRequestsScreen(),
        const PosKotScreen(),
        const KdsScreen(),
        const HousekeepingScreen(),
      ];
      navItems = const [
        BottomNavigationBarItem(icon: Icon(Icons.room_service_rounded), label: 'Requests'),
        BottomNavigationBarItem(icon: Icon(Icons.point_of_sale_rounded), label: 'POS & KOT'),
        BottomNavigationBarItem(icon: Icon(Icons.soup_kitchen_rounded), label: 'Kitchen KDS'),
        BottomNavigationBarItem(icon: Icon(Icons.cleaning_services_rounded), label: 'Housekeeping'),
      ];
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
      body: screens[_currentIndex],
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
