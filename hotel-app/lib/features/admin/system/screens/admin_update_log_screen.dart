import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminUpdateLogScreen extends StatefulWidget {
  const AdminUpdateLogScreen({super.key});

  @override
  State<AdminUpdateLogScreen> createState() => _AdminUpdateLogScreenState();
}

class _AdminUpdateLogScreenState extends State<AdminUpdateLogScreen> {
  bool _isLoading = true;
  List<dynamic> _logs = [];

  @override
  void initState() {
    super.initState();
    _fetchLogs();
  }

  Future<void> _fetchLogs() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/system/system-update/log');
      setState(() {
        _logs = res['data']?['updates']?['data'] ?? [];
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
      appBar: AppBar(
        title: const Text('System Update Logs'),
        actions: [
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetchLogs),
        ],
      ),
      body: _logs.isEmpty
          ? const Center(child: Text('No update logs found'))
          : ListView.builder(
              itemCount: _logs.length,
              itemBuilder: (context, index) {
                final log = _logs[index];
                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    title: Text('Version: ${log['version']}'),
                    subtitle: Text('Updated at: ${log['created_at']}\nDetails: ${log['update_log']}'),
                  ),
                );
              },
            ),
    );
  }
}
