import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/bookings/presentation/providers/booking_manage_provider.dart';

class BookingManageScreen extends ConsumerWidget {
  const BookingManageScreen({super.key});

  static const filters = [
    {'key': 'all', 'label': 'All', 'icon': Icons.list_alt},
    {'key': 'active', 'label': 'Active', 'icon': Icons.check_circle},
    {'key': 'canceled', 'label': 'Canceled', 'icon': Icons.cancel},
    {'key': 'checked-out', 'label': 'Checked Out', 'icon': Icons.logout},
    {'key': 'todays-booked', 'label': 'Today', 'icon': Icons.today},
    {'key': 'todays-checkin', 'label': 'Check-in', 'icon': Icons.login},
    {'key': 'todays-checkout', 'label': 'Checkout', 'icon': Icons.exit_to_app},
    {'key': 'delayed', 'label': 'Delayed', 'icon': Icons.warning_amber},
    {'key': 'refundable', 'label': 'Refundable', 'icon': Icons.money_off},
  ];

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final currentFilter = ref.watch(bookingFilterProvider);
    final bookingsAsync = ref.watch(filteredBookingsProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Booking Management')),
      body: Column(
        children: [
          SizedBox(
            height: 48.h,
            child: ListView.builder(
              scrollDirection: Axis.horizontal,
              padding: EdgeInsets.symmetric(horizontal: 12.w),
              itemCount: filters.length,
              itemBuilder: (context, index) {
                final f = filters[index];
                final isSelected = currentFilter == f['key'];
                return Padding(
                  padding: EdgeInsets.symmetric(horizontal: 4.w, vertical: 6.h),
                  child: FilterChip(
                    selected: isSelected,
                    label: Text(f['label'] as String, style: TextStyle(fontSize: 12.sp)),
                    avatar: Icon(f['icon'] as IconData, size: 16.sp),
                    onSelected: (_) => ref.read(bookingFilterProvider.notifier).setFilter(f['key'] as String),
                    selectedColor: AppColors.primary.withOpacity(0.2),
                    showCheckmark: false,
                    visualDensity: VisualDensity.compact,
                  ),
                );
              },
            ),
          ),
          Expanded(
            child: bookingsAsync.when(
              data: (data) {
                final bookings = (data['bookings']?['data'] ?? []) as List;
                if (bookings.isEmpty) {
                  return Center(
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        Icon(Icons.hotel_outlined, size: 64.sp, color: Colors.grey),
                        SizedBox(height: 16.h),
                        Text('No bookings found', style: TextStyle(fontSize: 16.sp, color: Colors.grey)),
                      ],
                    ),
                  );
                }
                return RefreshIndicator(
                  onRefresh: () async => ref.invalidate(filteredBookingsProvider),
                  child: ListView.builder(
                    padding: EdgeInsets.all(16.w),
                    itemCount: bookings.length,
                    itemBuilder: (context, index) {
                      final booking = bookings[index] as Map<String, dynamic>;
                      return _BookingManageCard(
                        booking: booking,
                        onTap: () => _showBookingActions(context, ref, booking),
                      );
                    },
                  ),
                );
              },
              loading: () => const Center(child: CircularProgressIndicator()),
              error: (e, _) => Center(child: Text('Error: $e')),
            ),
          ),
        ],
      ),
    );
  }

  void _showBookingActions(BuildContext context, WidgetRef ref, Map<String, dynamic> booking) {
    final status = booking['status'];
    final id = booking['id'] as int;
    final ds = ref.read(bookingManageDataSourceProvider);

    showModalBottomSheet(
      context: context,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20.r))),
      builder: (ctx) => Padding(
        padding: EdgeInsets.all(20.w),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Text('Booking #${booking['booking_number'] ?? id}',
                style: TextStyle(fontSize: 18.sp, fontWeight: FontWeight.bold)),
            SizedBox(height: 4.h),
            Text(_getGuestName(booking), style: TextStyle(fontSize: 14.sp, color: Colors.grey[600])),
            SizedBox(height: 20.h),
            if (status == 1) ...[
              _actionTile(ctx, Icons.vpn_key, 'Key Handover', () async {
                await ds.handoverKey(id);
                ref.invalidate(filteredBookingsProvider);
                if (ctx.mounted) Navigator.pop(ctx);
              }),
              _actionTile(ctx, Icons.exit_to_app, 'Checkout', () async {
                await ds.checkoutBooking(id);
                ref.invalidate(filteredBookingsProvider);
                if (ctx.mounted) Navigator.pop(ctx);
              }),
              _actionTile(ctx, Icons.add_circle_outline, 'Add Charge', () async {
                Navigator.pop(ctx);
                _showChargeDialog(context, ref, id, true);
              }),
              _actionTile(ctx, Icons.remove_circle_outline, 'Subtract Charge', () async {
                Navigator.pop(ctx);
                _showChargeDialog(context, ref, id, false);
              }),
            ],
            if (status != 9 && status != 3)
              _actionTile(ctx, Icons.cancel_outlined, 'Cancel Booking', () async {
                await ds.cancelBooking(id);
                ref.invalidate(filteredBookingsProvider);
                if (ctx.mounted) Navigator.pop(ctx);
              }, color: Colors.red),
          ],
        ),
      ),
    );
  }

  Widget _actionTile(BuildContext ctx, IconData icon, String title, Future<void> Function() onTap, {Color? color}) {
    return ListTile(
      leading: Icon(icon, color: color),
      title: Text(title, style: TextStyle(color: color)),
      onTap: () async {
        try {
          await onTap();
        } catch (e) {
          if (ctx.mounted) {
            ScaffoldMessenger.of(ctx).showSnackBar(SnackBar(content: Text('Error: $e')));
          }
        }
      },
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8.r)),
    );
  }

  void _showChargeDialog(BuildContext context, WidgetRef ref, int id, bool isAdd) {
    final amountCtrl = TextEditingController();
    final reasonCtrl = TextEditingController();
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text(isAdd ? 'Add Charge' : 'Subtract Charge'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(controller: amountCtrl, decoration: const InputDecoration(labelText: 'Amount'),
                keyboardType: TextInputType.number),
            SizedBox(height: 12.h),
            TextField(controller: reasonCtrl, decoration: const InputDecoration(labelText: 'Reason')),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
          TextButton(
            onPressed: () async {
              final amount = double.tryParse(amountCtrl.text) ?? 0;
              if (amount <= 0) return;
              try {
                final ds = ref.read(bookingManageDataSourceProvider);
                if (isAdd) {
                  await ds.addCharge(id, amount, reasonCtrl.text);
                } else {
                  await ds.subtractCharge(id, amount, reasonCtrl.text);
                }
                ref.invalidate(filteredBookingsProvider);
                if (ctx.mounted) Navigator.pop(ctx);
              } catch (e) {
                if (context.mounted) {
                  ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                }
              }
            },
            child: const Text('Confirm'),
          ),
        ],
      ),
    );
  }

  String _getGuestName(Map<String, dynamic> booking) {
    if (booking['guest'] != null) return booking['guest']['name'] ?? 'Guest';
    if (booking['user'] != null) return '${booking['user']['firstname'] ?? ''} ${booking['user']['lastname'] ?? ''}'.trim();
    return 'Walk-in Guest';
  }
}

