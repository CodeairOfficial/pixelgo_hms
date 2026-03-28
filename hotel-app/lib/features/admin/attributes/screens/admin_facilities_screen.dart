import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminFacilitiesScreen extends StatefulWidget {
  const AdminFacilitiesScreen({super.key});

  @override
  State<AdminFacilitiesScreen> createState() => _AdminFacilitiesScreenState();
}

class _AdminFacilitiesScreenState extends State<AdminFacilitiesScreen> {
  bool _isLoading = true;
  List<dynamic> _facilities = [];

  @override
  void initState() {
    super.initState();
    _fetchFacilities();
  }

  Future<void> _fetchFacilities() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/hotel/facility');
      setState(() {
        final data = res['data']?['facilities']?['data'];
        if (data != null) {
          _facilities = data;
        } else {
          _facilities = res['data']?['facilities'] ?? [];
        }
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _toggleStatus(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/hotel/facility/status/$id', {});
      _fetchFacilities();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showFacilityDialog([Map<String, dynamic>? facility]) {
    final isEditing = facility != null;
    final titleCtrl = TextEditingController(text: facility?['title'] ?? '');

    showDialog(
      context: context,
      builder: (context) {
        return AlertDialog(
          title: Text(isEditing ? 'Edit Facility' : 'Add Facility'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                TextField(
                  controller: titleCtrl,
                  decoration: const InputDecoration(labelText: 'Title'),
                ),
                const SizedBox(height: 16),
                const Text('Note: Image upload requires selecting a file.'),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                if (titleCtrl.text.isEmpty) return;
                try {
                  final api = context.read<ApiClient>();
                  final endpoint = isEditing ? '/hotel/facility/add/${facility['id']}' : '/hotel/facility/add';
                  await api.post(endpoint, {
                    'title': titleCtrl.text,
                  });
                  if (mounted) {
                    Navigator.pop(context);
                    _fetchFacilities();
                  }
                } catch (e) {
                  if (mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                  }
                }
              },
              child: const Text('Save'),
            ),
          ],
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        title: const Text('Global Attributes - Facilities'),
        actions: [
          IconButton(icon: const Icon(Icons.add), onPressed: _showFacilityDialog),
        ],
      ),
      body: _facilities.isEmpty
          ? const Center(child: Text('No facilities found'))
          : ListView.builder(
              itemCount: _facilities.length,
              itemBuilder: (context, index) {
                final facility = _facilities[index];
                final isActive = facility['status'] == 1;

                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    leading: const Icon(Icons.room_preferences),
                    title: Text(facility['title'] ?? ''),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.edit, color: Colors.blue),
                          onPressed: () => _showFacilityDialog(facility),
                        ),
                        Switch(
                          value: isActive,
                          onChanged: (val) => _toggleStatus(facility['id']),
                        ),
                      ],
                    ),
                  ),
                );
              },
            ),
    );
  }
}
