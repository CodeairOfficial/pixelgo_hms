import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Staff performance dashboard — /api/v1/owner/staff-performance.
class StaffPerformanceScreen extends StatefulWidget {
  const StaffPerformanceScreen({super.key});
  @override
  State<StaffPerformanceScreen> createState() => _StaffPerformanceScreenState();
}

class _StaffPerformanceScreenState extends State<StaffPerformanceScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  String _timeRange = '30days';
  List<dynamic> _staff = [];
  List<dynamic> _departments = [];
  Map<String, dynamic> _dateRange = {};

  static const _ranges = [
    {'v': '7days', 'l': 'Last 7 days'},
    {'v': '30days', 'l': 'Last 30 days'},
    {'v': '90days', 'l': 'Last 90 days'},
    {'v': '6months', 'l': 'Last 6 months'},
    {'v': '1year', 'l': 'Last year'},
  ];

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
      final res = await _api.getRaw('/api/v1/owner/staff-performance/', query: {'time_range': _timeRange});
      if (!mounted) return;
      setState(() {
        final pd = res['performance_data'];
        _staff = pd is List ? List<dynamic>.from(pd) : (pd is Map && pd['data'] is List ? List<dynamic>.from(pd['data']) : []);
        final dp = res['department_performance'];
        _departments = dp is List ? List<dynamic>.from(dp) : [];
        _dateRange = res['date_range'] is Map ? Map<String, dynamic>.from(res['date_range']) : {};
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

  double _toDouble(dynamic v) {
    if (v == null) return 0;
    if (v is num) return v.toDouble();
    return double.tryParse(v.toString()) ?? 0;
  }

  Widget _scoreChip(double score) {
    Color c;
    if (score >= 80) {
      c = MistralColors.green;
    } else if (score >= 60) {
      c = MistralColors.orange;
    } else {
      c = MistralColors.red;
    }
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
      decoration: BoxDecoration(color: c.withValues(alpha: 0.15), borderRadius: BorderRadius.circular(12)),
      child: Text(
        score.toStringAsFixed(1),
        style: TextStyle(color: c, fontWeight: FontWeight.bold, fontSize: 12),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    final isNarrow = MediaQuery.of(context).size.width < 480;
    return Scaffold(
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              const Expanded(child: Text('Staff Performance', style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold), overflow: TextOverflow.ellipsis)),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _load),
            ]),
            if (_dateRange.isNotEmpty)
              Text(
                '${_dateRange['start']} → ${_dateRange['end']}',
                style: TextStyle(color: MistralColors.ink2, fontSize: 12),
              ),
            const SizedBox(height: 8),
            SizedBox(
              height: 38,
              child: ListView(
                scrollDirection: Axis.horizontal,
                children: _ranges.map((r) {
                  final selected = _timeRange == r['v'];
                  return Padding(
                    padding: const EdgeInsets.only(right: 6),
                    child: ChoiceChip(
                      label: Text(r['l']!),
                      selected: selected,
                      onSelected: (_) {
                        setState(() => _timeRange = r['v']!);
                        _load();
                      },
                    ),
                  );
                }).toList(),
              ),
            ),
            if (_error != null) Text(_error!, style: const TextStyle(color: MistralColors.red, fontSize: 12)),
            const SizedBox(height: 8),
            if (_departments.isNotEmpty) ...[
              const Text('Departments', style: TextStyle(fontWeight: FontWeight.bold)),
              const SizedBox(height: 4),
              SizedBox(
                height: 88,
                child: ListView.separated(
                  scrollDirection: Axis.horizontal,
                  itemCount: _departments.length,
                  separatorBuilder: (_, _) => const SizedBox(width: 8),
                  itemBuilder: (context, i) {
                    final d = _departments[i];
                    return Container(
                      padding: const EdgeInsets.all(10),
                      width: 160,
                      decoration: BoxDecoration(
                        color: MistralColors.steel950.withValues(alpha: 0.08),
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(d['name']?.toString() ?? d['department']?.toString() ?? '—',
                              style: const TextStyle(fontWeight: FontWeight.bold)),
                          const SizedBox(height: 4),
                          Text(
                            'Staff: ${d['staff_count'] ?? d['total_staff'] ?? '—'}',
                            style: const TextStyle(fontSize: 12),
                          ),
                          Text(
                            'Avg: ${_toDouble(d['average_score'] ?? d['avg_score']).toStringAsFixed(1)}',
                            style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600),
                          ),
                        ],
                      ),
                    );
                  },
                ),
              ),
              const SizedBox(height: 8),
            ],
            const Text('Staff', style: TextStyle(fontWeight: FontWeight.bold)),
            const SizedBox(height: 4),
            Expanded(
              child: Card(
                child: _staff.isEmpty
                    ? const Center(child: Text('No staff performance records found.'))
                    : ListView.separated(
                        itemCount: _staff.length,
                        separatorBuilder: (_, _) => const Divider(height: 1),
                        itemBuilder: (context, i) {
                          final s = _staff[i];
                          final score = _toDouble(s['overall_score'] ?? s['score'] ?? s['performance_score']);
                          return ListTile(
                            leading: CircleAvatar(
                              backgroundColor: MistralColors.steel950.withValues(alpha: 0.12),
                              child: Text(
                                (s['name']?.toString() ?? '?')[0].toUpperCase(),
                                style: const TextStyle(color: MistralColors.steel950, fontWeight: FontWeight.bold),
                              ),
                            ),
                            title: Text(s['name']?.toString() ?? '—'),
                            subtitle: Text(
                              '${s['department'] ?? s['role'] ?? ''}'
                              '${s['tasks_completed'] != null ? ' • ${s['tasks_completed']} tasks' : ''}',
                            ),
                            trailing: _scoreChip(score),
                          );
                        },
                      ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