class _BookingManageCard extends StatelessWidget {
  final Map<String, dynamic> booking;
  final VoidCallback onTap;

  const _BookingManageCard({required this.booking, required this.onTap});

  @override
  Widget build(BuildContext context) {
    final status = booking['status'] as int? ?? 0;
    final statusInfo = _statusInfo(status);

    return Card(
      margin: EdgeInsets.only(bottom: 12.h),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12.r)),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(12.r),
        child: Padding(
          padding: EdgeInsets.all(16.w),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text('#${booking['booking_number'] ?? booking['id']}',
                      style: TextStyle(fontWeight: FontWeight.bold, fontSize: 15.sp)),
                  Container(
                    padding: EdgeInsets.symmetric(horizontal: 10.w, vertical: 4.h),
                    decoration: BoxDecoration(
                      color: statusInfo.$2.withOpacity(0.1),
                      borderRadius: BorderRadius.circular(8.r),
                    ),
                    child: Text(statusInfo.$1, style: TextStyle(fontSize: 11.sp, color: statusInfo.$2, fontWeight: FontWeight.w600)),
                  ),
                ],
              ),
              SizedBox(height: 8.h),
              Row(
                children: [
                  Icon(Icons.person_outline, size: 16.sp, color: Colors.grey),
                  SizedBox(width: 4.w),
                  Expanded(child: Text(_guestName(), style: TextStyle(fontSize: 13.sp, color: Colors.grey[700]))),
                ],
              ),
              SizedBox(height: 4.h),
              Row(
                children: [
                  Icon(Icons.calendar_today, size: 16.sp, color: Colors.grey),
                  SizedBox(width: 4.w),
                  Text('${booking['check_in'] ?? ''} → ${booking['check_out'] ?? ''}',
                      style: TextStyle(fontSize: 12.sp, color: Colors.grey[600])),
                ],
              ),
              if (booking['total_amount'] != null) ...[
                SizedBox(height: 4.h),
                Row(
                  children: [
                    Icon(Icons.currency_rupee, size: 16.sp, color: Colors.grey),
                    SizedBox(width: 4.w),
                    Text('₹${booking['total_amount']}',
                        style: TextStyle(fontSize: 13.sp, fontWeight: FontWeight.w600, color: AppColors.primary)),
                  ],
                ),
              ],
            ],
          ),
        ),
      ),
    );
  }

  String _guestName() {
    if (booking['guest'] != null) return booking['guest']['name'] ?? 'Guest';
    if (booking['user'] != null) return '${booking['user']['firstname'] ?? ''} ${booking['user']['lastname'] ?? ''}'.trim();
    return 'Walk-in';
  }

  (String, Color) _statusInfo(int status) {
    switch (status) {
      case 1: return ('Active', Colors.green);
      case 3: return ('Checked Out', Colors.blue);
      case 9: return ('Canceled', Colors.red);
      default: return ('Pending', Colors.orange);
    }
  }
}
