import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminSocialCredentialsScreen extends StatefulWidget {
  const AdminSocialCredentialsScreen({super.key});

  @override
  State<AdminSocialCredentialsScreen> createState() => _AdminSocialCredentialsScreenState();
}

class _AdminSocialCredentialsScreenState extends State<AdminSocialCredentialsScreen> {
  bool _isLoading = true;
  Map<String, dynamic> _credentials = {};

  @override
  void initState() {
    super.initState();
    _fetchCredentials();
  }

  Future<void> _fetchCredentials() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/setting/social/credentials');
      setState(() {
        _credentials = Map<String, dynamic>.from(res['data']?['credentials'] ?? {});
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _toggleStatus(String key) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/setting/social/credentials/status/$key', {});
      _fetchCredentials();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showEditDialog(String key, Map<String, dynamic> data) {
    final clientIdCtrl = TextEditingController(text: data['client_id'] ?? '');
    final clientSecretCtrl = TextEditingController(text: data['client_secret'] ?? '');

    showDialog(
      context: context,
      builder: (context) {
        return AlertDialog(
          title: Text('Edit $key Credentials'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(
                controller: clientIdCtrl,
                decoration: const InputDecoration(labelText: 'Client ID'),
              ),
              const SizedBox(height: 16),
              TextField(
                controller: clientSecretCtrl,
                decoration: const InputDecoration(labelText: 'Client Secret'),
              ),
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                try {
                  final api = context.read<ApiClient>();
                  await api.post('/setting/social/credentials/update/$key', {
                    'client_id': clientIdCtrl.text,
                    'client_secret': clientSecretCtrl.text,
                  });
                  if (mounted) {
                    Navigator.pop(context);
                    _fetchCredentials();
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

    final keys = _credentials.keys.toList();

    return Scaffold(
      appBar: AppBar(title: const Text('Social Credentials')),
      body: keys.isEmpty
          ? const Center(child: Text('No social credentials found'))
          : ListView.builder(
              itemCount: keys.length,
              itemBuilder: (context, index) {
                final key = keys[index];
                final cred = _credentials[key];
                final isActive = cred['status'] == 1 || cred['status'] == '1';

                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    title: Text(key.toUpperCase()),
                    subtitle: Text('Client ID: ${cred['client_id']}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.edit, color: Colors.blue),
                          onPressed: () => _showEditDialog(key, cred),
                        ),
                        Switch(
                          value: isActive,
                          onChanged: (val) => _toggleStatus(key),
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
