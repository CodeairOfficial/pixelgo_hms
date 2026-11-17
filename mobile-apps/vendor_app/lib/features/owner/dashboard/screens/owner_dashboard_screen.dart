import 'dart:ui';
import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/widgets/glass_container.dart';
import 'package:shared_core/core/theme/app_themes.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import 'package:shared_core/core/providers/scope_provider.dart';
import 'package:shared_core/shared/widgets/compact_scope_switcher.dart';
import '../../../auth/providers/auth_provider.dart';
import '../../providers/active_module_provider.dart';
import '../../providers/outlet_provider.dart';
import '../../widgets/login_as_banner.dart';
import '../../screens/owner_outlets_screen.dart';
import '../../loyalty/screens/owner_loyalty_screen.dart';
import '../widgets/vendor_kpi_summary_widget.dart';
import 'owner_notifications_screen.dart';
import '../../rooms/screens/owner_rooms_screen.dart';
import '../../pos/screens/restaurant_pos_screen.dart';
import '../../hrm/screens/hrm_screen.dart';
import '../../bookings/screens/owner_bookings_screen.dart';
import '../../bookings/screens/marketplace_inbox_screen.dart';
import '../../events/screens/event_venues_screen.dart';
import '../../events/screens/event_packages_screen.dart';
import '../../events/screens/event_bookings_screen.dart';
import '../../restaurant/screens/restaurant_areas_screen.dart';
import '../../restaurant/screens/restaurant_tables_screen.dart';
import '../../restaurant/screens/restaurant_categories_screen.dart';
import '../../restaurant/screens/restaurant_items_screen.dart';
import '../../restaurant/screens/restaurant_orders_screen.dart';
import '../../bar/screens/bar_items_screen.dart';
import '../../bar/screens/bar_orders_screen.dart';
import '../../bar/screens/bar_pos_screen.dart';
import '../../operations/screens/housekeeping_screen.dart';
import '../../operations/screens/laundry_screen.dart';
import '../../operations/screens/maintenance_screen.dart';
import '../../website/screens/website_dashboard_screen.dart';
import '../../website/screens/website_settings_screen.dart';
import '../../website/screens/website_pages_screen.dart';
import '../../website/screens/website_features_screen.dart';
import '../../website/screens/website_testimonials_screen.dart';
import '../../website/screens/website_sliders_screen.dart';
import '../../website/screens/website_faqs_screen.dart';
import '../../website/screens/website_brands_screen.dart';
import '../../hotel/screens/hotel_settings_screen.dart';
import '../../hotel/screens/payment_systems_screen.dart';
import '../../hotel/screens/room_types_screen.dart';
import '../../hotel/screens/hotels_screen.dart';
import '../../hotel/screens/premium_services_screen.dart';
import '../../hotel/screens/custom_domains_screen.dart';
import '../../hrm/screens/roles_screen.dart';
import '../../hrm/screens/departments_screen.dart';
import '../../hrm/screens/positions_screen.dart';
import '../../hrm/screens/attendance_screen.dart';
import '../../hrm/screens/payroll_screen.dart';
import '../../hrm/screens/leave_types_screen.dart';
import '../../hrm/screens/leave_requests_screen.dart';
import '../../hrm/screens/holidays_screen.dart';
import '../../hrm/screens/duty_roster_screen.dart';
import '../../parking/screens/parking_zones_screen.dart';
import '../../parking/screens/parking_slots_screen.dart';
import '../../parking/screens/parked_vehicles_screen.dart';
import '../../parking/screens/parking_history_screen.dart';
import '../../bookings/screens/book_room_screen.dart';
import '../../bookings/screens/add_service_screen.dart';
import '../../bookings/screens/refundable_bookings_screen.dart';
import '../../bookings/screens/delayed_checkout_screen.dart';
import '../../bookings/screens/booked_rooms_screen.dart';
import '../../restaurant/screens/restaurant_groups_screen.dart';
import '../../restaurant/screens/restaurant_variants_screen.dart';
import '../../restaurant/screens/restaurant_suppliers_screen.dart';
import '../../restaurant/screens/restaurant_inventory_items_screen.dart';
import '../../restaurant/screens/restaurant_inventory_movements_screen.dart';
import '../../restaurant/screens/restaurant_purchase_receipts_screen.dart';
import '../../restaurant/screens/restaurant_waste_log_screen.dart';
import '../../restaurant/screens/restaurant_damage_log_screen.dart';
import '../../restaurant/screens/restaurant_kitchen_screen.dart';
import '../../restaurant/screens/reports/daily_sales_screen.dart';
import '../../restaurant/screens/reports/order_type_summary_screen.dart';
import '../../restaurant/screens/reports/top_items_screen.dart';
import '../../restaurant/screens/reports/inventory_consumption_screen.dart';
import '../../restaurant/screens/reports/stock_on_hand_screen.dart';
import '../../restaurant/screens/reports/inventory_movement_report_screen.dart';
import '../../operations/screens/housekeeping_tasks_screen.dart';
import '../../operations/screens/housekeeping_products_screen.dart';
import '../../operations/screens/housekeeping_checklist_screen.dart';
import '../../operations/screens/cleaning_workflows_screen.dart';
import '../../analytics/screens/financial_reports_screen.dart';
import '../../analytics/screens/guest_analytics_screen.dart';
import '../../integrations/screens/google_maps_screen.dart';
import '../../integrations/screens/weather_screen.dart';
import '../../integrations/screens/whatsapp_screen.dart';
import '../../reports/screens/report_bookings_screen.dart';
import '../../reports/screens/report_booking_actions_screen.dart';
import '../../reports/screens/report_transaction_screen.dart';
import '../../reports/screens/report_received_payments_screen.dart';
import '../../reports/screens/report_returned_payments_screen.dart';
import '../../reports/screens/report_late_checkouts_screen.dart';
import '../../reports/screens/report_waived_amounts_screen.dart';
import '../../reports/screens/report_loyalty_tracking_screen.dart';
import '../../other/screens/support_tickets_screen.dart';
import '../../other/screens/subscription_screen.dart';
import '../../other/screens/withdraw_screen.dart';
import '../../other/screens/earnings_screen.dart';
import '../../other/screens/kyc_management_screen.dart';
import '../../other/screens/changelogs_screen.dart';
import '../../other/screens/payment_gateway_screen.dart';
import '../../other/screens/razorpay_kyc_screen.dart';
import '../../other/screens/e_invoice_screen.dart';
import '../../other/screens/channel_manager_screen.dart';
import '../../other/screens/night_audit_screen.dart';
import 'package:shared_core/core/services/offline_outbox_service.dart';
import '../../bar/screens/excise_register_screen.dart';
import '../../restaurant/screens/reports/aggregator_reconciliation_screen.dart';
import '../../restaurant/screens/order_channels_screen.dart';
import '../../other/screens/currency_screen.dart';
import '../../other/screens/printer_screen.dart';
import '../../other/screens/webhooks_screen.dart';
import '../../other/screens/website_templates_screen.dart';
import '../../other/screens/recommendations_screen.dart';
import '../../other/screens/staff_performance_screen.dart';
import '../../other/screens/roles_screen.dart';
import '../../pricing/screens/seasonal_pricing_screen.dart';
import '../../pricing/screens/demand_pricing_screen.dart';
import '../../pricing/screens/discount_rules_screen.dart';
import '../../pricing/screens/corporate_rates_screen.dart';
import '../../pricing/screens/muhurat_calendar_screen.dart';
import '../../restaurant/screens/restaurant_returns_screen.dart';
import '../../other/screens/owner_transactions_screen.dart';
import 'system_logs_screen.dart';
import '../widgets/onboarding_banner.dart';
import '../../guests/screens/guest_list_screen.dart';
import '../../guests/screens/in_house_guests_screen.dart';

