import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class DiscountRulesScreen extends StatefulWidget {
  /// Polymorphic pricing scope — one of: room_type, resort_package, event_venue.
  final String pricableType;
  const DiscountRulesScreen({super.key, this.pricableType = 'room_type'});
  @override
  State<DiscountRulesScreen> createState() => _DiscountRulesScreenState();
}

class _DiscountRulesScreenState extends State<DiscountRulesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _rules = [];
  List<dynamic> _roomTypes = [];

  static const _discountTypes = [
    {'v': 'early_bird', 'l': 'Early Bird'},
    {'v': 'last_minute', 'l': 'Last Minute'},
    {'v': 'group_booking', 'l': 'Group Booking'},
    {'v': 'loyalty', 'l': 'Loyalty'},
    {'v': 'length_of_stay', 'l': 'Length of Stay'},
    {'v': 'advance_booking', 'l': 'Advance Booking'},
  ];

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/pricing/discounts/?pricable_type=${widget.pricableType}');
      if (!mounted) return;
      final raw = res['discountRules'] ?? res['rules'];
      List<dynamic> list;
      if (raw is Map && raw['data'] is List) {
        list = List<dynamic>.from(raw['data']);
      } else if (raw is List) {
        list = raw;
      } else {
        list = [];
      }
      // Room types may be fetched via /create endpoint.
      List<dynamic> rts = res['roomTypes'] is List ? List<dynamic>.from(res['roomTypes']) : [];
      if (rts.isEmpty) {
        try {
          final c = await _api.get('/pricing/discounts/create');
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
      await _api.delete('/pricing/discounts/$id');
      _load();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Delete failed: $e')));
      }
    }
  }

  Future<void> _toggle(int id) async {
    try {
      await _api.post('/pricing/discounts/$id/toggle-active', {});
      _load();
    } catch (_) {}
  }

  void _showForm({dynamic rule}) {
    final nameCtrl = TextEditingController(text: rule?['name']?.toString() ?? '');
    final descCtrl = TextEditingController(text: rule?['description']?.toString() ?? '');
    final valueCtrl = TextEditingController(text: rule?['adjustment_value']?.toString() ?? '');
    final priorityCtrl = TextEditingController(text: rule?['priority']?.toString() ?? '5');
    final minDaysCtrl = TextEditingController(text: rule?['min_days_advance']?.toString() ?? '');
    final minStayCtrl = TextEditingController(text: rule?['min_stay_duration']?.toString() ?? '');
    final minGroupCtrl = TextEditingController(text: rule?['min_group_size']?.toString() ?? '');
    int? roomTypeId = (rule?['room_type_id'] is int)
        ? rule!['room_type_id'] as int
        : int.tryParse(rule?['room_type_id']?.toString() ?? '');
    String discountType = rule?['discount_type']?.toString() ?? 'early_bird';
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
                Text(rule == null ? 'New Discount Rule' : 'Edit Discount Rule',
                    style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 12),
                TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Name *', border: OutlineInputBorder())),
                const SizedBox(height: 12),
                DropdownButtonFormField<String>(
                  initialValue: discountType,
                  decoration: const InputDecoration(labelText: 'Discount type *', border: OutlineInputBorder()),
                  items: _discountTypes
                      .map((t) => DropdownMenuItem(value: t['v'], child: Text(t['l']!)))
                      .toList(),
                  onChanged: (v) => setSheet(() => discountType = v ?? 'early_bird'),
                ),
                const SizedBox(height: 12),
                DropdownButtonFormField<int?>(
                  initialValue: roomTypeId,
                  decoration: const InputDecoration(labelText: 'Room type (optional)', border: OutlineInputBorder()),
                  items: [
                    const DropdownMenuItem<int?>(value: null, child: Text('— All room types —')),
                    ..._roomTypes.map<DropdownMenuItem<int?>>((rt) =>
                        DropdownMenuItem<int?>(value: rt['id'] as int, child: Text(rt['name']?.toString() ?? '—'))),
                  ],
                  onChanged: (v) => setSheet(() => roomTypeId = v),
                ),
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
                    keyboardType: TextInputType.number,
                    decoration: InputDecoration(
                      labelText: adjustmentType == 'percentage' ? 'Value (%)' : 'Value (₹)',
                      border: const OutlineInputBorder(),
                    ),
                  )),
                ]),
                const SizedBox(height: 12),
                if (discountType == 'early_bird' || discountType == 'advance_booking')
                  TextField(
                    controller: minDaysCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Min days in advance', border: OutlineInputBorder()),
                  ),
                if (discountType == 'length_of_stay') ...[
                  TextField(
                    controller: minStayCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Min stay nights', border: OutlineInputBorder()),
                  ),
                  const SizedBox(height: 12),
                ],
                if (discountType == 'group_booking') ...[
                  TextField(
                    controller: minGroupCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Min group size', border: OutlineInputBorder()),
                  ),
                  const SizedBox(height: 12),
                ],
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
                      final value = double.tryParse(valueCtrl.text) ?? -1;
                      if (nameCtrl.text.trim().isEmpty || value < 0) {
                        ScaffoldMessenger.of(ctx).showSnackBar(const SnackBar(content: Text('Name + value required.')));
                        return;
                      }
                      final body = <String, dynamic>{
                        'name': nameCtrl.text.trim(),
                        if (roomTypeId != null) ...{
                          'pricable_type': widget.pricableType,
                          'pricable_id': roomTypeId,
                          if (widget.pricableType == 'room_type')
                            'room_type_id': roomTypeId,
                        },
                        'discount_type': discountType,
                        'adjustment_type': adjustmentType,
                        'adjustment_value': value,
                        if (minDaysCtrl.text.isNotEmpty)
                          'min_days_advance': int.tryParse(minDaysCtrl.text) ?? 1,
                        if (minStayCtrl.text.isNotEmpty)
                          'min_stay_duration': int.tryParse(minStayCtrl.text) ?? 1,
                        if (minGroupCtrl.text.isNotEmpty)
                          'min_group_size': int.tryParse(minGroupCtrl.text) ?? 2,
                        'priority': int.tryParse(priorityCtrl.text) ?? 5,
                        'description': descCtrl.text.trim(),
                        if (isActive) 'is_active': 1,
                      };
                      try {
                        if (rule == null) {
                          await _api.post('/pricing/discounts/store', body);
                        } else {
                          await _api.post('/pricing/discounts/${rule['id']}', {...body, '_method': 'PUT'});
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

  String _typeLabel(String? v) =>
      _discountTypes.firstWhere((t) => t['v'] == v, orElse: () => {'l': v ?? '—'})['l']!;

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    final isNarrow = MediaQuery.of(context).size.width < 480;
    return Scaffold(
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => _showForm(),
        icon: const Icon(Icons.add),
        label: const Text('New Discount'),
      ),
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              const Expanded(child: Text('Discount Rules', style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold), overflow: TextOverflow.ellipsis)),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _load),
            ]),
            const SizedBox(height: 8),
            Expanded(
              child: Card(
                child: _rules.isEmpty
                    ? const Center(child: Text('No discount rules yet.'))
                    : ListView.separated(
                        itemCount: _rules.length,
                        separatorBuilder: (_, _) => const Divider(height: 1),
                        itemBuilder: (context, i) {
                          final r = _rules[i];
                          final active = r['is_active'] == 1 || r['is_active'] == true;
                          final adj = r['adjustment_type'] == 'percentage'
                              ? '${r['adjustment_value']}% off'
                              : '₹${r['adjustment_value']} off';
                          return ListTile(
                            leading: CircleAvatar(
                              backgroundColor: active ? MistralColors.blue.withValues(alpha: 0.12) : MistralColors.muted.withValues(alpha: 0.12),
                              child: Icon(Icons.local_offer, color: active ? MistralColors.blue : MistralColors.muted),
                            ),
                            title: Text(r['name']?.toString() ?? '—'),
                            subtitle: Text('${_typeLabel(r['discount_type']?.toString())} • $adj • P${r['priority']}'),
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
