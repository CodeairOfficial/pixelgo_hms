import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class KycManagementScreen extends StatefulWidget {
  const KycManagementScreen({super.key});

  @override
  State<KycManagementScreen> createState() => _KycManagementScreenState();
}

class _KycManagementScreenState extends State<KycManagementScreen> {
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
      final res = await _api.get('/kyc/');
      setState(() {
        _items = res['items']?['data'] ?? res['items'] ?? res['guests'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _show(dynamic g) async {
    try {
      final id = g['id'] ?? g['guest_id'];
      final res = await _api.get('/kyc/show/$id');
      final files = res['files'] ?? [];
      if (!mounted) return;
      showDialog(
        context: context,
        builder: (c) => AlertDialog(
          title: Text('KYC • ${g['name'] ?? 'Guest'}'),
          content: SizedBox(
            width: 520,
            child: ListView.builder(
              shrinkWrap: true,
              itemCount: files.length,
              itemBuilder: (ctx, i) {
                final f = files[i];
                return ListTile(
                  dense: true,
                  title: Text(f['type']?.toString() ?? 'File'),
                  trailing: TextButton(
                    onPressed: () => _download(id, f['type'] ?? 'id'),
                    child: const Text('Download'),
                  ),
                );
              },
            ),
          ),
          actions: [TextButton(onPressed: () => Navigator.pop(c), child: const Text('Close'))],
        ),
      );
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _download(dynamic guestId, dynamic type) async {
    try {
      await _api.get('/kyc/download/$guestId/$type');
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Download initiated')));
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('KYC Management')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _items.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final g = _items[i];
                  return ListTile(
                    leading: const CircleAvatar(child: Icon(Icons.verified_user)),
                    title: Text(g['name']?.toString() ?? 'Guest'),
                    subtitle: Text('Submitted: ${g['submitted_at'] ?? g['created_at'] ?? ''}'),
                    trailing: TextButton(onPressed: () => _show(g), child: const Text('View')),
                  );
                },
              ),
            ),
    );
  }
}
