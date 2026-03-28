import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminReportsScreen extends StatefulWidget {
  final String reportType; // 'transaction', 'login/history', 'login/owner/history', 'notification/history'
  final String title;

  const AdminReportsScreen({super.key, required this.reportType, required this.title});

  @override
  State<AdminReportsScreen> createState() => _AdminReportsScreenState();
}

class _AdminReportsScreenState extends State<AdminReportsScreen> {
  bool _isLoading = true;
  List<dynamic> _logs = [];

  @override
  void initState() {
    super.initState();
    _fetchLogs();
  }

  @override
  void didUpdateWidget(covariant AdminReportsScreen oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.reportType != widget.reportType) {
      _fetchLogs();
    }
  }

  Future<void> _fetchLogs() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/report/${widget.reportType}');
      
      setState(() {
        if (widget.reportType == 'transaction') {
          _logs = res['data']?['transactions']?['data'] ?? [];
        } else if (widget.reportType.contains('login')) {
          _logs = res['data']?['loginLogs']?['data'] ?? [];
        } else if (widget.reportType.contains('notification')) {
          _logs = res['data']?['logs']?['data'] ?? [];
        } else {
          _logs = [];
        }
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showNotificationDetail(int id) async {
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/report/email/details/$id');
      final email = res['data']?['email'];
      
      if (mounted && email != null) {
        showDialog(
          context: context,
          builder: (context) => AlertDialog(
            title: const Text('Notification Details'),
            content: SingleChildScrollView(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text('Subject: ${email['subject']}'),
                  Text('Sent to: ${email['user']?['username'] ?? 'Unknown'}'),
                  Text('Sent via: ${email['sender'] ?? 'Email'}'),
                  const Divider(),
                  const Text('Message Body:', style: TextStyle(fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  // In a real app we might use flutter_html here, but Text works for raw fallback
                  Text(email['message'] ?? 'No content'),
                ],
              ),
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(context), child: const Text('Close')),
            ],
          ),
        );
      }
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
        title: Text(widget.title),
        actions: [
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetchLogs),
        ],
      ),
      body: _logs.isEmpty
          ? const Center(child: Text('No records found'))
          : ListView.builder(
              itemCount: _logs.length,
              itemBuilder: (context, index) {
                final log = _logs[index];
                
                if (widget.reportType == 'transaction') {
                  return Card(
                    margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                    child: ListTile(
                      title: Text(log['trx'] ?? 'Transaction'),
                      subtitle: Text('${log['details'] ?? ''}\nDate: ${log['created_at']}'),
                      trailing: Text('${log['trx_type'] ?? ''} ${log['amount'] ?? ''}'),
                    ),
                  );
                } else if (widget.reportType.contains('login')) {
                  return Card(
                    margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                    child: ListTile(
                      title: Text(log['user_ip'] ?? log['owner_ip'] ?? 'Unknown IP'),
                      subtitle: Text('Browser: ${log['browser']} | OS: ${log['os']}\nDate: ${log['created_at']}'),
                    ),
                  );
                } else if (widget.reportType.contains('notification')) {
                  return Card(
                    margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                    child: ListTile(
                      title: Text(log['subject'] ?? 'Notification'),
                      subtitle: Text('Sent via: ${log['sender'] ?? 'Email'}\nDate: ${log['created_at']}'),
                      trailing: IconButton(
                        icon: const Icon(Icons.info, color: Colors.blue),
                        onPressed: () => _showNotificationDetail(log['id']),
                      ),
                    ),
                  );
                }
                
                return const SizedBox.shrink();
              },
            ),
    );
  }
}
