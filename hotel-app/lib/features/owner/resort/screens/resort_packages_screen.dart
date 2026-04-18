import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class ResortPackagesScreen extends StatefulWidget {
  const ResortPackagesScreen({super.key});

  @override
  State<ResortPackagesScreen> createState() => _ResortPackagesScreenState();
}

class _ResortPackagesScreenState extends State<ResortPackagesScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _packages = [];

  @override
  void initState() {
    super.initState();
    _fetchPackages();
  }

  Future<void> _fetchPackages() async {
    try {
      final response = await _api.get('/features/resort/packages');
      if (mounted) {
        setState(() {
          _packages = response['packages'] ?? [];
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

  void _showPackageForm({dynamic package}) {
    final nameCtrl = TextEditingController(text: package?['name'] ?? '');
    final priceCtrl = TextEditingController(text: package?['price']?.toString() ?? '');
    final durationCtrl = TextEditingController(text: package?['duration'] ?? '');
    String type = package?['type'] ?? 'day_outing';

    showDialog(
      context: context,
      builder: (context) => StatefulBuilder(
        builder: (context, setDialogState) => AlertDialog(
          title: Text(package != null ? 'Edit Package' : 'Add Package'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                TextField(
                  controller: nameCtrl,
                  decoration: const InputDecoration(labelText: 'Name', border: OutlineInputBorder()),
                ),
                const SizedBox(height: 12),
                DropdownButtonFormField<String>(
                  value: type,
                  decoration: const InputDecoration(labelText: 'Type', border: OutlineInputBorder()),
                  items: const [
                    DropdownMenuItem(value: 'day_outing', child: Text('Day Outing')),
                    DropdownMenuItem(value: 'overnight', child: Text('Overnight Stay')),
                  ],
                  onChanged: (v) => setDialogState(() => type = v!),
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: priceCtrl,
                  decoration: const InputDecoration(labelText: 'Price per Adult', border: OutlineInputBorder()),
                  keyboardType: TextInputType.number,
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: durationCtrl,
                  decoration: const InputDecoration(labelText: 'Duration (e.g., 8 hours)', border: OutlineInputBorder()),
                ),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                try {
                  final data = {
                    'name': nameCtrl.text,
                    'type': type,
                    'price': double.tryParse(priceCtrl.text) ?? 0,
                    'duration': durationCtrl.text,
                  };
                  if (package != null) {
                    await _api.post('/features/resort/packages/update/${package['id']}', data);
                  } else {
                    await _api.post('/features/resort/packages/store', data);
                  }
                  if (context.mounted) {
                    Navigator.pop(context);
                    _fetchPackages();
                  }
                } catch (e) {
                  if (context.mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                  }
                }
              },
              child: Text(package != null ? 'Update' : 'Create'),
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _toggleStatus(int id) async {
    try {
      await _api.post('/features/resort/packages/status/$id', {});
      _fetchPackages();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('Resort Packages', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                Row(
                  children: [
                    IconButton(icon: const Icon(Icons.refresh), onPressed: () {
                      setState(() => _isLoading = true);
                      _fetchPackages();
                    }),
                    ElevatedButton.icon(
                      icon: const Icon(Icons.add),
                      label: const Text('Add Package'),
                      onPressed: () => _showPackageForm(),
                    ),
                  ],
                ),
              ],
            ),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: _packages.isEmpty
                    ? const Center(child: Text('No packages found.'))
                    : ListView.separated(
                        itemCount: _packages.length,
                        separatorBuilder: (_, __) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          final pkg = _packages[index];
                          final isActive = pkg['status'] == 1;
                          return ListTile(
                            leading: CircleAvatar(
                              backgroundColor: pkg['type'] == 'overnight' ? Colors.indigo.withOpacity(0.15) : Colors.amber.withOpacity(0.15),
                              child: Icon(
                                pkg['type'] == 'overnight' ? Icons.nights_stay : Icons.wb_sunny,
                                color: pkg['type'] == 'overnight' ? Colors.indigo : Colors.amber.shade700,
                              ),
                            ),
                            title: Text(pkg['name'] ?? 'Package'),
                            subtitle: Text('${pkg['type'] == 'overnight' ? 'Overnight' : 'Day Outing'} • ₹${pkg['price'] ?? 0}/adult'),
                            trailing: Row(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                Switch(
                                  value: isActive,
                                  onChanged: (_) => _toggleStatus(pkg['id']),
                                ),
                                IconButton(
                                  icon: const Icon(Icons.edit, size: 20),
                                  onPressed: () => _showPackageForm(package: pkg),
                                ),
                              ],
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
