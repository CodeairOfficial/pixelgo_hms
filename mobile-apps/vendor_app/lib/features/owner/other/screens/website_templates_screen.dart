import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Vendor website theme/template picker — /theme.
class WebsiteTemplatesScreen extends StatefulWidget {
  const WebsiteTemplatesScreen({super.key});
  @override
  State<WebsiteTemplatesScreen> createState() => _WebsiteTemplatesScreenState();
}

class _WebsiteTemplatesScreenState extends State<WebsiteTemplatesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _templates = [];
  int? _appliedId;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/theme');
      if (!mounted) return;
      final raw = res['templates'];
      List<dynamic> list;
      if (raw is Map && raw['data'] is List) {
        list = List<dynamic>.from(raw['data']);
      } else if (raw is List) {
        list = raw;
      } else {
        list = [];
      }
      setState(() {
        _templates = list;
        _appliedId = res['appliedId'] is int
            ? res['appliedId'] as int
            : int.tryParse(res['appliedId']?.toString() ?? '');
        _loading = false;
      });
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _apply(int id) async {
    try {
      await _api.post('/theme/apply/$id', {});
      _load();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Theme applied'), backgroundColor: Colors.green),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Apply failed: $e')));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    final isNarrow = MediaQuery.of(context).size.width < 480;
    final crossAxis = isNarrow ? 1 : 2;
    return Scaffold(
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              const Expanded(child: Text('Website Themes', style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold), overflow: TextOverflow.ellipsis)),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _load),
            ]),
            const SizedBox(height: 8),
            Expanded(
              child: _templates.isEmpty
                  ? const Center(child: Text('No templates available.'))
                  : GridView.builder(
                      itemCount: _templates.length,
                      gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
                        crossAxisCount: crossAxis,
                        mainAxisSpacing: 12,
                        crossAxisSpacing: 12,
                        childAspectRatio: 1.4,
                      ),
                      itemBuilder: (context, i) {
                        final t = _templates[i];
                        final id = t['id'] is int ? t['id'] as int : int.tryParse(t['id']?.toString() ?? '') ?? 0;
                        final applied = id == _appliedId;
                        return Card(
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(12),
                            side: BorderSide(color: applied ? Colors.indigo : Colors.transparent, width: 2),
                          ),
                          child: Padding(
                            padding: const EdgeInsets.all(12),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Expanded(
                                  child: Container(
                                    width: double.infinity,
                                    decoration: BoxDecoration(
                                      color: Colors.indigo.withValues(alpha: 0.08),
                                      borderRadius: BorderRadius.circular(8),
                                    ),
                                    child: Center(
                                      child: Icon(
                                        Icons.web,
                                        size: 48,
                                        color: applied ? Colors.indigo : Colors.grey,
                                      ),
                                    ),
                                  ),
                                ),
                                const SizedBox(height: 8),
                                Row(
                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                  children: [
                                    Expanded(
                                      child: Text(
                                        t['name']?.toString() ?? '—',
                                        style: const TextStyle(fontWeight: FontWeight.bold),
                                        overflow: TextOverflow.ellipsis,
                                      ),
                                    ),
                                    if (applied)
                                      const Chip(
                                        label: Text('Applied', style: TextStyle(color: Colors.white, fontSize: 10)),
                                        backgroundColor: Colors.green,
                                        padding: EdgeInsets.zero,
                                        materialTapTargetSize: MaterialTapTargetSize.shrinkWrap,
                                      )
                                    else
                                      TextButton(
                                        onPressed: () => _apply(id),
                                        child: const Text('Apply'),
                                      ),
                                  ],
                                ),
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