import '../../how_to_use/screens/how_to_use_screen.dart';
import '../../bookings/screens/additional_features_screen.dart';
import '../../acknowledgement/screens/booking_requests_screen.dart';
import '../../acknowledgement/screens/todays_booked_screen.dart';
import '../../acknowledgement/screens/todays_checkin_screen.dart';
import '../../acknowledgement/screens/pending_checkins_screen.dart';
import '../../acknowledgement/screens/todays_checkout_screen.dart';
import '../../acknowledgement/screens/delayed_checkouts_screen.dart';
import '../../acknowledgement/screens/upcoming_checkins_screen.dart';
import '../../acknowledgement/screens/upcoming_checkouts_screen.dart';

import '../../reports/screens/bar/bar_daily_sales_screen.dart';
import '../../reports/screens/bar/bar_top_items_screen.dart';
import '../../reports/screens/bar/bar_inventory_consumption_screen.dart';
import '../../reports/screens/banquet/banquet_bookings_screen.dart';
import '../../reports/screens/banquet/banquet_revenue_screen.dart';
import '../../reports/screens/gst/gstr1_screen.dart';
import '../../reports/screens/gst/gstr3b_screen.dart';
import '../../reports/screens/gst/gstr9_screen.dart';
import '../../reports/screens/gst/cmp08_screen.dart';
import '../../reports/screens/gst/gstr4_screen.dart';

import '../../resort/screens/resort_bookings_screen.dart';
import '../../resort/screens/resort_packages_screen.dart';
import '../../resort/screens/resort_activities_screen.dart';

import 'package:shared_core/core/api/api_client.dart';

class OwnerDashboardScreen extends StatefulWidget {
  const OwnerDashboardScreen({super.key});

  @override
  State<OwnerDashboardScreen> createState() => _OwnerDashboardScreenState();
}

class _OwnerDashboardScreenState extends State<OwnerDashboardScreen> {
  String _currentRoute = 'Dashboard';
  bool _isLoading = true;

  /// Map the active business mode → polymorphic `pricable_type` accepted
  /// by the pricing controllers. Hotel keeps the legacy "room_type" key.
  String _pricableTypeFor(String mode) {
    switch (mode) {
      case 'resort':
        return 'resort_package';
      case 'banquet':
        return 'event_venue';
      case 'hotel':
      default:
        return 'room_type';
    }
  }

