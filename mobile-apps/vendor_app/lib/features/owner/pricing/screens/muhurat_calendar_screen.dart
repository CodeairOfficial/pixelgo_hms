import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Muhurat calendar admin screen. Auspicious dates (panchang) carry a 1.5×–2×
/// multiplier that the pricing engine stacks on top of any matching seasonal
/// or demand rule. Used by resort + banquet vendors.
///
/// Backend: `/pricing/muhurat` (under the existing pricing prefix). Admin-
/// uploaded global rows show alongside this vendor's own additions.
class MuhuratCalendarScreen extends StatefulWidget {
  /// Filter the visible rows to those that apply to the active business mode.
  /// One of: room_type, resort_package, event_venue.
  final String pricableType;
  const MuhuratCalendarScreen({super.key, this.pricableType = 'event_venue'});

  @override
  State<MuhuratCalendarScreen> createState() => _MuhuratCalendarScreenState();
}

class _MuhuratCalendarScreenState extends State<MuhuratCalendarScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _dates = [];
  int _year = DateTime.now().year;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get(
        '/pricing/muhurat?pricable_type=${widget.pricableType}&year=$_year',
      );
      if (!mounted) return;
      setState(() {
        _dates = res['dates'] is List ? List<dynamic>.from(res['dates']) : [];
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
        title: const Text('Delete muhurat date?'),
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
      await _api.post('/pricing/muhurat/$id/delete', {});
      _load();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Delete failed: $e')));
      }
    }
  }

  void _showForm({dynamic row}) {
    final nameCtrl = TextEditingController(text: row?['name']?.toString() ?? '');
    final regionCtrl = TextEditingController(text: row?['region']?.toString() ?? '');
    final notesCtrl = TextEditingController(text: row?['notes']?.toString() ?? '');
    final multCtrl = TextEditingController(
      text: row?['multiplier']?.toString() ?? '1.5',
    );
    DateTime date = row?['date'] != null
        ? DateTime.tryParse(row['date'].toString()) ?? DateTime.now()
        : DateTime.now();
    Set<String> appliesTo = (row?['applies_to'] is List)
        ? Set<String>.from(row!['applies_to'].map((e) => e.toString()))
        : <String>{widget.pricableType};

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setSheet) => Padding(
          padding: EdgeInsets.only(
            left: 16,
            right: 16,
            top: 16,
            bottom: 16 + MediaQuery.of(ctx).viewInsets.bottom,
          ),
          child: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(row == null ? 'New Muhurat Date' : 'Edit Muhurat Date',
                    style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 12),
                InkWell(
                  onTap: () async {
                    final picked = await showDatePicker(
                      context: ctx,
                      initialDate: date,
                      firstDate: DateTime(2020),
                      lastDate: DateTime(2030),
                    );
                    if (picked != null) setSheet(() => date = picked);
                  },
                  child: InputDecorator(
                    decoration: const InputDecoration(labelText: 'Date *', border: OutlineInputBorder()),
                    child: Text(_fmtDate(date)),
                  ),
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: nameCtrl,
                  decoration: const InputDecoration(
                    labelText: 'Name *',
                    border: OutlineInputBorder(),
                    helperText: 'e.g. Akshaya Tritiya, Tulsi Vivah, Devuthani Ekadashi',
                  ),
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: TextField(
                        controller: multCtrl,
                        keyboardType: TextInputType.number,
                        decoration: const InputDecoration(
                          labelText: 'Multiplier *',
                          border: OutlineInputBorder(),
                          helperText: '1.5 = 50% premium, 2.0 = 100%',
                        ),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: TextField(
                        controller: regionCtrl,
                        decoration: const InputDecoration(
                          labelText: 'Region',
                          border: OutlineInputBorder(),
                          helperText: 'optional (south/north/marathi)',
                        ),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                const Text('Applies to', style: TextStyle(fontWeight: FontWeight.bold)),
                Wrap(
                  spacing: 6,
                  children: [
                    for (final type in ['room_type', 'resort_package', 'event_venue'])
                      FilterChip(
                        label: Text(_typeLabel(type)),
                        selected: appliesTo.contains(type),
                        onSelected: (sel) {
                          setSheet(() {
                            if (sel) {
                              appliesTo.add(type);
                            } else {
                              appliesTo.remove(type);
                            }
                          });
                        },
                      ),
                  ],
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: notesCtrl,
                  maxLines: 2,
                  decoration: const InputDecoration(labelText: 'Notes', border: OutlineInputBorder()),
                ),
                const SizedBox(height: 16),
                Row(
                  children: [
                    Expanded(
                      child: TextButton(
                        onPressed: () => Navigator.pop(ctx),
                        child: const Text('Cancel'),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: ElevatedButton(
                        onPressed: () async {
                          final mult = double.tryParse(multCtrl.text) ?? -1;
                          if (nameCtrl.text.trim().isEmpty || mult <= 0) {
                            ScaffoldMessenger.of(ctx).showSnackBar(
                              const SnackBar(content: Text('Name and valid multiplier required.')),
                            );
                            return;
                          }
                          try {
                            await _api.post('/pricing/muhurat', {
                              'date': _fmtDate(date),
                              'name': nameCtrl.text.trim(),
                              'region': regionCtrl.text.trim().isEmpty ? null : regionCtrl.text.trim(),
                              'multiplier': mult,
                              'applies_to': appliesTo.toList(),
                              'notes': notesCtrl.text.trim().isEmpty ? null : notesCtrl.text.trim(),
                            });
                            if (!ctx.mounted) return;
                            Navigator.pop(ctx);
                            _load();
                          } catch (e) {
                            if (!ctx.mounted) return;
                            ScaffoldMessenger.of(ctx).showSnackBar(SnackBar(content: Text('Error: $e')));
                          }
                        },
                        child: Text(row == null ? 'Save' : 'Update'),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  String _fmtDate(DateTime d) =>
      '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

  String _typeLabel(String t) {
    switch (t) {
      case 'room_type':
        return 'Hotel rooms';
      case 'resort_package':
        return 'Resort';
      case 'event_venue':
        return 'Banquet';
      default:
        return t;
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    final isNarrow = MediaQuery.of(context).size.width < 480;
    return Scaffold(
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => _showForm(),
        icon: const Icon(Icons.add),
        label: const Text('Add Date'),
      ),
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              const Expanded(
                child: Text(
                  'Muhurat Calendar',
                  style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                  overflow: TextOverflow.ellipsis,
                ),
              ),
              DropdownButton<int>(
                value: _year,
                items: List.generate(7, (i) {
                  final y = DateTime.now().year - 2 + i;
                  return DropdownMenuItem(value: y, child: Text(y.toString()));
                }),
                onChanged: (v) {
                  if (v != null) {
                    setState(() => _year = v);
                    _load();
                  }
                },
              ),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _load),
            ]),
            const SizedBox(height: 4),
            const Text(
              'Auspicious dates that auto-apply a tariff multiplier on top of any '
              'matching seasonal / demand rule. Admin-uploaded global rows show as '
              '"platform" — these cannot be deleted here.',
              style: TextStyle(fontSize: 12, color: MistralColors.muted),
            ),
            const SizedBox(height: 8),
            Expanded(
              child: Card(
                child: _dates.isEmpty
                    ? const Center(child: Text('No muhurat dates configured for this year.'))
                    : ListView.separated(
                        itemCount: _dates.length,
                        separatorBuilder: (_, _) => const Divider(height: 1),
                        itemBuilder: (context, i) {
                          final d = _dates[i];
                          final isGlobal = d['owner_id'] == null;
                          final appliesTo = (d['applies_to'] is List)
                              ? List<String>.from(d['applies_to'].map((e) => e.toString()))
                              : <String>[];
                          return ListTile(
                            leading: CircleAvatar(
                              backgroundColor: MistralColors.blue.withValues(alpha: 0.12),
                              child: const Icon(Icons.calendar_today, color: MistralColors.blue),
                            ),
                            title: Row(
                              children: [
                                Expanded(child: Text(d['name']?.toString() ?? '—')),
                                if (isGlobal)
                                  const Chip(
                                    label: Text('platform', style: TextStyle(fontSize: 10, color: Colors.white)),
                                    backgroundColor: MistralColors.steel950,
                                    padding: EdgeInsets.zero,
                                    materialTapTargetSize: MaterialTapTargetSize.shrinkWrap,
                                  ),
                              ],
                            ),
                            subtitle: Text(
                              '${d['date']} • ${d['multiplier']}×'
                              '${d['region'] != null ? ' • ${d['region']}' : ''}'
                              '${appliesTo.isNotEmpty ? ' • ${appliesTo.map(_typeLabel).join(', ')}' : ''}',
                              style: const TextStyle(fontSize: 12),
                            ),
                            trailing: isGlobal
                                ? null
                                : Row(mainAxisSize: MainAxisSize.min, children: [
                                    IconButton(
                                      icon: const Icon(Icons.edit, color: MistralColors.blue),
                                      onPressed: () => _showForm(row: d),
                                    ),
                                    IconButton(
                                      icon: const Icon(Icons.delete_outline, color: MistralColors.red),
                                      onPressed: () => _delete(d['id'] as int),
                                    ),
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
