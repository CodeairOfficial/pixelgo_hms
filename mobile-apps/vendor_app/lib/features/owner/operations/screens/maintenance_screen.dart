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

  void _showCreateForm() {
    final issueCtrl = TextEditingController();
    final assetCtrl = TextEditingController();
    String severity = 'medium';

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setSheet) => Padding(
          padding: EdgeInsets.only(
            left: 16,
            right: 16,
            top: 16,
            bottom: 16 + MediaQuery.of(ctx).viewInsets.bottom,
          ),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text('New Maintenance Request', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
              const SizedBox(height: 12),
              TextField(
                controller: issueCtrl,
                decoration: const InputDecoration(labelText: 'Issue *', border: OutlineInputBorder()),
              ),
              const SizedBox(height: 12),
              TextField(
                controller: assetCtrl,
                decoration: const InputDecoration(labelText: 'Asset (optional)', border: OutlineInputBorder()),
              ),
              const SizedBox(height: 12),
              DropdownButtonFormField<String>(
                initialValue: severity,
                decoration: const InputDecoration(labelText: 'Severity *', border: OutlineInputBorder()),
                items: const ['low', 'medium', 'high', 'critical']
                    .map((s) => DropdownMenuItem(value: s, child: Text(s)))
                    .toList(),
                onChanged: (v) => setSheet(() => severity = v ?? 'medium'),
              ),
              const SizedBox(height: 16),
              Row(children: [
                Expanded(child: TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel'))),
                const SizedBox(width: 8),
                Expanded(child: ElevatedButton(
                  onPressed: () async {
                    if (issueCtrl.text.trim().isEmpty) {
                      ScaffoldMessenger.of(ctx).showSnackBar(
                        const SnackBar(content: Text('Issue is required.')),
                      );
                      return;
                    }
                    try {
                      await _api.post('/maintenance', {
                        'issue': issueCtrl.text.trim(),
                        if (assetCtrl.text.trim().isNotEmpty) 'asset': assetCtrl.text.trim(),
                        'severity': severity,
                      });
                      if (!ctx.mounted) return;
                      Navigator.pop(ctx);
                      _fetchRequests(refresh: true);
                      ScaffoldMessenger.of(context).showSnackBar(
                        const SnackBar(content: Text('Maintenance request created.')),
                      );
                    } catch (e) {
                      if (!ctx.mounted) return;
                      ScaffoldMessenger.of(ctx).showSnackBar(SnackBar(content: Text('Create failed: $e')));
                    }
                  },
                  child: const Text('Create'),
                )),
              ]),
            ],
          ),
        ),
      ),
    );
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
        onPressed: _showCreateForm,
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
