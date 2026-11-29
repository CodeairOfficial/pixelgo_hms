import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

import '../../widgets/admin_primitives.dart';

class RestaurantVariantsScreen extends StatefulWidget {
  const RestaurantVariantsScreen({super.key});

  @override
  State<RestaurantVariantsScreen> createState() => _RestaurantVariantsScreenState();
}

class _RestaurantVariantsScreenState extends State<RestaurantVariantsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<Map<String, dynamic>> _variants = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _loadError = null;
    });
    try {
      final res = await _api.get('/restaurant/variant');
      if (!mounted) return;
      setState(() {
        _variants = asMapList(res is Map ? res['variants'] : null);
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _loadError = e.toString();
      });
    }
  }

  Future<void> _openForm({Map<String, dynamic>? variant}) async {
    final nameCtrl = TextEditingController(text: variant?['name']?.toString() ?? '');
    final posCtrl = TextEditingController(text: variant?['position']?.toString() ?? '0');
    await showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: kSheetBg,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(12))),
      builder: (c) => Padding(
        padding: EdgeInsets.only(
          left: 20,
          right: 20,
          top: 20,
          bottom: MediaQuery.of(c).viewInsets.bottom + 24,
        ),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  variant == null ? 'Add Variant' : 'Edit Variant',
                  style: const TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold),
                ),
                IconButton(icon: const Icon(Icons.close, color: MistralColors.muted), onPressed: () => Navigator.pop(c)),
              ],
            ),
            const SizedBox(height: 12),
            TextField(controller: nameCtrl, style: const TextStyle(color: MistralColors.ink), decoration: adminInput('Name *')),
            const SizedBox(height: 10),
            TextField(
              controller: posCtrl,
              style: const TextStyle(color: MistralColors.ink),
              keyboardType: TextInputType.number,
              decoration: adminInput('Position'),
            ),
            const SizedBox(height: 16),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                icon: const Icon(Icons.save),
                label: Text(variant == null ? 'Add Variant' : 'Save Changes'),
                style: ElevatedButton.styleFrom(
                  backgroundColor: kAccent,
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(vertical: 14),
                ),
                onPressed: () async {
                  if (nameCtrl.text.trim().isEmpty) {
                    ScaffoldMessenger.of(c).showSnackBar(const SnackBar(content: Text('Name is required')));
                    return;
                  }
                  try {
                    final payload = {
                      'name': nameCtrl.text.trim(),
                      'position': int.tryParse(posCtrl.text.trim()) ?? 0,
                    };
                    if (variant == null) {
                      await _api.post('/restaurant/variant/save', payload);
                    } else {
                      await _api.post('/restaurant/variant/save/${variant['id']}', payload);
                    }
                    if (!mounted) return;
                    Navigator.pop(c);
                    await _fetch();
                  } catch (e) {
                    if (mounted) ScaffoldMessenger.of(c).showSnackBar(SnackBar(content: Text(e.toString())));
                  }
                },
              ),
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _delete(dynamic id) async {
    if (id == null) return;
    try {
      await _api.post('/restaurant/variant/delete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      floatingActionButton: FloatingActionButton(
        backgroundColor: kAccent,
        onPressed: () => _openForm(),
        child: const Icon(Icons.add, color: Colors.white),
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _loadError != null
              ? AdminErrorView(title: 'Could not load variants', message: _loadError!, onRetry: _fetch)
              : Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const AdminSectionTitle(title: 'Restaurant Variants'),
                      Expanded(
                        child: _variants.isEmpty
                            ? const AdminEmptyState(
                                icon: Icons.layers_outlined,
                                title: 'No variants yet',
                                message: 'Variants are size/style options (e.g., Half, Full, Plate).',
                              )
                            : RefreshIndicator(
                                onRefresh: _fetch,
                                child: ListView.separated(
                                  itemCount: _variants.length,
                                  padding: const EdgeInsets.only(bottom: 80),
                                  separatorBuilder: (_, __) => Divider(height: 1),
                                  itemBuilder: (ctx, i) {
                                    final v = _variants[i];
                                    return AdminListTile(
                                      leading: CircleAvatar(
                                        backgroundColor: MistralColors.bgSoft,
                                        child: const Icon(Icons.layers, color: MistralColors.orange),
                                      ),
                                      title: v['name']?.toString() ?? '',
                                      subtitle: 'Position: ${v['position'] ?? 0}',
                                      trailing: Row(
                                        mainAxisSize: MainAxisSize.min,
                                        children: [
                                          IconButton(
                                            onPressed: () => _openForm(variant: v),
                                            icon: const Icon(Icons.edit, color: MistralColors.orange),
                                          ),
                                          IconButton(
                                            icon: const Icon(Icons.delete_outline, color: MistralColors.red),
                                            onPressed: () async {
                                              if (await confirmDelete(context, title: 'Delete Variant')) {
                                                await _delete(v['id']);
                                              }
                                            },
                                          )
                                        ],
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
