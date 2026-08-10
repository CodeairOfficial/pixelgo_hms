import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class PaymentSystemsScreen extends StatefulWidget {
  const PaymentSystemsScreen({super.key});

  @override
  State<PaymentSystemsScreen> createState() => _PaymentSystemsScreenState();
}

class _PaymentSystemsScreenState extends State<PaymentSystemsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _items = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final data = await _api.get('/hotel/setting/payment-systems');
      setState(() {
        _items = data['paymentSystems'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _toggle(int id) async {
    try {
      await _api.post('/hotel/setting/payment-system/status/update/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm({Map<String, dynamic>? item}) async {
    final ctrl = TextEditingController(text: item?['name']?.toString() ?? '');
    await showDialog(
      context: context,
      builder: (c) => AlertDialog(
        title: Text(item == null ? 'Add Payment System' : 'Edit Payment System'),
        content: TextField(controller: ctrl, decoration: const InputDecoration(labelText: 'Name')),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              try {
                if (ctrl.text.trim().isEmpty) {
                  ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Name is required')));
                  return;
                }
                if (item == null) {
                  await _api.post('/hotel/setting/payment-system/add', {'name': ctrl.text.trim()});
                } else {
                  await _api.post('/hotel/setting/payment-system/update/${item['id']}', {'name': ctrl.text.trim()});
                }
                if (mounted) Navigator.pop(c);
                await _fetch();
              } catch (e) {
                if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
              }
            },
            child: Text(item == null ? 'Add' : 'Save'),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Payment Systems'),
        actions: [
          IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add)),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.builder(
                itemCount: _items.length,
                itemBuilder: (ctx, i) {
                  final it = _items[i];
                  final active = (it['status'] ?? 1) == 1;
                  return ListTile(
                    title: Text(it['name'] ?? ''),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Switch(value: active, onChanged: (_) => _toggle(it['id'])),
                        IconButton(onPressed: () => _openForm(item: it), icon: const Icon(Icons.edit)),
                      ],
                    ),
                  );
                },
              ),
            ),
    );
  }
}
