import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';

// Core
import 'package:hotel_app/core/widgets/main_wrapper.dart';

// Auth
import 'package:hotel_app/features/auth/presentation/login_screen.dart';
import 'package:hotel_app/features/auth/presentation/forgot_password_screen.dart';
import 'package:hotel_app/features/auth/presentation/verify_code_screen.dart';
import 'package:hotel_app/features/auth/presentation/reset_password_screen.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/features/auth/domain/entities/user.dart';

// Dashboard
import 'package:hotel_app/features/dashboard/presentation/dashboard_screen.dart';

// Bookings
import 'package:hotel_app/features/bookings/presentation/booking_create_screen.dart';
import 'package:hotel_app/features/bookings/presentation/booking_manage_screen.dart';
import 'package:hotel_app/features/bookings/presentation/bookings_screen.dart';
import 'package:hotel_app/features/bookings/presentation/booking_screens.dart';

// Rooms
import 'package:hotel_app/features/rooms/presentation/screens/room_list_screen.dart';
import 'package:hotel_app/features/rooms/presentation/screens/room_type_list_screen.dart';
import 'package:hotel_app/features/rooms/presentation/screens/room_form_screen.dart';
import 'package:hotel_app/features/rooms/presentation/screens/room_type_form_screen.dart';
import 'package:hotel_app/features/rooms/domain/entities/room.dart';
import 'package:hotel_app/features/rooms/domain/entities/room_type.dart';

// HRM
import 'package:hotel_app/features/hrm/presentation/screens/attendance_screen.dart';
import 'package:hotel_app/features/hrm/presentation/screens/hrm_screens.dart';
import 'package:hotel_app/features/staff/presentation/screens/staff_list_screen.dart';
import 'package:hotel_app/features/staff/presentation/screens/roles_screen.dart';

// Website
import 'package:hotel_app/features/website/presentation/screens/website_screens.dart';
import 'package:hotel_app/features/website/presentation/screens/website_settings_screen.dart';
import 'package:hotel_app/features/website/presentation/screens/website_page_form_screen.dart';

// Hotel
import 'package:hotel_app/features/hotels/presentation/screens/hotels_screen.dart';
import 'package:hotel_app/features/hotels/presentation/screens/extra_services_screen.dart';
import 'package:hotel_app/features/hotels/presentation/screens/hotel_screens.dart';

// Parking
import 'package:hotel_app/features/parking/presentation/screens/parking_vehicle_list_screen.dart';
import 'package:hotel_app/features/parking/presentation/screens/parking_screens.dart';

// Operations
import 'package:hotel_app/features/operations/presentation/screens/housekeeping_screen.dart';
import 'package:hotel_app/features/operations/presentation/screens/operations_screens.dart';

// Restaurant
import 'package:hotel_app/features/restaurant/presentation/screens/restaurant_order_list_screen.dart';
import 'package:hotel_app/features/restaurant/presentation/screens/restaurant_order_create_screen.dart';
import 'package:hotel_app/features/restaurant/presentation/screens/menu_screen.dart';
import 'package:hotel_app/features/restaurant/presentation/screens/restaurant_item_list_screen.dart';
import 'package:hotel_app/features/restaurant/presentation/screens/restaurant_item_form_screen.dart';
import 'package:hotel_app/features/restaurant/presentation/screens/restaurant_screens.dart';

// Reports
import 'package:hotel_app/features/reports/presentation/screens/report_screens.dart';

// Analytics & Integrations
import 'package:hotel_app/features/analytics/presentation/screens/analytics_screens.dart';

// Other
import 'package:hotel_app/features/other/presentation/screens/other_screens.dart';
import 'package:hotel_app/features/other/presentation/screens/kyc_management_screen.dart';

// Profile
import 'package:hotel_app/features/profile/presentation/screens/profile_screen.dart';
import 'package:hotel_app/features/profile/presentation/screens/edit_profile_screen.dart';
import 'package:hotel_app/features/profile/presentation/screens/change_password_screen.dart';
import 'package:hotel_app/features/profile/presentation/screens/settings_screen.dart';

