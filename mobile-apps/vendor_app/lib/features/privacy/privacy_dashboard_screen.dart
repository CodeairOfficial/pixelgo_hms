import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:url_launcher/url_launcher.dart';

/// DPDP Privacy Transparency dashboard.
///
/// S3 audit fix: both buttons used to only show a snackbar and do
/// nothing. They now hit real backend endpoints:
///   Export My Data       → POST /api/owner/privacy/export-url mints a
///                           short-lived signed link; the system browser
///                           downloads the real JSON export file.
///   Request Data Erasure → POST /api/owner/privacy/erasure-request
///                           creates a real DpdpErasureRequest row + admin
///                           notification for the DPO.
class PrivacyDashboardScreen extends StatefulWidget {
  const PrivacyDashboardScreen({super.key});

  @override
  State<PrivacyDashboardScreen> createState() => _PrivacyDashboardScreenState();
}

class _PrivacyDashboardScreenState extends State<PrivacyDashboardScreen> {
  final ApiClient _api = ApiClient();
  bool _busy = false;

  Future<void> _exportData() async {
    setState(() => _busy = true);
    try {
      final res = await _api.post('/privacy/export-url', {});
      final url = (res is Map) ? res['url']?.toString() : null;
      if (url == null || url.isEmpty) {
        throw Exception('Export link missing in response');
      }
      final ok = await launchUrl(Uri.parse(url), mode: LaunchMode.externalApplication);
      if (!ok && mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Could not open export link')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Export failed: $e')));
      }
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  Future<void> _requestErasure() async {
    final reasonCtrl = TextEditingController();
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Request Data Erasure'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text(
              'This logs a DPDP Right to Erasure request with the Data Protection Officer, who will review it and contact you at your registered email.',
            ),
            const SizedBox(height: 12),
            TextField(
              controller: reasonCtrl,
              maxLines: 2,
              decoration: const InputDecoration(
                labelText: 'Reason (optional)',
                border: OutlineInputBorder(),
              ),
            ),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red),
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Submit Request'),
          ),
        ],
      ),
    );
    if (confirmed != true) return;

    setState(() => _busy = true);
    try {
      final res = await _api.post('/privacy/erasure-request', {
        if (reasonCtrl.text.trim().isNotEmpty) 'reason': reasonCtrl.text.trim(),
      });
      if (!mounted) return;
      final msg = (res is Map && res['message'] is String)
          ? res['message'] as String
          : 'Erasure request logged.';
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(msg)));
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Erasure request failed: $e')));
      }
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.surface,
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        title: const Text('DPDP Privacy Transparency', style: TextStyle(color: MistralColors.ink, fontSize: 16)),
      ),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Container(
            padding: const EdgeInsets.all(16),
            decoration: BoxDecoration(
              color: MistralColors.surface,
              borderRadius: BorderRadius.circular(16),
              border: Border.all(color: MistralColors.blue.withOpacity(0.3)),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: const [
                Text('🇮🇳 DPDP Act 2023 Rights Portal', style: TextStyle(color: MistralColors.blue, fontWeight: FontWeight.bold, fontSize: 14)),
                SizedBox(height: 6),
                Text(
                  'As per Government of India regulations, your personal data is encrypted and zero data is sold to third parties.',
                  style: TextStyle(color: MistralColors.muted, fontSize: 12, height: 1.4),
                ),
              ],
            ),
          ),
          const SizedBox(height: 16),
          _buildCard('👤 Data Captured', 'Name, Email, Mobile, SIM Fingerprint, POS Bookings'),
          const SizedBox(height: 12),
          _buildCard('🎯 Specified Purpose', 'Hotel Operations, Digital KYC, Invoice Sync, Fraud Guard'),
          const SizedBox(height: 12),
          _buildCard('🔒 Data Jurisdiction', 'India Cloud Infrastructure (DPDP Compliant)'),
          const SizedBox(height: 24),
          ElevatedButton.icon(
            style: ElevatedButton.styleFrom(
              backgroundColor: MistralColors.blue,
              padding: const EdgeInsets.symmetric(vertical: 14),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(30)),
            ),
            onPressed: _busy ? null : _exportData,
            icon: _busy
                ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                : const Icon(Icons.download, color: Colors.white, size: 18),
            label: const Text('Export My Data', style: TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold)),
          ),
          const SizedBox(height: 12),
          OutlinedButton.icon(
            style: OutlinedButton.styleFrom(
              side: const BorderSide(color: MistralColors.red),
              padding: const EdgeInsets.symmetric(vertical: 14),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(30)),
            ),
            onPressed: _busy ? null : _requestErasure,
            icon: const Icon(Icons.delete_forever, color: MistralColors.red, size: 18),
            label: const Text('Request Data Erasure', style: TextStyle(color: MistralColors.red, fontWeight: FontWeight.bold)),
          ),
        ],
      ),
    );
  }

  Widget _buildCard(String title, String subtitle) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: MistralColors.surface,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: MistralColors.line),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(title, style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold, fontSize: 13)),
          const SizedBox(height: 4),
          Text(subtitle, style: const TextStyle(color: MistralColors.muted, fontSize: 12)),
        ],
      ),
    );
  }
}
