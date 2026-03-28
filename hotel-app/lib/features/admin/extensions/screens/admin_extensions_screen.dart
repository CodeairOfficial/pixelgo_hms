import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminExtensionsScreen extends StatefulWidget {
  const AdminExtensionsScreen({super.key});

  @override
  State<AdminExtensionsScreen> createState() => _AdminExtensionsScreenState();
}

class _AdminExtensionsScreenState extends State<AdminExtensionsScreen> {
  bool _isLoading = true;
  List<dynamic> _extensions = [];

  @override
  void initState() {
    super.initState();
    _fetchExtensions();
  }

  Future<void> _fetchExtensions() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/extensions');
      setState(() {
        final data = res['data']?['extensions'];
        if (data != null) {
          _extensions = data is List ? data : [data];
        } else {
          _extensions = [];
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
      await api.post('/extensions/status/$id', {});
      _fetchExtensions();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showExtensionDialog(Map<String, dynamic> extension) {
    final shortcode = extension['shortcode'] as Map<String, dynamic>? ?? {};
    final controllers = <String, TextEditingController>{};
    
    shortcode.forEach((key, val) {
      controllers[key] = TextEditingController(text: val['value']?.toString() ?? '');
    });

    showDialog(
      context: context,
      builder: (context) {
        return AlertDialog(
          title: Text('Configure ${extension['name']}'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: shortcode.keys.map((key) {
                final label = shortcode[key]['title'] ?? key;
                return Padding(
                  padding: const EdgeInsets.only(bottom: 16.0),
                  child: TextField(
                    controller: controllers[key],
                    decoration: InputDecoration(labelText: label),
                  ),
                );
              }).toList(),
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                try {
                  final api = context.read<ApiClient>();
                  final data = <String, dynamic>{};
                  controllers.forEach((key, ctrl) {
                    data[key] = ctrl.text;
                  });
                  await api.post('/extensions/update/${extension['id']}', data);
                  if (mounted) {
                    Navigator.pop(context);
                    _fetchExtensions();
                  }
                } catch (e) {
                  if (mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                  }
                }
              },
              child: const Text('Update'),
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
        title: const Text('Extensions / Plugins'),
      ),
      body: _extensions.isEmpty
          ? const Center(child: Text('No extensions found'))
          : ListView.builder(
              itemCount: _extensions.length,
              itemBuilder: (context, index) {
                final ext = _extensions[index];
                final isActive = ext['status'] == 1;

                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    leading: const Icon(Icons.extension),
                    title: Text(ext['name'] ?? ''),
                    subtitle: Text(ext['description'] ?? 'Extension plugin'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.settings, color: Colors.blue),
                          onPressed: () => _showExtensionDialog(ext),
                        ),
                        Switch(
                          value: isActive,
                          onChanged: (val) => _toggleStatus(ext['id']),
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
