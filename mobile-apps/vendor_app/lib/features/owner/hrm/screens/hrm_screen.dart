import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'dart:convert';
import 'package:shared_core/core/api/api_client.dart';

class HrmScreen extends StatefulWidget {
  const HrmScreen({super.key});

  @override
  State<HrmScreen> createState() => _HrmScreenState();
}

class _HrmScreenState extends State<HrmScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _staff = [];
  List<dynamic> _roles = [];
  List<dynamic> _hotels = [];
  List<dynamic> _departments = [];
  List<dynamic> _positions = [];

  @override
  void initState() {
    super.initState();
    _fetchStaff();
  }

  Future<void> _fetchStaff() async {
    try {
      final response = await _api.get('/staff');
      if (mounted) {
        setState(() {
          _staff = response['allStaff']['data'] ?? response['allStaff'] ?? [];
          _roles = response['roles'] ?? [];
          _hotels = response['hotels'] ?? [];
          _departments = response['departments'] ?? [];
          _positions = response['positions'] ?? [];
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _openStaffForm({Map<String, dynamic>? staff}) async {
    final isEdit = staff != null;
    final firstCtrl = TextEditingController(text: staff?['firstname']?.toString() ?? '');
    final lastCtrl = TextEditingController(text: staff?['lastname']?.toString() ?? '');
    final emailCtrl = TextEditingController(text: staff?['email']?.toString() ?? '');
    final passCtrl = TextEditingController();

    int? roleId = staff?['role_id'] ?? staff?['role']?['id'] ?? (_roles.isNotEmpty ? _roles.first['id'] : null);
    int? deptId = staff?['hrm_department_id'] ?? staff?['hrm_department']?['id'];
    int? posId = staff?['hrm_position_id'] ?? staff?['hrm_position']?['id'];

    final allowedHotelIds = <int>{};
    final rawAllowed = staff?['allowed_hotel_ids'];
    if (rawAllowed is String) {
      try {
        final decoded = jsonDecode(rawAllowed);
        if (decoded is List) {
          for (final v in decoded) {
            final id = int.tryParse(v.toString());
            if (id != null) allowedHotelIds.add(id);
          }
        }
      } catch (_) {}
    } else if (rawAllowed is List) {
      for (final v in rawAllowed) {
        final id = int.tryParse(v.toString());
        if (id != null) allowedHotelIds.add(id);
      }
    }

    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: Text(isEdit ? 'Edit Staff' : 'Add Staff'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                TextField(controller: firstCtrl, decoration: const InputDecoration(labelText: 'First Name')),
                TextField(controller: lastCtrl, decoration: const InputDecoration(labelText: 'Last Name')),
                TextField(controller: emailCtrl, decoration: const InputDecoration(labelText: 'Email')),
                DropdownButtonFormField<int>(
                  value: roleId,
                  decoration: const InputDecoration(labelText: 'Role'),
                  items: _roles
                      .map<DropdownMenuItem<int>>(
                        (r) => DropdownMenuItem<int>(
                          value: r['id'],
                          child: Text(r['name']?.toString() ?? 'Role'),
                        ),
                      )
                      .toList(),
                  onChanged: (v) => setModal(() => roleId = v),
                ),
                DropdownButtonFormField<int>(
                  value: deptId,
                  decoration: const InputDecoration(labelText: 'Department (optional)'),
                  items: [
                    const DropdownMenuItem<int>(value: null, child: Text('None')),
                    ..._departments.map<DropdownMenuItem<int>>(
                      (d) => DropdownMenuItem<int>(
                        value: d['id'],
                        child: Text(d['department_name']?.toString() ?? 'Department'),
                      ),
                    )
                  ],
                  onChanged: (v) => setModal(() => deptId = v),
                ),
                DropdownButtonFormField<int>(
                  value: posId,
                  decoration: const InputDecoration(labelText: 'Position (optional)'),
                  items: [
                    const DropdownMenuItem<int>(value: null, child: Text('None')),
                    ..._positions.map<DropdownMenuItem<int>>(
                      (p) => DropdownMenuItem<int>(
                        value: p['id'],
                        child: Text(p['position_name']?.toString() ?? 'Position'),
                      ),
                    )
                  ],
                  onChanged: (v) => setModal(() => posId = v),
                ),
                TextField(
                  controller: passCtrl,
                  obscureText: true,
                  decoration: InputDecoration(labelText: isEdit ? 'Password (optional)' : 'Password'),
                ),
                const SizedBox(height: 8),
                if (_hotels.isNotEmpty) ...[
                  const Align(alignment: Alignment.centerLeft, child: Text('Allowed Outlets', style: TextStyle(fontWeight: FontWeight.bold))),
                  const SizedBox(height: 6),
                  ..._hotels.map((h) {
                    final id = h['id'];
                    final selected = allowedHotelIds.contains(id);
                    return CheckboxListTile(
                      value: selected,
                      onChanged: (v) => setModal(() {
                        if (v == true) {
                          allowedHotelIds.add(id);
                        } else {
                          allowedHotelIds.remove(id);
                        }
                      }),
                      title: Text(h['name']?.toString() ?? ''),
                      dense: true,
                      controlAffinity: ListTileControlAffinity.leading,
                      contentPadding: EdgeInsets.zero,
                    );
                  }),
                ],
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                if (firstCtrl.text.trim().isEmpty || lastCtrl.text.trim().isEmpty || emailCtrl.text.trim().isEmpty) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Firstname, lastname, email are required')));
                  return;
                }
                if (roleId == null) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Role is required')));
                  return;
                }
                if (!isEdit && passCtrl.text.trim().length < 6) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Password must be at least 6 characters')));
                  return;
                }
                try {
                  final endpoint = isEdit ? '/staff/save/${staff!['id']}' : '/staff/save';
                  final payload = <String, dynamic>{
                    'firstname': firstCtrl.text.trim(),
                    'lastname': lastCtrl.text.trim(),
                    'email': emailCtrl.text.trim(),
                    'role_id': roleId,
                    'hrm_department_id': deptId,
                    'hrm_position_id': posId,
                    'allowed_hotel_ids': allowedHotelIds.toList(),
                  };
                  if (passCtrl.text.trim().isNotEmpty) {
                    payload['password'] = passCtrl.text.trim();
                  }
                  await _api.post(endpoint, payload);
                  if (mounted) Navigator.pop(c);
                  await _fetchStaff();
                } catch (e) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
                }
              },
              child: const Text('Save'),
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _toggleStatus(int id) async {
    try {
      await _api.post('/staff/switch-status/$id', {});
      await _fetchStaff();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _openStaffForm(),
        child: const Icon(Icons.person_add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Manage Staff', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _staff.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final employee = _staff[index];
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: employee['status'] == 1 ? MistralColors.mint : MistralColors.errorTint,
                        child: Icon(Icons.person, color: employee['status'] == 1 ? MistralColors.green : MistralColors.red),
                      ),
                      title: Text('${employee['firstname'] ?? ''} ${employee['lastname'] ?? ''}'),
                      subtitle: Text('Role: ${employee['role']?['name'] ?? 'Staff'} • Dept: ${employee['hrm_department']?['department_name'] ?? 'N/A'}'),
                      trailing: PopupMenuButton(
                        itemBuilder: (context) => [
                          const PopupMenuItem(value: 'edit', child: Text('Edit Profile')),
                          PopupMenuItem(value: 'toggle', child: Text(employee['status'] == 1 ? 'Disable' : 'Enable')),
                        ],
                        onSelected: (val) {
                          if (val == 'edit') {
                            _openStaffForm(staff: Map<String, dynamic>.from(employee as Map));
                          } else if (val == 'toggle') {
                            _toggleStatus(employee['id']);
                          }
                        },
                      ),
                    );
                  },
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
