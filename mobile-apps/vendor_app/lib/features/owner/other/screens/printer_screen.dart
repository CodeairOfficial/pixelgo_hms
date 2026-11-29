import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Network printer detection + setup. Backend exposes /printer/detect.
/// Selected printer is stored locally (the backend doesn't currently
/// persist per-vendor printer configs; thermal print endpoints take
/// the printer address at print time).
class PrinterScreen extends StatefulWidget {
  const PrinterScreen({super.key});
  @override
  State<PrinterScreen> createState() => _PrinterScreenState();
}

class _PrinterScreenState extends State<PrinterScreen> {
  final ApiClient _api = ApiClient();
  bool _scanning = false;
  String? _error;
  List<dynamic> _printers = [];

  @override
  void initState() {
    super.initState();
    _scan();
  }

  Future<void> _scan() async {
    setState(() {
      _scanning = true;
      _error = null;
    });
    try {
      final res = await _api.post('/printer/detect', {});
      if (!mounted) return;
      setState(() {
        _printers = res['printers'] is List ? List<dynamic>.from(res['printers']) : [];
        _scanning = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString();
        _scanning = false;
      });
    }
  }

  Future<void> _testPrint(dynamic printer) async {
    final ip = printer['ip']?.toString();
    if (ip == null || ip.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('This printer has no IP address to print to.')),
      );
      return;
    }
    try {
      await _api.post('/printer/test-print', {
        'ip': ip,
        if (printer['port'] != null) 'port': printer['port'],
        if (printer['name'] != null) 'name': printer['name'].toString(),
      });
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Test print sent to ${printer['name'] ?? ip}'),
          backgroundColor: MistralColors.green,
        ),
      );
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Test print failed: $e')));
    }
  }

  Color _statusColor(String? s) {
    switch ((s ?? '').toLowerCase()) {
      case 'ready':
      case 'online':
        return MistralColors.green;
      case 'offline':
        return MistralColors.red;
      case 'unknown':
        return MistralColors.muted;
      default:
        return MistralColors.orange;
    }
  }

  @override
  Widget build(BuildContext context) {
    final isNarrow = MediaQuery.of(context).size.width < 480;
    return Scaffold(
      floatingActionButton: FloatingActionButton.extended(
        onPressed: _scanning ? null : _scan,
        icon: _scanning
            ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
            : const Icon(Icons.wifi_find),
        label: Text(_scanning ? 'Scanning…' : 'Scan Network'),
      ),
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Printers', style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
            const SizedBox(height: 4),
            Text(
              'Detect thermal/receipt printers on this network. Print jobs (KOT/BOT/receipts) '
              'use the printer endpoint stored in your hotel settings.',
              style: TextStyle(color: MistralColors.ink2, fontSize: 13),
            ),
            if (_error != null) ...[
              const SizedBox(height: 8),
              Text(_error!, style: const TextStyle(color: MistralColors.red, fontSize: 12)),
            ],
            const SizedBox(height: 12),
            Expanded(
              child: Card(
                child: _scanning
                    ? const Center(child: CircularProgressIndicator())
                    : _printers.isEmpty
                        ? Center(
                            child: Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Icon(Icons.print_disabled, size: 48, color: MistralColors.muted),
                                const SizedBox(height: 8),
                                const Text('No printers detected yet.'),
                                const SizedBox(height: 4),
                                Text('Tap "Scan Network" to search.', style: TextStyle(color: MistralColors.muted, fontSize: 12)),
                              ],
                            ),
                          )
                        : ListView.separated(
                            itemCount: _printers.length,
                            separatorBuilder: (_, _) => const Divider(height: 1),
                            itemBuilder: (context, i) {
                              final p = _printers[i];
                              final status = p['status']?.toString();
                              return ListTile(
                                leading: CircleAvatar(
                                  backgroundColor: _statusColor(status).withValues(alpha: 0.15),
                                  child: Icon(Icons.print, color: _statusColor(status)),
                                ),
                                title: Text(p['name']?.toString() ?? p['ip']?.toString() ?? 'Unknown'),
                                subtitle: Text(
                                  [
                                    if (p['ip'] != null) 'IP: ${p['ip']}',
                                    if (p['port'] != null) 'Port: ${p['port']}',
                                    if (p['type'] != null) p['type'].toString(),
                                  ].join(' • '),
                                ),
                                trailing: Row(
                                  mainAxisSize: MainAxisSize.min,
                                  children: [
                                    Chip(
                                      label: Text(
                                        (status ?? 'unknown').toUpperCase(),
                                        style: const TextStyle(color: MistralColors.ink, fontSize: 10),
                                      ),
                                      backgroundColor: _statusColor(status),
                                      padding: EdgeInsets.zero,
                                      materialTapTargetSize: MaterialTapTargetSize.shrinkWrap,
                                    ),
                                    IconButton(
                                      icon: const Icon(Icons.send, color: MistralColors.steel950),
                                      tooltip: 'Test print',
                                      onPressed: () => _testPrint(p),
                                    ),
                                  ],
                                ),
                              );
                            },
                          ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
