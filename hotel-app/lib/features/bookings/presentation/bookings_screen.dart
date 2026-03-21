import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/bookings/presentation/providers/booking_provider.dart';

class BookingsScreen extends ConsumerWidget {
  const BookingsScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final bookingsState = ref.watch(bookingsNotifierProvider);

    return Scaffold(
      backgroundColor: AppColors.background,
      body: bookingsState.when(
        data: (bookings) {
          if (bookings.isEmpty) {
            return const Center(child: Text('No bookings found'));
          }
          return RefreshIndicator(
            onRefresh: () async {
              return ref.read(bookingsNotifierProvider.notifier).refresh();
            },
            child: ListView.separated(
              padding: EdgeInsets.all(16.w),
              itemCount: bookings.length,
              separatorBuilder: (context, index) => SizedBox(height: 12.h),
              itemBuilder: (context, index) {
                final booking = bookings[index];
                return GestureDetector(
                  onTap: () => context.push('/bookings/${booking.id}'),
                  child: Container(
                    padding: EdgeInsets.all(16.w),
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
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text(
                              '#${booking.bookingNumber}',
                              style: TextStyle(
                                fontSize: 16.sp,
                                fontWeight: FontWeight.bold,
                                color: AppColors.primary,
                              ),
                            ),
                            Container(
                              padding: EdgeInsets.symmetric(horizontal: 8.w, vertical: 4.h),
                              decoration: BoxDecoration(
                                color: _getStatusColor(booking.status).withValues(alpha: 0.1),
                                borderRadius: BorderRadius.circular(4.r),
                              ),
                              child: Text(
                                _getStatusText(booking.status),
                                style: TextStyle(
                                  fontSize: 12.sp,
                                  color: _getStatusColor(booking.status),
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                            ),
                          ],
                        ),
                        SizedBox(height: 12.h),
                        Row(
                          children: [
                            Icon(Icons.person_outline, size: 16.sp, color: AppColors.textSecondary),
                            SizedBox(width: 8.w),
                            Text(
                              booking.guestName,
                              style: TextStyle(fontSize: 14.sp, color: AppColors.textPrimary),
                            ),
                          ],
                        ),
                        SizedBox(height: 8.h),
                        Row(
                          children: [
                            Icon(Icons.bedroom_parent_outlined, size: 16.sp, color: AppColors.textSecondary),
                            SizedBox(width: 8.w),
                            Text(
                              '${booking.roomNumber} (${booking.roomType})',
                              style: TextStyle(fontSize: 14.sp, color: AppColors.textPrimary),
                            ),
                          ],
                        ),
                        SizedBox(height: 12.h),
                        Row(
                          children: [
                            Icon(Icons.calendar_today_outlined, size: 16.sp, color: AppColors.textSecondary),
                            SizedBox(width: 8.w),
                            Text(
                              '${booking.checkIn} - ${booking.checkOut}',
                              style: TextStyle(fontSize: 14.sp, color: AppColors.textSecondary),
                            ),
                          ],
                        ),
                        Divider(height: 24.h),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text(
                              'Total Amount',
                              style: TextStyle(fontSize: 14.sp, color: AppColors.textSecondary),
                            ),
                            Text(
                              '\$${booking.totalAmount.toStringAsFixed(2)}',
                              style: TextStyle(
                                fontSize: 16.sp,
                                fontWeight: FontWeight.bold,
                                color: AppColors.primary,
                              ),
                            ),
                          ],
                        ),
                      ],
                    ),
                  ),
                );
              },
            ),
          );
        },
        error: (error, stack) => Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, size: 48, color: Colors.red),
              SizedBox(height: 16.h),
              Text('Error: $error'),
              TextButton(
                onPressed: () => ref.read(bookingsNotifierProvider.notifier).refresh(),
                child: const Text('Retry'),
              ),
            ],
          ),
        ),
        loading: () => const Center(child: CircularProgressIndicator()),
      ),
    );
  }

  Color _getStatusColor(String status) {
    switch (status) {
      case '1': // Active
        return Colors.green;
      case '3': // Canceled
        return Colors.red;
      case '9': // Checkout
        return Colors.blue;
      default:
        return Colors.grey;
    }
  }

  String _getStatusText(String status) {
    switch (status) {
      case '1':
        return 'Active';
      case '3':
        return 'Canceled';
      case '9':
        return 'Checked Out';
      default:
        return 'Pending';
    }
  }
}
