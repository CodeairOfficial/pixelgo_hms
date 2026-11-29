import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';
import 'package:url_launcher/url_launcher.dart';

import '../../providers/active_module_provider.dart';

class SubscriptionScreen extends StatefulWidget {
  const SubscriptionScreen({super.key});

  @override
  State<SubscriptionScreen> createState() => _SubscriptionScreenState();
}

class _SubscriptionScreenState extends State<SubscriptionScreen> with WidgetsBindingObserver {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  bool _purchasing = false;
  String? _loadError;
  List<Map<String, dynamic>> _subscriptions = [];
  List<Map<String, dynamic>> _availablePlans = [];
  bool _razorpayActive = false;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addObserver(this);
    _fetch();
  }

  @override
  void dispose() {
    WidgetsBinding.instance.removeObserver(this);
    super.dispose();
  }

  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    // When the user returns from the browser checkout, refresh to pick up the
    // newly activated subscription.
    if (state == AppLifecycleState.resumed) {
      _fetch();
    }
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/subscriptions');
      if (!mounted) return;
      setState(() {
        _subscriptions = asMapList(res is Map ? res['subscriptions'] : null);
        _availablePlans = asMapList(res is Map ? res['available_plans'] : null);
        _razorpayActive = (res is Map && res['razorpay_active'] == true);
        _loading = false;
        _loadError = null;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _loadError = e.toString();
      });
    }
  }

  Future<void> _purchase(Map<String, dynamic> plan) async {
    final outlets = await _showOutletPicker(plan);
    if (outlets == null) return;

    setState(() => _purchasing = true);
    try {
      final basePrice = double.tryParse(plan['base_price']?.toString() ?? '0') ?? 0;
      final extra = double.tryParse(plan['additional_outlet_price']?.toString() ?? '0') ?? 0;
      final total = basePrice + (extra * (outlets - 1));

      // Free plans skip the gateway.
      if (total <= 0) {
        final res = await _api.post('/subscriptions/purchase', {
          'plan_id': plan['id'],
          'outlets': outlets,
        });
        _applyModesFromResponse(res);
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Plan activated')),
          );
        }
        await _fetch();
        return;
      }

      // Paid plans go through Razorpay via the hosted checkout page.
      final res = await _api.post('/subscriptions/initiate', {
        'plan_id': plan['id'],
        'outlets': outlets,
      });
      final url = (res is Map) ? res['checkout_url']?.toString() : null;
      if (url == null || url.isEmpty) {
        throw Exception('Failed to start Razorpay checkout — missing URL');
      }

      final uri = Uri.parse(url);
      final launched = await launchUrl(uri, mode: LaunchMode.externalApplication);
      if (!launched) {
        throw Exception('Could not open the checkout page in the browser.');
      }
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Complete payment in the browser, then return here. The page will refresh automatically.'),
            duration: Duration(seconds: 6),
          ),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    } finally {
      if (mounted) setState(() => _purchasing = false);
    }
  }

  void _applyModesFromResponse(dynamic res) {
    if (res is! Map) return;
    final user = res['user'];
    if (user is! Map) return;
    final modesRaw = user['business_modes'];
    List<String> modes = [];
    if (modesRaw is List) {
      modes = modesRaw.map((e) => e.toString()).toList();
    }
    if (modes.isEmpty) modes = ['hotel'];
    if (mounted) {
      context.read<ActiveModuleProvider>().setModules(modes);
    }
  }

  Future<int?> _showOutletPicker(Map<String, dynamic> plan) async {
    int outlets = 1;
    return showDialog<int>(
      context: context,
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setLocal) {
          final base = double.tryParse(plan['base_price']?.toString() ?? '0') ?? 0;
          final extra = double.tryParse(plan['additional_outlet_price']?.toString() ?? '0') ?? 0;
          final total = base + extra * (outlets - 1);
          return AlertDialog(
            backgroundColor: MistralColors.surface,
            title: Text(
              'Purchase ${plan['name'] ?? ''}',
              style: const TextStyle(color: MistralColors.ink),
            ),
            content: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                Text('Base price: \${base.toStringAsFixed(2)}', style: const TextStyle(color: MistralColors.muted)),
                Text('Additional outlet: \${extra.toStringAsFixed(2)} each', style: const TextStyle(color: MistralColors.muted)),
                const SizedBox(height: 16),
                Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const Text('Outlets:', style: TextStyle(color: MistralColors.ink)),
                    IconButton(
                      icon: const Icon(Icons.remove_circle_outline, color: MistralColors.muted),
                      onPressed: outlets > 1 ? () => setLocal(() => outlets--) : null,
                    ),
                    Text('$outlets', style: const TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold)),
                    IconButton(
                      icon: const Icon(Icons.add_circle_outline, color: MistralColors.muted),
                      onPressed: () => setLocal(() => outlets++),
                    ),
                  ],
                ),
                const Divider(color: MistralColors.line),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text('Total', style: TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold)),
                    Text(
                      '\${total.toStringAsFixed(2)}',
                      style: const TextStyle(color: MistralColors.green, fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                  ],
                ),
              ],
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
              ElevatedButton(
                onPressed: () => Navigator.pop(ctx, outlets),
                child: const Text('Continue'),
              ),
            ],
          );
        },
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    if (_loadError != null) {
      return _ErrorView(message: _loadError!, onRetry: _fetch);
    }
    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        title: const Text('Subscriptions & Add-ons'),
        actions: [IconButton(onPressed: _fetch, icon: const Icon(Icons.refresh))],
      ),
      body: Stack(
        children: [
          RefreshIndicator(
            onRefresh: _fetch,
            child: ListView(
              padding: const EdgeInsets.all(16),
              children: [
                _sectionTitle('My subscriptions'),
                if (_subscriptions.isEmpty)
                  const Padding(
                    padding: EdgeInsets.symmetric(vertical: 16),
                    child: Text('No active subscriptions.', style: TextStyle(color: MistralColors.muted)),
                  )
                else
                  ..._subscriptions.map(_buildSubscriptionTile),
                const SizedBox(height: 16),
                Row(
                  children: [
                    _sectionTitle('Available plans'),
                    const Spacer(),
                    if (_razorpayActive)
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                        decoration: BoxDecoration(
                          color: MistralColors.green.withOpacity(0.18),
                          borderRadius: BorderRadius.circular(12),
                          border: Border.all(color: MistralColors.green.withOpacity(0.4)),
                        ),
                        child: const Text('Razorpay ready', style: TextStyle(color: MistralColors.green, fontSize: 10, fontWeight: FontWeight.bold)),
                      )
                    else
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                        decoration: BoxDecoration(
                          color: MistralColors.orange.withOpacity(0.18),
                          borderRadius: BorderRadius.circular(12),
                          border: Border.all(color: MistralColors.orange.withOpacity(0.4)),
                        ),
                        child: const Text('Razorpay not configured', style: TextStyle(color: MistralColors.orange, fontSize: 10, fontWeight: FontWeight.bold)),
                      ),
                  ],
                ),
                if (_availablePlans.isEmpty)
                  const Padding(
                    padding: EdgeInsets.symmetric(vertical: 16),
                    child: Text('No available plans.', style: TextStyle(color: MistralColors.muted)),
                  )
                else
                  ..._availablePlans.map(_buildPlanCard),
              ],
            ),
          ),
          if (_purchasing)
            Container(
              color: MistralColors.ink.withOpacity(0.4),
              child: const Center(child: CircularProgressIndicator()),
            ),
        ],
      ),
    );
  }

  Widget _sectionTitle(String text) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: Text(text, style: const TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold)),
    );
  }

  Widget _buildSubscriptionTile(Map<String, dynamic> sub) {
    final planNameRaw = sub['business_plan'];
    final planName = (planNameRaw is Map ? planNameRaw['name']?.toString() : null) ?? 'Plan';
    final expiresAt = sub['expires_at']?.toString() ?? 'Lifetime';
    final outlets = sub['outlets'] ?? 1;
    final active = sub['status'] == 1;
    return Card(
      color: MistralColors.bgSoft,
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
        side: BorderSide(color: MistralColors.line),
      ),
      child: ListTile(
        title: Text(planName, style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold)),
        subtitle: Text('Outlets: $outlets • Expires: $expiresAt', style: const TextStyle(color: MistralColors.muted)),
        trailing: Chip(
          label: Text(active ? 'Active' : 'Inactive', style: const TextStyle(color: MistralColors.ink, fontSize: 11)),
          backgroundColor: active ? MistralColors.greenDeep : MistralColors.redDark,
        ),
      ),
    );
  }

  static String _fmt(dynamic v) {
    final d = (v is num) ? v.toDouble() : (double.tryParse(v?.toString() ?? '0') ?? 0);
    return d.toStringAsFixed(2);
  }

  Widget _buildPlanCard(Map<String, dynamic> plan) {
    final modesRaw = plan['modes'];
    final modes = (modesRaw is List)
        ? modesRaw.map((e) => e.toString()).toList()
        : (modesRaw is String ? modesRaw.split(',') : <String>[]);
    return Card(
      color: MistralColors.bgSoft,
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(14),
        side: BorderSide(color: MistralColors.line),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(plan['name']?.toString() ?? '',
                style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: MistralColors.orange)),
            const SizedBox(height: 6),
            Text('Base: ₹${_fmt(plan['base_price'])} • Per extra outlet: ₹${_fmt(plan['additional_outlet_price'])}',
                style: const TextStyle(color: MistralColors.muted, fontSize: 13)),
            const SizedBox(height: 4),
            Text('Billing: ${plan['billing_cycle'] ?? 'monthly'}', style: const TextStyle(color: MistralColors.muted, fontSize: 12)),
            const SizedBox(height: 10),
            Wrap(
              spacing: 6,
              runSpacing: 6,
              children: modes
                  .map<Widget>((m) => Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                        decoration: BoxDecoration(
                          color: MistralColors.line,
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Text(m, style: const TextStyle(color: MistralColors.ink, fontSize: 11)),
                      ))
                  .toList(),
            ),
            const SizedBox(height: 14),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                style: ElevatedButton.styleFrom(
                  backgroundColor: MistralColors.steel950,
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(vertical: 12),
                ),
                onPressed: _purchasing ? null : () => _purchase(plan),
                child: const Text('Purchase plan'),
              ),
            ),
          ],
        ),
      ),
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
            const Text('Could not load subscriptions',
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
