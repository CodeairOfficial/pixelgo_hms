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
  List<dynamic> _categories = [];
  List<dynamic> _groups = [];
  int _page = 1;
  bool _hasMore = true;
  bool _paging = false;
  int? _categoryId;
  int? _groupId;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final params = <String, String>{'page': _page.toString()};
      if (_categoryId != null) params['category_id'] = _categoryId.toString();
      if (_groupId != null) params['group_id'] = _groupId.toString();
      final qs = params.entries.map((e) => '${e.key}=${Uri.encodeComponent(e.value)}').join('&');
      final res = await _api.get('/restaurant/kitchen?$qs');
      final list = res['orders'] ?? {};
      final rows = list['data'] ?? list ?? [];
      final currentPage = int.tryParse(list['current_page']?.toString() ?? '') ?? _page;
      final lastPage = int.tryParse(list['last_page']?.toString() ?? '') ?? currentPage;
      setState(() {
        if (_page == 1) {
          _tickets = rows;
        } else {
          _tickets = [..._tickets, ...rows];
        }
        _categories = res['categories'] ?? _categories;
        _groups = res['groups'] ?? _groups;
        _hasMore = currentPage < lastPage;
        _loading = false;
        _paging = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _refresh() async {
    setState(() {
      _loading = true;
      _page = 1;
      _hasMore = true;
    });
    await _fetch();
  }

  Future<void> _loadMore() async {
    if (_paging || !_hasMore) return;
    setState(() {
      _paging = true;
      _page += 1;
    });
    await _fetch();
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
              onRefresh: _refresh,
              child: ListView.separated(
                itemCount: _tickets.length + (_hasMore ? 2 : 1),
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  if (i == 0) {
                    return Padding(
                      padding: const EdgeInsets.all(16),
                      child: Row(
                        children: [
                          Expanded(
                            child: DropdownButtonFormField<int?>(
                              value: _categoryId,
                              decoration: const InputDecoration(labelText: 'Category'),
                              items: [
                                const DropdownMenuItem<int?>(value: null, child: Text('All')),
                                ..._categories.map<DropdownMenuItem<int?>>(
                                  (c) => DropdownMenuItem<int?>(value: c['id'], child: Text(c['name']?.toString() ?? '')),
                                ),
                              ],
                              onChanged: (v) {
                                setState(() {
                                  _categoryId = v;
                                  _page = 1;
                                  _hasMore = true;
                                  _loading = true;
                                });
                                _fetch();
                              },
                            ),
                          ),
                          const SizedBox(width: 12),
                          Expanded(
                            child: DropdownButtonFormField<int?>(
                              value: _groupId,
                              decoration: const InputDecoration(labelText: 'Group'),
                              items: [
                                const DropdownMenuItem<int?>(value: null, child: Text('All')),
                                ..._groups.map<DropdownMenuItem<int?>>(
                                  (g) => DropdownMenuItem<int?>(value: g['id'], child: Text(g['name']?.toString() ?? '')),
                                ),
                              ],
                              onChanged: (v) {
                                setState(() {
                                  _groupId = v;
                                  _page = 1;
                                  _hasMore = true;
                                  _loading = true;
                                });
                                _fetch();
                              },
                            ),
                          ),
                        ],
                      ),
                    );
                  }

                  final listIndex = i - 1;
                  if (listIndex >= _tickets.length) {
                    if (!_hasMore) return const SizedBox(height: 24);
                    return Padding(
                      padding: const EdgeInsets.all(16),
                      child: Center(
                        child: _paging ? const CircularProgressIndicator() : OutlinedButton(onPressed: _loadMore, child: const Text('Load more')),
                      ),
                    );
                  }

                  final t = _tickets[listIndex];
                  final status = t['status']?.toString() ?? '';
                  final tableName = t['table']?['name'] ?? t['table_name'] ?? 'N/A';
                  final itemsCount = (t['items'] as List?)?.length ?? t['items_count'] ?? 0;
                  return ListTile(
                    leading: CircleAvatar(child: Text('${t['id'] ?? ''}')),
                    title: Text('Table: $tableName'),
                    subtitle: Text('Items: $itemsCount • Status: $status'),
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
