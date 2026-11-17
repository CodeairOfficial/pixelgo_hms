import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:flutter/services.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/i18n/app_strings.dart';

/// Sprint 5.2 follow-up — order-channels config editor.
///
/// Backend (registered in api_owner.php this turn):
///   GET  /restaurant/order-channels
///   POST /restaurant/order-channels             {channel, commission_pct, webhook_secret?, is_active?}
///   POST /restaurant/order-channels/{id}/toggle
///   POST /restaurant/order-channels/{id}/delete
///
/// Per-channel webhook URL for aggregator dashboards:
///   {baseDomain}/api/webhooks/orders/{channel}/{ownerId}
/// The webhook_secret is HMAC-signed against the raw request body
/// (X-Aggregator-Signature header) — see AggregatorOrderController.
class OrderChannelsScreen extends StatefulWidget {
  const OrderChannelsScreen({super.key});

  @override
  State<OrderChannelsScreen> createState() => _OrderChannelsScreenState();
}

class _OrderChannelsScreenState extends State<OrderChannelsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  List<dynamic> _channels = [];
  List<dynamic> _supported = [];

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
      final res = await _api.get('/restaurant/order-channels');
      if (!mounted) return;
      setState(() {
        _channels = res['channels'] is List ? List<dynamic>.from(res['channels']) : [];
        _supported = res['supported'] is List
            ? List<dynamic>.from(res['supported'])
            : const ['direct', 'zomato', 'swiggy', 'dotpe', 'dunzo', 'shadowfax'];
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

  Future<void> _toggle(int id) async {
    try {
      await _api.post('/restaurant/order-channels/$id/toggle', {});
      _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Toggle failed: $e')));
      }
    }
  }

  Future<void> _delete(int id) async {
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Remove channel?'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red),
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Remove'),
          ),
        ],
      ),
    );
    if (ok != true) return;
    try {
      await _api.post('/restaurant/order-channels/$id/delete', {});
      _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Delete failed: $e')));
      }
    }
  }

  void _showForm({Map<String, dynamic>? row}) {
    final channels = _supported.map((e) => e.toString()).toList();
    final existingChannels = _channels.map((c) => c['channel']?.toString()).toSet();
    String channel = row?['channel']?.toString() ??
        channels.firstWhere(
          (c) => !existingChannels.contains(c),
          orElse: () => channels.first,
        );
    final commissionCtrl = TextEditingController(text: row?['commission_pct']?.toString() ?? '');
    final secretCtrl = TextEditingController(text: row?['webhook_secret']?.toString() ?? '');
    bool isActive = row == null
        ? true
        : (row['is_active'] == 1 || row['is_active'] == true);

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
                Text(row == null ? 'Add Channel' : 'Edit ${row['channel']}',
                    style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 12),
                DropdownButtonFormField<String>(
                  initialValue: channel,
                  decoration: const InputDecoration(
                    labelText: 'Channel *',
                    border: OutlineInputBorder(),
                  ),
                  items: channels
                      .map((c) => DropdownMenuItem(value: c, child: Text(c.toUpperCase())))
                      .toList(),
                  onChanged: row == null
                      ? (v) => setSheet(() => channel = v ?? channels.first)
                      : null,
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: commissionCtrl,
                  keyboardType: const TextInputType.numberWithOptions(decimal: true),
                  decoration: const InputDecoration(
                    labelText: 'Commission % *',
                    border: OutlineInputBorder(),
                    helperText: 'What the aggregator deducts before payout',
                  ),
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: secretCtrl,
                  decoration: const InputDecoration(
                    labelText: 'Webhook secret',
                    border: OutlineInputBorder(),
                    helperText: 'Used to HMAC-verify incoming order webhooks',
                  ),
                ),
                SwitchListTile(
                  contentPadding: EdgeInsets.zero,
                  value: isActive,
                  onChanged: (v) => setSheet(() => isActive = v),
                  title: const Text('Active'),
                ),
                const SizedBox(height: 12),
                Row(children: [
                  Expanded(child: TextButton(
                    onPressed: () => Navigator.pop(ctx),
                    child: Text(AppStrings.t(context, 'common.cancel')),
                  )),
                  const SizedBox(width: 8),
                  Expanded(child: ElevatedButton(
                    onPressed: () async {
                      final pct = double.tryParse(commissionCtrl.text);
                      if (pct == null || pct < 0 || pct > 100) {
                        ScaffoldMessenger.of(ctx).showSnackBar(
                          const SnackBar(content: Text('Commission % must be 0–100.')),
                        );
                        return;
                      }
                      try {
                        await _api.post('/restaurant/order-channels', {
                          'channel': channel,
                          'commission_pct': pct,
                          'webhook_secret': secretCtrl.text.trim().isEmpty
                              ? null
                              : secretCtrl.text.trim(),
                          'is_active': isActive,
                        });
                        if (!ctx.mounted) return;
                        Navigator.pop(ctx);
                        _fetch();
                      } catch (e) {
                        if (!ctx.mounted) return;
                        ScaffoldMessenger.of(ctx).showSnackBar(SnackBar(content: Text('Save failed: $e')));
                      }
                    },
                    child: Text(AppStrings.t(context, 'common.save')),
                  )),
                ]),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Future<String> _webhookUrl(String channel) async {
    // Vendor wants to paste this into the aggregator's dashboard.
    // We construct it from the same baseDomain ApiClient uses.
    return '${ApiClient.baseDomain}/api/webhooks/orders/$channel/<owner_id>';
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => _showForm(),
        icon: const Icon(Icons.add),
        label: const Text('Add channel'),
      ),
      body: Padding(
        padding: const EdgeInsets.all(12),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              const Expanded(
                child: Text(
                  'Order Channels',
                  style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                  overflow: TextOverflow.ellipsis,
                ),
              ),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _fetch),
            ]),
            const Text(
              'Per-channel commission % drives the Aggregator Reconciliation report. '
              'Webhook secret signs incoming order webhooks (HMAC-SHA256 of the raw body).',
              style: TextStyle(fontSize: 12, color: MistralColors.muted),
            ),
            if (_error != null)
              Padding(
                padding: const EdgeInsets.only(top: 8),
                child: Text(_error!, style: const TextStyle(color: MistralColors.red, fontSize: 12)),
              ),
            const SizedBox(height: 8),
            Expanded(
              child: _loading
                  ? const Center(child: CircularProgressIndicator())
                  : _channels.isEmpty
                      ? const Center(child: Text('No channels configured yet.'))
                      : ListView.separated(
                          itemCount: _channels.length,
                          separatorBuilder: (_, _) => const Divider(height: 1),
                          itemBuilder: (context, i) {
                            final c = Map<String, dynamic>.from(_channels[i] as Map);
                            final channel = c['channel']?.toString() ?? '';
                            final pct = c['commission_pct'];
                            final isActive = c['is_active'] == 1 || c['is_active'] == true;
                            final hasSecret = (c['webhook_secret']?.toString() ?? '').isNotEmpty;
                            return ListTile(
                              leading: CircleAvatar(
                                backgroundColor: isActive
                                    ? MistralColors.green.withValues(alpha: 0.15)
                                    : MistralColors.muted.withValues(alpha: 0.15),
                                child: Text(
                                  channel.isNotEmpty ? channel[0].toUpperCase() : '?',
                                  style: TextStyle(
                                    color: isActive ? MistralColors.green : MistralColors.muted,
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                              ),
                              title: Text(channel.toUpperCase()),
                              subtitle: Text(
                                'Commission ${pct ?? "—"}%'
                                '${hasSecret ? " • Webhook signed" : " • No webhook secret"}',
                              ),
                              trailing: PopupMenuButton<String>(
                                onSelected: (v) async {
                                  if (v == 'edit') _showForm(row: c);
                                  if (v == 'toggle') _toggle(c['id'] as int);
                                  if (v == 'delete') _delete(c['id'] as int);
                                  if (v == 'webhook') {
                                    final url = await _webhookUrl(channel);
                                    if (!context.mounted) return;
                                    await Clipboard.setData(ClipboardData(text: url));
                                    ScaffoldMessenger.of(context).showSnackBar(
                                      SnackBar(content: Text('Copied: $url')),
                                    );
                                  }
                                },
                                itemBuilder: (_) => [
                                  const PopupMenuItem(value: 'edit', child: Text('Edit')),
                                  const PopupMenuItem(value: 'webhook', child: Text('Copy webhook URL')),
                                  PopupMenuItem(
                                    value: 'toggle',
                                    child: Text(isActive ? 'Deactivate' : 'Activate'),
                                  ),
                                  const PopupMenuItem(value: 'delete', child: Text('Remove')),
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
