import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/widgets/state_widgets.dart';

/// S4-09: Digital Key — lists the guest's real digital keys
/// (GET /api/v1/user/digital-keys) with activate/deactivate per booking.
/// Keys are issued server-side at check-in; when none exists for the
/// active stay the screen says so instead of inventing a key.
class DigitalKeyScreen extends StatefulWidget {
  const DigitalKeyScreen({super.key});

  @override
  State<DigitalKeyScreen> createState() => _DigitalKeyScreenState();
}

class _DigitalKeyScreenState extends State<DigitalKeyScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  List<dynamic> _activeKeys = const [];
  List<dynamic> _allKeys = const [];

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
      final res = await _api.getRaw('/api/v1/user/digital-keys');
      if (!mounted) return;
      final map = res is Map ? res : <String, dynamic>{};
      final all = (map['digital_keys'] as List?) ?? const [];
      final active = (map['active_keys'] as List?) ?? const [];
      setState(() {
        _allKeys = all;
        _activeKeys = active;
        _loading = false;
      });
    } on UnauthorizedException {
      if (mounted) setState(() => _loading = false);
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString().replaceFirst('Exception: ', '');
        _loading = false;
      });
    }
  }

  Future<void> _setActive(dynamic key, bool activate) async {
    final bookingId = (key['booking_id'] as num?)?.toInt() ?? 0;
    if (bookingId <= 0) return;
    try {
      await _api.postRaw(
        '/api/v1/user/digital-keys/$bookingId/${activate ? 'activate' : 'deactivate'}',
        {},
      );
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(activate ? 'Digital key activated' : 'Digital key deactivated')),
      );
      _load();
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Could not update key: ${e.toString().replaceFirst('Exception: ', '')}')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Digital Key')),
      body: _loading
          ? const ListSkeleton(itemCount: 3, itemHeight: 90)
          : _error != null
              ? ErrorState(message: _error!, onRetry: _load)
              : RefreshIndicator(
                  onRefresh: _load,
                  child: _allKeys.isEmpty
                      ? ListView(
                          physics: const AlwaysScrollableScrollPhysics(),
                          children: const [
                            SizedBox(height: 120),
                            EmptyState(
                              icon: Icons.key_outlined,
                              message:
                                  'No digital key has been issued for your stay yet. Keys are issued by the hotel at check-in.',
                            ),
                          ],
                        )
                      : ListView.builder(
                          padding: const EdgeInsets.all(16),
                          itemCount: _allKeys.length,
                          itemBuilder: (context, index) {
                            final key = _allKeys[index] as Map<String, dynamic>;
                            final isActive = key['is_active'] == true;
                            final type = (key['key_type']?.toString() ?? 'key').toUpperCase();
                            final booking = key['booking'] is Map
                                ? key['booking'] as Map<String, dynamic>
                                : <String, dynamic>{};
                            final number = booking['booking_number']?.toString() ??
                                key['booking_id']?.toString() ??
                                '';
                            final validUntil = key['valid_until']?.toString() ?? '';
                            return Card(
                              margin: const EdgeInsets.only(bottom: 12),
                              child: ListTile(
                                leading: Icon(
                                  Icons.key,
                                  color: isActive ? MistralColors.green : MistralColors.muted,
                                ),
                                title: Text('Booking #$number'),
                                subtitle: Text(
                                  '$type key · ${isActive ? 'Active' : 'Inactive'}'
                                  '${validUntil.isNotEmpty ? ' · valid until ${validUntil.split('T').first}' : ''}',
                                ),
                                trailing: TextButton(
                                  onPressed: () => _setActive(key, !isActive),
                                  child: Text(isActive ? 'Deactivate' : 'Activate'),
                                ),
                              ),
                            );
                          },
                        ),
                ),
    );
  }
}
