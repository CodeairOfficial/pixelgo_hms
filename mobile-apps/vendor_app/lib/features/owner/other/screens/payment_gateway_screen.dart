import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

class PaymentGatewayScreen extends StatefulWidget {
  const PaymentGatewayScreen({super.key});

  @override
  State<PaymentGatewayScreen> createState() => _PaymentGatewayScreenState();
}

class _PaymentGatewayScreenState extends State<PaymentGatewayScreen> with SingleTickerProviderStateMixin {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  Map<String, dynamic> _gateways = {};
  Map<String, dynamic> _activity = {};
  List<Map<String, dynamic>> _recent = [];
  String? _outletId;
  bool _subscriptionActive = true;
  late TabController _tabController;

  // Gateway catalog — matches the backend `in:` validation list.
  // UPI and bank transfer are manual rails. Phase 5 adds the
  // vendor-owned gateways: the vendor links their OWN account and
  // bookings charge through it. An owned gateway activates only
  // while the owner holds an active subscription (the commission
  // model for money that never touches the platform account).
  // Paytm is not offered: its live aggregator status is unverified.
  final List<Map<String, dynamic>> _availableGateways = const [
    {'key': 'upi', 'title': 'UPI (Intent & QR)', 'fields': ['upi_id', 'merchant_name']},
    {'key': 'bank_transfer', 'title': 'Direct Bank Transfer', 'fields': ['account_name', 'account_number', 'ifsc_code', 'bank_name', 'branch_name']},
    {'key': 'razorpay', 'title': 'Razorpay (Own Account)', 'fields': ['key_id', 'key_secret', 'webhook_secret'], 'vendor_owned': true},
    {'key': 'cashfree', 'title': 'Cashfree (Own Account)', 'fields': ['client_id', 'client_secret', 'environment'], 'vendor_owned': true},
    {'key': 'stripe', 'title': 'Stripe (Own Account)', 'fields': ['publishable_key', 'secret_key', 'webhook_secret'], 'vendor_owned': true},
    {'key': 'phonepe', 'title': 'PhonePe (Own Account)', 'fields': ['merchant_id', 'salt_key', 'salt_index', 'environment'], 'vendor_owned': true},
    {'key': 'payu', 'title': 'PayU (Own Account)', 'fields': ['merchant_key', 'merchant_salt', 'environment'], 'vendor_owned': true},
  ];

