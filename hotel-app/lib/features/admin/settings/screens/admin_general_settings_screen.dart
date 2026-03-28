import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class AdminGeneralSettingsScreen extends StatefulWidget {
  const AdminGeneralSettingsScreen({super.key});

  @override
  State<AdminGeneralSettingsScreen> createState() => _AdminGeneralSettingsScreenState();
}

class _AdminGeneralSettingsScreenState extends State<AdminGeneralSettingsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;

  final _siteNameCtrl = TextEditingController();
  final _curTextCtrl = TextEditingController();
  final _curSymCtrl = TextEditingController();
  final _paginateCtrl = TextEditingController();
  final _baseColorCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetchSettings();
  }

  Future<void> _fetchSettings() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/general-setting');
      if (mounted) {
        setState(() {
          final s = res['general'] ?? {};
          _siteNameCtrl.text = s['site_name'] ?? '';
          _curTextCtrl.text = s['cur_text'] ?? '';
          _curSymCtrl.text = s['cur_sym'] ?? '';
          _paginateCtrl.text = s['paginate_number']?.toString() ?? '20';
          _baseColorCtrl.text = s['base_color'] ?? '';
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
      await _api.post('/general-setting', {
        'site_name': _siteNameCtrl.text,
        'cur_text': _curTextCtrl.text,
        'cur_sym': _curSymCtrl.text,
        'paginate_number': _paginateCtrl.text,
        'base_color': _baseColorCtrl.text,
        // Add additional required fields here if API demands them
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Settings Saved')));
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
                      const Text('General Settings', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                      const SizedBox(height: 16),
                      TextField(controller: _siteNameCtrl, decoration: const InputDecoration(labelText: 'Site Name')),
                      const SizedBox(height: 16),
                      Row(
                        children: [
                          Expanded(child: TextField(controller: _curTextCtrl, decoration: const InputDecoration(labelText: 'Currency Text (e.g. USD)'))),
                          const SizedBox(width: 16),
                          Expanded(child: TextField(controller: _curSymCtrl, decoration: const InputDecoration(labelText: 'Currency Symbol (e.g. \$)'))),
                        ],
                      ),
                      const SizedBox(height: 16),
                      Row(
                        children: [
                          Expanded(child: TextField(controller: _paginateCtrl, decoration: const InputDecoration(labelText: 'Pagination Limit'), keyboardType: TextInputType.number)),
                          const SizedBox(width: 16),
                          Expanded(child: TextField(controller: _baseColorCtrl, decoration: const InputDecoration(labelText: 'Base Color (Hex)'))),
                        ],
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