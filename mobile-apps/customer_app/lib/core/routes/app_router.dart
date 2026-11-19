import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import '../../features/auth/providers/auth_provider.dart';
import '../../features/auth/screens/login_screen.dart';
import '../../features/auth/screens/register_screen.dart';
import '../../features/auth/screens/forgot_password_screen.dart';
import '../../features/auth/screens/verification_screen.dart';
import '../../features/guest/screens/booking_confirmation_screen.dart';
import '../../features/guest/screens/discovery/map_view_screen.dart';
import '../../features/guest/screens/offer_screen.dart';
import '../../features/guest/screens/guest_main_navigation.dart';
import '../../features/guest/screens/guest_search_screen.dart';
import '../../features/guest/screens/booking_request_screen.dart';
import '../../features/guest/screens/demo_request_screen.dart';
import '../../features/guest/screens/guest_bookings_screen.dart';
import '../../features/guest/screens/payment_screen.dart';
import '../../features/guest/screens/resort_browse_screen.dart';
import '../../features/guest/screens/resort_packages_screen.dart';
import '../../features/guest/screens/resort_checkout_screen.dart';
import '../../features/guest/screens/guest_loyalty_screen.dart';
import '../../features/guest/screens/guest_notifications_screen.dart';
import '../../features/guest/screens/guest_profile_screen.dart';
import '../../features/guest/screens/discovery/location_picker_screen.dart';
import '../../features/guest/screens/discovery/vendor_detail_screen.dart';
import '../../features/guest/screens/discovery/outlet_detail_screen.dart';
import '../../features/guest/screens/booking/lookup_booking_screen.dart';
import '../../features/guest/screens/stay/my_stay_screen.dart';
import '../../features/guest/screens/booking_options_screen.dart';
import '../../features/guest/screens/order_options_screen.dart';
import '../../features/guest/screens/change_password_screen.dart';
import '../../features/guest/screens/support_tickets_screen.dart';
import '../../features/guest/screens/guest_orders_screen.dart';
import '../../features/guest/screens/digital_key_screen.dart';
import '../../features/auth/screens/animated_splash_screen.dart';
import 'package:shared_core/core/widgets/about_screen.dart';
import 'package:shared_core/core/widgets/policy_screen.dart';

