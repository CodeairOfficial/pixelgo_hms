import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/bookings/presentation/providers/booking_detail_provider.dart';

class BookingDetailsScreen extends ConsumerWidget {
  final int bookingId;

  const BookingDetailsScreen({super.key, required this.bookingId});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final bookingAsync = ref.watch(bookingDetailProvider(bookingId));

    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: const Text('Booking Details'),
      ),
      body: bookingAsync.when(
        data: (booking) {
          return SingleChildScrollView(
            padding: EdgeInsets.all(16.w),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Header with ID and Status
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      '#${booking.bookingNumber}',
                      style: TextStyle(
                        fontSize: 18.sp,
                        fontWeight: FontWeight.bold,
                        color: AppColors.textPrimary,
                      ),
                    ),
                    _buildStatusBadge(booking.status),
                  ],
                ),
                SizedBox(height: 20.h),

                // Guest Info Card
                _buildSectionCard(
                  title: 'Guest Information',
                  icon: Icons.person_outline,
                  children: [
                    _buildDetailRow('Name', booking.guestName),
                    if (booking.email != null) _buildDetailRow('Email', booking.email!),
                    if (booking.mobile != null) _buildDetailRow('Mobile', booking.mobile!),
                  ],
                ),
                SizedBox(height: 16.h),

                // Stay Details
                _buildSectionCard(
                  title: 'Stay Details',
                  icon: Icons.hotel_outlined,
                  children: [
                    _buildDetailRow('Check In', booking.checkIn),
                    _buildDetailRow('Check Out', booking.checkOut),
                    _buildDetailRow('Room Type', booking.roomType),
                    _buildDetailRow('Room Number', booking.roomNumber),
                  ],
                ),
                SizedBox(height: 16.h),

                // Payment Details
                _buildSectionCard(
                  title: 'Payment Details',
                  icon: Icons.payment_outlined,
                  children: [
                    _buildDetailRow('Total Amount', '\$${booking.totalAmount.toStringAsFixed(2)}'),
                    _buildDetailRow('Paid Amount', '\$${booking.paidAmount.toStringAsFixed(2)}', valueColor: Colors.green),
                    if (booking.dueAmount != null && booking.dueAmount! > 0)
                      _buildDetailRow('Due Amount', '\$${booking.dueAmount!.toStringAsFixed(2)}', valueColor: Colors.red),
                  ],
                ),
                
                // Extra Services (if any)
                if (booking.extraServices != null && booking.extraServices!.isNotEmpty) ...[
                  SizedBox(height: 16.h),
                  _buildSectionCard(
                    title: 'Extra Services',
                    icon: Icons.room_service_outlined,
                    children: [
                       ...booking.extraServices!.map((service) {
                         // Assuming structure, adjust based on actual API response
                         final name = service['extra_service']['name'] ?? 'Service';
                         final cost = service['total_amount'] ?? 0;
                         return _buildDetailRow(name, '\$$cost');
                       }),
                    ],
                  ),
                ],
              ],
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
                onPressed: () => ref.refresh(bookingDetailProvider(bookingId)),
                child: const Text('Retry'),
              ),
            ],
          ),
        ),
        loading: () => const Center(child: CircularProgressIndicator()),
      ),
    );
  }

  Widget _buildSectionCard({
    required String title,
    required IconData icon,
    required List<Widget> children,
  }) {
    return Container(
      padding: EdgeInsets.all(16.w),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12.r),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Icon(icon, size: 20.sp, color: AppColors.primary),
              SizedBox(width: 8.w),
              Text(
                title,
                style: TextStyle(
                  fontSize: 16.sp,
                  fontWeight: FontWeight.w600,
                  color: AppColors.textPrimary,
                ),
              ),
            ],
          ),
          Divider(height: 24.h),
          ...children,
        ],
      ),
    );
  }

  Widget _buildDetailRow(String label, String value, {Color? valueColor}) {
    return Padding(
      padding: EdgeInsets.only(bottom: 12.h),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(
            label,
            style: TextStyle(
              fontSize: 14.sp,
              color: AppColors.textSecondary,
            ),
          ),
          Flexible(
            child: Text(
              value,
              textAlign: TextAlign.right,
              style: TextStyle(
                fontSize: 14.sp,
                fontWeight: FontWeight.w500,
                color: valueColor ?? AppColors.textPrimary,
              ),
            ),
          ),
        ],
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
      padding: EdgeInsets.symmetric(horizontal: 12.w, vertical: 6.h),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.1),
        borderRadius: BorderRadius.circular(20.r),
        border: Border.all(color: color.withValues(alpha: 0.5)),
      ),
      child: Text(
        text,
        style: TextStyle(
          color: color,
          fontSize: 12.sp,
          fontWeight: FontWeight.w600,
        ),
      ),
    );
  }
}
