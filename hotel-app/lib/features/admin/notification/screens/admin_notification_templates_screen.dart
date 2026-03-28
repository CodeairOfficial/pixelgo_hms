import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminNotificationTemplatesScreen extends StatefulWidget {
  const AdminNotificationTemplatesScreen({super.key});

  @override
  State<AdminNotificationTemplatesScreen> createState() => _AdminNotificationTemplatesScreenState();
}

class _AdminNotificationTemplatesScreenState extends State<AdminNotificationTemplatesScreen> {
  bool _isLoading = true;
  List<dynamic> _templates = [];

  @override
  void initState() {
    super.initState();
    _fetchTemplates();
  }

  Future<void> _fetchTemplates() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/notification/templates');
      setState(() {
        _templates = res['data']?['templates'] ?? [];
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _editTemplate(int id, String type) {
    // In a real app we would navigate to a full form for email/sms/push body editing
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Edit $type template ID: $id (Requires form screen)')));
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(title: const Text('Notification Templates')),
      body: _templates.isEmpty
          ? const Center(child: Text('No templates found'))
          : ListView.builder(
              itemCount: _templates.length,
              itemBuilder: (context, index) {
                final t = _templates[index];
                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    title: Text(t['name'] ?? ''),
                    subtitle: Text(t['subj'] ?? 'Template'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.email, color: Colors.blue),
                          onPressed: () => _editTemplate(t['id'], 'email'),
                        ),
                        IconButton(
                          icon: const Icon(Icons.sms, color: Colors.green),
                          onPressed: () => _editTemplate(t['id'], 'sms'),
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
