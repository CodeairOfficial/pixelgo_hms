import 'dart:io';
import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class RoomTypesScreen extends StatefulWidget {
  const RoomTypesScreen({super.key});

  @override
  State<RoomTypesScreen> createState() => _RoomTypesScreenState();
}

class _RoomTypesScreenState extends State<RoomTypesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _items = [];
  List<dynamic> _bedTypes = [];
  List<dynamic> _amenities = [];
  List<dynamic> _facilities = [];
  int _page = 1;
  bool _hasMore = true;
  bool _paging = false;

  @override
  void initState() {
    super.initState();
    _fetch();
    _fetchCreateMeta();
  }

  Future<void> _fetch() async {
    try {
      final data = await _api.get('/hotel/room-type?page=$_page');
      final list = data['typeList'];
      final rows = list?['data'] ?? list ?? [];
      final currentPage = int.tryParse(list?['current_page']?.toString() ?? '') ?? _page;
      final lastPage = int.tryParse(list?['last_page']?.toString() ?? '') ?? currentPage;
      setState(() {
        if (_page == 1) {
          _items = rows;
        } else {
          _items = [..._items, ...rows];
        }
        _hasMore = currentPage < lastPage;
        _loading = false;
        _paging = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _loadMore() async {
    if (_paging || !_hasMore) return;
    setState(() {
      _paging = true;
      _page += 1;
    });
    await _fetch();
  }

  Future<void> _fetchCreateMeta() async {
    try {
      final data = await _api.get('/hotel/room-type/create');
      setState(() {
        _bedTypes = data['bedTypes'] ?? [];
        _amenities = data['amenities'] ?? [];
        _facilities = data['facilities'] ?? [];
      });
    } catch (_) {}
  }

  Future<Map<String, dynamic>?> _fetchEdit(int id) async {
    try {
      final data = await _api.get('/hotel/room-type/edit/$id');
      return data;
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      return null;
    }
  }

  Future<void> _openForm({Map<String, dynamic>? item}) async {
    final isEdit = item != null;
    final nameCtrl = TextEditingController(text: item?['name']?.toString() ?? '');
    final adultCtrl = TextEditingController(text: item?['total_adult']?.toString() ?? '');
    final childCtrl = TextEditingController(text: item?['total_child']?.toString() ?? '');
    final dailyPriceCtrl = TextEditingController(text: item?['daily_price']?.toString() ?? '');
    final hourlyPriceCtrl = TextEditingController(text: item?['hourly_price']?.toString() ?? '');
    final monthlyPriceCtrl = TextEditingController(text: item?['monthly_price']?.toString() ?? '');
    final discountCtrl = TextEditingController(text: item?['discount_percentage']?.toString() ?? '');
    final totalBedCtrl = TextEditingController(text: item?['total_bed']?.toString() ?? '');
    final cancelFeeCtrl = TextEditingController(text: item?['cancellation_fee']?.toString() ?? '');
    final cancelPolicyCtrl = TextEditingController(text: item?['cancellation_policy']?.toString() ?? '');
    final descriptionCtrl = TextEditingController(text: item?['description']?.toString() ?? '');
    bool isHourly = (item?['is_hourly_enabled'] ?? 0) == 1;
    bool isMonthly = (item?['is_monthly_enabled'] ?? 0) == 1;
    bool isFeatured = (item?['is_featured'] ?? 0) == 1;
    final selectedBeds = <String>{};
    final selectedAmenities = <int>{};
    final selectedFacilities = <int>{};
    final keepImageIds = <int>{};
    final existingImageIds = <int>[];
    final newImages = <File>[];

    if (isEdit) {
      final data = await _fetchEdit(item!['id']);
      final rt = data?['roomType'] ?? {};
      descriptionCtrl.text = rt['description']?.toString() ?? descriptionCtrl.text;
      if (rt['beds'] is List) {
        for (var b in rt['beds']) {
          if (b is String) selectedBeds.add(b);
        }
      }
      if (rt['amenities'] is List) {
        for (var a in rt['amenities']) {
          if (a is Map && a['id'] != null) selectedAmenities.add(a['id']);
        }
      }
      if (rt['facilities'] is List) {
        for (var f in rt['facilities']) {
          if (f is Map && f['id'] != null) selectedFacilities.add(f['id']);
        }
      }
      if (rt['images'] is List) {
        for (var img in rt['images']) {
          final id = img is Map ? img['id'] : null;
          if (id != null) {
            keepImageIds.add(id);
            existingImageIds.add(id);
          }
        }
      }
    }

    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModalState) => AlertDialog(
          title: Text(isEdit ? 'Edit Room Type' : 'Add Room Type'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Name')),
                const SizedBox(height: 16),
                Row(
                  children: [
                    Expanded(child: TextField(controller: adultCtrl, decoration: const InputDecoration(labelText: 'Adults'), keyboardType: TextInputType.number)),
                    const SizedBox(width: 8),
                    Expanded(child: TextField(controller: childCtrl, decoration: const InputDecoration(labelText: 'Children'), keyboardType: TextInputType.number)),
                  ],
                ),
                const SizedBox(height: 16),
                TextField(controller: dailyPriceCtrl, decoration: const InputDecoration(labelText: 'Daily Price'), keyboardType: TextInputType.number),
                const SizedBox(height: 16),
                SwitchListTile(value: isHourly, onChanged: (v){ setModalState(()=> isHourly=v); }, title: const Text('Enable Hourly')),
                if (isHourly) ...[
                  const SizedBox(height: 16),
                  TextField(controller: hourlyPriceCtrl, decoration: const InputDecoration(labelText: 'Hourly Price'), keyboardType: TextInputType.number),
                ],
                const SizedBox(height: 16),
                SwitchListTile(value: isMonthly, onChanged: (v){ setModalState(()=> isMonthly=v); }, title: const Text('Enable Monthly')),
                if (isMonthly) ...[
                  const SizedBox(height: 16),
                  TextField(controller: monthlyPriceCtrl, decoration: const InputDecoration(labelText: 'Monthly Price'), keyboardType: TextInputType.number),
                ],
                const SizedBox(height: 16),
                TextField(controller: discountCtrl, decoration: const InputDecoration(labelText: 'Discount %'), keyboardType: TextInputType.number),
                const SizedBox(height: 16),
                TextField(controller: totalBedCtrl, decoration: const InputDecoration(labelText: 'Total Beds'), keyboardType: TextInputType.number),
                const SizedBox(height: 8),
                Align(alignment: Alignment.centerLeft, child: Text('Bed Types', style: Theme.of(context).textTheme.titleMedium)),
                SizedBox(
                  height: 120,
                  child: ListView(
                    children: _bedTypes.map((b) {
                      final name = b['name']?.toString() ?? '';
                      final sel = selectedBeds.contains(name);
                      return CheckboxListTile(
                        dense: true,
                        title: Text(name),
                        value: sel,
                        onChanged: (v) {
                          setModalState(() {
                            if (v == true) {
                              selectedBeds.add(name);
                            } else {
                              selectedBeds.remove(name);
                            }
                          });
                        },
                      );
                    }).toList(),
                  ),
                ),
                const SizedBox(height: 8),
                Align(alignment: Alignment.centerLeft, child: Text('Amenities', style: Theme.of(context).textTheme.titleMedium)),
                SizedBox(
                  height: 120,
                  child: ListView(
                    children: _amenities.map((a) {
                      final id = a['id'];
                      final name = a['name']?.toString() ?? '';
                      final sel = selectedAmenities.contains(id);
                      return CheckboxListTile(
                        dense: true,
                        title: Text(name),
                        value: sel,
                        onChanged: (v) => setModalState(() {
                          if (v == true) {
                            selectedAmenities.add(id);
                          } else {
                            selectedAmenities.remove(id);
                          }
                        }),
                      );
                    }).toList(),
                  ),
                ),
                const SizedBox(height: 8),
                Align(alignment: Alignment.centerLeft, child: Text('Facilities', style: Theme.of(context).textTheme.titleMedium)),
                SizedBox(
                  height: 120,
                  child: ListView(
                    children: _facilities.map((f) {
                      final id = f['id'];
                      final name = f['name']?.toString() ?? '';
                      final sel = selectedFacilities.contains(id);
                      return CheckboxListTile(
                        dense: true,
                        title: Text(name),
                        value: sel,
                        onChanged: (v) => setModalState(() {
                          if (v == true) {
                            selectedFacilities.add(id);
                          } else {
                            selectedFacilities.remove(id);
                          }
                        }),
                      );
                    }).toList(),
                  ),
                ),
                SwitchListTile(value: isFeatured, onChanged: (v){ setModalState(()=> isFeatured=v); }, title: const Text('Featured')),
                TextField(controller: cancelFeeCtrl, decoration: const InputDecoration(labelText: 'Cancellation Fee'), keyboardType: TextInputType.number),
                const SizedBox(height: 16),
                TextField(controller: cancelPolicyCtrl, decoration: const InputDecoration(labelText: 'Cancellation Policy')),
                const SizedBox(height: 16),
                TextField(controller: descriptionCtrl, decoration: const InputDecoration(labelText: 'Description'), maxLines: 3),
                const SizedBox(height: 8),
                OutlinedButton.icon(
                  icon: const Icon(Icons.photo_library),
                  label: Text(newImages.isEmpty ? 'Add Images (optional)' : '${newImages.length} New Image(s)'),
                  onPressed: () async {
                    final picked = await FilePicker.platform.pickFiles(type: FileType.image, allowMultiple: true);
                    if (picked == null) return;
                    final paths = picked.files.map((f) => f.path).whereType<String>().toList();
                    if (paths.isEmpty) return;
                    setModalState(() {
                      newImages.addAll(paths.map((p) => File(p)));
                    });
                  },
                ),
                if (isEdit && existingImageIds.isNotEmpty) ...[
                  const SizedBox(height: 8),
                  Align(alignment: Alignment.centerLeft, child: Text('Keep Existing Images', style: TextStyle(fontWeight: FontWeight.bold))),
                  SizedBox(
                    height: 120,
                    child: ListView(
                      children: existingImageIds
                          .map((id) => CheckboxListTile(
                                dense: true,
                                title: Text('Image #$id'),
                                value: keepImageIds.contains(id),
                                onChanged: (v) => setModalState(() {
                                  if (v == true) {
                                    keepImageIds.add(id);
                                  } else {
                                    keepImageIds.remove(id);
                                  }
                                }),
                              ))
                          .toList(),
                    ),
                  ),
                ],
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                if (nameCtrl.text.trim().isEmpty || dailyPriceCtrl.text.trim().isEmpty || totalBedCtrl.text.trim().isEmpty) {
                  ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Name, Daily Price and Total Beds are required')));
                  return;
                }
                if (selectedBeds.length != (int.tryParse(totalBedCtrl.text.trim()) ?? 0)) {
                  ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Selected beds must equal total beds')));
                  return;
                }
                final payload = <String, dynamic>{
                  'name': nameCtrl.text.trim(),
                  'total_adult': int.tryParse(adultCtrl.text.trim()) ?? 0,
                  'total_child': int.tryParse(childCtrl.text.trim()) ?? 0,
                  'daily_price': double.tryParse(dailyPriceCtrl.text.trim()) ?? 0,
                  if (isHourly) 'hourly_price': double.tryParse(hourlyPriceCtrl.text.trim()) ?? 0,
                  if (isMonthly) 'monthly_price': double.tryParse(monthlyPriceCtrl.text.trim()) ?? 0,
                  if (isHourly) 'is_hourly_enabled': '1',
                  if (isMonthly) 'is_monthly_enabled': '1',
                  'discount_percentage': double.tryParse(discountCtrl.text.trim()) ?? 0,
                  'total_bed': int.tryParse(totalBedCtrl.text.trim()) ?? 0,
                  'is_featured': isFeatured ? 1 : 0,
                  'cancellation_fee': double.tryParse(cancelFeeCtrl.text.trim()) ?? 0,
                  'cancellation_policy': cancelPolicyCtrl.text.trim().isEmpty ? null : cancelPolicyCtrl.text.trim(),
                  'description': descriptionCtrl.text.trim().isEmpty ? null : descriptionCtrl.text.trim(),
                };
                try {
                  if (isEdit) {
                    if (newImages.isNotEmpty) {
                      final scalarFields = payload.map((k, v) => MapEntry(k, v?.toString() ?? ''));
                      await _api.multipartPostMany(
                        '/hotel/room-type/save/${item!['id']}',
                        fields: scalarFields,
                        arrayFields: {
                          'bed': selectedBeds.toList(),
                          'amenities': selectedAmenities.map((e) => e.toString()).toList(),
                          'facilities': selectedFacilities.map((e) => e.toString()).toList(),
                          'old': keepImageIds.map((e) => e.toString()).toList(),
                        },
                        fileFields: {'images[]': newImages},
                      );
                    } else {
                      payload['bed'] = selectedBeds.toList();
                      payload['amenities'] = selectedAmenities.toList();
                      payload['facilities'] = selectedFacilities.toList();
                      payload['old'] = keepImageIds.toList();
                      await _api.post('/hotel/room-type/save/${item!['id']}', payload);
                    }
                  } else {
                    if (newImages.isNotEmpty) {
                      final scalarFields = payload.map((k, v) => MapEntry(k, v?.toString() ?? ''));
                      await _api.multipartPostMany(
                        '/hotel/room-type/save',
                        fields: scalarFields,
                        arrayFields: {
                          'bed': selectedBeds.toList(),
                          'amenities': selectedAmenities.map((e) => e.toString()).toList(),
                          'facilities': selectedFacilities.map((e) => e.toString()).toList(),
                        },
                        fileFields: {'images[]': newImages},
                      );
                    } else {
                      payload['bed'] = selectedBeds.toList();
                      payload['amenities'] = selectedAmenities.toList();
                      payload['facilities'] = selectedFacilities.toList();
                      await _api.post('/hotel/room-type/save', payload);
                    }
                  }
                  if (mounted) Navigator.pop(c);
                  setState(() {
                    _page = 1;
                    _hasMore = true;
                  });
                  await _fetch();
                } catch (e) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
                }
              },
              child: Text(isEdit ? 'Save' : 'Add'),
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
        title: const Text('Room Types'),
        actions: [
          IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add)),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _items.length + (_hasMore ? 1 : 0),
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  if (i >= _items.length) {
                    return Padding(
                      padding: const EdgeInsets.all(16),
                      child: Center(
                        child: _paging
                            ? const CircularProgressIndicator()
                            : OutlinedButton(onPressed: _loadMore, child: const Text('Load more')),
                      ),
                    );
                  }
                  final it = _items[i];
                  final roomsCount = it['rooms_count'] ?? 0;
                  final enabled = (it['status'] ?? 1) == 1;
                  return ListTile(
                    title: Text(it['name'] ?? ''),
                    subtitle: Text('Adults: ${it['total_adult'] ?? 0} • Children: ${it['total_child'] ?? 0} • Rooms: $roomsCount'),
                    trailing: IconButton(icon: const Icon(Icons.edit), onPressed: () => _openForm(item: it)),
                  );
                },
              ),
            ),
    );
  }
}
