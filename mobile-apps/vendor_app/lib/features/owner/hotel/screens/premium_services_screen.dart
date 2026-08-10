import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class PremiumServicesScreen extends StatefulWidget {
  const PremiumServicesScreen({super.key});

  @override
  State<PremiumServicesScreen> createState() => _PremiumServicesScreenState();
}

class _PremiumServicesScreenState extends State<PremiumServicesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _items = [];
  int _page = 1;
  bool _hasMore = true;
  bool _paging = false;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final data = await _api.get('/hotel/premium-service?page=$_page');
      final list = data['extraServices'];
      final rows = list?['data'] ?? list ?? [];
      final currentPage = int.tryParse(list?['current_page']?.toString() ?? '') ?? _page;
      final lastPage = int.tryParse(list?['last_page']?.toString() ?? '') ?? currentPage;
      setState(() {
        if (_page == 1) {
          _items = rows;
        } else {
          _items = [..._items, ...rows];
        }
        _hasMore = currentPage < lastPage;
        _loading = false;
        _paging = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _loadMore() async {
    if (_paging || !_hasMore) return;
    setState(() {
      _paging = true;
      _page += 1;
    });
    await _fetch();
  }

  Future<void> _openForm({Map<String, dynamic>? item}) async {
    final nameCtrl = TextEditingController(text: item?['name']?.toString() ?? '');
    final costCtrl = TextEditingController(text: item?['cost']?.toString() ?? '');
    await showDialog(
      context: context,
      builder: (c) => AlertDialog(
        title: Text(item == null ? 'Add Service' : 'Edit Service'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(controller: nameCtrl, decoration: const InputDecoration(labelText: 'Name')),
            const SizedBox(height: 16),
            TextField(controller: costCtrl, decoration: const InputDecoration(labelText: 'Cost'), keyboardType: TextInputType.number),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              if (nameCtrl.text.trim().isEmpty || costCtrl.text.trim().isEmpty) {
                ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('All fields are required')));
                return;
              }
              try {
                if (item == null) {
                  await _api.post('/hotel/premium-service/save', {
                    'name': nameCtrl.text.trim(),
                    'cost': int.tryParse(costCtrl.text.trim()) ?? 0,
                  });
                } else {
                  await _api.post('/hotel/premium-service/save/${item['id']}', {
                    'name': nameCtrl.text.trim(),
                    'cost': int.tryParse(costCtrl.text.trim()) ?? 0,
                  });
                }
                if (mounted) Navigator.pop(c);
                  setState(() {
                    _page = 1;
                    _hasMore = true;
                    _loading = true;
                  });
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
        title: const Text('Premium Services'),
        actions: [
          IconButton(onPressed: () => _openForm(), icon: const Icon(Icons.add)),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: () async {
                setState(() {
                  _page = 1;
                  _hasMore = true;
                  _loading = true;
                });
                await _fetch();
              },
              child: ListView.separated(
                itemCount: _items.length + (_hasMore ? 1 : 0),
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  if (i >= _items.length) {
                    return Padding(
                      padding: const EdgeInsets.all(16),
                      child: Center(
                        child: _paging
                            ? const CircularProgressIndicator()
                            : OutlinedButton(onPressed: _loadMore, child: const Text('Load more')),
                      ),
                    );
                  }
                  final it = _items[i];
                  final active = (it['status'] ?? 1) == 1;
                  return ListTile(
                    title: Text(it['name'] ?? ''),
                    subtitle: Text('Cost: ${it['cost']}'),
                    trailing: IconButton(onPressed: () => _openForm(item: it), icon: const Icon(Icons.edit)),
                  );
                },
              ),
            ),
    );
  }
}
