import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:flutter/services.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Sprint 7.3 — vendor IRN management.
///
/// Backend endpoints (registered in api_owner.php):
///   GET  /e-invoice                            — paginated log list
///   POST /e-invoice/booking/{bookingId}/generate
///   POST /e-invoice/{logId}/cancel
class EInvoiceScreen extends StatefulWidget {
  const EInvoiceScreen({super.key});

  @override
  State<EInvoiceScreen> createState() => _EInvoiceScreenState();
}

class _EInvoiceScreenState extends State<EInvoiceScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  List<dynamic> _logs = [];
  String? _statusFilter;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final qs = _statusFilter != null ? '?status=$_statusFilter' : '';
      final res = await _api.get('/e-invoice$qs');
      if (!mounted) return;
      final raw = res['logs'];
      List<dynamic> list;
      if (raw is Map && raw['data'] is List) {
        list = List<dynamic>.from(raw['data']);
      } else if (raw is List) {
        list = raw;
      } else {
        list = [];
      }
      setState(() {
        _logs = list;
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

  Future<void> _retry(int bookingId) async {
    try {
      await _api.post('/e-invoice/booking/$bookingId/generate', {});
      _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Retry failed: $e')));
      }
    }
  }

  Future<void> _cancel(int logId) async {
    String reasonCode = '1';
    final remarksCtrl = TextEditingController();
    final confirm = await showDialog<bool>(
      context: context,
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setSheet) => AlertDialog(
          title: const Text('Cancel IRN'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text('NIC reason code:'),
              DropdownButton<String>(
                value: reasonCode,
                isExpanded: true,
                items: const [
                  DropdownMenuItem(value: '1', child: Text('1 — Duplicate')),
                  DropdownMenuItem(value: '2', child: Text('2 — Data entry mistake')),
                  DropdownMenuItem(value: '3', child: Text('3 — Order cancelled')),
                  DropdownMenuItem(value: '4', child: Text('4 — Other')),
                ],
                onChanged: (v) => setSheet(() => reasonCode = v ?? '1'),
              ),
              const SizedBox(height: 8),
              TextField(
                controller: remarksCtrl,
                decoration: const InputDecoration(
                  labelText: 'Remarks',
                  border: OutlineInputBorder(),
                ),
                maxLines: 2,
              ),
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Keep')),
            ElevatedButton(
              style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red),
              onPressed: () => Navigator.pop(ctx, true),
              child: const Text('Cancel IRN'),
            ),
          ],
        ),
      ),
    );
    if (confirm != true) return;
    try {
      await _api.post('/e-invoice/$logId/cancel', {
        'reason_code': reasonCode,
        'remarks': remarksCtrl.text.trim().isEmpty ? 'Cancelled by vendor' : remarksCtrl.text.trim(),
      });
      _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Cancel failed: $e')));
      }
    }
  }

  Color _statusColor(String? s) {
    switch ((s ?? '').toLowerCase()) {
      case 'success':
        return MistralColors.green;
      case 'failed':
        return MistralColors.red;
      case 'cancelled':
        return MistralColors.orange;
      default:
        return MistralColors.muted;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Padding(
        padding: const EdgeInsets.all(12),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              const Expanded(
                child: Text(
                  'E-Invoice IRN Log',
                  style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                  overflow: TextOverflow.ellipsis,
                ),
              ),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _fetch),
            ]),
            const SizedBox(height: 4),
            SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              child: Row(children: [
                for (final s in [null, 'pending', 'success', 'failed', 'cancelled'])
                  Padding(
                    padding: const EdgeInsets.only(right: 6),
                    child: ChoiceChip(
                      label: Text(s ?? 'All'),
                      selected: _statusFilter == s,
                      onSelected: (_) {
                        setState(() => _statusFilter = s);
                        _fetch();
                      },
                    ),
                  ),
              ]),
            ),
            if (_error != null) ...[
              const SizedBox(height: 8),
              Text(_error!, style: const TextStyle(color: MistralColors.red, fontSize: 12)),
            ],
            const SizedBox(height: 8),
            Expanded(
              child: _loading
                  ? const Center(child: CircularProgressIndicator())
                  : _logs.isEmpty
                      ? const Center(child: Text('No IRN logs yet.'))
                      : ListView.separated(
                          itemCount: _logs.length,
                          separatorBuilder: (_, _) => const Divider(height: 1),
                          itemBuilder: (context, i) {
                            final log = Map<String, dynamic>.from(_logs[i] as Map);
                            final status = log['status']?.toString();
                            final irn = log['irn']?.toString();
                            final bookingId = log['documentable_id'];
                            return ListTile(
                              dense: true,
                              leading: CircleAvatar(
                                backgroundColor: _statusColor(status).withValues(alpha: 0.15),
                                child: Icon(Icons.receipt_long,
                                    color: _statusColor(status), size: 18),
                              ),
                              title: Text(
                                log['document_number']?.toString() ?? 'Doc',
                                style: const TextStyle(fontWeight: FontWeight.w600),
                              ),
                              subtitle: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    'Status: ${(status ?? '').toUpperCase()} • Provider: ${log['provider'] ?? '—'}'
                                    '${log['attempt_count'] != null ? ' • Attempts: ${log['attempt_count']}' : ''}',
                                    style: const TextStyle(fontSize: 11),
                                  ),
                                  if (irn != null)
                                    Row(children: [
                                      Expanded(
                                        child: Text(
                                          'IRN: $irn',
                                          style: const TextStyle(
                                              fontSize: 11, fontFamily: 'monospace'),
                                          maxLines: 1,
                                          overflow: TextOverflow.ellipsis,
                                        ),
                                      ),
                                      InkWell(
                                        onTap: () {
                                          Clipboard.setData(ClipboardData(text: irn));
                                          ScaffoldMessenger.of(context).showSnackBar(
                                            const SnackBar(content: Text('IRN copied')),
                                          );
                                        },
                                        child: const Icon(Icons.copy,
                                            size: 14, color: MistralColors.steel950),
                                      ),
                                    ]),
                                  if (log['error_message'] != null)
                                    Text(
                                      log['error_message'].toString(),
                                      style: const TextStyle(color: MistralColors.red, fontSize: 11),
                                    ),
                                ],
                              ),
                              trailing: PopupMenuButton<String>(
                                onSelected: (v) {
                                  if (v == 'retry' && bookingId is int) _retry(bookingId);
                                  if (v == 'cancel') _cancel(log['id'] as int);
                                },
                                itemBuilder: (_) => [
                                  if (status != 'success' && bookingId is int)
                                    const PopupMenuItem(value: 'retry', child: Text('Generate / retry')),
                                  if (status == 'success')
                                    const PopupMenuItem(value: 'cancel', child: Text('Cancel IRN')),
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
