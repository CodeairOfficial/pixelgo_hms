import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class ParkingSlotsScreen extends StatefulWidget {
  const ParkingSlotsScreen({super.key});

  @override
  State<ParkingSlotsScreen> createState() => _ParkingSlotsScreenState();
}

class _ParkingSlotsScreenState extends State<ParkingSlotsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _slots = [];
  List<dynamic> _zones = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/parking/slots');
      setState(() {
        _slots = res['slots']?['data'] ?? res['slots'] ?? [];
        _zones = res['zones'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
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
      appBar: AppBar(title: const Text('Parking Slots'), actions: [IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add))]),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _slots.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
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
                          icon: const Icon(Icons.delete, color: Colors.redAccent),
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
