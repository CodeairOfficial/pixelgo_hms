import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class OwnerLoyaltyHubScreen extends StatelessWidget {
  const OwnerLoyaltyHubScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return DefaultTabController(
      length: 2,
      child: Scaffold(
        appBar: AppBar(
          title: const Text('Loyalty Program'),
          bottom: const TabBar(tabs: [
            Tab(icon: Icon(Icons.card_giftcard), text: 'Rewards'),
            Tab(icon: Icon(Icons.inbox), text: 'Redemptions'),
          ]),
        ),
        body: const TabBarView(children: [
          OwnerLoyaltyRewardsTab(),
          OwnerLoyaltyRedemptionsTab(),
        ]),
      ),
    );
  }
}

// ---------------- Rewards ----------------

class OwnerLoyaltyRewardsTab extends StatefulWidget {
  const OwnerLoyaltyRewardsTab({super.key});

  @override
  State<OwnerLoyaltyRewardsTab> createState() => _OwnerLoyaltyRewardsTabState();
}

class _OwnerLoyaltyRewardsTabState extends State<OwnerLoyaltyRewardsTab> {
  final _api = ApiClient();
  List<Map<String, dynamic>> _rewards = [];
  bool _loading = true;
  String? _error;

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
      final res = await _api.get('/features/loyalty/rewards');
      final list = (res is Map && res['rewards'] is List) ? res['rewards'] as List : [];
      _rewards = list.map((e) => Map<String, dynamic>.from(e as Map)).toList();
    } catch (e) {
      _error = e.toString();
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _openForm({Map<String, dynamic>? reward}) async {
    final saved = await showModalBottomSheet<bool>(
      context: context,
      isScrollControlled: true,
      builder: (_) => _RewardForm(reward: reward),
    );
    if (saved == true) _load();
  }

  Future<void> _toggle(Map<String, dynamic> r) async {
    try {
      await _api.post('/features/loyalty/rewards/${r['id']}/toggle-status', {});
      _load();
    } catch (e) {
      _showError(e);
    }
  }

  Future<void> _delete(Map<String, dynamic> r) async {
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Delete reward?'),
        content: Text('"${r['name']}" will be removed. This cannot be undone.'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
          TextButton(onPressed: () => Navigator.pop(ctx, true), child: const Text('Delete')),
        ],
      ),
    );
    if (ok != true) return;
    try {
      await _api.post('/features/loyalty/rewards/${r['id']}/delete', {});
      _load();
    } catch (e) {
      _showError(e);
    }
  }

  void _showError(Object e) {
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    if (_error != null) {
      return Center(
        child: Column(mainAxisAlignment: MainAxisAlignment.center, children: [
          const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
          const SizedBox(height: 12),
          Text(_error!, textAlign: TextAlign.center),
          const SizedBox(height: 12),
          ElevatedButton(onPressed: _load, child: const Text('Retry')),
        ]),
      );
    }

    return Scaffold(
      body: RefreshIndicator(
        onRefresh: _load,
        child: _rewards.isEmpty
            ? ListView(children: const [
                SizedBox(height: 120),
                Center(child: Text('No rewards yet. Tap + to create one.')),
              ])
            : ListView.separated(
                padding: const EdgeInsets.all(16),
                itemCount: _rewards.length,
                separatorBuilder: (_, __) => const SizedBox(height: 8),
                itemBuilder: (_, i) {
                  final r = _rewards[i];
                  final isActive = r['is_active'] == true || r['is_active'] == 1;
                  return Card(
                    child: ListTile(
                      leading: CircleAvatar(
                        backgroundColor: isActive ? MistralColors.mint : MistralColors.bgTert,
                        child: Text('${r['points_required'] ?? 0}', style: const TextStyle(fontSize: 12)),
                      ),
                      title: Text(r['name']?.toString() ?? 'Unnamed'),
                      subtitle: Text(r['description']?.toString() ?? ''),
                      trailing: PopupMenuButton<String>(
                        onSelected: (v) {
                          switch (v) {
                            case 'edit':
                              _openForm(reward: r);
                              break;
                            case 'toggle':
                              _toggle(r);
                              break;
                            case 'delete':
                              _delete(r);
                              break;
                          }
                        },
                        itemBuilder: (_) => [
                          const PopupMenuItem(value: 'edit', child: Text('Edit')),
                          PopupMenuItem(value: 'toggle', child: Text(isActive ? 'Deactivate' : 'Activate')),
                          const PopupMenuItem(value: 'delete', child: Text('Delete')),
                        ],
                      ),
                    ),
                  );
                },
              ),
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () => _openForm(),
        child: const Icon(Icons.add),
      ),
    );
  }
}