  @override
  void initState() {
    super.initState();
    _fetchUserInfo();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (mounted) {
        context.read<ScopeProvider>().loadScope();
      }
    });
  }

  Future<void> _fetchUserInfo() async {
    try {
      final ApiClient api = ApiClient();
      final response = await api.get('/user-info');
      if (response != null && response['user'] != null) {
        final user = response['user'];
        List<String> modes = [];
        if (user['business_modes'] != null) {
          if (user['business_modes'] is List) {
            modes = List<String>.from(user['business_modes'].map((x) => x.toString()));
          }
        }
        if (modes.isEmpty) modes = ['hotel']; // fallback
        
        if (mounted) {
          context.read<ActiveModuleProvider>().setModules(modes);
          // Hydrate outlets list — required for vendor-scoped API headers (X-Outlet-Id).
          // ignore: discarded_futures
          context.read<OutletProvider>().loadOutlets();
        }
      }
    } catch (e) {
      debugPrint('Failed to fetch user info: $e');
    } finally {
      if (mounted) {
        setState(() {
          _isLoading = false;
        });
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return const Scaffold(body: Center(child: CircularProgressIndicator()));
    }
    
    final isDesktop = MediaQuery.of(context).size.width > 800;
    final activeModuleProvider = context.watch<ActiveModuleProvider>();
    final activeMode = activeModuleProvider.activeModule;

    Widget bodyContent;
    switch (_currentRoute) {
      case 'Dashboard': bodyContent = const _DashboardHome(); break;
      case 'How to Use': bodyContent = const HowToUseScreen(); break;
      case 'Outlets': bodyContent = const OwnerOutletsScreen(); break;
      case 'Loyalty Program': bodyContent = const OwnerLoyaltyHubScreen(); break;
      
      // Website Builder
      case 'Website Builder|Dashboard': bodyContent = const WebsiteDashboardScreen(); break;
      case 'Website Builder|Settings': bodyContent = const WebsiteSettingsScreen(); break;
      case 'Website Builder|Pages': bodyContent = const WebsitePagesScreen(); break;
      case 'Website Builder|Features': bodyContent = const WebsiteFeaturesScreen(); break;
      case 'Website Builder|Testimonials': bodyContent = const WebsiteTestimonialsScreen(); break;
      case 'Website Builder|Sliders': bodyContent = const WebsiteSlidersScreen(); break;
      case 'Website Builder|FAQs': bodyContent = const WebsiteFaqsScreen(); break;
      case 'Website Builder|Brands': bodyContent = const WebsiteBrandsScreen(); break;
      
      // Manage Hotel
      case 'Manage Hotel|Settings': bodyContent = const HotelSettingsScreen(); break;
      case 'Manage Hotel|Payment Systems': bodyContent = const PaymentSystemsScreen(); break;
      case 'Manage Hotel|Room Types': bodyContent = const RoomTypesScreen(); break;
      case 'Manage Hotel|Hotels': bodyContent = const HotelsScreen(); break;
      case 'Manage Hotel|Room': bodyContent = const OwnerRoomsScreen(); break;
      case 'Manage Hotel|Premium Services': bodyContent = const PremiumServicesScreen(); break;
      case 'Manage Hotel|Custom Domains': bodyContent = const CustomDomainsScreen(); break;
      
      // HRM
      case 'HRM|Staff': bodyContent = const HrmScreen(); break;
      case 'HRM|Roles': bodyContent = const RolesScreen(); break;
      case 'HRM|Departments': bodyContent = const DepartmentsScreen(); break;
      case 'HRM|Positions': bodyContent = const PositionsScreen(); break;
      case 'HRM|Attendance': bodyContent = const AttendanceScreen(); break;
      case 'HRM|Payroll': bodyContent = const PayrollScreen(); break;
      case 'HRM|Leave Types': bodyContent = const LeaveTypesScreen(); break;
      case 'HRM|Leave Requests': bodyContent = const LeaveRequestsScreen(); break;
      case 'HRM|Holidays': bodyContent = const HolidaysScreen(); break;
      case 'HRM|Duty Roster': bodyContent = const DutyRosterScreen(); break;
      
      // Car Parking
      case 'Car Parking|Zones': bodyContent = const ParkingZonesScreen(); break;
      case 'Car Parking|Slots': bodyContent = const ParkingSlotsScreen(); break;
      case 'Car Parking|Parked Vehicles': bodyContent = const ParkedVehiclesScreen(); break;
      case 'Car Parking|History': bodyContent = const ParkingHistoryScreen(); break;
      
      // Booking
      case 'Booking|Additional Features': bodyContent = const AdditionalFeaturesScreen(); break;
      case 'Booking|Book Room': bodyContent = const BookRoomScreen(); break;
      case 'Booking|Add Service': bodyContent = const AddServiceScreen(); break;
      
      // Manage Bookings
      case 'Manage Bookings|Active Bookings': bodyContent = const OwnerBookingsScreen(status: 'active'); break;
      case 'Manage Bookings|All Bookings': bodyContent = const OwnerBookingsScreen(status: 'all'); break;
      case 'Manage Bookings|Canceled': bodyContent = const OwnerBookingsScreen(status: 'canceled'); break;
      case 'Manage Bookings|Checked Out': bodyContent = const OwnerBookingsScreen(status: 'checkout'); break;
      case 'Manage Bookings|Refundable': bodyContent = const RefundableBookingsScreen(); break;
      case 'Manage Bookings|Delayed Checkout': bodyContent = const DelayedCheckoutScreen(); break;
      case 'Manage Bookings|Booked Rooms': bodyContent = const BookedRoomsScreen(); break;
      case 'Manage Bookings|Marketplace Inbox': bodyContent = const MarketplaceInboxScreen(); break;

      // Manage Restaurant
      case 'Manage Restaurant|Groups': bodyContent = const RestaurantGroupsScreen(); break;
      case 'Manage Restaurant|Variants': bodyContent = const RestaurantVariantsScreen(); break;
      case 'Manage Restaurant|Suppliers': bodyContent = const RestaurantSuppliersScreen(); break;
      case 'Manage Restaurant|Inventory Items': bodyContent = const RestaurantInventoryItemsScreen(); break;
      case 'Manage Restaurant|Inventory Movements': bodyContent = const RestaurantInventoryMovementsScreen(); break;
      case 'Manage Restaurant|Purchase Receipts': bodyContent = const RestaurantPurchaseReceiptsScreen(); break;
      case 'Manage Restaurant|Waste Log': bodyContent = const RestaurantWasteLogScreen(); break;
      case 'Manage Restaurant|Damage Log': bodyContent = const RestaurantDamageLogScreen(); break;
      case 'Manage Restaurant|Kitchen': bodyContent = const RestaurantKitchenScreen(); break;
      case 'Manage Restaurant|POS': bodyContent = const RestaurantPosScreen(); break;
      case 'Manage Restaurant|Areas': bodyContent = const RestaurantAreasScreen(); break;
      case 'Manage Restaurant|Tables': bodyContent = const RestaurantTablesScreen(); break;
      case 'Manage Restaurant|Categories': bodyContent = const RestaurantCategoriesScreen(); break;
      case 'Manage Restaurant|Items': bodyContent = const RestaurantItemsScreen(); break;
      case 'Manage Restaurant|Live Orders': bodyContent = const RestaurantOrdersScreen(isLive: true); break;
      case 'Manage Restaurant|Orders': bodyContent = const RestaurantOrdersScreen(isLive: false); break;
      
      // Event & Banquets
      case 'Event & Banquets|Manage Venues': bodyContent = const EventVenuesScreen(); break;
      case 'Event & Banquets|Manage Packages': bodyContent = const EventPackagesScreen(); break;
      case 'Event & Banquets|Event Bookings': bodyContent = const EventBookingsScreen(); break;
      
      // Bar Operations
      case 'Bar Operations|Bar POS': bodyContent = const BarPosScreen(); break;
      case 'Bar Operations|Bar Orders': bodyContent = const BarOrdersScreen(); break;
      case 'Bar Operations|Inventory': bodyContent = const BarItemsScreen(); break;
      
      // Resort Operations
      case 'Manage Resort|Packages': bodyContent = const ResortPackagesScreen(); break;
      case 'Manage Resort|Activities': bodyContent = const ResortActivitiesScreen(); break;
      case 'Resort Booking|New Booking': bodyContent = const ResortBookingsScreen(); break;
      case 'Resort Manage|Active Bookings': bodyContent = const ResortBookingsScreen(filter: 'active'); break;
      case 'Resort Manage|Completed': bodyContent = const ResortBookingsScreen(filter: 'completed'); break;
      case 'Resort Manage|Cancelled': bodyContent = const ResortBookingsScreen(filter: 'cancelled'); break;
      case 'Resort Manage|All Bookings': bodyContent = const ResortBookingsScreen(); break;
      case 'Resort Acknowledge|Pending Bookings': bodyContent = const ResortBookingsScreen(filter: 'pending'); break;
      case 'Resort Acknowledge|Todays Guests': bodyContent = const ResortBookingsScreen(filter: 'today'); break;
      case 'Resort Acknowledge|Upcoming': bodyContent = const ResortBookingsScreen(filter: 'upcoming'); break;
      
      // Operations
      case 'Operations|Housekeeping': bodyContent = const HousekeepingScreen(); break;
      case 'Operations|Tasks': bodyContent = const HousekeepingTasksScreen(); break;
      case 'Operations|Products': bodyContent = const HousekeepingProductsScreen(); break;
      case 'Operations|Checklist': bodyContent = const HousekeepingChecklistScreen(); break;
      case 'Operations|Laundry': bodyContent = const LaundryScreen(); break;
      case 'Operations|Cleaning Workflows': bodyContent = const CleaningWorkflowsScreen(); break;
      case 'Operations|Maintenance': bodyContent = const MaintenanceScreen(); break;
      
      // Analytics
      case 'Analytics|Financial Reports': bodyContent = const FinancialReportsScreen(); break;
      case 'Analytics|Guest Analytics': bodyContent = const GuestAnalyticsScreen(); break;
      
      // Integrations
      case 'Integrations|Google Maps': bodyContent = const GoogleMapsIntegrationScreen(); break;
      case 'Integrations|Weather': bodyContent = const WeatherIntegrationScreen(); break;
      case 'Integrations|WhatsApp': bodyContent = const WhatsAppIntegrationScreen(); break;
      
      // Acknowledgement
      case 'Acknowledgement|Booking Requests': bodyContent = const BookingRequestsScreen(); break;
      case 'Acknowledgement|Todays Booked': bodyContent = const TodaysBookedScreen(); break;
      case 'Acknowledgement|Todays Checkin': bodyContent = const TodaysCheckinScreen(); break;
      case 'Acknowledgement|Pending Check-Ins': bodyContent = const PendingCheckInsScreen(); break;
      case 'Acknowledgement|Todays Checkout': bodyContent = const TodaysCheckoutScreen(); break;
      case 'Acknowledgement|Delayed Checkouts': bodyContent = const DelayedCheckoutsScreen(); break;
      case 'Acknowledgement|Upcoming Check-Ins': bodyContent = const UpcomingCheckInsScreen(); break;
      case 'Acknowledgement|Upcoming Checkouts': bodyContent = const UpcomingCheckoutsScreen(); break;
      
      // Reports - Hotel Bookings
      case 'Reports|Hotel Bookings|Bookings': bodyContent = const ReportBookingsScreen(); break;
      case 'Reports|Hotel Bookings|Booking Actions': bodyContent = const ReportBookingActionsScreen(); break;
      case 'Reports|Hotel Bookings|Transaction': bodyContent = const ReportTransactionScreen(); break;
      case 'Reports|Hotel Bookings|Received Payments': bodyContent = const ReportReceivedPaymentsScreen(); break;
      case 'Reports|Hotel Bookings|Returned Payments': bodyContent = const ReportReturnedPaymentsScreen(); break;
      case 'Reports|Hotel Bookings|Late Checkouts': bodyContent = const ReportLateCheckoutsScreen(); break;
      case 'Reports|Hotel Bookings|Waived Amounts': bodyContent = const ReportWaivedAmountsScreen(); break;
      case 'Reports|Hotel Bookings|Loyalty Tracking': bodyContent = const ReportLoyaltyTrackingScreen(); break;

      // Reports - Restaurant
      case 'Reports|Restaurant|Daily Sales': bodyContent = const DailySalesScreen(); break;
      case 'Reports|Restaurant|Order Type Summary': bodyContent = const OrderTypeSummaryScreen(); break;
      case 'Reports|Restaurant|Top Items': bodyContent = const TopItemsScreen(); break;
      case 'Reports|Restaurant|Inventory Consumption': bodyContent = const InventoryConsumptionScreen(); break;
      case 'Reports|Restaurant|Stock on Hand': bodyContent = const StockOnHandScreen(); break;
      case 'Reports|Restaurant|Inventory Movement': bodyContent = const InventoryMovementReportScreen(); break;

      // Reports - Bar
      case 'Reports|Bar|Daily Sales': bodyContent = const BarDailySalesScreen(); break;
      case 'Reports|Bar|Top Items': bodyContent = const BarTopItemsScreen(); break;
      case 'Reports|Bar|Inventory Consumption': bodyContent = const BarInventoryConsumptionScreen(); break;

      // Reports - Banquet
      case 'Reports|Banquet Halls & Lawns|Booking Reports': bodyContent = const BanquetBookingsScreen(); break;
      case 'Reports|Banquet Halls & Lawns|Revenue Reports': bodyContent = const BanquetRevenueScreen(); break;

      // Reports - GST
      case 'Reports|GST Reports|GSTR-1 (Sales)': bodyContent = const OwnerGstr1Screen(); break;
      case 'Reports|GST Reports|GSTR-3B (Summary)': bodyContent = const OwnerGstr3bScreen(); break;
      case 'Reports|GST Reports|GSTR-9 (Annual)': bodyContent = const OwnerGstr9Screen(); break;
      case 'Reports|GST Reports|CMP-08 (Composition)': bodyContent = const OwnerCmp08Screen(); break;
      case 'Reports|GST Reports|GSTR-4 (Composition)': bodyContent = const OwnerGstr4Screen(); break;
      
      // Other
      case 'Other|Support tickets': bodyContent = const SupportTicketsScreen(); break;
      case 'Other|Subscription': bodyContent = const SubscriptionScreen(); break;
      case 'Other|Payment Gateways': bodyContent = const PaymentGatewayScreen(); break;
      case 'Other|Razorpay Payouts (KYC)': bodyContent = const RazorpayKycScreen(); break;
      case 'Other|E-Invoice (IRP)': bodyContent = const EInvoiceScreen(); break;
      case 'Other|OTA Channel Manager': bodyContent = const ChannelManagerScreen(); break;
      case 'Other|Night Audit (Daily Close)': bodyContent = const NightAuditScreen(); break;
      case 'Bar Operations|Excise Register': bodyContent = const ExciseRegisterScreen(); break;
      case 'Reports|Restaurant|Aggregator Reconciliation': bodyContent = const AggregatorReconciliationScreen(); break;
      case 'Manage Restaurant|Order Channels': bodyContent = const OrderChannelsScreen(); break;
      case 'Other|Currencies': bodyContent = const CurrencyScreen(); break;
      case 'Other|Printers': bodyContent = const PrinterScreen(); break;
      case 'Other|Webhooks': bodyContent = const WebhooksScreen(); break;
      case 'Other|Website Themes': bodyContent = const WebsiteTemplatesScreen(); break;
      case 'Other|Recommendations': bodyContent = const RecommendationsScreen(); break;
      case 'Other|Staff Performance': bodyContent = const StaffPerformanceScreen(); break;
      case 'Other|Roles & Permissions': bodyContent = const OwnerRolesScreen(); break;
      // Pass the active mode → pricable_type so the polymorphic backend
      // returns the right scope's rules + dropdown options.
      case 'Pricing|Seasonal': bodyContent = SeasonalPricingScreen(pricableType: _pricableTypeFor(activeMode)); break;
      case 'Pricing|Demand': bodyContent = DemandPricingScreen(pricableType: _pricableTypeFor(activeMode)); break;
      case 'Pricing|Discounts': bodyContent = DiscountRulesScreen(pricableType: _pricableTypeFor(activeMode)); break;
      case 'Pricing|Corporate Rates': bodyContent = CorporateRatesScreen(pricableType: _pricableTypeFor(activeMode)); break;
      case 'Pricing|Muhurat Calendar': bodyContent = MuhuratCalendarScreen(pricableType: _pricableTypeFor(activeMode)); break;
      case 'Manage Restaurant|Inventory Returns': bodyContent = const RestaurantReturnsScreen(); break;
      case 'Other|Pending Transactions': bodyContent = const OwnerTransactionsScreen(); break;
      case 'Other|Withdraw': bodyContent = const WithdrawScreen(); break;
      case 'Other|Earnings': bodyContent = const EarningsScreen(); break;
      case 'Other|KYC Management': bodyContent = const KycManagementScreen(); break;
      case 'Other|Changelogs': bodyContent = const ChangelogsScreen(); break;
      case 'Other|System Logs': bodyContent = const SystemLogsScreen(); break;
      
      default: bodyContent = Center(child: Text('Placeholder for $_currentRoute'));
    }

    final appBar = AppBar(
      backgroundColor: Colors.transparent,
      elevation: 0,
      title: _currentRoute == 'Dashboard'
          ? const CompactScopeRow()
          : Text(
              _currentRoute.split('|').last,
              style: const TextStyle(fontWeight: FontWeight.bold),
            ),
      actions: [
        Padding(
          padding: const EdgeInsets.symmetric(horizontal: 8.0, vertical: 8.0),
          child: DropdownButtonHideUnderline(
            child: DropdownButton<String>(
              value: activeMode,
              icon: const Icon(Icons.arrow_drop_down, color: Colors.blue),
              dropdownColor: const Color(0xFF0A0F24),
              items: activeModuleProvider.availableModules.map((String mode) {
                return DropdownMenuItem<String>(
                  value: mode,
                  child: Row(
                    children: [
                      Icon(
                        mode == 'hotel' ? Icons.hotel :
                        mode == 'restaurant' ? Icons.restaurant :
                        mode == 'bar' ? Icons.local_bar :
                        mode == 'banquet' ? Icons.event : Icons.pool,
                        size: 16,
                        color: Colors.blue,
                      ),
                      const SizedBox(width: 8),
                      Text(mode.toUpperCase(), style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 14)),
                    ],
                  ),
                );
              }).toList(),
              onChanged: (String? newValue) {
                if (newValue != null) {
                  activeModuleProvider.switchModule(newValue);
                  setState(() => _currentRoute = 'Dashboard');
                }
              },
            ),
          ),
        ),
        ValueListenableBuilder<int>(
          valueListenable: OfflineOutboxService().pendingCount,
          builder: (context, count, _) {
            if (count == 0) return const SizedBox.shrink();
            return Padding(
              padding: const EdgeInsets.symmetric(horizontal: 4.0, vertical: 8.0),
              child: InkWell(
                onTap: () async {
                  final synced = await OfflineOutboxService().syncOutbox();
                  if (context.mounted && synced > 0) {
                    ScaffoldMessenger.of(context).showSnackBar(
                      SnackBar(content: Text('Synced $synced offline actions!')),
                    );
                  }
                },
                borderRadius: BorderRadius.circular(12),
                child: Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                  decoration: BoxDecoration(
                    color: Colors.amber.withValues(alpha: 0.2),
                    borderRadius: BorderRadius.circular(12),
                    border: Border.all(color: Colors.amberAccent, width: 1),
                  ),
                  child: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      const Icon(Icons.cloud_upload_outlined, color: Colors.amberAccent, size: 16),
                      const SizedBox(width: 4),
                      Text(
                        '$count',
                        style: const TextStyle(color: Colors.amberAccent, fontWeight: FontWeight.bold, fontSize: 12),
                      ),
                    ],
                  ),
                ),
              ),
            );
          },
        ),
        IconButton(
          icon: const Icon(Icons.notifications_outlined, color: Colors.white),
          onPressed: () {
            Navigator.push(
              context,
              MaterialPageRoute(builder: (_) => const OwnerNotificationsScreen()),
            );
          },
        ),
        IconButton(
          // Sprint 9.2 (G6) — quick language switcher so vendors can flip the
          // UI between English/Hindi/Tamil without digging through settings.
          icon: const Icon(Icons.translate, color: Colors.white),
          tooltip: AppStrings.t(context, 'profile.language'),
          onPressed: () => _showLanguagePicker(context),
        ),
        IconButton(
          icon: const Icon(Icons.logout, color: Colors.white),
          tooltip: AppStrings.t(context, 'auth.logout'),
          onPressed: () => _logout(context),
        ),
      ],
    );

    final size = MediaQuery.of(context).size;
    final wrappedBodyContent = Container(
      padding: const EdgeInsets.all(16.0),
      child: GlassContainer(
        padding: const EdgeInsets.all(8.0),
        opacity: 0.05,
        borderRadius: 16.0,
        child: ClipRRect(
          borderRadius: BorderRadius.circular(12.0),
          child: Theme(
            data: AppThemes.darkTheme.copyWith(
              scaffoldBackgroundColor: Colors.transparent,
              appBarTheme: isDesktop
                  ? AppThemes.darkTheme.appBarTheme
                  : const AppBarTheme(
                      toolbarHeight: 0,
                      elevation: 0,
                      backgroundColor: Colors.transparent,
                    ),
              cardTheme: CardThemeData(
                color: Colors.white.withOpacity(0.04),
                elevation: 0,
              ),
            ),
            child: bodyContent,
          ),
        ),
      ),
    );

    final mainLayout = SafeArea(
      child: isDesktop
          ? Row(
              children: [
                SizedBox(
                  width: 280,
                  child: _buildSidebar(),
                ),
                Expanded(child: wrappedBodyContent),
              ],
            )
          : Scaffold(
              backgroundColor: Colors.transparent,
              appBar: appBar,
              drawer: Theme(
                data: AppThemes.darkTheme,
                child: Drawer(
                  backgroundColor: Colors.transparent,
                  elevation: 0,
                  child: ClipRRect(
                    borderRadius: const BorderRadius.only(
                      topRight: Radius.circular(24),
                      bottomRight: Radius.circular(24),
                    ),
                    child: BackdropFilter(
                      filter: ImageFilter.blur(sigmaX: 20, sigmaY: 20),
                      child: Container(
                        decoration: BoxDecoration(
                          color: const Color(0xFF0A0F24).withOpacity(0.55),
                          border: Border(
                            right: BorderSide(
                              color: Colors.white.withOpacity(0.15),
                              width: 1.5,
                            ),
                          ),
                          borderRadius: const BorderRadius.only(
                            topRight: Radius.circular(24),
                            bottomRight: Radius.circular(24),
                          ),
                        ),
                        child: _buildSidebar(),
                      ),
                    ),
                  ),
                ),
              ),
              body: wrappedBodyContent,
            ),
    );

    return Scaffold(
      body: Stack(
        children: [
          // Premium Mesh Gradient Background
          Container(
            decoration: const BoxDecoration(
              gradient: LinearGradient(
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
                colors: [
                  Color(0xFF050714),
                  Color(0xFF0C102C),
                  Color(0xFF030409),
                ],
              ),
            ),
          ),
          // Glowing radial orb 1 (top-right)
          Positioned(
            top: -120,
            right: -120,
            child: Container(
              width: 320,
              height: 320,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                gradient: RadialGradient(
                  colors: [
                    const Color(0xFF6366F1).withOpacity(0.38),
                    const Color(0xFF6366F1).withOpacity(0.0),
                  ],
                ),
              ),
            ),
          ),
          // Glowing radial orb 2 (bottom-left)
          Positioned(
            bottom: -80,
            left: -80,
            child: Container(
              width: 350,
              height: 350,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                gradient: RadialGradient(
                  colors: [
                    const Color(0xFFEC4899).withOpacity(0.32),
                    const Color(0xFFEC4899).withOpacity(0.0),
                  ],
                ),
              ),
            ),
          ),
          // Glowing radial orb 3 (center-right)
          Positioned(
            top: size.height * 0.35,
            right: size.width * 0.05,
            child: Container(
              width: 250,
              height: 250,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                gradient: RadialGradient(
                  colors: [
                    const Color(0xFF06B6D4).withOpacity(0.18),
                    const Color(0xFF06B6D4).withOpacity(0.0),
                  ],
                ),
              ),
            ),
          ),
          if (isDesktop)
            Scaffold(
              backgroundColor: Colors.transparent,
              appBar: appBar,
              body: mainLayout,
            )
          else
            mainLayout,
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
    );
  }

  Widget _buildSidebar() {
    final activeModuleProvider = context.watch<ActiveModuleProvider>();
    final activeMode = activeModuleProvider.activeModule;

    return GlassContainer(
      borderRadius: 0,
      opacity: 0.03,
      border: Border(
        right: BorderSide(color: Colors.white.withOpacity(0.1), width: 1.5),
      ),
      child: ListView(
        padding: EdgeInsets.zero,
        children: [
          DrawerHeader(
            decoration: BoxDecoration(
              border: Border(
                bottom: BorderSide(color: Colors.white.withOpacity(0.08), width: 1),
              ),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.all(8),
                      decoration: BoxDecoration(
                        color: const Color(0xFF6366F1).withOpacity(0.2),
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: const Icon(Icons.blur_on, color: Color(0xFF6366F1), size: 28),
                    ),
                    const SizedBox(width: 12),
                    const Text(
                      'PixelGo',
                      style: TextStyle(
                        color: Colors.white,
                        fontSize: 26,
                        fontWeight: FontWeight.bold,
                        letterSpacing: 0.5,
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                Text(
                  'VENDOR WORKSPACE',
                  style: TextStyle(
                    color: Colors.white.withOpacity(0.5),
                    fontSize: 11,
                    fontWeight: FontWeight.bold,
                    letterSpacing: 1.2,
                  ),
                ),
              ],
            ),
          ),
          _buildNavItem('Dashboard', Icons.dashboard),
          _buildNavItem('Outlets', Icons.storefront),
          _buildNavItem('Loyalty Program', Icons.card_giftcard),
          if (activeMode == 'hotel') ...[
            _buildNavItem('How to Use', Icons.book),
            _buildNavGroup('Website Builder', Icons.public, ['Dashboard', 'Settings', 'Pages', 'Features', 'Testimonials', 'Sliders', 'FAQs', 'Brands']),
            _buildNavGroup('Manage Hotel', Icons.hotel, ['Settings', 'Payment Systems', 'Room Types', 'Hotels', 'Room', 'Premium Services', 'Custom Domains']),
            _buildNavGroup('HRM', Icons.people, ['Staff', 'Roles', 'Departments', 'Positions', 'Attendance', 'Payroll', 'Leave Types', 'Leave Requests', 'Holidays', 'Duty Roster']),
            _buildNavGroup('Car Parking', Icons.local_parking, ['Zones', 'Slots', 'Parked Vehicles', 'History']),
            _buildNavGroup('Booking', Icons.book, ['Book Room', 'Add Service', 'Additional Features']),
            _buildNavGroup('Manage Bookings', Icons.book_online, ['Active Bookings', 'Checked Out', 'Canceled', 'Refundable', 'Delayed Checkout', 'All Bookings', 'Marketplace Inbox']),
          ],
          if (activeMode == 'restaurant') ...[
            _buildNavGroup('Manage Restaurant', Icons.restaurant, ['POS', 'Live Orders', 'Kitchen', 'Orders', 'Order Channels', 'Areas', 'Tables', 'Categories', 'Groups', 'Items', 'Variants', 'Suppliers', 'Inventory Items', 'Inventory Movements', 'Inventory Returns', 'Purchase Receipts', 'Waste Log', 'Damage Log']),
          ],
          if (activeMode == 'banquet') ...[
            _buildNavGroup('Event & Banquets', Icons.event, ['Event Bookings', 'Manage Venues', 'Manage Packages']),
          ],
          if (activeMode == 'bar') ...[
            _buildNavGroup('Bar Operations', Icons.local_bar, ['Bar POS', 'Bar Orders', 'Inventory', 'Excise Register']),
          ],
          if (activeMode == 'resort') ...[
            _buildNavGroup('Manage Resort', Icons.pool, ['Packages', 'Activities']),
            _buildNavItem('Resort Booking|New Booking', Icons.add_circle),
            _buildNavGroup('Resort Manage', Icons.list_alt, ['Active Bookings', 'Completed', 'Cancelled', 'All Bookings']),
            _buildNavGroup('Resort Acknowledge', Icons.check_circle, ['Pending Bookings', 'Todays Guests', 'Upcoming']),
          ],
          
          if (activeMode == 'hotel') ...[
            _buildNavGroup('Acknowledgement', Icons.check_circle, ['Booking Requests', 'Todays Booked', 'Todays Checkin', 'Pending Check-Ins', 'Todays Checkout', 'Delayed Checkouts', 'Upcoming Check-Ins', 'Upcoming Checkouts']),
          ],

          if (activeMode == 'hotel') ...[
            _buildNavGroup('Operations', Icons.cleaning_services, ['Housekeeping', 'Tasks', 'Products', 'Checklist', 'Laundry', 'Cleaning Workflows', 'Maintenance']),
            _buildNavGroup('Analytics', Icons.pie_chart, ['Financial Reports', 'Guest Analytics']),
            _buildNavGroup('Integrations', Icons.integration_instructions, ['Google Maps', 'Weather', 'WhatsApp']),
          ],

          // Reports based on active mode
          if (activeMode == 'hotel') ...[
            _buildNestedNavGroup('Reports', Icons.receipt_long, {
              'Hotel Bookings': ['Bookings', 'Booking Actions', 'Transaction', 'Received Payments', 'Returned Payments', 'Late Checkouts', 'Waived Amounts', 'Loyalty Tracking'],
              'GST Reports': ['GSTR-1 (Sales)', 'GSTR-3B (Summary)', 'GSTR-9 (Annual)', 'CMP-08 (Composition)', 'GSTR-4 (Composition)'],
            }),
          ],
          if (activeMode == 'restaurant') ...[
            _buildNestedNavGroup('Reports', Icons.receipt_long, {
              'Restaurant': ['Daily Sales', 'Order Type Summary', 'Top Items', 'Inventory Consumption', 'Stock on Hand', 'Inventory Movement', 'Aggregator Reconciliation'],
              'GST Reports': ['GSTR-1 (Sales)', 'GSTR-3B (Summary)', 'GSTR-9 (Annual)', 'CMP-08 (Composition)', 'GSTR-4 (Composition)'],
            }),
          ],
          if (activeMode == 'bar') ...[
            _buildNestedNavGroup('Reports', Icons.receipt_long, {
              'Bar': ['Daily Sales', 'Top Items', 'Inventory Consumption'],
              'GST Reports': ['GSTR-1 (Sales)', 'GSTR-3B (Summary)', 'GSTR-9 (Annual)', 'CMP-08 (Composition)', 'GSTR-4 (Composition)'],
            }),
          ],
          if (activeMode == 'banquet') ...[
            _buildNestedNavGroup('Reports', Icons.receipt_long, {
              'Banquet Halls & Lawns': ['Booking Reports', 'Revenue Reports'],
              'GST Reports': ['GSTR-1 (Sales)', 'GSTR-3B (Summary)', 'GSTR-9 (Annual)', 'CMP-08 (Composition)', 'GSTR-4 (Composition)'],
            }),
          ],

          // Sprint 2.1: Pricing engine is now polymorphic — same Seasonal /
          // Demand / Discount / Corporate Rate UIs work for Hotel rooms,
          // Resort packages, and Banquet venues. Active mode is passed into
          // the screens (which translate it into a `pricable_type` query
          // param) so each vendor only sees their own scope's rules. Bar
          // and Restaurant don't have a pricable concept here (POS only).
          if (activeMode == 'hotel' || activeMode == 'resort' || activeMode == 'banquet')
            _buildNavGroup(
              'Pricing',
              Icons.attach_money,
              [
                'Seasonal',
                'Demand',
                'Discounts',
                'Corporate Rates',
                // Muhurat calendar only meaningful for resort + banquet
                // (hotel pricing already nuanced via seasonal/demand rules).
                if (activeMode == 'resort' || activeMode == 'banquet') 'Muhurat Calendar',
              ],
            ),
          _buildNavGroup('Other', Icons.more_horiz, [
            'Support tickets',
            'Subscription',
            'Payment Gateways',
            'Razorpay Payouts (KYC)',
            // Sprint 7.3 + 8.3 — IRP audit + OTA sync controls.
            'E-Invoice (IRP)',
            'OTA Channel Manager',
            'Night Audit (Daily Close)',
            'Currencies',
            'Printers',
            'Webhooks',
            'Website Themes',
            'Recommendations',
            'Staff Performance',
            'Roles & Permissions',
            'Pending Transactions',
            'Withdraw',
            'Earnings',
            'KYC Management',
            'Changelogs',
            'System Logs',
          ]),
          const Divider(color: Colors.white12, height: 24),
          ListTile(
            leading: const Icon(Icons.translate, color: Colors.white60),
            title: Text(AppStrings.t(context, 'profile.language'),
                style: const TextStyle(color: Colors.white70)),
            onTap: () => _showLanguagePicker(context),
          ),
          ListTile(
            leading: const Icon(Icons.logout, color: Colors.white60),
            title: Text(AppStrings.t(context, 'auth.logout'),
                style: const TextStyle(color: Colors.white70)),
            onTap: () => _logout(context),
          )
        ],
      ),
    );
  }

  /// Bottom-sheet language picker. Persists via LocaleProvider's
  /// flutter_secure_storage so the choice survives restart.
  void _showLanguagePicker(BuildContext context) {
    final provider = LocaleProvider.of(context);
    showModalBottomSheet(
      context: context,
      builder: (ctx) {
        final current = provider?.locale.languageCode ?? AppStrings.defaultLocaleCode;
        const names = {
          'en': 'English',
          'hi': 'हिन्दी (Hindi)',
          'ta': 'தமிழ் (Tamil)',
        };
        return SafeArea(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: AppStrings.supportedLocales.map((loc) {
              final code = loc.languageCode;
              return RadioListTile<String>(
                title: Text(names[code] ?? code),
                value: code,
                groupValue: current,
                onChanged: (v) async {
                  if (v == null) return;
                  await provider?.setLocale(Locale(v));
                  if (ctx.mounted) Navigator.pop(ctx);
                },
              );
            }).toList(),
          ),
        );
      },
    );
  }

  Widget _buildNavItem(String title, IconData icon) {
    final isSelected = _currentRoute == title;
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
      child: Container(
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(12),
          gradient: isSelected
              ? LinearGradient(
                  colors: [
                    const Color(0xFF6366F1).withOpacity(0.2),
                    const Color(0xFFEC4899).withOpacity(0.05),
                  ],
                )
              : null,
          border: isSelected
              ? Border.all(color: const Color(0xFF6366F1).withOpacity(0.3), width: 1)
              : Border.all(color: Colors.transparent, width: 1),
        ),
        child: ListTile(
          dense: true,
          contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 0),
          leading: Container(
            padding: const EdgeInsets.all(6),
            decoration: BoxDecoration(
              color: isSelected ? const Color(0xFF6366F1).withOpacity(0.2) : Colors.transparent,
              borderRadius: BorderRadius.circular(8),
            ),
            child: Icon(
              icon,
              color: isSelected ? const Color(0xFFEC4899) : Colors.white70,
              size: 20,
            ),
          ),
          title: Text(
            title,
            style: TextStyle(
              color: isSelected ? Colors.white : Colors.white70,
              fontWeight: isSelected ? FontWeight.bold : FontWeight.w500,
              fontSize: 13,
              letterSpacing: 0.2,
            ),
          ),
          selected: isSelected,
          onTap: () {
            setState(() => _currentRoute = title);
            if (MediaQuery.of(context).size.width <= 800) Navigator.pop(context);
          },
        ),
      ),
    );
  }

  Widget _buildNavGroup(String title, IconData icon, List<String> children) {
    final isExpanded = _currentRoute.startsWith('$title|');
    return Theme(
      data: Theme.of(context).copyWith(
        dividerColor: Colors.transparent,
        unselectedWidgetColor: Colors.white70,
        colorScheme: const ColorScheme.dark(
          primary: Colors.white,
        ),
      ),
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 2),
        child: Container(
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(12),
            color: isExpanded ? Colors.white.withOpacity(0.02) : Colors.transparent,
            border: isExpanded
                ? Border.all(color: Colors.white.withOpacity(0.05), width: 1)
                : null,
          ),
          child: ExpansionTile(
            initiallyExpanded: isExpanded,
            tilePadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 0),
            leading: Icon(icon, color: isExpanded ? const Color(0xFF6366F1) : Colors.white70, size: 20),
            title: Text(
              title,
              style: TextStyle(
                color: isExpanded ? Colors.white : Colors.white70,
                fontSize: 13,
                fontWeight: isExpanded ? FontWeight.bold : FontWeight.w500,
              ),
            ),
            iconColor: Colors.white,
            collapsedIconColor: Colors.white70,
            childrenPadding: EdgeInsets.zero,
            children: children.map((child) {
              final routeKey = '$title|$child';
              final isSelected = _currentRoute == routeKey;
              return Padding(
                padding: const EdgeInsets.only(left: 20, right: 8, top: 2, bottom: 2),
                child: Container(
                  decoration: BoxDecoration(
                    borderRadius: BorderRadius.circular(8),
                    gradient: isSelected
                        ? LinearGradient(
                            colors: [
                              const Color(0xFF6366F1).withOpacity(0.18),
                              const Color(0xFFEC4899).withOpacity(0.04),
                            ],
                          )
                        : null,
                    border: isSelected
                        ? Border.all(color: const Color(0xFF6366F1).withOpacity(0.3), width: 1)
                        : null,
                  ),
                  child: ListTile(
                    contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 0),
                    dense: true,
                    leading: Icon(
                      Icons.circle,
                      size: 6,
                      color: isSelected ? const Color(0xFFEC4899) : Colors.white30,
                    ),
                    title: Text(
                      child,
                      style: TextStyle(
                        color: isSelected ? Colors.white : Colors.white54,
                        fontSize: 12,
                        fontWeight: isSelected ? FontWeight.bold : FontWeight.normal,
                      ),
                    ),
                    selected: isSelected,
                    onTap: () {
                      setState(() => _currentRoute = routeKey);
                      if (MediaQuery.of(context).size.width <= 800) Navigator.pop(context);
                    },
                  ),
                ),
              );
            }).toList(),
          ),
        ),
      ),
    );
  }

  Widget _buildNestedNavGroup(String title, IconData icon, Map<String, List<String>> nestedChildren) {
    final isExpanded = _currentRoute.startsWith('$title|');
    return Theme(
      data: Theme.of(context).copyWith(
        dividerColor: Colors.transparent,
        unselectedWidgetColor: Colors.white70,
        colorScheme: const ColorScheme.dark(
          primary: Colors.white,
        ),
      ),
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 2),
        child: Container(
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(12),
            color: isExpanded ? Colors.white.withOpacity(0.02) : Colors.transparent,
            border: isExpanded
                ? Border.all(color: Colors.white.withOpacity(0.05), width: 1)
                : null,
          ),
          child: ExpansionTile(
            initiallyExpanded: isExpanded,
            tilePadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 0),
            leading: Icon(icon, color: isExpanded ? const Color(0xFF6366F1) : Colors.white70, size: 20),
            title: Text(
              title,
              style: TextStyle(
                color: isExpanded ? Colors.white : Colors.white70,
                fontSize: 13,
                fontWeight: isExpanded ? FontWeight.bold : FontWeight.w500,
              ),
            ),
            iconColor: Colors.white,
            collapsedIconColor: Colors.white70,
            childrenPadding: EdgeInsets.zero,
            children: nestedChildren.entries.map((entry) {
              final groupTitle = entry.key;
              final items = entry.value;
              final isGroupExpanded = _currentRoute.startsWith('$title|$groupTitle|');
              return Theme(
                data: Theme.of(context).copyWith(
                  dividerColor: Colors.transparent,
                  unselectedWidgetColor: Colors.white70,
                ),
                child: Padding(
                  padding: const EdgeInsets.only(left: 12),
                  child: ExpansionTile(
                    tilePadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 0),
                    title: Text(
                      groupTitle,
                      style: TextStyle(
                        color: isGroupExpanded ? Colors.white : Colors.white60,
                        fontWeight: FontWeight.w500,
                        fontSize: 13,
                      ),
                    ),
                    children: items.map((child) {
                      final routeKey = '$title|$groupTitle|$child';
                      final isSelected = _currentRoute == routeKey;
                      return Padding(
                        padding: const EdgeInsets.only(left: 12, right: 8, top: 1, bottom: 1),
                        child: Container(
                          decoration: BoxDecoration(
                            borderRadius: BorderRadius.circular(8),
                            gradient: isSelected
                                ? LinearGradient(
                                    colors: [
                                      const Color(0xFF6366F1).withOpacity(0.18),
                                      const Color(0xFFEC4899).withOpacity(0.04),
                                    ],
                                  )
                                : null,
                            border: isSelected
                                ? Border.all(color: const Color(0xFF6366F1).withOpacity(0.3), width: 1)
                                : null,
                          ),
                          child: ListTile(
                            contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 0),
                            dense: true,
                            leading: Icon(
                              Icons.circle,
                              size: 5,
                              color: isSelected ? const Color(0xFFEC4899) : Colors.white24,
                            ),
                            title: Text(
                              child,
                              style: TextStyle(
                                color: isSelected ? Colors.white : Colors.white54,
                                fontSize: 12,
                                fontWeight: isSelected ? FontWeight.bold : FontWeight.normal,
                              ),
                            ),
                            selected: isSelected,
                            onTap: () {
                              setState(() => _currentRoute = routeKey);
                              if (MediaQuery.of(context).size.width <= 800) Navigator.pop(context);
                            },
                          ),
                        ),
                      );
                    }).toList(),
                  ),
                ),
              );
            }).toList(),
          ),
        ),
      ),
    );
  }

  void _logout(BuildContext context) async {
    await context.read<AuthProvider>().logout();
    if (context.mounted) context.go('/login');
  }
}

