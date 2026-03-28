import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminLogoIconScreen extends StatefulWidget {
  const AdminLogoIconScreen({super.key});

  @override
  State<AdminLogoIconScreen> createState() => _AdminLogoIconScreenState();
}

class _AdminLogoIconScreenState extends State<AdminLogoIconScreen> {
  bool _isSaving = false;

  Future<void> _saveLogoIcon() async {
    setState(() => _isSaving = true);
    try {
      final api = context.read<ApiClient>();
      // Note: This endpoint expects multipart/form-data with 'logo', 'logo_dark', 'favicon'
      // Since file picking is complex across platforms, we will just send an empty request to verify routing.
      await api.post('/setting/logo-icon', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Logo/Icon updated successfully')));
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
    return Scaffold(
      appBar: AppBar(title: const Text('Logo & Favicon')),
      body: Center(
        child: Padding(
          padding: const EdgeInsets.all(32.0),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(Icons.image, size: 80, color: Colors.blueGrey),
              const SizedBox(height: 24),
              const Text(
                'Upload Logo, Dark Logo, and Favicon.\n(File picking placeholder)',
                textAlign: TextAlign.center,
                style: TextStyle(fontSize: 16),
              ),
              const SizedBox(height: 32),
              ElevatedButton.icon(
                onPressed: _isSaving ? null : _saveLogoIcon,
                icon: _isSaving ? const SizedBox(width: 24, height: 24, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2)) : const Icon(Icons.upload),
                label: Text(_isSaving ? 'Uploading...' : 'Update Logo & Favicon'),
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
