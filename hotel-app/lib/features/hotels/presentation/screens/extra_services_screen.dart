import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/hotels/presentation/providers/hotel_provider.dart';

class ExtraServicesScreen extends ConsumerWidget {
  const ExtraServicesScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final servicesAsync = ref.watch(extraServicesProvider);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Premium Services'),
        actions: [
          IconButton(icon: const Icon(Icons.add), onPressed: () => _showServiceDialog(context, ref)),
        ],
      ),
      body: servicesAsync.when(
        data: (data) {
          final services = (data['services']?['data'] ?? []) as List;
          if (services.isEmpty) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(Icons.room_service_outlined, size: 64.sp, color: Colors.grey),
                  SizedBox(height: 16.h),
                  Text('No services yet', style: TextStyle(fontSize: 16.sp, color: Colors.grey)),
                ],
              ),
            );
          }
          return RefreshIndicator(
            onRefresh: () async => ref.invalidate(extraServicesProvider),
            child: ListView.builder(
              padding: EdgeInsets.all(16.w),
              itemCount: services.length,
              itemBuilder: (context, index) {
                final svc = services[index] as Map<String, dynamic>;
                return Card(
                  margin: EdgeInsets.only(bottom: 12.h),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12.r)),
                  child: ListTile(
                    leading: CircleAvatar(
                      backgroundColor: AppColors.primary.withOpacity(0.1),
                      child: Icon(Icons.room_service, color: AppColors.primary),
                    ),
                    title: Text(svc['name'] ?? '', style: TextStyle(fontWeight: FontWeight.w600)),
                    subtitle: Text('₹${svc['cost'] ?? 0}', style: TextStyle(color: AppColors.primary)),
                    trailing: Switch(
                      value: svc['status'] == 1,
                      onChanged: (v) async {
                        try {
                          final ds = ref.read(extraServiceDataSourceProvider);
                          await ds.toggleStatus(svc['id']);
                          ref.invalidate(extraServicesProvider);
                        } catch (e) {
                          if (context.mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('$e')));
                        }
                      },
                    ),
                    onTap: () => _showServiceDialog(context, ref, svc),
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

  void _showServiceDialog(BuildContext context, WidgetRef ref, [Map<String, dynamic>? existing]) {
    final nameCtrl = TextEditingController(text: existing?['name'] ?? '');
    final costCtrl = TextEditingController(text: existing?['cost']?.toString() ?? '');
    final descCtrl = TextEditingController(text: existing?['description'] ?? '');
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text(existing != null ? 'Edit Service' : 'Add Service'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Service Name')),
            SizedBox(height: 12.h),
            TextField(controller: costCtrl, decoration: const InputDecoration(labelText: 'Cost'), keyboardType: TextInputType.number),
            SizedBox(height: 12.h),
            TextField(controller: descCtrl, decoration: const InputDecoration(labelText: 'Description'), maxLines: 2),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
          TextButton(
            onPressed: () async {
              try {
                final ds = ref.read(extraServiceDataSourceProvider);
                await ds.saveService({
                  if (existing != null) 'id': existing['id'],
                  'name': nameCtrl.text,
                  'cost': double.tryParse(costCtrl.text) ?? 0,
                  'description': descCtrl.text,
                });
                ref.invalidate(extraServicesProvider);
                if (ctx.mounted) Navigator.pop(ctx);
              } catch (e) {
                if (context.mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('$e')));
              }
            },
            child: const Text('Save'),
          ),
        ],
      ),
    );
  }
}
