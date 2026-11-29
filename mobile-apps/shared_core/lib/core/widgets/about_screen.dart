import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:url_launcher/url_launcher.dart';
import '../theme/app_mistral_theme.dart';
import 'astryx_components.dart';

/// About Page showcasing PixelGo HMS and official CodeAir Software Solutions credits & branding.
class AboutScreen extends StatelessWidget {
  const AboutScreen({super.key});

  static const String websiteUrl = 'https://codeair.tech';
  static const String facebookUrl = 'https://facebook.com/codeairofficial';
  static const String instagramUrl = 'https://instagram.com/codeairofficial';
  static const String linkedinUrl = 'https://linkedin.com/company/codeairofficial';
  static const String appVersion = '5.2.0 (Build 2026.11)';

  Future<void> _launch(BuildContext context, String urlString) async {
    final uri = Uri.parse(urlString);
    try {
      final launched = await launchUrl(uri, mode: LaunchMode.externalApplication);
      if (!launched && context.mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Could not open $urlString')),
        );
      }
    } catch (_) {
      if (context.mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Could not open $urlString')),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        title: const Text('About & Credits'),
        elevation: 0,
        backgroundColor: MistralColors.bg,
        foregroundColor: MistralColors.ink,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            // ── Hero Brand Emblem ───────────────────────────────────────────
            Container(
              padding: const EdgeInsets.symmetric(vertical: 28, horizontal: 20),
              decoration: BoxDecoration(
                gradient: const LinearGradient(
                  colors: [Color(0xFF0F172A), Color(0xFF1E293B)],
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                ),
                borderRadius: BorderRadius.circular(20),
                boxShadow: [
                  BoxShadow(
                    color: const Color(0xFF0F172A).withValues(alpha: 0.25),
                    blurRadius: 16,
                    offset: const Offset(0, 6),
                  ),
                ],
              ),
              child: Column(
                children: [
                  Container(
                    width: 76,
                    height: 76,
                    decoration: BoxDecoration(
                      gradient: const LinearGradient(
                        colors: [MistralColors.orange, Color(0xFFEA580C)],
                      ),
                      borderRadius: BorderRadius.circular(20),
                      boxShadow: [
                        BoxShadow(
                          color: MistralColors.orange.withValues(alpha: 0.4),
                          blurRadius: 20,
                          offset: const Offset(0, 8),
                        ),
                      ],
                    ),
                    child: const Center(
                      child: Icon(
                        Icons.apartment_rounded,
                        size: 42,
                        color: Colors.white,
                      ),
                    ),
                  ),
                  const SizedBox(height: 16),
                  const Text(
                    'PixelGo HMS',
                    style: TextStyle(
                      fontFamily: 'packages/shared_core/Inter Tight',
                      fontSize: 26,
                      fontWeight: FontWeight.w800,
                      color: Colors.white,
                      letterSpacing: -0.5,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    'Intelligent Hospitality Management Suite',
                    style: TextStyle(
                      fontFamily: 'packages/shared_core/Inter',
                      fontSize: 13,
                      fontWeight: FontWeight.w500,
                      color: Colors.white.withValues(alpha: 0.75),
                    ),
                  ),
                  const SizedBox(height: 12),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
                    decoration: BoxDecoration(
                      color: Colors.white.withValues(alpha: 0.12),
                      borderRadius: BorderRadius.circular(20),
                      border: Border.all(color: Colors.white.withValues(alpha: 0.15)),
                    ),
                    child: const Text(
                      'v$appVersion',
                      style: TextStyle(
                        fontFamily: 'packages/shared_core/Space Mono',
                        fontSize: 11,
                        fontWeight: FontWeight.w700,
                        color: Colors.white,
                      ),
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 24),

            // ── Engineering Credits: CodeAir Software Solutions ─────────────
            const AstryxSectionHeader(
              title: 'DEVELOPED & POWERED BY',
              padding: EdgeInsets.only(bottom: 8, left: 4),
            ),
            AstryxCard(
              padding: const EdgeInsets.all(20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Container(
                        width: 48,
                        height: 48,
                        decoration: BoxDecoration(
                          color: const Color(0xFF2563EB).withValues(alpha: 0.12),
                          borderRadius: BorderRadius.circular(12),
                        ),
                        child: const Center(
                          child: Icon(
                            Icons.code_rounded,
                            color: Color(0xFF2563EB),
                            size: 28,
                          ),
                        ),
                      ),
                      const SizedBox(width: 14),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              'CodeAir Software Solutions',
                              style: TextStyle(
                                fontFamily: 'packages/shared_core/Inter Tight',
                                fontSize: 16,
                                fontWeight: FontWeight.w800,
                                color: MistralColors.ink,
                              ),
                            ),
                            const SizedBox(height: 2),
                            Text(
                              'Enterprise Engineering & Cloud Architectures',
                              style: MistralType.caption.copyWith(fontSize: 12),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 14),
                  const Text(
                    'CodeAir Software Solutions builds high-performance enterprise systems, modern mobile applications, and full-stack cloud platforms powering modern industries across India and globally.',
                    style: TextStyle(
                      fontFamily: 'packages/shared_core/Inter',
                      fontSize: 13,
                      height: 1.45,
                      color: MistralColors.muted,
                    ),
                  ),
                  const SizedBox(height: 16),
                  // Website Button
                  InkWell(
                    onTap: () => _launch(context, websiteUrl),
                    borderRadius: BorderRadius.circular(12),
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                      decoration: BoxDecoration(
                        color: const Color(0xFF2563EB).withValues(alpha: 0.08),
                        border: Border.all(color: const Color(0xFF2563EB).withValues(alpha: 0.25)),
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Row(
                        children: [
                          const Icon(Icons.language_rounded, color: Color(0xFF2563EB), size: 20),
                          const SizedBox(width: 10),
                          const Expanded(
                            child: Text(
                              'https://codeair.tech',
                              style: TextStyle(
                                fontFamily: 'packages/shared_core/Space Mono',
                                fontSize: 13,
                                fontWeight: FontWeight.w700,
                                color: Color(0xFF2563EB),
                              ),
                            ),
                          ),
                          const Icon(Icons.arrow_outward_rounded, color: Color(0xFF2563EB), size: 18),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 24),

            // ── Connect & Social Channels ───────────────────────────────────
            const AstryxSectionHeader(
              title: 'CONNECT ON SOCIAL',
              padding: EdgeInsets.only(bottom: 8, left: 4),
            ),
            AstryxCard(
              padding: EdgeInsets.zero,
              child: Column(
                children: [
                  AstryxRowItem(
                    leading: _socialIcon(Icons.business_center_rounded, const Color(0xFF0A66C2)),
                    title: 'LinkedIn',
                    subtitle: 'codeairofficial',
                    onTap: () => _launch(context, linkedinUrl),
                  ),
                  AstryxRowItem(
                    leading: _socialIcon(Icons.camera_alt_rounded, const Color(0xFFE1306C)),
                    title: 'Instagram',
                    subtitle: '@codeairofficial',
                    onTap: () => _launch(context, instagramUrl),
                  ),
                  AstryxRowItem(
                    leading: _socialIcon(Icons.facebook_rounded, const Color(0xFF1877F2)),
                    title: 'Facebook',
                    subtitle: 'codeairofficial',
                    showDivider: false,
                    onTap: () => _launch(context, facebookUrl),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 24),

            // ── Legal & Compliance ──────────────────────────────────────────
            const AstryxSectionHeader(
              title: 'LEGAL & COMPLIANCE',
              padding: EdgeInsets.only(bottom: 8, left: 4),
            ),
            AstryxCard(
              padding: EdgeInsets.zero,
              child: Column(
                children: [
                  AstryxRowItem(
                    leading: _socialIcon(Icons.shield_outlined, MistralColors.green),
                    title: 'Privacy Policy',
                    subtitle: 'DPDP Act 2023 & Indian Data Protection Compliance',
                    onTap: () => context.push('/policies?slug=privacy-policy'),
                  ),
                  AstryxRowItem(
                    leading: _socialIcon(Icons.gavel_rounded, MistralColors.blue),
                    title: 'Terms of Service',
                    subtitle: 'User agreements, rights & guest guidelines',
                    onTap: () => context.push('/policies?slug=terms-of-service'),
                  ),
                  AstryxRowItem(
                    leading: _socialIcon(Icons.receipt_long_rounded, MistralColors.orange),
                    title: 'Refund & Cancellation Policy',
                    subtitle: 'Booking amendments & refund terms',
                    showDivider: false,
                    onTap: () => context.push('/policies?slug=refund-and-cancellation-policy'),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 28),

            // ── Footer Copyright ───────────────────────────────────────────
            Center(
              child: Column(
                children: [
                  Text(
                    '© ${DateTime.now().year} CodeAir Software Solutions. All rights reserved.',
                    style: MistralType.caption.copyWith(fontSize: 11),
                    textAlign: TextAlign.center,
                  ),
                  const SizedBox(height: 4),
                  Text(
                    'Crafted with precision for Indian hospitality.',
                    style: MistralType.caption.copyWith(fontSize: 10, color: MistralColors.muted),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 20),
          ],
        ),
      ),
    );
  }

  Widget _socialIcon(IconData icon, Color color) {
    return Container(
      width: 36,
      height: 36,
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.12),
        borderRadius: BorderRadius.circular(8),
      ),
      child: Center(
        child: Icon(icon, size: 20, color: color),
      ),
    );
  }
}
