import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

import '../../widgets/admin_primitives.dart';

class RestaurantAreasScreen extends StatefulWidget {
  const RestaurantAreasScreen({super.key});

  @override
  State<RestaurantAreasScreen> createState() => _RestaurantAreasScreenState();
}

class _RestaurantAreasScreenState extends State<RestaurantAreasScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _loadError;
  List<Map<String, dynamic>> _areas = [];

  @override
  void initState() {
    super.initState();
    _fetchAreas();
  }

  Future<void> _fetchAreas() async {
    setState(() {
      _isLoading = true;
      _loadError = null;
    });
    try {
      final response = await _api.get('/restaurant/area');
      if (!mounted) return;
      setState(() {
        _areas = asMapList(response is Map ? response['areas'] : null);
        _isLoading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _isLoading = false;
        _loadError = e.toString();
      });
    }
  }

  void _showAreaForm({Map<String, dynamic>? area}) {
    final nameController = TextEditingController(text: area?['name']?.toString() ?? '');
    bool isActive = area?['status'] == 1 || area == null;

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
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    area == null ? 'Add Area' : 'Edit Area',
                    style: const TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                  IconButton(icon: const Icon(Icons.close, color: MistralColors.muted), onPressed: () => Navigator.pop(c)),
                ],
              ),
              const SizedBox(height: 12),
              TextField(
                controller: nameController,
                style: const TextStyle(color: MistralColors.ink),
                decoration: adminInput('Area Name'),
                autofocus: true,
              ),
              SwitchListTile(
                contentPadding: EdgeInsets.zero,
                title: const Text('Active', style: TextStyle(color: MistralColors.ink)),
                value: isActive,
                onChanged: (val) => setSheet(() => isActive = val),
              ),
              const SizedBox(height: 12),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  icon: const Icon(Icons.save),
                  label: Text(area == null ? 'Add Area' : 'Save Changes'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: kAccent,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 14),
                  ),
                  onPressed: () async {
                    if (nameController.text.trim().isEmpty) {
                      ScaffoldMessenger.of(c).showSnackBar(const SnackBar(content: Text('Name is required')));
                      return;
                    }
                    try {
                      final endpoint = area == null
                          ? '/restaurant/area/save'
                          : '/restaurant/area/save/${area['id']}';
                      await _api.post(endpoint, {
                        'name': nameController.text.trim(),
                        'status': isActive ? 1 : 0,
                      });
                      if (!mounted) return;
                      Navigator.pop(c);
                      await _fetchAreas();
                    } catch (e) {
                      if (mounted) ScaffoldMessenger.of(c).showSnackBar(SnackBar(content: Text(e.toString())));
                    }
                  },
                ),
              ),
            ],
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
        onPressed: () => _showAreaForm(),
        child: const Icon(Icons.add, color: Colors.white),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _loadError != null
              ? AdminErrorView(title: 'Could not load areas', message: _loadError!, onRetry: _fetchAreas)
              : Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const AdminSectionTitle(title: 'Manage Areas'),
                      Expanded(
                        child: _areas.isEmpty
                            ? const AdminEmptyState(
                                icon: Icons.map_outlined,
                                title: 'No areas yet',
                                message: 'Areas group your restaurant tables (e.g., Indoor, Patio, Rooftop).',
                              )
                            : RefreshIndicator(
                                onRefresh: _fetchAreas,
                                child: ListView.separated(
                                  itemCount: _areas.length,
                                  padding: const EdgeInsets.only(bottom: 80),
                                  separatorBuilder: (_, __) => Divider(height: 1),
                                  itemBuilder: (ctx, i) {
                                    final area = _areas[i];
                                    final active = area['status'] == 1;
                                    return AdminListTile(
                                      leading: CircleAvatar(
                                        backgroundColor: (active ? MistralColors.green : MistralColors.red).withOpacity(0.25),
                                        child: Icon(Icons.map, color: active ? MistralColors.green : MistralColors.red),
                                      ),
                                      title: area['name']?.toString() ?? 'Unnamed Area',
                                      subtitle: active ? 'Active' : 'Inactive',
                                      trailing: IconButton(
                                        icon: const Icon(Icons.edit, color: MistralColors.orange),
                                        onPressed: () => _showAreaForm(area: area),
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
