import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminWithdrawalsScreen extends StatefulWidget {
  final String status; // 'pending', 'approved', 'rejected', 'all'
  const AdminWithdrawalsScreen({super.key, required this.status});

  @override
  State<AdminWithdrawalsScreen> createState() => _AdminWithdrawalsScreenState();
}

class _AdminWithdrawalsScreenState extends State<AdminWithdrawalsScreen> {
  bool _isLoading = true;
  List<dynamic> _withdrawals = [];

  @override
  void initState() {
    super.initState();
    _fetchWithdrawals();
  }

  @override
  void didUpdateWidget(covariant AdminWithdrawalsScreen oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.status != widget.status) {
      _fetchWithdrawals();
    }
  }

  Future<void> _fetchWithdrawals() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/withdraw/${widget.status}');
      setState(() {
        _withdrawals = res['data']?['withdrawals']?['data'] ?? [];
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _approveWithdrawal(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/withdraw/approve', {'id': id});
      _fetchWithdrawals();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _rejectWithdrawal(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/withdraw/reject', {'id': id});
      _fetchWithdrawals();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showWithdrawalDetail(int id) async {
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/withdraw/details/$id');
      final w = res['data']?['withdrawal'];

      if (mounted && w != null) {
        showDialog(
          context: context,
          builder: (context) {
            return AlertDialog(
              title: const Text('Withdrawal Details'),
              content: SingleChildScrollView(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Text('Trx ID: ${w['trx']}'),
                    Text('Amount: ${w['amount']}'),
                    Text('Charge: ${w['charge']}'),
                    Text('Rate: ${w['rate']}'),
                    Text('Method: ${w['method']?['name'] ?? 'Unknown'}'),
                    Text('Status: ${w['status'] == 1 ? 'Approved' : w['status'] == 2 ? 'Pending' : w['status'] == 3 ? 'Rejected' : 'Unknown'}'),
                    const Divider(),
                    const Text('User/Owner Info:', style: TextStyle(fontWeight: FontWeight.bold)),
                    Text('Name: ${w['owner']?['firstname'] ?? 'N/A'}'),
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Close')),
                if (w['status'] == 2) ...[
                  ElevatedButton(
                    style: ElevatedButton.styleFrom(backgroundColor: Colors.red),
                    onPressed: () {
                      Navigator.pop(context);
                      _rejectWithdrawal(id);
                    },
                    child: const Text('Reject', style: TextStyle(color: Colors.white)),
                  ),
                  ElevatedButton(
                    style: ElevatedButton.styleFrom(backgroundColor: Colors.green),
                    onPressed: () {
                      Navigator.pop(context);
                      _approveWithdrawal(id);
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
        title: Text('Withdrawals - ${widget.status.toUpperCase()}'),
        actions: [
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetchWithdrawals),
        ],
      ),
      body: _withdrawals.isEmpty
          ? const Center(child: Text('No withdrawals found'))
          : ListView.builder(
              itemCount: _withdrawals.length,
              itemBuilder: (context, index) {
                final w = _withdrawals[index];
                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    title: Text(w['trx'] ?? 'Trx ID'),
                    subtitle: Text('Amount: ${w['amount']}\nUser: ${w['user']?['username'] ?? w['owner']?['username'] ?? 'N/A'}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.info, color: Colors.blue),
                          onPressed: () => _showWithdrawalDetail(w['id']),
                        ),
                        if (widget.status == 'pending') ...[
                          IconButton(
                            icon: const Icon(Icons.check, color: Colors.green),
                            onPressed: () => _approveWithdrawal(w['id']),
                          ),
                          IconButton(
                            icon: const Icon(Icons.close, color: Colors.red),
                            onPressed: () => _rejectWithdrawal(w['id']),
                          ),
                        ] else ...[
                          Text(w['status'] == 1 ? 'Approved' : w['status'] == 2 ? 'Pending' : w['status'] == 3 ? 'Rejected' : 'Unknown'),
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
