import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminVendorRequestsScreen extends StatefulWidget {
  const AdminVendorRequestsScreen({super.key});

  @override
  State<AdminVendorRequestsScreen> createState() => _AdminVendorRequestsScreenState();
}

class _AdminVendorRequestsScreenState extends State<AdminVendorRequestsScreen> {
  bool _isLoading = true;
  List<dynamic> _requests = [];

  @override
  void initState() {
    super.initState();
    _fetchRequests();
  }

  Future<void> _fetchRequests() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/vendor/request');
      
      setState(() {
        final ownersData = res['data']?['owners']?['data'];
        if (ownersData != null) {
          _requests = ownersData;
        } else {
          _requests = res['data']?['owners'] ?? [];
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

  Future<void> _approveRequest(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/vendor/request/approve/$id', {});
      _fetchRequests();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Vendor request approved')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _rejectRequest(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/vendor/request/reject/$id', {});
      _fetchRequests();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Vendor request rejected')));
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
        title: const Text('Vendor Requests'),
        actions: [
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetchRequests),
        ],
      ),
      body: _requests.isEmpty
          ? const Center(child: Text('No pending vendor requests'))
          : ListView.builder(
              itemCount: _requests.length,
              itemBuilder: (context, index) {
                final req = _requests[index];

                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    title: Text('${req['firstname'] ?? ''} ${req['lastname'] ?? ''}'),
                    subtitle: Text('Email: ${req['email']}\nMobile: ${req['mobile']}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.check, color: Colors.green),
                          onPressed: () => _approveRequest(req['id']),
                        ),
                        IconButton(
                          icon: const Icon(Icons.close, color: Colors.red),
                          onPressed: () => _rejectRequest(req['id']),
                        ),
                      ],
                    ),
                  ),
                );
              },
            ),
    );
  }
}
