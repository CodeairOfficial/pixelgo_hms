import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

import '../../widgets/admin_primitives.dart';

class RestaurantKitchenScreen extends StatefulWidget {
  const RestaurantKitchenScreen({super.key});

  @override
  State<RestaurantKitchenScreen> createState() => _RestaurantKitchenScreenState();
}

class _RestaurantKitchenScreenState extends State<RestaurantKitchenScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<Map<String, dynamic>> _tickets = [];
  List<Map<String, dynamic>> _categories = [];
  List<Map<String, dynamic>> _groups = [];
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
      final list = res is Map ? res['orders'] : null;
      final rows = asMapList(list);
      final bounds = paginatorBounds(list, defaultPage: _page);
      if (!mounted) return;
      setState(() {
        if (_page == 1) {
          _tickets = rows;
        } else {
          _tickets = [..._tickets, ...rows];
        }
        if (res is Map) {
          _categories = asMapList(res['categories']);
          _groups = asMapList(res['groups']);
        }
        _hasMore = bounds.currentPage < bounds.lastPage;
        _loading = false;
        _paging = false;
        _loadError = null;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _paging = false;
        _loadError = e.toString();
      });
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

  Future<void> _complete(dynamic id) async {
    if (id == null) return;
    try {
      await _api.post('/restaurant/kitchen/complete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  void _showKot(dynamic id) async {
    if (id == null) return;
    try {
      final res = await _api.get('/restaurant/kitchen/kot/$id');
      if (!mounted) return;
      final kotText = (res is Map ? res['kot_text']?.toString() : null) ?? 'KOT generated';
      showDialog(
        context: context,
        builder: (c) => AlertDialog(
          backgroundColor: kSheetBg,
          title: const Text('KOT', style: TextStyle(color: MistralColors.ink)),
          content: SizedBox(
            width: 480,
            child: SingleChildScrollView(
              child: Text(kotText, style: const TextStyle(color: MistralColors.ink, fontFamily: 'monospace')),
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Close')),
          ],
        ),
      );
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _loadError != null
              ? AdminErrorView(title: 'Could not load kitchen tickets', message: _loadError!, onRetry: _refresh)
              : Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const AdminSectionTitle(title: 'Kitchen Tickets'),
                      Padding(
                        padding: const EdgeInsets.only(bottom: 12),
                        child: Row(
                          children: [
                            Expanded(
                              child: DropdownButtonFormField<int?>(
                                initialValue: _categoryId,
                                dropdownColor: kSheetBg,
                                style: const TextStyle(color: MistralColors.ink),
                                decoration: adminInput('Category'),
                                items: [
                                  const DropdownMenuItem<int?>(
                                    value: null,
                                    child: Text('All', style: TextStyle(color: MistralColors.ink)),
                                  ),
                                  ..._categories
                                      .where((c) => c['id'] is int)
                                      .map<DropdownMenuItem<int?>>(
                                        (c) => DropdownMenuItem<int?>(
                                          value: c['id'] as int,
                                          child: Text(c['name']?.toString() ?? '',
                                              style: const TextStyle(color: MistralColors.ink)),
                                        ),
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
                                initialValue: _groupId,
                                dropdownColor: kSheetBg,
                                style: const TextStyle(color: MistralColors.ink),
                                decoration: adminInput('Group'),
                                items: [
                                  const DropdownMenuItem<int?>(
                                    value: null,
                                    child: Text('All', style: TextStyle(color: MistralColors.ink)),
                                  ),
                                  ..._groups
                                      .where((g) => g['id'] is int)
                                      .map<DropdownMenuItem<int?>>(
                                        (g) => DropdownMenuItem<int?>(
                                          value: g['id'] as int,
                                          child: Text(g['name']?.toString() ?? '',
                                              style: const TextStyle(color: MistralColors.ink)),
                                        ),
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
                      ),
                      Expanded(
                        child: _tickets.isEmpty
                            ? const AdminEmptyState(
                                icon: Icons.soup_kitchen_outlined,
                                title: 'No kitchen tickets',
                                message: 'New POS orders will appear here for the kitchen team to action.',
                              )
                            : RefreshIndicator(
                                onRefresh: _refresh,
                                child: ListView.separated(
                                  itemCount: _tickets.length + (_hasMore ? 1 : 0),
                                  separatorBuilder: (_, __) => Divider(height: 1),
                                  itemBuilder: (ctx, i) {
                                    if (i >= _tickets.length) {
                                      return Padding(
                                        padding: const EdgeInsets.all(16),
                                        child: Center(
                                          child: _paging
                                              ? const CircularProgressIndicator()
                                              : OutlinedButton(
                                                  onPressed: _loadMore,
                                                  child: const Text('Load more',
                                                      style: TextStyle(color: MistralColors.orange)),
                                                ),
                                        ),
                                      );
                                    }
                                    final t = _tickets[i];
                                    final status = t['status']?.toString() ?? '';
                                    final tableName = (t['table'] is Map
                                            ? t['table']['name']?.toString()
                                            : null) ??
                                        t['table_name']?.toString() ??
                                        'N/A';
                                    final itemsCount = (t['items'] is List ? (t['items'] as List).length : null) ??
                                        t['items_count'] ??
                                        0;
                                    return AdminListTile(
                                      leading: CircleAvatar(
                                        backgroundColor: MistralColors.bgSoft,
                                        child: Text(
                                          '${t['id'] ?? ''}',
                                          style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold),
                                        ),
                                      ),
                                      title: 'Table: $tableName',
                                      subtitle: 'Items: $itemsCount • Status: $status',
                                      trailing: Row(
                                        mainAxisSize: MainAxisSize.min,
                                        children: [
                                          IconButton(
                                            icon: const Icon(Icons.print, color: MistralColors.orange),
                                            tooltip: 'KOT',
                                            onPressed: () => _showKot(t['id']),
                                          ),
                                          IconButton(
                                            icon: const Icon(Icons.check_circle, color: MistralColors.green),
                                            tooltip: 'Mark complete',
                                            onPressed: () => _complete(t['id']),
                                          ),
                                        ],
                                      ),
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
