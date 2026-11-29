import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class ParkingSlotsScreen extends StatefulWidget {
  const ParkingSlotsScreen({super.key});

  @override
  State<ParkingSlotsScreen> createState() => _ParkingSlotsScreenState();
}

class _ParkingSlotsScreenState extends State<ParkingSlotsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  bool _loadingMore = false;
  List<dynamic> _slots = [];
  List<dynamic> _zones = [];
  int _page = 1;
  bool _hasMore = true;
  String? _q;
  String? _zoneIdFilter;
  String? _status;
  String? _occupied;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch({bool refresh = false}) async {
    if (_loadingMore) return;
    if (refresh) {
      _page = 1;
      _hasMore = true;
    }
    if (!_hasMore) return;
    try {
      if (!refresh && !_loading) setState(() => _loadingMore = true);
      final params = <String>[];
      params.add('page=$_page');
      if (_q != null && _q!.trim().isNotEmpty) params.add('q=${Uri.encodeComponent(_q!.trim())}');
      if (_zoneIdFilter != null && _zoneIdFilter!.isNotEmpty) params.add('parking_zone_id=$_zoneIdFilter');
      if (_status != null && _status!.isNotEmpty) params.add('status=$_status');
      if (_occupied != null && _occupied!.isNotEmpty) params.add('is_occupied=$_occupied');
      final res = await _api.get('/parking/slots?${params.join("&")}');
      final next = res['slots']?['data'] ?? res['slots'] ?? [];
      setState(() {
        if (_page == 1) {
          _slots = next;
        } else {
          _slots.addAll(next);
        }
        _zones = res['zones'] ?? _zones;
        final lastPage = res['slots']?['last_page'];
        if (lastPage is int) {
          _hasMore = _page < lastPage;
        } else {
          _hasMore = next.isNotEmpty;
        }
        _page += 1;
        _loading = false;
        _loadingMore = false;
      });
    } catch (e) {
      setState(() {
        _loading = false;
        _loadingMore = false;
      });
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openFilters() async {
    final qCtrl = TextEditingController(text: _q ?? '');
    String? zoneId = _zoneIdFilter;
    String? status = _status;
    String? occupied = _occupied;

    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: const Text('Filters'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                TextField(controller: qCtrl, decoration: const InputDecoration(labelText: 'Slot number search')),
                const SizedBox(height: 12),
                DropdownButtonFormField<String?>(
                  value: zoneId,
                  decoration: const InputDecoration(labelText: 'Zone'),
                  items: [
                    const DropdownMenuItem(value: null, child: Text('All')),
                    ..._zones.map<DropdownMenuItem<String>>((z) => DropdownMenuItem(value: z['id'].toString(), child: Text(z['name'] ?? 'Zone'))),
                  ],
                  onChanged: (v) => setModal(() => zoneId = v),
                ),
                const SizedBox(height: 12),
                DropdownButtonFormField<String?>(
                  value: status,
                  decoration: const InputDecoration(labelText: 'Status'),
                  items: const [
                    DropdownMenuItem(value: null, child: Text('All')),
                    DropdownMenuItem(value: '1', child: Text('Active')),
                    DropdownMenuItem(value: '0', child: Text('Inactive')),
                  ],
                  onChanged: (v) => setModal(() => status = v),
                ),
                const SizedBox(height: 12),
                DropdownButtonFormField<String?>(
                  value: occupied,
                  decoration: const InputDecoration(labelText: 'Occupancy'),
                  items: const [
                    DropdownMenuItem(value: null, child: Text('All')),
                    DropdownMenuItem(value: '1', child: Text('Occupied')),
                    DropdownMenuItem(value: '0', child: Text('Free')),
                  ],
                  onChanged: (v) => setModal(() => occupied = v),
                ),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
            TextButton(
              onPressed: () {
                setState(() {
                  _q = qCtrl.text.trim().isEmpty ? null : qCtrl.text.trim();
                  _zoneIdFilter = zoneId;
                  _status = status;
                  _occupied = occupied;
                });
                Navigator.pop(c);
                _fetch(refresh: true);
              },
              child: const Text('Apply'),
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _openForm({Map<String, dynamic>? slot}) async {
    String? zoneId = (slot?['parking_zone_id'] ?? slot?['zone']?['id'])?.toString();
    final slotNumberCtrl = TextEditingController(text: slot?['slot_number']?.toString() ?? '');
    final vehicleTypeCtrl = TextEditingController(text: slot?['vehicle_type']?.toString() ?? '');
    bool active = (slot?['status'] ?? 1) == 1;
    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: Text(slot == null ? 'Add Slot' : 'Edit Slot'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              DropdownButtonFormField<String>(
                value: zoneId,
                items: _zones.map<DropdownMenuItem<String>>((z) => DropdownMenuItem(value: z['id'].toString(), child: Text(z['name'] ?? 'Zone'))).toList(),
                onChanged: (v) => setModal(() => zoneId = v),
                decoration: const InputDecoration(labelText: 'Zone'),
              ),
              const SizedBox(height: 8),
              TextField(controller: slotNumberCtrl, decoration: const InputDecoration(labelText: 'Slot Number')),
              const SizedBox(height: 8),
              TextField(controller: vehicleTypeCtrl, decoration: const InputDecoration(labelText: 'Vehicle Type')),
              SwitchListTile(
                contentPadding: EdgeInsets.zero,
                value: active,
                onChanged: (v) => setModal(() => active = v),
                title: const Text('Active'),
              ),
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                try {
                  final payload = {
                    'parking_zone_id': int.tryParse(zoneId ?? ''),
                    'slot_number': slotNumberCtrl.text.trim(),
                    'vehicle_type': vehicleTypeCtrl.text.trim(),
                    'status': active ? 1 : 0,
                  };
                  if (slot == null) {
                    await _api.post('/parking/slots/store', payload);
                  } else {
                    await _api.post('/parking/slots/update/${slot['id']}', payload);
                  }
                  if (mounted) Navigator.pop(c);
                  await _fetch();
                } catch (e) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
                }
              },
              child: const Text('Save'),
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _delete(int id) async {
    try {
      await _api.post('/parking/slots/delete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Parking Slots'),
        actions: [
          IconButton(onPressed: _openFilters, icon: const Icon(Icons.filter_list)),
          IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add)),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: () => _fetch(refresh: true),
              child: ListView.separated(
                itemCount: _slots.length + (_hasMore ? 1 : 0),
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  if (i >= _slots.length) {
                    return Padding(
                      padding: const EdgeInsets.all(16),
                      child: Center(
                        child: _loadingMore
                            ? const CircularProgressIndicator()
                            : OutlinedButton(
                                onPressed: () => _fetch(),
                                child: const Text('Load more'),
                              ),
                      ),
                    );
                  }
                  final s = _slots[i];
                  final status = (s['status'] ?? 1) == 1 ? 'Active' : 'Inactive';
                  final occupied = (s['is_occupied'] ?? 0) == 1 ? 'Occupied' : 'Free';
                  return ListTile(
                    title: Text('Slot ${s['slot_number'] ?? ''}'),
                    subtitle: Text('Zone: ${s['zone']?['name'] ?? ''} • ${s['vehicle_type'] ?? ''} • $status • $occupied'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(icon: const Icon(Icons.edit), onPressed: () => _openForm(slot: s)),
                        IconButton(
                          icon: const Icon(Icons.delete, color: MistralColors.red),
                          onPressed: () async {
                            final ok = await showDialog<bool>(
                              context: context,
                              builder: (c) => AlertDialog(
                                title: const Text('Delete Slot'),
                                content: const Text('Are you sure?'),
                                actions: [
                                  TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                                  ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Delete')),
                                ],
                              ),
                            );
                            if (ok == true) _delete(s['id']);
                          },
                        ),
                      ],
                    ),
                  );
                },
              ),
            ),
    );
  }
}
