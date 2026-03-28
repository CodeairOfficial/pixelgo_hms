import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class ReportReturnedPaymentsScreen extends StatefulWidget {
  const ReportReturnedPaymentsScreen({super.key});

  @override
  State<ReportReturnedPaymentsScreen> createState() => _ReportReturnedPaymentsScreenState();
}

class _ReportReturnedPaymentsScreenState extends State<ReportReturnedPaymentsScreen> {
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
      final res = await _api.get('/report/payment/returned/history${qs.isNotEmpty ? '?$qs' : ''}');
      setState(() {
        _rows = res['payments']?['data'] ?? res['payments'] ?? [];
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
      appBar: AppBar(title: const Text('Returned Payments')),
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
                          final p = _rows[i];
                          final amount = p['amount'] ?? p['refunded_amount'] ?? 0;
                          final method = p['method'] ?? p['gateway'] ?? 'N/A';
                          final label = p['label'] ?? p['trx'] ?? '';
                          return ListTile(
                            leading: const CircleAvatar(child: Icon(Icons.undo)),
                            title: Text('$label • $amount'),
                            subtitle: Text('$method • ${p['created_at'] ?? ''}'),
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
