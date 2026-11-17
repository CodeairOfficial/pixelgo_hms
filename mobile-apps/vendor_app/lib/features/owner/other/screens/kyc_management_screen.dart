import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';
import 'package:url_launcher/url_launcher.dart';

class KycManagementScreen extends StatefulWidget {
  const KycManagementScreen({super.key});

  @override
  State<KycManagementScreen> createState() => _KycManagementScreenState();
}

class _KycManagementScreenState extends State<KycManagementScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<Map<String, dynamic>> _guests = [];
  final TextEditingController _searchCtrl = TextEditingController();
  String _idType = '';
  String _kycStatus = ''; // '', 'complete', 'incomplete'
  List<String> _idTypeOptions = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  @override
  void dispose() {
    _searchCtrl.dispose();
    super.dispose();
  }

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _loadError = null;
    });
    try {
      final params = <String, String>{};
      if (_searchCtrl.text.trim().isNotEmpty) params['search'] = _searchCtrl.text.trim();
      if (_idType.isNotEmpty) params['id_proof_type'] = _idType;
      if (_kycStatus.isNotEmpty) params['kyc_status'] = _kycStatus;
      final qs = params.entries.map((e) => '${e.key}=${Uri.encodeComponent(e.value)}').join('&');
      final endpoint = qs.isEmpty ? '/kyc' : '/kyc?$qs';
      final res = await _api.get(endpoint);
      if (!mounted) return;
      setState(() {
        _guests = asMapList(res is Map ? res['guests'] : null);
        final idTypes = (res is Map ? res['idProofTypes'] : null);
        _idTypeOptions = (idTypes is List)
            ? idTypes.map((e) => e.toString()).where((e) => e.isNotEmpty).toList()
            : <String>[];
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

  Future<void> _exportCsv() async {
    // Group 10 (K4): the old code opened $base/api/owner/kyc/export
    // in the system browser, where no Bearer <redacted> survives — so the
    // download always failed auth. It now asks the API for a temporary
    // signed URL (same pattern as _download) and opens that instead.
    try {
      final params = <String, String>{};
      if (_searchCtrl.text.trim().isNotEmpty) params['search'] = _searchCtrl.text.trim();
      if (_idType.isNotEmpty) params['id_proof_type'] = _idType;
      if (_kycStatus.isNotEmpty) params['kyc_status'] = _kycStatus;
      final qs = params.entries.map((e) => '${e.key}=${Uri.encodeComponent(e.value)}').join('&');
      final res = await _api.get(qs.isEmpty ? '/kyc/export-url' : '/kyc/export-url?$qs');
      final url = (res is Map) ? res['url']?.toString() : null;
      if (url == null || url.isEmpty) {
        throw Exception('Signed URL missing in response');
      }
      if (!await launchUrl(Uri.parse(url), mode: LaunchMode.externalApplication)) {
        if (!mounted) return;
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Could not open export URL')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }

  /// Group 10 (K5): verify a guest's KYC. There was no verify/reject
  /// action anywhere before this — every guest stayed 'pending'.
  Future<void> _verify(int guestId) async {
    try {
      await _api.post('/kyc/verify/$guestId', {});
      if (!mounted) return;
      Navigator.pop(context);
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('KYC verified')));
      _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }

  /// Group 10 (K5): reject a guest's KYC with a reason.
  Future<void> _reject(int guestId, String reason) async {
    try {
      await _api.post('/kyc/reject/$guestId', {'reason': reason});
      if (!mounted) return;
      Navigator.pop(context);
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('KYC rejected')));
      _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }

  Future<void> _showGuest(Map<String, dynamic> guest) async {
    final id = guest['id'];
    if (id == null) return;
    Map<String, dynamic>? full;
    try {
      final res = await _api.get('/kyc/show/$id');
      if (res is Map && res['guest'] is Map) {
        full = Map<String, dynamic>.from(res['guest']);
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
      return;
    }
    final g = full ?? guest;
    if (!mounted) return;
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: MistralColors.surface,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) => _GuestKycSheet(
        guest: g,
        onDownload: _download,
        onVerify: _verify,
        onReject: _reject,
      ),
    );
  }

  Future<void> _download(int guestId, String side) async {
    // Bearer tokens don't survive launchUrl, so ask the API for a temporary
    // signed URL the system browser can open without auth.
    try {
      final res = await _api.get('/kyc/signed-url/$guestId/$side');
      final url = (res is Map) ? res['url']?.toString() : null;
      if (url == null || url.isEmpty) {
        throw Exception('Signed URL missing in response');
      }
      final ok = await launchUrl(Uri.parse(url), mode: LaunchMode.externalApplication);
      if (!ok && mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Could not open file URL')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.transparent,
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        title: const Text('KYC Management'),
        actions: [
          IconButton(icon: const Icon(Icons.download), tooltip: 'Export CSV', onPressed: _exportCsv),
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetch),
        ],
      ),
      body: Column(
        children: [
          _buildFilters(),
          Expanded(
            child: _loading
                ? const Center(child: CircularProgressIndicator())
                : _loadError != null
                    ? _ErrorView(message: _loadError!, onRetry: _fetch)
                    : _guests.isEmpty
                        ? const Center(child: Text('No KYC records found.', style: TextStyle(color: MistralColors.muted)))
                        : RefreshIndicator(
                            onRefresh: _fetch,
                            child: ListView.separated(
                              itemCount: _guests.length,
                              separatorBuilder: (_, __) => Divider(height: 1, color: MistralColors.line),
                              itemBuilder: (ctx, i) {
                                final g = _guests[i];
                                final hasFront = g['id_proof_front_image'] != null && g['id_proof_front_image'].toString().isNotEmpty;
                                final hasBack = g['id_proof_back_image'] != null && g['id_proof_back_image'].toString().isNotEmpty;
                                final complete = (hasFront || hasBack) && (g['id_proof_type'] != null);
                                return ListTile(
                                  leading: CircleAvatar(
                                    backgroundColor: complete ? MistralColors.greenDeep : MistralColors.orangeDeep,
                                    child: Icon(complete ? Icons.verified_user : Icons.pending, color: Colors.white),
                                  ),
                                  title: Text(g['name']?.toString() ?? 'Guest', style: const TextStyle(color: MistralColors.ink)),
                                  subtitle: Text(
                                    '${g['mobile'] ?? ''} • ${g['id_proof_type'] ?? 'No ID'} ${g['id_proof_number'] != null ? '• ${g['id_proof_number']}' : ''}',
                                    style: const TextStyle(color: MistralColors.muted),
                                  ),
                                  trailing: const Icon(Icons.chevron_right, color: MistralColors.muted),
                                  onTap: () => _showGuest(g),
                                );
                              },
                            ),
                          ),
          ),
        ],
      ),
    );
  }

  Widget _buildFilters() {
    return Padding(
      padding: const EdgeInsets.fromLTRB(12, 8, 12, 0),
      child: Column(
        children: [
          TextField(
            controller: _searchCtrl,
            style: const TextStyle(color: MistralColors.ink),
            decoration: InputDecoration(
              isDense: true,
              hintText: 'Search name / email / mobile / ID',
              hintStyle: const TextStyle(color: MistralColors.muted),
              prefixIcon: const Icon(Icons.search, color: MistralColors.muted),
              filled: true,
              fillColor: MistralColors.bgSoft,
              border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(10),
                borderSide: BorderSide(color: MistralColors.line),
              ),
              enabledBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(10),
                borderSide: BorderSide(color: MistralColors.line),
              ),
              suffixIcon: IconButton(
                icon: const Icon(Icons.tune, color: MistralColors.muted),
                onPressed: _fetch,
              ),
            ),
            onSubmitted: (_) => _fetch(),
          ),
          const SizedBox(height: 8),
          SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            child: Row(
              children: [
                _filterChip('All', _kycStatus.isEmpty, () => setState(() => _kycStatus = '')),
                _filterChip('Complete', _kycStatus == 'complete', () => setState(() => _kycStatus = 'complete')),
                _filterChip('Incomplete', _kycStatus == 'incomplete', () => setState(() => _kycStatus = 'incomplete')),
                const VerticalDivider(),
                ..._idTypeOptions.map((t) => _filterChip(t, _idType == t, () => setState(() => _idType = _idType == t ? '' : t))),
              ],
            ),
          ),
          const SizedBox(height: 8),
        ],
      ),
    );
  }

  Widget _filterChip(String label, bool selected, VoidCallback onTap) {
    return Padding(
      padding: const EdgeInsets.only(right: 6),
      child: ChoiceChip(
        label: Text(label, style: TextStyle(color: selected ? Colors.white : MistralColors.muted, fontSize: 12)),
        selected: selected,
        selectedColor: MistralColors.steel950,
        backgroundColor: MistralColors.bgSoft,
        onSelected: (_) {
          onTap();
          _fetch();
        },
      ),
    );
  }
}

