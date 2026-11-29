import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Read-only recommendation feed grouped by category — /api/v1/owner/recommendations.
class RecommendationsScreen extends StatefulWidget {
  const RecommendationsScreen({super.key});
  @override
  State<RecommendationsScreen> createState() => _RecommendationsScreenState();
}

class _RecommendationsScreenState extends State<RecommendationsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  String? _hotelName;
  int _total = 0;
  List<dynamic> _upsell = [];
  List<dynamic> _occupancy = [];
  List<dynamic> _pricing = [];
  List<dynamic> _retention = [];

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
      final res = await _api.getRaw('/api/v1/owner/recommendations/');
      if (!mounted) return;
      setState(() {
        _hotelName = res['hotel_name']?.toString();
        _total = res['total_recommendations'] is int
            ? res['total_recommendations'] as int
            : int.tryParse(res['total_recommendations']?.toString() ?? '') ?? 0;
        _upsell = res['upsell_recommendations'] is List ? List<dynamic>.from(res['upsell_recommendations']) : [];
        _occupancy = res['occupancy_recommendations'] is List ? List<dynamic>.from(res['occupancy_recommendations']) : [];
        _pricing = res['pricing_recommendations'] is List ? List<dynamic>.from(res['pricing_recommendations']) : [];
        _retention = res['retention_recommendations'] is List ? List<dynamic>.from(res['retention_recommendations']) : [];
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

  Future<void> _train() async {
    try {
      await _api.postRaw('/api/v1/owner/recommendations/train', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Model retraining triggered.'), backgroundColor: MistralColors.green),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Train failed: $e')));
      }
    }
  }

  Future<void> _submitFeedback(int id, String feedback) async {
    try {
      await _api.postRaw('/api/v1/owner/recommendations/feedback/$id', {'feedback': feedback});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Feedback recorded: $feedback')),
        );
      }
    } catch (_) {}
  }

  Widget _section(String title, IconData icon, Color color, List<dynamic> items) {
    if (items.isEmpty) return const SizedBox.shrink();
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(children: [
            Icon(icon, color: color, size: 18),
            const SizedBox(width: 6),
            Text(
              '$title (${items.length})',
              style: TextStyle(fontWeight: FontWeight.bold, color: color),
            ),
          ]),
          const SizedBox(height: 4),
          ...items.map((r) => Card(
                child: ListTile(
                  leading: CircleAvatar(
                    backgroundColor: color.withValues(alpha: 0.15),
                    child: Icon(icon, color: color, size: 18),
                  ),
                  title: Text(r['title']?.toString() ?? r['recommendation']?.toString() ?? 'Recommendation'),
                  subtitle: r['description'] != null || r['detail'] != null
                      ? Text((r['description'] ?? r['detail']).toString())
                      : null,
                  trailing: r['id'] != null
                      ? PopupMenuButton<String>(
                          icon: const Icon(Icons.thumbs_up_down_outlined),
                          itemBuilder: (_) => const [
                            PopupMenuItem(value: 'positive', child: Text('👍 Useful')),
                            PopupMenuItem(value: 'negative', child: Text('👎 Not useful')),
                            PopupMenuItem(value: 'irrelevant', child: Text('🚫 Irrelevant')),
                          ],
                          onSelected: (v) => _submitFeedback(r['id'] as int, v),
                        )
                      : null,
                ),
              )),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    final isNarrow = MediaQuery.of(context).size.width < 480;
    return Scaffold(
      floatingActionButton: FloatingActionButton.extended(
        onPressed: _train,
        icon: const Icon(Icons.psychology),
        label: const Text('Retrain'),
      ),
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text('Recommendations', style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
                    if (_hotelName != null)
                      Text('$_hotelName • $_total suggestions',
                          style: TextStyle(color: MistralColors.ink2, fontSize: 12)),
                  ],
                ),
              ),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _load),
            ]),
            const SizedBox(height: 8),
            if (_error != null) Text(_error!, style: const TextStyle(color: MistralColors.red, fontSize: 12)),
            Expanded(
              child: _total == 0
                  ? Center(
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Icon(Icons.lightbulb_outline, size: 48, color: MistralColors.muted),
                          const SizedBox(height: 8),
                          const Text('No recommendations yet — keep operating and check back.'),
                        ],
                      ),
                    )
                  : SingleChildScrollView(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          _section('Upsell', Icons.upgrade, MistralColors.blue, _upsell),
                          _section('Occupancy', Icons.hotel, MistralColors.blue, _occupancy),
                          _section('Pricing', Icons.attach_money, MistralColors.green, _pricing),
                          _section('Customer Retention', Icons.favorite, MistralColors.red, _retention),
                        ],
                      ),
                    ),
            ),
          ],
        ),
      ),
    );
  }
}
