import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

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
        Text(label, style: const TextStyle(fontSize: 11, color: Colors.black54)),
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
          leading: const Icon(Icons.error_outline, color: Colors.red),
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
          SizedBox(
            height: 80,
            child: ListView(scrollDirection: Axis.horizontal, children: [
              _kpiCard('Bookings', '${k['bookings'] ?? 0}', Colors.blue),
              _kpiCard('Combined Rev', _money(k['combined_revenue'] as num?), Colors.green),
              _kpiCard('Booking Paid', _money(k['booking_paid'] as num?), Colors.teal),
              _kpiCard('Booking Due', _money(k['booking_due'] as num?), Colors.orange),
              _kpiCard('Restaurant Rev', _money(k['restaurant_revenue'] as num?), Colors.purple),
              _kpiCard('Loyalty Earned', '${k['loyalty_earned'] ?? 0} pts', Colors.indigo),
              _kpiCard('Loyalty Redeemed', '${k['loyalty_redeemed'] ?? 0} pts', Colors.brown),
              _kpiCard('Pending Redemp.', '${k['pending_redemptions'] ?? 0}', Colors.red),
            ]),
          ),
          if (_outletMetrics.isNotEmpty) ...[
            const SizedBox(height: 12),
            const Text('Per-outlet', style: TextStyle(fontSize: 12, color: Colors.black54)),
            const SizedBox(height: 4),
            ..._outletMetrics.take(5).map((row) {
              final outlet = (row['outlet'] is Map) ? row['outlet'] as Map : {};
              return Padding(
                padding: const EdgeInsets.symmetric(vertical: 2),
                child: Row(children: [
                  Expanded(
                    child: Text(
                      outlet['name']?.toString() ?? 'Unnamed',
                      style: const TextStyle(fontSize: 13),
                      overflow: TextOverflow.ellipsis,
                    ),
                  ),
                  Text('${row['bookings']} bk', style: const TextStyle(fontSize: 12, color: Colors.black54)),
                  const SizedBox(width: 12),
                  Text(_money(row['combined_revenue'] as num?), style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600)),
                ]),
              );
            }),
            if (_outletMetrics.length > 5)
              Padding(
                padding: const EdgeInsets.only(top: 4),
                child: Text('+ ${_outletMetrics.length - 5} more outlets', style: const TextStyle(fontSize: 11, color: Colors.black45)),
              ),
          ],
        ]),
      ),
    );
  }
}
