import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class ParkingZonesScreen extends StatefulWidget {
  const ParkingZonesScreen({super.key});

  @override
  State<ParkingZonesScreen> createState() => _ParkingZonesScreenState();
}

class _ParkingZonesScreenState extends State<ParkingZonesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  bool _loadingMore = false;
  List<dynamic> _zones = [];
  int _page = 1;
  bool _hasMore = true;
  String? _q;
  String? _status;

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
      if (_status != null && _status!.isNotEmpty) params.add('status=$_status');
      final res = await _api.get('/parking/zones?${params.join("&")}');
      final next = res['zones']?['data'] ?? res['zones'] ?? [];
      setState(() {
        if (_page == 1) {
          _zones = next;
        } else {
          _zones.addAll(next);
        }
        final lastPage = res['zones']?['last_page'];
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
    String? status = _status;
    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: const Text('Filters'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(controller: qCtrl, decoration: const InputDecoration(labelText: 'Search')),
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
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
            TextButton(
              onPressed: () {
                setState(() {
                  _q = qCtrl.text.trim().isEmpty ? null : qCtrl.text.trim();
                  _status = status;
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

  Future<void> _openForm({Map<String, dynamic>? zone}) async {
    final nameCtrl = TextEditingController(text: zone?['name']?.toString() ?? '');
    final descCtrl = TextEditingController(text: zone?['description']?.toString() ?? '');
    bool active = (zone?['status'] ?? 1) == 1;
    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: Text(zone == null ? 'Add Zone' : 'Edit Zone'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Name')),
              const SizedBox(height: 8),
              TextField(controller: descCtrl, decoration: const InputDecoration(labelText: 'Description (optional)')),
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
                    'name': nameCtrl.text.trim(),
                    'description': descCtrl.text.trim().isEmpty ? null : descCtrl.text.trim(),
                    'status': active ? 1 : 0,
                  };
                  if (zone == null) {
                    await _api.post('/parking/zones/store', payload);
                  } else {
                    await _api.post('/parking/zones/update/${zone['id']}', payload);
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
      await _api.post('/parking/zones/delete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Parking Zones'),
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
                itemCount: _zones.length + (_hasMore ? 1 : 0),
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  if (i >= _zones.length) {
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
                  final z = _zones[i];
                  final status = (z['status'] ?? 1) == 1 ? 'Active' : 'Inactive';
                  return ListTile(
                    title: Text(z['name'] ?? ''),
                    subtitle: Text(status),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(icon: const Icon(Icons.edit), onPressed: () => _openForm(zone: z)),
                        IconButton(
                          icon: const Icon(Icons.delete, color: MistralColors.red),
                          onPressed: () async {
                            final ok = await showDialog<bool>(
                              context: context,
                              builder: (c) => AlertDialog(
                                title: const Text('Delete Zone'),
                                content: const Text('Are you sure?'),
                                actions: [
                                  TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                                  ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Delete')),
                                ],
                              ),
                            );
                            if (ok == true) _delete(z['id']);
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
