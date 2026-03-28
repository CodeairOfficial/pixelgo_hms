import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class PayrollScreen extends StatefulWidget {
  const PayrollScreen({super.key});

  @override
  State<PayrollScreen> createState() => _PayrollScreenState();
}

class _PayrollScreenState extends State<PayrollScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _payrolls = [];
  List<dynamic> _staffs = [];

  @override
  void initState() {
    super.initState();
    _fetchPayrolls();
  }

  Future<void> _fetchPayrolls() async {
    try {
      final res = await _api.get('/hrm/payroll/');
      if (mounted) {
        setState(() {
          _payrolls = res['payrolls']['data'] ?? res['payrolls'] ?? [];
          _staffs = res['staffs'] ?? [];
          _loading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showPayrollForm({dynamic payroll}) {
    String? staffId = payroll?['staff_id']?.toString();
    final monthController = TextEditingController(text: payroll?['month']?.toString() ?? '');
    final yearController = TextEditingController(text: payroll?['year']?.toString() ?? '');
    final basicController = TextEditingController(text: payroll?['basic_salary']?.toString() ?? '');
    final bonusController = TextEditingController(text: payroll?['bonus']?.toString() ?? '0');
    final deductionController = TextEditingController(text: payroll?['deductions']?.toString() ?? '0');
    String status = (payroll?['status']?.toString() ?? 'pending');

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(payroll == null ? 'Create Payroll' : 'Edit Payroll'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    DropdownButtonFormField<String>(
                      value: staffId,
                      isExpanded: true,
                      decoration: const InputDecoration(labelText: 'Staff', border: OutlineInputBorder()),
                      items: _staffs.map((s) {
                        final name = '${s['firstname'] ?? ''} ${s['lastname'] ?? ''}'.trim();
                        return DropdownMenuItem<String>(
                          value: s['id'].toString(),
                          child: Text(name.isEmpty ? 'Staff #${s['id']}' : name),
                        );
                      }).toList(),
                      onChanged: (v) => setDialogState(() => staffId = v),
                    ),
                    const SizedBox(height: 16),
                    Row(
                      children: [
                        Expanded(
                          child: TextField(
                            controller: monthController,
                            keyboardType: TextInputType.number,
                            decoration: const InputDecoration(labelText: 'Month (1-12)', border: OutlineInputBorder()),
                          ),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: TextField(
                            controller: yearController,
                            keyboardType: TextInputType.number,
                            decoration: const InputDecoration(labelText: 'Year', border: OutlineInputBorder()),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: basicController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(labelText: 'Basic Salary', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    Row(
                      children: [
                        Expanded(
                          child: TextField(
                            controller: bonusController,
                            keyboardType: TextInputType.number,
                            decoration: const InputDecoration(labelText: 'Bonus', border: OutlineInputBorder()),
                          ),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: TextField(
                            controller: deductionController,
                            keyboardType: TextInputType.number,
                            decoration: const InputDecoration(labelText: 'Deductions', border: OutlineInputBorder()),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 16),
                    DropdownButtonFormField<String>(
                      value: status,
                      isExpanded: true,
                      decoration: const InputDecoration(labelText: 'Status', border: OutlineInputBorder()),
                      items: const [
                        DropdownMenuItem(value: 'pending', child: Text('Pending')),
                        DropdownMenuItem(value: 'processed', child: Text('Processed')),
                        DropdownMenuItem(value: 'paid', child: Text('Paid')),
                      ],
                      onChanged: (v) => setDialogState(() => status = v ?? 'pending'),
                    ),
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                ElevatedButton(
                  onPressed: () async {
                    if (staffId == null || monthController.text.isEmpty || yearController.text.isEmpty || basicController.text.isEmpty) {
                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Fill all required fields')));
                      return;
                    }
                    try {
                      final endpoint = payroll == null ? '/hrm/payroll/store' : '/hrm/payroll/update/${payroll['id']}';
                      await _api.post(endpoint, {
                        'staff_id': staffId,
                        'month': monthController.text,
                        'year': yearController.text,
                        'basic_salary': basicController.text,
                        'bonus': bonusController.text,
                        'deductions': deductionController.text,
                        'status': status,
                      });
                      if (context.mounted) {
                        Navigator.pop(context);
                        _fetchPayrolls();
                      }
                    } catch (e) {
                      if (context.mounted) {
                        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                      }
                    }
                  },
                  child: const Text('Save'),
                ),
              ],
            );
          },
        );
      },
    );
  }

  void _deletePayroll(int id) async {
    try {
      await _api.post('/hrm/payroll/delete/$id', {});
      _fetchPayrolls();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  Color _statusColor(String? s) {
    switch ((s ?? '').toLowerCase()) {
      case 'paid':
        return Colors.green;
      case 'processed':
        return Colors.blue;
      default:
        return Colors.orange;
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showPayrollForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Payroll Management', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _payrolls.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final p = _payrolls[index];
                    final staff = p['staff'];
                    final name = staff != null ? '${staff['firstname'] ?? ''} ${staff['lastname'] ?? ''}'.trim() : 'Staff #${p['staff_id']}';
                    final status = p['status']?.toString() ?? 'pending';
                    final total = (p['basic_salary'] ?? 0) + (p['bonus'] ?? 0) - (p['deductions'] ?? 0);
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: _statusColor(status).withAlpha(30),
                        child: Icon(Icons.payments, color: _statusColor(status)),
                      ),
                      title: Text('$name • $status'.toUpperCase()),
                      subtitle: Text('Month: ${p['month']}/${p['year']} • Basic: ${p['basic_salary']} • Net: $total'),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(
                            icon: const Icon(Icons.edit, color: Colors.blue),
                            onPressed: () => _showPayrollForm(payroll: p),
                          ),
                          IconButton(
                            icon: const Icon(Icons.delete, color: Colors.red),
                            onPressed: () {
                              showDialog(
                                context: context,
                                builder: (context) => AlertDialog(
                                  title: const Text('Confirm Deletion'),
                                  content: const Text('Delete this payroll record?'),
                                  actions: [
                                    TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                                    TextButton(
                                      onPressed: () {
                                        Navigator.pop(context);
                                        _deletePayroll(p['id']);
                                      },
                                      child: const Text('Delete', style: TextStyle(color: Colors.red)),
                                    ),
                                  ],
                                ),
                              );
                            },
                          )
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

