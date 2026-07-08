import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

class ChangelogsScreen extends StatefulWidget {
  const ChangelogsScreen({super.key});

  @override
  State<ChangelogsScreen> createState() => _ChangelogsScreenState();
}

class _ChangelogsScreenState extends State<ChangelogsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<Map<String, dynamic>> _logs = [];
  Map<String, dynamic>? _latest;
  Map<String, dynamic> _stats = {};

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
      final res = await _api.get('/changelog');
      Map<String, dynamic>? latestPayload;
      try {
        latestPayload = await _api.get('/changelog/latest') as Map<String, dynamic>?;
      } catch (_) {
        latestPayload = null;
      }
      if (!mounted) return;
      setState(() {
        _logs = asMapList(res is Map ? res['changelogs'] : null);
        _stats = (res is Map && res['stats'] is Map) ? Map<String, dynamic>.from(res['stats']) : {};
        final latestRaw = latestPayload != null
            ? (latestPayload['changelog'] ?? latestPayload['latest'])
            : null;
        _latest = latestRaw is Map ? Map<String, dynamic>.from(latestRaw) : null;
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

  Future<void> _showVersion(String version) async {
    if (version.isEmpty) return;
    try {
      final res = await _api.get('/changelog/show/$version');
      final item = (res is Map && res['changelog'] is Map)
          ? Map<String, dynamic>.from(res['changelog'])
          : <String, dynamic>{};
      final content = (item['content'] ?? item['summary'] ?? '').toString();
      if (!mounted) return;
      showModalBottomSheet(
        context: context,
        isScrollControlled: true,
        backgroundColor: const Color(0xFF1A1F3B),
        shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
        builder: (ctx) => Padding(
          padding: const EdgeInsets.fromLTRB(20, 20, 20, 32),
          child: SizedBox(
            height: MediaQuery.of(ctx).size.height * 0.7,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Expanded(
                      child: Text(
                        'v${item['version'] ?? version} — ${item['title'] ?? ''}',
                        style: const TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold),
                      ),
                    ),
                    IconButton(icon: const Icon(Icons.close, color: Colors.white70), onPressed: () => Navigator.pop(ctx)),
                  ],
                ),
                const Divider(color: Colors.white24),
                Expanded(
                  child: SingleChildScrollView(
                    child: Text(
                      content.isEmpty ? 'No content available.' : content,
                      style: const TextStyle(color: Colors.white, fontSize: 14, height: 1.5),
                    ),
                  ),
                ),
              ],
            ),
          ),
        ),
      );
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }

  Future<void> _markAllRead() async {
    try {
      await _api.post('/changelog/mark-viewed', {'mark_all': true});
      await _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        title: const Text('Changelogs'),
        actions: [
          IconButton(onPressed: _markAllRead, icon: const Icon(Icons.done_all)),
          IconButton(onPressed: _fetch, icon: const Icon(Icons.refresh)),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _loadError != null
              ? _ErrorView(message: _loadError!, onRetry: _fetch)
              : RefreshIndicator(
                  onRefresh: _fetch,
                  child: ListView(
                    padding: const EdgeInsets.all(12),
                    children: [
                      if (_stats.isNotEmpty)
                        Row(
                          children: [
                            _statTile('Total', _stats['total']?.toString() ?? '0', Colors.lightBlueAccent),
                            const SizedBox(width: 8),
                            _statTile('Unread', _stats['unread']?.toString() ?? '0', Colors.orangeAccent),
                            const SizedBox(width: 8),
                            _statTile('Critical', _stats['critical']?.toString() ?? '0', Colors.redAccent),
                            const SizedBox(width: 8),
                            _statTile('This month', _stats['this_month']?.toString() ?? '0', Colors.lightGreenAccent),
                          ],
                        ),
                      const SizedBox(height: 12),
                      if (_latest != null && _latest!.isNotEmpty)
                        Card(
                          color: Colors.white.withOpacity(0.06),
                          elevation: 0,
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(12),
                            side: BorderSide(color: Colors.orange.withOpacity(0.3)),
                          ),
                          child: ListTile(
                            leading: const Icon(Icons.new_releases, color: Colors.orangeAccent),
                            title: Text(
                              'Latest: v${_latest!['version'] ?? ''}',
                              style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold),
                            ),
                            subtitle: Text(
                              (_latest!['title'] ?? _latest!['summary'] ?? '').toString(),
                              style: const TextStyle(color: Colors.white70),
                            ),
                            trailing: const Icon(Icons.chevron_right, color: Colors.white54),
                            onTap: () => _showVersion(_latest!['version']?.toString() ?? ''),
                          ),
                        ),
                      const SizedBox(height: 8),
                      const Padding(
                        padding: EdgeInsets.symmetric(vertical: 8, horizontal: 4),
                        child: Text('All releases',
                            style: TextStyle(color: Colors.white, fontSize: 14, fontWeight: FontWeight.bold)),
                      ),
                      if (_logs.isEmpty)
                        const Padding(
                          padding: EdgeInsets.symmetric(vertical: 24),
                          child: Center(child: Text('No changelogs published yet.', style: TextStyle(color: Colors.white70))),
                        )
                      else
                        ..._logs.map(_buildLogTile),
                    ],
                  ),
                ),
    );
  }

  Widget _statTile(String label, String value, Color color) {
    return Expanded(
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 10),
        decoration: BoxDecoration(
          color: Colors.white.withOpacity(0.04),
          borderRadius: BorderRadius.circular(10),
          border: Border.all(color: color.withOpacity(0.3)),
        ),
        child: Column(
          children: [
            Text(value, style: TextStyle(color: color, fontSize: 18, fontWeight: FontWeight.bold)),
            Text(label, style: const TextStyle(color: Colors.white70, fontSize: 11)),
          ],
        ),
      ),
    );
  }

  Widget _buildLogTile(Map<String, dynamic> l) {
    final ver = l['formatted_version']?.toString() ?? l['version']?.toString() ?? '';
    final isCritical = l['is_critical'] == true || l['is_critical'] == 1;
    return Card(
      color: Colors.white.withOpacity(0.05),
      elevation: 0,
      margin: const EdgeInsets.only(bottom: 8),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(10),
        side: BorderSide(color: Colors.white.withOpacity(0.08)),
      ),
      child: ListTile(
        leading: CircleAvatar(
          backgroundColor: isCritical ? Colors.redAccent.withOpacity(0.25) : Colors.lightBlueAccent.withOpacity(0.2),
          child: Icon(isCritical ? Icons.priority_high : Icons.tag, color: isCritical ? Colors.redAccent : Colors.lightBlueAccent),
        ),
        title: Text(
          'v$ver',
          style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold),
        ),
        subtitle: Text(
          l['title']?.toString() ?? '',
          style: const TextStyle(color: Colors.white70),
        ),
        trailing: Text(
          (l['release_date'] ?? l['date'] ?? '').toString().split('T').first,
          style: const TextStyle(color: Colors.white54, fontSize: 11),
        ),
        onTap: () => _showVersion(l['version']?.toString() ?? ''),
      ),
    );
  }
}

class _ErrorView extends StatelessWidget {
  final String message;
  final VoidCallback onRetry;
  const _ErrorView({required this.message, required this.onRetry});

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.error_outline, color: Colors.redAccent, size: 48),
            const SizedBox(height: 12),
            const Text('Could not load changelogs',
                style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            Text(message, textAlign: TextAlign.center, style: const TextStyle(color: Colors.white70, fontSize: 12)),
            const SizedBox(height: 16),
            ElevatedButton.icon(onPressed: onRetry, icon: const Icon(Icons.refresh), label: const Text('Retry')),
          ],
        ),
      ),
    );
  }
}
