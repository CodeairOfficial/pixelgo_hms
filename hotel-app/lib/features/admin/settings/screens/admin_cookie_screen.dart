import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminCookieScreen extends StatefulWidget {
  const AdminCookieScreen({super.key});

  @override
  State<AdminCookieScreen> createState() => _AdminCookieScreenState();
}

class _AdminCookieScreenState extends State<AdminCookieScreen> {
  bool _isLoading = true;
  bool _isSaving = false;
  bool _status = false;
  final _shortDescCtrl = TextEditingController();
  final _descCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetchSetting();
  }

  Future<void> _fetchSetting() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/cookie');
      final data = res['data']?['cookie'] ?? res['data']?['frontend']?['data_values'] ?? {};
      setState(() {
        _status = data['status'] == 1 || data['status'] == '1';
        _shortDescCtrl.text = data['short_desc'] ?? '';
        _descCtrl.text = data['description'] ?? '';
        _isLoading = false;
      });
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
      await api.post('/cookie', {
        'status': _status ? '1' : '0',
        'short_desc': _shortDescCtrl.text,
        'description': _descCtrl.text,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Cookie policy updated')));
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
      appBar: AppBar(title: const Text('GDPR Cookie Policy')),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            SwitchListTile(
              title: const Text('Enable GDPR Cookie Policy'),
              value: _status,
              onChanged: (val) => setState(() => _status = val),
            ),
            const SizedBox(height: 16),
            TextField(
              controller: _shortDescCtrl,
              decoration: const InputDecoration(
                labelText: 'Short Description',
                border: OutlineInputBorder(),
              ),
            ),
            const SizedBox(height: 16),
            TextField(
              controller: _descCtrl,
              maxLines: 5,
              decoration: const InputDecoration(
                labelText: 'Full Description',
                border: OutlineInputBorder(),
              ),
            ),
            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: _isSaving ? null : _saveSetting,
                child: _isSaving ? const CircularProgressIndicator(color: Colors.white) : const Text('Update Cookie Policy'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
