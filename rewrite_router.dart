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
    {'name': 'WebsiteDashboardScreen', 'path': '../../website/screens/website_dashboard_screen.dart', 'route': 'Dashboard', 'group': 'Website Builder'},
    {'name': 'WebsiteSettingsScreen', 'path': '../../website/screens/website_settings_screen.dart', 'route': 'Settings', 'group': 'Website Builder'},
    {'name': 'WebsitePagesScreen', 'path': '../../website/screens/website_pages_screen.dart', 'route': 'Pages', 'group': 'Website Builder'},
    {'name': 'WebsiteFeaturesScreen', 'path': '../../website/screens/website_features_screen.dart', 'route': 'Features', 'group': 'Website Builder'},
    {'name': 'WebsiteTestimonialsScreen', 'path': '../../website/screens/website_testimonials_screen.dart', 'route': 'Testimonials', 'group': 'Website Builder'},
    {'name': 'WebsiteSlidersScreen', 'path': '../../website/screens/website_sliders_screen.dart', 'route': 'Sliders', 'group': 'Website Builder'},
    {'name': 'WebsiteFaqsScreen', 'path': '../../website/screens/website_faqs_screen.dart', 'route': 'FAQs', 'group': 'Website Builder'},
    {'name': 'WebsiteBrandsScreen', 'path': '../../website/screens/website_brands_screen.dart', 'route': 'Brands', 'group': 'Website Builder'},

    // Manage Hotel
    {'name': 'HotelSettingsScreen', 'path': '../../hotel/screens/hotel_settings_screen.dart', 'route': 'Settings', 'group': 'Manage Hotel'},
    {'name': 'PaymentSystemsScreen', 'path': '../../hotel/screens/payment_systems_screen.dart', 'route': 'Payment Systems', 'group': 'Manage Hotel'},
    {'name': 'RoomTypesScreen', 'path': '../../hotel/screens/room_types_screen.dart', 'route': 'Room Types', 'group': 'Manage Hotel'},
    {'name': 'HotelsScreen', 'path': '../../hotel/screens/hotels_screen.dart', 'route': 'Hotels', 'group': 'Manage Hotel'},
    {'name': 'PremiumServicesScreen', 'path': '../../hotel/screens/premium_services_screen.dart', 'route': 'Premium Services', 'group': 'Manage Hotel'},
    {'name': 'CustomDomainsScreen', 'path': '../../hotel/screens/custom_domains_screen.dart', 'route': 'Custom Domains', 'group': 'Manage Hotel'},

    // HRM
    {'name': 'RolesScreen', 'path': '../../hrm/screens/roles_screen.dart', 'route': 'Roles', 'group': 'HRM'},
    {'name': 'DepartmentsScreen', 'path': '../../hrm/screens/departments_screen.dart', 'route': 'Departments', 'group': 'HRM'},
    {'name': 'PositionsScreen', 'path': '../../hrm/screens/positions_screen.dart', 'route': 'Positions', 'group': 'HRM'},
    {'name': 'AttendanceScreen', 'path': '../../hrm/screens/attendance_screen.dart', 'route': 'Attendance', 'group': 'HRM'},
    {'name': 'PayrollScreen', 'path': '../../hrm/screens/payroll_screen.dart', 'route': 'Payroll', 'group': 'HRM'},
    {'name': 'LeaveTypesScreen', 'path': '../../hrm/screens/leave_types_screen.dart', 'route': 'Leave Types', 'group': 'HRM'},
    {'name': 'LeaveRequestsScreen', 'path': '../../hrm/screens/leave_requests_screen.dart', 'route': 'Leave Requests', 'group': 'HRM'},
    {'name': 'HolidaysScreen', 'path': '../../hrm/screens/holidays_screen.dart', 'route': 'Holidays', 'group': 'HRM'},
    {'name': 'DutyRosterScreen', 'path': '../../hrm/screens/duty_roster_screen.dart', 'route': 'Duty Roster', 'group': 'HRM'},

    // Car Parking
    {'name': 'ParkingZonesScreen', 'path': '../../parking/screens/parking_zones_screen.dart', 'route': 'Zones', 'group': 'Car Parking'},
    {'name': 'ParkingSlotsScreen', 'path': '../../parking/screens/parking_slots_screen.dart', 'route': 'Slots', 'group': 'Car Parking'},
    {'name': 'ParkedVehiclesScreen', 'path': '../../parking/screens/parked_vehicles_screen.dart', 'route': 'Parked Vehicles', 'group': 'Car Parking'},
    {'name': 'ParkingHistoryScreen', 'path': '../../parking/screens/parking_history_screen.dart', 'route': 'History', 'group': 'Car Parking'},

    // Manage Bookings
    {'name': 'BookRoomScreen', 'path': '../../bookings/screens/book_room_screen.dart', 'route': 'Book Room', 'group': 'Manage Bookings'},
    {'name': 'AddServiceScreen', 'path': '../../bookings/screens/add_service_screen.dart', 'route': 'Add Service', 'group': 'Manage Bookings'},
    {'name': 'RefundableBookingsScreen', 'path': '../../bookings/screens/refundable_bookings_screen.dart', 'route': 'Refundable', 'group': 'Manage Bookings'},
    {'name': 'DelayedCheckoutScreen', 'path': '../../bookings/screens/delayed_checkout_screen.dart', 'route': 'Delayed Checkout', 'group': 'Manage Bookings'},

    // Restaurant missing
    {'name': 'RestaurantGroupsScreen', 'path': '../../restaurant/screens/restaurant_groups_screen.dart', 'route': 'Groups', 'group': 'Restaurant'},
    {'name': 'RestaurantVariantsScreen', 'path': '../../restaurant/screens/restaurant_variants_screen.dart', 'route': 'Variants', 'group': 'Restaurant'},
    {'name': 'RestaurantSuppliersScreen', 'path': '../../restaurant/screens/restaurant_suppliers_screen.dart', 'route': 'Suppliers', 'group': 'Restaurant'},
    {'name': 'RestaurantInventoryItemsScreen', 'path': '../../restaurant/screens/restaurant_inventory_items_screen.dart', 'route': 'Inventory Items', 'group': 'Restaurant'},
    {'name': 'RestaurantInventoryMovementsScreen', 'path': '../../restaurant/screens/restaurant_inventory_movements_screen.dart', 'route': 'Inventory Movements', 'group': 'Restaurant'},
    {'name': 'RestaurantPurchaseReceiptsScreen', 'path': '../../restaurant/screens/restaurant_purchase_receipts_screen.dart', 'route': 'Purchase Receipts', 'group': 'Restaurant'},
    {'name': 'RestaurantWasteLogScreen', 'path': '../../restaurant/screens/restaurant_waste_log_screen.dart', 'route': 'Waste Log', 'group': 'Restaurant'},
    {'name': 'RestaurantDamageLogScreen', 'path': '../../restaurant/screens/restaurant_damage_log_screen.dart', 'route': 'Damage Log', 'group': 'Restaurant'},
    {'name': 'RestaurantKitchenScreen', 'path': '../../restaurant/screens/restaurant_kitchen_screen.dart', 'route': 'Kitchen', 'group': 'Restaurant'},

    // Restaurant Reports
    {'name': 'DailySalesScreen', 'path': '../../restaurant/screens/reports/daily_sales_screen.dart', 'route': 'Daily Sales', 'group': 'Restaurant Reports'},
    {'name': 'OrderTypeSummaryScreen', 'path': '../../restaurant/screens/reports/order_type_summary_screen.dart', 'route': 'Order Type Summary', 'group': 'Restaurant Reports'},
    {'name': 'TopItemsScreen', 'path': '../../restaurant/screens/reports/top_items_screen.dart', 'route': 'Top Items', 'group': 'Restaurant Reports'},
    {'name': 'InventoryConsumptionScreen', 'path': '../../restaurant/screens/reports/inventory_consumption_screen.dart', 'route': 'Inventory Consumption', 'group': 'Restaurant Reports'},
    {'name': 'StockOnHandScreen', 'path': '../../restaurant/screens/reports/stock_on_hand_screen.dart', 'route': 'Stock on Hand', 'group': 'Restaurant Reports'},
    {'name': 'InventoryMovementReportScreen', 'path': '../../restaurant/screens/reports/inventory_movement_report_screen.dart', 'route': 'Inventory Movement', 'group': 'Restaurant Reports'},

    // Operations missing
    {'name': 'HousekeepingTasksScreen', 'path': '../../operations/screens/housekeeping_tasks_screen.dart', 'route': 'Tasks', 'group': 'Operations'},
    {'name': 'HousekeepingProductsScreen', 'path': '../../operations/screens/housekeeping_products_screen.dart', 'route': 'Products', 'group': 'Operations'},
    {'name': 'HousekeepingChecklistScreen', 'path': '../../operations/screens/housekeeping_checklist_screen.dart', 'route': 'Checklist', 'group': 'Operations'},
    {'name': 'CleaningWorkflowsScreen', 'path': '../../operations/screens/cleaning_workflows_screen.dart', 'route': 'Cleaning Workflows', 'group': 'Operations'},

    // Analytics
    {'name': 'FinancialReportsScreen', 'path': '../../analytics/screens/financial_reports_screen.dart', 'route': 'Financial Reports', 'group': 'Analytics'},
    {'name': 'GuestAnalyticsScreen', 'path': '../../analytics/screens/guest_analytics_screen.dart', 'route': 'Guest Analytics', 'group': 'Analytics'},

    // Integrations
    {'name': 'GoogleMapsIntegrationScreen', 'path': '../../integrations/screens/google_maps_screen.dart', 'route': 'Google Maps', 'group': 'Integrations'},
    {'name': 'WeatherIntegrationScreen', 'path': '../../integrations/screens/weather_screen.dart', 'route': 'Weather', 'group': 'Integrations'},
    {'name': 'WhatsAppIntegrationScreen', 'path': '../../integrations/screens/whatsapp_screen.dart', 'route': 'WhatsApp', 'group': 'Integrations'},

    // Reports
    {'name': 'ReportBookingsScreen', 'path': '../../reports/screens/report_bookings_screen.dart', 'route': 'Bookings', 'group': 'Reports'},
    {'name': 'ReportBookingActionsScreen', 'path': '../../reports/screens/report_booking_actions_screen.dart', 'route': 'Booking Actions', 'group': 'Reports'},
    {'name': 'ReportTransactionScreen', 'path': '../../reports/screens/report_transaction_screen.dart', 'route': 'Transaction', 'group': 'Reports'},
    {'name': 'ReportReceivedPaymentsScreen', 'path': '../../reports/screens/report_received_payments_screen.dart', 'route': 'Received Payments', 'group': 'Reports'},
    {'name': 'ReportReturnedPaymentsScreen', 'path': '../../reports/screens/report_returned_payments_screen.dart', 'route': 'Returned Payments', 'group': 'Reports'},
    {'name': 'ReportLateCheckoutsScreen', 'path': '../../reports/screens/report_late_checkouts_screen.dart', 'route': 'Late Checkouts', 'group': 'Reports'},
    {'name': 'ReportWaivedAmountsScreen', 'path': '../../reports/screens/report_waived_amounts_screen.dart', 'route': 'Waived Amounts', 'group': 'Reports'},
    {'name': 'ReportLoyaltyTrackingScreen', 'path': '../../reports/screens/report_loyalty_tracking_screen.dart', 'route': 'Loyalty Tracking', 'group': 'Reports'},

    // Other
    {'name': 'SupportTicketsScreen', 'path': '../../other/screens/support_tickets_screen.dart', 'route': 'Support tickets', 'group': 'Other'},
    {'name': 'SubscriptionScreen', 'path': '../../other/screens/subscription_screen.dart', 'route': 'Subscription', 'group': 'Other'},
    {'name': 'WithdrawScreen', 'path': '../../other/screens/withdraw_screen.dart', 'route': 'Withdraw', 'group': 'Other'},
    {'name': 'KycManagementScreen', 'path': '../../other/screens/kyc_management_screen.dart', 'route': 'KYC Management', 'group': 'Other'},
    {'name': 'ChangelogsScreen', 'path': '../../other/screens/changelogs_screen.dart', 'route': 'Changelogs', 'group': 'Other'},
  ];

  String imports = "import 'package:flutter/material.dart';\\nimport 'package:go_router/go_router.dart';\\nimport 'package:provider/provider.dart';\\nimport '../../../auth/providers/auth_provider.dart';\\n";
  Set<String> addedImports = {};
  for (var screen in screens) {
    if (screen['path'] != '' && !addedImports.contains(screen['path'])) {
      imports += "import '\${screen['path']}';\\n";
      addedImports.add(screen['path']!);
    }
  }

  String switchCases = "";
  for (var screen in screens) {
    String caseKey = screen['group'] == '' ? screen['route']! : "\${screen['group']}|\${screen['route']}";
    String widgetCall = screen['name']!.endsWith(')') ? screen['name']! : "\${screen['name']}()";
    if (widgetCall == '_DashboardHome()') widgetCall = 'const _DashboardHome()';
    if (!widgetCall.contains('(') && !widgetCall.contains('const')) {
      widgetCall = 'const ' + widgetCall + '()';
    } else if (widgetCall.contains('(') && !widgetCall.contains('const')) {
      // it's already instantiated or has const in my map, wait, I will just make it const if possible, but let's just do:
      if (!widgetCall.startsWith('const ') && !widgetCall.contains('status:')) {
        widgetCall = 'const ' + widgetCall;
      }
    }
    switchCases += "      case '\$caseKey': bodyContent = \$widgetCall; break;\\n";
  }

  String fullFile = '''\$imports

class OwnerDashboardScreen extends StatefulWidget {
  const OwnerDashboardScreen({super.key});

  @override
  State<OwnerDashboardScreen> createState() => _OwnerDashboardScreenState();
}

class _OwnerDashboardScreenState extends State<OwnerDashboardScreen> {
  String _currentRoute = 'Dashboard';

  @override
  Widget build(BuildContext context) {
    final isDesktop = MediaQuery.of(context).size.width > 800;

    Widget bodyContent;
    switch (_currentRoute) {
\$switchCases      default: bodyContent = Center(child: Text('Placeholder for \\\$_currentRoute'));
    }

    if (isDesktop) {
      return Scaffold(
        body: Row(
          children: [
            SizedBox(
              width: 280,
              child: _buildSidebar(),
            ),
            Expanded(child: bodyContent),
          ],
        ),
      );
    }

    return Scaffold(
      appBar: AppBar(
        title: Text(_currentRoute.split('|').last),
        actions: [
          IconButton(icon: const Icon(Icons.logout), onPressed: () => _logout(context)),
        ],
      ),
      drawer: Drawer(child: _buildSidebar()),
      body: bodyContent,
    );
  }

  Widget _buildSidebar() {
    return Container(
      color: Colors.white,
      child: ListView(
        children: [
          const DrawerHeader(
            decoration: BoxDecoration(color: Colors.blue),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisAlignment: MainAxisAlignment.end,
              children: [
                Icon(Icons.hotel, color: Colors.white, size: 48),
                SizedBox(height: 8),
                Text('Vendor Workspace', style: TextStyle(color: Colors.white, fontSize: 24)),
              ],
            ),
          ),
          _buildNavItem('Dashboard', Icons.dashboard),
          _buildNavGroup('Website Builder', Icons.globe, ['Dashboard', 'Settings', 'Pages', 'Features', 'Testimonials', 'Sliders', 'FAQs', 'Brands']),
          _buildNavGroup('Manage Hotel', Icons.hotel, ['Settings', 'Payment Systems', 'Room Types', 'Hotels', 'Room', 'Premium Services', 'Custom Domains']),
          _buildNavGroup('HRM', Icons.people, ['Staff', 'Roles', 'Departments', 'Positions', 'Attendance', 'Payroll', 'Leave Types', 'Leave Requests', 'Holidays', 'Duty Roster']),
          _buildNavGroup('Car Parking', Icons.local_parking, ['Zones', 'Slots', 'Parked Vehicles', 'History']),
          _buildNavGroup('Manage Bookings', Icons.book_online, ['Book Room', 'Add Service', 'Active Bookings', 'Checked Out', 'Canceled', 'Refundable', 'Delayed Checkout', 'All Bookings']),
          _buildNavGroup('Restaurant', Icons.restaurant, ['POS', 'Live Orders', 'Kitchen', 'Orders', 'Areas', 'Tables', 'Categories', 'Groups', 'Items', 'Variants', 'Suppliers', 'Inventory Items', 'Inventory Movements', 'Purchase Receipts', 'Waste Log', 'Damage Log']),
          _buildNavGroup('Restaurant Reports', Icons.analytics, ['Daily Sales', 'Order Type Summary', 'Top Items', 'Inventory Consumption', 'Stock on Hand', 'Inventory Movement']),
          _buildNavGroup('Event & Banquets', Icons.event, ['Event Bookings', 'Manage Venues', 'Manage Packages']),
          _buildNavGroup('Bar Operations', Icons.local_bar, ['Bar POS', 'Bar Orders', 'Inventory']),
          _buildNavGroup('Operations', Icons.cleaning_services, ['Housekeeping', 'Tasks', 'Products', 'Checklist', 'Laundry', 'Cleaning Workflows', 'Maintenance']),
          _buildNavGroup('Analytics', Icons.pie_chart, ['Financial Reports', 'Guest Analytics']),
          _buildNavGroup('Integrations', Icons.integration_instructions, ['Google Maps', 'Weather', 'WhatsApp']),
          _buildNavGroup('Reports', Icons.receipt_long, ['Bookings', 'Booking Actions', 'Transaction', 'Received Payments', 'Returned Payments', 'Late Checkouts', 'Waived Amounts', 'Loyalty Tracking']),
          _buildNavGroup('Other', Icons.more_horiz, ['Support tickets', 'Subscription', 'Withdraw', 'KYC Management', 'Changelogs']),
          const Divider(),
          ListTile(
            leading: const Icon(Icons.logout, color: Colors.red),
            title: const Text('Logout', style: TextStyle(color: Colors.red)),
            onTap: () => _logout(context),
          )
        ],
      ),
    );
  }

  Widget _buildNavItem(String title, IconData icon) {
    return ListTile(
      leading: Icon(icon, color: _currentRoute == title ? Colors.blue : Colors.grey),
      title: Text(title, style: TextStyle(color: _currentRoute == title ? Colors.blue : Colors.black, fontWeight: _currentRoute == title ? FontWeight.bold : FontWeight.normal)),
      onTap: () {
        setState(() => _currentRoute = title);
        if (MediaQuery.of(context).size.width <= 800) Navigator.pop(context);
      },
    );
  }

  Widget _buildNavGroup(String title, IconData icon, List<String> children) {
    return ExpansionTile(
      leading: Icon(icon),
      title: Text(title, style: const TextStyle(fontWeight: FontWeight.bold)),
      children: children.map((child) {
        final routeKey = '\$title|\$child';
        return ListTile(
          contentPadding: const EdgeInsets.only(left: 56),
          title: Text(child, style: TextStyle(color: _currentRoute == routeKey || _currentRoute == child ? Colors.blue : Colors.black54)),
          onTap: () {
            setState(() => _currentRoute = routeKey);
            if (MediaQuery.of(context).size.width <= 800) Navigator.pop(context);
          },
        );
      }).toList(),
    );
  }

  void _logout(BuildContext context) async {
    await context.read<AuthProvider>().logout();
    if (context.mounted) context.go('/login');
  }
}

class _DashboardHome extends StatelessWidget {
  const _DashboardHome();

  @override
  Widget build(BuildContext context) {
    return SingleChildScrollView(
      padding: const EdgeInsets.all(24.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('Overview', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
          const SizedBox(height: 24),
          GridView.count(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            crossAxisCount: MediaQuery.of(context).size.width > 800 ? 4 : (MediaQuery.of(context).size.width > 500 ? 2 : 1),
            crossAxisSpacing: 16,
            mainAxisSpacing: 16,
            childAspectRatio: 2,
            children: [
              _StatCard(title: 'Active Bookings', value: '45', icon: Icons.book_online, color: Colors.blue),
              _StatCard(title: 'Available Rooms', value: '12', icon: Icons.hotel, color: Colors.green),
              _StatCard(title: 'POS Revenue', value: '\\\$1,240', icon: Icons.attach_money, color: Colors.orange),
              _StatCard(title: 'Pending Requests', value: '8', icon: Icons.pending_actions, color: Colors.purple),
            ],
          ),
          const SizedBox(height: 32),
          const Text('Recent POS Orders', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
          const SizedBox(height: 16),
          Card(
            child: ListView.separated(
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              itemCount: 5,
              separatorBuilder: (context, index) => const Divider(height: 1),
              itemBuilder: (context, index) {
                return ListTile(
                  leading: CircleAvatar(
                    backgroundColor: index % 2 == 0 ? Colors.orange.shade100 : Colors.purple.shade100,
                    child: Icon(index % 2 == 0 ? Icons.restaurant : Icons.local_bar, color: index % 2 == 0 ? Colors.orange : Colors.purple),
                  ),
                  title: Text('Order #\${1000 + index}'),
                  subtitle: Text(index % 2 == 0 ? 'Table 4 • 3 Items' : 'Walk-in • 2 Drinks'),
                  trailing: const Text('\\\$45.00', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                );
              },
            ),
          )
        ],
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
              decoration: BoxDecoration(color: color.withOpacity(0.1), borderRadius: BorderRadius.circular(12)),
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
''';

  final file = File('e:/hotel/hotel-app/lib/features/owner/dashboard/screens/owner_dashboard_screen.dart');
  await file.writeAsString(fullFile);
  print('Rewrote owner_dashboard_screen.dart completely.');
}