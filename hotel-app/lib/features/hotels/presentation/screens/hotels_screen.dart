import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/hotels/presentation/providers/hotel_provider.dart';

class HotelsScreen extends ConsumerWidget {
  const HotelsScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final hotelsAsync = ref.watch(hotelsListProvider);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Hotels'),
        actions: [
          IconButton(icon: const Icon(Icons.add), onPressed: () => _showHotelDialog(context, ref)),
        ],
      ),
      body: hotelsAsync.when(
        data: (hotels) {
          if (hotels.isEmpty) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(Icons.apartment_outlined, size: 64.sp, color: Colors.grey),
                  SizedBox(height: 16.h),
                  Text('No hotels yet', style: TextStyle(fontSize: 16.sp, color: Colors.grey)),
                  SizedBox(height: 8.h),
                  ElevatedButton.icon(
                    onPressed: () => _showHotelDialog(context, ref),
                    icon: const Icon(Icons.add),
                    label: const Text('Add Hotel'),
                  ),
                ],
              ),
            );
          }
          return RefreshIndicator(
            onRefresh: () async => ref.invalidate(hotelsListProvider),
            child: ListView.builder(
              padding: EdgeInsets.all(16.w),
              itemCount: hotels.length,
              itemBuilder: (context, index) {
                final hotel = hotels[index] as Map<String, dynamic>;
                final isDefault = hotel['is_default'] == 1;
                final isActive = hotel['status'] == 1;
                return Card(
                  margin: EdgeInsets.only(bottom: 12.h),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12.r),
                    side: isDefault ? BorderSide(color: AppColors.primary, width: 2) : BorderSide.none,
                  ),
                  child: ListTile(
                    contentPadding: EdgeInsets.symmetric(horizontal: 16.w, vertical: 8.h),
                    leading: CircleAvatar(
                      backgroundColor: isActive ? AppColors.primary.withOpacity(0.1) : Colors.grey.withOpacity(0.1),
                      child: Icon(Icons.apartment, color: isActive ? AppColors.primary : Colors.grey),
                    ),
                    title: Row(
                      children: [
                        Expanded(child: Text(hotel['name'] ?? '', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 15.sp))),
                        if (isDefault)
                          Container(
                            padding: EdgeInsets.symmetric(horizontal: 8.w, vertical: 2.h),
                            decoration: BoxDecoration(
                              color: AppColors.primary.withOpacity(0.1),
                              borderRadius: BorderRadius.circular(8.r),
                            ),
                            child: Text('Default', style: TextStyle(fontSize: 10.sp, color: AppColors.primary, fontWeight: FontWeight.w600)),
                          ),
                      ],
                    ),
                    subtitle: Text(isActive ? 'Active' : 'Inactive',
                        style: TextStyle(fontSize: 12.sp, color: isActive ? Colors.green : Colors.red)),
                    trailing: PopupMenuButton<String>(
                      onSelected: (v) => _handleAction(context, ref, v, hotel),
                      itemBuilder: (c) => [
                        if (!isDefault) const PopupMenuItem(value: 'default', child: Text('Set as Default')),
                        PopupMenuItem(value: 'switch', child: Text('Switch to ${hotel['name']}')),
                        PopupMenuItem(value: 'toggle', child: Text(isActive ? 'Deactivate' : 'Activate')),
                        const PopupMenuItem(value: 'edit', child: Text('Edit')),
                        if (!isDefault) const PopupMenuItem(value: 'delete', child: Text('Delete', style: TextStyle(color: Colors.red))),
                      ],
                    ),
                  ),
                );
              },
            ),
          );
        },
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => Center(child: Text('Error: $e')),
      ),
    );
  }

  void _handleAction(BuildContext context, WidgetRef ref, String action, Map<String, dynamic> hotel) async {
    final ds = ref.read(hotelDataSourceProvider);
    final id = hotel['id'] as int;
    try {
      switch (action) {
        case 'default': await ds.setDefault(id); break;
        case 'switch': await ds.switchHotel(id); break;
        case 'toggle': await ds.toggleActive(id); break;
        case 'edit': _showHotelDialog(context, ref, hotel); return;
        case 'delete': await ds.deleteHotel(id); break;
      }
      ref.invalidate(hotelsListProvider);
    } catch (e) {
      if (context.mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  void _showHotelDialog(BuildContext context, WidgetRef ref, [Map<String, dynamic>? existing]) {
    final nameCtrl = TextEditingController(text: existing?['name'] ?? '');
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text(existing != null ? 'Edit Hotel' : 'Add Hotel'),
        content: TextField(
          controller: nameCtrl,
          decoration: InputDecoration(
            labelText: 'Hotel Name',
            border: OutlineInputBorder(borderRadius: BorderRadius.circular(12.r)),
          ),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
          TextButton(
            onPressed: () async {
              if (nameCtrl.text.isEmpty) return;
              try {
                final ds = ref.read(hotelDataSourceProvider);
                if (existing != null) {
                  await ds.updateHotel(existing['id'], {'name': nameCtrl.text});
                } else {
                  await ds.createHotel({'name': nameCtrl.text});
                }
                ref.invalidate(hotelsListProvider);
                if (ctx.mounted) Navigator.pop(ctx);
              } catch (e) {
                if (context.mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
              }
            },
            child: const Text('Save'),
          ),
        ],
      ),
    );
  }
}
