import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class MaintenanceScreen extends StatefulWidget {
  const MaintenanceScreen({super.key});

  @override
  State<MaintenanceScreen> createState() => _MaintenanceScreenState();
}

class _MaintenanceScreenState extends State<MaintenanceScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _requests = [];

  @override
  void initState() {
    super.initState();
    _fetchRequests();
  }

  Future<void> _fetchRequests() async {
    try {
      final response = await _api.get('/maintenance'); // Assuming from api_owner.php
      if (mounted) {
        setState(() {
          _requests = response['data'] ?? response['requests'] ?? [];
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
      }
    }
  }

  Color _getStatusColor(String? status) {
    switch (status?.toLowerCase()) {
      case 'pending': return Colors.orange;
      case 'in_progress': return Colors.blue;
      case 'resolved': return Colors.green;
      default: return Colors.grey;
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
            const Text('Maintenance Requests', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: _requests.isEmpty
                    ? const Center(child: Text('No maintenance requests found.'))
                    : ListView.separated(
                        itemCount: _requests.length,
                        separatorBuilder: (context, index) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          final req = _requests[index];
                          final status = req['status']?.toString() ?? 'unknown';
                          return ListTile(
                            leading: CircleAvatar(
                              backgroundColor: _getStatusColor(status).withOpacity(0.2),
                              child: Icon(Icons.build, color: _getStatusColor(status)),
                            ),
                            title: Text(req['issue'] ?? 'Unknown Issue'),
                            subtitle: Text('Room/Area: ${req['location'] ?? 'N/A'}'),
                            trailing: Chip(
                              label: Text(status.toUpperCase(), style: const TextStyle(color: Colors.white, fontSize: 10)),
                              backgroundColor: _getStatusColor(status),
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
