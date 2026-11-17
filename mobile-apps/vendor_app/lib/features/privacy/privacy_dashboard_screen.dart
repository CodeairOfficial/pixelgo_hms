import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

class PrivacyDashboardScreen extends StatelessWidget {
  const PrivacyDashboardScreen({Key? key}) : super(key: key);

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
            onPressed: () {
              ScaffoldMessenger.of(context).showSnackBar(
                const SnackBar(content: Text('Exporting DPDP My Data JSON package...')),
              );
            },
            icon: const Icon(Icons.download, color: Colors.white, size: 18),
            label: const Text('Export My Data (JSON)', style: TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold)),
          ),
          const SizedBox(height: 12),
          OutlinedButton.icon(
            style: OutlinedButton.styleFrom(
              side: const BorderSide(color: MistralColors.red),
              padding: const EdgeInsets.symmetric(vertical: 14),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(30)),
            ),
            onPressed: () {
              ScaffoldMessenger.of(context).showSnackBar(
                const SnackBar(content: Text('DPDP Right to Erasure request logged with DPO (dpo@pixelgo.live).')),
              );
            },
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
