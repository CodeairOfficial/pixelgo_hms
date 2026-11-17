import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class CorporateRatesScreen extends StatefulWidget {
  /// Polymorphic pricing scope — one of: room_type, resort_package, event_venue.
  final String pricableType;
  const CorporateRatesScreen({super.key, this.pricableType = 'room_type'});
  @override
  State<CorporateRatesScreen> createState() => _CorporateRatesScreenState();
}

class _CorporateRatesScreenState extends State<CorporateRatesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _rates = [];
  List<dynamic> _roomTypes = [];

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/pricing/corporate/?pricable_type=${widget.pricableType}');
      if (!mounted) return;
      final raw = res['corporateRates'] ?? res['rates'];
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
          final c = await _api.get('/pricing/corporate/create');
          rts = c['roomTypes'] is List ? List<dynamic>.from(c['roomTypes']) : [];
        } catch (_) {}
      }
      setState(() {
        _rates = list;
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
        title: const Text('Delete corporate rate?'),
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
      await _api.delete('/pricing/corporate/$id');
      _load();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Delete failed: $e')));
      }
    }
  }

  Future<void> _toggle(int id) async {
    try {
      await _api.post('/pricing/corporate/$id/toggle-active', {});
      _load();
    } catch (_) {}
  }

  void _showForm({dynamic rate}) {
    final companyCtrl = TextEditingController(text: rate?['company_name']?.toString() ?? '');
    final contactCtrl = TextEditingController(text: rate?['contact_person']?.toString() ?? '');
    final emailCtrl = TextEditingController(text: rate?['contact_email']?.toString() ?? '');
    final phoneCtrl = TextEditingController(text: rate?['contact_phone']?.toString() ?? '');
    // The stored value is daily_rate for fixed/tiered rates and
    // discount_percentage for percentage discounts; there is no
    // rate_value column. The form still POSTs rate_value (the backend
    // translates it back).
    // NOTE: rate?['...'] must not sit inside a ternary branch — the
    // parser reads the ? as a nested conditional. Hoist first.
    final dynamic discountPct = rate?['discount_percentage'];
    final dynamic dailyRateVal = rate?['daily_rate'];
    final storedValue = rate?['rate_type'] == 'percentage_discount'
        ? discountPct
        : dailyRateVal;
    final valueCtrl = TextEditingController(text: storedValue?.toString() ?? '');
    final minRoomsCtrl = TextEditingController(text: rate?['min_rooms']?.toString() ?? '');
    final priorityCtrl = TextEditingController(text: rate?['priority']?.toString() ?? '5');
    final notesCtrl = TextEditingController(text: rate?['special_conditions']?.toString() ?? '');
    DateTime start = rate?['contract_start_date'] != null
        ? DateTime.tryParse(rate['contract_start_date'].toString()) ?? DateTime.now()
        : DateTime.now();
    DateTime end = rate?['contract_end_date'] != null
        ? DateTime.tryParse(rate['contract_end_date'].toString()) ?? DateTime.now().add(const Duration(days: 365))
        : DateTime.now().add(const Duration(days: 365));
    int? roomTypeId = (rate?['room_type_id'] is int) ? rate!['room_type_id'] as int : int.tryParse(rate?['room_type_id']?.toString() ?? '');
    // The form's dropdown uses 'fixed'; the stored value is
    // 'fixed_rate' (the resolver's vocabulary). Map it back or the
    // dropdown throws on an unmatched initial value.
    String rateType = rate?['rate_type']?.toString() ?? 'fixed';
    if (rateType == 'fixed_rate') rateType = 'fixed';
    if (rateType == 'fixed_discount') rateType = 'fixed';
    bool isActive = rate == null ? true : (rate['is_active'] == 1 || rate['is_active'] == true);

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
                Text(rate == null ? 'New Corporate Rate' : 'Edit Corporate Rate',
                    style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 12),
                TextField(controller: companyCtrl, decoration: const InputDecoration(labelText: 'Company *', border: OutlineInputBorder())),
                const SizedBox(height: 12),
                TextField(controller: contactCtrl, decoration: const InputDecoration(labelText: 'Contact person', border: OutlineInputBorder())),
                const SizedBox(height: 12),
                Row(children: [
                  Expanded(child: TextField(
                    controller: emailCtrl,
                    keyboardType: TextInputType.emailAddress,
                    decoration: const InputDecoration(labelText: 'Email', border: OutlineInputBorder()),
                  )),
                  const SizedBox(width: 8),
                  Expanded(child: TextField(
                    controller: phoneCtrl,
                    keyboardType: TextInputType.phone,
                    decoration: const InputDecoration(labelText: 'Phone', border: OutlineInputBorder()),
                  )),
                ]),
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
                    initialValue: rateType,
                    decoration: const InputDecoration(labelText: 'Rate type', border: OutlineInputBorder()),
                    items: const [
                      DropdownMenuItem(value: 'fixed', child: Text('Fixed ₹')),
                      DropdownMenuItem(value: 'percentage_discount', child: Text('% off')),
                      DropdownMenuItem(value: 'tiered', child: Text('Tiered')),
                    ],
                    onChanged: (v) => setSheet(() => rateType = v ?? 'fixed'),
                  )),
                  const SizedBox(width: 8),
                  Expanded(child: TextField(
                    controller: valueCtrl,
                    keyboardType: TextInputType.number,
                    decoration: InputDecoration(
                      labelText: rateType == 'percentage_discount' ? 'Value (%)' : 'Value (₹)',
                      border: const OutlineInputBorder(),
                    ),
                  )),
                ]),
                const SizedBox(height: 12),
                Row(children: [
                  Expanded(child: InkWell(
                    onTap: () async {
                      final p = await showDatePicker(context: ctx, initialDate: start, firstDate: DateTime(2020), lastDate: DateTime(2030));
                      if (p != null) setSheet(() => start = p);
                    },
                    child: InputDecorator(
                      decoration: const InputDecoration(labelText: 'Contract start *', border: OutlineInputBorder()),
                      child: Text(_fmtDate(start)),
                    ),
                  )),
                  const SizedBox(width: 8),
                  Expanded(child: InkWell(
                    onTap: () async {
                      final p = await showDatePicker(context: ctx, initialDate: end, firstDate: start, lastDate: DateTime(2035));
                      if (p != null) setSheet(() => end = p);
                    },
                    child: InputDecorator(
                      decoration: const InputDecoration(labelText: 'Contract end *', border: OutlineInputBorder()),
                      child: Text(_fmtDate(end)),
                    ),
                  )),
                ]),
                const SizedBox(height: 12),
                Row(children: [
                  Expanded(child: TextField(
                    controller: minRoomsCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Min rooms', border: OutlineInputBorder()),
                  )),
                  const SizedBox(width: 8),
                  Expanded(child: TextField(
                    controller: priorityCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Priority', border: OutlineInputBorder()),
                  )),
                ]),
                const SizedBox(height: 12),
                TextField(
                  controller: notesCtrl,
                  maxLines: 2,
                  decoration: const InputDecoration(labelText: 'Special conditions', border: OutlineInputBorder()),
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
                      if (companyCtrl.text.trim().isEmpty || value < 0) {
                        ScaffoldMessenger.of(ctx).showSnackBar(const SnackBar(content: Text('Company + value required.')));
                        return;
                      }
                      final body = <String, dynamic>{
                        'company_name': companyCtrl.text.trim(),
                        if (contactCtrl.text.isNotEmpty) 'contact_person': contactCtrl.text.trim(),
                        if (emailCtrl.text.isNotEmpty) 'contact_email': emailCtrl.text.trim(),
                        if (phoneCtrl.text.isNotEmpty) 'contact_phone': phoneCtrl.text.trim(),
                        if (roomTypeId != null) ...{
                          'pricable_type': widget.pricableType,
                          'pricable_id': roomTypeId,
                          if (widget.pricableType == 'room_type')
                            'room_type_id': roomTypeId,
                        },
                        'rate_type': rateType,
                        'rate_value': value,
                        if (minRoomsCtrl.text.isNotEmpty) 'min_rooms': int.tryParse(minRoomsCtrl.text) ?? 1,
                        'contract_start_date': _fmtDate(start),
                        'contract_end_date': _fmtDate(end),
                        'priority': int.tryParse(priorityCtrl.text) ?? 5,
                        if (notesCtrl.text.isNotEmpty) 'special_conditions': notesCtrl.text.trim(),
                        if (isActive) 'is_active': 1,
                      };
                      try {
                        if (rate == null) {
                          await _api.post('/pricing/corporate/store', body);
                        } else {
                          await _api.post('/pricing/corporate/${rate['id']}', {...body, '_method': 'PUT'});
                        }
                        if (!ctx.mounted) return;
                        Navigator.pop(ctx);
                        _load();
                      } catch (e) {
                        if (!ctx.mounted) return;
                        ScaffoldMessenger.of(ctx).showSnackBar(SnackBar(content: Text('Error: $e')));
                      }
                    },
                    child: Text(rate == null ? 'Create' : 'Update'),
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
        label: const Text('New Rate'),
      ),
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              const Expanded(child: Text('Corporate Rates', style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold), overflow: TextOverflow.ellipsis)),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _load),
            ]),
            const SizedBox(height: 8),
            Expanded(
              child: Card(
                child: _rates.isEmpty
                    ? const Center(child: Text('No corporate rates yet.'))
                    : ListView.separated(
                        itemCount: _rates.length,
                        separatorBuilder: (_, _) => const Divider(height: 1),
                        itemBuilder: (context, i) {
                          final r = _rates[i];
                          final active = r['is_active'] == 1 || r['is_active'] == true;
                          final rateLabel = r['rate_type'] == 'percentage_discount'
                              ? '${r['discount_percentage'] ?? 0}% off'
                              : r['rate_type'] == 'fixed_discount'
                                  ? '₹${r['daily_rate'] ?? 0} off'
                                  : r['rate_type'] == 'tiered'
                                      ? '₹${r['daily_rate'] ?? 0} tiered'
                                      : '₹${r['daily_rate'] ?? 0} fixed';
                          return ListTile(
                            leading: CircleAvatar(
                              backgroundColor: active ? MistralColors.green.withValues(alpha: 0.12) : MistralColors.muted.withValues(alpha: 0.12),
                              child: Icon(Icons.business, color: active ? MistralColors.green : MistralColors.muted),
                            ),
                            title: Text(r['company_name']?.toString() ?? '—'),
                            subtitle: Text(
                              '$rateLabel • ${r['contract_start_date']} → ${r['contract_end_date']}'
                              '${r['contact_person'] != null ? ' • ${r['contact_person']}' : ''}',
                            ),
                            trailing: Row(mainAxisSize: MainAxisSize.min, children: [
                              Switch(value: active, onChanged: (_) => _toggle(r['id'] as int)),
                              IconButton(icon: const Icon(Icons.edit, color: MistralColors.blue), onPressed: () => _showForm(rate: r)),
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
