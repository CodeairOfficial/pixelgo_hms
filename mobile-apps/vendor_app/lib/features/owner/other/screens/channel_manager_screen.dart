import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Sprint 8.3 — vendor OTA channel manager controls.
///
/// Backend (registered in api_owner.php):
///   GET  /channel-manager/status
///   POST /channel-manager/push-availability {hotel_id, from, to}
///   POST /channel-manager/push-rates        {hotel_id, from, to}
///   POST /channel-manager/pull-reservations {hotel_id, since}
class ChannelManagerScreen extends StatefulWidget {
  const ChannelManagerScreen({super.key});

  @override
  State<ChannelManagerScreen> createState() => _ChannelManagerScreenState();
}

class _ChannelManagerScreenState extends State<ChannelManagerScreen> {
  final ApiClient _api = ApiClient();
  final _storage = const FlutterSecureStorage();
  bool _loading = true;
  Map<String, dynamic> _status = {};
  String? _hotelId;
  bool _busy = false;
  String? _lastResultLabel;
  Map<String, dynamic>? _lastResult;

  @override
  void initState() {
    super.initState();
    _bootstrap();
  }

  Future<void> _bootstrap() async {
    setState(() => _loading = true);
    final id = await _storage.read(key: 'active_hotel_id');
    _hotelId = id;
    try {
      final res = await _api.get('/channel-manager/status');
      if (!mounted) return;
      setState(() {
        _status = res is Map ? Map<String, dynamic>.from(res) : {};
        _loading = false;
      });
    } catch (e) {
      if (mounted) {
        setState(() {
          _status = {'provider': 'unknown', 'is_configured': false};
          _loading = false;
        });
      }
    }
  }

  String _fmtDate(DateTime d) =>
      '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

  Future<void> _pushAvailability() => _runSync(
        label: 'Push availability',
        endpoint: '/channel-manager/push-availability',
        body: {
          'hotel_id': int.tryParse(_hotelId ?? ''),
          'from': _fmtDate(DateTime.now()),
          'to': _fmtDate(DateTime.now().add(const Duration(days: 14))),
        },
      );

  Future<void> _pushRates() => _runSync(
        label: 'Push rates',
        endpoint: '/channel-manager/push-rates',
        body: {
          'hotel_id': int.tryParse(_hotelId ?? ''),
          'from': _fmtDate(DateTime.now()),
          'to': _fmtDate(DateTime.now().add(const Duration(days: 30))),
        },
      );

  Future<void> _pullReservations() => _runSync(
        label: 'Pull reservations',
        endpoint: '/channel-manager/pull-reservations',
        body: {
          'hotel_id': int.tryParse(_hotelId ?? ''),
          'since': DateTime.now()
              .subtract(const Duration(hours: 1))
              .toIso8601String(),
        },
      );

  Future<void> _runSync({
    required String label,
    required String endpoint,
    required Map<String, dynamic> body,
  }) async {
    if (body['hotel_id'] == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Pick an active hotel first.')),
      );
      return;
    }
    setState(() => _busy = true);
    try {
      final res = await _api.post(endpoint, body);
      if (!mounted) return;
      setState(() {
        _lastResultLabel = label;
        _lastResult = res is Map ? Map<String, dynamic>.from(res) : {};
      });
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('$label complete.'), backgroundColor: MistralColors.green),
      );
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('$label failed: $e')));
      }
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());

    final configured = _status['is_configured'] == true;
    final provider = (_status['provider'] ?? 'null').toString();

    return Scaffold(
      body: Padding(
        padding: const EdgeInsets.all(16),
        child: SingleChildScrollView(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(children: [
                const Expanded(
                  child: Text(
                    'OTA Channel Manager',
                    style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
                IconButton(icon: const Icon(Icons.refresh), onPressed: _bootstrap),
              ]),
              const SizedBox(height: 8),
              Card(
                child: ListTile(
                  leading: CircleAvatar(
                    backgroundColor: configured
                        ? MistralColors.green.withValues(alpha: 0.15)
                        : MistralColors.orange.withValues(alpha: 0.15),
                    child: Icon(
                      configured ? Icons.check_circle : Icons.warning_amber,
                      color: configured ? MistralColors.green : MistralColors.orange,
                    ),
                  ),
                  title: Text(provider.toUpperCase()),
                  subtitle: Text(
                    configured
                        ? 'Active — push/pull will send to the OTA.'
                        : 'Not configured. Set provider env vars on the server; '
                            'until then sync calls return "not configured" with no traffic to the OTA.',
                    style: const TextStyle(fontSize: 12),
                  ),
                ),
              ),
              const SizedBox(height: 12),
              const Text(
                'Manual sync',
                style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
              ),
              const SizedBox(height: 8),
              Row(children: [
                Expanded(
                  child: ElevatedButton.icon(
                    onPressed: _busy ? null : _pushAvailability,
                    icon: const Icon(Icons.hotel),
                    label: const Text('Push availability (14d)'),
                  ),
                ),
              ]),
              const SizedBox(height: 8),
              Row(children: [
                Expanded(
                  child: ElevatedButton.icon(
                    onPressed: _busy ? null : _pushRates,
                    icon: const Icon(Icons.attach_money),
                    label: const Text('Push rates (30d)'),
                  ),
                ),
              ]),
              const SizedBox(height: 8),
              Row(children: [
                Expanded(
                  child: ElevatedButton.icon(
                    onPressed: _busy ? null : _pullReservations,
                    icon: const Icon(Icons.cloud_download),
                    label: const Text('Pull reservations (1h)'),
                  ),
                ),
              ]),
              if (_lastResult != null) ...[
                const SizedBox(height: 16),
                Text('Last: $_lastResultLabel',
                    style: const TextStyle(fontWeight: FontWeight.bold)),
                const SizedBox(height: 4),
                Card(
                  color: MistralColors.bgSoft,
                  child: Padding(
                    padding: const EdgeInsets.all(12),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: _lastResult!.entries
                          .map((e) => Text(
                                '${e.key}: ${e.value}',
                                style: const TextStyle(
                                    fontFamily: 'monospace', fontSize: 12),
                              ))
                          .toList(),
                    ),
                  ),
                ),
              ],
              const SizedBox(height: 16),
              const Text(
                'Scheduled sync',
                style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
              ),
              const Text(
                'Recommended cron via Artisan command channel-manager:sync:\n'
                '  • availability → daily at 02:00 (--days=14)\n'
                '  • rates        → daily at 02:30 (--days=30)\n'
                '  • reservations → every 15 minutes (--since-minutes=15)',
                style: TextStyle(fontSize: 12, color: MistralColors.muted),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
