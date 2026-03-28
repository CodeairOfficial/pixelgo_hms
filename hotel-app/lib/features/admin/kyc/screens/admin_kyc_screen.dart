import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class AdminKycScreen extends StatefulWidget {
  final String status; // 'pending', 'approved', 'rejected', 'all'
  const AdminKycScreen({super.key, required this.status});

  @override
  State<AdminKycScreen> createState() => _AdminKycScreenState();
}

class _AdminKycScreenState extends State<AdminKycScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _kycRequests = [];

  @override
  void initState() {
    super.initState();
    _fetchKyc();
  }

  @override
  void didUpdateWidget(AdminKycScreen oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.status != widget.status) {
      _fetchKyc();
    }
  }

  Future<void> _fetchKyc() async {
    setState(() => _loading = true);
    try {
      String endpoint = '/kyc/';
      if (widget.status == 'pending') endpoint = '/kyc/pending';
      if (widget.status == 'approved') endpoint = '/kyc/approved';
      if (widget.status == 'rejected') endpoint = '/kyc/rejected';

      final res = await _api.get(endpoint);
      if (mounted) {
        setState(() {
          _kycRequests = res['kyc']?['data'] ?? res['kyc'] ?? [];
          _loading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _actionKyc(int id, String action) async {
    try {
      await _api.post('/kyc/$action/$id', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('KYC $action successful')));
        _fetchKyc();
      }
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _kycRequests.isEmpty
              ? Center(child: Text('No ${widget.status} KYC requests found'))
              : ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: _kycRequests.length,
                  itemBuilder: (context, index) {
                    final kyc = _kycRequests[index];
                    return Card(
                      child: ListTile(
                        leading: const CircleAvatar(child: Icon(Icons.badge)),
                        title: Text('Owner: ${kyc['owner']?['firstname'] ?? 'Unknown'}'),
                        subtitle: Text('Status: ${_getStatus(kyc['status'])}'),
                        trailing: kyc['status'] == 0
                            ? Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  IconButton(
                                    icon: const Icon(Icons.check, color: Colors.green),
                                    onPressed: () => _actionKyc(kyc['id'], 'approve'),
                                  ),
                                  IconButton(
                                    icon: const Icon(Icons.close, color: Colors.red),
                                    onPressed: () => _actionKyc(kyc['id'], 'reject'),
                                  ),
                                ],
                              )
                            : null,
                      ),
                    );
                  },
                ),
    );
  }

  String _getStatus(dynamic status) {
    if (status == 1) return 'Approved';
    if (status == 2) return 'Rejected';
    return 'Pending';
  }
}