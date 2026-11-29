import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:url_launcher/url_launcher.dart';

/// Sprint 6.2 — vendor excise register UI.
///
/// Backend endpoints (confirmed at runtime against api_owner.php route
/// registrations from this turn):
///   GET  /pricing/excise-register?from&to       — list snapshot rows
///   POST /pricing/excise-register/generate      — build today's snapshot
///   POST /pricing/excise-register/{id}/physical — record closing count
///   POST /pricing/excise-register/{id}/submit   — mark ready for excise
///          filing (Group 1, BAR-EXC-04: there is NO state excise portal
///          integration, so this files nothing and is never shown as a
///          verified filing)
///   POST /pricing/excise-register/export-url    — mint a signed CSV link
///          (opened with launchUrl, same pattern as the KYC file download)
class ExciseRegisterScreen extends StatefulWidget {
  const ExciseRegisterScreen({super.key});

  @override
  State<ExciseRegisterScreen> createState() => _ExciseRegisterScreenState();
}

class _ExciseRegisterScreenState extends State<ExciseRegisterScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  List<dynamic> _rows = [];
  DateTimeRange _range = DateTimeRange(
    start: DateTime.now().subtract(const Duration(days: 7)),
    end: DateTime.now(),
  );

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  String _fmtDate(DateTime d) =>
      '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final res = await _api.get(
        '/pricing/excise-register?from=${_fmtDate(_range.start)}&to=${_fmtDate(_range.end)}',
      );
      if (!mounted) return;
      setState(() {
        _rows = res['rows'] is List ? List<dynamic>.from(res['rows']) : [];
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString();
        _loading = false;
      });
    }
  }

  Future<void> _generateToday() async {
    try {
      await _api.post('/pricing/excise-register/generate', {
        'date': _fmtDate(DateTime.now()),
      });
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Snapshot generated for today.'), backgroundColor: MistralColors.green),
      );
      _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Generate failed: $e')));
      }
    }
  }

  Future<void> _submitRow(int id) async {
    try {
      await _api.post('/pricing/excise-register/$id/submit', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Marked ready for excise filing. Export the register file to file it with the excise department.'),
            backgroundColor: MistralColors.yellow,
          ),
        );
      }
      _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Mark ready failed: $e')));
      }
    }
  }

  Future<void> _exportRegister() async {
    // Bearer tokens don't survive launchUrl, so ask the API for a temporary
    // signed URL the system browser can open without auth (same pattern as
    // the KYC file download).
    try {
      final res = await _api.post('/pricing/excise-register/export-url', {
        'from': _fmtDate(_range.start),
        'to': _fmtDate(_range.end),
      });
      final url = (res is Map) ? res['url']?.toString() : null;
      if (url == null || url.isEmpty) {
        throw Exception('Export link missing in response');
      }
      final ok = await launchUrl(Uri.parse(url), mode: LaunchMode.externalApplication);
      if (!ok && mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Could not open export link')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }

  void _showPhysicalForm(Map<String, dynamic> row) {
    final qtyCtrl = TextEditingController(text: row['physical_closing_qty']?.toString() ?? '');
    final mlCtrl = TextEditingController(text: row['physical_closing_ml']?.toString() ?? '');
    final wastageCtrl = TextEditingController(text: row['wastage_ml']?.toString() ?? '0');
    final notesCtrl = TextEditingController(text: row['notes']?.toString() ?? '');

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) => Padding(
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
              Text(
                'Closing count — ${row['bar_item']?['name'] ?? 'Item'}',
                style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 4),
              Text(row['register_date']?.toString() ?? '',
                  style: const TextStyle(color: MistralColors.muted, fontSize: 12)),
              const SizedBox(height: 12),
              Row(children: [
                Expanded(child: TextField(
                  controller: qtyCtrl,
                  keyboardType: TextInputType.number,
                  decoration: const InputDecoration(
                    labelText: 'Physical qty *',
                    border: OutlineInputBorder(),
                  ),
                )),
                const SizedBox(width: 8),
                Expanded(child: TextField(
                  controller: mlCtrl,
                  keyboardType: TextInputType.number,
                  decoration: const InputDecoration(
                    labelText: 'Physical ml',
                    border: OutlineInputBorder(),
                  ),
                )),
              ]),
              const SizedBox(height: 12),
              TextField(
                controller: wastageCtrl,
                keyboardType: TextInputType.number,
                decoration: const InputDecoration(
                  labelText: 'Wastage (ml)',
                  border: OutlineInputBorder(),
                  helperText: 'Breakage / spillage recorded separately so variance ≠ theft',
                ),
              ),
              const SizedBox(height: 12),
              TextField(
                controller: notesCtrl,
                maxLines: 2,
                decoration: const InputDecoration(
                  labelText: 'Notes',
                  border: OutlineInputBorder(),
                ),
              ),
              const SizedBox(height: 16),
              Row(children: [
                Expanded(child: TextButton(
                  onPressed: () => Navigator.pop(ctx),
                  child: const Text('Cancel'),
                )),
                const SizedBox(width: 8),
                Expanded(child: ElevatedButton(
                  onPressed: () async {
                    final qty = int.tryParse(qtyCtrl.text);
                    if (qty == null) {
                      ScaffoldMessenger.of(ctx).showSnackBar(
                        const SnackBar(content: Text('Physical qty must be a number.')),
                      );
                      return;
                    }
                    try {
                      await _api.post('/pricing/excise-register/${row['id']}/physical', {
                        'physical_closing_qty': qty,
                        if (mlCtrl.text.isNotEmpty)
                          'physical_closing_ml': int.tryParse(mlCtrl.text),
                        if (wastageCtrl.text.isNotEmpty)
                          'wastage_ml': int.tryParse(wastageCtrl.text),
                        if (notesCtrl.text.isNotEmpty) 'notes': notesCtrl.text.trim(),
                      });
                      if (!ctx.mounted) return;
                      Navigator.pop(ctx);
                      _fetch();
                    } catch (e) {
                      if (!ctx.mounted) return;
                      ScaffoldMessenger.of(ctx).showSnackBar(SnackBar(content: Text('Save failed: $e')));
                    }
                  },
                  child: const Text('Save'),
                )),
              ]),
            ],
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      floatingActionButton: FloatingActionButton.extended(
        onPressed: _generateToday,
        icon: const Icon(Icons.refresh),
        label: const Text('Generate today'),
      ),
      body: Padding(
        padding: const EdgeInsets.all(12),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              const Expanded(
                child: Text(
                  'Excise Register',
                  style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                  overflow: TextOverflow.ellipsis,
                ),
              ),
              IconButton(
                icon: const Icon(Icons.date_range),
                tooltip: 'Date range',
                onPressed: () async {
                  final picked = await showDateRangePicker(
                    context: context,
                    firstDate: DateTime(2020),
                    lastDate: DateTime.now().add(const Duration(days: 30)),
                    initialDateRange: _range,
                  );
                  if (picked != null) {
                    setState(() => _range = picked);
                    _fetch();
                  }
                },
              ),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _fetch),
              IconButton(
                icon: const Icon(Icons.download),
                tooltip: 'Export register CSV',
                onPressed: _exportRegister,
              ),
            ]),
            Text(
              '${_fmtDate(_range.start)} → ${_fmtDate(_range.end)}',
              style: TextStyle(color: MistralColors.ink2, fontSize: 12),
            ),
            const SizedBox(height: 8),
            if (_error != null)
              Text(_error!, style: const TextStyle(color: MistralColors.red, fontSize: 12)),
            Expanded(
              child: _loading
                  ? const Center(child: CircularProgressIndicator())
                  : _rows.isEmpty
                      ? const Center(child: Text('No snapshots in range. Tap "Generate today" to start.'))
                      : ListView.separated(
                          itemCount: _rows.length,
                          separatorBuilder: (_, _) => const Divider(height: 1),
                          itemBuilder: (context, i) {
                            final r = Map<String, dynamic>.from(_rows[i] as Map);
                            final submitted = r['submitted_to_excise'] == true ||
                                r['submitted_to_excise'] == 1;
                            final variance = r['variance_ml'];
                            final hasVariance =
                                variance != null && (variance is num) && variance.abs() > 0;
                            return ListTile(
                              dense: true,
                              leading: CircleAvatar(
                                backgroundColor: submitted
                                    ? MistralColors.yellow.withValues(alpha: 0.15)
                                    : MistralColors.steel950.withValues(alpha: 0.12),
                                child: Icon(
                                  // Group 1 (BAR-EXC-04): ready-to-file is
                                  // amber, never a green verified filing.
                                  submitted ? Icons.assignment_turned_in : Icons.local_bar,
                                  color: submitted ? MistralColors.yellow : MistralColors.steel950,
                                  size: 18,
                                ),
                              ),
                              title: Text(
                                '${r['bar_item']?['name'] ?? 'Item'} • ${r['register_date']}',
                                style: const TextStyle(fontWeight: FontWeight.w600),
                              ),
                              subtitle: Text(
                                'Open ${r['opening_qty']} qty / ${r['opening_ml'] ?? '—'} ml  •  '
                                'Consumed ${r['consumed_qty']} / ${r['consumed_ml'] ?? 0} ml  •  '
                                'Close ${r['closing_qty']} / ${r['closing_ml'] ?? '—'} ml'
                                '${hasVariance ? '  •  Variance ${variance}ml' : ''}'
                                '${submitted ? '  •  Ready to file' : ''}',
                                style: TextStyle(
                                  fontSize: 11,
                                  color: hasVariance ? MistralColors.red : MistralColors.muted,
                                ),
                              ),
                              trailing: PopupMenuButton<String>(
                                onSelected: (v) {
                                  if (v == 'physical') _showPhysicalForm(r);
                                  if (v == 'submit') _submitRow(r['id'] as int);
                                },
                                itemBuilder: (_) => [
                                  const PopupMenuItem(value: 'physical', child: Text('Enter physical count')),
                                  if (!submitted)
                                    const PopupMenuItem(value: 'submit', child: Text('Mark ready to file')),
                                ],
                              ),
                            );
                          },
                        ),
            ),
          ],
        ),
      ),
    );
  }
}
