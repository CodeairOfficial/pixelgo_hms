import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class ReportTransactionScreen extends StatefulWidget {
  const ReportTransactionScreen({super.key});

  @override
  State<ReportTransactionScreen> createState() => _ReportTransactionScreenState();
}

class _ReportTransactionScreenState extends State<ReportTransactionScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _from;
  String? _to;
  List<dynamic> _rows = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final params = <String, String>{};
      if (_from != null && _from!.isNotEmpty) params['from'] = _from!;
      if (_to != null && _to!.isNotEmpty) params['to'] = _to!;
      final qs = params.entries.map((e) => '${Uri.encodeComponent(e.key)}=${Uri.encodeComponent(e.value)}').join('&');
      final res = await _api.get('/report/transaction${qs.isNotEmpty ? '?$qs' : ''}');
      setState(() {
        _rows = res['transactions']?['data'] ?? res['transactions'] ?? [];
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
      appBar: AppBar(title: const Text('Transactions')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                children: [
                  Row(
                    children: [
                      Expanded(child: TextField(decoration: const InputDecoration(labelText: 'From (YYYY-MM-DD)'), onChanged: (v){ _from = v; })),
                      const SizedBox(width: 8),
                      Expanded(child: TextField(decoration: const InputDecoration(labelText: 'To (YYYY-MM-DD)'), onChanged: (v){ _to = v; })),
                      const SizedBox(width: 8),
                      ElevatedButton(onPressed: () { setState(() => _loading = true); _fetch(); }, child: const Text('Filter')),
                    ],
                  ),
                  const SizedBox(height: 12),
                  Expanded(
                    child: Card(
                      child: ListView.separated(
                        itemCount: _rows.length,
                        separatorBuilder: (_, __) => const Divider(height: 1),
                        itemBuilder: (ctx, i) {
                          final t = _rows[i];
                          final amt = t['amount'] ?? 0;
                          final type = t['type']?.toString()?.toUpperCase() ?? '';
                          return ListTile(
                            leading: CircleAvatar(child: Icon(amt >= 0 ? Icons.arrow_downward : Icons.arrow_upward)),
                            title: Text('${t['trx'] ?? 'TRX'} • $type'),
                            subtitle: Text(t['details'] ?? ''),
                            trailing: Text('$amt', style: const TextStyle(fontWeight: FontWeight.bold)),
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
