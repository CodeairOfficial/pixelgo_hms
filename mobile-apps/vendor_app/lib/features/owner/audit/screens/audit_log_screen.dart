import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

/// B4: audit log screen.
///
/// Backend endpoints:
///   GET /api/owner/audit-logs  (owner; check.permission:audit.view)
///   GET /api/staff/audit-logs  (staff holding audit.view)
///
/// ApiClient picks the base by role, so this screen works for both. Every
/// row shows the actor, the action, the outlet/scope and the time — the
/// three facts the B4 live run checks for a role change, a voided bill
/// and a scope switch.
class AuditLogScreen extends StatefulWidget {
  const AuditLogScreen({super.key});

  @override
  State<AuditLogScreen> createState() => _AuditLogScreenState();
}

class _AuditLogScreenState extends State<AuditLogScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _error;
  List<dynamic> _logs = [];
  String _actionFilter = '';

  static const List<(String, String)> _filters = [
    ('', 'All'),
    ('scope_switched', 'Scope switches'),
    ('pos_order_voided', 'Voids'),
    ('pos_order_drafted', 'Drafts'),
    ('role_created', 'Roles created'),
    ('role_updated', 'Roles updated'),
    ('role_deleted', 'Roles deleted'),
    ('login_as_started', 'Login-as started'),
    ('login_as_ended', 'Login-as ended'),
  ];

  @override
  void initState() {
    super.initState();
    _fetchLogs();
  }

  Future<void> _fetchLogs() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });
    try {
      final query = _actionFilter.isEmpty ? '' : '?action=$_actionFilter';
      final res = await _api.get('/audit-logs$query');
      if (!mounted) return;
      List<dynamic> logs = [];
      if (res is Map) {
        final data = res['logs'];
        if (data is Map && data['data'] is List) {
          logs = data['data'] as List<dynamic>;
        } else if (data is List) {
          logs = data;
        }
      }
      setState(() {
        _logs = logs;
        _isLoading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString();
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        backgroundColor: MistralColors.surface,
        elevation: 0,
        toolbarHeight: 52,
        title: const Text(
          'Audit Log',
          style: TextStyle(fontWeight: FontWeight.w700, color: MistralColors.ink),
        ),
        iconTheme: const IconThemeData(color: MistralColors.ink),
      ),
      body: Column(
        children: [
          SizedBox(
            height: 44,
            child: ListView.separated(
              scrollDirection: Axis.horizontal,
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
              separatorBuilder: (_, _) => const SizedBox(width: 8),
              itemCount: _filters.length,
              itemBuilder: (context, i) {
                final (value, label) = _filters[i];
                final selected = _actionFilter == value;
                return ChoiceChip(
                  label: Text(label),
                  selected: selected,
                  onSelected: (_) {
                    setState(() => _actionFilter = value);
                    _fetchLogs();
                  },
                );
              },
            ),
          ),
          Expanded(
            child: _isLoading
                ? const Center(child: CircularProgressIndicator())
                : _error != null
                    ? Center(child: Text(_error!, style: const TextStyle(color: MistralColors.muted)))
                    : _logs.isEmpty
                        ? const Center(child: Text('No audit entries yet', style: TextStyle(color: MistralColors.muted)))
                        : RefreshIndicator(
                            onRefresh: _fetchLogs,
                            child: ListView.separated(
                              padding: const EdgeInsets.all(12),
                              itemCount: _logs.length,
                              separatorBuilder: (_, _) => const SizedBox(height: 8),
                              itemBuilder: (context, i) {
                                final log = _logs[i] as Map<String, dynamic>;
                                return _AuditLogTile(log: log);
                              },
                            ),
                          ),
          ),
        ],
      ),
    );
  }
}

class _AuditLogTile extends StatelessWidget {
  final Map<String, dynamic> log;
  const _AuditLogTile({required this.log});

  @override
  Widget build(BuildContext context) {
    final action = log['action']?.toString() ?? '';
    final actor = log['actor_name']?.toString() ?? 'Unknown';
    final role = log['actor_role']?.toString() ?? '';
    final outlet = log['outlet_id']?.toString();
    final scopeMode = log['scope_mode']?.toString();
    final created = log['created_at']?.toString() ?? '';
    final impersonated = log['impersonated_by'] != null;

    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: MistralColors.surface,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: MistralColors.line),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Expanded(
                child: Text(
                  action,
                  style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 13, color: MistralColors.ink),
                ),
              ),
              Text(
                created.length >= 16 ? created.substring(0, 16) : created,
                style: const TextStyle(fontSize: 11, color: MistralColors.muted),
              ),
            ],
          ),
          const SizedBox(height: 4),
          Text(
            '$actor${role.isNotEmpty ? ' ($role)' : ''}${impersonated ? ' · login-as' : ''}',
            style: const TextStyle(fontSize: 12, color: MistralColors.ink),
          ),
          if (outlet != null || scopeMode != null)
            Text(
              [
                if (outlet != null) 'Outlet $outlet',
                if (scopeMode != null) 'Scope: $scopeMode',
              ].join(' · '),
              style: const TextStyle(fontSize: 11, color: MistralColors.muted),
            ),
        ],
      ),
    );
  }
}
