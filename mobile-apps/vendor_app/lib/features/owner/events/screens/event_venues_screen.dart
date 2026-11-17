import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class EventVenuesScreen extends StatefulWidget {
  const EventVenuesScreen({super.key});

  @override
  State<EventVenuesScreen> createState() => _EventVenuesScreenState();
}

class _EventVenuesScreenState extends State<EventVenuesScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _venues = [];

  @override
  void initState() {
    super.initState();
    _fetchVenues();
  }

  Future<void> _fetchVenues() async {
    try {
      final response = await _api.get('/features/events/venues/');
      if (mounted) {
        setState(() {
          // Backend returns {venues: {paginated... data: [...]}} via root controller.
          final raw = response['venues'];
          if (raw is Map && raw['data'] is List) {
            _venues = List<dynamic>.from(raw['data']);
          } else if (raw is List) {
            _venues = raw;
          } else {
            _venues = [];
          }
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

  Future<void> _delete(int id) async {
    final confirm = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Delete venue?'),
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
      await _api.post('/features/events/venues/destroy/$id', {});
      _fetchVenues();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Delete failed: $e')));
      }
    }
  }

  void _showVenueForm({dynamic venue}) {
    final nameCtrl = TextEditingController(text: venue?['name']?.toString() ?? '');
    final capacityCtrl = TextEditingController(text: venue?['capacity']?.toString() ?? '');
    final hourlyCtrl = TextEditingController(text: venue?['hourly_rate']?.toString() ?? '0');
    final dailyCtrl = TextEditingController(text: venue?['daily_rate']?.toString() ?? '0');
    final descCtrl = TextEditingController(text: venue?['description']?.toString() ?? '');
    String type = (venue?['type']?.toString().isNotEmpty == true) ? venue!['type'].toString() : 'banquet';
    bool isActive = venue == null ? true : venue['status'] == 1;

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
                  venue == null ? 'Add Venue' : 'Edit Venue',
                  style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: nameCtrl,
                  decoration: const InputDecoration(
                    labelText: 'Venue name *',
                    border: OutlineInputBorder(),
                  ),
                ),
                const SizedBox(height: 12),
                DropdownButtonFormField<String>(
                  initialValue: type,
                  decoration: const InputDecoration(
                    labelText: 'Type *',
                    border: OutlineInputBorder(),
                  ),
                  items: const [
                    DropdownMenuItem(value: 'banquet', child: Text('Banquet Hall')),
                    DropdownMenuItem(value: 'lawn', child: Text('Lawn / Garden')),
                    DropdownMenuItem(value: 'meeting_room', child: Text('Meeting Room')),
                  ],
                  onChanged: (v) => setSheetState(() => type = v ?? 'banquet'),
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: capacityCtrl,
                  keyboardType: TextInputType.number,
                  decoration: const InputDecoration(
                    labelText: 'Capacity (guests) *',
                    border: OutlineInputBorder(),
                  ),
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: TextField(
                        controller: hourlyCtrl,
                        keyboardType: TextInputType.number,
                        decoration: const InputDecoration(
                          labelText: 'Hourly rate (₹)',
                          border: OutlineInputBorder(),
                        ),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: TextField(
                        controller: dailyCtrl,
                        keyboardType: TextInputType.number,
                        decoration: const InputDecoration(
                          labelText: 'Daily rate (₹)',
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
                          final capacity = int.tryParse(capacityCtrl.text) ?? 0;
                          if (nameCtrl.text.trim().isEmpty || capacity < 1) {
                            ScaffoldMessenger.of(ctx).showSnackBar(
                              const SnackBar(content: Text('Name and a capacity ≥ 1 are required.')),
                            );
                            return;
                          }
                          final body = <String, dynamic>{
                            'name': nameCtrl.text.trim(),
                            'type': type,
                            'capacity': capacity,
                            'hourly_rate': double.tryParse(hourlyCtrl.text) ?? 0,
                            'daily_rate': double.tryParse(dailyCtrl.text) ?? 0,
                            'description': descCtrl.text.trim(),
                            'status': isActive ? 1 : 0,
                          };
                          try {
                            final endpoint = venue == null
                                ? '/features/events/venues/store'
                                : '/features/events/venues/update/${venue['id']}';
                            await _api.post(endpoint, body);
                            if (!ctx.mounted) return;
                            Navigator.pop(ctx);
                            _fetchVenues();
                          } catch (e) {
                            if (!ctx.mounted) return;
                            ScaffoldMessenger.of(ctx).showSnackBar(
                              SnackBar(content: Text('Error: $e')),
                            );
                          }
                        },
                        child: Text(venue == null ? 'Create' : 'Update'),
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

  String _typeLabel(String? t) {
    switch (t) {
      case 'banquet':
        return 'Banquet Hall';
      case 'lawn':
        return 'Lawn / Garden';
      case 'meeting_room':
        return 'Meeting Room';
      default:
        return t ?? '—';
    }
  }

  IconData _typeIcon(String? t) {
    switch (t) {
      case 'banquet':
        return Icons.celebration;
      case 'lawn':
        return Icons.park;
      case 'meeting_room':
        return Icons.meeting_room;
      default:
        return Icons.location_on;
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    final isNarrow = MediaQuery.of(context).size.width < 480;

    return Scaffold(
      floatingActionButton: isNarrow
          ? FloatingActionButton.extended(
              onPressed: () => _showVenueForm(),
              icon: const Icon(Icons.add),
              label: const Text('Add Venue'),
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
                    'Manage Venues',
                    style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
                IconButton(
                  icon: const Icon(Icons.refresh),
                  tooltip: 'Refresh',
                  onPressed: () {
                    setState(() => _isLoading = true);
                    _fetchVenues();
                  },
                ),
                if (!isNarrow)
                  ElevatedButton.icon(
                    icon: const Icon(Icons.add),
                    label: const Text('Add Venue'),
                    onPressed: () => _showVenueForm(),
                  ),
              ],
            ),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: _venues.isEmpty
                    ? const Center(child: Text('No venues yet. Add your first one.'))
                    : ListView.separated(
                        itemCount: _venues.length,
                        separatorBuilder: (_, _) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          final v = _venues[index];
                          final active = v['status'] == 1;
                          return ListTile(
                            leading: CircleAvatar(
                              backgroundColor:
                                  active ? MistralColors.green.withValues(alpha: 0.12) : MistralColors.red.withValues(alpha: 0.12),
                              child: Icon(
                                _typeIcon(v['type']?.toString()),
                                color: active ? MistralColors.green : MistralColors.red,
                              ),
                            ),
                            title: Text(v['name']?.toString() ?? 'Unnamed venue'),
                            subtitle: Text(
                              '${_typeLabel(v['type']?.toString())} • Cap: ${v['capacity'] ?? '—'} • '
                              'Hourly ₹${v['hourly_rate'] ?? 0} • Daily ₹${v['daily_rate'] ?? 0}',
                            ),
                            trailing: Row(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                IconButton(
                                  icon: const Icon(Icons.edit, color: MistralColors.blue),
                                  onPressed: () => _showVenueForm(venue: v),
                                ),
                                IconButton(
                                  icon: const Icon(Icons.delete_outline, color: MistralColors.red),
                                  onPressed: () => _delete(v['id'] as int),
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
