import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class AdminNewsletterSettingsScreen extends StatefulWidget {
  const AdminNewsletterSettingsScreen({super.key});

  @override
  State<AdminNewsletterSettingsScreen> createState() => _AdminNewsletterSettingsScreenState();
}

class _AdminNewsletterSettingsScreenState extends State<AdminNewsletterSettingsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;

  bool _enabled = true;
  final _successCtrl = TextEditingController();
  final _alreadyCtrl = TextEditingController();
  final _disabledCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  @override
  void dispose() {
    _successCtrl.dispose();
    _alreadyCtrl.dispose();
    _disabledCtrl.dispose();
    super.dispose();
  }

  Future<void> _fetch() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/newsletter/settings');
      final n = res['newsletter'] ?? {};
      if (!mounted) return;
      setState(() {
        _enabled = (n['newsletter_enabled']?.toString() ?? '1') == '1';
        _successCtrl.text = n['newsletter_success_message'] ?? 'Subscribed successfully';
        _alreadyCtrl.text = n['newsletter_already_message'] ?? 'You are already subscribed';
        _disabledCtrl.text = n['newsletter_disabled_message'] ?? 'Newsletter is currently disabled';
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  Future<void> _save() async {
    try {
      await _api.post('/newsletter/settings', {
        'newsletter_enabled': _enabled ? 1 : 0,
        'newsletter_success_message': _successCtrl.text,
        'newsletter_already_message': _alreadyCtrl.text,
        'newsletter_disabled_message': _disabledCtrl.text,
      });
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Saved')));
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : SingleChildScrollView(
              padding: const EdgeInsets.all(16),
              child: Card(
                child: Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('Newsletter Settings', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                      const SizedBox(height: 16),
                      SwitchListTile(
                        contentPadding: EdgeInsets.zero,
                        value: _enabled,
                        title: const Text('Enabled'),
                        onChanged: (v) => setState(() => _enabled = v),
                      ),
                      const SizedBox(height: 12),
                      TextField(
                        controller: _successCtrl,
                        decoration: const InputDecoration(labelText: 'Success Message'),
                      ),
                      const SizedBox(height: 12),
                      TextField(
                        controller: _alreadyCtrl,
                        decoration: const InputDecoration(labelText: 'Already Subscribed Message'),
                      ),
                      const SizedBox(height: 12),
                      TextField(
                        controller: _disabledCtrl,
                        decoration: const InputDecoration(labelText: 'Disabled Message'),
                      ),
                      const SizedBox(height: 20),
                      ElevatedButton.icon(
                        onPressed: _save,
                        icon: const Icon(Icons.save),
                        label: const Text('Save Changes'),
                      ),
                    ],
                  ),
                ),
              ),
            ),
    );
  }
}

