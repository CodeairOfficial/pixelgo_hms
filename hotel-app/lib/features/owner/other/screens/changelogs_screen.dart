import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class ChangelogsScreen extends StatefulWidget {
  const ChangelogsScreen({super.key});

  @override
  State<ChangelogsScreen> createState() => _ChangelogsScreenState();
}

class _ChangelogsScreenState extends State<ChangelogsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _logs = [];
  Map<String, dynamic>? _latest;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/changelog/');
      final latest = await _api.get('/changelog/latest');
      setState(() {
        _logs = res['items']?['data'] ?? res['items'] ?? [];
        _latest = latest['item'] ?? latest['latest'] ?? {};
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _showVersion(String version) async {
    try {
      final res = await _api.get('/changelog/show/$version');
      final content = res['item']?['content'] ?? res['content'] ?? 'No content';
      if (!mounted) return;
      showDialog(
        context: context,
        builder: (c) => AlertDialog(
          title: Text('Changelog $version'),
          content: SingleChildScrollView(child: Text(content.toString())),
          actions: [TextButton(onPressed: () => Navigator.pop(c), child: const Text('Close'))],
        ),
      );
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Changelogs')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  if (_latest != null && _latest!.isNotEmpty)
                    Card(
                      child: ListTile(
                        leading: const Icon(Icons.new_releases, color: Colors.orange),
                        title: Text('Latest: ${_latest?['version'] ?? ''}'),
                        subtitle: Text(_latest?['title']?.toString() ?? ''),
                        onTap: () => _showVersion(_latest?['version']?.toString() ?? ''),
                      ),
                    ),
                  const SizedBox(height: 8),
                  Expanded(
                    child: Card(
                      child: ListView.separated(
                        itemCount: _logs.length,
                        separatorBuilder: (_, __) => const Divider(height: 1),
                        itemBuilder: (ctx, i) {
                          final l = _logs[i];
                          final ver = l['version']?.toString() ?? '';
                          return ListTile(
                            title: Text(ver),
                            subtitle: Text(l['title']?.toString() ?? ''),
                            trailing: Text(l['date']?.toString() ?? ''),
                            onTap: () => _showVersion(ver),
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
