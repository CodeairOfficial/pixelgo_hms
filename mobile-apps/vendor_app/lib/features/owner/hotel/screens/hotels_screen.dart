import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class HotelsScreen extends StatefulWidget {
  const HotelsScreen({super.key});

  @override
  State<HotelsScreen> createState() => _HotelsScreenState();
}

class _HotelsScreenState extends State<HotelsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _hotels = [];
  Map<String, dynamic> _settingsByHotel = {};

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final data = await _api.get('/hotels');
      setState(() {
        _hotels = data['hotels'] ?? [];
        final settings = data['hotelSettings'];
        _settingsByHotel = (settings is Map) ? Map<String, dynamic>.from(settings) : {};
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _toggleActive(int id) async {
    try {
      await _api.post('/hotels/$id/toggle-active', {});
      await _fetch();
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Status updated')));
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _setDefault(int id) async {
    try {
      await _api.post('/hotels/$id/set-default', {});
      await _fetch();
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Default hotel updated')));
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _deleteHotel(int id) async {
    try {
      await _api.delete('/hotels/$id');
      await _fetch();
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Hotel deleted')));
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<Map<String, dynamic>?> _fetchEdit(int id) async {
    try {
      final data = await _api.get('/hotels/$id/edit');
      return data;
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      return null;
    }
  }

  Future<void> _openForm({Map<String, dynamic>? hotel}) async {
    final isEdit = hotel != null;
    final nameCtrl = TextEditingController(text: hotel?['name']?.toString() ?? '');
    final subdomainCtrl = TextEditingController(text: '');
    final customDomainCtrl = TextEditingController(text: '');
    final cityNameCtrl = TextEditingController(text: '');
    final locationNameCtrl = TextEditingController(text: '');
    final addressCtrl = TextEditingController(text: '');
    final ratingCtrl = TextEditingController(text: '');
    bool isDefault = hotel?['is_default'] == 1;
    bool isActive = hotel?['status'] == 1 || hotel == null;

    Map<String, dynamic>? editPayload;
    if (isEdit) {
      editPayload = await _fetchEdit(hotel['id']);
      final hs = editPayload?['hotelSettings']?[hotel['id']?.toString()] ?? {};
      final website = editPayload?['hotel']?['vendor_website'];
      if (website != null) {
        subdomainCtrl.text = website['subdomain']?.toString() ?? '';
        customDomainCtrl.text = website['custom_domain']?.toString() ?? '';
      }
      addressCtrl.text = hs?['hotel_address']?.toString() ?? '';
      ratingCtrl.text = hs?['star_rating']?.toString() ?? '';
    }

    await showDialog(
      context: context,
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setModalState) => AlertDialog(
          title: Text(isEdit ? 'Edit Hotel' : 'Add Hotel'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                TextField(decoration: const InputDecoration(labelText: 'Name'), controller: nameCtrl),
                const SizedBox(height: 16),
                TextField(decoration: const InputDecoration(labelText: 'Subdomain'), controller: subdomainCtrl),
                const SizedBox(height: 16),
                TextField(decoration: const InputDecoration(labelText: 'Custom Domain'), controller: customDomainCtrl),
                const SizedBox(height: 16),
                TextField(decoration: const InputDecoration(labelText: 'City Name'), controller: cityNameCtrl),
                const SizedBox(height: 16),
                TextField(decoration: const InputDecoration(labelText: 'Location Name'), controller: locationNameCtrl),
                const SizedBox(height: 16),
                TextField(decoration: const InputDecoration(labelText: 'Address'), controller: addressCtrl),
                const SizedBox(height: 16),
                TextField(decoration: const InputDecoration(labelText: 'Star Rating'), keyboardType: TextInputType.number, controller: ratingCtrl),
                const SizedBox(height: 16),
                SwitchListTile(
                  value: isDefault,
                  onChanged: (v) => setModalState(() => isDefault = v),
                  title: const Text('Set as Default'),
                ),
                SwitchListTile(
                  value: isActive,
                  onChanged: (v) => setModalState(() => isActive = v),
                  title: const Text('Active'),
                ),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                if (nameCtrl.text.trim().isEmpty) {
                  ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Name is required')));
                  return;
                }
                try {
                  if (isEdit) {
                    await _api.post('/hotels/${hotel!['id']}/update', {
                      'name': nameCtrl.text.trim(),
                      'city_name': cityNameCtrl.text.trim().isEmpty ? null : cityNameCtrl.text.trim(),
                      'location_name': locationNameCtrl.text.trim().isEmpty ? null : locationNameCtrl.text.trim(),
                      'hotel_address': addressCtrl.text.trim().isEmpty ? null : addressCtrl.text.trim(),
                      'star_rating': ratingCtrl.text.trim().isEmpty ? null : int.tryParse(ratingCtrl.text.trim()),
                      'status': isActive ? 1 : 0,
                      'is_default': isDefault ? 1 : 0,
                      'subdomain': subdomainCtrl.text.trim(),
                      'custom_domain': customDomainCtrl.text.trim().isEmpty ? null : customDomainCtrl.text.trim(),
                    });
                  } else {
                    await _api.post('/hotels/store', {
                      'name': nameCtrl.text.trim(),
                      'city_name': cityNameCtrl.text.trim().isEmpty ? null : cityNameCtrl.text.trim(),
                      'location_name': locationNameCtrl.text.trim().isEmpty ? null : locationNameCtrl.text.trim(),
                      'hotel_address': addressCtrl.text.trim().isEmpty ? null : addressCtrl.text.trim(),
                      'star_rating': ratingCtrl.text.trim().isEmpty ? null : int.tryParse(ratingCtrl.text.trim()),
                      'status': isActive ? 1 : 0,
                      'is_default': isDefault ? 1 : 0,
                      'subdomain': subdomainCtrl.text.trim(),
                      'custom_domain': customDomainCtrl.text.trim().isEmpty ? null : customDomainCtrl.text.trim(),
                    });
                  }
                  if (mounted) Navigator.pop(ctx);
                  await _fetch();
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(isEdit ? 'Hotel updated' : 'Hotel created')));
                } catch (e) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
                }
              },
              child: Text(isEdit ? 'Save' : 'Create'),
            ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Manage Hotels')),
      floatingActionButton: FloatingActionButton(
        onPressed: () => _openForm(),
        child: const Icon(Icons.add),
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _hotels.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final h = _hotels[i];
                  final setting = _settingsByHotel['${h['id']}'] ?? {};
                  return ListTile(
                    title: Row(
                      children: [
                        Expanded(child: Text(h['name'] ?? '')),
                        if (h['is_default'] == 1)
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                            decoration: BoxDecoration(color: MistralColors.green, borderRadius: BorderRadius.circular(4)),
                            child: const Text('Default', style: TextStyle(color: MistralColors.ink, fontSize: 12)),
                          ),
                      ],
                    ),
                    subtitle: Text(setting['hotel_address']?.toString() ?? ''),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          tooltip: 'Edit',
                          icon: const Icon(Icons.edit),
                          onPressed: () => _openForm(hotel: h),
                        ),
                        IconButton(
                          tooltip: h['status'] == 1 ? 'Deactivate' : 'Activate',
                          icon: Icon(h['status'] == 1 ? Icons.visibility : Icons.visibility_off),
                          onPressed: () => _toggleActive(h['id']),
                        ),
                        IconButton(
                          tooltip: 'Set Default',
                          icon: const Icon(Icons.star),
                          onPressed: () => _setDefault(h['id']),
                        ),
                        IconButton(
                          tooltip: 'Delete',
                          icon: const Icon(Icons.delete, color: MistralColors.red),
                          onPressed: () async {
                            final ok = await showDialog<bool>(
                              context: context,
                              builder: (c) => AlertDialog(
                                title: const Text('Delete Hotel'),
                                content: const Text('Are you sure you want to delete this hotel?'),
                                actions: [
                                  TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                                  ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Delete')),
                                ],
                              ),
                            );
                            if (ok == true) {
                              await _deleteHotel(h['id']);
                            }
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
