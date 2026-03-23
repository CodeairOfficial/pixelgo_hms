import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class EventVenuesScreen extends StatefulWidget {
  const EventVenuesScreen({super.key});

  @override
  State<EventVenuesScreen> createState() => _EventVenuesScreenState();
}

class _EventVenuesScreenState extends State<EventVenuesScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _venues = [];

  @override
  void initState() {
    super.initState();
    _fetchVenues();
  }

  Future<void> _fetchVenues() async {
    try {
      final response = await _api.get('/features/events/venues');
      if (mounted) {
        setState(() {
          _venues = response['venues']['data'] ?? response['venues'] ?? [];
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

  void _showVenueForm({dynamic venue}) {
    final nameController = TextEditingController(text: venue?['name']);
    final priceController = TextEditingController(text: venue?['price']?.toString());
    final capacityController = TextEditingController(text: venue?['capacity']?.toString());
    bool isActive = venue?['status'] == 1 || venue == null;

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: Text(venue == null ? 'Add Venue' : 'Edit Venue'),
              content: SingleChildScrollView(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    TextField(
                      controller: nameController,
                      decoration: const InputDecoration(labelText: 'Venue Name', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: priceController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(labelText: 'Price', border: OutlineInputBorder()),
                    ),
                    const SizedBox(height: 16),
                    TextField(
                      controller: capacityController,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(labelText: 'Capacity', border: OutlineInputBorder()),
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
                    // Assuming store/update endpoint works this way
                    try {
                      final endpoint = venue == null ? '/features/events/venues/store' : '/features/events/venues/update/${venue['id']}';
                      await _api.post(endpoint, {
                        'name': nameController.text,
                        'price': priceController.text,
                        'capacity': capacityController.text,
                        'status': isActive ? 1 : 0,
                      });
                      if (context.mounted) {
                        Navigator.pop(context);
                        _fetchVenues();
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
        onPressed: () => _showVenueForm(),
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Manage Venues', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _venues.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final venue = _venues[index];
                    return ListTile(
                      leading: CircleAvatar(
                        backgroundColor: venue['status'] == 1 ? Colors.green.shade100 : Colors.red.shade100,
                        child: Icon(Icons.location_on, color: venue['status'] == 1 ? Colors.green : Colors.red),
                      ),
                      title: Text(venue['name'] ?? 'Unnamed Venue'),
                      subtitle: Text('Capacity: ${venue['capacity'] ?? 'N/A'} • Price: \$${venue['price'] ?? '0.00'}'),
                      trailing: IconButton(
                        icon: const Icon(Icons.edit, color: Colors.blue),
                        onPressed: () => _showVenueForm(venue: venue),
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
