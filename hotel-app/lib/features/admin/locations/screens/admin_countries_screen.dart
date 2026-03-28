import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminCountriesScreen extends StatefulWidget {
  const AdminCountriesScreen({super.key});

  @override
  State<AdminCountriesScreen> createState() => _AdminCountriesScreenState();
}

class _AdminCountriesScreenState extends State<AdminCountriesScreen> {
  bool _isLoading = true;
  List<dynamic> _countries = [];

  @override
  void initState() {
    super.initState();
    _fetchCountries();
  }

  Future<void> _fetchCountries() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/country/all');
      if (res['data']?['countries']?['data'] != null) {
        setState(() {
          _countries = res['data']['countries']['data'];
        });
      } else if (res['data']?['countries'] != null) {
        // Fallback if not paginated or different format
        setState(() {
          _countries = res['data']['countries'] is List ? res['data']['countries'] : res['data']['countries']['data'] ?? [];
        });
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  Future<void> _toggleStatus(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/country/status/update/$id', {});
      _fetchCountries();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error toggling status: $e')));
      }
    }
  }

  void _showCountryDialog([Map<String, dynamic>? country]) {
    final isEditing = country != null;
    final nameCtrl = TextEditingController(text: country?['name'] ?? '');
    final codeCtrl = TextEditingController(text: country?['code'] ?? '');
    final dialCodeCtrl = TextEditingController(text: country?['dial_code'] ?? '');

    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: Text(isEditing ? 'Edit Country' : 'Add Country'),
        content: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(
                controller: nameCtrl,
                decoration: const InputDecoration(labelText: 'Country Name'),
              ),
              const SizedBox(height: 16),
              TextField(
                controller: codeCtrl,
                decoration: const InputDecoration(labelText: 'Country Code (e.g., US)'),
              ),
              const SizedBox(height: 16),
              TextField(
                controller: dialCodeCtrl,
                decoration: const InputDecoration(labelText: 'Dial Code (e.g., +1)'),
              ),
            ],
          ),
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Cancel'),
          ),
          ElevatedButton(
            onPressed: () async {
              try {
                final api = context.read<ApiClient>();
                final endpoint = isEditing ? '/country/add/${country['id']}' : '/country/add';
                await api.post(endpoint, {
                  'name': nameCtrl.text,
                  'code': codeCtrl.text,
                  'dial_code': dialCodeCtrl.text,
                });
                if (mounted) {
                  Navigator.pop(context);
                  _fetchCountries();
                }
              } catch (e) {
                if (mounted) {
                  ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error saving: $e')));
                }
              }
            },
            child: const Text('Save'),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }

    return Scaffold(
      appBar: AppBar(
        title: const Text('Manage Countries'),
        actions: [
          IconButton(
            icon: const Icon(Icons.add),
            onPressed: () => _showCountryDialog(),
          ),
        ],
      ),
      body: ListView.builder(
        itemCount: _countries.length,
        itemBuilder: (context, index) {
          final country = _countries[index];
          final isActive = country['status'] == 1;

          return Card(
            margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            child: ListTile(
              title: Text(country['name'] ?? ''),
              subtitle: Text('Code: ${country['code']} | Dial: ${country['dial_code']} | Cities: ${country['total_city'] ?? 0}'),
              trailing: Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  IconButton(
                    icon: const Icon(Icons.edit, color: Colors.blue),
                    onPressed: () => _showCountryDialog(country),
                  ),
                  Switch(
                    value: isActive,
                    onChanged: (val) => _toggleStatus(country['id']),
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }
}
