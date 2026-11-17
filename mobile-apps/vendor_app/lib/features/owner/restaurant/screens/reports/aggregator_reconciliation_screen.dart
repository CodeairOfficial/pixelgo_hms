import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Sprint 5.2 — Petpooja-style aggregator reconciliation.
///
/// Cross-checks contracted commission % (from `restaurant_order_channels`)
/// against actual commission deducted by the aggregator (from
/// `restaurant_orders.channel_commission`). Variance > ±0.5% is flagged.
///
/// This screen does the cross-walk client-side using the existing
/// `/restaurant/order` listing — no backend endpoint added; data already
/// flows. If you later add a dedicated server endpoint, swap the source.
class AggregatorReconciliationScreen extends StatefulWidget {
  const AggregatorReconciliationScreen({super.key});

  @override
  State<AggregatorReconciliationScreen> createState() =>
      _AggregatorReconciliationScreenState();
}

class _AggregatorReconciliationScreenState
    extends State<AggregatorReconciliationScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  Map<String, _ChannelTotals> _byChannel = {};
  Map<String, dynamic> _contracts = {};
  DateTimeRange _range = DateTimeRange(
    start: DateTime.now().subtract(const Duration(days: 7)),
    end: DateTime.now(),
  );

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  String _fmtDate(DateTime d) =>
      '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      // Pull contracts (commission_pct per channel). Endpoint left flexible
      // — backend ships restaurant_order_channels rows; the existing
      // /payment-gateways/index doesn't list them, so we tolerate either
      // dedicated endpoint or fallback to empty.
      try {
        final c = await _api.get('/restaurant/order-channels');
        _contracts = c is Map ? Map<String, dynamic>.from(c) : {};
      } catch (_) {
        _contracts = {};
      }

      // Pull orders in the date range — use existing listing with a
      // generous per-page until the server-side reconciliation endpoint is
      // added. For initial rollout this works on <500 orders/week.
      final res = await _api.get(
        '/restaurant/order?from=${_fmtDate(_range.start)}&to=${_fmtDate(_range.end)}&per_page=500',
      );
      final orders = res is Map ? res['orders'] : null;
      List<dynamic> rows = [];
      if (orders is List) {
        rows = orders;
      } else if (orders is Map && orders['data'] is List) {
        rows = orders['data'];
      }

      final byChannel = <String, _ChannelTotals>{};
      for (final raw in rows) {
        if (raw is! Map) continue;
        final order = Map<String, dynamic>.from(raw);
        final channel = (order['source_channel'] ?? 'direct').toString();
        final gross = (order['grand_total'] as num?)?.toDouble() ?? 0;
        final actualCommission =
            (order['channel_commission'] as num?)?.toDouble() ?? 0;

        byChannel.putIfAbsent(channel, () => _ChannelTotals());
        byChannel[channel]!.orders += 1;
        byChannel[channel]!.gross += gross;
        byChannel[channel]!.actualCommission += actualCommission;
      }

      if (!mounted) return;
      setState(() {
        _byChannel = byChannel;
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString();
        _loading = false;
      });
    }
  }

  double _contractedPct(String channel) {
    if (_contracts['channels'] is List) {
      for (final c in _contracts['channels']) {
        if (c is Map && c['channel']?.toString() == channel) {
          return (c['commission_pct'] as num?)?.toDouble() ?? 0;
        }
      }
    }
    return 0;
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Padding(
        padding: const EdgeInsets.all(12),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              const Expanded(
                child: Text(
                  'Aggregator Reconciliation',
                  style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                  overflow: TextOverflow.ellipsis,
                ),
              ),
              IconButton(
                icon: const Icon(Icons.date_range),
                onPressed: () async {
                  final picked = await showDateRangePicker(
                    context: context,
                    firstDate: DateTime(2024),
                    lastDate: DateTime.now(),
                    initialDateRange: _range,
                  );
                  if (picked != null) {
                    setState(() => _range = picked);
                    _fetch();
                  }
                },
              ),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _fetch),
            ]),
            Text(
              '${_fmtDate(_range.start)} → ${_fmtDate(_range.end)}',
              style: TextStyle(color: MistralColors.ink2, fontSize: 12),
            ),
            const Text(
              'Compares contracted commission % with what aggregators actually '
              'deducted. Variance > ±0.5% suggests leakage worth chasing.',
              style: TextStyle(fontSize: 12, color: MistralColors.muted),
            ),
            const SizedBox(height: 8),
            if (_error != null) Text(_error!, style: const TextStyle(color: MistralColors.red)),
            Expanded(
              child: _loading
                  ? const Center(child: CircularProgressIndicator())
                  : _byChannel.isEmpty
                      ? const Center(child: Text('No orders in range.'))
                      : SingleChildScrollView(
                          child: DataTable(
                            columnSpacing: 12,
                            columns: const [
                              DataColumn(label: Text('Channel')),
                              DataColumn(label: Text('Orders'), numeric: true),
                              DataColumn(label: Text('Gross'), numeric: true),
                              DataColumn(label: Text('Contracted %'), numeric: true),
                              DataColumn(label: Text('Expected ₹'), numeric: true),
                              DataColumn(label: Text('Actual ₹'), numeric: true),
                              DataColumn(label: Text('Variance'), numeric: true),
                            ],
                            rows: _byChannel.entries.map((entry) {
                              final ch = entry.key;
                              final t = entry.value;
                              final contractedPct = _contractedPct(ch);
                              final expectedComm = t.gross * contractedPct / 100;
                              final variance = t.actualCommission - expectedComm;
                              final isOverDeducted = variance > 0;
                              final highlight =
                                  variance.abs() > (t.gross * 0.005); // >0.5% gross
                              return DataRow(
                                cells: [
                                  DataCell(Text(ch.toUpperCase())),
                                  DataCell(Text('${t.orders}')),
                                  DataCell(Text('₹${t.gross.toStringAsFixed(0)}')),
                                  DataCell(Text('${contractedPct.toStringAsFixed(1)}%')),
                                  DataCell(Text('₹${expectedComm.toStringAsFixed(0)}')),
                                  DataCell(Text('₹${t.actualCommission.toStringAsFixed(0)}')),
                                  DataCell(Text(
                                    '${variance >= 0 ? '+' : ''}₹${variance.toStringAsFixed(0)}',
                                    style: TextStyle(
                                      color: highlight
                                          ? (isOverDeducted ? MistralColors.red : MistralColors.orange)
                                          : MistralColors.green,
                                      fontWeight: FontWeight.bold,
                                    ),
                                  )),
                                ],
                              );
                            }).toList(),
                          ),
                        ),
            ),
          ],
        ),
      ),
    );
  }
}

class _ChannelTotals {
  int orders = 0;
  double gross = 0;
  double actualCommission = 0;
}
