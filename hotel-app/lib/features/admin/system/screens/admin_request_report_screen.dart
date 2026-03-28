import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminRequestReportScreen extends StatefulWidget {
  const AdminRequestReportScreen({super.key});

  @override
  State<AdminRequestReportScreen> createState() => _AdminRequestReportScreenState();
}

class _AdminRequestReportScreenState extends State<AdminRequestReportScreen> {
  bool _isLoading = true;
  List<dynamic> _reports = [];

  @override
  void initState() {
    super.initState();
    _fetchReports();
  }

  Future<void> _fetchReports() async {
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/request-report');
      setState(() {
        final reportsData = res['data']?['reports'];
        if (reportsData is List) {
          _reports = reportsData;
        } else if (reportsData != null) {
          _reports = [reportsData];
        } else {
          _reports = [];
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

  void _showReportDialog() {
    final typeCtrl = TextEditingController(text: 'bug');
    final messageCtrl = TextEditingController();

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(builder: (context, setDialogState) {
          return AlertDialog(
            title: const Text('Submit Report / Request'),
            content: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                DropdownButtonFormField<String>(
                  value: typeCtrl.text,
                  decoration: const InputDecoration(labelText: 'Type'),
                  items: const [
                    DropdownMenuItem(value: 'bug', child: Text('Bug Report')),
                    DropdownMenuItem(value: 'feature', child: Text('Feature Request')),
                  ],
                  onChanged: (val) {
                    if (val != null) setDialogState(() => typeCtrl.text = val);
                  },
                ),
                const SizedBox(height: 16),
                TextField(
                  controller: messageCtrl,
                  decoration: const InputDecoration(labelText: 'Message', border: OutlineInputBorder()),
                  maxLines: 4,
                ),
              ],
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
              ElevatedButton(
                onPressed: () async {
                  if (messageCtrl.text.isEmpty) return;
                  try {
                    final api = context.read<ApiClient>();
                    await api.post('/request-report', {
                      'type': typeCtrl.text,
                      'message': messageCtrl.text,
                    });
                    if (mounted) {
                      Navigator.pop(context);
                      _fetchReports();
                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Report submitted')));
                    }
                  } catch (e) {
                    if (mounted) {
                      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                    }
                  }
                },
                child: const Text('Submit'),
              ),
            ],
          );
        });
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        title: const Text('Report & Request'),
        actions: [
          IconButton(icon: const Icon(Icons.add), onPressed: _showReportDialog),
        ],
      ),
      body: _reports.isEmpty
          ? const Center(child: Text('No reports found'))
          : ListView.builder(
              itemCount: _reports.length,
              itemBuilder: (context, index) {
                final r = _reports[index];
                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    title: Text(r['type']?.toString().toUpperCase() ?? 'REPORT'),
                    subtitle: Text(r['message'] ?? ''),
                    trailing: Text(r['status'] ?? ''),
                  ),
                );
              },
            ),
    );
  }
}
