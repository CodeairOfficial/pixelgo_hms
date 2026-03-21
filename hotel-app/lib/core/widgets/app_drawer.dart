import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';

class AppDrawer extends ConsumerWidget {
  const AppDrawer({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final authState = ref.watch(authProvider);
    final user = authState.value;
    final isOwner = user?.role == null;
    
    // Define menu structure based on Web Dashboard (sidenav.blade.php)
    final menuItems = [
      _MenuItem(title: 'Dashboard', icon: Icons.dashboard, route: '/dashboard'),
      _MenuItem(title: 'Book Room', icon: Icons.bookmark_add, route: '/bookings/create'),
      _MenuItem(title: 'Add Service', icon: Icons.add_circle, route: '/bookings/add-service'),
      _MenuItem(title: 'How to Use', icon: Icons.book_online, route: '/documentation'),
      
      _MenuItem(
        title: 'Website Builder',
        icon: Icons.web,
        children: [
          _MenuItem(title: 'Dashboard', route: '/website/dashboard'),
          _MenuItem(title: 'Settings', route: '/website/settings'),
          _MenuItem(title: 'Pages', route: '/website/pages'),
          _MenuItem(title: 'Features', route: '/website/features'),
          _MenuItem(title: 'Testimonials', route: '/website/testimonials'),
          _MenuItem(title: 'Sliders', route: '/website/sliders'),
          _MenuItem(title: 'FAQs', route: '/website/faqs'),
          _MenuItem(title: 'Brands', route: '/website/brands'),
        ],
      ),

      _MenuItem(
        title: 'Manage Hotel',
        icon: Icons.hotel,
        children: [
          _MenuItem(title: 'Settings', route: '/hotel/settings'),
          _MenuItem(title: 'Payment Systems', route: '/hotel/payment-systems'),
          _MenuItem(title: 'Room Types', route: '/room-types'),
          _MenuItem(title: 'Hotels', route: '/hotels'),
          _MenuItem(title: 'Room', route: '/rooms'),
          _MenuItem(title: 'Premium Services', route: '/services'),
          _MenuItem(title: 'Custom Domains', route: '/hotel/domains'),
        ],
      ),

      _MenuItem(
        title: 'HRM',
        icon: Icons.people,
        children: [
          _MenuItem(title: 'Staff', route: '/hrm/staff'),
          _MenuItem(title: 'Roles', route: '/hrm/roles'),
          _MenuItem(title: 'Departments', route: '/hrm/departments'),
          _MenuItem(title: 'Positions', route: '/hrm/positions'),
          _MenuItem(title: 'Attendance', route: '/hrm/attendance'),
          _MenuItem(title: 'Payroll', route: '/hrm/payroll'),
          _MenuItem(title: 'Leave Types', route: '/hrm/leave-types'),
          _MenuItem(title: 'Leave Requests', route: '/hrm/leave-requests'),
          _MenuItem(title: 'Holidays', route: '/hrm/holidays'),
          _MenuItem(title: 'Duty Roster', route: '/hrm/roster'),
        ],
      ),

      _MenuItem(
        title: 'Car Parking',
        icon: Icons.local_parking,
        children: [
          _MenuItem(title: 'Zones', route: '/parking/zones'),
          _MenuItem(title: 'Slots', route: '/parking/slots'),
          _MenuItem(title: 'Parked Vehicles', route: '/parking/vehicles'),
          _MenuItem(title: 'History', route: '/parking/history'),
        ],
      ),

      _MenuItem(title: 'Additional Features', icon: Icons.star, route: '/pricing'),

      _MenuItem(
        title: 'Manage Bookings',
        icon: Icons.book,
        children: [
          _MenuItem(title: 'Active Bookings', route: '/bookings/active'),
          _MenuItem(title: 'Checked Out Bookings', route: '/bookings/checked-out'),
          _MenuItem(title: 'Canceled Bookings', route: '/bookings/canceled'),
          _MenuItem(title: 'Refundable Bookings', route: '/bookings/refundable'),
          _MenuItem(title: 'Delayed Checkout', route: '/bookings/delayed'),
          _MenuItem(title: 'All Bookings', route: '/bookings/all'),
        ],
      ),

      _MenuItem(
        title: 'Manage Restaurant',
        icon: Icons.restaurant,
        children: [
          _MenuItem(title: 'Areas', route: '/restaurant/areas'),
          _MenuItem(title: 'Tables', route: '/restaurant/tables'),
          _MenuItem(title: 'Categories', route: '/restaurant/categories'),
          _MenuItem(title: 'Groups', route: '/restaurant/groups'),
          _MenuItem(title: 'Items', route: '/restaurant/items'),
          _MenuItem(title: 'Suppliers', route: '/restaurant/suppliers'),
          _MenuItem(title: 'Variants', route: '/restaurant/variants'),
          _MenuItem(title: 'Inventory Items', route: '/restaurant/inventory-items'),
          _MenuItem(title: 'Inventory Alerts', route: '/restaurant/inventory-alerts'),
          _MenuItem(title: 'Inventory Movements', route: '/restaurant/inventory-movements'),
          _MenuItem(title: 'Purchase Receipts', route: '/restaurant/purchases'),
          _MenuItem(title: 'Waste Log', route: '/restaurant/waste'),
          _MenuItem(title: 'Damage Log', route: '/restaurant/damage'),
          _MenuItem(title: 'Return Log', route: '/restaurant/return'),
          _MenuItem(title: 'Kitchen', route: '/restaurant/kitchen'),
          _MenuItem(title: 'Live Orders', route: '/restaurant/live'),
          _MenuItem(title: 'POS', route: '/restaurant/pos'),
        ],
      ),

      _MenuItem(
        title: 'Operations',
        icon: Icons.build,
        children: [
          _MenuItem(title: 'Housekeeping', route: '/operations/housekeeping'),
          _MenuItem(title: 'Cleaning Workflows', route: '/operations/cleaning'),
          _MenuItem(title: 'Maintenance', route: '/operations/maintenance'),
        ],
      ),

      _MenuItem(
        title: 'Analytics',
        icon: Icons.analytics,
        children: [
          _MenuItem(title: 'Financial Reports', route: '/analytics/financial'),
          _MenuItem(title: 'Guest Analytics', route: '/analytics/guests'),
        ],
      ),

      _MenuItem(
        title: 'Integrations',
        icon: Icons.integration_instructions,
        children: [
          _MenuItem(title: 'Google Maps', route: '/integrations/maps'),
          _MenuItem(title: 'Weather', route: '/integrations/weather'),
          _MenuItem(title: 'WhatsApp', route: '/integrations/whatsapp'),
          _MenuItem(title: 'Reviews', route: '/integrations/reviews'),
        ],
      ),

      _MenuItem(
        title: 'Acknowledgement',
        icon: Icons.check_circle,
        children: [
          _MenuItem(title: 'Booking Requests', route: '/ack/requests'),
          _MenuItem(title: 'Todays Booked', route: '/ack/todays-booked'),
          _MenuItem(title: 'Todays Checkin', route: '/ack/todays-checkin'),
          _MenuItem(title: 'Pending Check-Ins', route: '/ack/pending'),
          _MenuItem(title: 'Todays Checkout', route: '/ack/todays-checkout'),
          _MenuItem(title: 'Delayed Checkouts', route: '/ack/delayed'),
          _MenuItem(title: 'Upcoming Check-Ins', route: '/ack/upcoming-checkin'),
          _MenuItem(title: 'Upcoming Checkouts', route: '/ack/upcoming-checkout'),
        ],
      ),

      _MenuItem(
        title: 'Reports',
        icon: Icons.bar_chart,
        children: [
          _MenuItem(title: 'Bookings Report', route: '/reports/bookings'),
          _MenuItem(title: 'Booking Actions', route: '/reports/actions'),
          _MenuItem(title: 'Transactions', route: '/reports/transactions'),
          _MenuItem(title: 'Received Payments', route: '/reports/received'),
          _MenuItem(title: 'Returned Payments', route: '/reports/returned'),
          _MenuItem(title: 'Late Checkouts', route: '/reports/late'),
          _MenuItem(title: 'Waived Amounts', route: '/reports/waived'),
          _MenuItem(title: 'Loyalty Tracking', route: '/reports/loyalty'),
        ],
      ),

      _MenuItem(
        title: 'Other',
        icon: Icons.more_horiz,
        children: [
          _MenuItem(title: 'Support Tickets', route: '/other/tickets'),
          _MenuItem(title: 'Subscription', route: '/other/subscription'),
          _MenuItem(title: 'Withdraw', route: '/other/withdraw'),
          _MenuItem(title: 'KYC Management', route: '/other/kyc'),
          _MenuItem(title: 'Changelogs', route: '/other/changelogs'),
        ],
      ),
    ];

    return Drawer(
      backgroundColor: Colors.white,
      child: Column(
        children: [
          UserAccountsDrawerHeader(
            decoration: const BoxDecoration(
              color: AppColors.primary,
            ),
            accountName: Text(
              '${user?.firstname ?? "User"} ${user?.lastname ?? ""}',
              style: TextStyle(fontSize: 18.sp, fontWeight: FontWeight.bold),
            ),
            accountEmail: Text(user?.email ?? ""),
            currentAccountPicture: CircleAvatar(
              backgroundColor: Colors.white,
              child: Text(
                (user?.firstname ?? "U")[0].toUpperCase(),
                style: TextStyle(fontSize: 24.sp, color: AppColors.primary),
              ),
            ),
          ),
          Expanded(
            child: ListView.builder(
              padding: EdgeInsets.zero,
              itemCount: menuItems.length,
              itemBuilder: (context, index) {
                return _buildMenu(context, menuItems[index]);
              },
            ),
          ),
          Divider(height: 1.h),
          ListTile(
            leading: const Icon(Icons.logout, color: Colors.red),
            title: const Text('Logout', style: TextStyle(color: Colors.red)),
            onTap: () {
              ref.read(authProvider.notifier).logout();
              context.go('/login');
            },
          ),
          SizedBox(height: 16.h),
        ],
      ),
    );
  }

  Widget _buildMenu(BuildContext context, _MenuItem item) {
    if (item.children != null && item.children!.isNotEmpty) {
      return ExpansionTile(
        leading: Icon(item.icon, color: AppColors.primary),
        title: Text(item.title, style: TextStyle(fontSize: 14.sp)),
        children: item.children!.map((child) => _buildMenu(context, child)).toList(),
      );
    } else {
      return ListTile(
        leading: item.icon != null ? Icon(item.icon, color: AppColors.primary, size: 20.sp) : SizedBox(width: 20.sp),
        title: Text(item.title, style: TextStyle(fontSize: 14.sp)),
        dense: true,
        onTap: () {
          if (item.route != null) {
            context.push(item.route!);
            Scaffold.of(context).closeDrawer();
          }
        },
      );
    }
  }
}

class _MenuItem {
  final String title;
  final IconData? icon;
  final String? route;
  final List<_MenuItem>? children;

  _MenuItem({
    required this.title,
    this.icon,
    this.route,
    this.children,
  });
}
