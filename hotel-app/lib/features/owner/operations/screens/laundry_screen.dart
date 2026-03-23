import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class LaundryScreen extends StatefulWidget {
  const LaundryScreen({super.key});

  @override
  State<LaundryScreen> createState() => _LaundryScreenState();
}

class _LaundryScreenState extends State<LaundryScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _laundryItems = [];

  @override
  void initState() {
    super.initState();
    _fetchLaundry();
  }

  Future<void> _fetchLaundry() async {
    try {
      final response = await _api.get('/operations/operations-api/laundry'); // Adjust endpoint if needed
      if (mounted) {
        setState(() {
          _laundryItems = response['data'] ?? response['laundry'] ?? [];
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        // Silently handle if endpoint doesn't exist yet for this mock
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () {},
        child: const Icon(Icons.add),
      ),
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Laundry Services', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: _laundryItems.isEmpty
                    ? const Center(child: Text('No laundry records found.'))
                    : ListView.separated(
                        itemCount: _laundryItems.length,
                        separatorBuilder: (context, index) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          final item = _laundryItems[index];
                          return ListTile(
                            leading: const CircleAvatar(
                              backgroundColor: Colors.blueAccent,
                              child: Icon(Icons.local_laundry_service, color: Colors.white),
                            ),
                            title: Text('Room ${item['room_number'] ?? 'N/A'}'),
                            subtitle: Text('Items: ${item['item_count'] ?? 0}'),
                            trailing: const Icon(Icons.chevron_right),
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
