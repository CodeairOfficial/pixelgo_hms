import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/core/widgets/app_drawer.dart';

class MainWrapper extends ConsumerStatefulWidget {
  final Widget child;
  const MainWrapper({super.key, required this.child});

  @override
  ConsumerState<MainWrapper> createState() => _MainWrapperState();
}

class _MainWrapperState extends ConsumerState<MainWrapper> {
  // We don't control the index manually because GoRouter does it via ShellRoute
  // But for the BottomNavigationBar to highlight correctly, we need to map paths to indices.
  
  int _calculateSelectedIndex(BuildContext context) {
    final String location = GoRouterState.of(context).uri.path;
    if (location.startsWith('/dashboard')) return 0;
    if (location.startsWith('/bookings')) return 1;
    if (location.startsWith('/restaurant')) return 2;
    if (location.startsWith('/rooms')) return 3;
    // Index 4 is for "Menu" which opens drawer
    return 0; // Default
  }

  void _onItemTapped(int index) {
    switch (index) {
      case 0:
        context.go('/dashboard');
        break;
      case 1:
        context.go('/bookings/active'); // Fixed route
        break;
      case 2:
        context.go('/restaurant/orders'); // Fixed route
        break;
      case 3:
        context.go('/rooms');
        break;
      case 4:
        Scaffold.of(context).openDrawer();
        break;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      key: _scaffoldKey,
      appBar: AppBar(
        title: Text(_getTitle(context)),
        centerTitle: false,
        titleSpacing: 0,
        leading: Builder(
          builder: (context) {
            // Check if we can pop (i.e. we are in a sub-route)
            final canPop = GoRouter.of(context).canPop();
            if (canPop) {
              return IconButton(
                icon: const Icon(Icons.arrow_back),
                onPressed: () => context.pop(),
              );
            }
            // Otherwise show nothing (or maybe logo?) - the drawer is opened via BottomNav
            return const SizedBox.shrink();
          },
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.notifications_outlined),
            onPressed: () => context.push('/notifications'),
          ),
          IconButton(
            icon: const Icon(Icons.person_outline),
            onPressed: () => context.push('/profile'),
          ),
        ],
      ),
      drawer: const AppDrawer(),
      body: widget.child,
      bottomNavigationBar: BottomNavigationBar(
        currentIndex: _calculateSelectedIndex(context) > 3 ? 0 : _calculateSelectedIndex(context), // Prevent index 4 out of bounds if selected
        onTap: _onItemTappedWithKey,
        type: BottomNavigationBarType.fixed,
        selectedItemColor: AppColors.primary,
        unselectedItemColor: Colors.grey,
        showUnselectedLabels: true,
        items: const [
          BottomNavigationBarItem(icon: Icon(Icons.dashboard_outlined), activeIcon: Icon(Icons.dashboard), label: 'Home'),
          BottomNavigationBarItem(icon: Icon(Icons.book_online_outlined), activeIcon: Icon(Icons.book_online), label: 'Bookings'),
          BottomNavigationBarItem(icon: Icon(Icons.restaurant_menu_outlined), activeIcon: Icon(Icons.restaurant_menu), label: 'Resto'),
          BottomNavigationBarItem(icon: Icon(Icons.bedroom_parent_outlined), activeIcon: Icon(Icons.bedroom_parent), label: 'Rooms'),
          BottomNavigationBarItem(icon: Icon(Icons.menu), label: 'Menu'),
        ],
      ),
    );
  }

  String _getTitle(BuildContext context) {
    final location = GoRouterState.of(context).uri.path;
    if (location.startsWith('/dashboard')) return 'Dashboard';
    if (location.startsWith('/bookings')) return 'Bookings';
    if (location.startsWith('/restaurant')) return 'Restaurant';
    if (location.startsWith('/rooms')) return 'Rooms';
    if (location.startsWith('/website')) return 'Website Builder';
    if (location.startsWith('/hotel')) return 'Manage Hotel';
    if (location.startsWith('/hrm')) return 'HRM';
    if (location.startsWith('/parking')) return 'Car Parking';
    if (location.startsWith('/operations')) return 'Operations';
    if (location.startsWith('/analytics')) return 'Analytics';
    if (location.startsWith('/integrations')) return 'Integrations';
    if (location.startsWith('/ack')) return 'Acknowledgement';
    if (location.startsWith('/reports')) return 'Reports';
    if (location.startsWith('/settings')) return 'Settings';
    if (location.startsWith('/profile')) return 'Profile';
    if (location.startsWith('/pricing')) return 'Pricing';
    if (location.startsWith('/notifications')) return 'Notifications';
    if (location.startsWith('/documentation')) return 'How to Use';
    if (location.startsWith('/other')) return 'Other';
    return 'Hotel App';
  }
  
  final GlobalKey<ScaffoldState> _scaffoldKey = GlobalKey<ScaffoldState>();
  
  // Override onTap for the Menu item to use the key
  void _onItemTappedWithKey(int index) {
    if (index == 4) {
      _scaffoldKey.currentState?.openDrawer();
    } else {
      _onItemTapped(index);
    }
  }
}
