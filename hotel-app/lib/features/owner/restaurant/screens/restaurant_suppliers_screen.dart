import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantSuppliersScreen extends StatefulWidget {
  const RestaurantSuppliersScreen({super.key});

  @override
  State<RestaurantSuppliersScreen> createState() => _RestaurantSuppliersScreenState();
}

class _RestaurantSuppliersScreenState extends State<RestaurantSuppliersScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _suppliers = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/restaurant/supplier');
      setState(() {
        _suppliers = res['suppliers']?['data'] ?? res['suppliers'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm({Map<String, dynamic>? supplier}) async {
    final nameCtrl = TextEditingController(text: supplier?['name']?.toString() ?? '');
    final phoneCtrl = TextEditingController(text: supplier?['phone']?.toString() ?? '');
    final emailCtrl = TextEditingController(text: supplier?['email']?.toString() ?? '');
    final addrCtrl = TextEditingController(text: supplier?['address']?.toString() ?? '');
    await showDialog(
      context: context,
      builder: (c) => AlertDialog(
        title: Text(supplier == null ? 'Add Supplier' : 'Edit Supplier'),
        content: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Name')),
              const SizedBox(height: 8),
              TextField(controller: phoneCtrl, decoration: const InputDecoration(labelText: 'Phone')),
              const SizedBox(height: 8),
              TextField(controller: emailCtrl, decoration: const InputDecoration(labelText: 'Email')),
              const SizedBox(height: 8),
              TextField(controller: addrCtrl, decoration: const InputDecoration(labelText: 'Address')),
            ],
          ),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              try {
                if (nameCtrl.text.trim().isEmpty) {
                  ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Name is required')));
                  return;
                }
                final payload = {
                  'name': nameCtrl.text.trim(),
                  'phone': phoneCtrl.text.trim(),
                  'email': emailCtrl.text.trim(),
                  'address': addrCtrl.text.trim(),
                };
                if (supplier == null) {
                  await _api.post('/restaurant/supplier/save', payload);
                } else {
                  await _api.post('/restaurant/supplier/save/${supplier['id']}', payload);
                }
                if (mounted) Navigator.pop(c);
                await _fetch();
              } catch (e) {
                if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
              }
            },
            child: Text(supplier == null ? 'Add' : 'Save'),
          ),
        ],
      ),
    );
  }

  Future<void> _delete(int id) async {
    try {
      await _api.post('/restaurant/supplier/delete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Restaurant Suppliers'),
        actions: [IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add))],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _suppliers.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final s = _suppliers[i];
                  return ListTile(
                    title: Text(s['name'] ?? ''),
                    subtitle: Text([s['phone'], s['email']].where((x) => x != null && x.toString().isNotEmpty).join(' • ')),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(onPressed: () => _openForm(supplier: s), icon: const Icon(Icons.edit)),
                        IconButton(
                          icon: const Icon(Icons.delete, color: Colors.redAccent),
                          onPressed: () async {
                            final ok = await showDialog<bool>(
                              context: context,
                              builder: (c) => AlertDialog(
                                title: const Text('Delete Supplier'),
                                content: const Text('Are you sure you want to delete this supplier?'),
                                actions: [
                                  TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                                  ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Delete')),
                                ],
                              ),
                            );
                            if (ok == true) _delete(s['id']);
                          },
                        )
                      ],
                    ),
                  );
                },
              ),
            ),
    );
  }
}
