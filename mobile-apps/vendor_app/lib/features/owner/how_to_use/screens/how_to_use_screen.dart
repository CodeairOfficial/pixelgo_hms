import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class HowToUseScreen extends StatefulWidget {
  const HowToUseScreen({super.key});

  @override
  State<HowToUseScreen> createState() => _HowToUseScreenState();
}

class _HowToUseScreenState extends State<HowToUseScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  Map<String, dynamic>? _latest;
  List<dynamic> _unviewed = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final latest = await _api.get('/changelog/latest');
      final unviewed = await _api.get('/changelog/unviewed');
      setState(() {
        _latest = latest['item'] ?? latest['latest'] ?? {};
        _unviewed = unviewed['items'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('How to Use')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : SingleChildScrollView(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('Quick Start', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  const Text('Use the sidebar to access modules. Configure Hotel Settings first, then Rooms, then enable Restaurant/Parking as needed.'),
                  const SizedBox(height: 16),
                  if (_latest != null && _latest!.isNotEmpty)
                    Card(
                      child: ListTile(
                        leading: const Icon(Icons.tips_and_updates),
                        title: Text('Latest Update: ${_latest?['version'] ?? ''}'),
                        subtitle: Text(_latest?['title']?.toString() ?? ''),
                      ),
                    ),
                  const SizedBox(height: 12),
                  if (_unviewed.isNotEmpty) const Text('What\'s New', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                  if (_unviewed.isNotEmpty)
                    ..._unviewed.map((x) => ListTile(
                          dense: true,
                          leading: const Icon(Icons.fiber_new),
                          title: Text(x['title']?.toString() ?? ''),
                          subtitle: Text(x['date']?.toString() ?? ''),
                        )),
                ],
              ),
            ),
    );
  }
}
