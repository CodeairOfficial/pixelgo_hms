import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

class WithdrawScreen extends StatefulWidget {
  const WithdrawScreen({super.key});

  @override
  State<WithdrawScreen> createState() => _WithdrawScreenState();
}

class _WithdrawScreenState extends State<WithdrawScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<Map<String, dynamic>> _methods = [];
  List<Map<String, dynamic>> _history = [];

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
      final res = await _api.get('/withdraw');
      final log = await _api.get('/withdraw/history');
      if (!mounted) return;
      setState(() {
        _methods = asMapList(res is Map ? res['withdrawMethod'] : null);
        _history = asMapList(log is Map ? log['withdraws'] : null);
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

  Future<void> _openRequestSheet() async {
    if (_methods.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('No withdraw methods are enabled for this account.')),
      );
      return;
    }

    Map<String, dynamic> method = _methods.first;
    final amountCtrl = TextEditingController();
    final twoFaCtrl = TextEditingController();
    final fieldControllers = <String, TextEditingController>{};

    await showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: MistralColors.surface,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) {
        return StatefulBuilder(
          builder: (ctx, setSheet) {
            // Build form fields from method.form.form_data if present.
            final formData = _formData(method);

            // Sync controllers to current field set.
            for (final f in formData) {
              final name = f['name']?.toString() ?? '';
              if (name.isNotEmpty && !fieldControllers.containsKey(name)) {
                fieldControllers[name] = TextEditingController();
              }
            }

            final amount = double.tryParse(amountCtrl.text.trim()) ?? 0;
            final percentCharge = double.tryParse(method['percent_charge']?.toString() ?? '0') ?? 0;
            final fixedCharge = double.tryParse(method['fixed_charge']?.toString() ?? '0') ?? 0;
            final rate = double.tryParse(method['rate']?.toString() ?? '1') ?? 1;
            final charge = fixedCharge + (amount * percentCharge / 100);
            final finalAmt = (amount - charge) * rate;

            return Padding(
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
                        const Text('New withdraw request',
                            style: TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold)),
                        IconButton(
                          icon: const Icon(Icons.close, color: MistralColors.muted),
                          onPressed: () => Navigator.pop(ctx),
                        ),
                      ],
                    ),
                    const SizedBox(height: 12),
                    DropdownButtonFormField<int>(
                      initialValue: method['id'] is int ? method['id'] as int : null,
                      dropdownColor: MistralColors.surface,
                      style: const TextStyle(color: MistralColors.ink),
                      decoration: _inputDecoration('Method'),
                      items: _methods
                          .where((m) => m['id'] is int)
                          .map((m) => DropdownMenuItem<int>(
                                value: m['id'] as int,
                                child: Text(m['name']?.toString() ?? 'Method',
                                    style: const TextStyle(color: MistralColors.ink)),
                              ))
                          .toList(),
                      onChanged: (v) {
                        if (v == null) return;
                        setSheet(() {
                          method = _methods.firstWhere((m) => m['id'] == v, orElse: () => method);
                          fieldControllers.clear();
                        });
                      },
                    ),
                    const SizedBox(height: 8),
                    Text(
                      'Limits: ${method['min_limit'] ?? 0} – ${method['max_limit'] ?? 0} ${method['currency'] ?? ''}',
                      style: const TextStyle(color: MistralColors.muted, fontSize: 12),
                    ),
                    const SizedBox(height: 12),
                    TextField(
                      controller: amountCtrl,
                      keyboardType: const TextInputType.numberWithOptions(decimal: true),
                      style: const TextStyle(color: MistralColors.ink),
                      decoration: _inputDecoration('Amount'),
                      onChanged: (_) => setSheet(() {}),
                    ),
                    const SizedBox(height: 12),
                    if (formData.isNotEmpty)
                      const Text('Payout details',
                          style: TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 6),
                    ...formData.map((f) {
                      final name = f['name']?.toString() ?? '';
                      final label = f['label']?.toString() ?? name;
                      return Padding(
                        padding: const EdgeInsets.only(bottom: 10),
                        child: TextField(
                          controller: fieldControllers[name],
                          style: const TextStyle(color: MistralColors.ink),
                          decoration: _inputDecoration(label),
                        ),
                      );
                    }),
                    if (formData.isNotEmpty) const SizedBox(height: 4),
                    TextField(
                      controller: twoFaCtrl,
                      style: const TextStyle(color: MistralColors.ink),
                      decoration: _inputDecoration('2FA code (if enabled)'),
                    ),
                    const Divider(color: MistralColors.line, height: 24),
                    _row('Amount', '${amount.toStringAsFixed(2)}'),
                    _row('Charge', '${charge.toStringAsFixed(2)}'),
                    _row('Final payout', '${finalAmt.toStringAsFixed(2)} ${method['currency'] ?? ''}', emphasized: true),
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
                          if (amount <= 0) {
                            ScaffoldMessenger.of(ctx).showSnackBar(
                              const SnackBar(content: Text('Enter a valid amount')),
                            );
                            return;
                          }
                          final payload = <String, dynamic>{
                            'method_id': method['id'],
                            'amount': amount,
                            'form_data': fieldControllers.map((k, v) => MapEntry(k, v.text)),
                            if (twoFaCtrl.text.trim().isNotEmpty) 'authenticator_code': twoFaCtrl.text.trim(),
                          };
                          try {
                            await _api.post('/withdraw/submit', payload);
                            if (!mounted) return;
                            Navigator.pop(ctx);
                            ScaffoldMessenger.of(context).showSnackBar(
                              const SnackBar(content: Text('Withdraw request submitted')),
                            );
                            await _fetch();
                          } catch (e) {
                            if (mounted) {
                              ScaffoldMessenger.of(ctx).showSnackBar(SnackBar(content: Text(e.toString())));
                            }
                          }
                        },
                        child: const Text('Submit request', style: TextStyle(fontWeight: FontWeight.bold)),
                      ),
                    ),
                  ],
                ),
              ),
            );
          },
        );
      },
    );

    for (final c in fieldControllers.values) {
      c.dispose();
    }
    amountCtrl.dispose();
    twoFaCtrl.dispose();
  }

  List<Map<String, dynamic>> _formData(Map<String, dynamic> method) {
    final form = method['form'];
    if (form is Map) {
      final fd = form['form_data'];
      if (fd is List) {
        return fd.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList();
      }
      if (fd is Map) {
        return fd.values.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList();
      }
    }
    return <Map<String, dynamic>>[];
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

  Widget _row(String label, String value, {bool emphasized = false}) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 3),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: const TextStyle(color: MistralColors.muted)),
          Text(
            value,
            style: TextStyle(
              color: emphasized ? MistralColors.green : MistralColors.ink,
              fontWeight: emphasized ? FontWeight.bold : FontWeight.normal,
              fontSize: emphasized ? 16 : 14,
            ),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        title: const Text('Withdraw'),
        actions: [IconButton(onPressed: _fetch, icon: const Icon(Icons.refresh))],
      ),
      floatingActionButton: FloatingActionButton.extended(
        backgroundColor: MistralColors.steel950,
        foregroundColor: Colors.white,
        icon: const Icon(Icons.send),
        label: const Text('Request withdraw'),
        onPressed: _openRequestSheet,
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _loadError != null
              ? _ErrorView(message: _loadError!, onRetry: _fetch)
              : RefreshIndicator(
                  onRefresh: _fetch,
                  child: ListView(
                    padding: const EdgeInsets.all(12),
                    children: [
                      const Text('History', style: TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold)),
                      const SizedBox(height: 8),
                      if (_history.isEmpty)
                        const Padding(
                          padding: EdgeInsets.symmetric(vertical: 16),
                          child: Text('No withdraw history yet.', style: TextStyle(color: MistralColors.muted)),
                        )
                      else
                        ..._history.map(_buildHistoryTile),
                    ],
                  ),
                ),
    );
  }

  Widget _buildHistoryTile(Map<String, dynamic> h) {
    final methodName = (h['method'] is Map)
        ? (h['method']['name']?.toString() ?? '')
        : (h['method_name']?.toString() ?? '');
    final status = h['status']?.toString() ?? '';
    return Card(
      color: MistralColors.bgSoft,
      elevation: 0,
      margin: const EdgeInsets.only(bottom: 8),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(10),
        side: BorderSide(color: MistralColors.line),
      ),
      child: ListTile(
        leading: CircleAvatar(
          backgroundColor: MistralColors.line,
          child: const Icon(Icons.account_balance_wallet, color: MistralColors.orange),
        ),
        title: Text(
          '${h['amount'] ?? 0} ${h['currency'] ?? ''} • $methodName',
          style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.w600),
        ),
        subtitle: Text(
          '${h['trx'] ?? ''} • ${h['created_at']?.toString().split('T').first ?? ''}',
          style: const TextStyle(color: MistralColors.muted, fontSize: 12),
        ),
        trailing: Container(
          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
          decoration: BoxDecoration(
            color: _statusColor(status),
            borderRadius: BorderRadius.circular(10),
          ),
          child: Text(
            (h['status_text']?.toString() ?? status).toUpperCase(),
            style: const TextStyle(color: MistralColors.ink, fontSize: 10, fontWeight: FontWeight.bold),
          ),
        ),
      ),
    );
  }

  Color _statusColor(String status) {
    // Withdrawal status constants: 0 initiate, 1 success, 2 pending, 3 reject.
    switch (status) {
      case '1':
        return MistralColors.green;
      case '2':
        return MistralColors.orange;
      case '3':
        return MistralColors.red;
      default:
        return MistralColors.muted;
    }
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
            const Text('Could not load withdraw',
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
