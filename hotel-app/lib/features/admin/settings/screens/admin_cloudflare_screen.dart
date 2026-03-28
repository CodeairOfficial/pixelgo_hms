import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class AdminCloudflareScreen extends StatefulWidget {
  const AdminCloudflareScreen({super.key});

  @override
  State<AdminCloudflareScreen> createState() => _AdminCloudflareScreenState();
}

class _AdminCloudflareScreenState extends State<AdminCloudflareScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;

  final _apiCtrl = TextEditingController();
  final _zoneCtrl = TextEditingController();
  final _emailCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetchSettings();
  }

  Future<void> _fetchSettings() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/cloudflare-settings/');
      if (mounted) {
        setState(() {
          final settings = res['settings'] ?? {};
          _apiCtrl.text = settings['cloudflare_api_key'] ?? '';
          _zoneCtrl.text = settings['cloudflare_zone_id'] ?? '';
          _emailCtrl.text = settings['cloudflare_email'] ?? '';
          _loading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _saveSettings() async {
    try {
      await _api.post('/cloudflare-settings/update', {
        'cloudflare_api_key': _apiCtrl.text,
        'cloudflare_zone_id': _zoneCtrl.text,
        'cloudflare_email': _emailCtrl.text,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Cloudflare settings saved')));
      }
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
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
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('Cloudflare Global API Configuration', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                      const SizedBox(height: 16),
                      TextField(
                        controller: _apiCtrl,
                        decoration: const InputDecoration(labelText: 'Global API Key'),
                      ),
                      const SizedBox(height: 16),
                      TextField(
                        controller: _zoneCtrl,
                        decoration: const InputDecoration(labelText: 'Zone ID'),
                      ),
                      const SizedBox(height: 16),
                      TextField(
                        controller: _emailCtrl,
                        decoration: const InputDecoration(labelText: 'Cloudflare Email'),
                      ),
                      const SizedBox(height: 24),
                      ElevatedButton.icon(
                        onPressed: _saveSettings,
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