import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class ParkedVehiclesScreen extends StatefulWidget {
  const ParkedVehiclesScreen({super.key});

  @override
  State<ParkedVehiclesScreen> createState() => _ParkedVehiclesScreenState();
}

class _ParkedVehiclesScreenState extends State<ParkedVehiclesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _vehicles = [];
  List<dynamic> _slots = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/parking/vehicles');
      setState(() {
        _vehicles = res['vehicles']?['data'] ?? res['vehicles'] ?? [];
        _slots = res['slots'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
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
    final ok = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        title: const Text('Vehicle Exit'),
        content: TextField(
          controller: feeCtrl,
          keyboardType: TextInputType.number,
          decoration: const InputDecoration(labelText: 'Fee'),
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
      appBar: AppBar(title: const Text('Parked Vehicles'), actions: [IconButton(onPressed: _entry, icon: const Icon(Icons.directions_car))]),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _vehicles.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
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
