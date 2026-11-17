import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class LeaveTypesScreen extends StatefulWidget {
  const LeaveTypesScreen({super.key});

  @override
  State<LeaveTypesScreen> createState() => _LeaveTypesScreenState();
}

class _LeaveTypesScreenState extends State<LeaveTypesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  bool _loadingMore = false;
  List<dynamic> _items = [];
  int _page = 1;
  bool _hasMore = true;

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
      final res = await _api.get('/hrm/leave/types?page=$_page');
      final next = res['leaveTypes']?['data'] ?? res['leaveTypes'] ?? [];
      if (mounted) {
        setState(() {
          if (_page == 1) {
            _items = next;
          } else {
            _items.addAll(next);
          }
          final lastPage = res['leaveTypes']?['last_page'];
          if (lastPage is int) {
            _hasMore = _page < lastPage;
          } else {
            _hasMore = next.isNotEmpty;
          }
          _page += 1;
          _loading = false;
          _loadingMore = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _loading = false;
          _loadingMore = false;
        });
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showForm({dynamic item}) {
    final nameController = TextEditingController(text: item?['name']);
    final daysController = TextEditingController(text: item?['days']?.toString() ?? '1');
    bool isActive = item?['status'] == 1 || item == null;
    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(builder: (context, setDialogState) {
          return AlertDialog(
            title: Text(item == null ? 'Add Leave Type' : 'Edit Leave Type'),
            content: SingleChildScrollView(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  TextField(
                    controller: nameController,
                    decoration: const InputDecoration(labelText: 'Name', border: OutlineInputBorder()),
                  ),
                  const SizedBox(height: 16),
                  TextField(
                    controller: daysController,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(labelText: 'Max Days', border: OutlineInputBorder()),
                  ),
                  const SizedBox(height: 16),
                  SwitchListTile(
                    title: const Text('Active Status'),
                    value: isActive,
                    onChanged: (v) => setDialogState(() => isActive = v),
                  )
                ],
              ),
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
              ElevatedButton(
                onPressed: () async {
                  try {
                    final endpoint = item == null ? '/hrm/leave/types/store' : '/hrm/leave/types/update/${item['id']}';
                    await _api.post(endpoint, {
                      'name': nameController.text.trim(),
                      'days': int.tryParse(daysController.text.trim()) ?? 0,
                      'status': isActive ? 1 : 0,
                    });
                    if (context.mounted) {
                      Navigator.pop(context);
                      _fetch(refresh: true);
                    }
                  } catch (e) {
                    if (context.mounted) {
                      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                    }
                  }
                },
                child: const Text('Save'),
              )
            ],
          );
        });
      },
    );
  }

  void _delete(int id) async {
    try {
      await _api.post('/hrm/leave/types/delete/$id', {});
      _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Leave Types', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: RefreshIndicator(
                  onRefresh: () => _fetch(refresh: true),
                  child: ListView.separated(
                    itemCount: _items.length + (_hasMore ? 1 : 0),
                    separatorBuilder: (c, i) => const Divider(height: 1),
                    itemBuilder: (context, index) {
                      if (index >= _items.length) {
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
                      final t = _items[index];
                      return ListTile(
                        leading: CircleAvatar(
                          backgroundColor: (t['status'] == 1 ? MistralColors.green : MistralColors.red).withAlpha(30),
                          child: Icon(Icons.time_to_leave, color: t['status'] == 1 ? MistralColors.green : MistralColors.red),
                        ),
                        title: Text(t['name'] ?? 'Leave Type'),
                        subtitle: Text('Max Days: ${t['days'] ?? '--'}'),
                        trailing: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            IconButton(icon: const Icon(Icons.edit, color: MistralColors.blue), onPressed: () => _showForm(item: t)),
                            IconButton(
                              icon: const Icon(Icons.delete, color: MistralColors.red),
                              onPressed: () {
                                showDialog(
                                  context: context,
                                  builder: (context) => AlertDialog(
                                    title: const Text('Confirm Deletion'),
                                    content: const Text('Delete this leave type?'),
                                    actions: [
                                      TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                                      TextButton(onPressed: () { Navigator.pop(context); _delete(t['id']); }, child: const Text('Delete', style: TextStyle(color: MistralColors.red))),
                                    ],
                                  ),
                                );
                              },
                            ),
                          ],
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
