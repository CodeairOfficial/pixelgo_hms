import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class AdminPlansScreen extends StatefulWidget {
  const AdminPlansScreen({super.key});

  @override
  State<AdminPlansScreen> createState() => _AdminPlansScreenState();
}

class _AdminPlansScreenState extends State<AdminPlansScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _plans = [];

  @override
  void initState() {
    super.initState();
    _fetchPlans();
  }

  Future<void> _fetchPlans() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/plans/');
      if (mounted) {
        setState(() {
          _plans = res['plans'] ?? [];
          _loading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _toggleStatus(int id) async {
    try {
      await _api.post('/plans/status/$id', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Status Updated')));
        _fetchPlans();
      }
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  void _showPlanForm([dynamic plan]) {
    final nameCtrl = TextEditingController(text: plan?['name'] ?? '');
    final priceCtrl = TextEditingController(text: plan?['price']?.toString() ?? '');
    final daysCtrl = TextEditingController(text: plan?['duration_days']?.toString() ?? '');
    final maxHotelsCtrl = TextEditingController(text: plan?['max_hotels']?.toString() ?? '');
    final descCtrl = TextEditingController(text: plan?['description'] ?? '');

    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text(plan == null ? 'Create Plan' : 'Edit Plan'),
        content: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Plan Name')),
              TextField(controller: priceCtrl, decoration: const InputDecoration(labelText: 'Price'), keyboardType: TextInputType.number),
              TextField(controller: daysCtrl, decoration: const InputDecoration(labelText: 'Duration (Days)'), keyboardType: TextInputType.number),
              TextField(controller: maxHotelsCtrl, decoration: const InputDecoration(labelText: 'Max Hotels'), keyboardType: TextInputType.number),
              TextField(controller: descCtrl, decoration: const InputDecoration(labelText: 'Description'), maxLines: 3),
            ],
          ),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              Navigator.pop(ctx);
              try {
                final data = {
                  'name': nameCtrl.text,
                  'price': priceCtrl.text,
                  'duration_days': daysCtrl.text,
                  'max_hotels': maxHotelsCtrl.text,
                  'description': descCtrl.text,
                };
                if (plan == null) {
                  await _api.post('/plans/store', data);
                } else {
                  await _api.post('/plans/update/${plan['id']}', data);
                }
                _fetchPlans();
              } catch (e) {
                if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
              }
            },
            child: const Text('Save'),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showPlanForm(),
        child: const Icon(Icons.add),
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _plans.isEmpty
              ? const Center(child: Text('No plans found'))
              : ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: _plans.length,
                  itemBuilder: (context, index) {
                    final plan = _plans[index];
                    final isActive = plan['is_active'] == 1;
                    return Card(
                      child: ListTile(
                        title: Text(plan['name'] ?? 'Plan'),
                        subtitle: Text('Price: \$${plan['price']} • Duration: ${plan['duration_days']} days\nMax Hotels: ${plan['max_hotels']}'),
                        isThreeLine: true,
                        trailing: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            IconButton(
                              icon: const Icon(Icons.edit, color: Colors.blue),
                              onPressed: () => _showPlanForm(plan),
                            ),
                            Switch(
                              value: isActive,
                              onChanged: (_) => _toggleStatus(plan['id']),
                            ),
                          ],
                        ),
                      ),
                    );
                  },
                ),
    );
  }
}