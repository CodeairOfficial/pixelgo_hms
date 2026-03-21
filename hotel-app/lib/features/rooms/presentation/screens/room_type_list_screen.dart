import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/rooms/presentation/providers/room_provider.dart';

class RoomTypeListScreen extends ConsumerWidget {
  const RoomTypeListScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final roomTypesState = ref.watch(roomTypesNotifierProvider);

    return Scaffold(
      backgroundColor: AppColors.background,
      // AppBar removed to avoid duplication
      floatingActionButton: FloatingActionButton(
        onPressed: () {
          context.push('/rooms/types/add');
        },
        child: const Icon(Icons.add),
      ),
      body: roomTypesState.when(
        data: (roomTypes) {
          if (roomTypes.isEmpty) {
            return const Center(child: Text('No room types found'));
          }
          return RefreshIndicator(
            onRefresh: () async {
              return ref.read(roomTypesNotifierProvider.notifier).refresh();
            },
            child: ListView.separated(
              padding: EdgeInsets.all(16.w),
              itemCount: roomTypes.length,
              separatorBuilder: (context, index) => SizedBox(height: 12.h),
              itemBuilder: (context, index) {
                final type = roomTypes[index];
                return GestureDetector(
                  onTap: () {
                    context.push('/rooms/types/${type.id}/edit', extra: type);
                  },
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
                            Expanded(
                              child: Text(
                                type.name,
                                style: TextStyle(
                                  fontSize: 18.sp,
                                  fontWeight: FontWeight.bold,
                                  color: AppColors.textPrimary,
                                ),
                              ),
                            ),
                            IconButton(
                              icon: const Icon(Icons.delete, color: Colors.red),
                              onPressed: () async {
                                final confirm = await showDialog<bool>(
                                  context: context,
                                  builder: (context) => AlertDialog(
                                    title: const Text('Delete Room Type'),
                                    content: const Text('Are you sure you want to delete this room type?'),
                                    actions: [
                                      TextButton(
                                        onPressed: () => Navigator.pop(context, false),
                                        child: const Text('Cancel'),
                                      ),
                                      TextButton(
                                        onPressed: () => Navigator.pop(context, true),
                                        child: const Text('Delete', style: TextStyle(color: Colors.red)),
                                      ),
                                    ],
                                  ),
                                );

                                if (confirm == true) {
                                  try {
                                    await ref.read(roomTypesNotifierProvider.notifier).deleteRoomType(type.id);
                                    if (context.mounted) {
                                      ScaffoldMessenger.of(context).showSnackBar(
                                        const SnackBar(content: Text('Room type deleted successfully')),
                                      );
                                    }
                                  } catch (e) {
                                    if (context.mounted) {
                                      ScaffoldMessenger.of(context).showSnackBar(
                                        SnackBar(content: Text(e.toString())),
                                      );
                                    }
                                  }
                                }
                              },
                            ),
                          ],
                        ),
                        Text(
                          '\$${type.dailyPrice}/day',
                          style: TextStyle(
                            fontSize: 16.sp,
                            fontWeight: FontWeight.bold,
                            color: AppColors.primary,
                          ),
                        ),
                        SizedBox(height: 8.h),
                        Row(
                          children: [
                            _buildInfoChip(Icons.people, '${type.totalAdult} Adults'),
                            SizedBox(width: 8.w),
                            _buildInfoChip(Icons.child_care, '${type.totalChild} Children'),
                            SizedBox(width: 8.w),
                            _buildInfoChip(Icons.bedroom_parent, '${type.roomsCount} Rooms'),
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
              Text(error.toString()),
              TextButton(
                onPressed: () {
                  ref.read(roomTypesNotifierProvider.notifier).refresh();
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

  Widget _buildInfoChip(IconData icon, String label) {
    return Container(
      padding: EdgeInsets.symmetric(horizontal: 8.w, vertical: 4.h),
      decoration: BoxDecoration(
        color: AppColors.background,
        borderRadius: BorderRadius.circular(4.r),
      ),
      child: Row(
        children: [
          Icon(icon, size: 14.sp, color: AppColors.textSecondary),
          SizedBox(width: 4.w),
          Text(
            label,
            style: TextStyle(
              fontSize: 12.sp,
              color: AppColors.textSecondary,
            ),
          ),
        ],
      ),
    );
  }
}
