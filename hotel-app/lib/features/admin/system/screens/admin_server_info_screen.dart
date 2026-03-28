import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminServerInfoScreen extends StatefulWidget {
  const AdminServerInfoScreen({super.key});

  @override
  State<AdminServerInfoScreen> createState() => _AdminServerInfoScreenState();
}

class _AdminServerInfoScreenState extends State<AdminServerInfoScreen> {
  bool _isLoading = true;
  String _currentPHP = '';
  Map<String, dynamic> _serverDetails = {};

  @override
  void initState() {
    super.initState();
    _fetchInfo();
  }

  Future<void> _fetchInfo() async {
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/system/server-info');
      setState(() {
        _currentPHP = res['data']?['currentPHP'] ?? 'Unknown';
        _serverDetails = Map<String, dynamic>.from(res['data']?['serverDetails'] ?? {});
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

    final serverKeys = _serverDetails.keys.toList();

    return Scaffold(
      appBar: AppBar(title: const Text('Server Information')),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(16.0),
            child: ListTile(
              title: const Text('PHP Version'),
              trailing: Text(_currentPHP, style: const TextStyle(fontWeight: FontWeight.bold)),
              tileColor: Colors.blue.withOpacity(0.1),
            ),
          ),
          const Divider(),
          const Padding(
            padding: EdgeInsets.all(8.0),
            child: Text('Server Details', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
          ),
          Expanded(
            child: ListView.builder(
              itemCount: serverKeys.length,
              itemBuilder: (context, index) {
                final key = serverKeys[index];
                final val = _serverDetails[key].toString();
                return ListTile(
                  title: Text(key),
                  subtitle: Text(val),
                );
              },
            ),
          ),
        ],
      ),
    );
  }
}
