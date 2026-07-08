import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class WhatsAppIntegrationScreen extends StatefulWidget {
  const WhatsAppIntegrationScreen({super.key});

  @override
  State<WhatsAppIntegrationScreen> createState() => _WhatsAppIntegrationScreenState();
}

class _WhatsAppIntegrationScreenState extends State<WhatsAppIntegrationScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  final _numberCtrl = TextEditingController();
  final _bizAccountCtrl = TextEditingController();
  final _phoneIdCtrl = TextEditingController();
  final _tokenCtrl = TextEditingController();
  bool _chatEnable = false;
  bool _orderEnable = false;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  @override
  void dispose() {
    _numberCtrl.dispose();
    _bizAccountCtrl.dispose();
    _phoneIdCtrl.dispose();
    _tokenCtrl.dispose();
    super.dispose();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/whatsapp');
      final s = res['setting'] ?? {};
      setState(() {
        _numberCtrl.text = s['whatsapp_number']?.toString() ?? '';
        _bizAccountCtrl.text = s['business_account_id']?.toString() ?? '';
        _phoneIdCtrl.text = s['phone_number_id']?.toString() ?? '';
        _tokenCtrl.text = s['access_token']?.toString() ?? '';
        _chatEnable = s['chat_enable'] == 1;
        _orderEnable = s['order_enable'] == 1;
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _save() async {
    try {
      await _api.post('/whatsapp', {
        'whatsapp_number': _numberCtrl.text.trim(),
        if (_chatEnable) 'chat_enable': '1',
        if (_orderEnable) 'order_enable': '1',
        'business_account_id': _bizAccountCtrl.text.trim().isEmpty ? null : _bizAccountCtrl.text.trim(),
        'phone_number_id': _phoneIdCtrl.text.trim().isEmpty ? null : _phoneIdCtrl.text.trim(),
        'access_token': _tokenCtrl.text.trim().isEmpty ? null : _tokenCtrl.text.trim(),
      });
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Saved')));
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('WhatsApp Integration')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : SingleChildScrollView(
              padding: const EdgeInsets.all(16),
              child: Column(
                children: [
                  TextField(controller: _numberCtrl, decoration: const InputDecoration(labelText: 'WhatsApp Number (with country code)')),
                  const SizedBox(height: 8),
                  SwitchListTile(value: _chatEnable, onChanged: (v)=> setState(()=> _chatEnable=v), title: const Text('Enable Chat Widget')),
                  SwitchListTile(value: _orderEnable, onChanged: (v)=> setState(()=> _orderEnable=v), title: const Text('Enable Order via WhatsApp')),
                  const Divider(),
                  TextField(controller: _bizAccountCtrl, decoration: const InputDecoration(labelText: 'Meta Business Account ID')),
                  const SizedBox(height: 8),
                  TextField(controller: _phoneIdCtrl, decoration: const InputDecoration(labelText: 'Phone Number ID')),
                  const SizedBox(height: 8),
                  TextField(controller: _tokenCtrl, decoration: const InputDecoration(labelText: 'Access Token'), obscureText: true),
                  const SizedBox(height: 16),
                  Row(
                    children: [
                      ElevatedButton.icon(onPressed: _save, icon: const Icon(Icons.save), label: const Text('Save')),
                      const SizedBox(width: 12),
                      OutlinedButton.icon(onPressed: _fetch, icon: const Icon(Icons.refresh), label: const Text('Reload')),
                    ],
                  )
                ],
              ),
            ),
    );
  }
}
