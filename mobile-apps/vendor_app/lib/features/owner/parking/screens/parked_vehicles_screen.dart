import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class ParkedVehiclesScreen extends StatefulWidget {
  const ParkedVehiclesScreen({super.key});

  @override
  State<ParkedVehiclesScreen> createState() => _ParkedVehiclesScreenState();
}

class _ParkedVehiclesScreenState extends State<ParkedVehiclesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  bool _loadingMore = false;
  List<dynamic> _vehicles = [];
  List<dynamic> _slots = [];
  int _page = 1;
  bool _hasMore = true;
  String? _vehicleNumber;
  String? _zoneId;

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
      if (_vehicleNumber != null && _vehicleNumber!.trim().isNotEmpty) params.add('vehicle_number=${Uri.encodeComponent(_vehicleNumber!.trim())}');
      if (_zoneId != null && _zoneId!.isNotEmpty) params.add('parking_zone_id=$_zoneId');
      final res = await _api.get('/parking/vehicles?${params.join("&")}');
      final next = res['vehicles']?['data'] ?? res['vehicles'] ?? [];
      setState(() {
        if (_page == 1) {
          _vehicles = next;
        } else {
          _vehicles.addAll(next);
        }
        _slots = res['slots'] ?? _slots;
        final lastPage = res['vehicles']?['last_page'];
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

  List<dynamic> _zonesFromSlots() {
    final map = <String, dynamic>{};
    for (final s in _slots) {
      final z = s['zone'];
      if (z is Map && z['id'] != null) {
        map[z['id'].toString()] = z;
      }
    }
    return map.values.toList();
  }

  Future<void> _openFilters() async {
    final vCtrl = TextEditingController(text: _vehicleNumber ?? '');
    String? zoneId = _zoneId;
    final zones = _zonesFromSlots();
    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: const Text('Filters'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(controller: vCtrl, decoration: const InputDecoration(labelText: 'Vehicle number')),
              const SizedBox(height: 12),
              DropdownButtonFormField<String?>(
                value: zoneId,
                decoration: const InputDecoration(labelText: 'Zone'),
                items: [
                  const DropdownMenuItem(value: null, child: Text('All')),
                  ...zones.map<DropdownMenuItem<String>>((z) => DropdownMenuItem(value: z['id'].toString(), child: Text(z['name'] ?? 'Zone'))),
                ],
                onChanged: (v) => setModal(() => zoneId = v),
              ),
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
            TextButton(
              onPressed: () {
                setState(() {
                  _vehicleNumber = vCtrl.text.trim().isEmpty ? null : vCtrl.text.trim();
                  _zoneId = zoneId;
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

  Future<void> _entry() async {
    String? slotId;
    final vehicleNoCtrl = TextEditingController();
    final driverNameCtrl = TextEditingController();
    final driverMobileCtrl = TextEditingController();
    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: const Text('Vehicle Entry'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(controller: vehicleNoCtrl, decoration: const InputDecoration(labelText: 'Vehicle Number')),
              const SizedBox(height: 8),
              TextField(controller: driverNameCtrl, decoration: const InputDecoration(labelText: 'Driver Name (optional)')),
              const SizedBox(height: 8),
              TextField(controller: driverMobileCtrl, decoration: const InputDecoration(labelText: 'Driver Mobile (optional)')),
              const SizedBox(height: 8),
              DropdownButtonFormField<String>(
                value: slotId,
                items: _slots
                    .map<DropdownMenuItem<String>>(
                      (s) => DropdownMenuItem(
                        value: s['id'].toString(),
                        child: Text('Slot ${s['slot_number']} (${s['zone']?['name'] ?? 'Zone'})'),
                      ),
                    )
                    .toList(),
                onChanged: (v) => setModal(() => slotId = v),
                decoration: const InputDecoration(labelText: 'Slot'),
              ),
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                try {
                  await _api.post('/parking/vehicles/entry', {
                    'parking_slot_id': int.tryParse(slotId ?? ''),
                    'vehicle_number': vehicleNoCtrl.text.trim(),
                    'driver_name': driverNameCtrl.text.trim().isEmpty ? null : driverNameCtrl.text.trim(),
                    'driver_mobile': driverMobileCtrl.text.trim().isEmpty ? null : driverMobileCtrl.text.trim(),
                  });
                  if (mounted) Navigator.pop(c);
                  await _fetch();
                } catch (e) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
                }
              },
              child: const Text('Enter'),
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _exit(int id) async {
    final feeCtrl = TextEditingController(text: '0');
    final v = _vehicles.firstWhere((e) => e['id'] == id, orElse: () => null);
    final entryAt = v != null ? (v['entry_time'] ?? v['created_at']) : null;
    String duration = '';
    if (entryAt != null) {
      final dt = DateTime.tryParse(entryAt.toString());
      if (dt != null) {
        final diff = DateTime.now().difference(dt);
        duration = '${diff.inHours}h ${(diff.inMinutes % 60)}m';
      }
    }
    final ok = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        title: const Text('Vehicle Exit'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            if (duration.isNotEmpty) Align(alignment: Alignment.centerLeft, child: Text('Duration: $duration')),
            TextField(
              controller: feeCtrl,
              keyboardType: TextInputType.number,
              decoration: const InputDecoration(labelText: 'Fee'),
            ),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
          ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Exit')),
        ],
      ),
    );
    if (ok != true) return;

    try {
      await _api.post('/parking/vehicles/exit/$id', {'fee': double.tryParse(feeCtrl.text.trim()) ?? 0});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Parked Vehicles'),
        actions: [
          IconButton(onPressed: _openFilters, icon: const Icon(Icons.filter_list)),
          IconButton(onPressed: _entry, icon: const Icon(Icons.directions_car)),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: () => _fetch(refresh: true),
              child: ListView.separated(
                itemCount: _vehicles.length + (_hasMore ? 1 : 0),
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  if (i >= _vehicles.length) {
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
                  final v = _vehicles[i];
                  final plate = v['vehicle_number'] ?? 'Vehicle';
                  final slot = v['slot']?['slot_number'] ?? 'Slot';
                  final inAt = v['entry_time'] ?? v['created_at'] ?? '';
                  final id = v['id'];
                  return ListTile(
                    leading: const CircleAvatar(child: Icon(Icons.local_parking)),
                    title: Text('$plate • $slot'),
                    subtitle: Text('In: $inAt'),
                    trailing: IconButton(icon: const Icon(Icons.exit_to_app), onPressed: () => _exit(id)),
                  );
                },
              ),
            ),
    );
  }
}
