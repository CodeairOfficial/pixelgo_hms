import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class MaintenanceScreen extends StatefulWidget {
  const MaintenanceScreen({super.key});

  @override
  State<MaintenanceScreen> createState() => _MaintenanceScreenState();
}

class _MaintenanceScreenState extends State<MaintenanceScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  bool _loadingMore = false;
  List<dynamic> _requests = [];
  int _page = 1;
  bool _hasMore = true;

  @override
  void initState() {
    super.initState();
    _fetchRequests();
  }

  Future<void> _fetchRequests({bool refresh = false}) async {
    if (_loadingMore) return;
    if (refresh) {
      _page = 1;
      _hasMore = true;
    }
    if (!_hasMore) return;
    try {
      if (!refresh && !_isLoading) setState(() => _loadingMore = true);
      final response = await _api.get('/maintenance?page=$_page');
      final next = response['tickets']?['data'] ?? response['tickets'] ?? [];
      if (mounted) {
        setState(() {
          if (_page == 1) {
            _requests = next;
          } else {
            _requests.addAll(next);
          }
          final lastPage = response['tickets']?['last_page'];
          if (lastPage is int) {
            _hasMore = _page < lastPage;
          } else {
            _hasMore = next.isNotEmpty;
          }
          _page += 1;
          _isLoading = false;
          _loadingMore = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _isLoading = false;
          _loadingMore = false;
        });
      }
    }
  }

  Color _getStatusColor(String? status) {
    switch (status?.toLowerCase()) {
      case 'pending': return MistralColors.orange;
      case 'in_progress': return MistralColors.blue;
      case 'resolved': return MistralColors.green;
      default: return MistralColors.muted;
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
                    : RefreshIndicator(
                        onRefresh: () => _fetchRequests(refresh: true),
                        child: ListView.separated(
                          itemCount: _requests.length + (_hasMore ? 1 : 0),
                          separatorBuilder: (context, index) => const Divider(height: 1),
                          itemBuilder: (context, index) {
                            if (index >= _requests.length) {
                              return Padding(
                                padding: const EdgeInsets.all(16),
                                child: Center(
                                  child: _loadingMore
                                      ? const CircularProgressIndicator()
                                      : OutlinedButton(
                                          onPressed: () => _fetchRequests(),
                                          child: const Text('Load more'),
                                        ),
                                ),
                              );
                            }
                            final req = _requests[index];
                            final status = req['status']?.toString() ?? 'unknown';
                            return ListTile(
                              leading: CircleAvatar(
                                backgroundColor: _getStatusColor(status).withOpacity(0.2),
                                child: Icon(Icons.build, color: _getStatusColor(status)),
                              ),
                              title: Text(req['issue'] ?? 'Unknown Issue'),
                              subtitle: Text('Asset: ${req['asset'] ?? 'N/A'}'),
                              trailing: Chip(
                                label: Text(status.toUpperCase(), style: const TextStyle(color: MistralColors.ink, fontSize: 10)),
                                backgroundColor: _getStatusColor(status),
                              ),
                            );
                          },
                        ),
                      ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
