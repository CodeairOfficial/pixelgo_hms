import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class LaundryScreen extends StatefulWidget {
  const LaundryScreen({super.key});

  @override
  State<LaundryScreen> createState() => _LaundryScreenState();
}

class _LaundryScreenState extends State<LaundryScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _laundryItems = [];
  String? _statusFilter;

  static const _statuses = ['Pending', 'Processing', 'Ready', 'Delivered'];

  @override
  void initState() {
    super.initState();
    _fetchLaundry();
  }

  Future<void> _fetchLaundry() async {
    setState(() => _isLoading = true);
    try {
      final response = await _api.get('/operations/laundry');
      if (mounted) {
        var items = (response['orders'] as List? ?? []);
        if (_statusFilter != null && _statusFilter!.isNotEmpty) {
          items = items.where((o) => o['status'] == _statusFilter).toList();
        }
        setState(() {
          _laundryItems = items;
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Failed to fetch laundry: $e')),
        );
        setState(() => _isLoading = false);
      }
    }
  }

  Future<void> _updateStatus(int id, String newStatus) async {
    try {
      await _api.post('/operations/laundry/$id/status', {'status': newStatus});
      _fetchLaundry();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Status updated'), backgroundColor: MistralColors.green),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Failed: $e'), backgroundColor: MistralColors.red),
        );
      }
    }
  }

  Color _statusColor(String status) {
    switch (status) {
      case 'Pending':    return MistralColors.orange;
      case 'Processing': return MistralColors.blue;
      case 'Ready':      return MistralColors.green;
      case 'Delivered':  return MistralColors.muted;
      default:           return MistralColors.muted;
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                const Expanded(child: Text('Laundry Services', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold))),
                IconButton(icon: const Icon(Icons.refresh), onPressed: _fetchLaundry),
              ],
            ),
            const SizedBox(height: 12),
            SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              child: Row(
                children: [
                  FilterChip(
                    label: const Text('All'),
                    selected: _statusFilter == null,
                    onSelected: (_) { setState(() => _statusFilter = null); _fetchLaundry(); },
                  ),
                  const SizedBox(width: 8),
                  ..._statuses.map((s) => Padding(
                    padding: const EdgeInsets.only(right: 8),
                    child: FilterChip(
                      label: Text(s),
                      selected: _statusFilter == s,
                      selectedColor: _statusColor(s).withOpacity(0.2),
                      onSelected: (_) {
                        setState(() => _statusFilter = _statusFilter == s ? null : s);
                        _fetchLaundry();
                      },
                    ),
                  )),
                ],
              ),
            ),
            const SizedBox(height: 16),
            Expanded(
              child: _laundryItems.isEmpty
                  ? const Center(child: Text('No laundry records found.'))
                  : ListView.separated(
                      itemCount: _laundryItems.length,
                      separatorBuilder: (_, __) => const Divider(height: 1),
                      itemBuilder: (context, index) {
                        final item = _laundryItems[index];
                        final status = item['status']?.toString() ?? 'Pending';
                        final roomNum = item['room']?['room_number'] ?? item['room_id']?.toString() ?? 'N/A';
                        final itemCount = item['item_count'] ?? item['items_count'] ?? item['total_items'] ?? 0;
                        final nextStatus = _statuses.indexOf(status) < _statuses.length - 1
                            ? _statuses[_statuses.indexOf(status) + 1]
                            : null;

                        return Card(
                          margin: const EdgeInsets.symmetric(vertical: 4),
                          child: ListTile(
                            leading: CircleAvatar(
                              backgroundColor: _statusColor(status).withOpacity(0.1),
                              child: Icon(Icons.local_laundry_service, color: _statusColor(status)),
                            ),
                            title: Text('Room $roomNum'),
                            subtitle: Text('Items: $itemCount  •  $status'),
                            trailing: Row(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                  decoration: BoxDecoration(
                                    color: _statusColor(status).withOpacity(0.1),
                                    borderRadius: BorderRadius.circular(8),
                                  ),
                                  child: Text(status, style: TextStyle(color: _statusColor(status), fontSize: 12, fontWeight: FontWeight.bold)),
                                ),
                                if (nextStatus != null) ...[
                                  const SizedBox(width: 8),
                                  IconButton(
                                    icon: Icon(Icons.arrow_forward, color: _statusColor(nextStatus)),
                                    tooltip: 'Mark as $nextStatus',
                                    onPressed: () => _updateStatus(item['id'], nextStatus),
                                  ),
                                ],
                              ],
                            ),
                          ),
                        );
                      },
                    ),
            ),
          ],
        ),
      ),
    );
  }
}
