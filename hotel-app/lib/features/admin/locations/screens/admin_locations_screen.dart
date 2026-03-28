import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminLocationsScreen extends StatefulWidget {
  const AdminLocationsScreen({super.key});

  @override
  State<AdminLocationsScreen> createState() => _AdminLocationsScreenState();
}

class _AdminLocationsScreenState extends State<AdminLocationsScreen> {
  bool _isLoading = true;
  List<dynamic> _locations = [];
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
      final res = await api.get('/location');
      
      setState(() {
        _locations = res['data']?['locations']?['data'] ?? [];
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

  List<dynamic> _getCitiesForCountry(String countryId) {
    try {
      final country = _countries.firstWhere((c) => c['id'].toString() == countryId);
      return country['cities'] ?? [];
    } catch (e) {
      return [];
    }
  }

  void _showLocationDialog([Map<String, dynamic>? location]) {
    final isEditing = location != null;
    final nameCtrl = TextEditingController(text: location?['name'] ?? '');
    
    String? selectedCountryId = location != null && location['city'] != null ? location['city']['country_id']?.toString() : null;
    String? selectedCityId = location != null ? location['city_id'].toString() : null;
    bool isPopular = location?['is_popular'] == 1;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            final availableCities = selectedCountryId != null ? _getCitiesForCountry(selectedCountryId!) : [];

            return AlertDialog(
              title: Text(isEditing ? 'Edit Location' : 'Add Location'),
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
                        setDialogState(() {
                          selectedCountryId = val;
                          selectedCityId = null; // Reset city when country changes
                        });
                      },
                    ),
                    const SizedBox(height: 16),
                    DropdownButtonFormField<String>(
                      decoration: const InputDecoration(labelText: 'City'),
                      value: selectedCityId,
                      items: availableCities.map<DropdownMenuItem<String>>((c) {
                        return DropdownMenuItem<String>(
                          value: c['id'].toString(),
                          child: Text(c['name']),
                        );
                      }).toList(),
                      onChanged: selectedCountryId == null ? null : (val) {
                        setDialogState(() => selectedCityId = val);
                      },
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: nameCtrl,
                      decoration: const InputDecoration(labelText: 'Location Name'),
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
                    if (selectedCityId == null || nameCtrl.text.isEmpty) {
                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please select a city and enter a name')));
                      return;
                    }
                    try {
                      final api = context.read<ApiClient>();
                      final endpoint = isEditing ? '/location/add/${location['id']}' : '/location/add';
                      await api.post(endpoint, {
                        'city_id': selectedCityId,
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
        title: const Text('Manage Locations'),
        actions: [
          IconButton(
            icon: const Icon(Icons.add),
            onPressed: () => _showLocationDialog(),
          ),
        ],
      ),
      body: ListView.builder(
        itemCount: _locations.length,
        itemBuilder: (context, index) {
          final loc = _locations[index];
          final city = loc['city']?['name'] ?? 'Unknown';
          final country = loc['city']?['country']?['name'] ?? 'Unknown';

          return Card(
            margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            child: ListTile(
              title: Text(loc['name'] ?? ''),
              subtitle: Text('$city, $country | Popular: ${loc['is_popular'] == 1 ? "Yes" : "No"}'),
              trailing: IconButton(
                icon: const Icon(Icons.edit, color: Colors.blue),
                onPressed: () => _showLocationDialog(loc),
              ),
            ),
          );
        },
      ),
    );
  }
}
