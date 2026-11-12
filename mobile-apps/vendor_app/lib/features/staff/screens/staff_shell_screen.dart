import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import '../../auth/providers/auth_provider.dart';
import '../auth/providers/staff_auth_provider.dart';
import '../widgets/outlet_switcher_widget.dart';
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
      if (staffAuth.currentStaff == null) {
        // Real session restore: backend /me + real outlets.
        // No staff member is ever invented. Without a session, the staff
        // member must log in again.
        final ok = await staffAuth.loadFromSession();
        if (!ok && mounted) context.go('/login');
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    final staffAuth = Provider.of<StaffAuthProvider>(context);
    final activeOutlet = staffAuth.activeOutlet;
    final outletType = activeOutlet?.type.toLowerCase() ?? 'hotel';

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
      backgroundColor: const Color(0xFF0B0F17),
      body: Column(
        children: [
          // Device-linked Floating Outlet Switcher Header Bar
          const SafeArea(child: OutletSwitcherWidget()),

          // Outlet Type Indicator Banner
          Container(
            width: double.infinity,
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
            color: const Color(0xFF151D2A),
            child: Row(
              children: [
                const Icon(Icons.tune_rounded, color: Color(0xFFD4AF37), size: 14),
                const SizedBox(width: 6),
                Expanded(
                  child: Text(
                    'ADAPTED DYNAMIC UI: ${outletType.toUpperCase()} OUTLET',
                    style: const TextStyle(
                      color: Color(0xFFD4AF37),
                      fontSize: 10,
                      fontWeight: FontWeight.bold,
                      letterSpacing: 0.8,
                    ),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
                // Group 8: staff log out from the shell. AuthProvider
                // revokes the token server-side (POST /logout) before
                // local state is cleared.
                IconButton(
                  icon: const Icon(Icons.logout_rounded,
                      color: Color(0xFFD4AF37), size: 16),
                  tooltip: 'Log out',
                  padding: EdgeInsets.zero,
                  constraints: const BoxConstraints(),
                  onPressed: () async {
                    // Capture the providers before the awaits: no
                    // BuildContext use across the async gaps.
                    final auth = context.read<AuthProvider>();
                    final staffAuth = context.read<StaffAuthProvider>();
                    await auth.logout();
                    await staffAuth.clearSession();
                    if (context.mounted) context.go('/login');
                  },
                ),
              ],
            ),
          ),

          Expanded(child: screens[_currentIndex]),
        ],
      ),
      bottomNavigationBar: BottomNavigationBar(
        currentIndex: _currentIndex,
        selectedItemColor: const Color(0xFFD4AF37),
        unselectedItemColor: Colors.grey,
        backgroundColor: const Color(0xFF1E293B),
        type: BottomNavigationBarType.fixed,
        onTap: (index) => setState(() => _currentIndex = index),
        items: navItems,
      ),
    );
  }
}
