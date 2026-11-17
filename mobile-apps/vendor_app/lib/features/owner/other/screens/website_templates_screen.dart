import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/config/app_config.dart';
import 'package:url_launcher/url_launcher.dart';

/// Vendor website theme/template picker — /theme.
class WebsiteTemplatesScreen extends StatefulWidget {
  const WebsiteTemplatesScreen({super.key});
  @override
  State<WebsiteTemplatesScreen> createState() => _WebsiteTemplatesScreenState();
}

class _WebsiteTemplatesScreenState extends State<WebsiteTemplatesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _templates = [];
  int? _appliedId;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final res = await _api.get('/theme');
      if (!mounted) return;
      final raw = res['templates'];
      List<dynamic> list;
      if (raw is Map && raw['data'] is List) {
        list = List<dynamic>.from(raw['data']);
      } else if (raw is List) {
        list = raw;
      } else {
        list = [];
      }
      setState(() {
        _templates = list;
        _appliedId = res['appliedId'] is int
            ? res['appliedId'] as int
            : int.tryParse(res['appliedId']?.toString() ?? '');
        _loading = false;
      });
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _apply(int id) async {
    try {
      await _api.post('/theme/apply/$id', {});
      _load();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Theme applied'), backgroundColor: MistralColors.green),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Apply failed: $e')));
      }
    }
  }

  /// Group 10 (S9/FA-520): the preview endpoint existed but nothing
  /// called it — the cards showed a generic web icon instead of the
  /// real template. Preview fetches the template (thumbnail +
  /// preview_url) and shows it in a dialog with an open-live-preview
  /// action.
  Future<void> _preview(int id) async {
    try {
      final res = await _api.get('/theme/preview/$id');
      if (!mounted) return;
      final t = (res is Map && res['template'] is Map)
          ? Map<String, dynamic>.from(res['template'])
          : <String, dynamic>{};
      final thumb = t['thumbnail_url']?.toString() ?? '';
      final previewUrl = t['preview_url']?.toString() ?? '';
      final thumbUrl = thumb.isEmpty
          ? null
          : (thumb.startsWith('http') ? thumb : '${AppConfig.baseDomain}/$thumb');
      showDialog(
        context: context,
        builder: (ctx) => AlertDialog(
          title: Text(t['name']?.toString() ?? 'Template preview'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                if (thumbUrl != null)
                  ClipRRect(
                    borderRadius: BorderRadius.circular(8),
                    child: Image.network(
                      thumbUrl,
                      fit: BoxFit.cover,
                      errorBuilder: (_, __, ___) => const Icon(Icons.web, size: 48, color: MistralColors.muted),
                    ),
                  ),
                if ((t['category']?.toString().isNotEmpty == true)) ...[
                  const SizedBox(height: 8),
                  Text('Category: ${t['category']}'),
                ],
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Close')),
            if (previewUrl.isNotEmpty)
              ElevatedButton.icon(
                icon: const Icon(Icons.open_in_new, size: 16),
                label: const Text('Open live preview'),
                onPressed: () async {
                  await launchUrl(Uri.parse(previewUrl), mode: LaunchMode.externalApplication);
                },
              ),
          ],
        ),
      );
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Preview failed: $e')));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());
    final isNarrow = MediaQuery.of(context).size.width < 480;
    final crossAxis = isNarrow ? 1 : 2;
    return Scaffold(
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(children: [
              const Expanded(child: Text('Website Themes', style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold), overflow: TextOverflow.ellipsis)),
              IconButton(icon: const Icon(Icons.refresh), onPressed: _load),
            ]),
            const SizedBox(height: 8),
            Expanded(
              child: _templates.isEmpty
                  ? const Center(child: Text('No templates available.'))
                  : GridView.builder(
                      itemCount: _templates.length,
                      gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
                        crossAxisCount: crossAxis,
                        mainAxisSpacing: 12,
                        crossAxisSpacing: 12,
                        childAspectRatio: 1.4,
                      ),
                      itemBuilder: (context, i) {
                        final t = _templates[i];
                        final id = t['id'] is int ? t['id'] as int : int.tryParse(t['id']?.toString() ?? '') ?? 0;
                        final applied = id == _appliedId;
                        return Card(
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(12),
                            side: BorderSide(color: applied ? MistralColors.steel950 : Colors.transparent, width: 2),
                          ),
                          child: Padding(
                            padding: const EdgeInsets.all(12),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Expanded(
                                  // Group 10 (S9): the real thumbnail
                                  // from the template row (relative path
                                  // under the app's base domain), with
                                  // the generic icon only as a fallback.
                                  child: ClipRRect(
                                    borderRadius: BorderRadius.circular(8),
                                    child: Builder(
                                      builder: (_) {
                                        final thumb = t['thumbnail_url']?.toString() ?? '';
                                        final thumbUrl = thumb.isEmpty
                                            ? null
                                            : (thumb.startsWith('http')
                                                ? thumb
                                                : '${AppConfig.baseDomain}/$thumb');
                                        if (thumbUrl == null) {
                                          return Container(
                                            width: double.infinity,
                                            color: MistralColors.steel950.withValues(alpha: 0.08),
                                            child: Center(
                                              child: Icon(
                                                Icons.web,
                                                size: 48,
                                                color: applied ? MistralColors.steel950 : MistralColors.muted,
                                              ),
                                            ),
                                          );
                                        }
                                        return Image.network(
                                          thumbUrl,
                                          width: double.infinity,
                                          fit: BoxFit.cover,
                                          errorBuilder: (_, __, ___) => Container(
                                            color: MistralColors.steel950.withValues(alpha: 0.08),
                                            child: Center(
                                              child: Icon(
                                                Icons.web,
                                                size: 48,
                                                color: applied ? MistralColors.steel950 : MistralColors.muted,
                                              ),
                                            ),
                                          ),
                                        );
                                      },
                                    ),
                                  ),
                                ),
                                const SizedBox(height: 8),
                                Row(
                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                  children: [
                                    Expanded(
                                      child: Text(
                                        t['name']?.toString() ?? '—',
                                        style: const TextStyle(fontWeight: FontWeight.bold),
                                        overflow: TextOverflow.ellipsis,
                                      ),
                                    ),
                                    TextButton(
                                      onPressed: () => _preview(id),
                                      child: const Text('Preview'),
                                    ),
                                    if (applied)
                                      const Chip(
                                        label: Text('Applied', style: TextStyle(color: MistralColors.ink, fontSize: 10)),
                                        backgroundColor: MistralColors.green,
                                        padding: EdgeInsets.zero,
                                        materialTapTargetSize: MaterialTapTargetSize.shrinkWrap,
                                      )
                                    else
                                      TextButton(
                                        onPressed: () => _apply(id),
                                        child: const Text('Apply'),
                                      ),
                                  ],
                                ),
                              ],
                            ),
                          ),
                        );
                      },
                    ),
            ),
          ],
        ),
      ),
    );
  }
}
