import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import '../api/api_client.dart';
import '../theme/app_mistral_theme.dart';
import 'astryx_components.dart';

/// Policy Screen that dynamically fetches legal policies from the backend API,
/// parses HTML content into native widgets, and renders them in an elegant reader.
class PolicyScreen extends StatefulWidget {
  final String? initialSlug;

  const PolicyScreen({super.key, this.initialSlug});

  @override
  State<PolicyScreen> createState() => _PolicyScreenState();
}

class _PolicyScreenState extends State<PolicyScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  List<Map<String, dynamic>> _policies = [];
  int _selectedIndex = 0;
  String _searchQuery = '';
  final TextEditingController _searchCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetchPolicies();
  }

  @override
  void dispose() {
    _searchCtrl.dispose();
    super.dispose();
  }

  Future<void> _fetchPolicies() async {
    setState(() {
      _loading = true;
      _error = null;
    });

    try {
      // First attempt using ApiClient GET
      dynamic res;
      try {
        res = await _api.get('/policies');
      } catch (_) {
        // Fallback to direct HTTP call against base domain
        final url = Uri.parse('${ApiClient.baseDomain}/api/policies');
        final response = await http.get(url, headers: {'Accept': 'application/json'});
        if (response.statusCode == 200) {
          res = jsonDecode(response.body);
        }
      }

      List<Map<String, dynamic>> loaded = [];
      if (res is Map && res['data'] is Map && res['data']['policies'] is List) {
        final list = res['data']['policies'] as List;
        loaded = list.map((item) => Map<String, dynamic>.from(item as Map)).toList();
      }

      if (loaded.isEmpty) {
        // Safe offline default policies if network fails
        loaded = _getOfflineFallbackPolicies();
      }

      int initialIdx = 0;
      if (widget.initialSlug != null) {
        final matchIdx = loaded.indexWhere((p) => p['slug'] == widget.initialSlug);
        if (matchIdx != -1) initialIdx = matchIdx;
      }

      if (!mounted) return;
      setState(() {
        _policies = loaded;
        _selectedIndex = initialIdx;
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _policies = _getOfflineFallbackPolicies();
        _loading = false;
      });
    }
  }

  List<Map<String, dynamic>> _getOfflineFallbackPolicies() {
    return [
      {
        'slug': 'privacy-policy',
        'data_values': {
          'title': 'Privacy Policy',
          'details': '''
            <h4>1. What information do we collect?</h4>
            <p>We gather data when you register, book a stay, dine at our restaurants, or submit guest identification. Information includes your full name, email address, phone number, government photo ID details (Aadhaar, Passport, Driving License) required for mandatory hospitality police reporting under Indian Law.</p>
            <h4>2. How do we protect your information?</h4>
            <p>All sensitive payment credentials are encrypted and processed through certified RBI-authorized payment gateways (e.g. Razorpay). We never store CVVs, credit card numbers, or banking passwords on our local servers.</p>
            <h4>3. DPDP Act 2023 & Indian Law Compliance</h4>
            <p>In compliance with the Digital Personal Data Protection Act 2023 (DPDP), guests retain full rights to request data access, rectification, and account erasure subject to statutory hospitality record retention rules.</p>
            <h4>4. Third-Party Disclosures</h4>
            <p>We do not sell, rent, or lease personal guest data to any outside marketing agencies. Data is strictly shared with certified property operators, reservation systems, and statutory authorities when mandated by law.</p>
          ''',
        }
      },
      {
        'slug': 'terms-of-service',
        'data_values': {
          'title': 'Terms of Service',
          'details': '''
            <h4>1. Guest Booking & Check-In Agreement</h4>
            <p>By making a reservation through PixelGo HMS, guests agree to abide by property house rules, statutory check-in hours, and mandatory valid photo identity verification during check-in.</p>
            <h4>2. Payments & Taxes</h4>
            <p>Tariffs are subject to Indian Goods & Services Tax (GST SAC 9963). Invoices issued during stay reflect standard CGST and SGST rates based on applicable room tariff slabs.</p>
            <h4>3. Damages & Prohibited Conduct</h4>
            <p>Guests are liable for any physical damage caused to property premises, furnishings, or electronic assets during the stay.</p>
          ''',
        }
      },
      {
        'slug': 'refund-and-cancellation-policy',
        'data_values': {
          'title': 'Refund & Cancellation Policy',
          'details': '''
            <h4>1. Cancellation Windows</h4>
            <p>Cancellations made 72 hours prior to scheduled check-in time are eligible for a 100% refund. Cancellations between 24-72 hours prior to arrival may incur a one-night retention charge.</p>
            <h4>2. Same-Day Cancellations & No-Shows</h4>
            <p>Cancellations made within 24 hours of check-in time or guest no-shows are non-refundable.</p>
            <h4>3. Processing Timelines</h4>
            <p>Approved refunds are processed through the original payment mode within 5-7 business banking days.</p>
          ''',
        }
      },
    ];
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        title: const Text('Policies & Legal'),
        elevation: 0,
        backgroundColor: MistralColors.bg,
        foregroundColor: MistralColors.ink,
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh_rounded),
            onPressed: _fetchPolicies,
            tooltip: 'Refresh',
          ),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _error != null && _policies.isEmpty
              ? Center(
                  child: Padding(
                    padding: const EdgeInsets.all(24),
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        const Icon(Icons.error_outline_rounded, size: 48, color: MistralColors.red),
                        const SizedBox(height: 12),
                        Text(_error!, textAlign: TextAlign.center, style: MistralType.body),
                        const SizedBox(height: 16),
                        AstryxButton(label: 'Retry', isFullWidth: false, onPressed: _fetchPolicies),
                      ],
                    ),
                  ),
                )
              : Column(
                  children: [
                    // ── Policy Selector Horizontal Tabs ────────────────────
                    Container(
                      color: MistralColors.surface,
                      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
                      child: SingleChildScrollView(
                        scrollDirection: Axis.horizontal,
                        child: Row(
                          children: List.generate(_policies.length, (index) {
                            final p = _policies[index];
                            final title = p['data_values']?['title']?.toString() ?? p['slug'] ?? 'Policy';
                            final isSelected = _selectedIndex == index;

                            return Padding(
                              padding: const EdgeInsets.only(right: 8),
                              child: InkWell(
                                onTap: () {
                                  setState(() {
                                    _selectedIndex = index;
                                    _searchQuery = '';
                                    _searchCtrl.clear();
                                  });
                                },
                                borderRadius: BorderRadius.circular(20),
                                child: Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
                                  decoration: BoxDecoration(
                                    color: isSelected ? MistralColors.orange : MistralColors.bg,
                                    borderRadius: BorderRadius.circular(20),
                                    border: Border.all(
                                      color: isSelected ? MistralColors.orange : MistralColors.line,
                                    ),
                                  ),
                                  child: Text(
                                    title,
                                    style: TextStyle(
                                      fontFamily: 'packages/shared_core/Inter Tight',
                                      fontSize: 12.5,
                                      fontWeight: isSelected ? FontWeight.w700 : FontWeight.w500,
                                      color: isSelected ? Colors.white : MistralColors.ink,
                                    ),
                                  ),
                                ),
                              ),
                            );
                          }),
                        ),
                      ),
                    ),

                    // ── In-Policy Search Filter ─────────────────────────────
                    Container(
                      color: MistralColors.surface,
                      padding: const EdgeInsets.fromLTRB(16, 0, 16, 12),
                      child: TextField(
                        controller: _searchCtrl,
                        onChanged: (val) => setState(() => _searchQuery = val.trim().toLowerCase()),
                        decoration: InputDecoration(
                          hintText: 'Search within this policy...',
                          hintStyle: MistralType.caption.copyWith(fontSize: 13),
                          prefixIcon: const Icon(Icons.search_rounded, size: 20, color: MistralColors.muted),
                          suffixIcon: _searchQuery.isNotEmpty
                              ? IconButton(
                                  icon: const Icon(Icons.clear_rounded, size: 18),
                                  onPressed: () {
                                    setState(() {
                                      _searchQuery = '';
                                      _searchCtrl.clear();
                                    });
                                  },
                                )
                              : null,
                          isDense: true,
                          filled: true,
                          fillColor: MistralColors.bg,
                          contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                          border: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(10),
                            borderSide: const BorderSide(color: MistralColors.line),
                          ),
                          enabledBorder: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(10),
                            borderSide: const BorderSide(color: MistralColors.line),
                          ),
                          focusedBorder: OutlineInputBorder(
                            borderRadius: BorderRadius.circular(10),
                            borderSide: const BorderSide(color: MistralColors.orange, width: 1.5),
                          ),
                        ),
                      ),
                    ),
                    const Divider(height: 1, color: MistralColors.line),

                    // ── Content Reader ─────────────────────────────────────
                    Expanded(
                      child: _buildPolicyContent(),
                    ),
                  ],
                ),
    );
  }

  Widget _buildPolicyContent() {
    if (_policies.isEmpty || _selectedIndex >= _policies.length) {
      return const Center(child: Text('No policy content available.'));
    }

    final policy = _policies[_selectedIndex];
    final title = policy['data_values']?['title']?.toString() ?? 'Legal Policy';
    final rawHtml = policy['data_values']?['details']?.toString() ?? '';

    final sections = _parseHtmlToSections(rawHtml);
    final filteredSections = _searchQuery.isEmpty
        ? sections
        : sections.where((sec) {
            final t = sec.title.toLowerCase();
            final b = sec.body.toLowerCase();
            return t.contains(_searchQuery) || b.contains(_searchQuery);
          }).toList();

    return SingleChildScrollView(
      padding: const EdgeInsets.all(20),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          // Header Card
          Container(
            padding: const EdgeInsets.all(18),
            decoration: BoxDecoration(
              color: MistralColors.surface,
              borderRadius: BorderRadius.circular(16),
              border: Border.all(color: MistralColors.line),
            ),
            child: Row(
              children: [
                Container(
                  width: 44,
                  height: 44,
                  decoration: BoxDecoration(
                    color: MistralColors.orange.withValues(alpha: 0.12),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: const Center(
                    child: Icon(Icons.verified_user_rounded, color: MistralColors.orange, size: 24),
                  ),
                ),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        title,
                        style: const TextStyle(
                          fontFamily: 'packages/shared_core/Inter Tight',
                          fontSize: 18,
                          fontWeight: FontWeight.w800,
                          color: MistralColors.ink,
                        ),
                      ),
                      const SizedBox(height: 2),
                      const Text(
                        'Verified & Statutory Compliance · PixelGo HMS',
                        style: TextStyle(
                          fontFamily: 'packages/shared_core/Inter',
                          fontSize: 11.5,
                          color: MistralColors.muted,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 18),

          if (filteredSections.isEmpty)
            Container(
              padding: const EdgeInsets.all(32),
              alignment: Alignment.center,
              child: Text(
                'No clauses match "$_searchQuery"',
                style: MistralType.body.copyWith(color: MistralColors.muted),
              ),
            )
          else
            ...filteredSections.map((sec) => _buildSectionWidget(sec)),

          const SizedBox(height: 24),
          Center(
            child: Text(
              'Questions regarding our legal policies? Contact support@pixelgo.live',
              style: MistralType.caption.copyWith(fontSize: 11),
              textAlign: TextAlign.center,
            ),
          ),
          const SizedBox(height: 16),
        ],
      ),
    );
  }

  Widget _buildSectionWidget(_PolicySection sec) {
    return Container(
      margin: const EdgeInsets.only(bottom: 14),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: MistralColors.surface,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: MistralColors.line.withValues(alpha: 0.8)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          if (sec.title.isNotEmpty) ...[
            Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Container(
                  width: 4,
                  height: 18,
                  margin: const EdgeInsets.only(top: 2, right: 10),
                  decoration: BoxDecoration(
                    color: MistralColors.orange,
                    borderRadius: BorderRadius.circular(2),
                  ),
                ),
                Expanded(
                  child: Text(
                    sec.title,
                    style: const TextStyle(
                      fontFamily: 'packages/shared_core/Inter Tight',
                      fontSize: 15,
                      fontWeight: FontWeight.w700,
                      color: MistralColors.ink,
                      height: 1.3,
                    ),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 10),
          ],
          Text(
            sec.body,
            style: const TextStyle(
              fontFamily: 'packages/shared_core/Inter',
              fontSize: 13.5,
              height: 1.55,
              color: Color(0xFF334155),
            ),
          ),
        ],
      ),
    );
  }

  List<_PolicySection> _parseHtmlToSections(String html) {
    if (html.isEmpty) return [];

    // Clean entities
    String text = html
        .replaceAll('&nbsp;', ' ')
        .replaceAll('&amp;', '&')
        .replaceAll('&quot;', '"')
        .replaceAll('&#039;', "'")
        .replaceAll('&lt;', '<')
        .replaceAll('&gt;', '>')
        .replaceAll(RegExp(r'\s+'), ' ');

    final List<_PolicySection> result = [];

    // Extract by <h4> or <h3> headings
    final headingRegex = RegExp(r'<h[1-5][^>]*>(.*?)</h[1-5]>', caseSensitive: false);
    final matches = headingRegex.allMatches(text).toList();

    if (matches.isEmpty) {
      // Split by paragraphs
      final pRegex = RegExp(r'<p[^>]*>(.*?)</p>', caseSensitive: false);
      final pMatches = pRegex.allMatches(text);
      int count = 1;
      for (final pm in pMatches) {
        final cleanP = _stripHtml(pm.group(1) ?? '').trim();
        if (cleanP.isNotEmpty) {
          result.add(_PolicySection(title: 'Clause $count', body: cleanP));
          count++;
        }
      }

      if (result.isEmpty) {
        final plain = _stripHtml(text).trim();
        if (plain.isNotEmpty) {
          result.add(_PolicySection(title: 'General Terms', body: plain));
        }
      }
      return result;
    }

    for (int i = 0; i < matches.length; i++) {
      final heading = _stripHtml(matches[i].group(1) ?? '').trim();
      final startIndex = matches[i].end;
      final endIndex = (i + 1 < matches.length) ? matches[i + 1].start : text.length;

      final bodySegment = text.substring(startIndex, endIndex);
      final cleanBody = _stripHtml(bodySegment).trim();

      if (heading.isNotEmpty || cleanBody.isNotEmpty) {
        result.add(_PolicySection(
          title: heading,
          body: cleanBody.isNotEmpty ? cleanBody : 'No additional terms specified.',
        ));
      }
    }

    return result;
  }

  String _stripHtml(String html) {
    return html
        .replaceAll(RegExp(r'<br\s*/?>', caseSensitive: false), '\n')
        .replaceAll(RegExp(r'</li>', caseSensitive: false), '\n')
        .replaceAll(RegExp(r'</p>', caseSensitive: false), '\n\n')
        .replaceAll(RegExp(r'<li>', caseSensitive: false), '• ')
        .replaceAll(RegExp(r'<[^>]*>'), '')
        .trim();
  }
}

class _PolicySection {
  final String title;
  final String body;

  _PolicySection({required this.title, required this.body});
}
