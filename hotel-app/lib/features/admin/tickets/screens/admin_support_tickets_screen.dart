import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminSupportTicketsScreen extends StatefulWidget {
  final String status; // 'pending', 'closed', 'answered', 'all'
  const AdminSupportTicketsScreen({super.key, required this.status});

  @override
  State<AdminSupportTicketsScreen> createState() => _AdminSupportTicketsScreenState();
}

class _AdminSupportTicketsScreenState extends State<AdminSupportTicketsScreen> {
  bool _isLoading = true;
  List<dynamic> _tickets = [];

  @override
  void initState() {
    super.initState();
    _fetchTickets();
  }

  @override
  void didUpdateWidget(covariant AdminSupportTicketsScreen oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.status != widget.status) {
      _fetchTickets();
    }
  }

  Future<void> _fetchTickets() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final endpoint = widget.status == 'all' ? '/ticket' : '/ticket/${widget.status}';
      final res = await api.get(endpoint);
      setState(() {
        _tickets = res['data']?['items']?['data'] ?? [];
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showTicketReplyDialog(int id) async {
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/ticket/view/$id');
      final ticket = res['data']?['ticket'];
      final messages = res['data']?['messages'] ?? [];
      
      final replyCtrl = TextEditingController();

      if (mounted && ticket != null) {
        showDialog(
          context: context,
          builder: (context) {
            return AlertDialog(
              title: Text('Ticket: ${ticket['subject']}'),
              content: SizedBox(
                width: double.maxFinite,
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Expanded(
                      child: ListView.builder(
                        shrinkWrap: true,
                        itemCount: messages.length,
                        itemBuilder: (context, index) {
                          final msg = messages[index];
                          final isUser = msg['admin_id'] == 0 || msg['admin_id'] == null;
                          return Align(
                            alignment: isUser ? Alignment.centerLeft : Alignment.centerRight,
                            child: Card(
                              color: isUser ? Colors.grey[200] : Colors.blue[100],
                              child: Padding(
                                padding: const EdgeInsets.all(8.0),
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(msg['message'] ?? '', style: TextStyle(color: Colors.black87)),
                                    const SizedBox(height: 4),
                                    Text(msg['created_at'] ?? '', style: TextStyle(fontSize: 10, color: Colors.black54)),
                                  ],
                                ),
                              ),
                            ),
                          );
                        },
                      ),
                    ),
                    const Divider(),
                    TextField(
                      controller: replyCtrl,
                      decoration: const InputDecoration(labelText: 'Your Reply'),
                      maxLines: 3,
                    ),
                  ],
                ),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(context), child: const Text('Close')),
                ElevatedButton(
                  onPressed: () async {
                    if (replyCtrl.text.isEmpty) return;
                    try {
                      await api.post('/ticket/reply/${ticket['id']}', {
                        'message': replyCtrl.text,
                      });
                      if (mounted) {
                        Navigator.pop(context);
                        _fetchTickets();
                        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Replied successfully')));
                      }
                    } catch (e) {
                      if (mounted) {
                        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error replying: $e')));
                      }
                    }
                  },
                  child: const Text('Send Reply'),
                ),
              ],
            );
          },
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error fetching ticket: $e')));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        title: Text('Support Tickets - ${widget.status.toUpperCase()}'),
        actions: [
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetchTickets),
        ],
      ),
      body: _tickets.isEmpty
          ? const Center(child: Text('No tickets found'))
          : ListView.builder(
              itemCount: _tickets.length,
              itemBuilder: (context, index) {
                final ticket = _tickets[index];
                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    title: Text(ticket['subject'] ?? ''),
                    subtitle: Text('Ticket ID: [${ticket['ticket']}]\nUser: ${ticket['name']}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Text(ticket['status'] == 0 ? 'Open' : ticket['status'] == 1 ? 'Answered' : ticket['status'] == 2 ? 'Replied' : 'Closed'),
                        IconButton(
                          icon: const Icon(Icons.reply, color: Colors.blue),
                          onPressed: () => _showTicketReplyDialog(ticket['id']),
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