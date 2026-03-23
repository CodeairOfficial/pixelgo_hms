import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class HrmScreen extends StatefulWidget {
  const HrmScreen({super.key});

  @override
  State<HrmScreen> createState() => _HrmScreenState();
}

class _HrmScreenState extends State<HrmScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _staff = [];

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

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () {}, // Add staff modal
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
                        backgroundColor: employee['status'] == 1 ? Colors.green.shade100 : Colors.red.shade100,
                        child: Icon(Icons.person, color: employee['status'] == 1 ? Colors.green : Colors.red),
                      ),
                      title: Text('${employee['firstname'] ?? ''} ${employee['lastname'] ?? ''}'),
                      subtitle: Text('Role: ${employee['role']?['name'] ?? 'Staff'} • Dept: ${employee['hrm_department']?['department_name'] ?? 'N/A'}'),
                      trailing: PopupMenuButton(
                        itemBuilder: (context) => [
                          const PopupMenuItem(value: 'edit', child: Text('Edit Profile')),
                          const PopupMenuItem(value: 'attendance', child: Text('View Attendance')),
                          const PopupMenuItem(value: 'payroll', child: Text('Generate Payroll')),
                        ],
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