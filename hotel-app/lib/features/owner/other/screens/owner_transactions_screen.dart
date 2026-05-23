import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';
import '../../../../core/config/app_config.dart';
import 'package:url_launcher/url_launcher.dart';

class OwnerTransactionsScreen extends StatefulWidget {
  const OwnerTransactionsScreen({super.key});

  @override
  State<OwnerTransactionsScreen> createState() => _OwnerTransactionsScreenState();
}

class _OwnerTransactionsScreenState extends State<OwnerTransactionsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _transactions = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/transactions');
      setState(() {
        _transactions = res['transactions']?['data'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _updateStatus(int id, String status) async {
    setState(() => _loading = true);
    try {
      await _api.post('/transactions/$id/status', {'status': status});
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Status updated')));
      _fetch();
    } catch (e) {
      setState(() => _loading = false);
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Pending Transactions')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _transactions.isEmpty
              ? const Center(child: Text('No transactions found'))
              : ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: _transactions.length,
                  itemBuilder: (context, index) {
                    final tx = _transactions[index];
                    final booking = tx['booking'] ?? {};
                    return Card(
                      child: ListTile(
                        title: Text('Booking #${booking['booking_number']} - ${tx['gateway_name']?.toUpperCase()}'),
                        subtitle: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text('Amount: ${tx['amount']} | Txn ID: ${tx['transaction_id']}'),
                            if (tx['payment_proof'] != null)
                              TextButton(
                                onPressed: () async {
                                  // Open proof image
                                  final url = Uri.parse('${AppConfig.baseDomain}/assets/images/payment_proofs/${tx['payment_proof']}');
                                  if (await canLaunchUrl(url)) {
                                    await launchUrl(url);
                                  }
                                },
                                child: const Text('View Proof'),
                              )
                          ],
                        ),
                        trailing: tx['status'] == 'pending'
                            ? PopupMenuButton<String>(
                                onSelected: (val) => _updateStatus(tx['id'], val),
                                itemBuilder: (context) => [
                                  const PopupMenuItem(value: 'completed', child: Text('Approve')),
                                  const PopupMenuItem(value: 'declined', child: Text('Decline')),
                                ],
                              )
                            : Chip(
                                label: Text(tx['status'].toUpperCase()),
                                backgroundColor: tx['status'] == 'completed' ? Colors.green.shade100 : Colors.red.shade100,
                              ),
                      ),
                    );
                  },
                ),
    );
  }
}
