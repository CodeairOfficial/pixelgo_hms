import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminSeoScreen extends StatefulWidget {
  const AdminSeoScreen({super.key});

  @override
  State<AdminSeoScreen> createState() => _AdminSeoScreenState();
}

class _AdminSeoScreenState extends State<AdminSeoScreen> {
  bool _isLoading = true;
  bool _isSaving = false;

  final _descriptionCtrl = TextEditingController();
  final _socialTitleCtrl = TextEditingController();
  final _socialDescCtrl = TextEditingController();
  final _keywordsCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetchSeo();
  }

  Future<void> _fetchSeo() async {
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/seo');
      final seoData = res['data']?['seo']?['data_values'];

      if (seoData != null) {
        _descriptionCtrl.text = seoData['description'] ?? '';
        _socialTitleCtrl.text = seoData['social_title'] ?? '';
        _socialDescCtrl.text = seoData['social_description'] ?? '';
        
        final keywords = seoData['keywords'];
        if (keywords is List) {
          _keywordsCtrl.text = keywords.join(', ');
        }
      }
      setState(() => _isLoading = false);
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _saveSeo() async {
    setState(() => _isSaving = true);
    try {
      final api = context.read<ApiClient>();
      
      final keywordsList = _keywordsCtrl.text
          .split(',')
          .map((e) => e.trim())
          .where((e) => e.isNotEmpty)
          .toList();

      await api.post('/seo', {
        'description': _descriptionCtrl.text,
        'social_title': _socialTitleCtrl.text,
        'social_description': _socialDescCtrl.text,
        // The API expects 'keywords' as an array. ApiClient might handle it or we might need to send it specifically.
        // If ApiClient uses FormData, we might need to send them as keywords[0], keywords[1] etc.
        // Let's send as a list for now, Dio usually handles List to FormData correctly.
        'keywords': keywordsList,
      });

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('SEO Configuration updated')));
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
      appBar: AppBar(title: const Text('SEO Configuration')),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            TextField(
              controller: _keywordsCtrl,
              decoration: const InputDecoration(
                labelText: 'Meta Keywords (comma separated)',
                border: OutlineInputBorder(),
              ),
              maxLines: 2,
            ),
            const SizedBox(height: 16),
            TextField(
              controller: _descriptionCtrl,
              decoration: const InputDecoration(
                labelText: 'Meta Description',
                border: OutlineInputBorder(),
              ),
              maxLines: 3,
            ),
            const SizedBox(height: 16),
            TextField(
              controller: _socialTitleCtrl,
              decoration: const InputDecoration(
                labelText: 'Social Title',
                border: OutlineInputBorder(),
              ),
            ),
            const SizedBox(height: 16),
            TextField(
              controller: _socialDescCtrl,
              decoration: const InputDecoration(
                labelText: 'Social Description',
                border: OutlineInputBorder(),
              ),
              maxLines: 3,
            ),
            const SizedBox(height: 24),
            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: _isSaving ? null : _saveSeo,
                child: _isSaving 
                    ? const CircularProgressIndicator(color: Colors.white) 
                    : const Text('Update SEO Settings', style: TextStyle(fontSize: 16)),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
