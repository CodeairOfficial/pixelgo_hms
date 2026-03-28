import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class WithdrawScreen extends StatefulWidget {
  const WithdrawScreen({super.key});

  @override
  State<WithdrawScreen> createState() => _WithdrawScreenState();
}

class _WithdrawScreenState extends State<WithdrawScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _methods = [];
  List<dynamic> _history = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/withdraw/');
      final log = await _api.get('/withdraw/history');
      setState(() {
        _methods = res['methods'] ?? res['gateways'] ?? [];
        _history = log['history']?['data'] ?? log['history'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _request() async {
    String? methodId = _methods.isNotEmpty ? _methods.first['id']?.toString() : null;
    final amountCtrl = TextEditingController();
    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModal) => AlertDialog(
          title: const Text('Withdraw Request'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              DropdownButtonFormField<String>(
                value: methodId,
                items: _methods.map<DropdownMenuItem<String>>((m) => DropdownMenuItem(value: m['id'].toString(), child: Text(m['name']?.toString() ?? 'Method'))).toList(),
                onChanged: (v) => setModal(() => methodId = v),
                decoration: const InputDecoration(labelText: 'Method'),
              ),
              const SizedBox(height: 8),
              TextField(controller: amountCtrl, decoration: const InputDecoration(labelText: 'Amount'), keyboardType: TextInputType.number),
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                try {
                  final preview = await _api.post('/withdraw/preview', {'method_id': int.tryParse(methodId ?? ''), 'amount': double.tryParse(amountCtrl.text.trim()) ?? 0});
                  await _api.post('/withdraw/preview', {'confirm': 1});
                  if (mounted) Navigator.pop(c);
                  await _fetch();
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Withdraw submitted')));
                } catch (e) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
                }
              },
              child: const Text('Submit'),
            ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Withdraw'), actions: [IconButton(onPressed: _request, icon: const Icon(Icons.send))]),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('History', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  Expanded(
                    child: Card(
                      child: ListView.separated(
                        itemCount: _history.length,
                        separatorBuilder: (_, __) => const Divider(height: 1),
                        itemBuilder: (ctx, i) {
                          final h = _history[i];
                          return ListTile(
                            title: Text('${h['amount'] ?? 0} • ${h['method']?['name'] ?? h['method_name'] ?? ''}'),
                            subtitle: Text(h['created_at']?.toString() ?? ''),
                            trailing: Chip(label: Text(h['status_text']?.toString() ?? h['status']?.toString() ?? '')) ,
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
