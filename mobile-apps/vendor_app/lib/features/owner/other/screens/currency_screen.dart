import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Multi-currency configuration screen — calls /api/v1/owner/currencies.
class CurrencyScreen extends StatefulWidget {
  const CurrencyScreen({super.key});
  @override
  State<CurrencyScreen> createState() => _CurrencyScreenState();
}

class _CurrencyScreenState extends State<CurrencyScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  Map<String, dynamic> _config = {};
  List<dynamic> _supported = [];
  List<dynamic> _rates = [];

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final res = await _api.getRaw('/api/v1/owner/currencies/');
      if (!mounted) return;
      setState(() {
        _config = res['configuration'] is Map ? Map<String, dynamic>.from(res['configuration']) : {};
        _supported = res['supported_currencies'] is List ? List<dynamic>.from(res['supported_currencies']) : [];
        _rates = res['exchange_rates'] is List ? List<dynamic>.from(res['exchange_rates']) : [];
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString();
        _loading = false;
      });
    }
  }

  Future<void> _updateRates() async {
    setState(() => _loading = true);
    try {
      await _api.postRaw('/api/v1/owner/currencies/update-rates', {});
      _load();
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Update failed: $e')));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    final isNarrow = MediaQuery.of(context).size.width < 480;

    return Scaffold(
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              const Expanded(child: Text('Currency Settings', style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold), overflow: TextOverflow.ellipsis)),
              IconButton(icon: const Icon(Icons.sync), tooltip: 'Refresh rates', onPressed: _updateRates),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _load),
            ]),
            const SizedBox(height: 12),
            if (_error != null)
              Text(_error!, style: const TextStyle(color: MistralColors.red, fontSize: 12)),
            Card(
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Text('Default Currency', style: TextStyle(fontWeight: FontWeight.bold)),
                        Text(
                          _config['default_currency']?.toString() ?? '—',
                          style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: MistralColors.steel950),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Row(children: [
                      const Text('Provider: '),
                      Text(_config['provider']?.toString() ?? '—', style: const TextStyle(fontWeight: FontWeight.w600)),
                    ]),
                    if (_config['last_updated'] != null) ...[
                      const SizedBox(height: 4),
                      Text('Last updated: ${_config['last_updated']}', style: TextStyle(color: MistralColors.ink2, fontSize: 12)),
                    ],
                    if (_config['needs_update'] == true) ...[
                      const SizedBox(height: 8),
                      Container(
                        padding: const EdgeInsets.all(8),
                        decoration: BoxDecoration(color: MistralColors.orange.withValues(alpha: 0.12), borderRadius: BorderRadius.circular(6)),
                        child: Row(children: const [
                          Icon(Icons.warning_amber, color: MistralColors.orange, size: 18),
                          SizedBox(width: 6),
                          Text('Exchange rates need refresh', style: TextStyle(fontSize: 12)),
                        ]),
                      ),
                    ],
                  ],
                ),
              ),
            ),
            const SizedBox(height: 12),
            const Text('Supported Currencies', style: TextStyle(fontWeight: FontWeight.bold)),
            const SizedBox(height: 4),
            Wrap(
              spacing: 6,
              runSpacing: 6,
              children: _supported.map<Widget>((c) {
                final code = c['code']?.toString() ?? c.toString();
                return Chip(
                  avatar: c['symbol'] != null
                      ? Text(c['symbol'].toString(), style: const TextStyle(fontWeight: FontWeight.bold))
                      : null,
                  label: Text(code),
                );
              }).toList(),
            ),
            const SizedBox(height: 12),
            const Text('Exchange Rates', style: TextStyle(fontWeight: FontWeight.bold)),
            const SizedBox(height: 4),
            Expanded(
              child: Card(
                child: _rates.isEmpty
                    ? const Center(child: Text('No exchange rates loaded.'))
                    : ListView.separated(
                        itemCount: _rates.length,
                        separatorBuilder: (_, _) => const Divider(height: 1),
                        itemBuilder: (context, i) {
                          final r = _rates[i];
                          return ListTile(
                            dense: true,
                            leading: CircleAvatar(
                              backgroundColor: MistralColors.steel950.withValues(alpha: 0.12),
                              radius: 18,
                              child: const Icon(Icons.swap_horiz, color: MistralColors.steel950, size: 18),
                            ),
                            title: Text('${r['from_currency']} → ${r['to_currency']}'),
                            subtitle: Text('Inverse: ${r['inverse_rate'] ?? '—'} • via ${r['provider'] ?? '—'}'),
                            trailing: Text('${r['rate']}', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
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
