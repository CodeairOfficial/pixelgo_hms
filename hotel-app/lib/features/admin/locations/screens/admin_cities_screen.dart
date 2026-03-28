import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminCitiesScreen extends StatefulWidget {
  const AdminCitiesScreen({super.key});

  @override
  State<AdminCitiesScreen> createState() => _AdminCitiesScreenState();
}

class _AdminCitiesScreenState extends State<AdminCitiesScreen> {
  bool _isLoading = true;
  List<dynamic> _cities = [];
  List<dynamic> _countries = [];

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  Future<void> _fetchData() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/city');
      
      setState(() {
        _cities = res['data']?['cities']?['data'] ?? [];
        _countries = res['data']?['countries'] ?? [];
      });
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  void _showCityDialog([Map<String, dynamic>? city]) {
    final isEditing = city != null;
    final nameCtrl = TextEditingController(text: city?['name'] ?? '');
    String? selectedCountryId = city != null ? city['country_id'].toString() : null;
    bool isPopular = city?['is_popular'] == 1;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(isEditing ? 'Edit City' : 'Add City'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    DropdownButtonFormField<String>(
                      decoration: const InputDecoration(labelText: 'Country'),
                      value: selectedCountryId,
                      items: _countries.map<DropdownMenuItem<String>>((c) {
                        return DropdownMenuItem<String>(
                          value: c['id'].toString(),
                          child: Text(c['name']),
                        );
                      }).toList(),
                      onChanged: (val) {
                        setDialogState(() => selectedCountryId = val);
                      },
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: nameCtrl,
                      decoration: const InputDecoration(labelText: 'City Name'),
                    ),
                    const SizedBox(height: 16),
                    SwitchListTile(
                      title: const Text('Is Popular?'),
                      value: isPopular,
                      onChanged: (val) => setDialogState(() => isPopular = val),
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
                    if (selectedCountryId == null || nameCtrl.text.isEmpty) {
                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please fill all required fields')));
                      return;
                    }
                    try {
                      final api = context.read<ApiClient>();
                      final endpoint = isEditing ? '/city/add/${city['id']}' : '/city/add';
                      await api.post(endpoint, {
                        'country_id': selectedCountryId,
                        'name': nameCtrl.text,
                        if (isPopular) 'is_popular': 'on',
                      });
                      if (mounted) {
                        Navigator.pop(context);
                        _fetchData();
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
            );
          },
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }

    return Scaffold(
      appBar: AppBar(
        title: const Text('Manage Cities'),
        actions: [
          IconButton(
            icon: const Icon(Icons.add),
            onPressed: () => _showCityDialog(),
          ),
        ],
      ),
      body: ListView.builder(
        itemCount: _cities.length,
        itemBuilder: (context, index) {
          final city = _cities[index];
          final country = city['country']?['name'] ?? 'Unknown';

          return Card(
            margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            child: ListTile(
              title: Text(city['name'] ?? ''),
              subtitle: Text('Country: $country | Popular: ${city['is_popular'] == 1 ? "Yes" : "No"}'),
              trailing: IconButton(
                icon: const Icon(Icons.edit, color: Colors.blue),
                onPressed: () => _showCityDialog(city),
              ),
            ),
          );
        },
      ),
    );
  }
}
