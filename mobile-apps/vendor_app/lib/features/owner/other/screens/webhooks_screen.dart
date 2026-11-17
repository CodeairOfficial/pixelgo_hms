import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Outbound webhook configuration — /api/v1/owner/webhooks.
class WebhooksScreen extends StatefulWidget {
  const WebhooksScreen({super.key});
  @override
  State<WebhooksScreen> createState() => _WebhooksScreenState();
}

class _WebhooksScreenState extends State<WebhooksScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  List<dynamic> _webhooks = [];

  static const _eventTypes = [
    'booking.created',
    'booking.updated',
    'booking.cancelled',
    'payment.received',
    'checkin.completed',
    'checkout.completed',
    'customer.created',
    'review.submitted',
  ];

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final res = await _api.getRaw('/api/v1/owner/webhooks/');
      if (!mounted) return;
      final raw = res['webhooks'];
      List<dynamic> list;
      if (raw is Map && raw['data'] is List) {
        list = List<dynamic>.from(raw['data']);
      } else if (raw is List) {
        list = raw;
      } else {
        list = [];
      }
      setState(() {
        _webhooks = list;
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

  Future<void> _delete(int id) async {
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Delete webhook?'),
        content: const Text('Future events will no longer be sent to this URL.'),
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
      await _api.delete('/webhooks/$id');
    } catch (_) {
      // Try raw fallback — base URL for owner is /api/owner, but webhooks live at /api/v1/owner.
      // Re-invoke via raw to be safe.
      try {
        await _api.postRaw('/api/v1/owner/webhooks/$id', {'_method': 'DELETE'});
      } catch (e) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Delete failed: $e')));
        }
        return;
      }
    }
    _load();
  }

  Future<void> _test(int id) async {
    try {
      await _api.postRaw('/api/v1/owner/webhooks/$id/test', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Test event sent.'), backgroundColor: MistralColors.green),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Test failed: $e')));
      }
    }
  }

  void _showForm({dynamic webhook}) {
    final nameCtrl = TextEditingController(text: webhook?['name']?.toString() ?? '');
    final urlCtrl = TextEditingController(text: webhook?['url']?.toString() ?? '');
    final secretCtrl = TextEditingController(text: webhook?['secret']?.toString() ?? '');
    final retryCtrl = TextEditingController(text: webhook?['retry_count']?.toString() ?? '3');
    final timeoutCtrl = TextEditingController(text: webhook?['timeout']?.toString() ?? '10');
    String eventType = webhook?['event_type']?.toString() ?? 'booking.created';
    bool isActive = webhook == null ? true : (webhook['is_active'] == 1 || webhook['is_active'] == true || webhook['status'] == 'active');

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
                Text(webhook == null ? 'New Webhook' : 'Edit Webhook',
                    style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 12),
                TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Name *', border: OutlineInputBorder())),
                const SizedBox(height: 12),
                TextField(
                  controller: urlCtrl,
                  keyboardType: TextInputType.url,
                  decoration: const InputDecoration(
                    labelText: 'Endpoint URL *',
                    border: OutlineInputBorder(),
                    helperText: 'https://example.com/webhook',
                  ),
                ),
                const SizedBox(height: 12),
                DropdownButtonFormField<String>(
                  initialValue: eventType,
                  decoration: const InputDecoration(labelText: 'Event type *', border: OutlineInputBorder()),
                  items: _eventTypes.map((e) => DropdownMenuItem(value: e, child: Text(e))).toList(),
                  onChanged: (v) => setSheet(() => eventType = v ?? 'booking.created'),
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: secretCtrl,
                  decoration: const InputDecoration(
                    labelText: 'Signing secret (optional)',
                    border: OutlineInputBorder(),
                    helperText: 'Used to HMAC-sign each delivery so you can verify authenticity',
                  ),
                ),
                const SizedBox(height: 12),
                Row(children: [
                  Expanded(child: TextField(
                    controller: retryCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Retries (0–10)', border: OutlineInputBorder()),
                  )),
                  const SizedBox(width: 8),
                  Expanded(child: TextField(
                    controller: timeoutCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Timeout (s)', border: OutlineInputBorder()),
                  )),
                ]),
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
                      if (nameCtrl.text.trim().isEmpty || !urlCtrl.text.startsWith('http')) {
                        ScaffoldMessenger.of(ctx).showSnackBar(const SnackBar(content: Text('Name + valid URL required.')));
                        return;
                      }
                      final body = <String, dynamic>{
                        'name': nameCtrl.text.trim(),
                        'url': urlCtrl.text.trim(),
                        'event_type': eventType,
                        if (secretCtrl.text.isNotEmpty) 'secret': secretCtrl.text.trim(),
                        'retry_count': int.tryParse(retryCtrl.text) ?? 3,
                        'timeout': int.tryParse(timeoutCtrl.text) ?? 10,
                        'is_active': isActive,
                      };
                      try {
                        if (webhook == null) {
                          await _api.postRaw('/api/v1/owner/webhooks/', body);
                        } else {
                          await _api.postRaw('/api/v1/owner/webhooks/${webhook['id']}', {...body, '_method': 'PUT'});
                        }
                        if (!ctx.mounted) return;
                        Navigator.pop(ctx);
                        _load();
                      } catch (e) {
                        if (!ctx.mounted) return;
                        ScaffoldMessenger.of(ctx).showSnackBar(SnackBar(content: Text('Error: $e')));
                      }
                    },
                    child: Text(webhook == null ? 'Create' : 'Update'),
                  )),
                ]),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Color _statusColor(String? s) {
    switch ((s ?? '').toLowerCase()) {
      case 'active':
        return MistralColors.green;
      case 'failed':
      case 'disabled':
        return MistralColors.red;
      default:
        return MistralColors.orange;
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
        label: const Text('New Webhook'),
      ),
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              const Expanded(child: Text('Webhooks', style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold), overflow: TextOverflow.ellipsis)),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _load),
            ]),
            if (_error != null) Text(_error!, style: const TextStyle(color: MistralColors.red, fontSize: 12)),
            const SizedBox(height: 8),
            Expanded(
              child: Card(
                child: _webhooks.isEmpty
                    ? const Center(child: Text('No webhooks configured.'))
                    : ListView.separated(
                        itemCount: _webhooks.length,
                        separatorBuilder: (_, _) => const Divider(height: 1),
                        itemBuilder: (context, i) {
                          final w = _webhooks[i];
                          final status = w['status']?.toString();
                          final lastDelivery = w['last_delivery'];
                          return ListTile(
                            leading: CircleAvatar(
                              backgroundColor: _statusColor(status).withValues(alpha: 0.15),
                              child: Icon(Icons.cable, color: _statusColor(status)),
                            ),
                            title: Text(w['name']?.toString() ?? '—'),
                            subtitle: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(w['url']?.toString() ?? '', maxLines: 1, overflow: TextOverflow.ellipsis),
                                Text(
                                  '${w['event_type'] ?? ''}'
                                  '${lastDelivery is Map ? ' • last: ${lastDelivery['response_code'] ?? '—'}' : ''}',
                                  style: const TextStyle(fontSize: 11),
                                ),
                              ],
                            ),
                            trailing: Row(mainAxisSize: MainAxisSize.min, children: [
                              IconButton(
                                icon: const Icon(Icons.send, color: MistralColors.steel950),
                                tooltip: 'Send test',
                                onPressed: () => _test(w['id'] as int),
                              ),
                              IconButton(icon: const Icon(Icons.edit, color: MistralColors.blue), onPressed: () => _showForm(webhook: w)),
                              IconButton(icon: const Icon(Icons.delete_outline, color: MistralColors.red), onPressed: () => _delete(w['id'] as int)),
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
