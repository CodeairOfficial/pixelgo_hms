import 'dart:async';

import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

// Group 9: rebuilt on the real kitchen queue. The old screen showed three
// hardcoded tickets (KOT-8801/8802/8803, "Ramesh Waiter") and its buttons
// only shuffled local state — nothing ever reached the kitchen, and the
// kitchen never saw a real order. This lists live in_kitchen orders and
// moves each ticket Received -> Prepping -> Ready -> Served through the
// backend (POST status/{id}, POST {id}/complete).
class KdsScreen extends StatefulWidget {
  const KdsScreen({super.key});

  @override
  State<KdsScreen> createState() => _KdsScreenState();
}

class _KdsScreenState extends State<KdsScreen> {
  final ApiClient _api = ApiClient();
  List<Map<String, dynamic>> _tickets = [];
  bool _loading = true;
  String? _error;
  Timer? _refreshTimer;

  @override
  void initState() {
    super.initState();
    _fetch();
    // KDS is a live board: re-poll every 30s so new tickets appear
    // without a manual refresh.
    _refreshTimer = Timer.periodic(const Duration(seconds: 30), (_) {
      if (mounted) _fetch(silent: true);
    });
  }

  @override
  void dispose() {
    _refreshTimer?.cancel();
    super.dispose();
  }

