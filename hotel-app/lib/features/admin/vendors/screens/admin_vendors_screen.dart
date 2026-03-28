import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminVendorsScreen extends StatefulWidget {
  final String status; // 'all', 'active', 'banned'
  const AdminVendorsScreen({super.key, required this.status});

  @override
  State<AdminVendorsScreen> createState() => _AdminVendorsScreenState();
}

class _AdminVendorsScreenState extends State<AdminVendorsScreen> {
  bool _isLoading = true;
  List<dynamic> _vendors = [];

  @override
  void initState() {
    super.initState();
    _fetchVendors();
  }

  @override
  void didUpdateWidget(covariant AdminVendorsScreen oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.status != widget.status) {
      _fetchVendors();
    }
  }

  Future<void> _fetchVendors() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final endpoint = '/hotels/${widget.status}';
      final res = await api.get(endpoint);
      
      setState(() {
        final ownersData = res['data']?['owners']?['data'];
        if (ownersData != null) {
          _vendors = ownersData;
        } else {
          _vendors = res['data']?['owners'] ?? [];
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

  Future<void> _toggleStatus(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/hotels/status/$id', {});
      _fetchVendors();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showVendorDetailDialog(Map<String, dynamic> vendor) async {
    // Fetch full vendor details
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/hotels/detail/${vendor['id']}');
      final detailVendor = res['data']?['owner'] ?? vendor;

      if (mounted) {
        showDialog(
          context: context,
          builder: (context) {
            return AlertDialog(
              title: const Text('Vendor Details'),
              content: SingleChildScrollView(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Text('Name: ${detailVendor['firstname'] ?? ''} ${detailVendor['lastname'] ?? ''}'),
                    Text('Email: ${detailVendor['email'] ?? ''}'),
                    Text('Mobile: ${detailVendor['mobile'] ?? ''}'),
                    Text('Country: ${detailVendor['country_code'] ?? ''}'),
                    Text('Balance: ${detailVendor['balance'] ?? '0.00'}'),
                    const SizedBox(height: 16),
                    const Text('Quick Actions:', style: TextStyle(fontWeight: FontWeight.bold)),
                    Wrap(
                      spacing: 8,
                      children: [
                        ElevatedButton.icon(
                          icon: const Icon(Icons.attach_money, size: 16),
                          label: const Text('Add/Sub Balance'),
                          onPressed: () {
                            ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Navigate to Add/Sub Balance')));
                          },
                        ),
                        ElevatedButton.icon(
                          icon: const Icon(Icons.login, size: 16),
                          label: const Text('Login as Vendor'),
                          onPressed: () {
                            ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Login action triggered')));
                          },
                        ),
                        ElevatedButton.icon(
                          icon: const Icon(Icons.notification_add, size: 16),
                          label: const Text('Send Notification'),
                          onPressed: () {
                            _showSingleNotificationDialog(detailVendor['id']);
                          },
                        ),
                        ElevatedButton.icon(
                          icon: const Icon(Icons.history, size: 16),
                          label: const Text('Login Logs'),
                          onPressed: () {
                            ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Navigate to vendor login logs')));
                          },
                        ),
                        ElevatedButton.icon(
                          icon: const Icon(Icons.settings, size: 16),
                          label: const Text('Hotel Settings'),
                          onPressed: () {
                            ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Navigate to Hotel Settings Form')));
                          },
                        ),
                      ],
                    ),
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Close')),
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

  void _showSingleNotificationDialog(int ownerId) {
    final subjectCtrl = TextEditingController();
    final messageCtrl = TextEditingController();

    showDialog(
      context: context,
      builder: (context) {
        return AlertDialog(
          title: const Text('Send Notification'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(
                controller: subjectCtrl,
                decoration: const InputDecoration(labelText: 'Subject'),
              ),
              const SizedBox(height: 16),
              TextField(
                controller: messageCtrl,
                decoration: const InputDecoration(labelText: 'Message'),
                maxLines: 4,
              ),
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                try {
                  final api = context.read<ApiClient>();
                  await api.post('/hotels/send-notification/$ownerId', {
                    'subject': subjectCtrl.text,
                    'message': messageCtrl.text,
                  });
                  if (mounted) {
                    Navigator.pop(context);
                    ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Notification sent successfully')));
                  }
                } catch (e) {
                  if (mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error sending notification: $e')));
                  }
                }
              },
              child: const Text('Send'),
            ),
          ],
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        title: Text('Manage Vendors - ${widget.status.toUpperCase()}'),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: _fetchVendors,
          ),
        ],
      ),
      body: _vendors.isEmpty
          ? const Center(child: Text('No vendors found'))
          : ListView.builder(
              itemCount: _vendors.length,
              itemBuilder: (context, index) {
                final vendor = _vendors[index];
                final isActive = vendor['status'] == 1;

                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    leading: CircleAvatar(
                      child: Text(vendor['firstname']?[0] ?? 'V'),
                    ),
                    title: Text('${vendor['firstname'] ?? ''} ${vendor['lastname'] ?? ''}'),
                    subtitle: Text('Email: ${vendor['email']}\nMobile: ${vendor['mobile'] ?? 'N/A'}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.info, color: Colors.blue),
                          onPressed: () => _showVendorDetailDialog(vendor),
                        ),
                        Switch(
                          value: isActive,
                          onChanged: (val) => _toggleStatus(vendor['id']),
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
