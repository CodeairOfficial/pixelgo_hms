import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/staff/presentation/providers/staff_provider.dart';

class StaffListScreen extends ConsumerWidget {
  const StaffListScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final staffAsync = ref.watch(staffListProvider);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Staff Management'),
        actions: [
          IconButton(
            icon: const Icon(Icons.add),
            onPressed: () => _showStaffDialog(context, ref),
          ),
        ],
      ),
      body: staffAsync.when(
        data: (data) {
          final staffList = (data['staff']?['data'] ?? []) as List;
          if (staffList.isEmpty) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(Icons.people_outline, size: 64.sp, color: Colors.grey),
                  SizedBox(height: 16.h),
                  Text('No staff members yet', style: TextStyle(fontSize: 16.sp, color: Colors.grey)),
                  SizedBox(height: 8.h),
                  ElevatedButton.icon(
                    onPressed: () => _showStaffDialog(context, ref),
                    icon: const Icon(Icons.add),
                    label: const Text('Add Staff'),
                  ),
                ],
              ),
            );
          }
          return RefreshIndicator(
            onRefresh: () async => ref.invalidate(staffListProvider),
            child: ListView.builder(
              padding: EdgeInsets.all(16.w),
              itemCount: staffList.length,
              itemBuilder: (context, index) {
                final staff = staffList[index] as Map<String, dynamic>;
                return _StaffCard(staff: staff, ref: ref);
              },
            ),
          );
        },
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, _) => Center(child: Text('Error: $e')),
      ),
    );
  }

  void _showStaffDialog(BuildContext context, WidgetRef ref, [Map<String, dynamic>? existing]) {
    final formKey = GlobalKey<FormState>();
    final controllers = {
      'firstname': TextEditingController(text: existing?['firstname'] ?? ''),
      'lastname': TextEditingController(text: existing?['lastname'] ?? ''),
      'email': TextEditingController(text: existing?['email'] ?? ''),
      'username': TextEditingController(text: existing?['username'] ?? ''),
      'mobile': TextEditingController(text: existing?['mobile'] ?? ''),
      'password': TextEditingController(),
    };
    int? selectedRoleId = existing?['role_id'];

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => Consumer(
        builder: (context, ref, _) {
          final rolesAsync = ref.watch(rolesListProvider);
          return Container(
            height: MediaQuery.of(context).size.height * 0.85,
            decoration: BoxDecoration(
              color: Theme.of(context).scaffoldBackgroundColor,
              borderRadius: BorderRadius.vertical(top: Radius.circular(20.r)),
            ),
            padding: EdgeInsets.all(20.w),
            child: Form(
              key: formKey,
              child: ListView(
                children: [
                  Center(
                    child: Container(
                      width: 40.w, height: 4.h,
                      decoration: BoxDecoration(color: Colors.grey[300], borderRadius: BorderRadius.circular(2.r)),
                    ),
                  ),
                  SizedBox(height: 16.h),
                  Text(existing != null ? 'Edit Staff' : 'Add Staff',
                      style: TextStyle(fontSize: 20.sp, fontWeight: FontWeight.bold)),
                  SizedBox(height: 20.h),
                  ..._buildFormFields(controllers, existing != null),
                  SizedBox(height: 12.h),
                  rolesAsync.when(
                    data: (data) {
                      final roles = (data['roles'] ?? []) as List;
                      return DropdownButtonFormField<int>(
                        value: selectedRoleId,
                        decoration: InputDecoration(
                          labelText: 'Role',
                          border: OutlineInputBorder(borderRadius: BorderRadius.circular(12.r)),
                        ),
                        items: roles.map<DropdownMenuItem<int>>((r) {
                          return DropdownMenuItem(value: r['id'] as int, child: Text(r['name'] ?? ''));
                        }).toList(),
                        onChanged: (v) => selectedRoleId = v,
                        validator: (v) => v == null ? 'Select a role' : null,
                      );
                    },
                    loading: () => const CircularProgressIndicator(),
                    error: (e, _) => Text('Error loading roles: $e'),
                  ),
                  SizedBox(height: 24.h),
                  ElevatedButton(
                    style: ElevatedButton.styleFrom(
                      padding: EdgeInsets.symmetric(vertical: 14.h),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12.r)),
                    ),
                    onPressed: () async {
                      if (formKey.currentState!.validate()) {
                        try {
                          final ds = ref.read(staffDataSourceProvider);
                          await ds.saveStaff({
                            if (existing != null) 'id': existing['id'],
                            'firstname': controllers['firstname']!.text,
                            'lastname': controllers['lastname']!.text,
                            'email': controllers['email']!.text,
                            'username': controllers['username']!.text,
                            'mobile': controllers['mobile']!.text,
                            'role_id': selectedRoleId,
                            if (controllers['password']!.text.isNotEmpty)
                              'password': controllers['password']!.text,
                          });
                          ref.invalidate(staffListProvider);
                          if (ctx.mounted) Navigator.pop(ctx);
                          if (context.mounted) {
                            ScaffoldMessenger.of(context).showSnackBar(
                              const SnackBar(content: Text('Staff saved successfully')),
                            );
                          }
                        } catch (e) {
                          if (context.mounted) {
                            ScaffoldMessenger.of(context).showSnackBar(
                              SnackBar(content: Text('Error: $e')),
                            );
                          }
                        }
                      }
                    },
                    child: Text('Save', style: TextStyle(fontSize: 16.sp)),
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }

  List<Widget> _buildFormFields(Map<String, TextEditingController> c, bool isEdit) {
    return [
      _field(c['firstname']!, 'First Name', Icons.person),
      SizedBox(height: 12.h),
      _field(c['lastname']!, 'Last Name', Icons.person_outline),
      SizedBox(height: 12.h),
      _field(c['email']!, 'Email', Icons.email, TextInputType.emailAddress),
      SizedBox(height: 12.h),
      _field(c['username']!, 'Username', Icons.alternate_email),
      SizedBox(height: 12.h),
      _field(c['mobile']!, 'Mobile', Icons.phone, TextInputType.phone),
      SizedBox(height: 12.h),
      _field(c['password']!, isEdit ? 'New Password (optional)' : 'Password', Icons.lock,
          TextInputType.visiblePassword, !isEdit),
    ];
  }

  Widget _field(TextEditingController c, String label, IconData icon,
      [TextInputType type = TextInputType.text, bool required = true]) {
    return TextFormField(
      controller: c,
      keyboardType: type,
      obscureText: label.toLowerCase().contains('password'),
      decoration: InputDecoration(
        labelText: label,
        prefixIcon: Icon(icon),
        border: OutlineInputBorder(borderRadius: BorderRadius.circular(12.r)),
      ),
      validator: required ? (v) => (v == null || v.isEmpty) ? 'Required' : null : null,
    );
  }
}

class _StaffCard extends StatelessWidget {
  final Map<String, dynamic> staff;
  final WidgetRef ref;

  const _StaffCard({required this.staff, required this.ref});

  @override
  Widget build(BuildContext context) {
    final isActive = staff['status'] == 1;
    return Card(
      margin: EdgeInsets.only(bottom: 12.h),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12.r)),
      child: ListTile(
        contentPadding: EdgeInsets.symmetric(horizontal: 16.w, vertical: 8.h),
        leading: CircleAvatar(
          backgroundColor: isActive ? AppColors.primary.withOpacity(0.1) : Colors.red.withOpacity(0.1),
          child: Icon(Icons.person, color: isActive ? AppColors.primary : Colors.red),
        ),
        title: Text('${staff['firstname'] ?? ''} ${staff['lastname'] ?? ''}',
            style: TextStyle(fontWeight: FontWeight.w600, fontSize: 15.sp)),
        subtitle: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(staff['email'] ?? '', style: TextStyle(fontSize: 13.sp, color: Colors.grey[600])),
            if (staff['role'] != null)
              Container(
                margin: EdgeInsets.only(top: 4.h),
                padding: EdgeInsets.symmetric(horizontal: 8.w, vertical: 2.h),
                decoration: BoxDecoration(
                  color: AppColors.primary.withOpacity(0.1),
                  borderRadius: BorderRadius.circular(8.r),
                ),
                child: Text(staff['role']['name'] ?? '', style: TextStyle(fontSize: 11.sp, color: AppColors.primary)),
              ),
          ],
        ),
        trailing: Switch(
          value: isActive,
          onChanged: (v) async {
            try {
              final ds = ref.read(staffDataSourceProvider);
              await ds.toggleStaffStatus(staff['id']);
              ref.invalidate(staffListProvider);
            } catch (e) {
              if (context.mounted) {
                ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
              }
            }
          },
        ),
      ),
    );
  }
}
