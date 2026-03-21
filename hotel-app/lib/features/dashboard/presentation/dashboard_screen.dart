import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/bookings/domain/entities/booking.dart';
import 'package:hotel_app/features/dashboard/presentation/providers/dashboard_provider.dart';
import 'package:hotel_app/features/dashboard/presentation/widgets/stat_card.dart';

class DashboardScreen extends ConsumerWidget {
  const DashboardScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final dashboardState = ref.watch(dashboardNotifierProvider);

    return Scaffold(
      backgroundColor: AppColors.background,
      // AppBar removed to avoid duplication with ShellRoute
      body: dashboardState.when(
        data: (stats) {
          if (stats == null) {
            return const Center(child: Text('No data available'));
          }
          return RefreshIndicator(
            onRefresh: () async {
              return ref.read(dashboardNotifierProvider.notifier).refresh();
            },
            child: SingleChildScrollView(
              physics: const AlwaysScrollableScrollPhysics(),
              padding: EdgeInsets.all(16.w),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    'Welcome back,',
                    style: TextStyle(
                      fontSize: 14.sp,
                      color: AppColors.textSecondary,
                    ),
                  ),
                  SizedBox(height: 4.h),
                  Text(
                    '${stats.user.firstname} ${stats.user.lastname}',
                    style: TextStyle(
                      fontSize: 20.sp,
                      fontWeight: FontWeight.bold,
                      color: AppColors.textPrimary,
                    ),
                  ),
                  SizedBox(height: 24.h),
                  GridView.count(
                    crossAxisCount: 2,
                    crossAxisSpacing: 16.w,
                    mainAxisSpacing: 16.h,
                    shrinkWrap: true,
                    physics: const NeverScrollableScrollPhysics(),
                    childAspectRatio: 1.5,
                    children: [
                      StatCard(
                        title: 'Total Bookings',
                        value: stats.totalBookings.toString(),
                        icon: Icons.book_online,
                        color: Colors.blue,
                        onTap: () {
                          context.go('/bookings');
                        },
                      ),
                      StatCard(
                        title: 'Running Bookings',
                        value: stats.runningBookings.toString(),
                        icon: Icons.run_circle_outlined,
                        color: Colors.green,
                        onTap: () {
                          context.go('/bookings');
                        },
                      ),
                      StatCard(
                        title: 'Pending Requests',
                        value: stats.bookingRequests.toString(),
                        icon: Icons.pending_actions,
                        color: Colors.orange,
                      ),
                      StatCard(
                        title: 'Total Rooms',
                        value: stats.totalRooms.toString(),
                        icon: Icons.bedroom_parent,
                        color: Colors.purple,
                        onTap: () {
                          context.go('/rooms');
                        },
                      ),
                    ],
                  ),
                  SizedBox(height: 24.h),
                  if (stats.recentBookings.isNotEmpty) ...[
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text(
                          'Recent Bookings',
                          style: TextStyle(
                            fontSize: 18.sp,
                            fontWeight: FontWeight.bold,
                            color: AppColors.textPrimary,
                          ),
                        ),
                        TextButton(
                          onPressed: () => context.go('/bookings'),
                          child: const Text('View All'),
                        ),
                      ],
                    ),
                    SizedBox(height: 12.h),
                    ...stats.recentBookings.map((booking) => _buildRecentBookingItem(context, booking)),
                    SizedBox(height: 24.h),
                  ],
                  Text(
                    'Management',
                    style: TextStyle(
                      fontSize: 18.sp,
                      fontWeight: FontWeight.bold,
                      color: AppColors.textPrimary,
                    ),
                  ),
                  SizedBox(height: 12.h),
                  _buildManagementCard(
                    context,
                    title: 'Room Types',
                    icon: Icons.category,
                    onTap: () => context.go('/rooms/types'),
                  ),
                  _buildManagementCard(
                    context,
                    title: 'Rooms',
                    icon: Icons.bedroom_parent,
                    onTap: () => context.go('/rooms'),
                  ),
                ],
              ),
            ),
          );
        },
        error: (error, stack) => Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, size: 48, color: Colors.red),
              SizedBox(height: 16.h),
              Text('Error loading dashboard: $error'),
              SizedBox(height: 16.h),
              ElevatedButton(
                onPressed: () {
                  ref.read(dashboardNotifierProvider.notifier).refresh();
                },
                child: const Text('Retry'),
              ),
            ],
          ),
        ),
        loading: () => const Center(child: CircularProgressIndicator()),
      ),
    );
  }

  Widget _buildRecentBookingItem(BuildContext context, Booking booking) {
    return GestureDetector(
      onTap: () => context.push('/bookings/${booking.id}'),
      child: Container(
        margin: EdgeInsets.only(bottom: 12.h),
        padding: EdgeInsets.all(12.w),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(12.r),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.05),
              blurRadius: 4,
              offset: const Offset(0, 2),
            ),
          ],
        ),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  '#${booking.bookingNumber}',
                  style: TextStyle(
                    fontSize: 16.sp,
                    fontWeight: FontWeight.bold,
                    color: AppColors.primary,
                  ),
                ),
                SizedBox(height: 4.h),
                Text(
                  booking.guestName,
                  style: TextStyle(
                    fontSize: 14.sp,
                    color: AppColors.textSecondary,
                  ),
                ),
              ],
            ),
            Column(
              crossAxisAlignment: CrossAxisAlignment.end,
              children: [
                Text(
                  '\$${booking.totalAmount.toStringAsFixed(2)}',
                  style: TextStyle(
                    fontSize: 16.sp,
                    fontWeight: FontWeight.bold,
                    color: AppColors.textPrimary,
                  ),
                ),
                SizedBox(height: 4.h),
                _buildStatusBadge(booking.status),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildStatusBadge(String status) {
    Color color;
    String text;

    switch (status) {
      case '1':
        color = Colors.green;
        text = 'Active';
        break;
      case '3':
        color = Colors.red;
        text = 'Cancelled';
        break;
      case '9':
        color = Colors.grey;
        text = 'Checked Out';
        break;
      default:
        color = Colors.orange;
        text = 'Pending';
    }

    return Container(
      padding: EdgeInsets.symmetric(horizontal: 8.w, vertical: 2.h),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.1),
        borderRadius: BorderRadius.circular(4.r),
      ),
      child: Text(
        text,
        style: TextStyle(
          color: color,
          fontSize: 10.sp,
          fontWeight: FontWeight.bold,
        ),
      ),
    );
  }

  Widget _buildManagementCard(
    BuildContext context, {
    required String title,
    required IconData icon,
    required VoidCallback onTap,
  }) {
    return Container(
      margin: EdgeInsets.only(bottom: 12.h),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12.r),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 4,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: ListTile(
        leading: Container(
          padding: EdgeInsets.all(8.w),
          decoration: BoxDecoration(
            color: AppColors.primary.withValues(alpha: 0.1),
            borderRadius: BorderRadius.circular(8.r),
          ),
          child: Icon(icon, color: AppColors.primary),
        ),
        title: Text(
          title,
          style: TextStyle(
            fontSize: 16.sp,
            fontWeight: FontWeight.w600,
            color: AppColors.textPrimary,
          ),
        ),
        trailing: const Icon(Icons.chevron_right, color: AppColors.textSecondary),
        onTap: onTap,
      ),
    );
  }
}
