import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminSystemUpdateScreen extends StatefulWidget {
  const AdminSystemUpdateScreen({super.key});

  @override
  State<AdminSystemUpdateScreen> createState() => _AdminSystemUpdateScreenState();
}

class _AdminSystemUpdateScreenState extends State<AdminSystemUpdateScreen> {
  bool _isLoading = false;
  bool _isUpdating = false;

  Future<void> _processUpdate() async {
    setState(() => _isUpdating = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.post('/system/system-update', {});
      if (mounted) {
        final status = res['status'];
        final message = res['message']?[0] ?? 'Update processed';
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(message),
            backgroundColor: status == 'error' ? Colors.red : (status == 'info' ? Colors.blue : Colors.green),
          )
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    } finally {
      if (mounted) setState(() => _isUpdating = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('System Update')),
      body: Center(
        child: Padding(
          padding: const EdgeInsets.all(32.0),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(Icons.system_update, size: 80, color: Colors.blueGrey),
              const SizedBox(height: 24),
              const Text(
                'Upload your update.zip file to update the system to the latest version.\n(Note: File upload placeholder)',
                textAlign: TextAlign.center,
                style: TextStyle(fontSize: 16),
              ),
              const SizedBox(height: 32),
              ElevatedButton.icon(
                onPressed: _isUpdating ? null : _processUpdate,
                icon: _isUpdating ? const SizedBox(width: 24, height: 24, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2)) : const Icon(Icons.upload_file),
                label: Text(_isUpdating ? 'Processing...' : 'Upload & Update'),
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
