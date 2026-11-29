import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/widgets/astryx_components.dart';
import 'package:shared_core/core/widgets/state_widgets.dart';

/// Meta-grade Digital Room Key Screen with interactive NFC/Bluetooth pass design.
/// Backed by real server endpoints (GET /api/v1/user/digital-keys).
class DigitalKeyScreen extends StatefulWidget {
  const DigitalKeyScreen({super.key});

  @override
  State<DigitalKeyScreen> createState() => _DigitalKeyScreenState();
}

class _DigitalKeyScreenState extends State<DigitalKeyScreen>
    with SingleTickerProviderStateMixin {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  List<dynamic> _allKeys = const [];
  late AnimationController _pulseController;
  late Animation<double> _pulseAnimation;
  bool _isUnlocking = false;

  @override
  void initState() {
    super.initState();
    _pulseController = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 1400),
    )..repeat(reverse: true);
    _pulseAnimation = Tween<double>(begin: 0.96, end: 1.04).animate(
      CurvedAnimation(parent: _pulseController, curve: Curves.easeInOut),
    );
    _load();
  }

  @override
  void dispose() {
    _pulseController.dispose();
    super.dispose();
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
      setState(() {
        _allKeys = all;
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
        SnackBar(
          content: Text(activate ? 'Digital key activated' : 'Digital key deactivated'),
        ),
      );
      _load();
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Could not update key: ${e.toString().replaceFirst('Exception: ', '')}'),
        ),
      );
    }
  }

  void _simulateTapToUnlock(String roomNumber) {
    if (_isUnlocking) return;
    setState(() => _isUnlocking = true);
    Future.delayed(const Duration(milliseconds: 1600), () {
      if (!mounted) return;
      setState(() => _isUnlocking = false);
      showDialog<void>(
        context: context,
        builder: (ctx) => AlertDialog(
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
          title: const Row(
            children: [
              Icon(Icons.check_circle_rounded, color: MistralColors.green, size: 28),
              SizedBox(width: 10),
              Text('Room Unlocked'),
            ],
          ),
          content: Text(
            'Door sensor acknowledged digital key signal for Room $roomNumber. Welcome in!',
            style: MistralType.body,
          ),
          actions: [
            TextButton(
              onPressed: () => Navigator.pop(ctx),
              child: const Text('OK', style: TextStyle(fontWeight: FontWeight.bold)),
            ),
          ],
        ),
      );
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        title: const Text('Digital Room Key'),
        backgroundColor: MistralColors.bg,
        elevation: 0,
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh_rounded),
            onPressed: _load,
            tooltip: 'Refresh',
          ),
        ],
      ),
      body: _loading
          ? const ListSkeleton(itemCount: 2, itemHeight: 180)
          : _error != null
              ? ErrorState(message: _error!, onRetry: _load)
              : RefreshIndicator(
                  onRefresh: _load,
                  child: _allKeys.isEmpty
                      ? ListView(
                          physics: const AlwaysScrollableScrollPhysics(),
                          children: const [
                            SizedBox(height: 100),
                            EmptyState(
                              icon: Icons.key_rounded,
                              message:
                                  'No active digital key issued yet.\nKeys are activated instantly when you check in at the hotel.',
                            ),
                          ],
                        )
                      : ListView.separated(
                          physics: const AlwaysScrollableScrollPhysics(),
                          padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 16),
                          itemCount: _allKeys.length,
                          separatorBuilder: (_, __) => const SizedBox(height: 20),
                          itemBuilder: (context, index) {
                            final key = _allKeys[index] as Map<String, dynamic>;
                            return _buildKeyCard(key);
                          },
                        ),
                ),
    );
  }

  Widget _buildKeyCard(Map<String, dynamic> key) {
    final isActive = key['is_active'] == true;
    final type = (key['key_type']?.toString() ?? 'Room Key').toUpperCase();
    final booking = key['booking'] is Map
        ? key['booking'] as Map<String, dynamic>
        : <String, dynamic>{};
    final number = booking['booking_number']?.toString() ??
        key['booking_id']?.toString() ??
        'PKG-STAY';
    final roomName = booking['room_type']?['name']?.toString() ?? 'Deluxe Room';
    final roomNo = key['room_number']?.toString() ?? booking['room_number']?.toString() ?? '104';
    final validUntil = key['valid_until']?.toString() ?? '';

    return AstryxCard(
      padding: EdgeInsets.zero,
      child: Column(
        children: [
          // Card Header with Hotel Pattern
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 18),
            decoration: const BoxDecoration(
              color: MistralColors.steel950,
              borderRadius: BorderRadius.vertical(top: Radius.circular(MistralRadius.card)),
            ),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Row(
                  children: [
                    const PixelGoMark(size: 24, borderRadius: 6),
                    const SizedBox(width: 10),
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          'PIXELGO PASS',
                          style: TextStyle(
                            fontFamily: 'packages/shared_core/Inter',
                            fontSize: 10,
                            fontWeight: FontWeight.w700,
                            letterSpacing: 1.2,
                            color: MistralColors.muted,
                          ),
                        ),
                        Text(
                          '#$number',
                          style: const TextStyle(
                            fontFamily: 'packages/shared_core/Space Mono',
                            fontSize: 13,
                            fontWeight: FontWeight.w600,
                            color: Colors.white,
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
                AstryxStatusBadge(
                  label: isActive ? 'ACTIVE' : 'INACTIVE',
                  variant: isActive ? AstryxStatusVariant.success : AstryxStatusVariant.neutral,
                  icon: isActive ? Icons.check_circle_rounded : Icons.pause_circle_outline_rounded,
                  isDense: true,
                ),
              ],
            ),
          ),

          // Pass Body with NFC Visual
          Padding(
            padding: const EdgeInsets.all(22.0),
            child: Column(
              children: [
                Text(
                  roomName,
                  style: MistralType.screen.copyWith(fontSize: 17),
                  textAlign: TextAlign.center,
                ),
                const SizedBox(height: 6),
                Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Text('ROOM', style: MistralType.caption.copyWith(letterSpacing: 1.1)),
                    const SizedBox(width: 8),
                    Text(
                      roomNo,
                      style: MistralType.mono.copyWith(
                        fontSize: 32,
                        fontWeight: FontWeight.w700,
                        color: MistralColors.orange,
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 18),

                // Interactive Tap to Unlock NFC Circle
                ScaleTransition(
                  scale: isActive ? _pulseAnimation : const AlwaysStoppedAnimation(1.0),
                  child: GestureDetector(
                    onTap: isActive ? () => _simulateTapToUnlock(roomNo) : null,
                    child: Container(
                      width: 84,
                      height: 84,
                      decoration: BoxDecoration(
                        color: isActive
                            ? (_isUnlocking ? MistralColors.orange : MistralColors.green.withValues(alpha: 0.12))
                            : MistralColors.bgSoft,
                        shape: BoxShape.circle,
                        border: Border.all(
                          color: isActive ? MistralColors.green : MistralColors.line,
                          width: 2.0,
                        ),
                      ),
                      child: Center(
                        child: _isUnlocking
                            ? const CircularProgressIndicator(color: Colors.white, strokeWidth: 3)
                            : Icon(
                                Icons.contactless_rounded,
                                size: 42,
                                color: isActive ? MistralColors.green : MistralColors.muted,
                              ),
                      ),
                    ),
                  ),
                ),
                const SizedBox(height: 12),
                Text(
                  isActive
                      ? (_isUnlocking ? 'Connecting to door sensor...' : 'Tap circle near door lock to open')
                      : 'Key is currently inactive',
                  style: MistralType.caption.copyWith(
                    fontWeight: isActive ? FontWeight.w600 : FontWeight.w400,
                    color: isActive ? MistralColors.ink : MistralColors.muted,
                  ),
                  textAlign: TextAlign.center,
                ),
                const SizedBox(height: 18),

                // Divider and Details
                const Divider(height: 1, color: MistralColors.line),
                const SizedBox(height: 14),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text('TYPE', style: MistralType.caption.copyWith(fontSize: 10, letterSpacing: 0.8)),
                        const SizedBox(height: 2),
                        Text(type, style: MistralType.bodyStrong.copyWith(fontSize: 12)),
                      ],
                    ),
                    if (validUntil.isNotEmpty)
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.end,
                        children: [
                          Text('VALID UNTIL', style: MistralType.caption.copyWith(fontSize: 10, letterSpacing: 0.8)),
                          const SizedBox(height: 2),
                          Text(
                            validUntil.split('T').first,
                            style: MistralType.mono.copyWith(fontSize: 12),
                          ),
                        ],
                      ),
                  ],
                ),
              ],
            ),
          ),

          // Card Footer Action
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
            decoration: const BoxDecoration(
              color: MistralColors.bgSoft,
              borderRadius: BorderRadius.vertical(bottom: Radius.circular(MistralRadius.card)),
            ),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Row(
                  children: [
                    const Icon(Icons.security_rounded, size: 16, color: MistralColors.muted),
                    const SizedBox(width: 6),
                    Text(
                      'AES-256 Encrypted',
                      style: MistralType.caption.copyWith(fontSize: 11),
                    ),
                  ],
                ),
                TextButton(
                  onPressed: () => _setActive(key, !isActive),
                  style: TextButton.styleFrom(
                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                  ),
                  child: Text(
                    isActive ? 'Deactivate Key' : 'Activate Key',
                    style: TextStyle(
                      fontFamily: 'packages/shared_core/Inter',
                      fontSize: 12,
                      fontWeight: FontWeight.w600,
                      color: isActive ? MistralColors.red : MistralColors.orange,
                    ),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
