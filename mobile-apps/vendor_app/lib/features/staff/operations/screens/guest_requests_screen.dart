import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

// Group 9: rebuilt on the real staff guest-requests API. The old screen
// showed three invented guests (REQ-1092 Vikram Mehta, REQ-1093 Anita
// Roy, REQ-1094 David Miller) and its buttons only shuffled local state —
// the fake "Real-time status broadcasted" toast never touched the server.
// This lists live requests for the staff member's outlets
// (GET /guest-requests) and drives the real lifecycle through
// POST /guest-requests/status/{id} (1 Accepted, 2 In-Progress,
// 3 Completed, 4 Cancelled).
class GuestRequestsScreen extends StatefulWidget {
  const GuestRequestsScreen({super.key});

  @override
  State<GuestRequestsScreen> createState() => _GuestRequestsScreenState();
}

class _GuestRequestsScreenState extends State<GuestRequestsScreen> {
  final ApiClient _api = ApiClient();
  List<Map<String, dynamic>> _requests = [];
  bool _loading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/guest-requests');
      if (!mounted) return;
      setState(() {
        // The endpoint returns the paginator itself as `data`.
        _requests = asMapList(res);
        _loading = false;
        _error = null;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _error = e.toString();
      });
    }
  }

  Future<void> _setStatus(Map<String, dynamic> req, int status) async {
    try {
      await _api.post('/guest-requests/status/${req['id']}', {'status': status});
      if (mounted) await _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString())),
        );
      }
    }
  }

  String _ago(Map<String, dynamic> req) {
    final raw = req['created_at']?.toString();
    if (raw == null) return '';
    final at = DateTime.tryParse(raw);
    if (at == null) return '';
    final mins = DateTime.now().difference(at.toLocal()).inMinutes;
    if (mins < 1) return 'just now';
    if (mins < 60) return '$mins min ago';
    return '${mins ~/ 60}h ${mins % 60}m ago';
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Guest Operations & Requests Queue'),
        backgroundColor: MistralColors.ink2,
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh_rounded),
            tooltip: 'Refresh',
            onPressed: () => _fetch(),
          ),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Text(_error!, style: const TextStyle(color: MistralColors.muted)),
                      const SizedBox(height: 12),
                      ElevatedButton(onPressed: () => _fetch(), child: const Text('Retry')),
                    ],
                  ),
                )
              : _requests.isEmpty
                  ? const Center(child: Text('No guest requests right now.'))
                  : ListView.builder(
                      padding: const EdgeInsets.all(12),
                      itemCount: _requests.length,
                      itemBuilder: (context, idx) {
                        final req = _requests[idx];
                        final status = req['status']?.toString() ?? 'pending';

                        Color statusColor = switch (status) {
                          'pending' => MistralColors.red,
                          'assigned' => MistralColors.orange,
                          'in_progress' => MistralColors.blue,
                          'completed' => MistralColors.green,
                          'cancelled' => MistralColors.muted,
                          _ => MistralColors.muted,
                        };

                        String statusText = switch (status) {
                          'pending' => 'SUBMITTED (PENDING)',
                          'assigned' => 'ACCEPTED',
                          'in_progress' => 'IN-PROGRESS',
                          'completed' => 'COMPLETED',
                          'cancelled' => 'CANCELLED',
                          _ => status.toUpperCase(),
                        };

                        final staff = req['assigned_staff'];
                        final assignedTo = staff is Map
                            ? ((staff['firstname']?.toString() ?? '') +
                                    ' ' +
                                    (staff['lastname']?.toString() ?? ''))
                                .trim()
                            : '';

                        return Card(
                          margin: const EdgeInsets.only(bottom: 12),
                          elevation: 2,
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                          child: Padding(
                            padding: const EdgeInsets.all(14.0),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Row(
                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                  children: [
                                    Text(
                                      'REQ-${req['id']} • Room ${req['room_number'] ?? ''}',
                                      style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                                    ),
                                    Container(
                                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                      decoration: BoxDecoration(
                                        color: statusColor.withOpacity(0.12),
                                        borderRadius: BorderRadius.circular(8),
                                      ),
                                      child: Text(statusText,
                                          style: TextStyle(color: statusColor, fontWeight: FontWeight.bold, fontSize: 11)),
                                    ),
                                  ],
                                ),
                                const SizedBox(height: 6),
                                Text(
                                  '${req['guest_name'] ?? 'Room Guest'} • ${req['request_type'] ?? ''}',
                                  style: const TextStyle(fontSize: 14),
                                ),
                                if (req['notes'] != null && (req['notes'] as String).isNotEmpty)
                                  Padding(
                                    padding: const EdgeInsets.only(top: 4),
                                    child: Text(req['notes'].toString(),
                                        style: const TextStyle(color: MistralColors.muted, fontStyle: FontStyle.italic)),
                                  ),
                                const SizedBox(height: 4),
                                Text(
                                  '${_ago(req)} • Assigned: ${assignedTo.isNotEmpty ? assignedTo : 'Unassigned'}',
                                  style: const TextStyle(color: MistralColors.muted, fontSize: 12),
                                ),
                                const SizedBox(height: 10),
                                Wrap(
                                  spacing: 8,
                                  children: [
                                    if (status == 'pending')
                                      ElevatedButton(
                                        onPressed: () => _setStatus(req, 1),
                                        child: const Text('Accept'),
                                      ),
                                    if (status == 'assigned')
                                      ElevatedButton(
                                        onPressed: () => _setStatus(req, 2),
                                        child: const Text('Start Work'),
                                      ),
                                    if (status == 'in_progress')
                                      ElevatedButton(
                                        onPressed: () => _setStatus(req, 3),
                                        child: const Text('Mark Completed'),
                                      ),
                                    if (status != 'completed' && status != 'cancelled')
                                      TextButton(
                                        onPressed: () => _setStatus(req, 4),
                                        child: const Text('Cancel', style: TextStyle(color: MistralColors.red)),
                                      ),
                                  ],
                                ),
                              ],
                            ),
                          ),
                        );
                      },
                    ),
    );
  }
}
