import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminPushSettingScreen extends StatefulWidget {
  const AdminPushSettingScreen({super.key});

  @override
  State<AdminPushSettingScreen> createState() => _AdminPushSettingScreenState();
}

class _AdminPushSettingScreenState extends State<AdminPushSettingScreen> {
  bool _isLoading = true;
  bool _isSaving = false;

  final _controllers = <String, TextEditingController>{};

  @override
  void initState() {
    super.initState();
    final keys = [
      'apiKey', 'authDomain', 'projectId', 'storageBucket', 'messagingSenderId', 'appId', 'measurementId'
    ];
    for (var k in keys) {
      _controllers[k] = TextEditingController();
    }
    _fetchSetting();
  }

  Future<void> _fetchSetting() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/general-setting');
      final gs = res['data']?['general_setting'];
      if (gs != null && gs['firebase_config'] != null) {
        final config = gs['firebase_config'];
        _controllers.forEach((k, v) {
          v.text = config[k] ?? '';
        });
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
      final payload = <String, String>{};
      _controllers.forEach((k, v) => payload[k] = v.text);

      await api.post('/notification/push/setting', payload);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Push configuration updated')));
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
      appBar: AppBar(title: const Text('Push Notification (Firebase) Settings')),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            ..._controllers.entries.map((e) => Padding(
                  padding: const EdgeInsets.only(bottom: 16.0),
                  child: TextField(
                    controller: e.value,
                    decoration: InputDecoration(labelText: e.key),
                  ),
                )),
            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: _isSaving ? null : _saveSetting,
                child: _isSaving ? const CircularProgressIndicator(color: Colors.white) : const Text('Update Push Settings'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
