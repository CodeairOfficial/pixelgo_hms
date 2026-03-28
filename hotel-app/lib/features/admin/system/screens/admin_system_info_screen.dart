import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminSystemInfoScreen extends StatefulWidget {
  const AdminSystemInfoScreen({super.key});

  @override
  State<AdminSystemInfoScreen> createState() => _AdminSystemInfoScreenState();
}

class _AdminSystemInfoScreenState extends State<AdminSystemInfoScreen> {
  bool _isLoading = true;
  String _laravelVersion = '';
  String _timeZone = '';

  @override
  void initState() {
    super.initState();
    _fetchInfo();
  }

  Future<void> _fetchInfo() async {
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/system/info');
      setState(() {
        _laravelVersion = res['data']?['laravelVersion'] ?? 'Unknown';
        _timeZone = res['data']?['timeZone'] ?? 'Unknown';
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(title: const Text('Application Information')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            ListTile(
              title: const Text('Laravel Version'),
              trailing: Text(_laravelVersion, style: const TextStyle(fontWeight: FontWeight.bold)),
              tileColor: Colors.blue.withOpacity(0.1),
            ),
            const SizedBox(height: 8),
            ListTile(
              title: const Text('Timezone'),
              trailing: Text(_timeZone, style: const TextStyle(fontWeight: FontWeight.bold)),
              tileColor: Colors.blue.withOpacity(0.1),
            ),
          ],
        ),
      ),
    );
  }
}
