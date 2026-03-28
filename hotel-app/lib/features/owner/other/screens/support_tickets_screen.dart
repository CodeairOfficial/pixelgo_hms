import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class SupportTicketsScreen extends StatefulWidget {
  const SupportTicketsScreen({super.key});

  @override
  State<SupportTicketsScreen> createState() => _SupportTicketsScreenState();
}

class _SupportTicketsScreenState extends State<SupportTicketsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _tickets = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/ticket/');
      setState(() {
        _tickets = res['items']?['data'] ?? res['items'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _newTicket() async {
    final subjectCtrl = TextEditingController();
    final messageCtrl = TextEditingController();
    await showDialog(
      context: context,
      builder: (c) => AlertDialog(
        title: const Text('New Support Ticket'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(controller: subjectCtrl, decoration: const InputDecoration(labelText: 'Subject')),
            const SizedBox(height: 8),
            TextField(controller: messageCtrl, decoration: const InputDecoration(labelText: 'Message'), maxLines: 4),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () async {
              try {
                await _api.post('/ticket/create', {'subject': subjectCtrl.text.trim(), 'message': messageCtrl.text.trim()});
                if (mounted) Navigator.pop(c);
                await _fetch();
              } catch (e) {
                if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
              }
            },
            child: const Text('Create'),
          ),
        ],
      ),
    );
  }

  Future<void> _openTicket(dynamic t) async {
    try {
      final id = t['id'] ?? t['ticket'];
      final res = await _api.get('/ticket/view/$id');
      final messages = res['messages'] ?? [];
      if (!mounted) return;
      final replyCtrl = TextEditingController();
      showDialog(
        context: context,
        builder: (c) => AlertDialog(
          title: Text('Ticket #$id'),
          content: SizedBox(
            width: 520,
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                SizedBox(
                  height: 240,
                  child: ListView.builder(
                    itemCount: messages.length,
                    itemBuilder: (ctx, i) {
                      final m = messages[i];
                      return ListTile(
                        dense: true,
                        title: Text(m['message'] ?? ''),
                        subtitle: Text(m['created_at']?.toString() ?? ''),
                      );
                    },
                  ),
                ),
                const SizedBox(height: 8),
                TextField(controller: replyCtrl, decoration: const InputDecoration(labelText: 'Reply'), maxLines: 3),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Close')),
            TextButton(
              onPressed: () async {
                try {
                  await _api.post('/ticket/reply/$id', {'message': replyCtrl.text.trim()});
                  Navigator.pop(c);
                  await _fetch();
                } catch (e) {
                  if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
                }
              },
              child: const Text('Reply'),
            ),
          ],
        ),
      );
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Support Tickets'), actions: [IconButton(onPressed: _newTicket, icon: const Icon(Icons.add))]),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _tickets.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final t = _tickets[i];
                  return ListTile(
                    leading: const CircleAvatar(child: Icon(Icons.support_agent)),
                    title: Text(t['subject']?.toString() ?? 'Ticket'),
                    subtitle: Text(t['created_at']?.toString() ?? ''),
                    trailing: Text('#${t['id'] ?? t['ticket'] ?? ''}'),
                    onTap: () => _openTicket(t),
                  );
                },
              ),
            ),
    );
  }
}
