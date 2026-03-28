import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminCronLogsScreen extends StatefulWidget {
  final int cronId;
  const AdminCronLogsScreen({super.key, required this.cronId});

  @override
  State<AdminCronLogsScreen> createState() => _AdminCronLogsScreenState();
}

class _AdminCronLogsScreenState extends State<AdminCronLogsScreen> {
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
      final res = await api.get('/cron/schedule/logs/${widget.cronId}');
      setState(() {
        _logs = res['data']?['logs']?['data'] ?? [];
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _flushLogs() async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/cron/schedule/log/flush/${widget.cronId}', {});
      _fetchLogs();
    } catch (e) {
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
        title: const Text('Cron Logs'),
        actions: [
          IconButton(icon: const Icon(Icons.delete_sweep, color: Colors.red), onPressed: _flushLogs),
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetchLogs),
        ],
      ),
      body: _logs.isEmpty
          ? const Center(child: Text('No logs found for this cron job'))
          : ListView.builder(
              itemCount: _logs.length,
              itemBuilder: (context, index) {
                final log = _logs[index];
                final hasError = log['error'] != null;

                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    leading: Icon(
                      hasError ? Icons.error : Icons.check_circle,
                      color: hasError ? Colors.red : Colors.green,
                    ),
                    title: Text('Started: ${log['start_at']}'),
                    subtitle: Text('Ended: ${log['end_at']}\nDuration: ${log['duration']}s\nError: ${log['error'] ?? 'None'}'),
                  ),
                );
              },
            ),
    );
  }
}
