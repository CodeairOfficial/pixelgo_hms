import 'package:flutter/material.dart';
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
  late TabController _tabController;

  // Gateway catalog — matches the backend `in:` validation list.
  // Group 10 (G3): only UPI and bank transfer are real
  // vendor-configured gateways. The other seven (Razorpay, PayU,
  // Cashfree, PhonePe, Paytm, CCAvenue, GoKwik) had no backend support
  // — Razorpay runs on the platform admin keys, and the rest were
  // never wired to any payment flow — so offering their credential
  // fields only faked a "gateway configured" state. Razorpay vendor
  // payouts are configured on the separate Razorpay KYC screen.
  final List<Map<String, dynamic>> _availableGateways = const [
    {'key': 'upi', 'title': 'UPI (Intent & QR)', 'fields': ['upi_id', 'merchant_name']},
    {'key': 'bank_transfer', 'title': 'Direct Bank Transfer', 'fields': ['account_name', 'account_number', 'ifsc_code', 'bank_name', 'branch_name']},
  ];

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
          indicatorColor: Colors.lightBlueAccent,
          labelColor: Colors.white,
          unselectedLabelColor: Colors.white60,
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

          // Activity hint per gateway
          final actRaw = _activity[gw['key']];
          final captured = (actRaw is Map) ? (actRaw['captured_amount']?.toString() ?? '0') : null;

          return Card(
            color: Colors.white.withOpacity(0.06),
            elevation: 0,
            margin: const EdgeInsets.only(bottom: 12),
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(12),
              side: BorderSide(color: Colors.white.withOpacity(0.1)),
            ),
            child: Theme(
              data: Theme.of(context).copyWith(dividerColor: Colors.transparent),
              child: ExpansionTile(
                iconColor: Colors.white70,
                collapsedIconColor: Colors.white54,
                title: Row(
                  children: [
                    Expanded(
                      child: Text(gw['title'], style: const TextStyle(fontWeight: FontWeight.bold, color: Colors.white)),
                    ),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                      decoration: BoxDecoration(
                        color: isActive ? Colors.green.shade700 : Colors.white.withOpacity(0.1),
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: Text(
                        isActive ? 'Active' : 'Inactive',
                        style: const TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.bold),
                      ),
                    ),
                  ],
                ),
                subtitle: captured != null
                    // Group 10: this used to render the literal text
                    // "$captured" (escaped interpolation) instead of the
                    // actual captured amount from the activity rollup.
                    ? Text('Captured at active outlet: ₹$captured', style: const TextStyle(color: Colors.white60, fontSize: 12))
                    : null,
                children: [
                  Padding(
                    padding: const EdgeInsets.all(16),
                    child: _GatewayForm(
                      gateway: gw,
                      initialCredentials: credentials,
                      initialActive: isActive,
                      onSave: (creds, active) => _update(gw['key'], creds, active),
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
                color: Colors.orange.withOpacity(0.12),
                borderRadius: BorderRadius.circular(10),
                border: Border.all(color: Colors.orange.withOpacity(0.3)),
              ),
              child: const Text(
                'No outlet selected — activity below covers ALL outlets for this owner. Select an outlet from the dashboard to scope.',
                style: TextStyle(color: Colors.orangeAccent, fontSize: 12),
              ),
            ),
          const Text('Per-gateway capture', style: TextStyle(color: Colors.white, fontSize: 14, fontWeight: FontWeight.bold)),
          const SizedBox(height: 8),
          if (_activity.isEmpty)
            const Padding(
              padding: EdgeInsets.symmetric(vertical: 8),
              child: Text('No payment activity yet for this scope.', style: TextStyle(color: Colors.white70)),
            )
          else
            ..._activity.entries.map((entry) {
              final data = (entry.value is Map) ? Map<String, dynamic>.from(entry.value) : {};
              return Card(
                color: Colors.white.withOpacity(0.06),
                elevation: 0,
                margin: const EdgeInsets.only(bottom: 8),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(10),
                  side: BorderSide(color: Colors.white.withOpacity(0.08)),
                ),
                child: ListTile(
                  title: Text(entry.key.toString().toUpperCase(),
                      style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                  subtitle: Text(
                    'Captured: ₹${data['captured_amount'] ?? 0} • Pending: ${data['pending_count'] ?? 0} • Declined: ${data['declined_count'] ?? 0}',
                    style: const TextStyle(color: Colors.white70, fontSize: 12),
                  ),
                  trailing: Text(
                    '${data['total_count'] ?? 0} txn',
                    style: const TextStyle(color: Colors.lightBlueAccent, fontWeight: FontWeight.bold),
                  ),
                ),
              );
            }),
          const SizedBox(height: 16),
          const Text('Recent transactions', style: TextStyle(color: Colors.white, fontSize: 14, fontWeight: FontWeight.bold)),
          const SizedBox(height: 8),
          if (_recent.isEmpty)
            const Padding(
              padding: EdgeInsets.symmetric(vertical: 8),
              child: Text('No recent transactions.', style: TextStyle(color: Colors.white70)),
            )
          else
            ..._recent.map((tx) {
              final booking = (tx['booking'] is Map) ? Map<String, dynamic>.from(tx['booking']) : {};
              final status = tx['status']?.toString() ?? '';
              final color = _statusColor(status);
              return Card(
                color: Colors.white.withOpacity(0.04),
                elevation: 0,
                margin: const EdgeInsets.only(bottom: 6),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(8),
                  side: BorderSide(color: Colors.white.withOpacity(0.06)),
                ),
                child: ListTile(
                  dense: true,
                  leading: CircleAvatar(
                    backgroundColor: color.withOpacity(0.2),
                    child: Icon(Icons.receipt_long, color: color, size: 18),
                  ),
                  title: Text(
                    '${tx['gateway_name']?.toString().toUpperCase() ?? '—'} • ₹${tx['amount'] ?? 0}',
                    style: const TextStyle(color: Colors.white, fontSize: 14),
                  ),
                  subtitle: Text(
                    'Booking #${booking['booking_number'] ?? booking['id'] ?? tx['booking_id']} • ${tx['transaction_id'] ?? '—'}',
                    style: const TextStyle(color: Colors.white60, fontSize: 11),
                  ),
                  trailing: Chip(
                    label: Text(status.toUpperCase(), style: const TextStyle(color: Colors.white, fontSize: 10)),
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
        return Colors.green;
      case 'pending':
        return Colors.orange;
      case 'declined':
      case 'failed':
        return Colors.redAccent;
      default:
        return Colors.grey;
    }
  }
}

class _GatewayForm extends StatefulWidget {
  final Map<String, dynamic> gateway;
  final Map<String, String> initialCredentials;
  final bool initialActive;
  final void Function(Map<String, String>, bool) onSave;

  const _GatewayForm({
    required this.gateway,
    required this.initialCredentials,
    required this.initialActive,
    required this.onSave,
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
              style: const TextStyle(color: Colors.white),
              decoration: InputDecoration(
                isDense: true,
                labelText: field.toString().replaceAll('_', ' ').toUpperCase(),
                labelStyle: const TextStyle(color: Colors.white70, fontSize: 12),
                filled: true,
                fillColor: Colors.white.withOpacity(0.06),
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(8),
                  borderSide: BorderSide(color: Colors.white.withOpacity(0.15)),
                ),
                enabledBorder: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(8),
                  borderSide: BorderSide(color: Colors.white.withOpacity(0.15)),
                ),
              ),
            ),
          );
        }),
        SwitchListTile(
          title: const Text('Enable gateway', style: TextStyle(color: Colors.white)),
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
              backgroundColor: const Color(0xFF6366F1),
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
            const Icon(Icons.error_outline, color: Colors.redAccent, size: 48),
            const SizedBox(height: 12),
            const Text('Could not load gateways',
                style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            Text(message, textAlign: TextAlign.center, style: const TextStyle(color: Colors.white70, fontSize: 12)),
            const SizedBox(height: 16),
            ElevatedButton.icon(onPressed: onRetry, icon: const Icon(Icons.refresh), label: const Text('Retry')),
          ],
        ),
      ),
    );
  }
}
