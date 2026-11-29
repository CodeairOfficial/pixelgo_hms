import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Role + permission matrix manager — /roles + permissions.
class OwnerRolesScreen extends StatefulWidget {
  const OwnerRolesScreen({super.key});
  @override
  State<OwnerRolesScreen> createState() => _OwnerRolesScreenState();
}

class _OwnerRolesScreenState extends State<OwnerRolesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _roles = [];

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/roles');
      if (!mounted) return;
      setState(() {
        _roles = res['roles'] is List ? List<dynamic>.from(res['roles']) : [];
        _loading = false;
      });
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<Map<String, dynamic>> _fetchPermissionGroups({int? roleId}) async {
    if (roleId == null) {
      final res = await _api.get('/roles/add');
      return Map<String, dynamic>.from(res);
    } else {
      final res = await _api.get('/roles/edit/$roleId');
      return Map<String, dynamic>.from(res);
    }
  }

  Future<void> _delete(int id) async {
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Delete role?'),
        content: const Text('Staff assigned to this role lose its permissions.'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red),
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Delete'),
          ),
        ],
      ),
    );
    if (ok != true) return;
    try {
      await _api.post('/roles/delete/$id', {});
      _load();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Delete failed: $e')));
      }
    }
  }

  Future<void> _seedTemplates() async {
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Seed 11 Standard Templates?'),
        content: const Text(
          'This will seed or re-synchronize the 11 standard industry roles '
          '(Property Manager, Branch Manager, Front Desk, Housekeeper, Chef, Bar Operator, Accounts, Auditor, etc.) '
          'with their recommended permission matrices.',
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Seed Templates'),
          ),
        ],
      ),
    );
    if (ok != true) return;
    setState(() => _loading = true);
    try {
      await _api.post('/roles/seed-templates', {});
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Standard role templates seeded successfully!')),
      );
      _load();
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Seed failed: $e')));
      }
    }
  }

  Future<void> _showForm({dynamic role}) async {
    final id = role?['id'] as int?;
    Map<String, dynamic> data;
    try {
      data = await _fetchPermissionGroups(roleId: id);
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Load failed: $e')));
      }
      return;
    }
    if (!mounted) return;

    final groupsRaw = data['permissionGroups'];
    final Map<String, List<dynamic>> groups = {};
    if (groupsRaw is Map) {
      groupsRaw.forEach((k, v) {
        groups[k.toString()] = v is List ? List<dynamic>.from(v) : [];
      });
    }

    final initialSelected = <int>{};
    if (data['permissions'] is List) {
      for (final p in data['permissions']) {
        final v = p is int ? p : int.tryParse(p.toString());
        if (v != null) initialSelected.add(v);
      }
    } else if (role != null && role['permissions'] is List) {
      for (final p in role['permissions']) {
        final pid = p is Map ? (p['id'] ?? p['permission_id']) : null;
        final v = pid is int ? pid : int.tryParse(pid?.toString() ?? '');
        if (v != null) initialSelected.add(v);
      }
    }

    final nameCtrl = TextEditingController(text: role?['name']?.toString() ?? '');
    final selected = <int>{...initialSelected};

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setSheet) {
          return Padding(
            padding: EdgeInsets.only(
              left: 16, right: 16, top: 16,
              bottom: 16 + MediaQuery.of(ctx).viewInsets.bottom,
            ),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(id == null ? 'New Role' : 'Edit Role: ${role['name']}',
                    style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 12),
                TextField(
                  controller: nameCtrl,
                  decoration: const InputDecoration(labelText: 'Role name *', border: OutlineInputBorder()),
                ),
                const SizedBox(height: 12),
                Text(
                  'Permissions (${selected.length} selected)',
                  style: const TextStyle(fontWeight: FontWeight.bold),
                ),
                const SizedBox(height: 4),
                Flexible(
                  child: SingleChildScrollView(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: groups.entries.map((g) {
                        final all = g.value.map<int?>((p) {
                          final v = p['id'];
                          return v is int ? v : int.tryParse(v?.toString() ?? '');
                        }).whereType<int>().toList();
                        final allChecked = all.isNotEmpty && all.every(selected.contains);
                        return ExpansionTile(
                          title: Row(
                            children: [
                              Expanded(child: Text(g.key, style: const TextStyle(fontWeight: FontWeight.w600))),
                              Switch(
                                value: allChecked,
                                onChanged: (v) {
                                  setSheet(() {
                                    if (v) {
                                      selected.addAll(all);
                                    } else {
                                      selected.removeAll(all);
                                    }
                                  });
                                },
                              ),
                            ],
                          ),
                          children: g.value.map<Widget>((p) {
                            final pid = p['id'] is int ? p['id'] as int : int.tryParse(p['id']?.toString() ?? '') ?? -1;
                            final checked = selected.contains(pid);
                            return CheckboxListTile(
                              dense: true,
                              title: Text(p['name']?.toString() ?? p['code']?.toString() ?? '—'),
                              subtitle: p['code'] != null
                                  ? Text(p['code'].toString(), style: const TextStyle(fontSize: 10, color: MistralColors.muted))
                                  : null,
                              value: checked,
                              onChanged: (v) {
                                setSheet(() {
                                  if (v == true) {
                                    selected.add(pid);
                                  } else {
                                    selected.remove(pid);
                                  }
                                });
                              },
                            );
                          }).toList(),
                        );
                      }).toList(),
                    ),
                  ),
                ),
                const SizedBox(height: 12),
                Row(children: [
                  Expanded(child: TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel'))),
                  const SizedBox(width: 8),
                  Expanded(child: ElevatedButton(
                    onPressed: () async {
                      if (nameCtrl.text.trim().isEmpty) {
                        ScaffoldMessenger.of(ctx).showSnackBar(const SnackBar(content: Text('Role name required.')));
                        return;
                      }
                      try {
                        await _api.post('/roles/save/${id ?? ''}', {
                          'name': nameCtrl.text.trim(),
                          'permissions': selected.toList(),
                        });
                        if (!ctx.mounted) return;
                        Navigator.pop(ctx);
                        _load();
                      } catch (e) {
                        if (!ctx.mounted) return;
                        ScaffoldMessenger.of(ctx).showSnackBar(SnackBar(content: Text('Error: $e')));
                      }
                    },
                    child: Text(id == null ? 'Create' : 'Update'),
                  )),
                ]),
              ],
            ),
          );
        },
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    final isNarrow = MediaQuery.of(context).size.width < 480;
    return Scaffold(
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => _showForm(),
        icon: const Icon(Icons.add),
        label: const Text('New Role'),
      ),
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              const Expanded(child: Text('Roles & Permissions', style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold), overflow: TextOverflow.ellipsis)),
              OutlinedButton.icon(
                onPressed: _seedTemplates,
                icon: const Icon(Icons.auto_awesome, size: 16),
                label: const Text('Seed Templates'),
                style: OutlinedButton.styleFrom(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                  visualDensity: VisualDensity.compact,
                ),
              ),
              const SizedBox(width: 8),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _load),
            ]),
            const SizedBox(height: 8),
            Expanded(
              child: Card(
                child: _roles.isEmpty
                    ? const Center(child: Text('No roles defined.'))
                    : ListView.separated(
                        itemCount: _roles.length,
                        separatorBuilder: (_, _) => const Divider(height: 1),
                        itemBuilder: (context, i) {
                          final r = _roles[i];
                          return ListTile(
                            leading: const CircleAvatar(
                              backgroundColor: MistralColors.steel950,
                              child: Icon(Icons.badge, color: Colors.white),
                            ),
                            title: Text(r['name']?.toString() ?? '—'),
                            subtitle: r['permissions_count'] != null
                                ? Text('${r['permissions_count']} permissions')
                                : null,
                            trailing: Row(mainAxisSize: MainAxisSize.min, children: [
                              IconButton(icon: const Icon(Icons.edit, color: MistralColors.blue), onPressed: () => _showForm(role: r)),
                              IconButton(icon: const Icon(Icons.delete_outline, color: MistralColors.red), onPressed: () => _delete(r['id'] as int)),
                            ]),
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
