import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

class SupportTicketsScreen extends StatefulWidget {
  const SupportTicketsScreen({super.key});

  @override
  State<SupportTicketsScreen> createState() => _SupportTicketsScreenState();
}

class _SupportTicketsScreenState extends State<SupportTicketsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<Map<String, dynamic>> _tickets = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _loadError = null;
    });
    try {
      final res = await _api.get('/ticket');
      if (!mounted) return;
      setState(() {
        _tickets = asMapList(res is Map ? res['items'] : null);
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _loadError = e.toString();
      });
    }
  }

  Future<void> _newTicket() async {
    final subjectCtrl = TextEditingController();
    final messageCtrl = TextEditingController();
    String priority = 'medium';

    await showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: MistralColors.surface,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setSheet) => Padding(
          padding: EdgeInsets.only(
            left: 20,
            right: 20,
            top: 20,
            bottom: MediaQuery.of(ctx).viewInsets.bottom + 24,
          ),
          child: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text('New support ticket',
                        style: TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold)),
                    IconButton(icon: const Icon(Icons.close, color: MistralColors.muted), onPressed: () => Navigator.pop(ctx)),
                  ],
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: subjectCtrl,
                  style: const TextStyle(color: MistralColors.ink),
                  decoration: _inputDecoration('Subject'),
                ),
                const SizedBox(height: 12),
                DropdownButtonFormField<String>(
                  initialValue: priority,
                  style: const TextStyle(color: MistralColors.ink),
                  dropdownColor: MistralColors.surface,
                  decoration: _inputDecoration('Priority'),
                  items: const [
                    DropdownMenuItem(value: 'low', child: Text('Low', style: TextStyle(color: MistralColors.ink))),
                    DropdownMenuItem(value: 'medium', child: Text('Medium', style: TextStyle(color: MistralColors.ink))),
                    DropdownMenuItem(value: 'high', child: Text('High', style: TextStyle(color: MistralColors.ink))),
                  ],
                  onChanged: (v) => setSheet(() => priority = v ?? priority),
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: messageCtrl,
                  maxLines: 5,
                  style: const TextStyle(color: MistralColors.ink),
                  decoration: _inputDecoration('Message'),
                ),
                const SizedBox(height: 16),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    style: ElevatedButton.styleFrom(
                      backgroundColor: MistralColors.steel950,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                    ),
                    onPressed: () async {
                      if (subjectCtrl.text.trim().isEmpty || messageCtrl.text.trim().isEmpty) {
                        ScaffoldMessenger.of(ctx).showSnackBar(
                          const SnackBar(content: Text('Subject and message are required')),
                        );
                        return;
                      }
                      try {
                        await _api.post('/ticket/create', {
                          'subject': subjectCtrl.text.trim(),
                          'message': messageCtrl.text.trim(),
                          'priority': priority,
                        });
                        if (!mounted) return;
                        Navigator.pop(ctx);
                        ScaffoldMessenger.of(context).showSnackBar(
                          const SnackBar(content: Text('Ticket created')),
                        );
                        await _fetch();
                      } catch (e) {
                        if (mounted) {
                          ScaffoldMessenger.of(ctx).showSnackBar(SnackBar(content: Text(e.toString())));
                        }
                      }
                    },
                    child: const Text('Submit', style: TextStyle(fontWeight: FontWeight.bold)),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Future<void> _openTicket(Map<String, dynamic> t) async {
    // /ticket/view/{ticket} expects the trx string, not the numeric id.
    final trx = t['ticket']?.toString();
    final id = t['id'];
    if (trx == null || trx.isEmpty) return;

    Map<String, dynamic>? full;
    List<Map<String, dynamic>> messages = [];
    try {
      final res = await _api.get('/ticket/view/$trx');
      if (res is Map) {
        full = res['my_ticket'] is Map ? Map<String, dynamic>.from(res['my_ticket']) : null;
        messages = asMapList(res['messages']);
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
      return;
    }

    final ticket = full ?? t;
    if (!mounted) return;

    final replyCtrl = TextEditingController();
    await showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: MistralColors.surface,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) => Padding(
        padding: EdgeInsets.only(
          left: 16,
          right: 16,
          top: 16,
          bottom: MediaQuery.of(ctx).viewInsets.bottom + 16,
        ),
        child: SizedBox(
          height: MediaQuery.of(ctx).size.height * 0.8,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Expanded(
                    child: Text(
                      ticket['subject']?.toString() ?? 'Ticket',
                      style: const TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                  ),
                  IconButton(icon: const Icon(Icons.close, color: MistralColors.muted), onPressed: () => Navigator.pop(ctx)),
                ],
              ),
              Text('Ticket #${ticket['ticket'] ?? ''}', style: const TextStyle(color: MistralColors.muted, fontSize: 12)),
              const Divider(color: MistralColors.line),
              Expanded(
                child: messages.isEmpty
                    ? const Center(child: Text('No messages yet.', style: TextStyle(color: MistralColors.muted)))
                    : ListView.builder(
                        reverse: true,
                        itemCount: messages.length,
                        itemBuilder: (ctx, i) {
                          final m = messages[i];
                          final fromAdmin = (m['admin_id'] != null && m['admin_id'] != 0);
                          return Align(
                            alignment: fromAdmin ? Alignment.centerLeft : Alignment.centerRight,
                            child: Container(
                              constraints: BoxConstraints(maxWidth: MediaQuery.of(ctx).size.width * 0.75),
                              margin: const EdgeInsets.symmetric(vertical: 4),
                              padding: const EdgeInsets.all(10),
                              decoration: BoxDecoration(
                                color: fromAdmin ? MistralColors.line : MistralColors.steel950,
                                borderRadius: BorderRadius.circular(10),
                              ),
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    m['message']?.toString() ?? '',
                                    style: const TextStyle(color: MistralColors.ink),
                                  ),
                                  const SizedBox(height: 4),
                                  Text(
                                    m['created_at']?.toString() ?? '',
                                    style: const TextStyle(color: MistralColors.muted, fontSize: 10),
                                  ),
                                ],
                              ),
                            ),
                          );
                        },
                      ),
              ),
              const SizedBox(height: 8),
              Row(
                children: [
                  Expanded(
                    child: TextField(
                      controller: replyCtrl,
                      style: const TextStyle(color: MistralColors.ink),
                      maxLines: null,
                      decoration: _inputDecoration('Type a reply…'),
                    ),
                  ),
                  const SizedBox(width: 8),
                  IconButton(
                    onPressed: () async {
                      if (replyCtrl.text.trim().isEmpty) return;
                      if (id == null) return;
                      try {
                        await _api.post('/ticket/reply/$id', {'message': replyCtrl.text.trim()});
                        replyCtrl.clear();
                        Navigator.pop(ctx);
                        await _fetch();
                        // Reopen with refreshed messages.
                        if (mounted) _openTicket(t);
                      } catch (e) {
                        if (mounted) {
                          ScaffoldMessenger.of(ctx).showSnackBar(SnackBar(content: Text(e.toString())));
                        }
                      }
                    },
                    icon: const Icon(Icons.send, color: MistralColors.orange),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
    replyCtrl.dispose();
  }

  InputDecoration _inputDecoration(String label) {
    return InputDecoration(
      isDense: true,
      labelText: label,
      labelStyle: const TextStyle(color: MistralColors.muted, fontSize: 13),
      filled: true,
      fillColor: MistralColors.bgSoft,
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(8),
        borderSide: BorderSide(color: MistralColors.line),
      ),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(8),
        borderSide: BorderSide(color: MistralColors.line),
      ),
    );
  }

  Color _statusColor(dynamic status) {
    // SupportTicket statuses: 0 = open, 1 = answered, 2 = customer_reply, 3 = closed
    switch (status?.toString()) {
      case '0':
        return MistralColors.orange;
      case '1':
        return MistralColors.orange;
      case '2':
        return MistralColors.yellow;
      case '3':
        return MistralColors.green;
      default:
        return MistralColors.muted;
    }
  }

  String _statusLabel(dynamic status) {
    switch (status?.toString()) {
      case '0':
        return 'Open';
      case '1':
        return 'Answered';
      case '2':
        return 'Customer Reply';
      case '3':
        return 'Closed';
      default:
        return 'Unknown';
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        title: const Text('Support Tickets'),
        actions: [
          IconButton(onPressed: _newTicket, icon: const Icon(Icons.add)),
          IconButton(onPressed: _fetch, icon: const Icon(Icons.refresh)),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _loadError != null
              ? _ErrorView(message: _loadError!, onRetry: _fetch)
              : _tickets.isEmpty
                  ? Center(
                      child: Padding(
                        padding: const EdgeInsets.all(24),
                        child: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            const Icon(Icons.support_agent, color: MistralColors.line, size: 64),
                            const SizedBox(height: 12),
                            const Text('No tickets yet.', style: TextStyle(color: MistralColors.muted)),
                            const SizedBox(height: 16),
                            ElevatedButton.icon(
                              onPressed: _newTicket,
                              icon: const Icon(Icons.add),
                              label: const Text('Raise a ticket'),
                              style: ElevatedButton.styleFrom(backgroundColor: MistralColors.steel950),
                            ),
                          ],
                        ),
                      ),
                    )
                  : RefreshIndicator(
                      onRefresh: _fetch,
                      child: ListView.separated(
                        padding: const EdgeInsets.all(12),
                        itemCount: _tickets.length,
                        separatorBuilder: (_, __) => const SizedBox(height: 8),
                        itemBuilder: (ctx, i) {
                          final t = _tickets[i];
                          return Card(
                            color: MistralColors.bgSoft,
                            elevation: 0,
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(10),
                              side: BorderSide(color: MistralColors.line),
                            ),
                            child: ListTile(
                              leading: CircleAvatar(
                                backgroundColor: _statusColor(t['status']).withOpacity(0.2),
                                child: Icon(Icons.support_agent, color: _statusColor(t['status'])),
                              ),
                              title: Text(t['subject']?.toString() ?? 'Ticket',
                                  style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.w600)),
                              subtitle: Text(
                                '${t['ticket'] ?? ''} • ${t['created_at']?.toString().split('T').first ?? ''}',
                                style: const TextStyle(color: MistralColors.muted, fontSize: 12),
                              ),
                              trailing: Container(
                                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                                decoration: BoxDecoration(
                                  color: _statusColor(t['status']),
                                  borderRadius: BorderRadius.circular(10),
                                ),
                                child: Text(
                                  _statusLabel(t['status']),
                                  style: const TextStyle(color: MistralColors.ink, fontSize: 10, fontWeight: FontWeight.bold),
                                ),
                              ),
                              onTap: () => _openTicket(t),
                            ),
                          );
                        },
                      ),
                    ),
    );
  }
}

class _ErrorView extends StatelessWidget {
  final String message;
  final VoidCallback onRetry;
  const _ErrorView({required this.message, required this.onRetry});

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
            const SizedBox(height: 12),
            const Text('Could not load tickets',
                style: TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            Text(message, textAlign: TextAlign.center, style: const TextStyle(color: MistralColors.muted, fontSize: 12)),
            const SizedBox(height: 16),
            ElevatedButton.icon(onPressed: onRetry, icon: const Icon(Icons.refresh), label: const Text('Retry')),
          ],
        ),
      ),
    );
  }
}