  Future<void> _fetch({bool silent = false}) async {
    if (!silent) setState(() => _loading = true);
    try {
      final res = await _api.get('/restaurant/kitchen');
      if (!mounted) return;
      setState(() {
        _tickets = asMapList(res is Map ? res['orders'] : null);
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

  // kitchen_status (received/prepping/ready) -> the 1/2/3 the old UI used.
  // NULL reads as received: orders fired before the Group 9 migration.
  int _stageOf(Map<String, dynamic> t) {
    return switch (t['kitchen_status']?.toString()) {
      'prepping' => 2,
      'ready' => 3,
      _ => 1,
    };
  }

  String _ago(Map<String, dynamic> t) {
    final raw = t['in_kitchen_at']?.toString() ?? t['created_at']?.toString();
    if (raw == null) return '';
    final at = DateTime.tryParse(raw);
    if (at == null) return '';
    final mins = DateTime.now().difference(at.toLocal()).inMinutes;
    if (mins < 1) return 'just now';
    if (mins < 60) return '$mins min ago';
    return '${mins ~/ 60}h ${mins % 60}m ago';
  }

  String _place(Map<String, dynamic> t) {
    final table = t['table'];
    if (table is Map && table['name'] != null) return table['name'].toString();
    if (t['room_no_snapshot'] != null) return 'Room ${t['room_no_snapshot']}';
    return switch (t['mode']?.toString()) {
      'takeaway' => 'Takeaway',
      'room_delivery' => 'In-Room Dining',
      'in_stay' => 'In-Room Dining',
      _ => 'Dine-in',
    };
  }

  Future<void> _advance(Map<String, dynamic> ticket, int stage) async {
    try {
      if (stage < 3) {
        await _api.post('/restaurant/kitchen/status/${ticket['id']}', {
          'kitchen_status': stage == 1 ? 'prepping' : 'ready',
        });
      } else {
        await _api.post('/restaurant/kitchen/${ticket['id']}/complete', {});
      }
      if (mounted) await _fetch(silent: true);
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString())),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.steel950,
      appBar: AppBar(
        title: const Text('Kitchen Display System (KDS)'),
        backgroundColor: MistralColors.steel950,
        elevation: 0,
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh_rounded, color: MistralColors.yellow),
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
              : _tickets.isEmpty
                  ? const Center(
                      child: Text('No orders in the kitchen.',
                          style: TextStyle(color: MistralColors.muted)),
                    )
                  : Container(
                      padding: const EdgeInsets.all(12),
                      child: GridView.builder(
                        gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                          crossAxisCount: 2,
                          childAspectRatio: 0.85,
                          crossAxisSpacing: 12,
                          mainAxisSpacing: 12,
                        ),
                        itemCount: _tickets.length,
                        itemBuilder: (context, idx) {
                          final ticket = _tickets[idx];
                          final status = _stageOf(ticket);

                          Color headerColor = status == 1
                              ? MistralColors.red
                              : status == 2
                                  ? MistralColors.yellow
                                  : MistralColors.green;

                          String statusLabel = status == 1
                              ? 'RECEIVED'
                              : status == 2
                                  ? 'PREPPING...'
                                  : 'READY FOR PICKUP';

                          final items = asMapList(ticket['items']);
                          final guest = ticket['guest_name_snapshot']?.toString();

                          return Container(
                            decoration: BoxDecoration(
                              color: MistralColors.surface,
                              borderRadius: BorderRadius.circular(16),
                              border: Border.all(color: headerColor.withValues(alpha: 0.4), width: 1.5),
                            ),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Container(
                                  padding: const EdgeInsets.all(10),
                                  decoration: BoxDecoration(
                                    color: headerColor.withValues(alpha: 0.15),
                                    borderRadius: const BorderRadius.vertical(top: Radius.circular(16)),
                                    border: Border(bottom: BorderSide(color: headerColor)),
                                  ),
                                  child: Row(
                                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                    children: [
                                      Expanded(
                                        child: Text(
                                          'KOT-${ticket['id']} • ${_place(ticket)}',
                                          style: TextStyle(color: headerColor, fontWeight: FontWeight.bold, fontSize: 12),
                                          maxLines: 1,
                                          overflow: TextOverflow.ellipsis,
                                        ),
                                      ),
                                      Row(
                                        mainAxisSize: MainAxisSize.min,
                                        children: [
                                          Container(
                                            padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                                            decoration: BoxDecoration(
                                              color: headerColor.withValues(alpha: 0.2),
                                              borderRadius: BorderRadius.circular(4),
                                            ),
                                            child: Text(
                                              statusLabel,
                                              style: TextStyle(color: headerColor, fontWeight: FontWeight.bold, fontSize: 9),
                                            ),
                                          ),
                                          const SizedBox(width: 6),
                                          Text(
                                            _ago(ticket),
                                            style: const TextStyle(color: MistralColors.muted, fontSize: 10),
                                          ),
                                        ],
                                      ),
                                    ],
                                  ),
                                ),
                                if (guest != null && guest.isNotEmpty)
                                  Padding(
                                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                                    child: Text('Guest: $guest', style: const TextStyle(color: MistralColors.muted, fontSize: 11)),
                                  ),
                                const Divider(color: MistralColors.line),
                                Expanded(
                                  child: ListView.builder(
                                    padding: const EdgeInsets.symmetric(horizontal: 10),
                                    itemCount: items.length,
                                    itemBuilder: (c, i) {
                                      final item = items[i];
                                      final name = (item['item'] is Map
                                              ? item['item']['name']
                                              : null)
                                          ?.toString() ??
                                          'Item ${item['item_id'] ?? ''}';
                                      final variant = (item['variant'] is Map
                                              ? item['variant']['name']
                                              : null)
                                          ?.toString();
                                      return Padding(
                                        padding: const EdgeInsets.symmetric(vertical: 4),
                                        child: Text(
                                          '${item['qty'] ?? 1}x $name${variant != null ? ' ($variant)' : ''}',
                                          style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold, fontSize: 13),
                                        ),
                                      );
                                    },
                                  ),
                                ),
                                Container(
                                  padding: const EdgeInsets.all(8),
                                  child: ElevatedButton(
                                    style: ElevatedButton.styleFrom(
                                      backgroundColor: headerColor,
                                      minimumSize: const Size(double.infinity, 38),
                                    ),
                                    onPressed: () => _advance(ticket, status),
                                    child: Text(
                                      status == 1
                                          ? 'START PREPARATION'
                                          : status == 2
                                              ? 'MARK AS READY'
                                              : 'DISPATCH / SERVE',
                                      style: TextStyle(color: status == 2 ? MistralColors.ink : Colors.white, fontWeight: FontWeight.bold, fontSize: 11),
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          );
                        },
                      ),
                    ),
    );
  }
}
