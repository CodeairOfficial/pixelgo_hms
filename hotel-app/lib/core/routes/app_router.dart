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
import '../../features/guest/screens/guest_search_screen.dart';
import '../../features/guest/screens/hotel_detail_screen.dart';
import '../../features/guest/screens/booking_request_screen.dart';
import '../../features/guest/screens/guest_bookings_screen.dart';
import '../../features/guest/screens/payment_screen.dart';
import '../../features/guest/screens/resort_packages_screen.dart';
import '../../features/guest/screens/resort_checkout_screen.dart';
import '../../features/guest/screens/guest_loyalty_screen.dart';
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
      builder: (context, state) => const Scaffold(
          body: Center(child: Text('Owner POS is now accessible via Restaurant Module in app.'))),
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
    GoRoute(
      path: '/guest/search',
      builder: (context, state) => const GuestSearchScreen(),
    ),
    GoRoute(
      path: '/guest/hotel/:id',
      builder: (context, state) {
        final id = int.tryParse(state.pathParameters['id'] ?? '0') ?? 0;
        final q = state.uri.queryParameters;
        return HotelDetailScreen(
          hotelId: id,
          checkIn: q['check_in'],
          checkOut: q['checkout'],
          adults: int.tryParse(q['adults'] ?? ''),
          children: int.tryParse(q['children'] ?? ''),
          rooms: int.tryParse(q['rooms'] ?? ''),
        );
      },
    ),
    GoRoute(
      path: '/guest/booking-request',
      builder: (context, state) {
        final q = state.uri.queryParameters;
        return BookingRequestScreen(
          ownerId: int.tryParse(q['owner_id'] ?? '0') ?? 0,
          roomTypeId: int.tryParse(q['room_type_id'] ?? '0') ?? 0,
          roomTypeName: q['room_type_name'] ?? 'Room',
          fare: num.tryParse(q['fare'] ?? '0') ?? 0,
          maxAdult: int.tryParse(q['max_adult'] ?? '2') ?? 2,
          maxChild: int.tryParse(q['max_child'] ?? '0') ?? 0,
          initialCheckIn: q['check_in'],
          initialCheckOut: q['checkout'],
          initialAdults: int.tryParse(q['adults'] ?? '2') ?? 2,
          initialChildren: int.tryParse(q['children'] ?? '0') ?? 0,
          initialRooms: int.tryParse(q['rooms'] ?? '1') ?? 1,
        );
      },
    ),
    GoRoute(
      path: '/guest/bookings',
      builder: (context, state) => const GuestBookingsScreen(),
    ),
    GoRoute(
      path: '/guest/payment/:bookingId',
      builder: (context, state) {
        final id = int.tryParse(state.pathParameters['bookingId'] ?? '0') ?? 0;
        return PaymentScreen(bookingId: id);
      },
    ),
    GoRoute(
      path: '/guest/resorts',
      builder: (context, state) => const ResortPackagesScreen(),
    ),
    GoRoute(
      path: '/guest/resorts/:ownerId',
      builder: (context, state) {
        final id = int.tryParse(state.pathParameters['ownerId'] ?? '0') ?? 0;
        return ResortPackagesScreen(
          ownerId: id,
          resortName: state.uri.queryParameters['name'],
        );
      },
    ),
    GoRoute(
      path: '/guest/resort-checkout',
      builder: (context, state) {
        final extra = state.extra as Map<String, dynamic>?;
        return ResortCheckoutScreen(
          ownerId: extra?['ownerId'] as int? ?? 0,
          package: extra?['package'] as Map<String, dynamic>? ?? {},
          activities: extra?['activities'] as List<dynamic>? ?? [],
        );
      },
    ),
    GoRoute(
      path: '/guest/loyalty',
      builder: (context, state) => const GuestLoyaltyScreen(),
    ),
    // Staff Routes
    GoRoute(
      path: '/staff/dashboard',
      builder: (context, state) => const StaffDashboardScreen(),
    ),
  ],
);
