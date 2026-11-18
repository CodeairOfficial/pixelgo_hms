import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class ParkingHistoryScreen extends StatefulWidget {
  const ParkingHistoryScreen({super.key});

  @override
  State<ParkingHistoryScreen> createState() => _ParkingHistoryScreenState();
}

class _ParkingHistoryScreenState extends State<ParkingHistoryScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  bool _loadingMore = false;
  List<dynamic> _items = [];
  int _page = 1;
  bool _hasMore = true;
  String? _vehicleNumber;
  String? _zoneId;
  String? _from;
  String? _to;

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
      if (_from != null && _from!.isNotEmpty) params.add('from=${Uri.encodeComponent(_from!)}');
      if (_to != null && _to!.isNotEmpty) params.add('to=${Uri.encodeComponent(_to!)}');
      final res = await _api.get('/parking/history?${params.join("&")}');
      final next = res['vehicles']?['data'] ?? res['vehicles'] ?? [];
      setState(() {
        if (_page == 1) {
          _items = next;
        } else {
          _items.addAll(next);
        }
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

  List<dynamic> _zonesFromItems() {
    final map = <String, dynamic>{};
    for (final it in _items) {
      final z = it['slot']?['zone'];
      if (z is Map && z['id'] != null) {
        map[z['id'].toString()] = z;
      }
    }
    return map.values.toList();
  }

  Future<void> _openFilters() async {
    final vCtrl = TextEditingController(text: _vehicleNumber ?? '');
    final fromCtrl = TextEditingController(text: _from ?? '');
    final toCtrl = TextEditingController(text: _to ?? '');
    String? zoneId = _zoneId;
    final zones = _zonesFromItems();

    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: const Text('Filters'),
          content: SingleChildScrollView(
            child: Column(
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
                const SizedBox(height: 12),
                TextField(controller: fromCtrl, decoration: const InputDecoration(labelText: 'From (YYYY-MM-DD)')),
                const SizedBox(height: 12),
                TextField(controller: toCtrl, decoration: const InputDecoration(labelText: 'To (YYYY-MM-DD)')),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
            TextButton(
              onPressed: () {
                setState(() {
                  _vehicleNumber = vCtrl.text.trim().isEmpty ? null : vCtrl.text.trim();
                  _zoneId = zoneId;
                  _from = fromCtrl.text.trim().isEmpty ? null : fromCtrl.text.trim();
                  _to = toCtrl.text.trim().isEmpty ? null : toCtrl.text.trim();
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

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Parking History'),
        actions: [IconButton(onPressed: _openFilters, icon: const Icon(Icons.filter_list))],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: () => _fetch(refresh: true),
              child: ListView.separated(
                itemCount: _items.length + (_hasMore ? 1 : 0),
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  if (i >= _items.length) {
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
                  final h = _items[i];
                  final plate = h['vehicle_number'] ?? 'Vehicle';
                  final slot = h['slot']?['slot_number'] ?? '';
                  return ListTile(
                    leading: const CircleAvatar(child: Icon(Icons.history)),
                    title: Text('$plate • $slot'),
                    subtitle: Text('In: ${h['entry_time'] ?? ''}\nOut: ${h['exit_time'] ?? ''}\nFee: ${h['fee'] ?? 0}'),
                  );
                },
              ),
            ),
    );
  }
}
