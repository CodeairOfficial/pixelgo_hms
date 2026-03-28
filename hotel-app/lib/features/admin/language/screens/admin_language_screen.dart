import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class AdminLanguageScreen extends StatefulWidget {
  const AdminLanguageScreen({super.key});

  @override
  State<AdminLanguageScreen> createState() => _AdminLanguageScreenState();
}

class _AdminLanguageScreenState extends State<AdminLanguageScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _languages = [];

  @override
  void initState() {
    super.initState();
    _fetchLanguages();
  }

  Future<void> _fetchLanguages() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/language/');
      if (mounted) {
        setState(() {
          _languages = res['languages'] ?? [];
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

  void _showForm([dynamic lang]) {
    final nameCtrl = TextEditingController(text: lang?['name'] ?? '');
    final codeCtrl = TextEditingController(text: lang?['code'] ?? '');
    bool isDefault = lang?['is_default'] == 1;

    showDialog(
      context: context,
      builder: (ctx) => StatefulBuilder(
        builder: (context, setStateDialog) => AlertDialog(
          title: Text(lang == null ? 'Add Language' : 'Edit Language'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Language Name')),
              TextField(
                controller: codeCtrl,
                decoration: const InputDecoration(labelText: 'Language Code (e.g. en)'),
                enabled: lang == null, // Code cannot be changed once set
              ),
              SwitchListTile(
                title: const Text('Set as Default'),
                value: isDefault,
                onChanged: (v) => setStateDialog(() => isDefault = v),
              ),
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                Navigator.pop(ctx);
                try {
                  final data = {
                    'name': nameCtrl.text,
                    'code': codeCtrl.text,
                    if (isDefault) 'is_default': '1',
                  };
                  if (lang == null) {
                    await _api.post('/language/store', data);
                  } else {
                    await _api.post('/language/update/${lang['id']}', data);
                  }
                  _fetchLanguages();
                } catch (e) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                }
              },
              child: const Text('Save'),
            ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showForm(),
        child: const Icon(Icons.add),
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _languages.isEmpty
              ? const Center(child: Text('No languages found'))
              : ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: _languages.length,
                  itemBuilder: (context, index) {
                    final lang = _languages[index];
                    final isDefault = lang['is_default'] == 1;
                    return Card(
                      child: ListTile(
                        leading: CircleAvatar(
                          backgroundColor: Colors.blue.shade100,
                          child: Text((lang['code'] ?? '').toString().toUpperCase(), style: const TextStyle(color: Colors.blue)),
                        ),
                        title: Text(lang['name'] ?? 'Language'),
                        subtitle: isDefault ? const Text('Default Language', style: TextStyle(color: Colors.green)) : null,
                        trailing: IconButton(
                          icon: const Icon(Icons.edit, color: Colors.blue),
                          onPressed: () => _showForm(lang),
                        ),
                      ),
                    );
                  },
                ),
    );
  }
}