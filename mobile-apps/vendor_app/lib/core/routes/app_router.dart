import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import '../../features/auth/providers/auth_provider.dart';
import '../../features/auth/screens/login_screen.dart';
import '../../features/auth/screens/shift_selection_screen.dart';
import '../../features/auth/screens/splash_screen.dart';
import '../../features/auth/screens/onboarding_screen.dart';
import '../../features/owner/dashboard/screens/owner_dashboard_screen.dart';
import '../../features/staff/screens/staff_shell_screen.dart';
import '../../features/owner/dashboard/screens/owner_notifications_screen.dart';
import '../../features/owner/audit/screens/audit_log_screen.dart';
import '../../features/owner/dashboard/screens/aggregated_dashboard_screen.dart';
import '../../features/owner/guests/screens/guest_list_screen.dart';
import '../../features/owner/guests/screens/guest_detail_screen.dart';
import '../../features/owner/guests/screens/in_house_guests_screen.dart';
import '../../features/owner/other/screens/night_audit_screen.dart';
import '../../features/owner/operations/screens/room_status_week_screen.dart';
import 'package:shared_core/core/services/log_service.dart';
import 'package:shared_core/core/widgets/about_screen.dart';
import 'package:shared_core/core/widgets/policy_screen.dart';

final router = GoRouter(
  initialLocation: '/splash',
  observers: [LoggingNavigatorObserver()],
  redirect: (context, state) {
    final auth = context.read<AuthProvider>();
    final isAuth = auth.isAuthenticated;

    final isSplash = state.matchedLocation == '/splash';
    final isOnboarding = state.matchedLocation == '/onboarding';
    final isLoggingIn = state.matchedLocation == '/login';
    final isRoot = state.matchedLocation == '/';
    final isPublic = state.matchedLocation == '/about' || state.matchedLocation == '/policies';

    if (isSplash || isOnboarding || isPublic) return null;

    if (!isAuth && !isLoggingIn) return '/login';
    if (isAuth && (isLoggingIn || isRoot)) {
      if (auth.role == UserRole.staff) return '/staff/dashboard';
      if (auth.role == UserRole.owner) return '/shift-selection';
      return '/dashboard';
    }

    // Role-based route guards: prevent staff from accessing owner-only shell
    if (isAuth && auth.role == UserRole.staff) {
      if (state.matchedLocation == '/dashboard' ||
          state.matchedLocation == '/shift-selection' ||
          state.matchedLocation == '/owner/aggregated-dashboard') {
        return '/staff/dashboard';
      }
    }
    return null;
  },
  routes: [
    GoRoute(
      path: '/splash',
      builder: (context, state) => const SplashScreen(),
    ),
    GoRoute(
      path: '/onboarding',
      builder: (context, state) => const OnboardingScreen(),
    ),
    GoRoute(
      path: '/login',
      builder: (context, state) => const LoginScreen(),
    ),
    GoRoute(
      path: '/shift-selection',
      builder: (context, state) => const ShiftSelectionScreen(),
    ),
    GoRoute(
      path: '/dashboard',
      builder: (context, state) => const OwnerDashboardScreen(),
    ),
    GoRoute(
      path: '/pos',
      redirect: (context, state) => '/dashboard',
    ),
    // Group 8 (FA-338): the staff shell is the staff home. The old
    // counts dashboard is deleted; its housekeeping count called a
    // doubled '/staff/staff/housekeeping' path (FA-324).
    GoRoute(
      path: '/staff/dashboard',
      builder: (context, state) => const StaffShellScreen(),
    ),
    GoRoute(
      path: '/owner/notifications',
      builder: (context, state) => const OwnerNotificationsScreen(),
    ),

    // ── Guest Management ────────────────────────────────────
    GoRoute(
      path: '/owner/guests',
      builder: (context, state) => const GuestListScreen(),
    ),
    GoRoute(
      path: '/owner/guests/:id',
      builder: (context, state) {
        final id = int.tryParse(state.pathParameters['id'] ?? '0') ?? 0;
        return GuestDetailScreen(guestId: id);
      },
    ),
    GoRoute(
      path: '/owner/guests/in-house',
      builder: (context, state) => const InHouseGuestsScreen(),
    ),
    GoRoute(
      path: '/owner/night-audit',
      builder: (context, state) => const NightAuditScreen(),
    ),
    GoRoute(
      path: '/owner/room-status-week',
      builder: (context, state) => const RoomStatusWeekScreen(),
    ),
    // B4: audit log (owner + staff holding audit.view; server enforces).
    GoRoute(
      path: '/owner/audit-logs',
      builder: (context, state) => const AuditLogScreen(),
    ),
    // B3: aggregated cross-property dashboard (owner + Property Manager;
    // staff are redirected above, server enforces for everyone else).
    GoRoute(
      path: '/owner/aggregated-dashboard',
      builder: (context, state) => const AggregatedDashboardScreen(),
    ),
    GoRoute(
      path: '/about',
      builder: (context, state) => const AboutScreen(),
    ),
    GoRoute(
      path: '/policies',
      builder: (context, state) => PolicyScreen(
        initialSlug: state.uri.queryParameters['slug'],
      ),
    ),
  ],
);
