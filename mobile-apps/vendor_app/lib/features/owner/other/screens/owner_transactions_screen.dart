import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/config/app_config.dart';
import 'package:shared_core/core/utils/api_list.dart';
import 'package:url_launcher/url_launcher.dart';

class OwnerTransactionsScreen extends StatefulWidget {
  const OwnerTransactionsScreen({super.key});

  @override
  State<OwnerTransactionsScreen> createState() => _OwnerTransactionsScreenState();
}

class _OwnerTransactionsScreenState extends State<OwnerTransactionsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<Map<String, dynamic>> _transactions = [];
  String _filter = 'all'; // all | pending | completed | declined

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
      final res = await _api.get('/transactions');
      if (!mounted) return;
      setState(() {
        _transactions = asMapList(res is Map ? res['transactions'] : null);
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

  Future<void> _updateStatus(dynamic id, String status) async {
    try {
      await _api.post('/transactions/$id/status', {'status': status});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Marked $status')));
      }
      await _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }

  Future<void> _openProof(String proof) async {
    final url = Uri.parse('${AppConfig.baseDomain}/assets/images/payment_proofs/$proof');
    if (await canLaunchUrl(url)) {
      await launchUrl(url, mode: LaunchMode.externalApplication);
    }
  }

  List<Map<String, dynamic>> get _filtered {
    if (_filter == 'all') return _transactions;
    return _transactions.where((t) => t['status']?.toString() == _filter).toList();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        title: const Text('Pending Transactions'),
        actions: [IconButton(onPressed: _fetch, icon: const Icon(Icons.refresh))],
      ),
      body: Column(
        children: [
          SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
            child: Row(
              children: [
                _filterChip('All', 'all'),
                _filterChip('Pending', 'pending'),
                _filterChip('Completed', 'completed'),
                _filterChip('Declined', 'declined'),
              ],
            ),
          ),
          Expanded(
            child: _loading
                ? const Center(child: CircularProgressIndicator())
                : _loadError != null
                    ? _ErrorView(message: _loadError!, onRetry: _fetch)
                    : _filtered.isEmpty
                        ? const Center(child: Text('No transactions in this filter.', style: TextStyle(color: MistralColors.muted)))
                        : RefreshIndicator(
                            onRefresh: _fetch,
                            child: ListView.separated(
                              padding: const EdgeInsets.all(12),
                              itemCount: _filtered.length,
                              separatorBuilder: (_, __) => const SizedBox(height: 8),
                              itemBuilder: (context, i) => _buildTile(_filtered[i]),
                            ),
                          ),
          ),
        ],
      ),
    );
  }

  Widget _filterChip(String label, String value) {
    final selected = _filter == value;
    return Padding(
      padding: const EdgeInsets.only(right: 6),
      child: ChoiceChip(
        label: Text(label, style: TextStyle(color: selected ? Colors.white : MistralColors.muted, fontSize: 12)),
        selected: selected,
        selectedColor: MistralColors.steel950,
        backgroundColor: MistralColors.bgSoft,
        onSelected: (_) => setState(() => _filter = value),
      ),
    );
  }

  Widget _buildTile(Map<String, dynamic> tx) {
    final booking = (tx['booking'] is Map) ? Map<String, dynamic>.from(tx['booking']) : <String, dynamic>{};
    final status = tx['status']?.toString() ?? 'pending';
    final color = _statusColor(status);
    final proof = tx['payment_proof']?.toString();

    return Card(
      color: MistralColors.bgSoft,
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(10),
        side: BorderSide(color: MistralColors.line),
      ),
      child: Padding(
        padding: const EdgeInsets.all(12),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                CircleAvatar(
                  backgroundColor: color.withOpacity(0.2),
                  child: Icon(Icons.payments_outlined, color: color),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        'Booking #${booking['booking_number'] ?? booking['id'] ?? tx['booking_id']}',
                        style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold),
                      ),
                      const SizedBox(height: 2),
                      Text(
                        '${tx['gateway_name']?.toString().toUpperCase() ?? '—'} • ${tx['transaction_id'] ?? '—'}',
                        style: const TextStyle(color: MistralColors.muted, fontSize: 12),
                      ),
                    ],
                  ),
                ),
                Column(
                  crossAxisAlignment: CrossAxisAlignment.end,
                  children: [
                    Text('₹${tx['amount'] ?? 0}',
                        style: const TextStyle(color: MistralColors.green, fontWeight: FontWeight.bold, fontSize: 15)),
                    const SizedBox(height: 4),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                      decoration: BoxDecoration(color: color, borderRadius: BorderRadius.circular(10)),
                      child: Text(status.toUpperCase(),
                          style: const TextStyle(color: MistralColors.ink, fontSize: 10, fontWeight: FontWeight.bold)),
                    ),
                  ],
                ),
              ],
            ),
            if (proof != null && proof.isNotEmpty)
              Padding(
                padding: const EdgeInsets.only(top: 8),
                child: TextButton.icon(
                  onPressed: () => _openProof(proof),
                  icon: const Icon(Icons.image_outlined, color: MistralColors.orange, size: 18),
                  label: const Text('View proof', style: TextStyle(color: MistralColors.orange)),
                ),
              ),
            if (status == 'pending')
              Padding(
                padding: const EdgeInsets.only(top: 8),
                child: Row(
                  children: [
                    Expanded(
                      child: OutlinedButton.icon(
                        icon: const Icon(Icons.close, color: MistralColors.red),
                        label: const Text('Decline', style: TextStyle(color: MistralColors.red)),
                        style: OutlinedButton.styleFrom(
                          side: const BorderSide(color: MistralColors.red),
                        ),
                        onPressed: () => _updateStatus(tx['id'], 'declined'),
                      ),
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: ElevatedButton.icon(
                        icon: const Icon(Icons.check, color: Colors.white),
                        label: const Text('Approve'),
                        style: ElevatedButton.styleFrom(
                          backgroundColor: MistralColors.green,
                          foregroundColor: Colors.white,
                        ),
                        onPressed: () => _updateStatus(tx['id'], 'completed'),
                      ),
                    ),
                  ],
                ),
              ),
          ],
        ),
      ),
    );
  }

  Color _statusColor(String status) {
    switch (status.toLowerCase()) {
      case 'completed':
        return MistralColors.green;
      case 'pending':
        return MistralColors.orange;
      case 'declined':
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
            const Text('Could not load transactions',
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
