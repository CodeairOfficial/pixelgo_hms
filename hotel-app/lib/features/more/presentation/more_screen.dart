import 'package:flutter/material.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';

class MoreScreen extends StatelessWidget {
  const MoreScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('More')),
      body: ListView(
        padding: EdgeInsets.all(16.w),
        children: [
          _sectionTitle('Management'),
          _menuItem(context, Icons.apartment, 'Hotels', '/more/hotels'),
          _menuItem(context, Icons.people, 'Staff', '/more/staff'),
          _menuItem(context, Icons.admin_panel_settings, 'Roles & Permissions', '/more/roles'),
          _menuItem(context, Icons.event_note, 'Booking Management', '/more/booking-manage'),
          _menuItem(context, Icons.room_service, 'Premium Services', '/more/extra-services'),
          _menuItem(context, Icons.restaurant_menu, 'Restaurant Menu', '/more/menu-manage'),
          _menuItem(context, Icons.receipt_long, 'Restaurant Orders', '/more/restaurant-orders'),
          _menuItem(context, Icons.access_time, 'Staff Attendance', '/more/attendance'),
          _menuItem(context, Icons.cleaning_services, 'Housekeeping', '/more/housekeeping'),
          _menuItem(context, Icons.price_change, 'Pricing Rules', '/more/pricing'),
          SizedBox(height: 16.h),
          _sectionTitle('Communication'),
          _menuItem(context, Icons.notifications, 'Notifications', '/more/notifications'),
        ],
      ),
    );
  }

  Widget _sectionTitle(String title) {
    return Padding(
      padding: EdgeInsets.only(bottom: 8.h, top: 8.h),
      child: Text(title,
          style: TextStyle(fontSize: 13.sp, fontWeight: FontWeight.w600, color: Colors.grey[500], letterSpacing: 0.5)),
    );
  }

  Widget _menuItem(BuildContext context, IconData icon, String title, String route) {
    return Card(
      margin: EdgeInsets.only(bottom: 6.h),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12.r)),
      child: ListTile(
        leading: Container(
          padding: EdgeInsets.all(8.w),
          decoration: BoxDecoration(
            color: AppColors.primary.withOpacity(0.1),
            borderRadius: BorderRadius.circular(8.r),
          ),
          child: Icon(icon, color: AppColors.primary, size: 22.sp),
        ),
        title: Text(title, style: TextStyle(fontWeight: FontWeight.w500, fontSize: 14.sp)),
        trailing: Icon(Icons.chevron_right, color: Colors.grey, size: 20.sp),
        onTap: () => context.push(route),
      ),
    );
  }
}
