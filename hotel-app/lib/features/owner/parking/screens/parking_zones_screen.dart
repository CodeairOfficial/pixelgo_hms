import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class ParkingZonesScreen extends StatefulWidget {
  const ParkingZonesScreen({super.key});

  @override
  State<ParkingZonesScreen> createState() => _ParkingZonesScreenState();
}

class _ParkingZonesScreenState extends State<ParkingZonesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _zones = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/parking/zones');
      setState(() {
        _zones = res['zones']?['data'] ?? res['zones'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm({Map<String, dynamic>? zone}) async {
    final nameCtrl = TextEditingController(text: zone?['name']?.toString() ?? '');
    await showDialog(
      context: context,
      builder: (c) => AlertDialog(
        title: Text(zone == null ? 'Add Zone' : 'Edit Zone'),
        content: TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Name')),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              try {
                if (zone == null) {
                  await _api.post('/parking/zones/store', {'name': nameCtrl.text.trim()});
                } else {
                  await _api.post('/parking/zones/update/${zone['id']}', {'name': nameCtrl.text.trim()});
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
      appBar: AppBar(title: const Text('Parking Zones'), actions: [IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add))]),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _zones.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final z = _zones[i];
                  return ListTile(
                    title: Text(z['name'] ?? ''),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(icon: const Icon(Icons.edit), onPressed: () => _openForm(zone: z)),
                        IconButton(
                          icon: const Icon(Icons.delete, color: Colors.redAccent),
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
