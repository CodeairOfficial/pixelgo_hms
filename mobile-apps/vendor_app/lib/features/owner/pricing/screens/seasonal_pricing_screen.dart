import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Seasonal pricing rule manager — CRUD against /pricing/seasonal.
class SeasonalPricingScreen extends StatefulWidget {
  /// Polymorphic pricing scope — one of: room_type, resort_package, event_venue.
  /// Defaults to room_type so existing hotel-only callers don't break.
  final String pricableType;
  const SeasonalPricingScreen({super.key, this.pricableType = 'room_type'});
  @override
  State<SeasonalPricingScreen> createState() => _SeasonalPricingScreenState();
}

class _SeasonalPricingScreenState extends State<SeasonalPricingScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _rules = [];
  List<dynamic> _roomTypes = [];

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      // Filter by the active business mode so resort/banquet vendors only
      // see their own scope's rules. Backend defaults to room_type for
      // legacy hotel-only Flutter builds.
      final res = await _api.get('/pricing/seasonal/?pricable_type=${widget.pricableType}');
      if (!mounted) return;
      final raw = res['seasonalRules'];
      List<dynamic> list;
      if (raw is Map && raw['data'] is List) {
        list = List<dynamic>.from(raw['data']);
      } else if (raw is List) {
        list = raw;
      } else {
        list = [];
      }
      // Group 9 (sweep): fall back to the create endpoint for the
      // form's room-type list, like the demand screen does — the
      // endpoint existed but no screen called it.
      List<dynamic> rts = res['roomTypes'] is List ? List<dynamic>.from(res['roomTypes']) : [];
      if (rts.isEmpty) {
        try {
          final c = await _api.get('/pricing/seasonal/create');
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
    final ok = await _confirmDelete();
    if (ok != true) return;
    try {
      await _api.delete('/pricing/seasonal/$id');
      _load();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Delete failed: $e')));
      }
    }
  }

  Future<void> _toggle(int id) async {
    try {
      await _api.post('/pricing/seasonal/$id/toggle-active', {});
      _load();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Toggle failed: $e')));
      }
    }
  }

  Future<bool?> _confirmDelete() => showDialog<bool>(
        context: context,
        builder: (ctx) => AlertDialog(
          title: const Text('Delete rule?'),
          content: const Text('This cannot be undone.'),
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

  void _showForm({dynamic rule}) {
    if (_roomTypes.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Add an active room type first.')),
      );
      return;
    }
    final nameCtrl = TextEditingController(text: rule?['name']?.toString() ?? '');
    final descCtrl = TextEditingController(text: rule?['description']?.toString() ?? '');
    final valueCtrl = TextEditingController(text: rule?['adjustment_value']?.toString() ?? '');
    final priorityCtrl = TextEditingController(text: rule?['priority']?.toString() ?? '5');
    DateTime startDate = rule?['start_date'] != null
        ? DateTime.tryParse(rule['start_date'].toString()) ?? DateTime.now()
        : DateTime.now();
    DateTime endDate = rule?['end_date'] != null
        ? DateTime.tryParse(rule['end_date'].toString()) ?? DateTime.now().add(const Duration(days: 7))
        : DateTime.now().add(const Duration(days: 7));
    int roomTypeId = (rule?['room_type_id'] is int)
        ? rule!['room_type_id'] as int
        : int.tryParse(rule?['room_type_id']?.toString() ?? '') ?? (_roomTypes.first['id'] as int);
    String adjustmentType = rule?['adjustment_type']?.toString() ?? 'percentage';
    bool isActive = rule == null ? true : (rule['is_active'] == 1 || rule['is_active'] == true);

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setSheet) => Padding(
          padding: EdgeInsets.only(
            left: 16, right: 16, top: 16,
            bottom: 16 + MediaQuery.of(ctx).viewInsets.bottom,
          ),
          child: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(rule == null ? 'New Seasonal Rule' : 'Edit Seasonal Rule',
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
                Row(children: [
                  Expanded(child: InkWell(
                    onTap: () async {
                      final p = await showDatePicker(context: ctx, initialDate: startDate, firstDate: DateTime(2020), lastDate: DateTime(2030));
                      if (p != null) setSheet(() => startDate = p);
                    },
                    child: InputDecorator(
                      decoration: const InputDecoration(labelText: 'Start *', border: OutlineInputBorder()),
                      child: Text(_fmtDate(startDate)),
                    ),
                  )),
                  const SizedBox(width: 8),
                  Expanded(child: InkWell(
                    onTap: () async {
                      final p = await showDatePicker(context: ctx, initialDate: endDate, firstDate: startDate, lastDate: DateTime(2030));
                      if (p != null) setSheet(() => endDate = p);
                    },
                    child: InputDecorator(
                      decoration: const InputDecoration(labelText: 'End *', border: OutlineInputBorder()),
                      child: Text(_fmtDate(endDate)),
                    ),
                  )),
                ]),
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
                      final priority = int.tryParse(priorityCtrl.text) ?? 5;
                      if (nameCtrl.text.trim().isEmpty || value < 0) {
                        ScaffoldMessenger.of(ctx).showSnackBar(
                          const SnackBar(content: Text('Name and non-negative value required.')),
                        );
                        return;
                      }
                      final body = <String, dynamic>{
                        'name': nameCtrl.text.trim(),
                        // Polymorphic — backend writes both pricable_type
                        // /pricable_id AND legacy room_type_id (when type
                        // is room_type) for back-compat.
                        'pricable_type': widget.pricableType,
                        'pricable_id': roomTypeId,
                        if (widget.pricableType == 'room_type') 'room_type_id': roomTypeId,
                        'start_date': _fmtDate(startDate),
                        'end_date': _fmtDate(endDate),
                        'adjustment_type': adjustmentType,
                        'adjustment_value': value,
                        'priority': priority,
                        'description': descCtrl.text.trim(),
                        if (isActive) 'is_active': 1,
                      };
                      try {
                        if (rule == null) {
                          await _api.post('/pricing/seasonal/store', body);
                        } else {
                          // Backend uses PUT for update; ApiClient doesn't expose put — use post with _method override.
                          await _api.post('/pricing/seasonal/${rule['id']}', {...body, '_method': 'PUT'});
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

  String _fmtDate(DateTime d) =>
      '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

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
              const Expanded(child: Text('Seasonal Pricing', style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold), overflow: TextOverflow.ellipsis)),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _load),
            ]),
            const SizedBox(height: 8),
            Expanded(
              child: Card(
                child: _rules.isEmpty
                    ? const Center(child: Text('No seasonal rules yet.'))
                    : ListView.separated(
                        itemCount: _rules.length,
                        separatorBuilder: (_, _) => const Divider(height: 1),
                        itemBuilder: (context, i) {
                          final r = _rules[i];
                          final active = r['is_active'] == 1 || r['is_active'] == true;
                          final adj = r['adjustment_type'] == 'percentage'
                              ? '${r['adjustment_value']}%'
                              : '₹${r['adjustment_value']}';
                          return ListTile(
                            leading: CircleAvatar(
                              backgroundColor: active ? MistralColors.green.withValues(alpha: 0.12) : MistralColors.muted.withValues(alpha: 0.12),
                              child: Icon(Icons.event, color: active ? MistralColors.green : MistralColors.muted),
                            ),
                            title: Text(r['name']?.toString() ?? '—'),
                            subtitle: Text(
                              '${r['roomType']?['name'] ?? r['room_type']?['name'] ?? 'Room'} • '
                              '${r['start_date']} → ${r['end_date']} • $adj • P${r['priority']}',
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
