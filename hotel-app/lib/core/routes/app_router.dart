import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import '../../features/auth/providers/auth_provider.dart';
import '../../features/auth/screens/login_screen.dart';
import '../../features/auth/screens/register_screen.dart';
import '../../features/auth/screens/shift_selection_screen.dart';
import '../../features/owner/dashboard/screens/owner_dashboard_screen.dart'; 
import '../../features/admin/dashboard/screens/admin_dashboard_screen.dart'; 
import '../../features/guest/screens/guest_main_navigation.dart';
import '../../features/staff/dashboard/screens/staff_dashboard_screen.dart';

final router = GoRouter(
  initialLocation: '/login',
  redirect: (context, state) {
    final auth = context.read<AuthProvider>();
    final isAuth = auth.isAuthenticated;
    final isLoggingIn = state.matchedLocation == '/login';
    final isRegistering = state.matchedLocation == '/register';

    if (!isAuth && !isLoggingIn && !isRegistering) return '/login';
    if (isAuth && (isLoggingIn || isRegistering)) {
      if (auth.role == UserRole.admin) return '/admin/dashboard';
      if (auth.role == UserRole.staff) return '/staff/dashboard';
      if (auth.role == UserRole.guest) return '/guest/dashboard';
      return '/shift-selection'; // owner default
    }
    return null;
  },
  routes: [
    GoRoute(
      path: '/login',
      builder: (context, state) => const LoginScreen(),
    ),
    GoRoute(
      path: '/register',
      builder: (context, state) => const RegisterScreen(),
    ),
    GoRoute(
      path: '/shift-selection',
      builder: (context, state) => const ShiftSelectionScreen(),
    ),
    // Owner Routes
    GoRoute(
      path: '/dashboard',
      builder: (context, state) => const OwnerDashboardScreen(),
    ),
    GoRoute(
        path: '/pos',
        builder: (context, state) => const Scaffold(body: Center(child: Text('Owner POS is now accessible via Restaurant Module in app.'))),
      ),
    // Admin Routes
    GoRoute(
      path: '/admin/dashboard',
      builder: (context, state) => const AdminDashboardScreen(),
    ),
    // Guest Routes
    GoRoute(
      path: '/guest/dashboard',
      builder: (context, state) => const GuestMainNavigation(),
    ),
    // Staff Routes
    GoRoute(
      path: '/staff/dashboard',
      builder: (context, state) => const StaffDashboardScreen(),
    ),
  ],
);
