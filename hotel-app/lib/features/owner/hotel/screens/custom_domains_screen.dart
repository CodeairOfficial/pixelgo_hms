import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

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

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final data = await _api.get('/hotel/custom-domain/');
      setState(() {
        _domains = (data['domains']?['data']) ?? data['domains'] ?? [];
        _hotels = data['hotels'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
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
      final res = await _api.postRaw('/api/owner/hotel/custom-domain/delete/$id', {'_method': 'DELETE'});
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
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _domains.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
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
                          icon: const Icon(Icons.delete, color: Colors.redAccent),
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
