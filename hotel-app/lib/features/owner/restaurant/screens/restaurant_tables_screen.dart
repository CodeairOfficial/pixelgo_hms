import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantTablesScreen extends StatefulWidget {
  const RestaurantTablesScreen({super.key});

  @override
  State<RestaurantTablesScreen> createState() => _RestaurantTablesScreenState();
}

class _RestaurantTablesScreenState extends State<RestaurantTablesScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _tables = [];
  List<dynamic> _areas = [];

  @override
  void initState() {
    super.initState();
    _fetchTables();
  }

  Future<void> _fetchTables() async {
    try {
      final response = await _api.get('/restaurant/table');
      if (mounted) {
        setState(() {
          _tables = response['tables']['data'] ?? response['tables'] ?? [];
          _areas = response['areas'] ?? [];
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

  void _showTableForm({dynamic table}) {
    final nameController = TextEditingController(text: table?['name']);
    final capacityController = TextEditingController(text: table?['capacity']?.toString());
    String? selectedArea = table?['restaurant_area_id']?.toString();
    bool isActive = table?['status'] == 1 || table == null;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(table == null ? 'Add Table' : 'Edit Table'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    TextField(
                      controller: nameController,
                      decoration: const InputDecoration(labelText: 'Table Name/Number', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: capacityController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(labelText: 'Capacity', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    DropdownButtonFormField<String>(
                      isExpanded: true,
                      value: selectedArea,
                      hint: const Text('Select Area'),
                      items: _areas.map((area) {
                        return DropdownMenuItem<String>(
                          value: area['id'].toString(),
                          child: Text(area['name']),
                        );
                      }).toList(),
                      onChanged: (val) => setDialogState(() => selectedArea = val),
                    ),
                    const SizedBox(height: 16),
                    SwitchListTile(
                      title: const Text('Active Status'),
                      value: isActive,
                      onChanged: (val) => setDialogState(() => isActive = val),
                    ),
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
                ElevatedButton(
                  onPressed: () async {
                    if (selectedArea == null) {
                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please select an area')));
                      return;
                    }
                    try {
                      final endpoint = table == null ? '/restaurant/table/save' : '/restaurant/table/save/${table['id']}';
                      await _api.post(endpoint, {
                        'name': nameController.text,
                        'capacity': capacityController.text,
                        'restaurant_area_id': selectedArea,
                        'status': isActive ? 1 : 0,
                      });
                      if (context.mounted) {
                        Navigator.pop(context);
                        _fetchTables();
                      }
                    } catch (e) {
                      if (context.mounted) {
                        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                      }
                    }
                  },
                  child: const Text('Save'),
                ),
              ],
            );
          }
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _showTableForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Manage Tables', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _tables.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final table = _tables[index];
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: table['status'] == 1 ? Colors.green.shade100 : Colors.red.shade100,
                        child: Icon(Icons.table_restaurant, color: table['status'] == 1 ? Colors.green : Colors.red),
                      ),
                      title: Text(table['name'] ?? 'Unnamed Table'),
                      subtitle: Text('Capacity: ${table['capacity'] ?? 0} • Area: ${table['area']?['name'] ?? 'N/A'}'),
                      trailing: IconButton(
                        icon: const Icon(Icons.edit, color: Colors.blue),
                        onPressed: () => _showTableForm(table: table),
                      ),
                    );
                  },
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
