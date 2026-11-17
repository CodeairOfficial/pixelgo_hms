import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/widgets/state_widgets.dart';

class GuestLoyaltyScreen extends StatefulWidget {
  const GuestLoyaltyScreen({super.key});

  @override
  State<GuestLoyaltyScreen> createState() => _GuestLoyaltyScreenState();
}

class _GuestLoyaltyScreenState extends State<GuestLoyaltyScreen> {
  final ApiClient _api = ApiClient();

  bool _loading = true;
  String? _error;

  Map<String, dynamic> _points = const {};
  List<dynamic> _availableRewards = const [];
  List<dynamic> _redeemedRewards = const [];
  List<dynamic> _history = const [];

  @override
  void initState() {
    super.initState();
    _loadAll();
  }

  Future<void> _loadAll() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final points = await _api.getRaw('/api/v1/user/loyalty');
      final rewards = await _api.getRaw('/api/v1/user/loyalty/rewards');
      final history = await _api.getRaw('/api/v1/user/loyalty/history');

      setState(() {
        _points = (points is Map<String, dynamic>) ? points : <String, dynamic>{};
        _availableRewards = (rewards is Map && rewards['available_rewards'] is List)
            ? rewards['available_rewards'] as List
            : const [];
        _redeemedRewards = (rewards is Map && rewards['redeemed_rewards'] is List)
            ? rewards['redeemed_rewards'] as List
            : const [];
        final histPayload = (history is Map && history['history'] is Map)
            ? history['history'] as Map
            : const <String, dynamic>{};
        _history = (histPayload['data'] is List) ? histPayload['data'] as List : const [];
        _loading = false;
      });
    } on UnauthorizedException {
      // global handler redirects; just stop spinning
      if (mounted) setState(() => _loading = false);
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString();
        _loading = false;
      });
    }
  }

  Future<void> _redeem(int rewardId) async {
    try {
      await _api.postRaw('/api/v1/user/loyalty/redeem', {'reward_id': rewardId});
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Reward redeemed')),
      );
      _loadAll();
    } on UnauthorizedException {
      // handled globally
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Could not redeem: $e')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return DefaultTabController(
      length: 3,
      child: Scaffold(
        appBar: AppBar(
          title: const Text('Loyalty & Rewards'),
          bottom: const TabBar(
            tabs: [
              Tab(text: 'Overview'),
              Tab(text: 'Rewards'),
              Tab(text: 'History'),
            ],
          ),
        ),
        body: _loading
            ? const ListSkeleton(itemCount: 5, itemHeight: 90)
            : _error != null
                ? ErrorState(message: _error!, onRetry: _loadAll)
                : RefreshIndicator(
                    onRefresh: _loadAll,
                    child: TabBarView(
                      children: [
                        _OverviewTab(points: _points),
                        _RewardsTab(
                          available: _availableRewards,
                          redeemed: _redeemedRewards,
                          onRedeem: _redeem,
                        ),
                        _HistoryTab(history: _history),
                      ],
                    ),
                  ),
      ),
    );
  }
}

class _OverviewTab extends StatelessWidget {
  final Map<String, dynamic> points;
  const _OverviewTab({required this.points});

  @override
  Widget build(BuildContext context) {
    final total = points['total_points'] ?? 0;
    final available = points['available_points'] ?? 0;
    final tier = (points['tier'] ?? 'bronze').toString();
    final nextTier = (points['next_tier'] ?? '').toString();
    final toNext = points['points_to_next_tier'] ?? 0;
    final expiring = (points['points_expiring_soon'] is Map)
        ? points['points_expiring_soon'] as Map
        : const {};
    final history = (points['points_history'] is List)
        ? points['points_history'] as List
        : const [];

    return ListView(
      padding: const EdgeInsets.all(16),
      children: [
        Card(
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Icon(Icons.workspace_premium, color: _tierColor(tier), size: 32),
                    const SizedBox(width: 12),
                    Text(
                      tier.toUpperCase(),
                      style: Theme.of(context).textTheme.titleLarge,
                    ),
                  ],
                ),
                const SizedBox(height: 16),
                _stat('Available points', available.toString()),
                _stat('Lifetime points', total.toString()),
                if (nextTier.isNotEmpty && nextTier != 'max')
                  _stat('To $nextTier', '$toNext pts'),
                if (expiring['points'] != null && (expiring['points'] as num) > 0)
                  _stat(
                    'Expiring soon',
                    '${expiring['points']} pts on ${(expiring['expiry_date'] ?? '').toString().split(' ').first}',
                  ),
              ],
            ),
          ),
        ),
        const SizedBox(height: 16),
        Text('Recent activity', style: Theme.of(context).textTheme.titleMedium),
        const SizedBox(height: 8),
        if (history.isEmpty)
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 24),
            child: EmptyState(message: 'No point activity yet'),
          )
        else
          ...history.map((h) {
            final m = h as Map<String, dynamic>;
            final type = (m['type'] ?? '').toString();
            final pts = m['points'] ?? 0;
            final desc = (m['description'] ?? type).toString();
            final isEarn = type == 'earned';
            return ListTile(
              dense: true,
              leading: Icon(
                isEarn ? Icons.add_circle : Icons.remove_circle,
                color: isEarn ? MistralColors.green : MistralColors.orange,
              ),
              title: Text(desc),
              subtitle: Text((m['created_at'] ?? '').toString().split('T').first),
              trailing: Text(
                '${isEarn ? '+' : '-'}$pts',
                style: TextStyle(
                  fontWeight: FontWeight.bold,
                  color: isEarn ? MistralColors.green : MistralColors.orange,
                ),
              ),
            );
          }),
      ],
    );
  }

  Widget _stat(String label, String value) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 4),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Text(label),
            Text(value, style: const TextStyle(fontWeight: FontWeight.bold)),
          ],
        ),
      );

  Color _tierColor(String tier) {
    switch (tier) {
      case 'platinum':
        return MistralColors.muted;
      case 'gold':
        return MistralColors.yellow;
      case 'silver':
        return MistralColors.muted;
      default:
        return MistralColors.ink2;
    }
  }
}

