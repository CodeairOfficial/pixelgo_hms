import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantGroupsScreen extends StatefulWidget {
  const RestaurantGroupsScreen({super.key});

  @override
  State<RestaurantGroupsScreen> createState() => _RestaurantGroupsScreenState();
}

class _RestaurantGroupsScreenState extends State<RestaurantGroupsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _groups = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/restaurant/group');
      setState(() {
        _groups = res['groups']?['data'] ?? res['groups'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm({Map<String, dynamic>? group}) async {
    final nameCtrl = TextEditingController(text: group?['name']?.toString() ?? '');
    final posCtrl = TextEditingController(text: group?['position']?.toString() ?? '0');
    await showDialog(
      context: context,
      builder: (c) => AlertDialog(
        title: Text(group == null ? 'Add Group' : 'Edit Group'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Name')),
            TextField(controller: posCtrl, decoration: const InputDecoration(labelText: 'Position'), keyboardType: TextInputType.number),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              try {
                if (nameCtrl.text.trim().isEmpty) {
                  ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Name is required')));
                  return;
                }
                final payload = {
                  'name': nameCtrl.text.trim(),
                  'position': int.tryParse(posCtrl.text.trim()) ?? 0,
                };
                if (group == null) {
                  await _api.post('/restaurant/group/save', payload);
                } else {
                  await _api.post('/restaurant/group/save/${group['id']}', payload);
                }
                if (mounted) Navigator.pop(c);
                await _fetch();
              } catch (e) {
                if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
              }
            },
            child: Text(group == null ? 'Add' : 'Save'),
          ),
        ],
      ),
    );
  }

  Future<void> _delete(int id) async {
    try {
      await _api.post('/restaurant/group/delete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Restaurant Groups'),
        actions: [IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add))],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _groups.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final g = _groups[i];
                  return ListTile(
                    title: Text(g['name'] ?? ''),
                    subtitle: Text('Position: ${g['position'] ?? 0}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(onPressed: () => _openForm(group: g), icon: const Icon(Icons.edit)),
                        IconButton(
                          icon: const Icon(Icons.delete, color: Colors.redAccent),
                          onPressed: () async {
                            final ok = await showDialog<bool>(
                              context: context,
                              builder: (c) => AlertDialog(
                                title: const Text('Delete Group'),
                                content: const Text('Are you sure you want to delete this group?'),
                                actions: [
                                  TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                                  ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Delete')),
                                ],
                              ),
                            );
                            if (ok == true) _delete(g['id']);
                          },
                        )
                      ],
                    ),
                  );
                },
              ),
            ),
    );
  }
}