  static const _vendorOwnedKeys = {'razorpay', 'cashfree', 'stripe', 'phonepe', 'payu'};

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
    _fetch();
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _loadError = null;
    });
    try {
      final res = await _api.get('/payment-gateways');
      if (!mounted) return;
      setState(() {
        _gateways = (res is Map && res['gateways'] is Map)
            ? Map<String, dynamic>.from(res['gateways'])
            : {};
        _activity = (res is Map && res['activity'] is Map)
            ? Map<String, dynamic>.from(res['activity'])
            : {};
        _recent = asMapList(res is Map ? res['recent_activity'] : null);
        _outletId = res is Map ? res['outlet_id']?.toString() : null;
        _subscriptionActive = res is Map ? res['subscription_active'] == true : true;
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _loadError = e.toString();
      });
    }
  }

  Future<void> _update(String gatewayKey, Map<String, String> credentials, bool isActive) async {
    setState(() => _loading = true);
    try {
      await _api.post('/payment-gateways/update', {
        'gateway_name': gatewayKey,
        'credentials': credentials,
        'is_active': isActive,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Gateway saved')));
      }
      await _fetch();
    } catch (e) {
      if (!mounted) return;
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _testConnection(String gatewayKey) async {
    setState(() => _loading = true);
    try {
      final res = await _api.post('/payment-gateways/$gatewayKey/test', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(
          content: Text(res is Map && res['message'] is List && (res['message'] as List).isNotEmpty
              ? res['message'].first.toString()
              : 'Connection test done'),
        ));
      }
      await _fetch();
    } catch (e) {
      if (!mounted) return;
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _unlink(String gatewayKey) async {
    try {
      await _api.post('/payment-gateways/$gatewayKey/unlink', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Gateway unlinked')));
      }
      await _fetch();
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        title: const Text('Payment Gateways'),
        actions: [IconButton(onPressed: _fetch, icon: const Icon(Icons.refresh))],
        bottom: TabBar(
          controller: _tabController,
          indicatorColor: MistralColors.orange,
          labelColor: MistralColors.ink,
          unselectedLabelColor: MistralColors.muted,
          tabs: const [
            Tab(icon: Icon(Icons.tune), text: 'Configure'),
            Tab(icon: Icon(Icons.insights), text: 'Activity'),
          ],
        ),
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _loadError != null
              ? _ErrorView(message: _loadError!, onRetry: _fetch)
              : TabBarView(
                  controller: _tabController,
                  children: [_buildConfigureTab(), _buildActivityTab()],
                ),
    );
  }

  Widget _buildConfigureTab() {
    return RefreshIndicator(
      onRefresh: _fetch,
      child: ListView.builder(
        padding: const EdgeInsets.all(12),
        itemCount: _availableGateways.length,
        itemBuilder: (context, index) {
          final gw = _availableGateways[index];
          final gwData = (_gateways[gw['key']] is Map)
              ? Map<String, dynamic>.from(_gateways[gw['key']])
              : <String, dynamic>{};
          final credsRaw = gwData['credentials'];
          final credentials = (credsRaw is Map)
              ? Map<String, dynamic>.from(credsRaw).map((k, v) => MapEntry(k, v?.toString() ?? ''))
              : <String, String>{};
          final isActive = gwData['is_active'] == 1 || gwData['is_active'] == true;
          final isVendorOwned = _vendorOwnedKeys.contains(gw['key']);
          final testStatus = gwData['test_status']?.toString();
          final webhookUrl = gwData['webhook_url']?.toString();

          // Activity hint per gateway
          final actRaw = _activity[gw['key']];
          final captured = (actRaw is Map) ? (actRaw['captured_amount']?.toString() ?? '0') : null;

          return Card(
            color: MistralColors.bgSoft,
            elevation: 0,
            margin: const EdgeInsets.only(bottom: 12),
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(12),
              side: BorderSide(color: MistralColors.line),
            ),
            child: Theme(
              data: Theme.of(context).copyWith(dividerColor: Colors.transparent),
              child: ExpansionTile(
                iconColor: MistralColors.muted,
                collapsedIconColor: MistralColors.muted,
                title: Row(
                  children: [
                    Expanded(
                      child: Text(gw['title'], style: const TextStyle(fontWeight: FontWeight.bold, color: MistralColors.ink)),
                    ),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                      decoration: BoxDecoration(
                        color: isActive ? MistralColors.greenDeep : MistralColors.line,
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: Text(
                        isActive ? 'Active' : 'Inactive',
                        style: const TextStyle(color: MistralColors.ink, fontSize: 11, fontWeight: FontWeight.bold),
                      ),
                    ),
                  ],
                ),
                subtitle: captured != null
                    // Group 10: this used to render the literal text
                    // "$captured" (escaped interpolation) instead of the
                    // actual captured amount from the activity rollup.
                    ? Text('Captured at active outlet: ₹$captured', style: const TextStyle(color: MistralColors.muted, fontSize: 12))
                    : null,
                children: [
                  if (isVendorOwned && !_subscriptionActive)
                    const Padding(
                      padding: EdgeInsets.fromLTRB(16, 12, 16, 0),
                      child: Text(
                        'Subscription required to enable this gateway.',
                        style: TextStyle(color: Colors.orangeAccent, fontSize: 12),
                      ),
                    ),
                  if (isVendorOwned && testStatus != null && testStatus.isNotEmpty)
                    Padding(
                      padding: const EdgeInsets.fromLTRB(16, 12, 16, 0),
                      child: Text(
                        'Connection test: $testStatus',
                        style: const TextStyle(color: Colors.white70, fontSize: 12),
                      ),
                    ),
                  if (isVendorOwned && webhookUrl != null && webhookUrl.isNotEmpty)
                    Padding(
                      padding: const EdgeInsets.fromLTRB(16, 8, 16, 0),
                      child: Text(
                        'Webhook URL: $webhookUrl',
                        style: const TextStyle(color: Colors.white60, fontSize: 11),
                      ),
                    ),
                  Padding(
                    padding: const EdgeInsets.all(16),
                    child: _GatewayForm(
                      gateway: gw,
                      initialCredentials: credentials,
                      initialActive: isActive,
                      isVendorOwned: isVendorOwned,
                      hasSavedRow: gwData.isNotEmpty,
                      onSave: (creds, active) => _update(gw['key'], creds, active),
                      onTest: isVendorOwned ? () => _testConnection(gw['key']) : null,
                      onUnlink: isVendorOwned ? () => _unlink(gw['key']) : null,
                    ),
                  )
                ],
              ),
            ),
          );
        },
      ),
    );
  }

  Widget _buildActivityTab() {
    return RefreshIndicator(
      onRefresh: _fetch,
      child: ListView(
        padding: const EdgeInsets.all(12),
        children: [
          if (_outletId == null || _outletId!.isEmpty)
            Container(
              padding: const EdgeInsets.all(12),
              margin: const EdgeInsets.only(bottom: 12),
              decoration: BoxDecoration(
                color: MistralColors.orange.withOpacity(0.12),
                borderRadius: BorderRadius.circular(10),
                border: Border.all(color: MistralColors.orange.withOpacity(0.3)),
              ),
              child: const Text(
                'No outlet selected — activity below covers ALL outlets for this owner. Select an outlet from the dashboard to scope.',
                style: TextStyle(color: MistralColors.orange, fontSize: 12),
              ),
            ),
          const Text('Per-gateway capture', style: TextStyle(color: MistralColors.ink, fontSize: 14, fontWeight: FontWeight.bold)),
          const SizedBox(height: 8),
          if (_activity.isEmpty)
            const Padding(
              padding: EdgeInsets.symmetric(vertical: 8),
              child: Text('No payment activity yet for this scope.', style: TextStyle(color: MistralColors.muted)),
            )
          else
            ..._activity.entries.map((entry) {
              final data = (entry.value is Map) ? Map<String, dynamic>.from(entry.value) : {};
              return Card(
                color: MistralColors.bgSoft,
                elevation: 0,
                margin: const EdgeInsets.only(bottom: 8),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(10),
                  side: BorderSide(color: MistralColors.line),
                ),
                child: ListTile(
                  title: Text(entry.key.toString().toUpperCase(),
                      style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold)),
                  subtitle: Text(
                    'Captured: ₹${data['captured_amount'] ?? 0} • Pending: ${data['pending_count'] ?? 0} • Declined: ${data['declined_count'] ?? 0}',
                    style: const TextStyle(color: MistralColors.muted, fontSize: 12),
                  ),
                  trailing: Text(
                    '${data['total_count'] ?? 0} txn',
                    style: const TextStyle(color: MistralColors.orange, fontWeight: FontWeight.bold),
                  ),
                ),
              );
            }),
          const SizedBox(height: 16),
          const Text('Recent transactions', style: TextStyle(color: MistralColors.ink, fontSize: 14, fontWeight: FontWeight.bold)),
          const SizedBox(height: 8),
          if (_recent.isEmpty)
            const Padding(
              padding: EdgeInsets.symmetric(vertical: 8),
              child: Text('No recent transactions.', style: TextStyle(color: MistralColors.muted)),
            )
          else
            ..._recent.map((tx) {
              final booking = (tx['booking'] is Map) ? Map<String, dynamic>.from(tx['booking']) : {};
              final status = tx['status']?.toString() ?? '';
              final color = _statusColor(status);
              return Card(
                color: MistralColors.surface,
                elevation: 0,
                margin: const EdgeInsets.only(bottom: 6),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(8),
                  side: BorderSide(color: MistralColors.bgSoft),
                ),
                child: ListTile(
                  dense: true,
                  leading: CircleAvatar(
                    backgroundColor: color.withOpacity(0.2),
                    child: Icon(Icons.receipt_long, color: color, size: 18),
                  ),
                  title: Text(
                    '${tx['gateway_name']?.toString().toUpperCase() ?? '—'} • ₹${tx['amount'] ?? 0}',
                    style: const TextStyle(color: MistralColors.ink, fontSize: 14),
                  ),
                  subtitle: Text(
                    'Booking #${booking['booking_number'] ?? booking['id'] ?? tx['booking_id']} • ${tx['transaction_id'] ?? '—'}',
                    style: const TextStyle(color: MistralColors.muted, fontSize: 11),
                  ),
                  trailing: Chip(
                    label: Text(status.toUpperCase(), style: const TextStyle(color: MistralColors.ink, fontSize: 10)),
                    backgroundColor: color,
                    visualDensity: VisualDensity.compact,
                  ),
                ),
              );
            }),
        ],
      ),
    );
  }

  Color _statusColor(String status) {
    switch (status.toLowerCase()) {
      case 'completed':
      case 'success':
        return MistralColors.green;
      case 'pending':
        return MistralColors.orange;
      case 'declined':
      case 'failed':
        return MistralColors.red;
      default:
        return MistralColors.muted;
    }
  }
}

