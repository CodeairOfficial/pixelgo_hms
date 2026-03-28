import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminDepositsScreen extends StatefulWidget {
  final String status; // 'pending', 'approved', 'successful', 'rejected', 'initiated', 'all'
  const AdminDepositsScreen({super.key, required this.status});

  @override
  State<AdminDepositsScreen> createState() => _AdminDepositsScreenState();
}

class _AdminDepositsScreenState extends State<AdminDepositsScreen> {
  bool _isLoading = true;
  List<dynamic> _deposits = [];

  @override
  void initState() {
    super.initState();
    _fetchDeposits();
  }

  @override
  void didUpdateWidget(covariant AdminDepositsScreen oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.status != widget.status) {
      _fetchDeposits();
    }
  }

  Future<void> _fetchDeposits() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/deposit/${widget.status}');
      setState(() {
        _deposits = res['data']?['deposits']?['data'] ?? [];
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _approveDeposit(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/deposit/approve/$id', {});
      _fetchDeposits();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _rejectDeposit(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/deposit/reject', {'id': id});
      _fetchDeposits();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showDepositDetail(int id) async {
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/deposit/details/$id');
      final deposit = res['data']?['deposit'];
      final details = res['data']?['details'];

      if (mounted && deposit != null) {
        showDialog(
          context: context,
          builder: (context) {
            return AlertDialog(
              title: const Text('Deposit Details'),
              content: SingleChildScrollView(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Text('Trx ID: ${deposit['trx']}'),
                    Text('Amount: ${deposit['amount']} ${deposit['method_currency']}'),
                    Text('Charge: ${deposit['charge']}'),
                    Text('Rate: ${deposit['rate']}'),
                    Text('Status: ${deposit['status'] == 1 ? 'Success' : deposit['status'] == 2 ? 'Pending' : deposit['status'] == 3 ? 'Rejected' : 'Initiated'}'),
                    if (details != null) ...[
                      const Divider(),
                      const Text('User Provided Data:', style: TextStyle(fontWeight: FontWeight.bold)),
                      Text(details.toString()),
                    ],
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Close')),
                if (deposit['status'] == 2) ...[
                  ElevatedButton(
                    style: ElevatedButton.styleFrom(backgroundColor: Colors.red),
                    onPressed: () {
                      Navigator.pop(context);
                      _rejectDeposit(id);
                    },
                    child: const Text('Reject', style: TextStyle(color: Colors.white)),
                  ),
                  ElevatedButton(
                    style: ElevatedButton.styleFrom(backgroundColor: Colors.green),
                    onPressed: () {
                      Navigator.pop(context);
                      _approveDeposit(id);
                    },
                    child: const Text('Approve', style: TextStyle(color: Colors.white)),
                  ),
                ],
              ],
            );
          },
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error fetching details: $e')));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        title: Text('Payments - ${widget.status.toUpperCase()}'),
        actions: [
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetchDeposits),
        ],
      ),
      body: _deposits.isEmpty
          ? const Center(child: Text('No payments found'))
          : ListView.builder(
              itemCount: _deposits.length,
              itemBuilder: (context, index) {
                final d = _deposits[index];
                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    title: Text(d['trx'] ?? 'Trx ID'),
                    subtitle: Text('Amount: ${d['amount']}\nUser: ${d['user']?['username'] ?? d['owner']?['username'] ?? 'N/A'}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.info, color: Colors.blue),
                          onPressed: () => _showDepositDetail(d['id']),
                        ),
                        if (widget.status == 'pending') ...[
                          IconButton(
                            icon: const Icon(Icons.check, color: Colors.green),
                            onPressed: () => _approveDeposit(d['id']),
                          ),
                          IconButton(
                            icon: const Icon(Icons.close, color: Colors.red),
                            onPressed: () => _rejectDeposit(d['id']),
                          ),
                        ] else ...[
                          Text(d['status'] == 1 ? 'Approved' : d['status'] == 2 ? 'Pending' : d['status'] == 3 ? 'Rejected' : 'Unknown'),
                        ]
                      ],
                    ),
                  ),
                );
              },
            ),
    );
  }
}
