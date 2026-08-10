import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class TopItemsScreen extends StatefulWidget {
  const TopItemsScreen({super.key});

  @override
  State<TopItemsScreen> createState() => _TopItemsScreenState();
}

class _TopItemsScreenState extends State<TopItemsScreen> {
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
      final res = await _api.get('/restaurant/report/top-items');
      setState(() {
        _items = res['items'] ?? res['topItems'] ?? [];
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
      appBar: AppBar(title: const Text('Top Items')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : ListView.separated(
              itemCount: _items.length,
              separatorBuilder: (_, __) => const Divider(height: 1),
              itemBuilder: (ctx, i) {
                final it = _items[i];
                final name = it['name'] ?? it['item_name'] ?? 'Item';
                final qty = it['quantity'] ?? it['count'] ?? 0;
                final rev = it['revenue'] ?? it['total'] ?? 0;
                return ListTile(
                  leading: CircleAvatar(child: Text('${i + 1}')),
                  title: Text(name),
                  subtitle: Text('Orders: $qty'),
                  trailing: Text('$rev', style: const TextStyle(fontWeight: FontWeight.bold)),
                );
              },
            ),
    );
  }
}
