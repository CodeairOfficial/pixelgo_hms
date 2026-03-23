import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class WebsiteSettingsScreen extends StatefulWidget {
  const WebsiteSettingsScreen({super.key});

  @override
  State<WebsiteSettingsScreen> createState() => _WebsiteSettingsScreenState();
}

class _WebsiteSettingsScreenState extends State<WebsiteSettingsScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  Map<String, dynamic>? _website;
  List<dynamic> _templates = [];

  final _formKey = GlobalKey<FormState>();
  final _seoTitleController = TextEditingController();
  final _seoDescriptionController = TextEditingController();
  final _primaryColorController = TextEditingController();
  String? _selectedTemplateId;

  @override
  void initState() {
    super.initState();
    _fetchSettings();
  }

  Future<void> _fetchSettings() async {
    try {
      final response = await _api.get('/website/settings');
      if (mounted) {
        setState(() {
          _website = response['website'];
          _templates = response['templates'] ?? [];
          
          _seoTitleController.text = _website?['seo_title'] ?? '';
          _seoDescriptionController.text = _website?['seo_description'] ?? '';
          _primaryColorController.text = _website?['primary_color'] ?? '#000000';
          _selectedTemplateId = _website?['template_id']?.toString();
          
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _saveSettings() async {
    if (!_formKey.currentState!.validate()) return;
    
    setState(() => _isLoading = true);
    try {
      await _api.post('/website/settings', {
        'template_id': _selectedTemplateId,
        'seo_title': _seoTitleController.text,
        'seo_description': _seoDescriptionController.text,
        'primary_color': _primaryColorController.text,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Settings updated successfully')));
        _fetchSettings();
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return SingleChildScrollView(
      padding: const EdgeInsets.all(24.0),
      child: Form(
        key: _formKey,
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Website Settings', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 24),
            Card(
              child: Padding(
                padding: const EdgeInsets.all(24.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text('Theme Selection', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 16),
                    DropdownButtonFormField<String>(
                      value: _selectedTemplateId,
                      decoration: const InputDecoration(labelText: 'Template', border: OutlineInputBorder()),
                      items: _templates.map((t) {
                        return DropdownMenuItem<String>(
                          value: t['id'].toString(),
                          child: Text(t['name']),
                        );
                      }).toList(),
                      onChanged: (val) => setState(() => _selectedTemplateId = val),
                      validator: (val) => val == null ? 'Please select a template' : null,
                    ),
                    const SizedBox(height: 16),
                    TextFormField(
                      controller: _primaryColorController,
                      decoration: const InputDecoration(labelText: 'Primary Color (Hex)', border: OutlineInputBorder()),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),
            Card(
              child: Padding(
                padding: const EdgeInsets.all(24.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text('SEO Settings', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 16),
                    TextFormField(
                      controller: _seoTitleController,
                      decoration: const InputDecoration(labelText: 'SEO Title', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextFormField(
                      controller: _seoDescriptionController,
                      maxLines: 3,
                      decoration: const InputDecoration(labelText: 'SEO Description', border: OutlineInputBorder()),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: _saveSettings,
                child: const Text('Save Settings'),
              ),
            )
          ],
        ),
      ),
    );
  }
}
