import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminUsersScreen extends StatefulWidget {
  final String status; // 'all', 'active', 'banned', 'email-unverified', 'mobile-unverified'
  const AdminUsersScreen({super.key, required this.status});

  @override
  State<AdminUsersScreen> createState() => _AdminUsersScreenState();
}

class _AdminUsersScreenState extends State<AdminUsersScreen> {
  bool _isLoading = true;
  List<dynamic> _users = [];

  @override
  void initState() {
    super.initState();
    _fetchUsers();
  }

  @override
  void didUpdateWidget(covariant AdminUsersScreen oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.status != widget.status) {
      _fetchUsers();
    }
  }

  Future<void> _fetchUsers() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final endpoint = '/users/${widget.status}';
      final res = await api.get(endpoint);
      
      setState(() {
        final usersData = res['data']?['users']?['data'];
        if (usersData != null) {
          _users = usersData;
        } else {
          _users = res['data']?['users'] ?? [];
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
      await api.post('/users/status/$id', {});
      _fetchUsers();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showUserDetailDialog(Map<String, dynamic> user) async {
    // Fetch full user details first
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/users/detail/${user['id']}');
      final detailUser = res['data']?['user'] ?? user;

      if (mounted) {
        showDialog(
          context: context,
          builder: (context) {
            return AlertDialog(
              title: const Text('User Details'),
              content: SingleChildScrollView(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Text('Name: ${detailUser['firstname'] ?? ''} ${detailUser['lastname'] ?? ''}'),
                    Text('Email: ${detailUser['email'] ?? ''}'),
                    Text('Mobile: ${detailUser['mobile'] ?? ''}'),
                    Text('Country: ${detailUser['country_code'] ?? ''}'),
                    Text('Balance: ${detailUser['balance'] ?? '0.00'}'),
                    const SizedBox(height: 16),
                    const Text('Quick Actions:', style: TextStyle(fontWeight: FontWeight.bold)),
                    Wrap(
                      spacing: 8,
                      children: [
                        ElevatedButton.icon(
                          icon: const Icon(Icons.attach_money, size: 16),
                          label: const Text('Add/Sub Balance'),
                          onPressed: () {
                            ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Navigate to Add/Sub Balance Form')));
                          },
                        ),
                        ElevatedButton.icon(
                          icon: const Icon(Icons.login, size: 16),
                          label: const Text('Login as User'),
                          onPressed: () {
                            ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Login action triggered')));
                          },
                        ),
                        ElevatedButton.icon(
                          icon: const Icon(Icons.notification_add, size: 16),
                          label: const Text('Send Notification'),
                          onPressed: () {
                            _showSingleNotificationDialog(detailUser['id']);
                          },
                        ),
                        ElevatedButton.icon(
                          icon: const Icon(Icons.history, size: 16),
                          label: const Text('Login Logs'),
                          onPressed: () {
                            ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Navigate to user login logs')));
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

  void _showSingleNotificationDialog(int userId) {
    final subjectCtrl = TextEditingController();
    final messageCtrl = TextEditingController();
    String _via = 'email';

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setDialogState) {
            return AlertDialog(
              title: const Text('Send Notification'),
              content: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  DropdownButtonFormField<String>(
                    value: _via,
                    decoration: const InputDecoration(labelText: 'Via'),
                    items: const [
                      DropdownMenuItem(value: 'email', child: Text('Email')),
                      DropdownMenuItem(value: 'sms', child: Text('SMS')),
                      DropdownMenuItem(value: 'push', child: Text('Push')),
                    ],
                    onChanged: (val) {
                      if (val != null) setDialogState(() => _via = val);
                    },
                  ),
                  const SizedBox(height: 16),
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
                      await api.post('/users/send-notification/$userId', {
                        'subject': subjectCtrl.text,
                        'message': messageCtrl.text,
                        'via': _via,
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
          }
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        title: Text('Manage Users - ${widget.status.toUpperCase()}'),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: _fetchUsers,
          ),
        ],
      ),
      body: _users.isEmpty
          ? const Center(child: Text('No users found'))
          : ListView.builder(
              itemCount: _users.length,
              itemBuilder: (context, index) {
                final user = _users[index];
                final isActive = user['status'] == 1;

                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    leading: CircleAvatar(
                      child: Text(user['firstname']?[0] ?? 'U'),
                    ),
                    title: Text('${user['firstname'] ?? ''} ${user['lastname'] ?? ''}'),
                    subtitle: Text('Email: ${user['email']}\nMobile: ${user['mobile'] ?? 'N/A'}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.info, color: Colors.blue),
                          onPressed: () => _showUserDetailDialog(user),
                        ),
                        Switch(
                          value: isActive,
                          onChanged: (val) => _toggleStatus(user['id']),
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