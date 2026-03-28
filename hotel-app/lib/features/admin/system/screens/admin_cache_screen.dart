import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminCacheScreen extends StatefulWidget {
  const AdminCacheScreen({super.key});

  @override
  State<AdminCacheScreen> createState() => _AdminCacheScreenState();
}

class _AdminCacheScreenState extends State<AdminCacheScreen> {
  bool _isClearing = false;

  Future<void> _clearCache() async {
    setState(() => _isClearing = true);
    try {
      final api = context.read<ApiClient>();
      await api.get('/system/optimize-clear');
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Cache cleared successfully!')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    } finally {
      if (mounted) setState(() => _isClearing = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Clear System Cache')),
      body: Center(
        child: Padding(
          padding: const EdgeInsets.all(32.0),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(Icons.cleaning_services, size: 80, color: Colors.blueGrey),
              const SizedBox(height: 24),
              const Text(
                'Clear all compiled views, application cache, route cache, and configuration cache.',
                textAlign: TextAlign.center,
                style: TextStyle(fontSize: 16),
              ),
              const SizedBox(height: 32),
              ElevatedButton.icon(
                onPressed: _isClearing ? null : _clearCache,
                icon: _isClearing ? const SizedBox(width: 24, height: 24, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2)) : const Icon(Icons.delete_sweep),
                label: Text(_isClearing ? 'Clearing...' : 'Clear Cache'),
                style: ElevatedButton.styleFrom(
                  padding: const EdgeInsets.symmetric(horizontal: 32, vertical: 16),
                  textStyle: const TextStyle(fontSize: 18),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
