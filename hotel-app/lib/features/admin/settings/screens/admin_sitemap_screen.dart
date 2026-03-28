import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminSitemapScreen extends StatefulWidget {
  const AdminSitemapScreen({super.key});

  @override
  State<AdminSitemapScreen> createState() => _AdminSitemapScreenState();
}

class _AdminSitemapScreenState extends State<AdminSitemapScreen> {
  bool _isLoading = true;
  bool _isSaving = false;
  final _sitemapCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetchSetting();
  }

  Future<void> _fetchSetting() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/sitemap');
      setState(() {
        _sitemapCtrl.text = res['data']?['sitemap'] ?? '';
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _saveSetting() async {
    setState(() => _isSaving = true);
    try {
      final api = context.read<ApiClient>();
      await api.post('/sitemap', {'sitemap': _sitemapCtrl.text});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('sitemap.xml updated')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    } finally {
      if (mounted) setState(() => _isSaving = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(title: const Text('Sitemap XML')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            Expanded(
              child: TextField(
                controller: _sitemapCtrl,
                maxLines: null,
                expands: true,
                decoration: const InputDecoration(
                  labelText: 'sitemap.xml content',
                  border: OutlineInputBorder(),
                ),
                style: const TextStyle(fontFamily: 'monospace'),
              ),
            ),
            const SizedBox(height: 16),
            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: _isSaving ? null : _saveSetting,
                child: _isSaving ? const CircularProgressIndicator(color: Colors.white) : const Text('Update sitemap.xml'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
