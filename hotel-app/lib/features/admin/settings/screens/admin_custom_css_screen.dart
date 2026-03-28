import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminCustomCssScreen extends StatefulWidget {
  const AdminCustomCssScreen({super.key});

  @override
  State<AdminCustomCssScreen> createState() => _AdminCustomCssScreenState();
}

class _AdminCustomCssScreenState extends State<AdminCustomCssScreen> {
  bool _isLoading = true;
  bool _isSaving = false;
  final _cssCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetchCss();
  }

  Future<void> _fetchCss() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/custom-css');
      setState(() {
        _cssCtrl.text = res['data']?['css'] ?? '';
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _saveCss() async {
    setState(() => _isSaving = true);
    try {
      final api = context.read<ApiClient>();
      await api.post('/custom-css', {'css': _cssCtrl.text});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Custom CSS updated')));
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
      appBar: AppBar(title: const Text('Custom CSS')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            Expanded(
              child: TextField(
                controller: _cssCtrl,
                maxLines: null,
                expands: true,
                decoration: const InputDecoration(
                  labelText: 'CSS Content',
                  border: OutlineInputBorder(),
                  hintText: '/* Write your custom CSS here */',
                ),
                style: const TextStyle(fontFamily: 'monospace'),
              ),
            ),
            const SizedBox(height: 16),
            SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: _isSaving ? null : _saveCss,
                child: _isSaving ? const CircularProgressIndicator(color: Colors.white) : const Text('Update CSS'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
