import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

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
      final res = await _api.get('/hrm/payroll');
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
    final monthController = TextEditingController(text: payroll?['month']?.toString().split('-').last ?? '');
    final yearController = TextEditingController(text: payroll?['month']?.toString().split('-').first ?? payroll?['year']?.toString() ?? '');
    final basicController = TextEditingController(text: payroll?['basic_salary']?.toString() ?? '');
    final allowanceController = TextEditingController(text: payroll?['allowances']?.toString() ?? '0');
    final deductionController = TextEditingController(text: payroll?['deductions']?.toString() ?? '0');
    int status = int.tryParse(payroll?['status']?.toString() ?? '0') ?? 0;
    final noteController = TextEditingController(text: payroll?['note']?.toString() ?? '');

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
                            controller: allowanceController,
                            keyboardType: TextInputType.number,
                            decoration: const InputDecoration(labelText: 'Allowances', border: OutlineInputBorder()),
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
                    DropdownButtonFormField<int>(
                      value: status,
                      isExpanded: true,
                      decoration: const InputDecoration(labelText: 'Status', border: OutlineInputBorder()),
                      items: const [
                        DropdownMenuItem(value: 0, child: Text('Unpaid')),
                        DropdownMenuItem(value: 1, child: Text('Paid')),
                      ],
                      onChanged: (v) => setDialogState(() => status = v ?? 0),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: noteController,
                      decoration: const InputDecoration(labelText: 'Note (optional)', border: OutlineInputBorder()),
                      maxLines: 2,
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
                      final monthVal = int.tryParse(monthController.text.trim()) ?? 1;
                      final yearVal = yearController.text.trim();
                      final monthStr = '$yearVal-${monthVal.toString().padLeft(2, '0')}';
                      final endpoint = payroll == null ? '/hrm/payroll/store' : '/hrm/payroll/update/${payroll['id']}';
                      await _api.post(endpoint, {
                        'staff_id': staffId,
                        'month': monthStr,
                        'basic_salary': double.tryParse(basicController.text.trim()) ?? 0,
                        'allowances': double.tryParse(allowanceController.text.trim()) ?? 0,
                        'deductions': double.tryParse(deductionController.text.trim()) ?? 0,
                        'status': status,
                        'note': noteController.text.trim().isEmpty ? null : noteController.text.trim(),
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
    final v = int.tryParse((s ?? '0').toString()) ?? 0;
    if (v == 1) return MistralColors.green;
    return MistralColors.orange;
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
                    final status = p['status']?.toString() ?? '0';
                    final total = p['net_salary'] ?? ((p['basic_salary'] ?? 0) + (p['allowances'] ?? 0) - (p['deductions'] ?? 0));
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: _statusColor(status).withAlpha(30),
                        child: Icon(Icons.payments, color: _statusColor(status)),
                      ),
                      title: Text('$name • ${status == '1' ? 'PAID' : 'UNPAID'}'),
                      subtitle: Text('Month: ${p['month']} • Basic: ${p['basic_salary']} • Net: $total'),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(
                            icon: const Icon(Icons.edit, color: MistralColors.blue),
                            onPressed: () => _showPayrollForm(payroll: p),
                          ),
                          IconButton(
                            icon: const Icon(Icons.delete, color: MistralColors.red),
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
                                      child: const Text('Delete', style: TextStyle(color: MistralColors.red)),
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