class _GatewayForm extends StatefulWidget {
  final Map<String, dynamic> gateway;
  final Map<String, String> initialCredentials;
  final bool initialActive;
  final bool isVendorOwned;
  final bool hasSavedRow;
  final void Function(Map<String, String>, bool) onSave;
  final VoidCallback? onTest;
  final VoidCallback? onUnlink;

  const _GatewayForm({
    required this.gateway,
    required this.initialCredentials,
    required this.initialActive,
    required this.onSave,
    this.isVendorOwned = false,
    this.hasSavedRow = false,
    this.onTest,
    this.onUnlink,
  });

  @override
  State<_GatewayForm> createState() => _GatewayFormState();
}

class _GatewayFormState extends State<_GatewayForm> {
  late Map<String, TextEditingController> _controllers;
  late bool _isActive;

  @override
  void initState() {
    super.initState();
    _isActive = widget.initialActive;
    _controllers = {};
    for (final field in widget.gateway['fields']) {
      _controllers[field] = TextEditingController(text: widget.initialCredentials[field] ?? '');
    }
  }

  @override
  void dispose() {
    for (final c in _controllers.values) {
      c.dispose();
    }
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        ...widget.gateway['fields'].map<Widget>((field) {
          final isSecret = field.toString().contains('secret') ||
              field.toString().contains('key') ||
              field.toString().contains('password');
          return Padding(
            padding: const EdgeInsets.only(bottom: 10),
            child: TextField(
              controller: _controllers[field],
              obscureText: isSecret,
              style: const TextStyle(color: MistralColors.ink),
              decoration: InputDecoration(
                isDense: true,
                labelText: field.toString().replaceAll('_', ' ').toUpperCase(),
                labelStyle: const TextStyle(color: MistralColors.muted, fontSize: 12),
                filled: true,
                fillColor: MistralColors.bgSoft,
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(8),
                  borderSide: BorderSide(color: MistralColors.line),
                ),
                enabledBorder: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(8),
                  borderSide: BorderSide(color: MistralColors.line),
                ),
              ),
            ),
          );
        }),
        SwitchListTile(
          title: const Text('Enable gateway', style: TextStyle(color: MistralColors.ink)),
          value: _isActive,
          contentPadding: EdgeInsets.zero,
          onChanged: (v) => setState(() => _isActive = v),
        ),
        const SizedBox(height: 8),
        SizedBox(
          width: double.infinity,
          child: ElevatedButton.icon(
            icon: const Icon(Icons.save),
            label: const Text('Save configuration'),
            style: ElevatedButton.styleFrom(
              backgroundColor: MistralColors.steel950,
              foregroundColor: Colors.white,
              padding: const EdgeInsets.symmetric(vertical: 12),
            ),
            onPressed: () {
              final creds = <String, String>{};
              _controllers.forEach((k, v) => creds[k] = v.text);
              widget.onSave(creds, _isActive);
            },
          ),
        ),
        if (widget.isVendorOwned) ...[
          const SizedBox(height: 8),
          Row(
            children: [
              if (widget.onTest != null)
                Expanded(
                  child: OutlinedButton.icon(
                    icon: const Icon(Icons.cable, size: 18),
                    label: const Text('Test connection'),
                    style: OutlinedButton.styleFrom(foregroundColor: Colors.white),
                    onPressed: widget.onTest,
                  ),
                ),
              if (widget.onTest != null && widget.onUnlink != null && widget.hasSavedRow)
                const SizedBox(width: 8),
              if (widget.onUnlink != null && widget.hasSavedRow)
                Expanded(
                  child: OutlinedButton.icon(
                    icon: const Icon(Icons.link_off, size: 18),
                    label: const Text('Unlink gateway'),
                    style: OutlinedButton.styleFrom(foregroundColor: Colors.redAccent),
                    onPressed: widget.onUnlink,
                  ),
                ),
            ],
          ),
        ],
      ],
    );
  }
}

class _ErrorView extends StatelessWidget {
  final String message;
  final VoidCallback onRetry;
  const _ErrorView({required this.message, required this.onRetry});

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
            const SizedBox(height: 12),
            const Text('Could not load gateways',
                style: TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            Text(message, textAlign: TextAlign.center, style: const TextStyle(color: MistralColors.muted, fontSize: 12)),
            const SizedBox(height: 16),
            ElevatedButton.icon(onPressed: onRetry, icon: const Icon(Icons.refresh), label: const Text('Retry')),
          ],
        ),
      ),
    );
  }
}
