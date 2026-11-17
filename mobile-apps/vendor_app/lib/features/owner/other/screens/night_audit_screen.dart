import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

/// Phase 6: Night Audit & Daily Reconciliation Screen
///
/// Backend endpoints:
///   GET  /api/owner/night-audit/status
///   POST /api/owner/night-audit/run
///   GET  /api/owner/night-audit/history
class NightAuditScreen extends StatefulWidget {
  const NightAuditScreen({super.key});

  @override
  State<NightAuditScreen> createState() => _NightAuditScreenState();
}

class _NightAuditScreenState extends State<NightAuditScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  bool _isRunning = false;

  Map<String, dynamic>? _statusData;
  List<dynamic> _history = [];
  String? _errorMessage;

  @override
  void initState() {
    super.initState();
    _fetchAuditData();
  }

  Future<void> _fetchAuditData() async {
    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });

    try {
      final statusRes = await _api.get('/api/owner/night-audit/status');
      final histRes = await _api.get('/api/owner/night-audit/history');

      if (!mounted) return;

      Map<String, dynamic>? status;
      if (statusRes is Map && statusRes['data'] is Map) {
        status = Map<String, dynamic>.from(statusRes['data'] as Map);
      }

      List<dynamic> historyList = [];
      if (histRes is Map &&
          histRes['data'] is Map &&
          histRes['data']['audits'] is Map &&
          histRes['data']['audits']['data'] is List) {
        historyList = histRes['data']['audits']['data'] as List<dynamic>;
      }

      setState(() {
        _statusData = status;
        _history = historyList;
        _isLoading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _errorMessage = e.toString();
        _isLoading = false;
      });
    }
  }

  Future<void> _showRunAuditDialog() async {
    final notesController = TextEditingController();

    final confirmed = await showModalBottomSheet<bool>(
      context: context,
      isScrollControlled: true,
      backgroundColor: MistralColors.bg,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (ctx) => Padding(
        padding: EdgeInsets.only(
          left: 20,
          right: 20,
          top: 24,
          bottom: MediaQuery.of(ctx).viewInsets.bottom + 24,
        ),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(10),
                  decoration: BoxDecoration(
                    color: MistralColors.orangeDeep.withValues(alpha: 0.15),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: const Icon(Icons.nightlight_round, color: MistralColors.orangeDeep, size: 24),
                ),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        'Run Night Audit',
                        style: Theme.of(ctx).textTheme.titleLarge?.copyWith(
                              color: Colors.white,
                              fontWeight: FontWeight.bold,
                            ),
                      ),
                      const SizedBox(height: 2),
                      Text(
                        'Daily Close & Revenue Reconciliation',
                        style: TextStyle(color: MistralColors.muted, fontSize: 13),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 20),
            Container(
              padding: const EdgeInsets.all(14),
              decoration: BoxDecoration(
                color: Colors.white.withValues(alpha: 0.04),
                borderRadius: BorderRadius.circular(12),
                border: Border.all(color: MistralColors.line),
              ),
              child: Column(
                children: [
                  _dialogCheckRow('Posts daily room charges for all active in-house guests'),
                  const SizedBox(height: 8),
                  _dialogCheckRow('Reconciles F&B restaurant orders and bar registers'),
                  const SizedBox(height: 8),
                  _dialogCheckRow('Tallies payment gateways and cash deposits collected'),
                  const SizedBox(height: 8),
                  _dialogCheckRow('Audits overdue departures and computes daily occupancy'),
                ],
              ),
            ),
            const SizedBox(height: 18),
            Text(
              'Audit Notes (Optional)',
              style: TextStyle(color: MistralColors.line, fontSize: 13, fontWeight: FontWeight.w600),
            ),
            const SizedBox(height: 8),
            TextField(
              controller: notesController,
              maxLines: 2,
              style: const TextStyle(color: MistralColors.ink, fontSize: 14),
              decoration: InputDecoration(
                hintText: 'e.g. End of day audit by Night Manager...',
                hintStyle: TextStyle(color: MistralColors.muted),
                filled: true,
                fillColor: Colors.white.withValues(alpha: 0.05),
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(10),
                  borderSide: const BorderSide(color: MistralColors.line),
                ),
              ),
            ),
            const SizedBox(height: 24),
            Row(
              children: [
                Expanded(
                  child: OutlinedButton(
                    onPressed: () => Navigator.pop(ctx, false),
                    style: OutlinedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      side: const BorderSide(color: MistralColors.line),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    ),
                    child: const Text('Cancel', style: TextStyle(color: MistralColors.muted)),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: ElevatedButton(
                    onPressed: () => Navigator.pop(ctx, true),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: MistralColors.orangeDeep,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    ),
                    child: const Text('Execute Audit', style: TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold)),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );

    if (confirmed == true) {
      await _executeNightAudit(notesController.text.trim());
    }
  }

  Widget _dialogCheckRow(String text) {
    return Row(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Icon(Icons.check_circle_outline, color: MistralColors.green, size: 18),
        const SizedBox(width: 8),
        Expanded(
          child: Text(
            text,
            style: TextStyle(color: MistralColors.line, fontSize: 12.5, height: 1.3),
          ),
        ),
      ],
    );
  }

  Future<void> _executeNightAudit(String notes) async {
    setState(() => _isRunning = true);

    try {
      final res = await _api.post('/api/owner/night-audit/run', {
        if (notes.isNotEmpty) 'notes': notes,
      });

      if (!mounted) return;

      final msg = (res is Map && res['message'] is Map && (res['message']['success'] as List).isNotEmpty)
          ? res['message']['success'][0]
          : 'Night audit completed successfully!';

      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Row(
            children: [
              const Icon(Icons.check_circle, color: Colors.white, size: 20),
              const SizedBox(width: 10),
              Expanded(child: Text(msg.toString())),
            ],
          ),
          backgroundColor: MistralColors.green,
          behavior: SnackBarBehavior.floating,
        ),
      );

      await _fetchAuditData();
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Failed to run audit: $e'),
          backgroundColor: MistralColors.red,
          behavior: SnackBarBehavior.floating,
        ),
      );
    } finally {
      if (mounted) {
        setState(() => _isRunning = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        title: const Text('Night Audit (Daily Close)'),
        backgroundColor: MistralColors.bg,
        elevation: 0,
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            tooltip: 'Refresh Status',
            onPressed: _isLoading ? null : _fetchAuditData,
          ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator(color: MistralColors.orangeDeep))
          : _errorMessage != null
              ? Center(
                  child: Padding(
                    padding: const EdgeInsets.all(24.0),
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
                        const SizedBox(height: 12),
                        Text(
                          'Error loading audit data',
                          style: TextStyle(color: MistralColors.bgTert, fontSize: 16, fontWeight: FontWeight.bold),
                        ),
                        const SizedBox(height: 6),
                        Text(
                          _errorMessage!,
                          textAlign: TextAlign.center,
                          style: TextStyle(color: MistralColors.muted, fontSize: 13),
                        ),
                        const SizedBox(height: 16),
                        ElevatedButton.icon(
                          onPressed: _fetchAuditData,
                          icon: const Icon(Icons.refresh, size: 18),
                          label: const Text('Try Again'),
                          style: ElevatedButton.styleFrom(backgroundColor: MistralColors.orangeDeep),
                        ),
                      ],
                    ),
                  ),
                )
              : RefreshIndicator(
                  color: MistralColors.orangeDeep,
                  onRefresh: _fetchAuditData,
                  child: ListView(
                    padding: const EdgeInsets.all(16),
                    children: [
                      _buildHeaderBanner(),
                      const SizedBox(height: 18),
                      _buildMetricsGrid(),
                      const SizedBox(height: 24),
                      _buildRunActionButton(),
                      const SizedBox(height: 28),
                      _buildAuditHistorySection(),
                    ],
                  ),
                ),
    );
  }

  Widget _buildHeaderBanner() {
    final isAudited = _statusData?['is_audited_today'] == true;
    final auditDate = _statusData?['audit_date'] ?? 'Today';

    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          colors: isAudited
              ? [MistralColors.green.withValues(alpha: 0.15), Colors.transparent]
              : [MistralColors.orangeDeep.withValues(alpha: 0.15), Colors.transparent],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(16),
        border: Border.all(
          color: isAudited
              ? MistralColors.green.withValues(alpha: 0.3)
              : MistralColors.orangeDeep.withValues(alpha: 0.3),
        ),
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: isAudited
                  ? MistralColors.green.withValues(alpha: 0.2)
                  : MistralColors.orangeDeep.withValues(alpha: 0.2),
              shape: BoxShape.circle,
            ),
            child: Icon(
              isAudited ? Icons.verified : Icons.access_time_filled,
              color: isAudited ? MistralColors.green : MistralColors.orangeDeep,
              size: 26,
            ),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Text(
                      'Daily Status: ',
                      style: TextStyle(color: MistralColors.muted, fontSize: 13),
                    ),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                      decoration: BoxDecoration(
                        color: isAudited
                            ? MistralColors.green.withValues(alpha: 0.2)
                            : MistralColors.orange.withValues(alpha: 0.2),
                        borderRadius: BorderRadius.circular(6),
                      ),
                      child: Text(
                        isAudited ? 'AUDITED' : 'PENDING CLOSE',
                        style: TextStyle(
                          color: isAudited ? MistralColors.green : MistralColors.orange,
                          fontWeight: FontWeight.bold,
                          fontSize: 11,
                        ),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 4),
                Text(
                  'Date: $auditDate',
                  style: const TextStyle(color: MistralColors.ink, fontSize: 15, fontWeight: FontWeight.bold),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildMetricsGrid() {
    final totalRooms = _statusData?['total_rooms'] ?? 0;
    final occupiedRooms = _statusData?['occupied_rooms'] ?? 0;
    final occupancyRate = _statusData?['occupancy_rate'] ?? 0.0;
    final pendingCheckouts = _statusData?['pending_checkouts'] ?? 0;
    final roomRev = _statusData?['room_revenue'] ?? 0.0;
    final fnbRev = _statusData?['fnb_revenue'] ?? 0.0;
    final payments = _statusData?['payments_collected'] ?? 0.0;

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          'TODAY\'S RECONCILIATION PREVIEW',
          style: TextStyle(
            color: MistralColors.muted,
            fontSize: 12,
            fontWeight: FontWeight.w700,
            letterSpacing: 0.8,
          ),
        ),
        const SizedBox(height: 12),
        Row(
          children: [
            Expanded(
              child: _buildMetricCard(
                title: 'Occupancy Rate',
                value: '$occupancyRate%',
                subtitle: '$occupiedRooms of $totalRooms rooms',
                icon: Icons.hotel,
                color: MistralColors.blue,
              ),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: _buildMetricCard(
                title: 'Pending Departures',
                value: '$pendingCheckouts',
                subtitle: 'Awaiting checkout',
                icon: Icons.logout,
                color: pendingCheckouts > 0 ? MistralColors.orange : MistralColors.green,
              ),
            ),
          ],
        ),
        const SizedBox(height: 12),
        Row(
          children: [
            Expanded(
              child: _buildMetricCard(
                title: 'Room Revenue',
                value: '₹$roomRev',
                subtitle: 'Active charges',
                icon: Icons.meeting_room,
                color: MistralColors.yellow,
              ),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: _buildMetricCard(
                title: 'F&B Revenue',
                value: '₹$fnbRev',
                subtitle: 'Restaurant & Bar',
                icon: Icons.restaurant,
                color: MistralColors.green,
              ),
            ),
          ],
        ),
        const SizedBox(height: 12),
        _buildMetricCard(
          title: 'Total Payments Collected',
          value: '₹$payments',
          subtitle: 'Deposits, UPI, Cards, and Cash registered today',
          icon: Icons.account_balance_wallet,
          color: MistralColors.green,
          isFullWidth: true,
        ),
      ],
    );
  }

  Widget _buildMetricCard({
    required String title,
    required String value,
    required String subtitle,
    required IconData icon,
    required Color color,
    bool isFullWidth = false,
  }) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.04),
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: MistralColors.line),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Icon(icon, color: color, size: 18),
              const SizedBox(width: 8),
              Expanded(
                child: Text(
                  title,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(color: MistralColors.line, fontSize: 12.5),
                ),
              ),
            ],
          ),
          const SizedBox(height: 10),
          Text(
            value,
            style: const TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold),
          ),
          const SizedBox(height: 4),
          Text(
            subtitle,
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
            style: TextStyle(color: MistralColors.muted, fontSize: 11),
          ),
        ],
      ),
    );
  }

  Widget _buildRunActionButton() {
    return ElevatedButton(
      onPressed: _isRunning ? null : _showRunAuditDialog,
      style: ElevatedButton.styleFrom(
        backgroundColor: MistralColors.orangeDeep,
        padding: const EdgeInsets.symmetric(vertical: 16),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
        elevation: 4,
      ),
      child: _isRunning
          ? const SizedBox(
              height: 22,
              width: 22,
              child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2.5),
            )
          : const Row(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Icon(Icons.nightlight_round, color: Colors.white, size: 20),
                SizedBox(width: 10),
                Text(
                  'Run Night Audit (Daily Close)',
                  style: TextStyle(color: MistralColors.ink, fontSize: 15, fontWeight: FontWeight.bold),
                ),
              ],
            ),
    );
  }

  Widget _buildAuditHistorySection() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Text(
              'AUDIT HISTORY',
              style: TextStyle(
                color: MistralColors.muted,
                fontSize: 12,
                fontWeight: FontWeight.w700,
                letterSpacing: 0.8,
              ),
            ),
            Text(
              '${_history.length} records',
              style: TextStyle(color: MistralColors.muted, fontSize: 12),
            ),
          ],
        ),
        const SizedBox(height: 12),
        if (_history.isEmpty)
          Container(
            padding: const EdgeInsets.all(24),
            decoration: BoxDecoration(
              color: Colors.white.withValues(alpha: 0.02),
              borderRadius: BorderRadius.circular(12),
              border: Border.all(color: MistralColors.line),
            ),
            child: Center(
              child: Text(
                'No previous audits recorded yet.',
                style: TextStyle(color: MistralColors.muted, fontSize: 13),
              ),
            ),
          )
        else
          ..._history.map((audit) {
            final date = (audit['audit_date'] as String?)?.split('T').first ?? '—';
            final status = audit['status'] ?? 'completed';
            final totalRev = audit['total_revenue'] ?? 0;
            final occRate = audit['occupancy_rate'] ?? 0;
            final notes = audit['notes'];

            return Container(
              margin: const EdgeInsets.only(bottom: 12),
              padding: const EdgeInsets.all(14),
              decoration: BoxDecoration(
                color: Colors.white.withValues(alpha: 0.03),
                borderRadius: BorderRadius.circular(12),
                border: Border.all(color: MistralColors.line),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Row(
                        children: [
                          const Icon(Icons.event_available, color: MistralColors.orangeDeep, size: 18),
                          const SizedBox(width: 8),
                          Text(
                            date,
                            style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold, fontSize: 14),
                          ),
                        ],
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                        decoration: BoxDecoration(
                          color: MistralColors.green.withValues(alpha: 0.15),
                          borderRadius: BorderRadius.circular(6),
                        ),
                        child: Text(
                          status.toString().toUpperCase(),
                          style: const TextStyle(color: MistralColors.green, fontSize: 10.5, fontWeight: FontWeight.bold),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 10),
                  Row(
                    children: [
                      _historyChip('Revenue: ₹$totalRev', Icons.payments),
                      const SizedBox(width: 8),
                      _historyChip('Occ: $occRate%', Icons.pie_chart),
                    ],
                  ),
                  if (notes != null && notes.toString().isNotEmpty) ...[
                    const SizedBox(height: 8),
                    Text(
                      'Notes: $notes',
                      style: TextStyle(color: MistralColors.muted, fontSize: 12, fontStyle: FontStyle.italic),
                    ),
                  ],
                ],
              ),
            );
          }),
      ],
    );
  }

  Widget _historyChip(String label, IconData icon) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.05),
        borderRadius: BorderRadius.circular(6),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, color: MistralColors.line, size: 13),
          const SizedBox(width: 4),
          Text(
            label,
            style: TextStyle(color: MistralColors.bgTert, fontSize: 11.5, fontWeight: FontWeight.w500),
          ),
        ],
      ),
    );
  }
}