class _RewardForm extends StatefulWidget {
  final Map<String, dynamic>? reward;
  const _RewardForm({this.reward});

  @override
  State<_RewardForm> createState() => _RewardFormState();
}

class _RewardFormState extends State<_RewardForm> {
  final _api = ApiClient();
  final _form = GlobalKey<FormState>();
  late TextEditingController _name;
  late TextEditingController _desc;
  late TextEditingController _points;
  bool _active = true;
  bool _saving = false;

  @override
  void initState() {
    super.initState();
    final r = widget.reward;
    _name = TextEditingController(text: r?['name']?.toString() ?? '');
    _desc = TextEditingController(text: r?['description']?.toString() ?? '');
    _points = TextEditingController(text: (r?['points_required'] ?? '').toString());
    _active = r == null ? true : (r['is_active'] == true || r['is_active'] == 1);
  }

  @override
  void dispose() {
    _name.dispose();
    _desc.dispose();
    _points.dispose();
    super.dispose();
  }

  Future<void> _save() async {
    if (!_form.currentState!.validate()) return;
    setState(() => _saving = true);
    try {
      final payload = {
        'name': _name.text.trim(),
        'description': _desc.text.trim(),
        'points_required': int.parse(_points.text.trim()),
        'is_active': _active,
      };
      if (widget.reward == null) {
        await _api.post('/features/loyalty/rewards/store', payload);
      } else {
        await _api.post('/features/loyalty/rewards/${widget.reward!['id']}/update', payload);
      }
      if (mounted) Navigator.pop(context, true);
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    } finally {
      if (mounted) setState(() => _saving = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final isEdit = widget.reward != null;
    return Padding(
      padding: EdgeInsets.fromLTRB(16, 16, 16, MediaQuery.of(context).viewInsets.bottom + 16),
      child: Form(
        key: _form,
        child: SingleChildScrollView(
          child: Column(mainAxisSize: MainAxisSize.min, crossAxisAlignment: CrossAxisAlignment.stretch, children: [
            Text(isEdit ? 'Edit Reward' : 'New Reward', style: Theme.of(context).textTheme.titleLarge),
            const SizedBox(height: 16),
            TextFormField(
              controller: _name,
              decoration: const InputDecoration(labelText: 'Name', border: OutlineInputBorder()),
              validator: (v) => (v == null || v.trim().isEmpty) ? 'Required' : null,
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _desc,
              maxLines: 3,
              decoration: const InputDecoration(labelText: 'Description', border: OutlineInputBorder()),
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _points,
              keyboardType: TextInputType.number,
              decoration: const InputDecoration(labelText: 'Points required', border: OutlineInputBorder()),
              validator: (v) {
                final n = int.tryParse(v?.trim() ?? '');
                if (n == null || n < 1) return 'Enter a positive number';
                return null;
              },
            ),
            const SizedBox(height: 8),
            SwitchListTile(
              value: _active,
              onChanged: (v) => setState(() => _active = v),
              title: const Text('Active'),
              contentPadding: EdgeInsets.zero,
            ),
            const SizedBox(height: 12),
            FilledButton(
              onPressed: _saving ? null : _save,
              child: _saving
                  ? const SizedBox(height: 18, width: 18, child: CircularProgressIndicator(strokeWidth: 2))
                  : Text(isEdit ? 'Save' : 'Create'),
            ),
          ]),
        ),
      ),
    );
  }
}

// ---------------- Redemptions ----------------

class OwnerLoyaltyRedemptionsTab extends StatefulWidget {
  const OwnerLoyaltyRedemptionsTab({super.key});

  @override
  State<OwnerLoyaltyRedemptionsTab> createState() => _OwnerLoyaltyRedemptionsTabState();
}

class _OwnerLoyaltyRedemptionsTabState extends State<OwnerLoyaltyRedemptionsTab> {
  final _api = ApiClient();
  String _status = 'pending';
  List<Map<String, dynamic>> _items = [];
  Map<String, int> _counts = {'pending': 0, 'fulfilled': 0, 'cancelled': 0};
  bool _loading = true;
  String? _error;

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
      final res = await _api.get('/features/loyalty/redemptions?status=$_status');
      if (res is Map) {
        if (res['counts'] is Map) {
          final c = res['counts'] as Map;
          _counts = {
            'pending': (c['pending'] ?? 0) as int,
            'fulfilled': (c['fulfilled'] ?? 0) as int,
            'cancelled': (c['cancelled'] ?? 0) as int,
          };
        }
        final pag = res['redemptions'];
        final data = (pag is Map && pag['data'] is List)
            ? pag['data'] as List
            : (res['redemptions'] is List ? res['redemptions'] as List : []);
        _items = data.map((e) => Map<String, dynamic>.from(e as Map)).toList();
      }
    } catch (e) {
      _error = e.toString();
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _act(Map<String, dynamic> r, String action) async {
    String? note;
    if (action == 'cancel') {
      note = await _promptText('Reason for cancellation (optional)');
    } else if (action == 'fulfill') {
      note = await _promptText('Fulfillment note (optional)');
    }
    try {
      final payload = action == 'cancel' ? {'reason': note ?? ''} : {'note': note ?? ''};
      await _api.post('/features/loyalty/redemptions/${r['id']}/$action', payload);
      _load();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }

  Future<String?> _promptText(String title) {
    final c = TextEditingController();
    return showDialog<String>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text(title),
        content: TextField(controller: c, maxLines: 3),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
          TextButton(onPressed: () => Navigator.pop(ctx, c.text.trim()), child: const Text('Confirm')),
        ],
      ),
    );
  }