final router = GoRouter(
  initialLocation: '/splash',
  redirect: (context, state) {
    final auth = context.read<AuthProvider>();
    final isAuth = auth.isAuthenticated;
    final loc = state.matchedLocation;

    if (loc == '/splash') return null;
    if (loc == '/about' || loc == '/policies') return null;

    final isAuthPage = loc == '/login' || loc == '/register' || loc == '/forgot-password';
    final isGuestOk = loc.startsWith('/discover') ||
        loc.startsWith('/guest') ||
        loc.startsWith('/offer');
    final isVerifyPage = loc == '/verify';

    // Verification flow: a signed-in guest who still needs profile/email/
    // SMS verification is sent to /verify before any /guest page, because
    // the backend blocks every authed call until verification is done.
    // Discovery stays public: browsing never forces verification.
    if (isAuth && auth.needsVerification && !isVerifyPage && loc.startsWith('/guest')) {
      return '/verify';
    }
    if (isAuth && !auth.needsVerification && isVerifyPage) {
      return '/guest/dashboard';
    }
    if (!isAuth && isVerifyPage) {
      return '/login';
    }

    // Allow guest pages without auth
    if (isGuestOk) return null;

    // Auth pages redirect to discover if already logged in
    if (isAuth && isAuthPage) return '/discover';

    // Protected pages require login
    if (!isAuth && !isAuthPage) return '/login';

    return null;
  },
  routes: [
    // ── Discovery Flow (NO LOGIN REQUIRED) ────────────────
    GoRoute(
      path: '/discover',
      builder: (context, state) => const GuestMainNavigation(initialIndex: 0),
    ),
    GoRoute(
      path: '/discover/location',
      builder: (context, state) => const LocationPickerScreen(),
    ),
    GoRoute(
      path: '/discover/vendor/:slug',
      builder: (context, state) {
        final slug = state.pathParameters['slug'] ?? '';
        return VendorDetailScreen(slug: slug);
      },
    ),
    GoRoute(
      path: '/discover/outlet/:id',
      builder: (context, state) {
        final id = int.tryParse(state.pathParameters['id'] ?? '0') ?? 0;
        return OutletDetailScreen(outletId: id);
      },
    ),
    // A6: map view with prices on pins (pixelgo://property deep links
    // land on /discover/outlet/:id; the map is the visual companion).
    GoRoute(
      path: '/discover/map',
      builder: (context, state) {
        final q = state.uri.queryParameters;
        return MapViewScreen(
          city: q['city'] ?? '',
          checkIn: q['check_in'] ?? '',
          checkOut: q['check_out'] ?? '',
          guests: int.tryParse(q['guests'] ?? '1') ?? 1,
        );
      },
    ),
    // A6: offer deep link — pixelgo://offer/<code>.
    GoRoute(
      path: '/offer/:code',
      builder: (context, state) {
        final code = state.pathParameters['code'] ?? '';
        return OfferScreen(code: code);
      },
    ),

    // ── Booking Lookup (NO LOGIN REQUIRED) ────────────────
    GoRoute(
      path: '/lookup-booking',
      builder: (context, state) => const LookupBookingScreen(),
    ),

    // ── Auth Pages ─────────────────────────────────────────
    GoRoute(
      path: '/login',
      builder: (context, state) => const LoginScreen(),
    ),
    GoRoute(
      path: '/forgot-password',
      builder: (context, state) => const ForgotPasswordScreen(),
    ),
    GoRoute(
      path: '/register',
      builder: (context, state) => const RegisterScreen(),
    ),
    GoRoute(
      path: '/verify',
      builder: (context, state) => const VerificationScreen(),
    ),

    // ── Guest Dashboard (AUTH REQUIRED) ────────────────────
    GoRoute(
      path: '/guest/dashboard',
      builder: (context, state) => const GuestMainNavigation(),
    ),
    GoRoute(
      path: '/guest/profile',
      builder: (context, state) => const GuestProfileScreen(),
    ),
    GoRoute(
      path: '/guest/search',
      builder: (context, state) => const GuestSearchScreen(),
    ),
    GoRoute(
      path: '/guest/hotel/:id',
      builder: (context, state) {
        // Outlets are the bookable unit: this route resolves an outlet id
        // to OutletDetailScreen (real room types + real booking request).
        // The old HotelDetailScreen was fake (hardcoded rooms, snackbar
        // "booking confirmed" with no booking created) and was deleted.
        final id = int.tryParse(state.pathParameters['id'] ?? '0') ?? 0;
        return OutletDetailScreen(outletId: id);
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
      path: '/guest/orders',
      builder: (context, state) => const GuestOrdersScreen(),
    ),
    // A1: dedicated confirmation screen with the real booking number.
    // Deep link: pixelgo://booking/<number>.
    GoRoute(
      path: '/guest/booking/:number',
      builder: (context, state) {
        final number = state.pathParameters['number'] ?? '';
        final extra = state.extra as Map<String, dynamic>?;
        return BookingConfirmationScreen(
          bookingNumber: number,
          summary: extra ?? {},
        );
      },
    ),
    GoRoute(
      path: '/guest/my-stay',
      builder: (context, state) => const MyStayScreen(),
    ),
    // S4-05/S4-06: "What to book" chooser — the entry point for the
    // banquet flow (venues -> booking -> confirm).
    GoRoute(
      path: '/guest/book',
      builder: (context, state) => const BookingOptionsScreen(),
    ),
    // S4-07: in-stay ordering (charge-to-room), opened from My Stay.
    GoRoute(
      path: '/guest/in-stay-order',
      builder: (context, state) => const OrderOptionsScreen(),
    ),
    // S4-09: digital room key for the active booking.
    GoRoute(
      path: '/guest/digital-key',
      builder: (context, state) => const DigitalKeyScreen(),
    ),
    // S4-39: account management — change password, support tickets.
    GoRoute(
      path: '/guest/change-password',
      builder: (context, state) => const ChangePasswordScreen(),
    ),
    GoRoute(
      path: '/guest/support',
      builder: (context, state) => const SupportTicketsScreen(),
    ),
    GoRoute(
      path: '/guest/payment/:bookingId',
      builder: (context, state) {
        final id = state.pathParameters['bookingId'] ?? '0';
        final extra = state.extra as Map<String, dynamic>?;
        return PaymentScreen(
          bookingId: id,
          bookingData: extra ?? const {},
        );
      },
    ),
    GoRoute(
      path: '/guest/resorts',
      builder: (context, state) => const ResortBrowseScreen(),
    ),
    GoRoute(
      path: '/guest/resorts/:ownerId',
      builder: (context, state) {
        final id = int.tryParse(state.pathParameters['ownerId'] ?? '0') ?? 0;
        return ResortPackagesScreen(
          ownerId: id,
          resortName: state.uri.queryParameters['name'] ?? 'Resort',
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
    GoRoute(
      path: '/guest/demo-request',
      builder: (context, state) => const DemoRequestScreen(),
    ),
    GoRoute(
      path: '/guest/notifications',
      builder: (context, state) => const GuestNotificationsScreen(),
    ),
    GoRoute(
      path: '/splash',
      builder: (context, state) => const AnimatedSplashScreen(),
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