class _DashboardHome extends StatefulWidget {
  const _DashboardHome();

  @override
  State<_DashboardHome> createState() => _DashboardHomeState();
}

class _DashboardHomeState extends State<_DashboardHome> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  Map<String, dynamic> _widget = {};
  List<dynamic> _recentRoomPayments = [];

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final resp = await _api.get('/dashboard');
      final widget = (resp is Map && resp['widget'] is Map)
          ? Map<String, dynamic>.from(resp['widget'])
          : <String, dynamic>{};
      final recent = (resp is Map && resp['recentRoomPayments'] is List)
          ? List<dynamic>.from(resp['recentRoomPayments'])
          : <dynamic>[];
      if (!mounted) return;
      setState(() {
        _widget = widget;
        _recentRoomPayments = recent;
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString().replaceFirst('Exception: ', '');
        _loading = false;
      });
    }
  }

  String _v(dynamic v) {
    if (v == null) return '0';
    return v.toString();
  }

  Widget _buildGuestQuickLink(BuildContext context) {
    return Row(mainAxisSize: MainAxisSize.min, children: [
      Expanded(
        child: Material(
          color: Colors.blue.shade50,
          borderRadius: BorderRadius.circular(12),
          child: InkWell(
            borderRadius: BorderRadius.circular(12),
              onTap: () => Navigator.of(context).push(MaterialPageRoute(builder: (_) => GuestListScreen())),
            child: const Padding(
              padding: EdgeInsets.symmetric(horizontal: 16, vertical: 14),
              child: Row(children: [
                Icon(Icons.people, size: 20, color: Colors.blue),
                SizedBox(width: 10),
                Expanded(child: Text('Registered Guests', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 14))),
                Icon(Icons.chevron_right, size: 20, color: Colors.blue),
              ]),
            ),
          ),
        ),
      ),
      const SizedBox(width: 8),
      Expanded(
        child: Material(
          color: Colors.orange.shade50,
          borderRadius: BorderRadius.circular(12),
          child: InkWell(
            borderRadius: BorderRadius.circular(12),
              onTap: () => Navigator.of(context).push(MaterialPageRoute(builder: (_) => InHouseGuestsScreen())),
            child: const Padding(
              padding: EdgeInsets.symmetric(horizontal: 16, vertical: 14),
              child: Row(children: [
                Icon(Icons.meeting_room, size: 20, color: Colors.orange),
                SizedBox(width: 10),
                Expanded(child: Text('In-House Guests', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 14))),
                Icon(Icons.chevron_right, size: 20, color: Colors.orange),
              ]),
            ),
          ),
        ),
      ),
    ]);
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return const Center(child: CircularProgressIndicator());
    }

    return RefreshIndicator(
      onRefresh: _load,
      child: SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const VendorKpiSummaryWidget(),
            const SizedBox(height: 12),
            // Onboarding progress
            const VendorOnboardingBanner(),
            const SizedBox(height: 16),
            // Guest management quick-link
            _buildGuestQuickLink(context),
            const SizedBox(height: 16),
            const Text('Overview', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 24),
            if (_error != null)
              Card(
                color: Colors.red.shade50,
                child: Padding(
                  padding: const EdgeInsets.all(12.0),
                  child: Row(
                    children: [
                      const Icon(Icons.error_outline, color: Colors.red),
                      const SizedBox(width: 8),
                      Expanded(child: Text(_error!, style: const TextStyle(color: Colors.red))),
                      TextButton(onPressed: _load, child: const Text('Retry')),
                    ],
                  ),
                ),
              ),
            if (_error != null) const SizedBox(height: 16),
            GridView.count(
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              crossAxisCount: MediaQuery.of(context).size.width > 800 ? 4 : (MediaQuery.of(context).size.width > 500 ? 2 : 1),
              crossAxisSpacing: 16,
              mainAxisSpacing: 16,
              childAspectRatio: 2,
              children: [
                _StatCard(title: 'Active Bookings', value: _v(_widget['active']), icon: Icons.book_online, color: Colors.blue),
                _StatCard(title: 'Available Today', value: _v(_widget['today_available']), icon: Icons.hotel, color: Colors.green),
                _StatCard(title: 'Booked Today', value: _v(_widget['today_booked']), icon: Icons.event_available, color: Colors.teal),
                _StatCard(title: 'Pending Check-ins', value: _v(_widget['pending_checkin']), icon: Icons.pending_actions, color: Colors.orange),
                _StatCard(title: 'Delayed Checkouts', value: _v(_widget['delayed_checkout']), icon: Icons.warning_amber, color: Colors.deepOrange),
                _StatCard(title: 'Upcoming Check-ins', value: _v(_widget['upcoming_checkin']), icon: Icons.login, color: Colors.indigo),
                _StatCard(title: 'Upcoming Checkouts', value: _v(_widget['upcoming_checkout']), icon: Icons.logout, color: Colors.purple),
                _StatCard(title: 'Total Bookings', value: _v(_widget['total']), icon: Icons.list_alt, color: Colors.blueGrey),
                _StatCard(title: 'Today Restaurant Orders', value: _v(_widget['today_restaurant_orders']), icon: Icons.restaurant, color: Colors.amber),
                _StatCard(title: 'Today Bar Orders', value: _v(_widget['today_bar_orders']), icon: Icons.local_bar, color: Colors.brown),
                _StatCard(title: 'Upcoming Events', value: _v(_widget['upcoming_events']), icon: Icons.event, color: Colors.pink),
                _StatCard(title: 'Low Stock Items', value: _v(_widget['low_stock']), icon: Icons.inventory_2, color: Colors.red),
              ],
            ),
            const SizedBox(height: 32),
            const Text('Recent Room-Charge Payments', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            if (_recentRoomPayments.isEmpty)
              const Card(
                child: Padding(
                  padding: EdgeInsets.all(24),
                  child: Center(child: Text('No recent room-charge payments', style: TextStyle(color: Colors.grey))),
                ),
              )
            else
              Card(
                child: ListView.separated(
                  shrinkWrap: true,
                  physics: const NeverScrollableScrollPhysics(),
                  itemCount: _recentRoomPayments.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final pay = _recentRoomPayments[index] as Map<String, dynamic>;
                    final amount = pay['amount']?.toString() ?? '0';
                    final orderId = pay['restaurant_order_id'] ?? pay['order_id'] ?? pay['id'];
                    final createdAt = pay['created_at']?.toString() ?? '';
                    return ListTile(
                      leading: const CircleAvatar(
                        backgroundColor: Color(0xFFFFE0B2),
                        child: Icon(Icons.restaurant, color: Colors.orange),
                      ),
                      title: Text('Order #$orderId'),
                      subtitle: Text(createdAt),
                      trailing: Text(amount, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                    );
                  },
                ),
              ),
          ],
        ),
      ),
    );
  }
}

class _StatCard extends StatelessWidget {
  final String title;
  final String value;
  final IconData icon;
  final Color color;

  const _StatCard({required this.title, required this.value, required this.icon, required this.color});

  @override
  Widget build(BuildContext context) {
    return Card(
      elevation: 2,
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(color: color.withAlpha(25), borderRadius: BorderRadius.circular(12)),
              child: Icon(icon, color: color, size: 32),
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Text(title, style: const TextStyle(color: Colors.grey, fontSize: 14)),
                  const SizedBox(height: 4),
                  Text(value, style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