class _RewardsTab extends StatelessWidget {
  final List<dynamic> available;
  final List<dynamic> redeemed;
  final Future<void> Function(int rewardId) onRedeem;

  const _RewardsTab({
    required this.available,
    required this.redeemed,
    required this.onRedeem,
  });

  @override
  Widget build(BuildContext context) {
    if (available.isEmpty && redeemed.isEmpty) {
      return const EmptyState(
        icon: Icons.card_giftcard_outlined,
        message: 'No rewards available yet — keep earning points!',
      );
    }
    return ListView(
      padding: const EdgeInsets.all(16),
      children: [
        if (available.isNotEmpty) ...[
          Text('Available', style: Theme.of(context).textTheme.titleMedium),
          const SizedBox(height: 8),
          ...available.map((r) => _rewardCard(context, r as Map<String, dynamic>, canRedeem: true)),
        ],
        if (redeemed.isNotEmpty) ...[
          const SizedBox(height: 16),
          Text('Recently redeemed', style: Theme.of(context).textTheme.titleMedium),
          const SizedBox(height: 8),
          ...redeemed.map((r) {
            final m = r as Map<String, dynamic>;
            final reward = (m['reward'] is Map<String, dynamic>) ? m['reward'] as Map<String, dynamic> : <String, dynamic>{};
            return ListTile(
              leading: const Icon(Icons.check_circle, color: MistralColors.green),
              title: Text((reward['name'] ?? 'Reward').toString()),
              subtitle: Text('Used ${m['points_used'] ?? 0} pts · ${(m['status'] ?? '').toString()}'),
              trailing: Text((m['redeemed_at'] ?? '').toString().split(' ').first),
            );
          }),
        ],
      ],
    );
  }

  Widget _rewardCard(BuildContext context, Map<String, dynamic> r, {required bool canRedeem}) {
    final id = r['id'] is int ? r['id'] as int : int.tryParse(r['id'].toString()) ?? 0;
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(12),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Expanded(
                  child: Text(
                    (r['name'] ?? 'Reward').toString(),
                    style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                  ),
                ),
                Chip(label: Text('${r['points_required'] ?? 0} pts')),
              ],
            ),
            if ((r['description'] ?? '').toString().isNotEmpty) ...[
              const SizedBox(height: 8),
              Text(r['description'].toString()),
            ],
            const SizedBox(height: 8),
            Align(
              alignment: Alignment.centerRight,
              child: FilledButton.icon(
                onPressed: canRedeem
                    ? () async {
                        final confirm = await showDialog<bool>(
                          context: context,
                          builder: (ctx) => AlertDialog(
                            title: const Text('Redeem reward?'),
                            content: Text('Use ${r['points_required'] ?? 0} points for "${r['name']}"?'),
                            actions: [
                              TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
                              FilledButton(onPressed: () => Navigator.pop(ctx, true), child: const Text('Redeem')),
                            ],
                          ),
                        );
                        if (confirm == true) await onRedeem(id);
                      }
                    : null,
                icon: const Icon(Icons.redeem),
                label: const Text('Redeem'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _HistoryTab extends StatelessWidget {
  final List<dynamic> history;
  const _HistoryTab({required this.history});

  @override
  Widget build(BuildContext context) {
    if (history.isEmpty) {
      return const EmptyState(
        icon: Icons.history,
        message: 'No redemptions yet',
      );
    }
    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: history.length,
      itemBuilder: (_, i) {
        final m = history[i] as Map<String, dynamic>;
        final reward = (m['reward'] is Map<String, dynamic>) ? m['reward'] as Map<String, dynamic> : <String, dynamic>{};
        final status = (m['status'] ?? 'pending').toString();
        return Card(
          child: ListTile(
            leading: Icon(_statusIcon(status), color: _statusColor(status)),
            title: Text((reward['name'] ?? 'Reward').toString()),
            subtitle: Text('Used ${m['points_used'] ?? 0} pts'),
            trailing: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              crossAxisAlignment: CrossAxisAlignment.end,
              children: [
                Text(status.toUpperCase(), style: TextStyle(color: _statusColor(status), fontSize: 12)),
                Text((m['redeemed_at'] ?? '').toString().split(' ').first, style: const TextStyle(fontSize: 11)),
              ],
            ),
          ),
        );
      },
    );
  }

  IconData _statusIcon(String s) {
    switch (s) {
      case 'fulfilled':
      case 'completed':
        return Icons.check_circle;
      case 'cancelled':
        return Icons.cancel;
      default:
        return Icons.hourglass_empty;
    }
  }

  Color _statusColor(String s) {
    switch (s) {
      case 'fulfilled':
      case 'completed':
        return MistralColors.green;
      case 'cancelled':
        return MistralColors.red;
      default:
        return MistralColors.orange;
    }
  }
}
