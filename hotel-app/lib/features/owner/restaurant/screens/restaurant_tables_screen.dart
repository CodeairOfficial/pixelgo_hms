import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantTablesScreen extends StatefulWidget {
  const RestaurantTablesScreen({super.key});

  @override
  State<RestaurantTablesScreen> createState() => _RestaurantTablesScreenState();
}

class _RestaurantTablesScreenState extends State<RestaurantTablesScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _tables = [];
  List<dynamic> _areas = [];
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
      final list = response['tables'] ?? {};
      final rows = list['data'] ?? list ?? [];
      final currentPage = int.tryParse(list['current_page']?.toString() ?? '') ?? _page;
      final lastPage = int.tryParse(list['last_page']?.toString() ?? '') ?? currentPage;
      if (mounted) {
        setState(() {
          if (_page == 1) {
            _tables = rows;
          } else {
            _tables = [..._tables, ...rows];
          }
          _areas = response['areas'] ?? _areas;
          _hasMore = currentPage < lastPage;
          _isLoading = false;
          _paging = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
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

  Future<void> _toggle(int id) async {
    try {
      await _api.post('/restaurant/table/status/$id', {});
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _delete(int id) async {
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
        title: const Text('Generate Tables'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(controller: countCtrl, keyboardType: TextInputType.number, decoration: const InputDecoration(labelText: 'Number of tables')),
            TextField(controller: capCtrl, keyboardType: TextInputType.number, decoration: const InputDecoration(labelText: 'Capacity')),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
          ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Generate')),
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

  void _showTableForm({dynamic table}) {
    final nameController = TextEditingController(text: table?['name']);
    final capacityController = TextEditingController(text: table?['capacity']?.toString());
    String? selectedArea = (table?['area_id'] ?? table?['area']?['id'])?.toString();

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(table == null ? 'Add Table' : 'Edit Table'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    TextField(
                      controller: nameController,
                      decoration: const InputDecoration(labelText: 'Table Name/Number', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: capacityController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(labelText: 'Capacity', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    DropdownButtonFormField<String>(
                      isExpanded: true,
                      value: selectedArea,
                      hint: const Text('Select Area'),
                      items: _areas.map((area) {
                        return DropdownMenuItem<String>(
                          value: area['id'].toString(),
                          child: Text(area['name']),
                        );
                      }).toList(),
                      onChanged: (val) => setDialogState(() => selectedArea = val),
                    ),
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                ElevatedButton(
                  onPressed: () async {
                    if (selectedArea == null) {
                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please select an area')));
                      return;
                    }
                    try {
                      final endpoint = table == null ? '/restaurant/table/save' : '/restaurant/table/save/${table['id']}';
                      await _api.post(endpoint, {
                        'name': nameController.text,
                        'capacity': capacityController.text,
                        'area_id': selectedArea,
                      });
                      if (context.mounted) {
                        Navigator.pop(context);
                        _refresh();
                      }
                    } catch (e) {
                      if (context.mounted) {
                        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                      }
                    }
                  },
                  child: const Text('Save'),
                ),
              ],
            );
          }
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showTableForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('Manage Tables', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                OutlinedButton.icon(onPressed: _generate, icon: const Icon(Icons.auto_fix_high), label: const Text('Generate')),
              ],
            ),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: RefreshIndicator(
                  onRefresh: _refresh,
                  child: ListView.separated(
                    itemCount: _tables.length + (_hasMore ? 1 : 0),
                    separatorBuilder: (context, index) => const Divider(height: 1),
                    itemBuilder: (context, index) {
                      if (index >= _tables.length) {
                        return Padding(
                          padding: const EdgeInsets.all(16),
                          child: Center(
                            child: _paging
                                ? const CircularProgressIndicator()
                                : OutlinedButton(onPressed: _loadMore, child: const Text('Load more')),
                          ),
                        );
                      }

                      final table = _tables[index];
                      final active = (table['is_active'] ?? 1) == 1;
                      return ListTile(
                        leading: CircleAvatar(
                          backgroundColor: active ? Colors.green.shade100 : Colors.red.shade100,
                          child: Icon(Icons.table_restaurant, color: active ? Colors.green : Colors.red),
                        ),
                        title: Text(table['name'] ?? 'Unnamed Table'),
                        subtitle: Text('Capacity: ${table['capacity'] ?? 0} • Area: ${table['area']?['name'] ?? 'N/A'}'),
                        trailing: PopupMenuButton<String>(
                          itemBuilder: (c) => const [
                            PopupMenuItem(value: 'edit', child: Text('Edit')),
                            PopupMenuItem(value: 'toggle', child: Text('Toggle status')),
                            PopupMenuItem(value: 'delete', child: Text('Delete')),
                          ],
                          onSelected: (v) async {
                            if (v == 'edit') {
                              _showTableForm(table: table);
                            } else if (v == 'toggle') {
                              await _toggle(table['id']);
                            } else if (v == 'delete') {
                              final ok = await showDialog<bool>(
                                context: context,
                                builder: (c) => AlertDialog(
                                  title: const Text('Delete Table'),
                                  content: const Text('Are you sure?'),
                                  actions: [
                                    TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                                    ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Delete')),
                                  ],
                                ),
                              );
                              if (ok == true) await _delete(table['id']);
                            }
                          },
                        ),
                      );
                    },
                  ),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