  Widget _statusChip(String value, String label) {
    final selected = _status == value;
    final count = _counts[value] ?? 0;
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 4),
      child: ChoiceChip(
        selected: selected,
        label: Text('$label ($count)'),
        onSelected: (_) {
          setState(() => _status = value);
          _load();
        },
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Column(children: [
      Padding(
        padding: const EdgeInsets.symmetric(vertical: 8),
        child: Row(mainAxisAlignment: MainAxisAlignment.center, children: [
          _statusChip('pending', 'Pending'),
          _statusChip('fulfilled', 'Fulfilled'),
          _statusChip('cancelled', 'Cancelled'),
        ]),
      ),
      Expanded(
        child: _loading
            ? const Center(child: CircularProgressIndicator())
            : _error != null
                ? Center(
                    child: Column(mainAxisAlignment: MainAxisAlignment.center, children: [
                      const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
                      const SizedBox(height: 12),
                      Text(_error!, textAlign: TextAlign.center),
                      const SizedBox(height: 12),
                      ElevatedButton(onPressed: _load, child: const Text('Retry')),
                    ]),
                  )
                : RefreshIndicator(
                    onRefresh: _load,
                    child: _items.isEmpty
                        ? ListView(children: const [
                            SizedBox(height: 120),
                            Center(child: Text('No redemptions in this state.')),
                          ])
                        : ListView.separated(
                            padding: const EdgeInsets.all(16),
                            itemCount: _items.length,
                            separatorBuilder: (_, __) => const SizedBox(height: 8),
                            itemBuilder: (_, i) {
                              final r = _items[i];
                              final reward = (r['reward'] is Map) ? r['reward'] as Map : {};
                              final user = (r['user'] is Map) ? r['user'] as Map : {};
                              final isPending = (r['status']?.toString() ?? '') == 'pending';
                              return Card(
                                child: ListTile(
                                  isThreeLine: true,
                                  title: Text(reward['name']?.toString() ?? 'Reward #${r['reward_id']}'),
                                  subtitle: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                                    Text(
                                      '${user['firstname'] ?? ''} ${user['lastname'] ?? ''}'.trim().isEmpty
                                          ? 'User #${r['user_id']}'
                                          : '${user['firstname'] ?? ''} ${user['lastname'] ?? ''}'.trim(),
                                    ),
                                    Text('${r['points_used']} pts × ${r['quantity']}'),
                                    Text('Status: ${r['status']}'),
                                  ]),
                                  trailing: isPending
                                      ? Row(mainAxisSize: MainAxisSize.min, children: [
                                          IconButton(
                                            tooltip: 'Fulfill',
                                            icon: const Icon(Icons.check_circle, color: MistralColors.green),
                                            onPressed: () => _act(r, 'fulfill'),
                                          ),
                                          IconButton(
                                            tooltip: 'Cancel',
                                            icon: const Icon(Icons.cancel, color: MistralColors.red),
                                            onPressed: () => _act(r, 'cancel'),
                                          ),
                                        ])
                                      : null,
                                ),
                              );
                            },
                          ),
                  ),
      ),
    ]);
  }
}
