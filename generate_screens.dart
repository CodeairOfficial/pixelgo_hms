import 'dart:io';

void main() async {
  final screens = [
    // Website Builder
    {'name': 'WebsiteDashboardScreen', 'path': 'website/screens/website_dashboard_screen.dart', 'title': 'Website Dashboard'},
    {'name': 'WebsiteSettingsScreen', 'path': 'website/screens/website_settings_screen.dart', 'title': 'Website Settings'},
    {'name': 'WebsitePagesScreen', 'path': 'website/screens/website_pages_screen.dart', 'title': 'Website Pages'},
    {'name': 'WebsiteFeaturesScreen', 'path': 'website/screens/website_features_screen.dart', 'title': 'Website Features'},
    {'name': 'WebsiteTestimonialsScreen', 'path': 'website/screens/website_testimonials_screen.dart', 'title': 'Testimonials'},
    {'name': 'WebsiteSlidersScreen', 'path': 'website/screens/website_sliders_screen.dart', 'title': 'Sliders'},
    {'name': 'WebsiteFaqsScreen', 'path': 'website/screens/website_faqs_screen.dart', 'title': 'FAQs'},
    {'name': 'WebsiteBrandsScreen', 'path': 'website/screens/website_brands_screen.dart', 'title': 'Brands'},

    // Manage Hotel
    {'name': 'HotelSettingsScreen', 'path': 'hotel/screens/hotel_settings_screen.dart', 'title': 'Hotel Settings'},
    {'name': 'PaymentSystemsScreen', 'path': 'hotel/screens/payment_systems_screen.dart', 'title': 'Payment Systems'},
    {'name': 'RoomTypesScreen', 'path': 'hotel/screens/room_types_screen.dart', 'title': 'Room Types'},
    {'name': 'HotelsScreen', 'path': 'hotel/screens/hotels_screen.dart', 'title': 'Manage Hotels'},
    {'name': 'PremiumServicesScreen', 'path': 'hotel/screens/premium_services_screen.dart', 'title': 'Premium Services'},
    {'name': 'CustomDomainsScreen', 'path': 'hotel/screens/custom_domains_screen.dart', 'title': 'Custom Domains'},

    // HRM
    {'name': 'RolesScreen', 'path': 'hrm/screens/roles_screen.dart', 'title': 'Roles'},
    {'name': 'DepartmentsScreen', 'path': 'hrm/screens/departments_screen.dart', 'title': 'Departments'},
    {'name': 'PositionsScreen', 'path': 'hrm/screens/positions_screen.dart', 'title': 'Positions'},
    {'name': 'AttendanceScreen', 'path': 'hrm/screens/attendance_screen.dart', 'title': 'Attendance'},
    {'name': 'PayrollScreen', 'path': 'hrm/screens/payroll_screen.dart', 'title': 'Payroll'},
    {'name': 'LeaveTypesScreen', 'path': 'hrm/screens/leave_types_screen.dart', 'title': 'Leave Types'},
    {'name': 'LeaveRequestsScreen', 'path': 'hrm/screens/leave_requests_screen.dart', 'title': 'Leave Requests'},
    {'name': 'HolidaysScreen', 'path': 'hrm/screens/holidays_screen.dart', 'title': 'Holidays'},
    {'name': 'DutyRosterScreen', 'path': 'hrm/screens/duty_roster_screen.dart', 'title': 'Duty Roster'},

    // Car Parking
    {'name': 'ParkingZonesScreen', 'path': 'parking/screens/parking_zones_screen.dart', 'title': 'Parking Zones'},
    {'name': 'ParkingSlotsScreen', 'path': 'parking/screens/parking_slots_screen.dart', 'title': 'Parking Slots'},
    {'name': 'ParkedVehiclesScreen', 'path': 'parking/screens/parked_vehicles_screen.dart', 'title': 'Parked Vehicles'},
    {'name': 'ParkingHistoryScreen', 'path': 'parking/screens/parking_history_screen.dart', 'title': 'Parking History'},

    // Restaurant missing
    {'name': 'RestaurantGroupsScreen', 'path': 'restaurant/screens/restaurant_groups_screen.dart', 'title': 'Restaurant Groups'},
    {'name': 'RestaurantVariantsScreen', 'path': 'restaurant/screens/restaurant_variants_screen.dart', 'title': 'Restaurant Variants'},
    {'name': 'RestaurantSuppliersScreen', 'path': 'restaurant/screens/restaurant_suppliers_screen.dart', 'title': 'Restaurant Suppliers'},
    {'name': 'RestaurantInventoryItemsScreen', 'path': 'restaurant/screens/restaurant_inventory_items_screen.dart', 'title': 'Inventory Items'},
    {'name': 'RestaurantInventoryMovementsScreen', 'path': 'restaurant/screens/restaurant_inventory_movements_screen.dart', 'title': 'Inventory Movements'},
    {'name': 'RestaurantPurchaseReceiptsScreen', 'path': 'restaurant/screens/restaurant_purchase_receipts_screen.dart', 'title': 'Purchase Receipts'},
    {'name': 'RestaurantWasteLogScreen', 'path': 'restaurant/screens/restaurant_waste_log_screen.dart', 'title': 'Waste Log'},
    {'name': 'RestaurantDamageLogScreen', 'path': 'restaurant/screens/restaurant_damage_log_screen.dart', 'title': 'Damage Log'},
    {'name': 'RestaurantKitchenScreen', 'path': 'restaurant/screens/restaurant_kitchen_screen.dart', 'title': 'Kitchen'},

    // Restaurant Reports
    {'name': 'DailySalesScreen', 'path': 'restaurant/screens/reports/daily_sales_screen.dart', 'title': 'Daily Sales'},
    {'name': 'OrderTypeSummaryScreen', 'path': 'restaurant/screens/reports/order_type_summary_screen.dart', 'title': 'Order Type Summary'},
    {'name': 'TopItemsScreen', 'path': 'restaurant/screens/reports/top_items_screen.dart', 'title': 'Top Items'},
    {'name': 'InventoryConsumptionScreen', 'path': 'restaurant/screens/reports/inventory_consumption_screen.dart', 'title': 'Inventory Consumption'},
    {'name': 'StockOnHandScreen', 'path': 'restaurant/screens/reports/stock_on_hand_screen.dart', 'title': 'Stock on Hand'},
    {'name': 'InventoryMovementReportScreen', 'path': 'restaurant/screens/reports/inventory_movement_report_screen.dart', 'title': 'Inventory Movement'},

    // Operations missing
    {'name': 'HousekeepingTasksScreen', 'path': 'operations/screens/housekeeping_tasks_screen.dart', 'title': 'Housekeeping Tasks'},
    {'name': 'HousekeepingProductsScreen', 'path': 'operations/screens/housekeeping_products_screen.dart', 'title': 'Housekeeping Products'},
    {'name': 'HousekeepingChecklistScreen', 'path': 'operations/screens/housekeeping_checklist_screen.dart', 'title': 'Housekeeping Checklist'},
    {'name': 'CleaningWorkflowsScreen', 'path': 'operations/screens/cleaning_workflows_screen.dart', 'title': 'Cleaning Workflows'},

    // Analytics
    {'name': 'FinancialReportsScreen', 'path': 'analytics/screens/financial_reports_screen.dart', 'title': 'Financial Reports'},
    {'name': 'GuestAnalyticsScreen', 'path': 'analytics/screens/guest_analytics_screen.dart', 'title': 'Guest Analytics'},

    // Integrations
    {'name': 'GoogleMapsIntegrationScreen', 'path': 'integrations/screens/google_maps_screen.dart', 'title': 'Google Maps'},
    {'name': 'WeatherIntegrationScreen', 'path': 'integrations/screens/weather_screen.dart', 'title': 'Weather'},
    {'name': 'WhatsAppIntegrationScreen', 'path': 'integrations/screens/whatsapp_screen.dart', 'title': 'WhatsApp'},

    // Reports
    {'name': 'ReportBookingsScreen', 'path': 'reports/screens/report_bookings_screen.dart', 'title': 'Report Bookings'},
    {'name': 'ReportBookingActionsScreen', 'path': 'reports/screens/report_booking_actions_screen.dart', 'title': 'Booking Actions'},
    {'name': 'ReportTransactionScreen', 'path': 'reports/screens/report_transaction_screen.dart', 'title': 'Transactions'},
    {'name': 'ReportReceivedPaymentsScreen', 'path': 'reports/screens/report_received_payments_screen.dart', 'title': 'Received Payments'},
    {'name': 'ReportReturnedPaymentsScreen', 'path': 'reports/screens/report_returned_payments_screen.dart', 'title': 'Returned Payments'},
    {'name': 'ReportLateCheckoutsScreen', 'path': 'reports/screens/report_late_checkouts_screen.dart', 'title': 'Late Checkouts'},
    {'name': 'ReportWaivedAmountsScreen', 'path': 'reports/screens/report_waived_amounts_screen.dart', 'title': 'Waived Amounts'},
    {'name': 'ReportLoyaltyTrackingScreen', 'path': 'reports/screens/report_loyalty_tracking_screen.dart', 'title': 'Loyalty Tracking'},

    // Other
    {'name': 'SupportTicketsScreen', 'path': 'other/screens/support_tickets_screen.dart', 'title': 'Support Tickets'},
    {'name': 'SubscriptionScreen', 'path': 'other/screens/subscription_screen.dart', 'title': 'Subscription'},
    {'name': 'WithdrawScreen', 'path': 'other/screens/withdraw_screen.dart', 'title': 'Withdraw'},
    {'name': 'KycManagementScreen', 'path': 'other/screens/kyc_management_screen.dart', 'title': 'KYC Management'},
    {'name': 'ChangelogsScreen', 'path': 'other/screens/changelogs_screen.dart', 'title': 'Changelogs'},
  ];

  final basePath = 'e:/hotel/hotel-app/lib/features/owner';

  for (var screen in screens) {
    final path = screen['path']!;
    final name = screen['name']!;
    final title = screen['title']!;
    
    final file = File('$basePath/$path');
    await file.create(recursive: true);
    await file.writeAsString('''import 'package:flutter/material.dart';

class $name extends StatelessWidget {
  const $name({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.build, size: 64, color: Colors.grey),
            const SizedBox(height: 16),
            const Text(
              '$title',
              style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            const Text(
              'This view is currently under development.',
              style: TextStyle(color: Colors.grey),
            ),
          ],
        ),
      ),
    );
  }
}
''');
  }
  print('Generated \${screens.length} screens.');
}