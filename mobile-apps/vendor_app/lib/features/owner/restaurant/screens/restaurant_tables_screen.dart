import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

import '../../widgets/admin_primitives.dart';

class RestaurantTablesScreen extends StatefulWidget {
  const RestaurantTablesScreen({super.key});

  @override
  State<RestaurantTablesScreen> createState() => _RestaurantTablesScreenState();
}

class _RestaurantTablesScreenState extends State<RestaurantTablesScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _loadError;
  List<Map<String, dynamic>> _tables = [];
  List<Map<String, dynamic>> _areas = [];
  int _page = 1;
  bool _hasMore = true;
  bool _paging = false;

  @override
  void initState() {
    super.initState();
    _fetchTables();
  }

  Future<void> _fetchTables() async {
    try {
      final response = await _api.get('/restaurant/table?page=$_page');
      final list = response is Map ? response['tables'] : null;
      final rows = asMapList(list);
      final bounds = paginatorBounds(list, defaultPage: _page);
      if (!mounted) return;
      setState(() {
        if (_page == 1) {
          _tables = rows;
        } else {
          _tables = [..._tables, ...rows];
        }
        if (response is Map) {
          _areas = asMapList(response['areas']);
        }
        _hasMore = bounds.currentPage < bounds.lastPage;
        _isLoading = false;
        _paging = false;
        _loadError = null;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _isLoading = false;
        _paging = false;
        _loadError = e.toString();
      });
    }
  }

  Future<void> _refresh() async {
    setState(() {
      _isLoading = true;
      _page = 1;
      _hasMore = true;
    });
    await _fetchTables();
  }

  Future<void> _loadMore() async {
    if (_paging || !_hasMore) return;
    setState(() {
      _paging = true;
      _page += 1;
    });
    await _fetchTables();
  }

  Future<void> _toggle(dynamic id) async {
    if (id == null) return;
    try {
      await _api.post('/restaurant/table/status/$id', {});
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _delete(dynamic id) async {
    if (id == null) return;
    try {
      await _api.post('/restaurant/table/delete/$id', {});
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _generate() async {
    final countCtrl = TextEditingController(text: '5');
    final capCtrl = TextEditingController(text: '4');
    final ok = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        backgroundColor: kSheetBg,
        title: const Text('Generate Tables', style: TextStyle(color: MistralColors.ink)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(
              controller: countCtrl,
              keyboardType: TextInputType.number,
              style: const TextStyle(color: MistralColors.ink),
              decoration: adminInput('Number of tables'),
            ),
            const SizedBox(height: 8),
            TextField(
              controller: capCtrl,
              keyboardType: TextInputType.number,
              style: const TextStyle(color: MistralColors.ink),
              decoration: adminInput('Capacity'),
            ),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: kAccent, foregroundColor: Colors.white),
            onPressed: () => Navigator.pop(c, true),
            child: const Text('Generate'),
          ),
        ],
      ),
    );
    if (ok != true) return;
    try {
      await _api.post('/restaurant/table/generate', {
        'number_of_tables': int.tryParse(countCtrl.text.trim()) ?? 1,
        'capacity': int.tryParse(capCtrl.text.trim()) ?? 1,
      });
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  void _showTableForm({Map<String, dynamic>? table}) {
    final nameController = TextEditingController(text: table?['name']?.toString() ?? '');
    final capacityController = TextEditingController(text: table?['capacity']?.toString() ?? '');
    final areaRaw = table?['area'];
    final initialAreaId = (table?['area_id'] ?? (areaRaw is Map ? areaRaw['id'] : null))?.toString();
    String? selectedArea = initialAreaId;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: kSheetBg,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(12))),
      builder: (c) => StatefulBuilder(
        builder: (c, setSheet) => Padding(
          padding: EdgeInsets.only(
            left: 20,
            right: 20,
            top: 20,
            bottom: MediaQuery.of(c).viewInsets.bottom + 24,
          ),
          child: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      table == null ? 'Add Table' : 'Edit Table',
                      style: const TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    IconButton(icon: const Icon(Icons.close, color: MistralColors.muted), onPressed: () => Navigator.pop(c)),
                  ],
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: nameController,
                  style: const TextStyle(color: MistralColors.ink),
                  decoration: adminInput('Table Name / Number'),
                ),
                const SizedBox(height: 10),
                TextField(
                  controller: capacityController,
                  style: const TextStyle(color: MistralColors.ink),
                  keyboardType: TextInputType.number,
                  decoration: adminInput('Capacity'),
                ),
                const SizedBox(height: 10),
                DropdownButtonFormField<String>(
                  isExpanded: true,
                  initialValue: selectedArea,
                  dropdownColor: kSheetBg,
                  style: const TextStyle(color: MistralColors.ink),
                  decoration: adminInput('Area'),
                  items: _areas
                      .where((a) => a['id'] != null)
                      .map((area) => DropdownMenuItem<String>(
                            value: area['id'].toString(),
                            child: Text(area['name']?.toString() ?? '',
                                style: const TextStyle(color: MistralColors.ink)),
                          ))
                      .toList(),
                  onChanged: (val) => setSheet(() => selectedArea = val),
                ),
                const SizedBox(height: 16),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton.icon(
                    icon: const Icon(Icons.save),
                    label: Text(table == null ? 'Add Table' : 'Save Changes'),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: kAccent,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                    ),
                    onPressed: () async {
                      if (selectedArea == null) {
                        ScaffoldMessenger.of(c).showSnackBar(const SnackBar(content: Text('Please select an area')));
                        return;
                      }
                      try {
                        final endpoint = table == null
                            ? '/restaurant/table/save'
                            : '/restaurant/table/save/${table['id']}';
                        await _api.post(endpoint, {
                          'name': nameController.text.trim(),
                          'capacity': capacityController.text.trim(),
                          'area_id': selectedArea,
                        });
                        if (!mounted) return;
                        Navigator.pop(c);
                        await _refresh();
                      } catch (e) {
                        if (mounted) ScaffoldMessenger.of(c).showSnackBar(SnackBar(content: Text('Error: $e')));
                      }
                    },
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      floatingActionButton: FloatingActionButton(
        backgroundColor: kAccent,
        onPressed: () => _showTableForm(),
        child: const Icon(Icons.add, color: Colors.white),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _loadError != null
              ? AdminErrorView(title: 'Could not load tables', message: _loadError!, onRetry: _refresh)
              : Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      AdminSectionTitle(
                        title: 'Manage Tables',
                        trailing: OutlinedButton.icon(
                          onPressed: _generate,
                          icon: const Icon(Icons.auto_fix_high, color: MistralColors.orange),
                          label: const Text('Generate', style: TextStyle(color: MistralColors.orange)),
                          style: OutlinedButton.styleFrom(
                            side: BorderSide(color: MistralColors.orange.withOpacity(0.5)),
                          ),
                        ),
                      ),
                      Expanded(
                        child: _tables.isEmpty
                            ? const AdminEmptyState(
                                icon: Icons.table_restaurant_outlined,
                                title: 'No tables yet',
                                message: 'Add tables manually with + or batch-create them with Generate.',
                              )
                            : RefreshIndicator(
                                onRefresh: _refresh,
                                child: ListView.separated(
                                  itemCount: _tables.length + (_hasMore ? 1 : 0),
                                  padding: const EdgeInsets.only(bottom: 80),
                                  separatorBuilder: (_, __) => Divider(height: 1),
                                  itemBuilder: (context, index) {
                                    if (index >= _tables.length) {
                                      return Padding(
                                        padding: const EdgeInsets.all(16),
                                        child: Center(
                                          child: _paging
                                              ? const CircularProgressIndicator()
                                              : OutlinedButton(
                                                  onPressed: _loadMore,
                                                  child: const Text('Load more',
                                                      style: TextStyle(color: MistralColors.orange)),
                                                ),
                                        ),
                                      );
                                    }
                                    final table = _tables[index];
                                    final active = (table['is_active'] ?? 1) == 1;
                                    final areaName =
                                        (table['area'] is Map ? table['area']['name']?.toString() : null) ?? 'N/A';
                                    return AdminListTile(
                                      leading: CircleAvatar(
                                        backgroundColor: (active ? MistralColors.green : MistralColors.red).withOpacity(0.25),
                                        child: Icon(Icons.table_restaurant,
                                            color: active ? MistralColors.green : MistralColors.red),
                                      ),
                                      title: table['name']?.toString() ?? 'Unnamed Table',
                                      subtitle: 'Capacity: ${table['capacity'] ?? 0} • Area: $areaName',
                                      trailing: PopupMenuButton<String>(
                                        icon: const Icon(Icons.more_vert, color: MistralColors.muted),
                                        color: kSheetBg,
                                        itemBuilder: (c) => const [
                                          PopupMenuItem(value: 'edit', child: Text('Edit', style: TextStyle(color: MistralColors.ink))),
                                          PopupMenuItem(value: 'toggle', child: Text('Toggle status', style: TextStyle(color: MistralColors.ink))),
                                          PopupMenuItem(value: 'delete', child: Text('Delete', style: TextStyle(color: MistralColors.red))),
                                        ],
                                        onSelected: (v) async {
                                          if (v == 'edit') {
                                            _showTableForm(table: table);
                                          } else if (v == 'toggle') {
                                            await _toggle(table['id']);
                                          } else if (v == 'delete' &&
                                              await confirmDelete(context, title: 'Delete Table')) {
                                            await _delete(table['id']);
                                          }
                                        },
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
