import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';
import 'package:provider/provider.dart';
import '../../providers/active_module_provider.dart';

class SubscriptionScreen extends StatefulWidget {
  const SubscriptionScreen({super.key});

  @override
  State<SubscriptionScreen> createState() => _SubscriptionScreenState();
}

class _SubscriptionScreenState extends State<SubscriptionScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _subscriptions = [];
  List<dynamic> _availablePlans = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/subscriptions');
      setState(() {
        _subscriptions = res['subscriptions'] ?? [];
        _availablePlans = res['available_plans'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _purchase(Map<String, dynamic> plan) async {
    int outlets = 1;
    final res = await showDialog<int>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text('Purchase ${plan['name']}'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Text('Base Price: ${plan['base_price']}'),
            Text('Additional Outlet: ${plan['additional_outlet_price']}'),
            const SizedBox(height: 16),
            StatefulBuilder(
              builder: (context, setStateSB) {
                return Row(
                  children: [
                    const Text('Outlets: '),
                    IconButton(
                      icon: const Icon(Icons.remove),
                      onPressed: () {
                        if (outlets > 1) setStateSB(() => outlets--);
                      },
                    ),
                    Text('$outlets'),
                    IconButton(
                      icon: const Icon(Icons.add),
                      onPressed: () => setStateSB(() => outlets++),
                    ),
                  ],
                );
              }
            ),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
          ElevatedButton(onPressed: () => Navigator.pop(ctx, outlets), child: const Text('Purchase')),
        ],
      ),
    );

    if (res != null) {
      setState(() => _loading = true);
      try {
        final data = await _api.post('/subscriptions/purchase', {
          'plan_id': plan['id'],
          'outlets': res,
        });
        
        if (data != null && data['user'] != null) {
          final user = data['user'];
          List<String> modes = [];
          if (user['business_modes'] != null) {
            if (user['business_modes'] is List) {
              modes = List<String>.from(user['business_modes'].map((x) => x.toString()));
            }
          }
          if (modes.isEmpty) modes = ['hotel']; // fallback
          if (mounted) {
            context.read<ActiveModuleProvider>().setModules(modes);
          }
        }
        
        if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Plan purchased successfully')));
        _fetch();
      } catch (e) {
        setState(() => _loading = false);
        if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Subscriptions & Add-ons')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : SingleChildScrollView(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('My Subscriptions', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  if (_subscriptions.isEmpty) const Text('No active subscriptions.'),
                  ..._subscriptions.map((sub) {
                    final planName = sub['business_plan']?['name'] ?? 'N/A';
                    final expiresAt = sub['expires_at'] ?? 'Lifetime';
                    final outlets = sub['outlets'] ?? 1;
                    return Card(
                      child: ListTile(
                        title: Text(planName, style: const TextStyle(fontWeight: FontWeight.bold)),
                        subtitle: Text('Outlets: $outlets • Expires: $expiresAt'),
                        trailing: Chip(
                          label: Text(sub['status'] == 1 ? 'Active' : 'Inactive'),
                          backgroundColor: sub['status'] == 1 ? Colors.green.shade100 : Colors.red.shade100,
                        ),
                      ),
                    );
                  }).toList(),
                  
                  const SizedBox(height: 24),
                  const Text('Available Add-on Plans', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  if (_availablePlans.isEmpty) const Text('No available plans.'),
                  ..._availablePlans.map((plan) {
                    return Card(
                      elevation: 3,
                      margin: const EdgeInsets.symmetric(vertical: 8),
                      child: Padding(
                        padding: const EdgeInsets.all(16),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(plan['name'] ?? '', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Colors.blue)),
                            const SizedBox(height: 4),
                            Text('Base: ${plan['base_price']} | Additional Outlet: ${plan['additional_outlet_price']}'),
                            const SizedBox(height: 8),
                            Wrap(
                              spacing: 8,
                              children: (plan['modes'] as List? ?? []).map<Widget>((m) => Chip(label: Text(m.toString()), visualDensity: VisualDensity.compact)).toList(),
                            ),
                            const SizedBox(height: 12),
                            SizedBox(
                              width: double.infinity,
                              child: ElevatedButton(
                                onPressed: () => _purchase(plan),
                                child: const Text('Purchase Plan'),
                              ),
                            )
                          ],
                        ),
                      ),
                    );
                  }).toList(),
                ],
              ),
            ),
    );
  }
}
