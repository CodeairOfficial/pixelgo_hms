import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class AdminDomainsScreen extends StatefulWidget {
  const AdminDomainsScreen({super.key});

  @override
  State<AdminDomainsScreen> createState() => _AdminDomainsScreenState();
}

class _AdminDomainsScreenState extends State<AdminDomainsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _domains = [];

  @override
  void initState() {
    super.initState();
    _fetchDomains();
  }

  Future<void> _fetchDomains() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/custom-domains/');
      if (mounted) {
        setState(() {
          _domains = res['domains']?['data'] ?? res['domains'] ?? [];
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

  Future<void> _verifyDomain(int id) async {
    try {
      await _api.post('/custom-domains/verify/$id', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Domain Verified')));
        _fetchDomains();
      }
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }

  Future<void> _updateStatus(int id) async {
    try {
      await _api.post('/custom-domains/status/$id', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Status Updated')));
        _fetchDomains();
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
          : _domains.isEmpty
              ? const Center(child: Text('No custom domains found'))
              : ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: _domains.length,
                  itemBuilder: (context, index) {
                    final domain = _domains[index];
                    final isVerified = domain['status'] == 1;
                    return Card(
                      child: ListTile(
                        leading: Icon(
                          isVerified ? Icons.check_circle : Icons.pending,
                          color: isVerified ? Colors.green : Colors.orange,
                        ),
                        title: Text(domain['custom_domain'] ?? 'Unknown Domain'),
                        subtitle: Text('Owner: ${domain['vendor']?['username'] ?? 'N/A'}'),
                        trailing: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            if (!isVerified)
                              IconButton(
                                icon: const Icon(Icons.verified, color: Colors.blue),
                                tooltip: 'Verify',
                                onPressed: () => _verifyDomain(domain['id']),
                              ),
                            Switch(
                              value: isVerified,
                              onChanged: (_) => _updateStatus(domain['id']),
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