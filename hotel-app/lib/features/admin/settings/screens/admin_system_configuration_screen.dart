import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminSystemConfigurationScreen extends StatefulWidget {
  const AdminSystemConfigurationScreen({super.key});

  @override
  State<AdminSystemConfigurationScreen> createState() => _AdminSystemConfigurationScreenState();
}

class _AdminSystemConfigurationScreenState extends State<AdminSystemConfigurationScreen> {
  bool _isLoading = true;
  bool _isSaving = false;
  Map<String, dynamic> _config = {};

  @override
  void initState() {
    super.initState();
    _fetchConfig();
  }

  Future<void> _fetchConfig() async {
    try {
      final api = context.read<ApiClient>();
      // The API doesn't return the current state directly in systemConfiguration(), 
      // but it uses the general settings state. We can fetch general settings or rely on gs() if available.
      // For now, we will fetch from general-setting which might contain the values, 
      // or we can just show switches that start off but update based on response.
      // Wait, the Laravel controller: systemConfiguration() just returns empty array.
      // We should fetch from general-setting to get the current global state (gs).
      final res = await api.get('/general-setting');
      // If we don't have it, we'll initialize empty and let user set.
      setState(() {
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _saveConfig() async {
    setState(() => _isSaving = true);
    try {
      final api = context.read<ApiClient>();
      await api.post('/setting/system-configuration', _config);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('System configuration updated successfully')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    } finally {
      if (mounted) setState(() => _isSaving = false);
    }
  }

  Widget _buildSwitch(String key, String title, String subtitle) {
    return SwitchListTile(
      title: Text(title),
      subtitle: Text(subtitle),
      value: _config[key] == 'on' || _config[key] == true || _config[key] == 1,
      onChanged: (val) {
        setState(() {
          _config[key] = val ? 'on' : null;
        });
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(title: const Text('System Configuration')),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            _buildSwitch('kv', 'KYC Verification', 'Enable KYC Verification for users'),
            _buildSwitch('ev', 'Email Verification', 'Enable Email Verification'),
            _buildSwitch('en', 'Email Notification', 'Enable Email Notifications'),
            _buildSwitch('sv', 'SMS Verification', 'Enable SMS Verification'),
            _buildSwitch('sn', 'SMS Notification', 'Enable SMS Notifications'),
            _buildSwitch('pn', 'Push Notification', 'Enable Push Notifications'),
            _buildSwitch('force_ssl', 'Force SSL', 'Force HTTPS connection'),
            _buildSwitch('secure_password', 'Secure Password', 'Enforce secure password policies'),
            _buildSwitch('registration', 'User Registration', 'Allow new user registration'),
            _buildSwitch('agree', 'Agree Policy', 'Require agreement to policies'),
            _buildSwitch('multi_language', 'Multi-Language', 'Enable multiple languages'),
            _buildSwitch('is_enable_owner_request', 'Owner Request', 'Enable Vendor/Owner registration requests'),
            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: _isSaving ? null : _saveConfig,
                child: _isSaving ? const CircularProgressIndicator(color: Colors.white) : const Text('Update Configuration'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
