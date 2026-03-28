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
    setState(() {
      _isLoading = true;
    });

    try {
      final response = await _api.get('/operations/laundry');
      if (mounted) {
        setState(() {
          _laundryItems = response['orders'] ?? [];
          _isLoading = false;
        });
      }
    } catch (e) {
      // If endpoint fails, show error instead of silent mock
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Failed to fetch laundry: $e')),
        );
        setState(() => _isLoading = false);
      }
    }
  }

  void _updateStatus(int id, String newStatus) async {
    try {
      await _api.postRaw('/api/owner/operations/laundry/$id/status', {'status': newStatus});
      _fetchLaundry(); // Refresh list
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Status updated successfully')),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Failed to update status: $e')),
        );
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
