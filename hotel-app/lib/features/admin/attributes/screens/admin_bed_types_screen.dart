import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminBedTypesScreen extends StatefulWidget {
  const AdminBedTypesScreen({super.key});

  @override
  State<AdminBedTypesScreen> createState() => _AdminBedTypesScreenState();
}

class _AdminBedTypesScreenState extends State<AdminBedTypesScreen> {
  bool _isLoading = true;
  List<dynamic> _bedTypes = [];

  @override
  void initState() {
    super.initState();
    _fetchBedTypes();
  }

  Future<void> _fetchBedTypes() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/hotel/bed');
      setState(() {
        final data = res['data']?['bedTypes']?['data'];
        if (data != null) {
          _bedTypes = data;
        } else {
          _bedTypes = res['data']?['bedTypes'] ?? [];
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

  void _showBedTypeDialog([Map<String, dynamic>? bed]) {
    final isEditing = bed != null;
    final nameCtrl = TextEditingController(text: bed?['name'] ?? '');

    showDialog(
      context: context,
      builder: (context) {
        return AlertDialog(
          title: Text(isEditing ? 'Edit Bed Type' : 'Add Bed Type'),
          content: TextField(
            controller: nameCtrl,
            decoration: const InputDecoration(labelText: 'Bed Type Name'),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                if (nameCtrl.text.isEmpty) return;
                try {
                  final api = context.read<ApiClient>();
                  final endpoint = isEditing ? '/hotel/bed/save/${bed['id']}' : '/hotel/bed/save';
                  await api.post(endpoint, {'name': nameCtrl.text});
                  if (mounted) {
                    Navigator.pop(context);
                    _fetchBedTypes();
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
        title: const Text('Global Attributes - Bed Types'),
        actions: [
          IconButton(icon: const Icon(Icons.add), onPressed: _showBedTypeDialog),
        ],
      ),
      body: _bedTypes.isEmpty
          ? const Center(child: Text('No bed types found'))
          : ListView.builder(
              itemCount: _bedTypes.length,
              itemBuilder: (context, index) {
                final bed = _bedTypes[index];
                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    leading: const Icon(Icons.bed),
                    title: Text(bed['name'] ?? ''),
                    trailing: IconButton(
                      icon: const Icon(Icons.edit, color: Colors.blue),
                      onPressed: () => _showBedTypeDialog(bed),
                    ),
                  ),
                );
              },
            ),
    );
  }
}
