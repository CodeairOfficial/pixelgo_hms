import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

/// B3: aggregated cross-property dashboard for the "All branches" scope.
///
/// Backend endpoint:
///   GET /api/owner/scope/aggregated-dashboard[?property_id=]
/// (owner + Property Manager only; branch managers get 403).
///
/// Shows one card per property with its outlets, open POS orders and
/// today's paid POS total, plus the cross-property totals on top.
class AggregatedDashboardScreen extends StatefulWidget {
  const AggregatedDashboardScreen({super.key});

  @override
  State<AggregatedDashboardScreen> createState() => _AggregatedDashboardScreenState();
}

class _AggregatedDashboardScreenState extends State<AggregatedDashboardScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _error;
  Map<String, dynamic> _totals = {};
  List<dynamic> _properties = [];

  @override
  void initState() {
    super.initState();
    _fetchDashboard();
  }

  Future<void> _fetchDashboard() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });
    try {
      final res = await _api.get('/scope/aggregated-dashboard');
      if (!mounted) return;
      final data = res is Map ? res : <String, dynamic>{};
      setState(() {
        _totals = Map<String, dynamic>.from(data['totals'] ?? {});
        _properties = List<dynamic>.from(data['properties'] ?? []);
        _isLoading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString();
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        backgroundColor: MistralColors.surface,
        elevation: 0,
        toolbarHeight: 52,
        title: const Text(
          'All Branches',
          style: TextStyle(fontWeight: FontWeight.w700, color: MistralColors.ink),
        ),
        iconTheme: const IconThemeData(color: MistralColors.ink),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(child: Text(_error!, style: const TextStyle(color: MistralColors.muted)))
              : RefreshIndicator(
                  onRefresh: _fetchDashboard,
                  child: ListView(
                    padding: const EdgeInsets.all(12),
                    children: [
                      _TotalsCard(totals: _totals),
                      const SizedBox(height: 12),
                      for (final p in _properties)
                        _PropertyCard(property: Map<String, dynamic>.from(p as Map)),
                    ],
                  ),
                ),
    );
  }
}

class _TotalsCard extends StatelessWidget {
  final Map<String, dynamic> totals;
  const _TotalsCard({required this.totals});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: MistralColors.surface,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: MistralColors.line),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Combined totals',
            style: TextStyle(fontWeight: FontWeight.w700, fontSize: 14, color: MistralColors.ink),
          ),
          const SizedBox(height: 12),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              _Stat(label: 'Properties', value: '${totals['properties'] ?? 0}'),
              _Stat(label: 'Branches', value: '${totals['outlets'] ?? 0}'),
              _Stat(label: 'Open POS orders', value: '${totals['open_pos_orders'] ?? 0}'),
              _Stat(label: 'Paid today', value: '₹${totals['paid_today'] ?? 0}'),
            ],
          ),
        ],
      ),
    );
  }
}

class _Stat extends StatelessWidget {
  final String label;
  final String value;
  const _Stat({required this.label, required this.value});

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(value, style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 16, color: MistralColors.ink)),
        Text(label, style: const TextStyle(fontSize: 11, color: MistralColors.muted)),
      ],
    );
  }
}

class _PropertyCard extends StatelessWidget {
  final Map<String, dynamic> property;
  const _PropertyCard({required this.property});

  @override
  Widget build(BuildContext context) {
    final outlets = List<dynamic>.from(property['outlets'] ?? []);
    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: MistralColors.surface,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: MistralColors.line),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            property['name']?.toString() ?? 'Property',
            style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 14, color: MistralColors.ink),
          ),
          const SizedBox(height: 4),
          Text(
            '${outlets.length} ${outlets.length == 1 ? 'branch' : 'branches'} · ${property['open_pos_orders'] ?? 0} open POS orders · ₹${property['paid_today'] ?? 0} paid today',
            style: const TextStyle(fontSize: 12, color: MistralColors.muted),
          ),
          if (outlets.isNotEmpty) ...[
            const SizedBox(height: 8),
            Wrap(
              spacing: 8,
              runSpacing: 8,
              children: [
                for (final o in outlets)
                  Chip(label: Text((o as Map)['name']?.toString() ?? 'Branch')),
              ],
            ),
          ],
        ],
      ),
    );
  }
}
