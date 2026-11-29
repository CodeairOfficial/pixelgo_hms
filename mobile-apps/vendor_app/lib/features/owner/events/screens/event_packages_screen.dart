import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class EventPackagesScreen extends StatefulWidget {
  const EventPackagesScreen({super.key});

  @override
  State<EventPackagesScreen> createState() => _EventPackagesScreenState();
}

class _EventPackagesScreenState extends State<EventPackagesScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _packages = [];
  List<dynamic> _venues = [];

  @override
  void initState() {
    super.initState();
    _bootstrap();
  }

  Future<void> _bootstrap() async {
    await Future.wait([_fetchPackages(), _fetchVenues()]);
  }

  Future<void> _fetchPackages() async {
    try {
      final response = await _api.get('/features/events/packages/');
      if (!mounted) return;
      setState(() {
        final raw = response['packages'];
        if (raw is Map && raw['data'] is List) {
          _packages = List<dynamic>.from(raw['data']);
        } else if (raw is List) {
          _packages = raw;
        } else {
          _packages = [];
        }
        _isLoading = false;
      });
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _fetchVenues() async {
    try {
      final response = await _api.get('/features/events/venues/');
      if (!mounted) return;
      final raw = response['venues'];
      List<dynamic> list;
      if (raw is Map && raw['data'] is List) {
        list = List<dynamic>.from(raw['data']);
      } else if (raw is List) {
        list = raw;
      } else {
        list = [];
      }
      setState(() {
        _venues = list.where((v) => v['status'] == 1).toList();
      });
    } catch (_) {
      // non-fatal
    }
  }

  Future<void> _delete(int id) async {
    final confirm = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Delete package?'),
        content: const Text('This cannot be undone.'),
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
    if (confirm != true) return;
    try {
      await _api.post('/features/events/packages/destroy/$id', {});
      _fetchPackages();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Delete failed: $e')));
      }
    }
  }

  void _showPackageForm({dynamic package}) {
    if (_venues.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Add an active venue first — packages require a venue.')),
      );
      return;
    }
    final nameCtrl = TextEditingController(text: package?['name']?.toString() ?? '');
    final priceCtrl = TextEditingController(text: package?['price']?.toString() ?? '');
    final durationCtrl = TextEditingController(text: package?['duration_hours']?.toString() ?? '');
    final descCtrl = TextEditingController(text: package?['description']?.toString() ?? '');
    int venueId = (package?['venue_id'] is int)
        ? package!['venue_id'] as int
        : int.tryParse(package?['venue_id']?.toString() ?? '') ?? (_venues.first['id'] as int);
    bool includesCatering = package?['includes_catering'] == 1;
    bool includesDecoration = package?['includes_decoration'] == 1;
    bool isActive = package == null ? true : package['status'] == 1;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setSheetState) => Padding(
          padding: EdgeInsets.only(
            left: 16,
            right: 16,
            top: 16,
            bottom: 16 + MediaQuery.of(ctx).viewInsets.bottom,
          ),
          child: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  package == null ? 'Add Package' : 'Edit Package',
                  style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 12),
                DropdownButtonFormField<int>(
                  initialValue: venueId,
                  decoration: const InputDecoration(
                    labelText: 'Venue *',
                    border: OutlineInputBorder(),
                  ),
                  items: _venues
                      .map<DropdownMenuItem<int>>((v) => DropdownMenuItem<int>(
                            value: v['id'] as int,
                            child: Text(
                              v['name']?.toString() ?? 'Venue',
                              overflow: TextOverflow.ellipsis,
                            ),
                          ))
                      .toList(),
                  onChanged: (v) => setSheetState(() => venueId = v ?? venueId),
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: nameCtrl,
                  decoration: const InputDecoration(
                    labelText: 'Package name *',
                    border: OutlineInputBorder(),
                  ),
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: TextField(
                        controller: priceCtrl,
                        keyboardType: TextInputType.number,
                        decoration: const InputDecoration(
                          labelText: 'Price (₹) *',
                          border: OutlineInputBorder(),
                        ),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: TextField(
                        controller: durationCtrl,
                        keyboardType: TextInputType.number,
                        decoration: const InputDecoration(
                          labelText: 'Duration (hrs)',
                          border: OutlineInputBorder(),
                        ),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: descCtrl,
                  maxLines: 2,
                  decoration: const InputDecoration(
                    labelText: 'Description',
                    border: OutlineInputBorder(),
                  ),
                ),
                const SizedBox(height: 8),
                SwitchListTile(
                  contentPadding: EdgeInsets.zero,
                  title: const Text('Includes catering'),
                  value: includesCatering,
                  onChanged: (v) => setSheetState(() => includesCatering = v),
                ),
                SwitchListTile(
                  contentPadding: EdgeInsets.zero,
                  title: const Text('Includes decoration'),
                  value: includesDecoration,
                  onChanged: (v) => setSheetState(() => includesDecoration = v),
                ),
                SwitchListTile(
                  contentPadding: EdgeInsets.zero,
                  title: const Text('Active'),
                  value: isActive,
                  onChanged: (v) => setSheetState(() => isActive = v),
                ),
                const SizedBox(height: 16),
                Row(
                  children: [
                    Expanded(
                      child: TextButton(
                        onPressed: () => Navigator.pop(ctx),
                        child: const Text('Cancel'),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: ElevatedButton(
                        onPressed: () async {
                          final price = double.tryParse(priceCtrl.text) ?? -1;
                          if (nameCtrl.text.trim().isEmpty || price < 0) {
                            ScaffoldMessenger.of(ctx).showSnackBar(
                              const SnackBar(content: Text('Name and a non-negative price are required.')),
                            );
                            return;
                          }
                          final body = <String, dynamic>{
                            'venue_id': venueId,
                            'name': nameCtrl.text.trim(),
                            'price': price,
                            if (durationCtrl.text.trim().isNotEmpty)
                              'duration_hours': int.tryParse(durationCtrl.text) ?? 0,
                            'description': descCtrl.text.trim(),
                            // Backend uses $request->has('includes_catering') so send the key only when truthy.
                            if (includesCatering) 'includes_catering': 1,
                            if (includesDecoration) 'includes_decoration': 1,
                            'status': isActive ? 1 : 0,
                          };
                          try {
                            final endpoint = package == null
                                ? '/features/events/packages/store'
                                : '/features/events/packages/update/${package['id']}';
                            await _api.post(endpoint, body);
                            if (!ctx.mounted) return;
                            Navigator.pop(ctx);
                            _fetchPackages();
                          } catch (e) {
                            if (!ctx.mounted) return;
                            ScaffoldMessenger.of(ctx).showSnackBar(
                              SnackBar(content: Text('Error: $e')),
                            );
                          }
                        },
                        child: Text(package == null ? 'Create' : 'Update'),
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  String _venueName(dynamic id) {
    final match = _venues.firstWhere(
      (v) => v['id'] == id,
      orElse: () => null,
    );
    return match?['name']?.toString() ?? '—';
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    final isNarrow = MediaQuery.of(context).size.width < 480;

    return Scaffold(
      floatingActionButton: isNarrow
          ? FloatingActionButton.extended(
              onPressed: () => _showPackageForm(),
              icon: const Icon(Icons.add),
              label: const Text('Add Package'),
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
                    'Manage Packages',
                    style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
                IconButton(
                  icon: const Icon(Icons.refresh),
                  tooltip: 'Refresh',
                  onPressed: () {
                    setState(() => _isLoading = true);
                    _bootstrap();
                  },
                ),
                if (!isNarrow)
                  ElevatedButton.icon(
                    icon: const Icon(Icons.add),
                    label: const Text('Add Package'),
                    onPressed: () => _showPackageForm(),
                  ),
              ],
            ),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: _packages.isEmpty
                    ? const Center(child: Text('No packages yet. Add your first one.'))
                    : ListView.separated(
                        itemCount: _packages.length,
                        separatorBuilder: (_, _) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          final p = _packages[index];
                          final active = p['status'] == 1;
                          final venueName =
                              p['venue']?['name']?.toString() ?? _venueName(p['venue_id']);
                          final inclusions = <String>[];
                          if (p['includes_catering'] == 1) inclusions.add('Catering');
                          if (p['includes_decoration'] == 1) inclusions.add('Decor');
                          return ListTile(
                            leading: CircleAvatar(
                              backgroundColor:
                                  active ? MistralColors.green.withValues(alpha: 0.12) : MistralColors.red.withValues(alpha: 0.12),
                              child: Icon(
                                Icons.inventory_2,
                                color: active ? MistralColors.green : MistralColors.red,
                              ),
                            ),
                            title: Text(p['name']?.toString() ?? 'Unnamed package'),
                            subtitle: Text(
                              '$venueName • ₹${p['price'] ?? 0}'
                              '${p['duration_hours'] != null ? ' • ${p['duration_hours']}h' : ''}'
                              '${inclusions.isNotEmpty ? ' • ${inclusions.join(", ")}' : ''}',
                            ),
                            trailing: Row(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                IconButton(
                                  icon: const Icon(Icons.edit, color: MistralColors.blue),
                                  onPressed: () => _showPackageForm(package: p),
                                ),
                                IconButton(
                                  icon: const Icon(Icons.delete_outline, color: MistralColors.red),
                                  onPressed: () => _delete(p['id'] as int),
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
