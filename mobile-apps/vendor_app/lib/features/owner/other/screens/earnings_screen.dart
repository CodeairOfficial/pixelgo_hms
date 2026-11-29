import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../../other/screens/withdraw_screen.dart';

/// Phase 8 (A5): marketplace earnings + payout schedule.
///
/// Reads the real settlement rows the split builder wrote at checkout:
///   GET /earnings          — per-booking split rows + effective rate
///   GET /payout-schedule   — weekly (Monday) payout buckets
/// Withdraw itself stays on the existing Withdraw screen.
class EarningsScreen extends StatefulWidget {
  const EarningsScreen({super.key});

  @override
  State<EarningsScreen> createState() => _EarningsScreenState();
}

class _EarningsScreenState extends State<EarningsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<dynamic> _rows = [];
  Map<String, dynamic> _totals = {};
  Map<String, dynamic> _commission = {};
  Map<String, dynamic> _schedule = {};

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _loadError = null;
    });
    try {
      final earnings = await _api.get('/earnings');
      final payout = await _api.get('/payout-schedule');
      if (!mounted) return;
      final e = earnings is Map ? earnings : {};
      final p = payout is Map ? payout : {};
      final page = e['earnings'];
      setState(() {
        _rows = page is Map ? ((page['data'] as List?) ?? []) : [];
        _totals =
            (e['totals'] as Map?)?.map((k, v) => MapEntry(k.toString(), v)) ??
            {};
        _commission =
            (e['effective_commission'] as Map?)?.map(
              (k, v) => MapEntry(k.toString(), v),
            ) ??
            {};
        _schedule =
            (p['schedule'] as Map?)?.map((k, v) => MapEntry(k.toString(), v)) ??
            {};
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _loadError = e.toString();
      });
    }
  }

  String _money(dynamic v) {
    final n = double.tryParse(v?.toString() ?? '') ?? 0;
    return '₹${n.toStringAsFixed(2)}';
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    if (_loadError != null) {
      return Center(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Text('Could not load earnings: $_loadError'),
            const SizedBox(height: 12),
            ElevatedButton(onPressed: _fetch, child: const Text('Retry')),
          ],
        ),
      );
    }
    final upcoming = (_schedule['upcoming'] as List?) ?? [];
    return Scaffold(
      body: RefreshIndicator(
        onRefresh: _fetch,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            const Text(
              'Earnings',
              style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 12),
            Card(
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Next payout: ${_schedule['next_payout_date'] ?? '—'}',
                      style: const TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      'Upcoming: ${_money(_schedule['upcoming_amount'])} '
                      '(weekly, Monday)',
                    ),
                    Text(
                      'Commission: ${_commission['value'] ?? ''}'
                      '${_commission['type'] == 'percentage' ? '%' : ''} '
                      '(${_commission['source'] ?? 'global'})',
                    ),
                    Text(
                      'Settled so far: ${_money(_totals['gross'])} · '
                      'Fees: ${_money(_totals['platform_fee'])}',
                    ),
                    const SizedBox(height: 12),
                    Row(
                      children: [
                        Expanded(
                          child: ElevatedButton(
                            onPressed: () => Navigator.push(
                              context,
                              MaterialPageRoute(
                                builder: (_) => const WithdrawScreen(),
                              ),
                            ),
                            child: const Text('Withdraw'),
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 16),
            if (upcoming.isNotEmpty) ...[
              const Text(
                'Payout schedule',
                style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
              ),
              const SizedBox(height: 8),
              ...upcoming.map((w) {
                final week = Map<String, dynamic>.from(w as Map);
                return Card(
                  child: ListTile(
                    title: Text(
                      'Week ${week['week_start']} – ${week['week_end']}',
                    ),
                    subtitle: Text(
                      'Pays ${week['payout_date']} · '
                      '${week['transfers']} transfers',
                    ),
                    trailing: Text(
                      _money(week['gross']),
                      style: const TextStyle(fontWeight: FontWeight.bold),
                    ),
                  ),
                );
              }),
              const SizedBox(height: 16),
            ],
            const Text(
              'Settlements',
              style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
            ),
            const SizedBox(height: 8),
            if (_rows.isEmpty)
              const Card(child: ListTile(title: Text('No settlements yet.')))
            else
              ..._rows.map((r) {
                final row = Map<String, dynamic>.from(r as Map);
                return Card(
                  child: ListTile(
                    title: Text(
                      '${row['booking_number'] ?? ''} · ${row['channel'] ?? ''}',
                    ),
                    subtitle: Text(
                      '${row['date'] ?? ''} · ${row['status'] ?? ''}'
                      ' · Fee ${_money(row['platform_fee'])}',
                    ),
                    trailing: Text(
                      _money(row['amount']),
                      style: const TextStyle(fontWeight: FontWeight.bold),
                    ),
                  ),
                );
              }),
          ],
        ),
      ),
    );
  }
}
