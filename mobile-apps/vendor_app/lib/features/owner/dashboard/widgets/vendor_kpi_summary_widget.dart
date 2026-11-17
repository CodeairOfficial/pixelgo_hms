import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Phase B3 — cross-outlet vendor analytics rollup.
///
/// Calls /api/owner/report/aggregated/vendor-summary which uses the
/// ownerOnly() scope, so the figures aggregate across every outlet the
/// vendor owns, regardless of the active outlet context.
class VendorKpiSummaryWidget extends StatefulWidget {
  const VendorKpiSummaryWidget({super.key});

  @override
  State<VendorKpiSummaryWidget> createState() => _VendorKpiSummaryWidgetState();
}

class _VendorKpiSummaryWidgetState extends State<VendorKpiSummaryWidget> {
  final _api = ApiClient();
  Map<String, dynamic>? _kpis;
  List<Map<String, dynamic>> _outletMetrics = [];
  bool _loading = true;
  String? _error;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final res = await _api.get('/report/aggregated/vendor-summary');
      if (res is Map) {
        _kpis = (res['kpis'] is Map) ? Map<String, dynamic>.from(res['kpis'] as Map) : null;
        final list = (res['outlet_metrics'] is List) ? res['outlet_metrics'] as List : [];
        _outletMetrics = list.map((e) => Map<String, dynamic>.from(e as Map)).toList();
      }
    } catch (e) {
      _error = e.toString();
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  String _money(num? v) {
    if (v == null) return '0';
    return v.toStringAsFixed(2);
  }

  Widget _kpiCard(String label, String value, Color color) {
    return Container(
      width: 150,
      margin: const EdgeInsets.only(right: 8),
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: color.withOpacity(0.08),
        border: Border(left: BorderSide(color: color, width: 4)),
        borderRadius: BorderRadius.circular(8),
      ),
      child: Column(crossAxisAlignment: CrossAxisAlignment.start, mainAxisSize: MainAxisSize.min, children: [
        Text(label, style: const TextStyle(fontSize: 11, color: MistralColors.muted)),
        const SizedBox(height: 4),
        Text(value, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold), overflow: TextOverflow.ellipsis),
      ]),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return const Padding(
        padding: EdgeInsets.all(12),
        child: SizedBox(height: 60, child: Center(child: CircularProgressIndicator(strokeWidth: 2))),
      );
    }
    if (_error != null) {
      return Card(
        margin: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
        child: ListTile(
          leading: const Icon(Icons.error_outline, color: MistralColors.red),
          title: const Text('Vendor summary unavailable'),
          subtitle: Text(_error!, maxLines: 2, overflow: TextOverflow.ellipsis),
          trailing: IconButton(icon: const Icon(Icons.refresh), onPressed: _load),
        ),
      );
    }
    final k = _kpis ?? {};
    return Card(
      margin: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
      child: Padding(
        padding: const EdgeInsets.fromLTRB(12, 12, 12, 8),
        child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
          Row(children: [
            const Icon(Icons.bar_chart, size: 20),
            const SizedBox(width: 8),
            const Text('Vendor Summary (All Outlets)', style: TextStyle(fontWeight: FontWeight.bold)),
            const Spacer(),
            IconButton(icon: const Icon(Icons.refresh, size: 18), onPressed: _load),
          ]),
          const SizedBox(height: 8),
          // Contextual metrics with contrast effect
          Wrap(
            spacing: 8,
            runSpacing: 8,
            children: [
              _kpiWithTrend('Bookings', '${k['bookings'] ?? 0}', k['bookings_yesterday'], MistralColors.blue, Icons.calendar_today),
              _kpiWithTrend('Revenue', '\u{20B9}${_money(k['combined_revenue'] as num?)}', k['revenue_yesterday'], MistralColors.green, Icons.attach_money),
              _kpiWithTrend('Paid', '\u{20B9}${_money(k['booking_paid'] as num?)}', k['paid_yesterday'], MistralColors.green, Icons.check_circle),
              _kpiWithTrend('Due', '\u{20B9}${_money(k['booking_due'] as num?)}', k['due_yesterday'], MistralColors.orange, Icons.pending),
              _kpiWithTrend('Restaurant', '\u{20B9}${_money(k['restaurant_revenue'] as num?)}', k['restaurant_yesterday'], MistralColors.blue, Icons.restaurant),
              _kpiWithTrend('Loyalty Given', '${k['loyalty_earned'] ?? 0}', null, MistralColors.steel950, Icons.card_giftcard),
              _kpiWithTrend('Loyalty Used', '${k['loyalty_redeemed'] ?? 0}', null, MistralColors.ink2, Icons.redeem),
            ],
          ),
          if (_outletMetrics.isNotEmpty) ...[
            const SizedBox(height: 16),
            const Text('Per Outlet', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600)),
            const SizedBox(height: 6),
            ..._outletMetrics.take(5).map((row) {
              final outlet = (row['outlet'] is Map) ? row['outlet'] as Map : {};
              final rev = (row['combined_revenue'] as num?)?.toDouble() ?? 0;
              final outletMax = _outletMetrics.map((r) => (r['combined_revenue'] as num?)?.toDouble() ?? 0).fold(0.0, (a, b) => a > b ? a : b);
              return Padding(
                padding: const EdgeInsets.symmetric(vertical: 4),
                child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                  Row(children: [
                    Expanded(child: Text(outlet['name']?.toString() ?? 'Unnamed', style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w500))),
                    Text('${row['bookings']} bk \u{2022} \u{20B9}${_money(row['combined_revenue'] as num?)}',
                      style: const TextStyle(fontSize: 12, color: MistralColors.muted)),
                  ]),
                  const SizedBox(height: 2),
                  ClipRRect(
                    borderRadius: BorderRadius.circular(2),
                    child: LinearProgressIndicator(
                      value: outletMax > 0 ? rev / outletMax : 0,
                      backgroundColor: MistralColors.bgTert,
                      color: MistralColors.mint,
                      minHeight: 3,
                    ),
                  ),
                ]),
              );
            }),
            if (_outletMetrics.length > 5)
              Padding(
                padding: const EdgeInsets.only(top: 4),
                child: Text('+ ${_outletMetrics.length - 5} more outlets', style: const TextStyle(fontSize: 11, color: MistralColors.muted)),
              ),
          ],
        ]),
      ),
    );
  }

  Widget _kpiWithTrend(String label, String value, dynamic yesterday, Color color, IconData icon) {
    String? trendText;
    Widget? trendWidget;

    if (yesterday != null) {
      final cur = double.tryParse(value.replaceAll(RegExp(r'[^\d.]'), '')) ?? 0;
      final yest = (yesterday is num) ? yesterday.toDouble() : double.tryParse(yesterday.toString()) ?? 0;
      if (yest > 0) {
        final pct = ((cur - yest) / yest * 100).round();
        final up = pct >= 0;
        trendWidget = Row(mainAxisSize: MainAxisSize.min, children: [
          Icon(up ? Icons.arrow_upward : Icons.arrow_downward, size: 12, color: up ? MistralColors.green : MistralColors.red),
          const SizedBox(width: 2),
          Text('${pct.abs()}% vs yesterday', style: TextStyle(fontSize: 10, color: up ? MistralColors.greenDeep : MistralColors.redDark)),
        ]);
      }
    }

    return Container(
      width: 120,
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: color.withAlpha(25),
        borderRadius: BorderRadius.circular(10),
      ),
      child: Column(crossAxisAlignment: CrossAxisAlignment.start, mainAxisSize: MainAxisSize.min, children: [
        Row(mainAxisSize: MainAxisSize.min, children: [
          Icon(icon, size: 14, color: color),
          const SizedBox(width: 4),
          Text(label, style: const TextStyle(fontSize: 11, color: MistralColors.muted)),
        ]),
        const SizedBox(height: 4),
        Text(value, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold), overflow: TextOverflow.ellipsis),
        if (trendWidget != null) ...[const SizedBox(height: 2), trendWidget!],
      ]),
    );
  }
}