// Pricing
import 'package:hotel_app/features/pricing/presentation/screens/pricing_screen.dart';
import 'package:hotel_app/features/pricing/presentation/screens/pricing_rule_form_screen.dart';

// Documentation
import 'package:hotel_app/features/documentation/presentation/screens/documentation_screen.dart';

// Widgets still needed for a few edge cases
import 'package:hotel_app/core/widgets/dynamic_form_screen.dart';
import 'package:hotel_app/core/widgets/crud_list_screen.dart';

final _rootNavigatorKey = GlobalKey<NavigatorState>();
final _shellNavigatorKey = GlobalKey<NavigatorState>();

final goRouterProvider = Provider<GoRouter>((ref) {
  final authState = ref.watch(authProvider);
  
  return GoRouter(
    navigatorKey: _rootNavigatorKey,
    initialLocation: '/dashboard',
    redirect: (context, state) {
      if (authState.isLoading) return null;
      final isLoggedIn = authState.value != null;
      final isLoggingIn = state.uri.path == '/login' || 
                          state.uri.path == '/forgot-password' || 
                          state.uri.path == '/verify-code' || 
                          state.uri.path == '/reset-password';
      
      if (!isLoggedIn && !isLoggingIn) return '/login';
      if (isLoggedIn && isLoggingIn) return '/dashboard';
      return null;
    },
    routes: [
      GoRoute(path: '/login', builder: (context, state) => const LoginScreen()),
      GoRoute(path: '/forgot-password', builder: (context, state) => const ForgotPasswordScreen()),
      GoRoute(path: '/verify-code', builder: (context, state) => VerifyCodeScreen(email: state.extra as String)),
      GoRoute(path: '/reset-password', builder: (context, state) {
        final args = state.extra as Map<String, dynamic>;
        return ResetPasswordScreen(email: args['email'], code: args['code']);
      }),
      ShellRoute(
        navigatorKey: _shellNavigatorKey,
        builder: (context, state, child) => MainWrapper(child: child),
        routes: [
          // ═══════════════════════════════════════
          // DASHBOARD
          // ═══════════════════════════════════════
          GoRoute(path: '/dashboard', builder: (context, state) => const DashboardScreen()),

          // ═══════════════════════════════════════
          // BOOKINGS (12 dedicated screens)
          // ═══════════════════════════════════════
          GoRoute(path: '/bookings/create', builder: (context, state) => const BookingCreateScreen()),
          GoRoute(path: '/bookings/active', builder: (context, state) => const BookingsScreen()),
          GoRoute(path: '/bookings/manage', builder: (context, state) => const BookingManageScreen()),
          GoRoute(path: '/bookings/all', builder: (context, state) => const AllBookingsScreen()),
          GoRoute(path: '/bookings/requests', builder: (context, state) => const BookingRequestsScreen()),
          GoRoute(path: '/bookings/todays-booked', builder: (context, state) => const TodaysBookedScreen()),
          GoRoute(path: '/bookings/todays-checkin', builder: (context, state) => const TodaysCheckinScreen()),
          GoRoute(path: '/bookings/todays-checkout', builder: (context, state) => const TodaysCheckoutScreen()),
          GoRoute(path: '/bookings/pending-checkin', builder: (context, state) => const PendingCheckinsScreen()),
          GoRoute(path: '/bookings/delayed', builder: (context, state) => const DelayedCheckoutsScreen()),
          GoRoute(path: '/bookings/upcoming', builder: (context, state) => const UpcomingBookingsScreen()),
          GoRoute(path: '/bookings/late-checkouts', builder: (context, state) => const LateCheckoutsScreen()),
          GoRoute(path: '/bookings/waivers', builder: (context, state) => const BookingWaiversScreen()),
          GoRoute(path: '/bookings/cancelled', builder: (context, state) => const CancelledBookingsScreen()),
          GoRoute(path: '/bookings/checked-out', builder: (context, state) => const CheckedOutBookingsScreen()),
          GoRoute(path: '/bookings/history', builder: (context, state) => const AllBookingsScreen()),
          GoRoute(path: '/bookings/refundable', builder: (context, state) => const AllBookingsScreen()),
          GoRoute(path: '/bookings/canceled', builder: (context, state) => const CancelledBookingsScreen()),
          GoRoute(path: '/bookings/add-service', builder: (context, state) => const DynamicFormScreen(title: 'Add Service', resourcePath: 'bookings/services')),

          // Acknowledgement routes (alias to booking sub-screens)
          GoRoute(path: '/ack/requests', builder: (context, state) => const BookingRequestsScreen()),
          GoRoute(path: '/ack/todays-booked', builder: (context, state) => const TodaysBookedScreen()),
          GoRoute(path: '/ack/todays-checkin', builder: (context, state) => const TodaysCheckinScreen()),
          GoRoute(path: '/ack/pending', builder: (context, state) => const PendingCheckinsScreen()),
          GoRoute(path: '/ack/todays-checkout', builder: (context, state) => const TodaysCheckoutScreen()),
          GoRoute(path: '/ack/delayed', builder: (context, state) => const DelayedCheckoutsScreen()),
          GoRoute(path: '/ack/upcoming-checkin', builder: (context, state) => const UpcomingBookingsScreen()),
          GoRoute(path: '/ack/upcoming-checkout', builder: (context, state) => const UpcomingBookingsScreen()),

          // ═══════════════════════════════════════
          // ROOMS (dedicated)
          // ═══════════════════════════════════════
          GoRoute(
            path: '/rooms', 
            builder: (context, state) => const RoomListScreen(),
            routes: [
              GoRoute(path: 'add', builder: (context, state) => const RoomFormScreen()),
              GoRoute(path: ':id/edit', builder: (context, state) => RoomFormScreen(room: state.extra as Room?)),
            ],
          ),
          GoRoute(
            path: '/room-types', 
            builder: (context, state) => const RoomTypeListScreen(),
            routes: [
              GoRoute(path: 'add', builder: (context, state) => const RoomTypeFormScreen()),
              GoRoute(path: ':id/edit', builder: (context, state) => RoomTypeFormScreen(roomType: state.extra as RoomType?)),
            ],
          ),
          GoRoute(path: '/amenities', builder: (context, state) => const AmenitiesScreen()),
          GoRoute(path: '/facilities', builder: (context, state) => const ComplementsScreen()),
          GoRoute(path: '/services', builder: (context, state) => const ExtraServicesScreen()),

          // ═══════════════════════════════════════
          // HRM (7 dedicated + 2 existing)
          // ═══════════════════════════════════════
          GoRoute(path: '/hrm/attendance', builder: (context, state) => const AttendanceScreen()),
          GoRoute(path: '/hrm/staff', builder: (context, state) => const StaffListScreen()),
          GoRoute(path: '/hrm/roles', builder: (context, state) => const RolesScreen()),
          GoRoute(path: '/hrm/departments', builder: (context, state) => const HrmDepartmentsScreen()),
          GoRoute(path: '/hrm/positions', builder: (context, state) => const HrmPositionsScreen()),
          GoRoute(path: '/hrm/payroll', builder: (context, state) => const HrmPayrollScreen()),
          GoRoute(path: '/hrm/leave-types', builder: (context, state) => const HrmLeaveTypesScreen()),
          GoRoute(path: '/hrm/leave-requests', builder: (context, state) => const HrmLeaveRequestsScreen()),
          GoRoute(path: '/hrm/holidays', builder: (context, state) => const HrmHolidaysScreen()),
          GoRoute(path: '/hrm/roster', builder: (context, state) => const HrmRosterScreen()),

          // ═══════════════════════════════════════
          // WEBSITE BUILDER (6 dedicated)
          // ═══════════════════════════════════════
          GoRoute(path: '/website/dashboard', builder: (context, state) => const WebsiteFeaturesScreen()),
          GoRoute(path: '/website/settings', builder: (context, state) => const WebsiteSettingsScreen()),
          GoRoute(
            path: '/website/pages',
            builder: (context, state) => const CrudListScreen(
              title: 'Pages', apiPath: 'owner/website/pages', itemLabel: 'Page',
              columns: [CrudColumn(key: 'title', label: 'Title'), CrudColumn(key: 'slug', label: 'Slug'), CrudColumn(key: 'status', label: 'Status')],
              nameKey: 'title', formFields: [],
            ),
            routes: [
              GoRoute(path: 'create', builder: (context, state) => const WebsitePageFormScreen()),
              GoRoute(path: ':id', builder: (context, state) => WebsitePageFormScreen(id: state.pathParameters['id'], initialData: state.extra as Map<String, dynamic>?)),
            ],
          ),
          GoRoute(path: '/website/features', builder: (context, state) => const WebsiteFeaturesScreen()),
          GoRoute(path: '/website/testimonials', builder: (context, state) => const WebsiteTestimonialsScreen()),
          GoRoute(path: '/website/sliders', builder: (context, state) => const WebsiteSlidersScreen()),
          GoRoute(path: '/website/faqs', builder: (context, state) => const WebsiteFaqsScreen()),
          GoRoute(path: '/website/brands', builder: (context, state) => const WebsiteBrandsScreen()),

          // ═══════════════════════════════════════
          // MANAGE HOTEL (3 dedicated + existing)
          // ═══════════════════════════════════════
          GoRoute(path: '/hotel/settings', builder: (context, state) => const HotelSettingsScreen()),
          GoRoute(path: '/hotel/payment-systems', builder: (context, state) => const PaymentSystemsScreen()),
          GoRoute(path: '/hotel/domains', builder: (context, state) => const CustomDomainsScreen()),
          GoRoute(path: '/hotels', builder: (context, state) => const HotelsScreen()),

          // ═══════════════════════════════════════
          // CAR PARKING (3 dedicated + existing)
          // ═══════════════════════════════════════
          GoRoute(path: '/parking/zones', builder: (context, state) => const ParkingZonesScreen()),
          GoRoute(path: '/parking/slots', builder: (context, state) => const ParkingSlotsScreen()),
          GoRoute(path: '/parking/vehicles', builder: (context, state) => const ParkingVehicleListScreen()),
          GoRoute(path: '/parking/history', builder: (context, state) => const ParkingHistoryScreen()),

          // ═══════════════════════════════════════
          // OPERATIONS (6 dedicated + existing)
          // ═══════════════════════════════════════
          GoRoute(path: '/operations/housekeeping', builder: (context, state) => const HousekeepingScreen()),
          GoRoute(path: '/operations/housekeeping/products', builder: (context, state) => const HousekeepingProductsScreen()),
          GoRoute(path: '/operations/housekeeping/checklist', builder: (context, state) => const HousekeepingChecklistScreen()),
          GoRoute(path: '/operations/housekeeping/laundry', builder: (context, state) => const HousekeepingLaundryScreen()),
          GoRoute(path: '/operations/housekeeping/qr', builder: (context, state) => const HousekeepingQrCodesScreen()),
          GoRoute(path: '/operations/cleaning', builder: (context, state) => const CleaningScreen()),
          GoRoute(path: '/operations/maintenance', builder: (context, state) => const MaintenanceScreen()),

          // ═══════════════════════════════════════
          // RESTAURANT (27 dedicated + existing)
          // ═══════════════════════════════════════
          GoRoute(
            path: '/restaurant/orders', 
            builder: (context, state) => const RestaurantOrderListScreen(),
            routes: [
              GoRoute(path: 'create', builder: (context, state) => const RestaurantOrderCreateScreen()),
            ],
          ),
          GoRoute(path: '/restaurant/menu', builder: (context, state) => const MenuScreen()),
          GoRoute(
            path: '/restaurant/items', 
            builder: (context, state) => const RestaurantItemListScreen(),
            routes: [
              GoRoute(path: 'create', builder: (context, state) => const RestaurantItemFormScreen()),
              GoRoute(path: ':id', builder: (context, state) => RestaurantItemFormScreen(id: state.pathParameters['id'], initialData: state.extra as Map<String, dynamic>?)),
            ],
          ),
          GoRoute(path: '/restaurant/categories', builder: (context, state) => const RestaurantCategoriesScreen()),
          GoRoute(path: '/restaurant/areas', builder: (context, state) => const RestaurantAreasScreen()),
          GoRoute(path: '/restaurant/groups', builder: (context, state) => const RestaurantGroupsScreen()),
          GoRoute(path: '/restaurant/tables', builder: (context, state) => const RestaurantTablesScreen()),
          GoRoute(path: '/restaurant/variants', builder: (context, state) => const RestaurantVariantsScreen()),
          GoRoute(path: '/restaurant/suppliers', builder: (context, state) => const RestaurantSuppliersScreen()),
          GoRoute(path: '/restaurant/settings', builder: (context, state) => const RestaurantSettingsScreen()),
          GoRoute(path: '/restaurant/inventory-items', builder: (context, state) => const RestaurantInventoryItemsScreen()),
          GoRoute(path: '/restaurant/inventory-alerts', builder: (context, state) => const RestaurantInventoryAlertsScreen()),
          GoRoute(path: '/restaurant/inventory-movements', builder: (context, state) => const RestaurantInventoryMovementsScreen()),
          GoRoute(path: '/restaurant/purchases', builder: (context, state) => const RestaurantPurchasesScreen()),
          GoRoute(path: '/restaurant/waste', builder: (context, state) => const RestaurantWasteLogScreen()),
          GoRoute(path: '/restaurant/damage', builder: (context, state) => const RestaurantDamageLogScreen()),
          GoRoute(path: '/restaurant/return', builder: (context, state) => const RestaurantReturnLogScreen()),
          GoRoute(path: '/restaurant/kitchen', builder: (context, state) => const RestaurantKitchenScreen()),
          GoRoute(path: '/restaurant/live', builder: (context, state) => const RestaurantLiveOrdersScreen()),
          GoRoute(path: '/restaurant/pos', builder: (context, state) => const RestaurantPosScreen()),
          // Restaurant Reports (9 screens)
          GoRoute(path: '/restaurant/reports/daily', builder: (context, state) => const RestaurantDailySalesScreen()),
          GoRoute(path: '/restaurant/reports/types', builder: (context, state) => const RestaurantOrderTypeSummaryScreen()),
          GoRoute(path: '/restaurant/reports/top', builder: (context, state) => const RestaurantTopItemsScreen()),
          GoRoute(path: '/restaurant/reports/consumption', builder: (context, state) => const RestaurantConsumptionScreen()),
          GoRoute(path: '/restaurant/reports/stock', builder: (context, state) => const RestaurantStockOnHandScreen()),
          GoRoute(path: '/restaurant/reports/movement', builder: (context, state) => const RestaurantMovementReportScreen()),
          GoRoute(path: '/restaurant/reports/cogs', builder: (context, state) => const RestaurantCogsScreen()),
          GoRoute(path: '/restaurant/reports/purchases', builder: (context, state) => const RestaurantPurchasesSummaryScreen()),
          GoRoute(path: '/restaurant/reports/guest-payments', builder: (context, state) => const RestaurantGuestPaymentsScreen()),

          // ═══════════════════════════════════════
          // REPORTS (11 dedicated)
          // ═══════════════════════════════════════
          GoRoute(path: '/reports/bookings', builder: (context, state) => const ReportBookingsScreen()),
          GoRoute(path: '/reports/actions', builder: (context, state) => const ReportBookingActionsScreen()),
          GoRoute(path: '/reports/transactions', builder: (context, state) => const ReportTransactionsScreen()),
          GoRoute(path: '/reports/received', builder: (context, state) => const ReportReceivedPaymentsScreen()),
          GoRoute(path: '/reports/returned', builder: (context, state) => const ReportReturnedPaymentsScreen()),
          GoRoute(path: '/reports/late', builder: (context, state) => const ReportLateCheckoutsScreen()),
          GoRoute(path: '/reports/waived', builder: (context, state) => const ReportWaivedAmountsScreen()),
          GoRoute(path: '/reports/loyalty', builder: (context, state) => const ReportLoyaltyTrackingScreen()),
          GoRoute(path: '/reports/email-details', builder: (context, state) => const ReportEmailDetailsScreen()),
          GoRoute(path: '/reports/aggregated', builder: (context, state) => const ReportAggregatedScreen()),
          GoRoute(path: '/reports/comparison', builder: (context, state) => const ReportHotelComparisonScreen()),

          // ═══════════════════════════════════════
          // ANALYTICS (2 dedicated)
          // ═══════════════════════════════════════
          GoRoute(path: '/analytics/financial', builder: (context, state) => const FinancialReportsScreen()),
          GoRoute(path: '/analytics/guests', builder: (context, state) => const GuestAnalyticsScreen()),

          // ═══════════════════════════════════════
          // INTEGRATIONS (4 dedicated)
          // ═══════════════════════════════════════
          GoRoute(path: '/integrations/maps', builder: (context, state) => const IntegrationMapsScreen()),
          GoRoute(path: '/integrations/weather', builder: (context, state) => const IntegrationWeatherScreen()),
          GoRoute(path: '/integrations/whatsapp', builder: (context, state) => const IntegrationWhatsAppScreen()),
          GoRoute(path: '/integrations/reviews', builder: (context, state) => const IntegrationReviewsScreen()),

          // ═══════════════════════════════════════
          // OTHER (9 dedicated)
          // ═══════════════════════════════════════
          GoRoute(path: '/other/tickets', builder: (context, state) => const SupportTicketsScreen()),
          GoRoute(path: '/other/subscription', builder: (context, state) => const CrudListScreen(
            title: 'Subscription', apiPath: 'owner/subscription', itemLabel: 'Plan',
            canAdd: false, canDelete: false, canEdit: false,
            columns: [CrudColumn(key: 'name', label: 'Plan'), CrudColumn(key: 'price', label: 'Price'), CrudColumn(key: 'status', label: 'Status')],
            nameKey: 'name', formFields: [],
          )),
          GoRoute(path: '/other/withdraw', builder: (context, state) => const CrudListScreen(
            title: 'Withdraw', apiPath: 'owner/withdraw', itemLabel: 'Request',
            columns: [CrudColumn(key: 'amount', label: 'Amount'), CrudColumn(key: 'method', label: 'Method'), CrudColumn(key: 'status', label: 'Status')],
            nameKey: 'amount', formFields: [
              CrudField(key: 'amount', label: 'Amount', type: CrudFieldType.number, required: true),
              CrudField(key: 'method', label: 'Method', required: true),
            ],
          )),
          GoRoute(path: '/other/kyc', builder: (context, state) => const KycManagementScreen()),
          GoRoute(path: '/other/changelogs', builder: (context, state) => const ActivityLogScreen()),
          GoRoute(path: '/other/permissions', builder: (context, state) => const CrudListScreen(
            title: 'Permissions', apiPath: 'owner/permissions', itemLabel: 'Permission',
            columns: [CrudColumn(key: 'name', label: 'Permission'), CrudColumn(key: 'group', label: 'Group')],
            formFields: [], canAdd: false, canDelete: false, canEdit: false,
          )),
          GoRoute(path: '/other/2fa', builder: (context, state) => const DynamicFormScreen(title: '2FA Settings', resourcePath: 'security/2fa')),
          GoRoute(path: '/other/deposit', builder: (context, state) => const CrudListScreen(
            title: 'Deposit History', apiPath: 'owner/payments/deposit', itemLabel: 'Deposit',
            canAdd: false, canDelete: false, canEdit: false,
            columns: [CrudColumn(key: 'amount', label: 'Amount'), CrudColumn(key: 'method', label: 'Method'), CrudColumn(key: 'date', label: 'Date'), CrudColumn(key: 'status', label: 'Status')],
            nameKey: 'amount', formFields: [],
          )),
          GoRoute(path: '/other/themes', builder: (context, state) => const CrudListScreen(
            title: 'Themes', apiPath: 'owner/themes', itemLabel: 'Theme',
            canAdd: false, canDelete: false,
            columns: [CrudColumn(key: 'name', label: 'Theme'), CrudColumn(key: 'status', label: 'Status')],
            formFields: [CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, options: [CrudOption(value: '1', label: 'Active'), CrudOption(value: '0', label: 'Inactive')])],
          )),
          
          // Guests
          GoRoute(path: '/guests', builder: (context, state) => const GuestsScreen()),
          GoRoute(path: '/users', builder: (context, state) => const RegisteredUsersScreen()),
          GoRoute(path: '/coupons', builder: (context, state) => const CouponsScreen()),

          // Notifications
          GoRoute(path: '/notifications', builder: (context, state) => const NotificationsScreen()),
          GoRoute(path: '/activity-log', builder: (context, state) => const ActivityLogScreen()),

          // Charts
          GoRoute(path: '/charts/bookings', builder: (context, state) => const ReportBookingsScreen()),
          GoRoute(path: '/charts/payments', builder: (context, state) => const ReportReceivedPaymentsScreen()),

          // Documentation
          GoRoute(path: '/documentation', builder: (context, state) => const DocumentationScreen()),

          // ═══════════════════════════════════════
          // PROFILE
          // ═══════════════════════════════════════
          GoRoute(
            path: '/profile', 
            builder: (context, state) => const ProfileScreen(),
            routes: [
              GoRoute(path: 'edit', builder: (context, state) => EditProfileScreen(user: state.extra as User)),
              GoRoute(path: 'change-password', builder: (context, state) => const ChangePasswordScreen()),
              GoRoute(path: 'settings', builder: (context, state) => const SettingsScreen()),
            ],
          ),

          // ═══════════════════════════════════════
          // PRICING
          // ═══════════════════════════════════════
          GoRoute(
            path: '/pricing', 
            builder: (context, state) => const PricingScreen(),
            routes: [
              GoRoute(path: 'create', builder: (context, state) => PricingRuleFormScreen(type: state.extra as String? ?? 'seasonal')),
            ],
          ),
          GoRoute(path: '/pricing/discounts', builder: (context, state) => const CouponsScreen()),
          GoRoute(path: '/pricing/corporate', builder: (context, state) => const CrudListScreen(
            title: 'Corporate Rates', apiPath: 'owner/pricing/corporate', itemLabel: 'Rate',
            columns: [CrudColumn(key: 'company', label: 'Company'), CrudColumn(key: 'discount', label: 'Discount %'), CrudColumn(key: 'status', label: 'Status')],
            formFields: [
              CrudField(key: 'company', label: 'Company Name', required: true),
              CrudField(key: 'discount', label: 'Discount %', type: CrudFieldType.number, required: true),
              CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [CrudOption(value: '1', label: 'Active'), CrudOption(value: '0', label: 'Inactive')]),
            ],
          )),
          GoRoute(path: '/pricing/logs', builder: (context, state) => const CrudListScreen(
            title: 'Pricing Logs', apiPath: 'owner/pricing/logs', itemLabel: 'Log',
            canAdd: false, canDelete: false, canEdit: false,
            columns: [CrudColumn(key: 'action', label: 'Action'), CrudColumn(key: 'room_type', label: 'Room Type'), CrudColumn(key: 'old_price', label: 'Old'), CrudColumn(key: 'new_price', label: 'New'), CrudColumn(key: 'date', label: 'Date')],
            nameKey: 'action', formFields: [],
          )),

          // Settings
          GoRoute(path: '/settings/general', builder: (context, state) => const HotelSettingsScreen()),
          GoRoute(path: '/settings/integrations', builder: (context, state) => const IntegrationMapsScreen()),
        ],
      ),
    ],
  );
});