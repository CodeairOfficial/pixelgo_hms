import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminEmailSettingScreen extends StatefulWidget {
  const AdminEmailSettingScreen({super.key});

  @override
  State<AdminEmailSettingScreen> createState() => _AdminEmailSettingScreenState();
}

class _AdminEmailSettingScreenState extends State<AdminEmailSettingScreen> {
  bool _isLoading = true;
  bool _isSaving = false;
  String _emailMethod = 'php';

  final _hostCtrl = TextEditingController();
  final _portCtrl = TextEditingController();
  final _usernameCtrl = TextEditingController();
  final _passwordCtrl = TextEditingController();
  final _encCtrl = TextEditingController();
  final _appkeyCtrl = TextEditingController();
  final _publicKeyCtrl = TextEditingController();
  final _secretKeyCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetchSetting();
  }

  Future<void> _fetchSetting() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/general-setting');
      final gs = res['data']?['general_setting'];
      if (gs != null && gs['mail_config'] != null) {
        final config = gs['mail_config'];
        _emailMethod = config['name'] ?? 'php';
        
        if (_emailMethod == 'smtp') {
          _hostCtrl.text = config['host'] ?? '';
          _portCtrl.text = config['port']?.toString() ?? '';
          _usernameCtrl.text = config['username'] ?? '';
          _passwordCtrl.text = config['password'] ?? '';
          _encCtrl.text = config['enc'] ?? '';
        } else if (_emailMethod == 'sendgrid') {
          _appkeyCtrl.text = config['appkey'] ?? '';
        } else if (_emailMethod == 'mailjet') {
          _publicKeyCtrl.text = config['public_key'] ?? '';
          _secretKeyCtrl.text = config['secret_key'] ?? '';
        }
      }
      setState(() => _isLoading = false);
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _saveSetting() async {
    setState(() => _isSaving = true);
    try {
      final api = context.read<ApiClient>();
      final payload = {
        'email_method': _emailMethod,
        if (_emailMethod == 'smtp') ...{
          'host': _hostCtrl.text,
          'port': _portCtrl.text,
          'username': _usernameCtrl.text,
          'password': _passwordCtrl.text,
          'enc': _encCtrl.text,
        },
        if (_emailMethod == 'sendgrid') 'appkey': _appkeyCtrl.text,
        if (_emailMethod == 'mailjet') ...{
          'public_key': _publicKeyCtrl.text,
          'secret_key': _secretKeyCtrl.text,
        }
      };

      await api.post('/notification/email/setting', payload);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Email configuration updated')));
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
      appBar: AppBar(title: const Text('Email API Settings')),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            DropdownButtonFormField<String>(
              value: _emailMethod,
              decoration: const InputDecoration(labelText: 'Email Send Method'),
              items: const [
                DropdownMenuItem(value: 'php', child: Text('PHP Mail')),
                DropdownMenuItem(value: 'smtp', child: Text('SMTP')),
                DropdownMenuItem(value: 'sendgrid', child: Text('SendGrid API')),
                DropdownMenuItem(value: 'mailjet', child: Text('Mailjet API')),
              ],
              onChanged: (val) {
                if (val != null) setState(() => _emailMethod = val);
              },
            ),
            const SizedBox(height: 16),
            if (_emailMethod == 'smtp') ...[
              TextField(controller: _hostCtrl, decoration: const InputDecoration(labelText: 'Host')),
              TextField(controller: _portCtrl, decoration: const InputDecoration(labelText: 'Port')),
              TextField(controller: _usernameCtrl, decoration: const InputDecoration(labelText: 'Username')),
              TextField(controller: _passwordCtrl, decoration: const InputDecoration(labelText: 'Password')),
              TextField(controller: _encCtrl, decoration: const InputDecoration(labelText: 'Encryption (tls/ssl)')),
            ],
            if (_emailMethod == 'sendgrid') ...[
              TextField(controller: _appkeyCtrl, decoration: const InputDecoration(labelText: 'App Key')),
            ],
            if (_emailMethod == 'mailjet') ...[
              TextField(controller: _publicKeyCtrl, decoration: const InputDecoration(labelText: 'Public Key')),
              TextField(controller: _secretKeyCtrl, decoration: const InputDecoration(labelText: 'Secret Key')),
            ],
            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: _isSaving ? null : _saveSetting,
                child: _isSaving ? const CircularProgressIndicator(color: Colors.white) : const Text('Update Settings'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
