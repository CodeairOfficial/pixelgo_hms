import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/features/pricing/presentation/providers/pricing_provider.dart';
import 'package:hotel_app/features/pricing/data/datasources/pricing_remote_data_source.dart';
import 'package:intl/intl.dart';

class PricingRuleFormScreen extends ConsumerStatefulWidget {
  final Map<String, dynamic>? rule;
  final String type; // 'seasonal' or 'demand'

  const PricingRuleFormScreen({super.key, this.rule, required this.type});

  @override
  ConsumerState<PricingRuleFormScreen> createState() => _PricingRuleFormScreenState();
}

class _PricingRuleFormScreenState extends ConsumerState<PricingRuleFormScreen> {
  final _formKey = GlobalKey<FormState>();
  late TextEditingController _nameCtrl;
  late TextEditingController _dailyAdjCtrl;
  late TextEditingController _startDateCtrl;
  late TextEditingController _endDateCtrl;
  late TextEditingController _minOccCtrl;
  late TextEditingController _maxOccCtrl;
  
  bool _isLoading = false;

  @override
  void initState() {
    super.initState();
    _nameCtrl = TextEditingController(text: widget.rule?['name']);
    _dailyAdjCtrl = TextEditingController(text: widget.rule?['daily_adjustment']?.toString());
    _startDateCtrl = TextEditingController(text: widget.rule?['start_date']);
    _endDateCtrl = TextEditingController(text: widget.rule?['end_date']);
    _minOccCtrl = TextEditingController(text: widget.rule?['occupancy_threshold_min']?.toString());
    _maxOccCtrl = TextEditingController(text: widget.rule?['occupancy_threshold_max']?.toString());
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text(widget.rule == null ? 'Add Rule' : 'Edit Rule')),
      body: SingleChildScrollView(
        padding: EdgeInsets.all(16.w),
        child: Form(
          key: _formKey,
          child: Column(
            children: [
              TextFormField(
                controller: _nameCtrl,
                decoration: const InputDecoration(labelText: 'Rule Name'),
                validator: (v) => v!.isEmpty ? 'Required' : null,
              ),
              SizedBox(height: 16.h),
              TextFormField(
                controller: _dailyAdjCtrl,
                decoration: const InputDecoration(labelText: 'Daily Adjustment Amount (+/-)'),
                keyboardType: TextInputType.number,
                validator: (v) => v!.isEmpty ? 'Required' : null,
              ),
              SizedBox(height: 16.h),
              if (widget.type == 'seasonal') ...[
                TextFormField(
                  controller: _startDateCtrl,
                  decoration: const InputDecoration(labelText: 'Start Date (YYYY-MM-DD)'),
                  readOnly: true,
                  onTap: () => _pickDate(_startDateCtrl),
                  validator: (v) => v!.isEmpty ? 'Required' : null,
                ),
                SizedBox(height: 16.h),
                TextFormField(
                  controller: _endDateCtrl,
                  decoration: const InputDecoration(labelText: 'End Date (YYYY-MM-DD)'),
                  readOnly: true,
                  onTap: () => _pickDate(_endDateCtrl),
                  validator: (v) => v!.isEmpty ? 'Required' : null,
                ),
              ],
              if (widget.type == 'demand') ...[
                Row(
                  children: [
                    Expanded(
                      child: TextFormField(
                        controller: _minOccCtrl,
                        decoration: const InputDecoration(labelText: 'Min Occupancy %'),
                        keyboardType: TextInputType.number,
                        validator: (v) => v!.isEmpty ? 'Required' : null,
                      ),
                    ),
                    SizedBox(width: 16.w),
                    Expanded(
                      child: TextFormField(
                        controller: _maxOccCtrl,
                        decoration: const InputDecoration(labelText: 'Max Occupancy %'),
                        keyboardType: TextInputType.number,
                        validator: (v) => v!.isEmpty ? 'Required' : null,
                      ),
                    ),
                  ],
                ),
              ],
              SizedBox(height: 24.h),
              ElevatedButton(
                onPressed: _isLoading ? null : _submit,
                style: ElevatedButton.styleFrom(minimumSize: Size(double.infinity, 48.h)),
                child: _isLoading ? const CircularProgressIndicator() : const Text('Save Rule'),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Future<void> _pickDate(TextEditingController ctrl) async {
    final picked = await showDatePicker(
      context: context,
      initialDate: DateTime.now(),
      firstDate: DateTime.now(),
      lastDate: DateTime.now().add(const Duration(days: 365)),
    );
    if (picked != null) {
      ctrl.text = DateFormat('yyyy-MM-dd').format(picked);
    }
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() => _isLoading = true);

    final data = {
      if (widget.rule != null) 'id': widget.rule!['id'],
      'name': _nameCtrl.text,
      'daily_adjustment': double.parse(_dailyAdjCtrl.text),
      'priority': 0,
      'is_active': 1,
    };

    if (widget.type == 'seasonal') {
      data['start_date'] = _startDateCtrl.text;
      data['end_date'] = _endDateCtrl.text;
    } else {
      data['occupancy_threshold_min'] = int.parse(_minOccCtrl.text);
      data['occupancy_threshold_max'] = int.parse(_maxOccCtrl.text);
    }

    try {
      final ds = ref.read(pricingDataSourceProvider);
      if (widget.type == 'seasonal') {
        await ds.saveSeasonalRule(data);
        ref.invalidate(seasonalRulesProvider);
      } else {
        await ds.saveDemandRule(data);
        ref.invalidate(demandRulesProvider);
      }
      if (mounted) context.pop();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }
}
