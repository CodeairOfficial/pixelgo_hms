import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantKitchenScreen extends StatefulWidget {
  const RestaurantKitchenScreen({super.key});

  @override
  State<RestaurantKitchenScreen> createState() => _RestaurantKitchenScreenState();
}

class _RestaurantKitchenScreenState extends State<RestaurantKitchenScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _tickets = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/restaurant/kitchen');
      setState(() {
        _tickets = res['tickets']?['data'] ?? res['tickets'] ?? res['orders'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _complete(int id) async {
    try {
      await _api.post('/restaurant/kitchen/complete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  void _showKot(int id) async {
    try {
      final res = await _api.get('/restaurant/kitchen/kot/$id');
      if (!mounted) return;
      showDialog(
        context: context,
        builder: (c) => AlertDialog(
          title: const Text('KOT'),
          content: SizedBox(
            width: 480,
            child: SingleChildScrollView(
              child: Text(res['kot_text'] ?? 'KOT generated'),
            ),
          ),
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
      appBar: AppBar(title: const Text('Kitchen Tickets')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _tickets.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final t = _tickets[i];
                  final status = t['status']?.toString() ?? '';
                  return ListTile(
                    leading: CircleAvatar(child: Text('${t['id'] ?? ''}')),
                    title: Text('Table: ${t['table'] ?? t['table_name'] ?? 'N/A'}'),
                    subtitle: Text('Items: ${t['items_count'] ?? t['lines']?.length ?? 0} • Status: $status'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(icon: const Icon(Icons.print), onPressed: () => _showKot(t['id'])),
                        IconButton(icon: const Icon(Icons.check_circle, color: Colors.green), onPressed: () => _complete(t['id'])),
                      ],
                    ),
                  );
                },
              ),
            ),
    );
  }
}
