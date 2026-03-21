import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/staff/presentation/providers/staff_provider.dart';

class RolesScreen extends ConsumerWidget {
  const RolesScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final rolesAsync = ref.watch(rolesListProvider);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Roles & Permissions'),
        actions: [
          IconButton(icon: const Icon(Icons.add), onPressed: () => _showRoleDialog(context, ref)),
        ],
      ),
      body: rolesAsync.when(
        data: (data) {
          final roles = (data['roles'] ?? []) as List;
          if (roles.isEmpty) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(Icons.admin_panel_settings_outlined, size: 64.sp, color: Colors.grey),
                  SizedBox(height: 16.h),
                  Text('No roles defined', style: TextStyle(fontSize: 16.sp, color: Colors.grey)),
                  SizedBox(height: 8.h),
                  ElevatedButton.icon(
                    onPressed: () => _showRoleDialog(context, ref),
                    icon: const Icon(Icons.add),
                    label: const Text('Create Role'),
                  ),
                ],
              ),
            );
          }
          return RefreshIndicator(
            onRefresh: () async => ref.invalidate(rolesListProvider),
            child: ListView.builder(
              padding: EdgeInsets.all(16.w),
              itemCount: roles.length,
              itemBuilder: (context, index) {
                final role = roles[index] as Map<String, dynamic>;
                final permissions = (role['permissions'] ?? []) as List;
                return Card(
                  margin: EdgeInsets.only(bottom: 12.h),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12.r)),
                  child: ExpansionTile(
                    leading: CircleAvatar(
                      backgroundColor: AppColors.primary.withOpacity(0.1),
                      child: Icon(Icons.security, color: AppColors.primary, size: 20.sp),
                    ),
                    title: Text(role['name'] ?? '', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 15.sp)),
                    subtitle: Text('${permissions.length} permissions', style: TextStyle(fontSize: 12.sp, color: Colors.grey)),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: Icon(Icons.edit, size: 20.sp),
                          onPressed: () => _showRoleDialog(context, ref, role),
                        ),
                        IconButton(
                          icon: Icon(Icons.delete_outline, size: 20.sp, color: Colors.red),
                          onPressed: () => _deleteRole(context, ref, role['id']),
                        ),
                      ],
                    ),
                    children: [
                      Padding(
                        padding: EdgeInsets.all(16.w),
                        child: Wrap(
                          spacing: 6.w,
                          runSpacing: 6.h,
                          children: permissions.map<Widget>((p) {
                            final name = (p['name'] ?? p['code'] ?? '').toString();
                            return Chip(
                              label: Text(name, style: TextStyle(fontSize: 11.sp)),
                              backgroundColor: AppColors.primary.withOpacity(0.08),
                              visualDensity: VisualDensity.compact,
                            );
                          }).toList(),
                        ),
                      ),
                    ],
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

  void _showRoleDialog(BuildContext context, WidgetRef ref, [Map<String, dynamic>? existing]) {
    final nameController = TextEditingController(text: existing?['name'] ?? '');
    final existingPerms = existing != null
        ? (existing['permissions'] as List).map<int>((p) => p['id'] as int).toSet()
        : <int>{};
    final selectedPerms = ValueNotifier<Set<int>>(Set.from(existingPerms));

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => Consumer(
        builder: (context, ref, _) {
          final permsAsync = ref.watch(permissionsProvider);
          return Container(
            height: MediaQuery.of(context).size.height * 0.85,
            decoration: BoxDecoration(
              color: Theme.of(context).scaffoldBackgroundColor,
              borderRadius: BorderRadius.vertical(top: Radius.circular(20.r)),
            ),
            padding: EdgeInsets.all(20.w),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Center(
                  child: Container(
                    width: 40.w, height: 4.h,
                    decoration: BoxDecoration(color: Colors.grey[300], borderRadius: BorderRadius.circular(2.r)),
                  ),
                ),
                SizedBox(height: 16.h),
                Text(existing != null ? 'Edit Role' : 'Create Role',
                    style: TextStyle(fontSize: 20.sp, fontWeight: FontWeight.bold)),
                SizedBox(height: 16.h),
                TextField(
                  controller: nameController,
                  decoration: InputDecoration(
                    labelText: 'Role Name',
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(12.r)),
                  ),
                ),
                SizedBox(height: 16.h),
                Text('Permissions:', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 14.sp)),
                SizedBox(height: 8.h),
                Expanded(
                  child: permsAsync.when(
                    data: (permissions) => ValueListenableBuilder<Set<int>>(
                      valueListenable: selectedPerms,
                      builder: (context, selected, _) => ListView.builder(
                        itemCount: permissions.length,
                        itemBuilder: (context, index) {
                          final perm = permissions[index] as Map<String, dynamic>;
                          final id = perm['id'] as int;
                          return CheckboxListTile(
                            title: Text(perm['name']?.toString() ?? perm['code']?.toString() ?? '',
                                style: TextStyle(fontSize: 13.sp)),
                            value: selected.contains(id),
                            dense: true,
                            onChanged: (v) {
                              final newSet = Set<int>.from(selected);
                              v == true ? newSet.add(id) : newSet.remove(id);
                              selectedPerms.value = newSet;
                            },
                          );
                        },
                      ),
                    ),
                    loading: () => const Center(child: CircularProgressIndicator()),
                    error: (e, _) => Center(child: Text('Error: $e')),
                  ),
                ),
                SizedBox(height: 12.h),
                ElevatedButton(
                  style: ElevatedButton.styleFrom(
                    padding: EdgeInsets.symmetric(vertical: 14.h),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12.r)),
                  ),
                  onPressed: () async {
                    if (nameController.text.isEmpty) return;
                    try {
                      final ds = ref.read(staffDataSourceProvider);
                      await ds.saveRole({
                        if (existing != null) 'id': existing['id'],
                        'name': nameController.text,
                        'permissions': selectedPerms.value.toList(),
                      });
                      ref.invalidate(rolesListProvider);
                      if (ctx.mounted) Navigator.pop(ctx);
                    } catch (e) {
                      if (context.mounted) {
                        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                      }
                    }
                  },
                  child: Text('Save Role', style: TextStyle(fontSize: 16.sp)),
                ),
              ],
            ),
          );
        },
      ),
    );
  }

  void _deleteRole(BuildContext context, WidgetRef ref, int id) {
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Delete Role'),
        content: const Text('Are you sure you want to delete this role?'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
          TextButton(
            onPressed: () async {
              try {
                final ds = ref.read(staffDataSourceProvider);
                await ds.deleteRole(id);
                ref.invalidate(rolesListProvider);
                if (ctx.mounted) Navigator.pop(ctx);
              } catch (e) {
                if (context.mounted) {
                  ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                }
              }
            },
            child: const Text('Delete', style: TextStyle(color: Colors.red)),
          ),
        ],
      ),
    );
  }
}
