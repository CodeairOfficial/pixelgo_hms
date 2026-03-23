import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import '../../features/auth/providers/auth_provider.dart';
import '../../features/auth/screens/login_screen.dart';
import '../../features/owner/dashboard/screens/owner_dashboard_screen.dart';

final router = GoRouter(
  initialLocation: '/login',
  redirect: (context, state) {
    final auth = context.read<AuthProvider>();
    final isAuth = auth.isAuthenticated;
    final isLoggingIn = state.matchedLocation == '/login';

    if (!isAuth && !isLoggingIn) return '/login';
    if (isAuth && isLoggingIn) {
      if (auth.role == UserRole.admin) return '/admin/dashboard';
      if (auth.role == UserRole.guest) return '/guest/dashboard';
      return '/dashboard'; // owner default
    }
    return null;
  },
  routes: [
    GoRoute(
      path: '/login',
      builder: (context, state) => const LoginScreen(),
    ),
    // Owner Routes
    GoRoute(
      path: '/dashboard',
      builder: (context, state) => const OwnerDashboardScreen(),
    ),
    GoRoute(
      path: '/pos',
      builder: (context, state) => const Scaffold(body: Center(child: Text('Owner POS Screen Placeholder'))),
    ),
    // Admin Routes
    GoRoute(
      path: '/admin/dashboard',
      builder: (context, state) => const Scaffold(body: Center(child: Text('Super Admin Dashboard Placeholder'))),
    ),
    // Guest Routes
    GoRoute(
      path: '/guest/dashboard',
      builder: (context, state) => const Scaffold(body: Center(child: Text('Guest Dashboard Placeholder'))),
    ),
  ],
);
