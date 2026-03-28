import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminGlobalEmailScreen extends StatefulWidget {
  const AdminGlobalEmailScreen({super.key});

  @override
  State<AdminGlobalEmailScreen> createState() => _AdminGlobalEmailScreenState();
}

class _AdminGlobalEmailScreenState extends State<AdminGlobalEmailScreen> {
  bool _isLoading = true;
  bool _isSaving = false;

  final _fromCtrl = TextEditingController();
  final _fromNameCtrl = TextEditingController();
  final _templateCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetchTemplate();
  }

  Future<void> _fetchTemplate() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      // The API might just return success and expect us to get data from general settings
      // Let's fetch general settings to prepopulate
      final res = await api.get('/general-setting');
      final gs = res['data']?['general_setting'];
      if (gs != null) {
        _fromCtrl.text = gs['email_from'] ?? '';
        _fromNameCtrl.text = gs['email_from_name'] ?? '';
        _templateCtrl.text = gs['email_template'] ?? '';
      }
      setState(() => _isLoading = false);
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _saveTemplate() async {
    setState(() => _isSaving = true);
    try {
      final api = context.read<ApiClient>();
      await api.post('/notification/global/email/update', {
        'email_from': _fromCtrl.text,
        'email_from_name': _fromNameCtrl.text,
        'email_template': _templateCtrl.text,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Global Email Template updated successfully')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    } finally {
      if (mounted) setState(() => _isSaving = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(title: const Text('Global Email Template')),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            TextField(
              controller: _fromCtrl,
              decoration: const InputDecoration(labelText: 'Email Sent From'),
            ),
            const SizedBox(height: 16),
            TextField(
              controller: _fromNameCtrl,
              decoration: const InputDecoration(labelText: 'Email Sent From Name'),
            ),
            const SizedBox(height: 16),
            TextField(
              controller: _templateCtrl,
              decoration: const InputDecoration(labelText: 'Email Template (HTML)'),
              maxLines: 15,
            ),
            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: _isSaving ? null : _saveTemplate,
                child: _isSaving ? const CircularProgressIndicator(color: Colors.white) : const Text('Update Template'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
