import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class CustomDomainsScreen extends StatefulWidget {
  const CustomDomainsScreen({super.key});

  @override
  State<CustomDomainsScreen> createState() => _CustomDomainsScreenState();
}

class _CustomDomainsScreenState extends State<CustomDomainsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _domains = [];
  List<dynamic> _hotels = [];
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
      final data = await _api.get('/hotel/custom-domain?page=$_page');
      final list = data['domains'];
      final rows = list?['data'] ?? list ?? [];
      final currentPage = int.tryParse(list?['current_page']?.toString() ?? '') ?? _page;
      final lastPage = int.tryParse(list?['last_page']?.toString() ?? '') ?? currentPage;
      setState(() {
        if (_page == 1) {
          _domains = rows;
        } else {
          _domains = [..._domains, ...rows];
        }
        _hotels = data['hotels'] ?? _hotels;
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

  Future<void> _verify(int id) async {
    try {
      await _api.post('/hotel/custom-domain/verify/$id', {});
      await _fetch();
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Verification requested')));
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _delete(int id) async {
    try {
      await _api.delete('/hotel/custom-domain/delete/$id');
      await _fetch();
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Domain removed')));
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _openForm() async {
    int? selectedHotelId = _hotels.isNotEmpty ? _hotels.first['id'] : null;
    final domainCtrl = TextEditingController();
    await showDialog(
      context: context,
      builder: (c) => AlertDialog(
        title: const Text('Add Custom Domain'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            DropdownButtonFormField<int>(
              value: selectedHotelId,
              items: _hotels.map<DropdownMenuItem<int>>((h) => DropdownMenuItem(value: h['id'], child: Text(h['name'] ?? 'Hotel'))).toList(),
              onChanged: (v) => selectedHotelId = v,
              decoration: const InputDecoration(labelText: 'Hotel'),
            ),
            const SizedBox(height: 16),
            TextField(controller: domainCtrl, decoration: const InputDecoration(labelText: 'Domain (e.g., hotel.example.com)')),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              if (selectedHotelId == null || domainCtrl.text.trim().isEmpty) {
                ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('All fields are required')));
                return;
              }
              try {
                await _api.post('/hotel/custom-domain/store', {
                  'hotel_id': selectedHotelId,
                  'domain': domainCtrl.text.trim(),
                });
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
            child: const Text('Add'),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Custom Domains'),
        actions: [
          IconButton(onPressed: _openForm, icon: const Icon(Icons.add)),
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
                itemCount: _domains.length + (_hasMore ? 1 : 0),
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  if (i >= _domains.length) {
                    return Padding(
                      padding: const EdgeInsets.all(16),
                      child: Center(
                        child: _paging
                            ? const CircularProgressIndicator()
                            : OutlinedButton(onPressed: _loadMore, child: const Text('Load more')),
                      ),
                    );
                  }
                  final d = _domains[i];
                  final hotelName = d['hotel']?['name'] ?? '';
                  final status = d['verification_status']?.toString() ?? 'pending';
                  return ListTile(
                    title: Text(d['custom_domain'] ?? ''),
                    subtitle: Text('$hotelName • $status'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(onPressed: () => _verify(d['id']), icon: const Icon(Icons.verified)),
                        IconButton(
                          onPressed: () async {
                            final ok = await showDialog<bool>(
                              context: context,
                              builder: (c) => AlertDialog(
                                title: const Text('Remove Domain'),
                                content: const Text('Are you sure you want to remove this custom domain?'),
                                actions: [
                                  TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                                  ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Remove')),
                                ],
                              ),
                            );
                            if (ok == true) {
                              await _delete(d['id']);
                            }
                          },
                          icon: const Icon(Icons.delete, color: MistralColors.red),
                        ),
                      ],
                    ),
                  );
                },
              ),
            ),
    );
  }
}
