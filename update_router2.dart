import 'dart:io';

void main() async {
  final screens = [
    // Existing Screens
    {'name': '_DashboardHome', 'path': '', 'route': 'Dashboard', 'group': ''},
    {'name': 'OwnerRoomsScreen', 'path': '../../rooms/screens/owner_rooms_screen.dart', 'route': 'Room', 'group': 'Manage Hotel'},
    {'name': 'RestaurantPosScreen', 'path': '../../restaurant/screens/restaurant_pos_screen.dart', 'route': 'POS', 'group': 'Restaurant'},
    {'name': 'HrmScreen', 'path': '../../hrm/screens/hrm_screen.dart', 'route': 'Staff', 'group': 'HRM'},
    {'name': "OwnerBookingsScreen(status: 'active')", 'path': '../../bookings/screens/owner_bookings_screen.dart', 'route': 'Active Bookings', 'group': 'Manage Bookings'},
    {'name': "OwnerBookingsScreen(status: 'all')", 'path': '../../bookings/screens/owner_bookings_screen.dart', 'route': 'All Bookings', 'group': 'Manage Bookings'},
    {'name': "OwnerBookingsScreen(status: 'canceled')", 'path': '../../bookings/screens/owner_bookings_screen.dart', 'route': 'Canceled', 'group': 'Manage Bookings'},
    {'name': "OwnerBookingsScreen(status: 'checkout')", 'path': '../../bookings/screens/owner_bookings_screen.dart', 'route': 'Checked Out', 'group': 'Manage Bookings'},
    {'name': 'EventVenuesScreen', 'path': '../../events/screens/event_venues_screen.dart', 'route': 'Manage Venues', 'group': 'Event & Banquets'},
    {'name': 'EventPackagesScreen', 'path': '../../events/screens/event_packages_screen.dart', 'route': 'Manage Packages', 'group': 'Event & Banquets'},
    {'name': 'EventBookingsScreen', 'path': '../../events/screens/event_bookings_screen.dart', 'route': 'Event Bookings', 'group': 'Event & Banquets'},
    {'name': 'RestaurantAreasScreen', 'path': '../../restaurant/screens/restaurant_areas_screen.dart', 'route': 'Areas', 'group': 'Restaurant'},
    {'name': 'RestaurantTablesScreen', 'path': '../../restaurant/screens/restaurant_tables_screen.dart', 'route': 'Tables', 'group': 'Restaurant'},
    {'name': 'RestaurantCategoriesScreen', 'path': '../../restaurant/screens/restaurant_categories_screen.dart', 'route': 'Categories', 'group': 'Restaurant'},
    {'name': 'RestaurantItemsScreen', 'path': '../../restaurant/screens/restaurant_items_screen.dart', 'route': 'Items', 'group': 'Restaurant'},
    {'name': 'RestaurantOrdersScreen(isLive: true)', 'path': '../../restaurant/screens/restaurant_orders_screen.dart', 'route': 'Live Orders', 'group': 'Restaurant'},
    {'name': 'RestaurantOrdersScreen(isLive: false)', 'path': '../../restaurant/screens/restaurant_orders_screen.dart', 'route': 'Orders', 'group': 'Restaurant'},
    {'name': 'BarItemsScreen', 'path': '../../bar/screens/bar_items_screen.dart', 'route': 'Inventory', 'group': 'Bar Operations'},
    {'name': 'BarOrdersScreen', 'path': '../../bar/screens/bar_orders_screen.dart', 'route': 'Bar Orders', 'group': 'Bar Operations'},
    {'name': 'HousekeepingScreen', 'path': '../../operations/screens/housekeeping_screen.dart', 'route': 'Housekeeping', 'group': 'Operations'},
    {'name': 'LaundryScreen', 'path': '../../operations/screens/laundry_screen.dart', 'route': 'Laundry', 'group': 'Operations'},
    {'name': 'MaintenanceScreen', 'path': '../../operations/screens/maintenance_screen.dart', 'route': 'Maintenance', 'group': 'Operations'},

    // Website Builder
    {'name': 'WebsiteDashboardScreen()', 'path': '../../website/screens/website_dashboard_screen.dart', 'route': 'Dashboard', 'group': 'Website Builder'},
    {'name': 'WebsiteSettingsScreen()', 'path': '../../website/screens/website_settings_screen.dart', 'route': 'Settings', 'group': 'Website Builder'},
    {'name': 'WebsitePagesScreen()', 'path': '../../website/screens/website_pages_screen.dart', 'route': 'Pages', 'group': 'Website Builder'},
    {'name': 'WebsiteFeaturesScreen()', 'path': '../../website/screens/website_features_screen.dart', 'route': 'Features', 'group': 'Website Builder'},
    {'name': 'WebsiteTestimonialsScreen()', 'path': '../../website/screens/website_testimonials_screen.dart', 'route': 'Testimonials', 'group': 'Website Builder'},
    {'name': 'WebsiteSlidersScreen()', 'path': '../../website/screens/website_sliders_screen.dart', 'route': 'Sliders', 'group': 'Website Builder'},
    {'name': 'WebsiteFaqsScreen()', 'path': '../../website/screens/website_faqs_screen.dart', 'route': 'FAQs', 'group': 'Website Builder'},
    {'name': 'WebsiteBrandsScreen()', 'path': '../../website/screens/website_brands_screen.dart', 'route': 'Brands', 'group': 'Website Builder'},

    // Manage Hotel
    {'name': 'HotelSettingsScreen()', 'path': '../../hotel/screens/hotel_settings_screen.dart', 'route': 'Settings', 'group': 'Manage Hotel'},
    {'name': 'PaymentSystemsScreen()', 'path': '../../hotel/screens/payment_systems_screen.dart', 'route': 'Payment Systems', 'group': 'Manage Hotel'},
    {'name': 'RoomTypesScreen()', 'path': '../../hotel/screens/room_types_screen.dart', 'route': 'Room Types', 'group': 'Manage Hotel'},
    {'name': 'HotelsScreen()', 'path': '../../hotel/screens/hotels_screen.dart', 'route': 'Hotels', 'group': 'Manage Hotel'},
    {'name': 'PremiumServicesScreen()', 'path': '../../hotel/screens/premium_services_screen.dart', 'route': 'Premium Services', 'group': 'Manage Hotel'},
    {'name': 'CustomDomainsScreen()', 'path': '../../hotel/screens/custom_domains_screen.dart', 'route': 'Custom Domains', 'group': 'Manage Hotel'},

    // HRM
    {'name': 'RolesScreen()', 'path': '../../hrm/screens/roles_screen.dart', 'route': 'Roles', 'group': 'HRM'},
    {'name': 'DepartmentsScreen()', 'path': '../../hrm/screens/departments_screen.dart', 'route': 'Departments', 'group': 'HRM'},
    {'name': 'PositionsScreen()', 'path': '../../hrm/screens/positions_screen.dart', 'route': 'Positions', 'group': 'HRM'},
    {'name': 'AttendanceScreen()', 'path': '../../hrm/screens/attendance_screen.dart', 'route': 'Attendance', 'group': 'HRM'},
    {'name': 'PayrollScreen()', 'path': '../../hrm/screens/payroll_screen.dart', 'route': 'Payroll', 'group': 'HRM'},
    {'name': 'LeaveTypesScreen()', 'path': '../../hrm/screens/leave_types_screen.dart', 'route': 'Leave Types', 'group': 'HRM'},
    {'name': 'LeaveRequestsScreen()', 'path': '../../hrm/screens/leave_requests_screen.dart', 'route': 'Leave Requests', 'group': 'HRM'},
    {'name': 'HolidaysScreen()', 'path': '../../hrm/screens/holidays_screen.dart', 'route': 'Holidays', 'group': 'HRM'},
    {'name': 'DutyRosterScreen()', 'path': '../../hrm/screens/duty_roster_screen.dart', 'route': 'Duty Roster', 'group': 'HRM'},

    // Car Parking
    {'name': 'ParkingZonesScreen()', 'path': '../../parking/screens/parking_zones_screen.dart', 'route': 'Zones', 'group': 'Car Parking'},
    {'name': 'ParkingSlotsScreen()', 'path': '../../parking/screens/parking_slots_screen.dart', 'route': 'Slots', 'group': 'Car Parking'},
    {'name': 'ParkedVehiclesScreen()', 'path': '../../parking/screens/parked_vehicles_screen.dart', 'route': 'Parked Vehicles', 'group': 'Car Parking'},
    {'name': 'ParkingHistoryScreen()', 'path': '../../parking/screens/parking_history_screen.dart', 'route': 'History', 'group': 'Car Parking'},

    // Manage Bookings
    {'name': 'BookRoomScreen()', 'path': '../../bookings/screens/book_room_screen.dart', 'route': 'Book Room', 'group': 'Manage Bookings'},
    {'name': 'AddServiceScreen()', 'path': '../../bookings/screens/add_service_screen.dart', 'route': 'Add Service', 'group': 'Manage Bookings'},
    {'name': 'RefundableBookingsScreen()', 'path': '../../bookings/screens/refundable_bookings_screen.dart', 'route': 'Refundable', 'group': 'Manage Bookings'},
    {'name': 'DelayedCheckoutScreen()', 'path': '../../bookings/screens/delayed_checkout_screen.dart', 'route': 'Delayed Checkout', 'group': 'Manage Bookings'},

    // Restaurant missing
    {'name': 'RestaurantGroupsScreen()', 'path': '../../restaurant/screens/restaurant_groups_screen.dart', 'route': 'Groups', 'group': 'Restaurant'},
    {'name': 'RestaurantVariantsScreen()', 'path': '../../restaurant/screens/restaurant_variants_screen.dart', 'route': 'Variants', 'group': 'Restaurant'},
    {'name': 'RestaurantSuppliersScreen()', 'path': '../../restaurant/screens/restaurant_suppliers_screen.dart', 'route': 'Suppliers', 'group': 'Restaurant'},
    {'name': 'RestaurantInventoryItemsScreen()', 'path': '../../restaurant/screens/restaurant_inventory_items_screen.dart', 'route': 'Inventory Items', 'group': 'Restaurant'},
    {'name': 'RestaurantInventoryMovementsScreen()', 'path': '../../restaurant/screens/restaurant_inventory_movements_screen.dart', 'route': 'Inventory Movements', 'group': 'Restaurant'},
    {'name': 'RestaurantPurchaseReceiptsScreen()', 'path': '../../restaurant/screens/restaurant_purchase_receipts_screen.dart', 'route': 'Purchase Receipts', 'group': 'Restaurant'},
    {'name': 'RestaurantWasteLogScreen()', 'path': '../../restaurant/screens/restaurant_waste_log_screen.dart', 'route': 'Waste Log', 'group': 'Restaurant'},
    {'name': 'RestaurantDamageLogScreen()', 'path': '../../restaurant/screens/restaurant_damage_log_screen.dart', 'route': 'Damage Log', 'group': 'Restaurant'},
    {'name': 'RestaurantKitchenScreen()', 'path': '../../restaurant/screens/restaurant_kitchen_screen.dart', 'route': 'Kitchen', 'group': 'Restaurant'},

    // Restaurant Reports
    {'name': 'DailySalesScreen()', 'path': '../../restaurant/screens/reports/daily_sales_screen.dart', 'route': 'Daily Sales', 'group': 'Restaurant Reports'},
    {'name': 'OrderTypeSummaryScreen()', 'path': '../../restaurant/screens/reports/order_type_summary_screen.dart', 'route': 'Order Type Summary', 'group': 'Restaurant Reports'},
    {'name': 'TopItemsScreen()', 'path': '../../restaurant/screens/reports/top_items_screen.dart', 'route': 'Top Items', 'group': 'Restaurant Reports'},
    {'name': 'InventoryConsumptionScreen()', 'path': '../../restaurant/screens/reports/inventory_consumption_screen.dart', 'route': 'Inventory Consumption', 'group': 'Restaurant Reports'},
    {'name': 'StockOnHandScreen()', 'path': '../../restaurant/screens/reports/stock_on_hand_screen.dart', 'route': 'Stock on Hand', 'group': 'Restaurant Reports'},
    {'name': 'InventoryMovementReportScreen()', 'path': '../../restaurant/screens/reports/inventory_movement_report_screen.dart', 'route': 'Inventory Movement', 'group': 'Restaurant Reports'},

    // Operations missing
    {'name': 'HousekeepingTasksScreen()', 'path': '../../operations/screens/housekeeping_tasks_screen.dart', 'route': 'Tasks', 'group': 'Operations'},
    {'name': 'HousekeepingProductsScreen()', 'path': '../../operations/screens/housekeeping_products_screen.dart', 'route': 'Products', 'group': 'Operations'},
    {'name': 'HousekeepingChecklistScreen()', 'path': '../../operations/screens/housekeeping_checklist_screen.dart', 'route': 'Checklist', 'group': 'Operations'},
    {'name': 'CleaningWorkflowsScreen()', 'path': '../../operations/screens/cleaning_workflows_screen.dart', 'route': 'Cleaning Workflows', 'group': 'Operations'},

    // Analytics
    {'name': 'FinancialReportsScreen()', 'path': '../../analytics/screens/financial_reports_screen.dart', 'route': 'Financial Reports', 'group': 'Analytics'},
    {'name': 'GuestAnalyticsScreen()', 'path': '../../analytics/screens/guest_analytics_screen.dart', 'route': 'Guest Analytics', 'group': 'Analytics'},

    // Integrations
    {'name': 'GoogleMapsIntegrationScreen()', 'path': '../../integrations/screens/google_maps_screen.dart', 'route': 'Google Maps', 'group': 'Integrations'},
    {'name': 'WeatherIntegrationScreen()', 'path': '../../integrations/screens/weather_screen.dart', 'route': 'Weather', 'group': 'Integrations'},
    {'name': 'WhatsAppIntegrationScreen()', 'path': '../../integrations/screens/whatsapp_screen.dart', 'route': 'WhatsApp', 'group': 'Integrations'},

    // Reports
    {'name': 'ReportBookingsScreen()', 'path': '../../reports/screens/report_bookings_screen.dart', 'route': 'Bookings', 'group': 'Reports'},
    {'name': 'ReportBookingActionsScreen()', 'path': '../../reports/screens/report_booking_actions_screen.dart', 'route': 'Booking Actions', 'group': 'Reports'},
    {'name': 'ReportTransactionScreen()', 'path': '../../reports/screens/report_transaction_screen.dart', 'route': 'Transaction', 'group': 'Reports'},
    {'name': 'ReportReceivedPaymentsScreen()', 'path': '../../reports/screens/report_received_payments_screen.dart', 'route': 'Received Payments', 'group': 'Reports'},
    {'name': 'ReportReturnedPaymentsScreen()', 'path': '../../reports/screens/report_returned_payments_screen.dart', 'route': 'Returned Payments', 'group': 'Reports'},
    {'name': 'ReportLateCheckoutsScreen()', 'path': '../../reports/screens/report_late_checkouts_screen.dart', 'route': 'Late Checkouts', 'group': 'Reports'},
    {'name': 'ReportWaivedAmountsScreen()', 'path': '../../reports/screens/report_waived_amounts_screen.dart', 'route': 'Waived Amounts', 'group': 'Reports'},
    {'name': 'ReportLoyaltyTrackingScreen()', 'path': '../../reports/screens/report_loyalty_tracking_screen.dart', 'route': 'Loyalty Tracking', 'group': 'Reports'},

    // Other
    {'name': 'SupportTicketsScreen()', 'path': '../../other/screens/support_tickets_screen.dart', 'route': 'Support tickets', 'group': 'Other'},
    {'name': 'SubscriptionScreen()', 'path': '../../other/screens/subscription_screen.dart', 'route': 'Subscription', 'group': 'Other'},
    {'name': 'WithdrawScreen()', 'path': '../../other/screens/withdraw_screen.dart', 'route': 'Withdraw', 'group': 'Other'},
    {'name': 'KycManagementScreen()', 'path': '../../other/screens/kyc_management_screen.dart', 'route': 'KYC Management', 'group': 'Other'},
    {'name': 'ChangelogsScreen()', 'path': '../../other/screens/changelogs_screen.dart', 'route': 'Changelogs', 'group': 'Other'},
  ];

  final file = File('e:/hotel/hotel-app/lib/features/owner/dashboard/screens/owner_dashboard_screen.dart');
  var content = await file.readAsString();

  String imports = "";
  for (var screen in screens) {
    if (screen['path'] != '' && !content.contains(screen['path']!)) {
      imports += "import '\${screen['path']}';\\n";
    }
  }

  // Find switch block and replace
  String switchBlock = "switch (_currentRoute) {\\n";
  for (var screen in screens) {
    String caseName = screen['group'] == '' ? screen['route']! : "\${screen['group']}|\${screen['route']}";
    String widgetName = screen['name']!.endsWith(')') ? screen['name']! : "\${screen['name']}()";
    switchBlock += "      case '\$caseName': bodyContent = const \$widgetName; break;\\n";
  }
  switchBlock += "      default: bodyContent = Center(child: Text('Placeholder for \\\$_currentRoute'));\\n    }";

  final switchRegex = RegExp(r"switch \(_currentRoute\) \{.*?default: bodyContent = Center\(child: Text\('Placeholder for \$_currentRoute'\)\);\n    \}", dotAll: true);
  content = content.replaceFirst(switchRegex, switchBlock);

  // If imports already exist but are messy, we'll just insert them. Wait, earlier I did this:
  // content = content.replaceFirst("import 'package:flutter/material.dart';", "import 'package:flutter/material.dart';\\n\$imports");
  // Let's not duplicate imports. 

  await file.writeAsString(content);
  print('Updated owner_dashboard_screen.dart successfully.');
}