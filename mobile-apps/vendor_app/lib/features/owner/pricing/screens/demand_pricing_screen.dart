import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class DemandPricingScreen extends StatefulWidget {
  /// Polymorphic pricing scope — one of: room_type, resort_package, event_venue.
  final String pricableType;
  const DemandPricingScreen({super.key, this.pricableType = 'room_type'});
  @override
  State<DemandPricingScreen> createState() => _DemandPricingScreenState();
}

class _DemandPricingScreenState extends State<DemandPricingScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _rules = [];
  List<dynamic> _roomTypes = [];

  static const _demandTypes = [
    {'v': 'occupancy_based', 'l': 'Occupancy Based'},
    {'v': 'booking_velocity', 'l': 'Booking Velocity'},
    {'v': 'seasonal_demand', 'l': 'Seasonal Demand'},
    {'v': 'event_based', 'l': 'Event Based'},
    {'v': 'day_of_week', 'l': 'Day of Week'},
  ];
  static const _conditions = [
    {'v': 'greater_than', 'l': '>'},
    {'v': 'less_than', 'l': '<'},
    {'v': 'equal_to', 'l': '='},
    {'v': 'between', 'l': 'between'},
  ];

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/pricing/demand/?pricable_type=${widget.pricableType}');
      if (!mounted) return;
      final raw = res['demandRules'] ?? res['rules'];
      List<dynamic> list;
      if (raw is Map && raw['data'] is List) {
        list = List<dynamic>.from(raw['data']);
      } else if (raw is List) {
        list = raw;
      } else {
        list = [];
      }
      List<dynamic> rts = res['roomTypes'] is List ? List<dynamic>.from(res['roomTypes']) : [];
      if (rts.isEmpty) {
        try {
          final c = await _api.get('/pricing/demand/create');
          rts = c['roomTypes'] is List ? List<dynamic>.from(c['roomTypes']) : [];
        } catch (_) {}
      }
      setState(() {
        _rules = list;
        _roomTypes = rts;
        _loading = false;
      });
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _delete(int id) async {
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Delete rule?'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red),
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Delete'),
          ),
        ],
      ),
    );
    if (ok != true) return;
    try {
      await _api.delete('/pricing/demand/$id');
      _load();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Delete failed: $e')));
      }
    }
  }

  Future<void> _toggle(int id) async {
    try {
      await _api.post('/pricing/demand/$id/toggle-active', {});
      _load();
    } catch (_) {}
  }

  void _showForm({dynamic rule}) {
    if (_roomTypes.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Add an active room type first.')));
      return;
    }
    final nameCtrl = TextEditingController(text: rule?['name']?.toString() ?? '');
    final descCtrl = TextEditingController(text: rule?['description']?.toString() ?? '');
    final triggerCtrl = TextEditingController(text: rule?['trigger_value']?.toString() ?? '');
    final triggerMaxCtrl = TextEditingController(text: rule?['trigger_value_max']?.toString() ?? '');
    final valueCtrl = TextEditingController(text: rule?['adjustment_value']?.toString() ?? '');
    final priorityCtrl = TextEditingController(text: rule?['priority']?.toString() ?? '5');
    int roomTypeId = (rule?['room_type_id'] is int)
        ? rule!['room_type_id'] as int
        : int.tryParse(rule?['room_type_id']?.toString() ?? '') ?? (_roomTypes.first['id'] as int);
    String demandType = rule?['demand_type']?.toString() ?? 'occupancy_based';
    String triggerCondition = rule?['trigger_condition']?.toString() ?? 'greater_than';
    String adjustmentType = rule?['adjustment_type']?.toString() ?? 'percentage';
    bool isActive = rule == null ? true : (rule['is_active'] == 1 || rule['is_active'] == true);

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setSheet) => Padding(
          padding: EdgeInsets.only(left: 16, right: 16, top: 16, bottom: 16 + MediaQuery.of(ctx).viewInsets.bottom),
          child: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(rule == null ? 'New Demand Rule' : 'Edit Demand Rule',
                    style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 12),
                TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Name *', border: OutlineInputBorder())),
                const SizedBox(height: 12),
                DropdownButtonFormField<int>(
                  initialValue: roomTypeId,
                  decoration: const InputDecoration(labelText: 'Room type *', border: OutlineInputBorder()),
                  items: _roomTypes.map<DropdownMenuItem<int>>((rt) =>
                      DropdownMenuItem(value: rt['id'] as int, child: Text(rt['name']?.toString() ?? '—'))).toList(),
                  onChanged: (v) => setSheet(() => roomTypeId = v ?? roomTypeId),
                ),
                const SizedBox(height: 12),
                DropdownButtonFormField<String>(
                  initialValue: demandType,
                  decoration: const InputDecoration(labelText: 'Demand type *', border: OutlineInputBorder()),
                  items: _demandTypes.map((t) => DropdownMenuItem(value: t['v'], child: Text(t['l']!))).toList(),
                  onChanged: (v) => setSheet(() => demandType = v ?? 'occupancy_based'),
                ),
                const SizedBox(height: 12),
                Row(children: [
                  Expanded(child: DropdownButtonFormField<String>(
                    initialValue: triggerCondition,
                    decoration: const InputDecoration(labelText: 'Condition', border: OutlineInputBorder()),
                    items: _conditions.map((c) => DropdownMenuItem(value: c['v'], child: Text(c['l']!))).toList(),
                    onChanged: (v) => setSheet(() => triggerCondition = v ?? 'greater_than'),
                  )),
                  const SizedBox(width: 8),
                  Expanded(child: TextField(
                    controller: triggerCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Trigger value', border: OutlineInputBorder()),
                  )),
                ]),
                if (triggerCondition == 'between') ...[
                  const SizedBox(height: 12),
                  TextField(
                    controller: triggerMaxCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Max trigger value', border: OutlineInputBorder()),
                  ),
                ],
                const SizedBox(height: 12),
                Row(children: [
                  Expanded(child: DropdownButtonFormField<String>(
                    initialValue: adjustmentType,
                    decoration: const InputDecoration(labelText: 'Adjustment', border: OutlineInputBorder()),
                    items: const [
                      DropdownMenuItem(value: 'percentage', child: Text('Percentage')),
                      DropdownMenuItem(value: 'fixed', child: Text('Fixed ₹')),
                    ],
                    onChanged: (v) => setSheet(() => adjustmentType = v ?? 'percentage'),
                  )),
                  const SizedBox(width: 8),
                  Expanded(child: TextField(
                    controller: valueCtrl,
                    keyboardType: TextInputType.numberWithOptions(signed: true),
                    decoration: InputDecoration(
                      labelText: adjustmentType == 'percentage' ? 'Value (%)' : 'Value (₹)',
                      border: const OutlineInputBorder(),
                      helperText: 'Negative = discount, positive = surge',
                    ),
                  )),
                ]),
                const SizedBox(height: 12),
                TextField(
                  controller: priorityCtrl,
                  keyboardType: TextInputType.number,
                  decoration: const InputDecoration(labelText: 'Priority (1–10)', border: OutlineInputBorder()),
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: descCtrl,
                  maxLines: 2,
                  decoration: const InputDecoration(labelText: 'Description', border: OutlineInputBorder()),
                ),
                SwitchListTile(
                  contentPadding: EdgeInsets.zero,
                  title: const Text('Active'),
                  value: isActive,
                  onChanged: (v) => setSheet(() => isActive = v),
                ),
                const SizedBox(height: 12),
                Row(children: [
                  Expanded(child: TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel'))),
                  const SizedBox(width: 8),
                  Expanded(child: ElevatedButton(
                    onPressed: () async {
                      final trigger = double.tryParse(triggerCtrl.text);
                      final value = double.tryParse(valueCtrl.text);
                      if (nameCtrl.text.trim().isEmpty || trigger == null || value == null) {
                        ScaffoldMessenger.of(ctx).showSnackBar(const SnackBar(content: Text('All required fields must be filled.')));
                        return;
                      }
                      final body = <String, dynamic>{
                        'name': nameCtrl.text.trim(),
                        'pricable_type': widget.pricableType,
                        'pricable_id': roomTypeId,
                        if (widget.pricableType == 'room_type') 'room_type_id': roomTypeId,
                        'demand_type': demandType,
                        'trigger_condition': triggerCondition,
                        'trigger_value': trigger,
                        if (triggerCondition == 'between' && triggerMaxCtrl.text.isNotEmpty)
                          'trigger_value_max': double.tryParse(triggerMaxCtrl.text) ?? trigger,
                        'adjustment_type': adjustmentType,
                        'adjustment_value': value,
                        'priority': int.tryParse(priorityCtrl.text) ?? 5,
                        'description': descCtrl.text.trim(),
                        if (isActive) 'is_active': 1,
                      };
                      try {
                        if (rule == null) {
                          await _api.post('/pricing/demand/store', body);
                        } else {
                          await _api.post('/pricing/demand/${rule['id']}', {...body, '_method': 'PUT'});
                        }
                        if (!ctx.mounted) return;
                        Navigator.pop(ctx);
                        _load();
                      } catch (e) {
                        if (!ctx.mounted) return;
                        ScaffoldMessenger.of(ctx).showSnackBar(SnackBar(content: Text('Error: $e')));
                      }
                    },
                    child: Text(rule == null ? 'Create' : 'Update'),
                  )),
                ]),
              ],
            ),
          ),
        ),
      ),
    );
  }

  String _typeLabel(String? v) => _demandTypes.firstWhere((t) => t['v'] == v, orElse: () => {'l': v ?? '—'})['l']!;
  String _condLabel(String? v) => _conditions.firstWhere((c) => c['v'] == v, orElse: () => {'l': v ?? '—'})['l']!;

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    final isNarrow = MediaQuery.of(context).size.width < 480;
    return Scaffold(
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => _showForm(),
        icon: const Icon(Icons.add),
        label: const Text('New Rule'),
      ),
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              const Expanded(child: Text('Demand Pricing', style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold), overflow: TextOverflow.ellipsis)),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _load),
            ]),
            const SizedBox(height: 8),
            Expanded(
              child: Card(
                child: _rules.isEmpty
                    ? const Center(child: Text('No demand rules yet.'))
                    : ListView.separated(
                        itemCount: _rules.length,
                        separatorBuilder: (_, _) => const Divider(height: 1),
                        itemBuilder: (context, i) {
                          final r = _rules[i];
                          final active = r['is_active'] == 1 || r['is_active'] == true;
                          final val = r['adjustment_value']?.toString() ?? '0';
                          final adj = r['adjustment_type'] == 'percentage' ? '$val%' : '₹$val';
                          return ListTile(
                            leading: CircleAvatar(
                              backgroundColor: active ? MistralColors.orangeDeep.withValues(alpha: 0.12) : MistralColors.muted.withValues(alpha: 0.12),
                              child: Icon(Icons.trending_up, color: active ? MistralColors.orangeDeep : MistralColors.muted),
                            ),
                            title: Text(r['name']?.toString() ?? '—'),
                            subtitle: Text(
                              '${_typeLabel(r['demand_type']?.toString())} '
                              '${_condLabel(r['trigger_condition']?.toString())} ${r['trigger_value']} → $adj • P${r['priority']}',
                            ),
                            trailing: Row(mainAxisSize: MainAxisSize.min, children: [
                              Switch(value: active, onChanged: (_) => _toggle(r['id'] as int)),
                              IconButton(icon: const Icon(Icons.edit, color: MistralColors.blue), onPressed: () => _showForm(rule: r)),
                              IconButton(icon: const Icon(Icons.delete_outline, color: MistralColors.red), onPressed: () => _delete(r['id'] as int)),
                            ]),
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
