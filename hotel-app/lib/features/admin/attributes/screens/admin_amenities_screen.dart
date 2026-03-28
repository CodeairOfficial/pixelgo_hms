import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminAmenitiesScreen extends StatefulWidget {
  const AdminAmenitiesScreen({super.key});

  @override
  State<AdminAmenitiesScreen> createState() => _AdminAmenitiesScreenState();
}

class _AdminAmenitiesScreenState extends State<AdminAmenitiesScreen> {
  bool _isLoading = true;
  List<dynamic> _amenities = [];

  @override
  void initState() {
    super.initState();
    _fetchAmenities();
  }

  Future<void> _fetchAmenities() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/hotel/amenities');
      setState(() {
        final data = res['data']?['amenities']?['data'];
        if (data != null) {
          _amenities = data;
        } else {
          _amenities = res['data']?['amenities'] ?? [];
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
      await api.post('/hotel/amenities/status/$id', {});
      _fetchAmenities();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showAmenityDialog([Map<String, dynamic>? amenity]) {
    final isEditing = amenity != null;
    final titleCtrl = TextEditingController(text: amenity?['title'] ?? '');

    showDialog(
      context: context,
      builder: (context) {
        return AlertDialog(
          title: Text(isEditing ? 'Edit Amenity' : 'Add Amenity'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                TextField(
                  controller: titleCtrl,
                  decoration: const InputDecoration(labelText: 'Title'),
                ),
                const SizedBox(height: 16),
                const Text('Note: Icon/Image upload requires file selection.'),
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
                  final endpoint = isEditing ? '/hotel/amenities/save/${amenity['id']}' : '/hotel/amenities/save';
                  await api.post(endpoint, {
                    'title': titleCtrl.text,
                    // If not sending image, the backend might complain if it's required for 'add'.
                    // We might need to handle multipart upload or pass dummy data if allowed.
                  });
                  if (mounted) {
                    Navigator.pop(context);
                    _fetchAmenities();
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
        title: const Text('Global Attributes - Amenities'),
        actions: [
          IconButton(icon: const Icon(Icons.add), onPressed: _showAmenityDialog),
        ],
      ),
      body: _amenities.isEmpty
          ? const Center(child: Text('No amenities found'))
          : ListView.builder(
              itemCount: _amenities.length,
              itemBuilder: (context, index) {
                final amenity = _amenities[index];
                final isActive = amenity['status'] == 1;

                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    leading: const Icon(Icons.star),
                    title: Text(amenity['title'] ?? ''),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.edit, color: Colors.blue),
                          onPressed: () => _showAmenityDialog(amenity),
                        ),
                        Switch(
                          value: isActive,
                          onChanged: (val) => _toggleStatus(amenity['id']),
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
