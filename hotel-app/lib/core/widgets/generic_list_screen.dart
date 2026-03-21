import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/core/data/generic_repository.dart';
import 'package:hotel_app/core/widgets/loading_shimmer.dart';
import 'package:hotel_app/core/utils/error_message_utils.dart';

class GenericListScreen extends ConsumerWidget {
  final String title;
  final String itemLabel;
  final String? resourcePath; // Path to API resource (e.g. 'hrm/departments')
  final List<String> items; // Fallback for static items
  final VoidCallback? onAdd;
  final Function(dynamic)? onTap;

  const GenericListScreen({
    super.key,
    required this.title,
    this.itemLabel = 'Item',
    this.resourcePath,
    this.items = const [],
    this.onAdd,
    this.onTap,
  });

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    // If resourcePath is provided, fetch data from API
    final AsyncValue<List<dynamic>>? dataAsync = resourcePath != null 
        ? ref.watch(genericListProvider(resourcePath!)) 
        : null;

    return Scaffold(
      backgroundColor: AppColors.background,
      floatingActionButton: FloatingActionButton(
        onPressed: onAdd ?? () {
          if (resourcePath != null) {
            // Navigate to create screen relative to current path
            final currentPath = GoRouterState.of(context).uri.path;
            context.go('$currentPath/create');
          } else {
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(content: Text('Add $itemLabel feature coming soon')),
            );
          }
        },
        backgroundColor: AppColors.primary,
        child: const Icon(Icons.add, color: Colors.white),
      ),
      body: resourcePath != null 
          ? _buildApiList(context, dataAsync!) 
          : _buildStaticList(items),
    );
  }

  Widget _buildApiList(BuildContext context, AsyncValue<List<dynamic>> dataAsync) {
    return dataAsync.when(
      data: (data) {
        if (data.isEmpty) {
          return _buildEmptyState();
        }
        return ListView.separated(
          padding: EdgeInsets.all(16.w),
          itemCount: data.length,
          separatorBuilder: (context, index) => SizedBox(height: 12.h),
          itemBuilder: (context, index) {
            final item = data[index];
            // Try to find a meaningful name/title field
            String name = item['name'] ?? item['title'] ?? item['description'] ?? item['subject'] ?? 'Item #${item['id']}';
            String subtitle = '';
            
            // Smarter content display based on known fields
            if (item['email'] != null) subtitle += '${item['email']}\n';
            if (item['phone'] != null) subtitle += '${item['phone']}\n';
            if (item['code'] != null) subtitle += 'Code: ${item['code']}\n';
            if (item['price'] != null) subtitle += 'Price: ${item['price']}\n';
            if (item['amount'] != null) subtitle += 'Amount: ${item['amount']}\n';
            if (item['created_at'] != null) subtitle += 'Date: ${item['created_at'].toString().split('T')[0]}\n';
            if (item['room_number'] != null) name = 'Room ${item['room_number']}';
            if (item['vehicle_number'] != null) name = 'Vehicle ${item['vehicle_number']}';
            if (item['slot_number'] != null) name = 'Slot ${item['slot_number']}';
            
            return _buildListItem(item, name, subtitle.trim(), () {
              if (onTap != null) {
                onTap!(item);
              } else if (resourcePath != null && item['id'] != null) {
                final currentPath = GoRouterState.of(context).uri.path;
                context.go('$currentPath/${item['id']}', extra: item);
              }
            });
          },
        );
      },
      loading: () => const ListViewShimmer(),
      error: (error, stack) => Center(
        child: Text(ErrorMessageUtils.generate(error)),
      ),
    );
  }

  Widget _buildStaticList(List<String> items) {
    if (items.isEmpty) {
      return _buildEmptyState();
    }
    return ListView.separated(
      padding: EdgeInsets.all(16.w),
      itemCount: items.length,
      separatorBuilder: (context, index) => SizedBox(height: 12.h),
      itemBuilder: (context, index) {
        return _buildListItem({}, items[index], '', () => onTap?.call(items[index]));
      },
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(Icons.inbox_outlined, size: 64.sp, color: Colors.grey),
          SizedBox(height: 16.h),
          Text(
            'No $itemLabel found',
            style: TextStyle(
              fontSize: 16.sp,
              color: AppColors.textSecondary,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildListItem(Map<String, dynamic> item, String title, String subtitle, VoidCallback onTap) {
    // Determine Status
    Color? statusColor;
    String? statusText;
    
    if (item['status'] != null) {
      final s = item['status'].toString();
      if (s == '1' || s.toLowerCase() == 'active' || s.toLowerCase() == 'enable' || s.toLowerCase() == 'approved') {
        statusColor = Colors.green;
        statusText = 'Active';
      } else if (s == '0' || s.toLowerCase() == 'inactive' || s.toLowerCase() == 'disable' || s.toLowerCase() == 'rejected') {
        statusColor = Colors.red;
        statusText = 'Inactive';
      } else if (s.toLowerCase() == 'pending') {
        statusColor = Colors.orange;
        statusText = 'Pending';
      } else {
        statusColor = Colors.grey;
        statusText = s; // Default
      }
    }

    return InkWell(
      onTap: onTap,
      child: Container(
        padding: EdgeInsets.all(12.w),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(8.r),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.05),
              blurRadius: 4,
              offset: const Offset(0, 2),
            ),
          ],
        ),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Expanded(
                        child: Text(
                          title,
                          style: TextStyle(
                            fontSize: 16.sp,
                            fontWeight: FontWeight.w500,
                            color: AppColors.textPrimary,
                          ),
                        ),
                      ),
                      if (statusText != null)
                        Container(
                          padding: EdgeInsets.symmetric(horizontal: 8.w, vertical: 2.h),
                          decoration: BoxDecoration(
                            color: statusColor!.withOpacity(0.1),
                            borderRadius: BorderRadius.circular(4.r),
                            border: Border.all(color: statusColor.withOpacity(0.5)),
                          ),
                          child: Text(
                            statusText,
                            style: TextStyle(fontSize: 10.sp, color: statusColor, fontWeight: FontWeight.bold),
                          ),
                        ),
                    ],
                  ),
                  if (subtitle.isNotEmpty)
                    Padding(
                      padding: EdgeInsets.only(top: 4.h),
                      child: Text(
                        subtitle,
                        style: TextStyle(
                          fontSize: 12.sp,
                          color: AppColors.textSecondary,
                        ),
                        maxLines: 2,
                        overflow: TextOverflow.ellipsis,
                      ),
                    ),
                ],
              ),
            ),
            SizedBox(width: 8.w),
            Icon(Icons.arrow_forward_ios, size: 16.sp, color: Colors.grey),
          ],
        ),
      ),
    );
  }
}
