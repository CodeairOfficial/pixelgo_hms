import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class ResortActivitiesScreen extends StatefulWidget {
  const ResortActivitiesScreen({super.key});

  @override
  State<ResortActivitiesScreen> createState() => _ResortActivitiesScreenState();
}

class _ResortActivitiesScreenState extends State<ResortActivitiesScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _activities = [];

  @override
  void initState() {
    super.initState();
    _fetchActivities();
  }

  Future<void> _fetchActivities() async {
    try {
      final response = await _api.get('/features/resort/activities');
      if (mounted) {
        setState(() {
          _activities = response['activities'] ?? [];
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showActivityForm({dynamic activity}) {
    final nameCtrl = TextEditingController(text: activity?['name'] ?? '');
    final priceCtrl = TextEditingController(text: activity?['price']?.toString() ?? '0');
    String type = activity?['type'] ?? 'free';

    showDialog(
      context: context,
      builder: (context) => StatefulBuilder(
        builder: (context, setDialogState) => AlertDialog(
          title: Text(activity != null ? 'Edit Activity' : 'Add Activity'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(
                controller: nameCtrl,
                decoration: const InputDecoration(labelText: 'Activity Name', border: OutlineInputBorder()),
              ),
              const SizedBox(height: 12),
              DropdownButtonFormField<String>(
                value: type,
                decoration: const InputDecoration(labelText: 'Type', border: OutlineInputBorder()),
                items: const [
                  DropdownMenuItem(value: 'free', child: Text('Free')),
                  DropdownMenuItem(value: 'paid', child: Text('Paid')),
                ],
                onChanged: (v) => setDialogState(() => type = v!),
              ),
              if (type == 'paid') ...[
                const SizedBox(height: 12),
                TextField(
                  controller: priceCtrl,
                  decoration: const InputDecoration(labelText: 'Price per person', border: OutlineInputBorder()),
                  keyboardType: TextInputType.number,
                ),
              ],
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                try {
                  await _api.post('/features/resort/activities/store', {
                    'name': nameCtrl.text,
                    'type': type,
                    'price': type == 'paid' ? (double.tryParse(priceCtrl.text) ?? 0) : 0,
                  });
                  if (context.mounted) {
                    Navigator.pop(context);
                    _fetchActivities();
                  }
                } catch (e) {
                  if (context.mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                  }
                }
              },
              child: Text(activity != null ? 'Update' : 'Create'),
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _toggleStatus(int id) async {
    try {
      await _api.post('/features/resort/activities/status/$id', {});
      _fetchActivities();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    final isNarrow = MediaQuery.of(context).size.width < 480;

    return Scaffold(
      floatingActionButton: isNarrow
          ? FloatingActionButton.extended(
              onPressed: () => _showActivityForm(),
              icon: const Icon(Icons.add),
              label: const Text('Add Activity'),
            )
          : null,
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                const Expanded(
                  child: Text(
                    'Resort Activities',
                    style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
                IconButton(
                  icon: const Icon(Icons.refresh),
                  tooltip: 'Refresh',
                  onPressed: () {
                    setState(() => _isLoading = true);
                    _fetchActivities();
                  },
                ),
                if (!isNarrow)
                  ElevatedButton.icon(
                    icon: const Icon(Icons.add),
                    label: const Text('Add Activity'),
                    onPressed: () => _showActivityForm(),
                  ),
              ],
            ),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: _activities.isEmpty
                    ? const Center(child: Text('No activities found.'))
                    : ListView.separated(
                        itemCount: _activities.length,
                        separatorBuilder: (_, __) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          final act = _activities[index];
                          final isActive = act['status'] == 1;
                          return ListTile(
                            leading: CircleAvatar(
                              backgroundColor: act['type'] == 'free' ? MistralColors.green.withOpacity(0.15) : MistralColors.orange.withOpacity(0.15),
                              child: Icon(
                                act['type'] == 'free' ? Icons.card_giftcard : Icons.attach_money,
                                color: act['type'] == 'free' ? MistralColors.green : MistralColors.orange,
                              ),
                            ),
                            title: Text(act['name'] ?? 'Activity'),
                            subtitle: Text(act['type'] == 'free' ? 'Free' : '₹${act['price'] ?? 0}/person'),
                            trailing: Switch(
                              value: isActive,
                              onChanged: (_) => _toggleStatus(act['id']),
                            ),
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
