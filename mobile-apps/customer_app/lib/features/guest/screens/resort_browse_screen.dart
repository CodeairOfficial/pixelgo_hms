import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Discovery list for guest resort browsing. Previously the `/guest/resorts`
/// route opened `ResortPackagesScreen(ownerId: 0)` — which is hardcoded and
/// effectively shows nothing. This screen calls `GET /api/resorts` and lists
/// every vendor whose business modes include "resort", then routes to
/// `/guest/resorts/:ownerId` on tap.
class ResortBrowseScreen extends StatefulWidget {
  const ResortBrowseScreen({super.key});

  @override
  State<ResortBrowseScreen> createState() => _ResortBrowseScreenState();
}

class _ResortBrowseScreenState extends State<ResortBrowseScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  List<dynamic> _resorts = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final res = await _api.get('/resorts');
      if (!mounted) return;
      setState(() {
        _resorts = res['resorts'] is List ? List<dynamic>.from(res['resorts']) : [];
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

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Resorts'),
        backgroundColor: MistralColors.mint,
        foregroundColor: Colors.white,
      ),
      body: RefreshIndicator(
        onRefresh: _fetch,
        child: _loading
            ? const Center(child: CircularProgressIndicator())
            : _error != null
                ? Center(
                    child: Padding(
                      padding: const EdgeInsets.all(24),
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          const Icon(Icons.error_outline, size: 48, color: MistralColors.red),
                          const SizedBox(height: 12),
                          Text('Failed to load resorts: $_error', textAlign: TextAlign.center),
                          const SizedBox(height: 12),
                          ElevatedButton.icon(
                            icon: const Icon(Icons.refresh),
                            label: const Text('Retry'),
                            onPressed: _fetch,
                          ),
                        ],
                      ),
                    ),
                  )
                : _resorts.isEmpty
                    ? ListView(
                        physics: const AlwaysScrollableScrollPhysics(),
                        padding: const EdgeInsets.all(24),
                        children: const [
                          SizedBox(height: 80),
                          Icon(Icons.pool, size: 64, color: MistralColors.muted),
                          SizedBox(height: 12),
                          Center(child: Text('No resorts listed yet.')),
                        ],
                      )
                    : ListView.builder(
                        physics: const AlwaysScrollableScrollPhysics(),
                        padding: const EdgeInsets.all(12),
                        itemCount: _resorts.length,
                        itemBuilder: (context, i) {
                          final r = Map<String, dynamic>.from(_resorts[i] as Map);
                          final id = r['id'] is int
                              ? r['id'] as int
                              : int.tryParse(r['id']?.toString() ?? '') ?? 0;
                          final name = (r['firstname']?.toString() ?? '') +
                              (r['lastname'] != null ? ' ${r['lastname']}' : '');
                          final displayName = name.trim().isNotEmpty
                              ? name.trim()
                              : (r['username']?.toString() ?? 'Resort');
                          final email = r['email']?.toString();
                          final mobile = r['mobile']?.toString();
                          return Card(
                            elevation: 2,
                            margin: const EdgeInsets.symmetric(vertical: 8),
                            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                            child: InkWell(
                              borderRadius: BorderRadius.circular(12),
                              onTap: id > 0
                                  ? () => context.push(
                                      '/guest/resorts/$id?name=${Uri.encodeComponent(displayName)}')
                                  : null,
                              child: Padding(
                                padding: const EdgeInsets.all(16),
                                child: Row(
                                  children: [
                                    CircleAvatar(
                                      radius: 28,
                                      backgroundColor: MistralColors.mint,
                                      child: Icon(Icons.pool, color: MistralColors.green, size: 28),
                                    ),
                                    const SizedBox(width: 16),
                                    Expanded(
                                      child: Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          Text(displayName,
                                              style: const TextStyle(
                                                  fontSize: 16, fontWeight: FontWeight.bold)),
                                          if (email != null && email.isNotEmpty)
                                            Padding(
                                              padding: const EdgeInsets.only(top: 4),
                                              child: Text(email,
                                                  style: TextStyle(
                                                      color: MistralColors.ink2, fontSize: 12)),
                                            ),
                                          if (mobile != null && mobile.isNotEmpty)
                                            Padding(
                                              padding: const EdgeInsets.only(top: 2),
                                              child: Text(mobile,
                                                  style: TextStyle(
                                                      color: MistralColors.ink2, fontSize: 12)),
                                            ),
                                        ],
                                      ),
                                    ),
                                    const Icon(Icons.chevron_right, color: MistralColors.muted),
                                  ],
                                ),
                              ),
                            ),
                          );
                        },
                      ),
      ),
    );
  }
}
