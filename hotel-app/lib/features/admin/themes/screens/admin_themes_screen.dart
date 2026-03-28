import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class AdminThemesScreen extends StatefulWidget {
  const AdminThemesScreen({super.key});

  @override
  State<AdminThemesScreen> createState() => _AdminThemesScreenState();
}

class _AdminThemesScreenState extends State<AdminThemesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _themes = [];

  @override
  void initState() {
    super.initState();
    _fetchThemes();
  }

  Future<void> _fetchThemes() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/themes/');
      if (mounted) {
        setState(() {
          _themes = res['templates'] ?? [];
          _loading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _activateTheme(String name) async {
    try {
      await _api.post('/themes/activate/$name', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Theme Activated')));
        _fetchThemes();
      }
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () {
          // TODO: Implement upload theme form if needed
          ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Upload feature pending')));
        },
        icon: const Icon(Icons.upload),
        label: const Text('Upload Theme'),
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : GridView.builder(
              padding: const EdgeInsets.all(16),
              gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                crossAxisCount: 3,
                crossAxisSpacing: 16,
                mainAxisSpacing: 16,
                childAspectRatio: 0.8,
              ),
              itemCount: _themes.length,
              itemBuilder: (context, index) {
                final theme = _themes[index];
                final isActive = theme['is_active'] == true || theme['is_active'] == 1;
                return Card(
                  clipBehavior: Clip.antiAlias,
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.stretch,
                    children: [
                      Expanded(
                        child: Container(
                          color: Colors.grey.shade200,
                          child: const Icon(Icons.web, size: 64, color: Colors.grey),
                        ),
                      ),
                      Padding(
                        padding: const EdgeInsets.all(8.0),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text(theme['name'] ?? 'Theme', style: const TextStyle(fontWeight: FontWeight.bold)),
                            if (isActive)
                              const Chip(label: Text('Active', style: TextStyle(fontSize: 10)), backgroundColor: Colors.greenAccent)
                            else
                              TextButton(
                                onPressed: () => _activateTheme(theme['name']),
                                child: const Text('Activate'),
                              ),
                          ],
                        ),
                      ),
                    ],
                  ),
                );
              },
            ),
    );
  }
}