class _GuestKycSheet extends StatelessWidget {
  final Map<String, dynamic> guest;
  final Future<void> Function(int guestId, String side) onDownload;
  final Future<void> Function(int guestId) onVerify;
  final Future<void> Function(int guestId, String reason) onReject;
  const _GuestKycSheet({
    required this.guest,
    required this.onDownload,
    required this.onVerify,
    required this.onReject,
  });

  @override
  Widget build(BuildContext context) {
    final id = guest['id'];
    final hasFront = guest['id_proof_front_image'] != null && guest['id_proof_front_image'].toString().isNotEmpty;
    final hasBack = guest['id_proof_back_image'] != null && guest['id_proof_back_image'].toString().isNotEmpty;
    final bookingsRaw = guest['bookings'];
    final bookings = (bookingsRaw is List)
        ? bookingsRaw.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList()
        : <Map<String, dynamic>>[];

    return Padding(
      padding: const EdgeInsets.fromLTRB(20, 20, 20, 24),
      child: SingleChildScrollView(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Expanded(
                  child: Text(
                    guest['name']?.toString() ?? 'Guest',
                    style: const TextStyle(color: MistralColors.ink, fontSize: 20, fontWeight: FontWeight.bold),
                  ),
                ),
                IconButton(icon: const Icon(Icons.close, color: MistralColors.muted), onPressed: () => Navigator.pop(context)),
              ],
            ),
            const SizedBox(height: 4),
            Text('${guest['email'] ?? ''} • ${guest['mobile'] ?? ''}', style: const TextStyle(color: MistralColors.muted)),
            const SizedBox(height: 8),
            // Group 10 (K5): the vendor's verification decision. The
            // old sheet showed only document completeness — never
            // whether the vendor had verified or rejected the KYC.
            _kv('Verification', (guest['kyc_verification_status']?.toString() ?? 'pending').toUpperCase()),
            if ((guest['kyc_verification_status']?.toString() ?? '') == 'rejected' &&
                (guest['kyc_rejection_reason']?.toString().isNotEmpty == true))
              _kv('Reject reason', guest['kyc_rejection_reason'].toString()),
            const Divider(color: MistralColors.line, height: 24),
            _kv('ID Type', guest['id_proof_type']?.toString() ?? '—'),
            _kv('ID Number', guest['id_proof_number']?.toString() ?? '—'),
            _kv('Address', guest['address']?.toString() ?? '—'),
            const SizedBox(height: 12),
            const Text('Documents', style: TextStyle(color: MistralColors.ink, fontSize: 14, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            Row(
              children: [
                Expanded(
                  child: ElevatedButton.icon(
                    icon: const Icon(Icons.badge_outlined),
                    label: const Text('Front'),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: hasFront ? MistralColors.steel950 : MistralColors.muted,
                      foregroundColor: Colors.white,
                    ),
                    onPressed: hasFront && id is int ? () => onDownload(id, 'front') : null,
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: ElevatedButton.icon(
                    icon: const Icon(Icons.badge_outlined),
                    label: const Text('Back'),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: hasBack ? MistralColors.steel950 : MistralColors.muted,
                      foregroundColor: Colors.white,
                    ),
                    onPressed: hasBack && id is int ? () => onDownload(id, 'back') : null,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),
            // Group 10 (K5): the verify/reject actions that never
            // existed — without them every guest stayed 'pending'.
            if (id is int) ...[
              Row(
                children: [
                  Expanded(
                    child: ElevatedButton.icon(
                      icon: const Icon(Icons.verified),
                      label: const Text('Verify KYC'),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: MistralColors.greenDeep,
                        foregroundColor: Colors.white,
                      ),
                      onPressed: () => onVerify(id),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: ElevatedButton.icon(
                      icon: const Icon(Icons.cancel_outlined),
                      label: const Text('Reject'),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: MistralColors.redDark,
                        foregroundColor: Colors.white,
                      ),
                      onPressed: () => _askRejectReason(context, id),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 16),
            ],
            if (bookings.isNotEmpty) ...[
              const Text('Recent bookings', style: TextStyle(color: MistralColors.ink, fontSize: 14, fontWeight: FontWeight.bold)),
              const SizedBox(height: 6),
              ...bookings.take(5).map((b) => ListTile(
                    contentPadding: EdgeInsets.zero,
                    dense: true,
                    title: Text('#${b['booking_number'] ?? b['id']}', style: const TextStyle(color: MistralColors.ink)),
                    subtitle: Text(
                      '${b['check_in'] ?? ''} → ${b['check_out'] ?? ''}',
                      style: const TextStyle(color: MistralColors.muted),
                    ),
                    trailing: Text(
                      '${b['total_amount'] ?? 0}',
                      style: const TextStyle(color: MistralColors.green),
                    ),
                  )),
            ],
          ],
        ),
      ),
    );
  }

  /// Group 10 (K5): the reject reason prompt — a rejection without a
  /// reason tells the guest nothing.
  Future<void> _askRejectReason(BuildContext context, int guestId) async {
    final reasonCtrl = TextEditingController();
    final reason = await showDialog<String>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Reject KYC'),
        content: TextField(
          controller: reasonCtrl,
          autofocus: true,
          maxLines: 3,
          decoration: const InputDecoration(
            labelText: 'Reason for rejection *',
            hintText: 'e.g. ID photo is unreadable',
            border: OutlineInputBorder(),
          ),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
          ElevatedButton(
            onPressed: () => Navigator.pop(ctx, reasonCtrl.text.trim()),
            child: const Text('Reject'),
          ),
        ],
      ),
    );
    reasonCtrl.dispose();
    if (reason != null && reason.isNotEmpty) {
      await onReject(guestId, reason);
    }
  }

  Widget _kv(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),
      child: Row(
        children: [
          SizedBox(width: 110, child: Text(label, style: const TextStyle(color: MistralColors.muted))),
          Expanded(child: Text(value, style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.w500))),
        ],
      ),
    );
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
            const Text('Could not load KYC',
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
