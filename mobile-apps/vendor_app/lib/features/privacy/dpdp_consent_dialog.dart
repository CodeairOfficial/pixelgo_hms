import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

class DPDPConsentDialog extends StatefulWidget {
  const DPDPConsentDialog({Key? key}) : super(key: key);

  @override
  State<DPDPConsentDialog> createState() => _DPDPConsentDialogState();
}

class _DPDPConsentDialogState extends State<DPDPConsentDialog> {
  bool _analytics = true;
  bool _marketing = true;

  @override
  Widget build(BuildContext context) {
    return AlertDialog(
      backgroundColor: MistralColors.surface,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
      title: Row(
        children: const [
          Text('🇮🇳 ', style: TextStyle(fontSize: 22)),
          Expanded(
            child: Text(
              'DPDP Act 2023 India Notice',
              style: TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold),
            ),
          ),
        ],
      ),
      content: SingleChildScrollView(
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          mainAxisSize: MainAxisSize.min,
          children: [
            const Text(
              'Under India Digital Personal Data Protection Act 2023, PixelGo HMS processes device & user data solely for specified hospitality operations.',
              style: TextStyle(color: MistralColors.muted, fontSize: 12, height: 1.4),
            ),
            const SizedBox(height: 16),
            _buildRow('🔒 Essential Operations', 'Mandatory', true, null),
            const SizedBox(height: 10),
            _buildRow('📊 Analytics & Insights', null, _analytics, (val) => setState(() => _analytics = val!)),
            const SizedBox(height: 10),
            _buildRow('🔔 Stay & POS Notifications', null, _marketing, (val) => setState(() => _marketing = val!)),
          ],
        ),
      ),
      actions: [
        TextButton(
          onPressed: () => Navigator.pop(context, {'analytics': false, 'marketing': false}),
          child: const Text('Reject Optional', style: TextStyle(color: MistralColors.muted, fontSize: 12)),
        ),
        ElevatedButton(
          style: ElevatedButton.styleFrom(
            backgroundColor: MistralColors.blue,
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(30)),
          ),
          onPressed: () => Navigator.pop(context, {'analytics': _analytics, 'marketing': _marketing}),
          child: const Text('Accept & Proceed', style: TextStyle(color: MistralColors.ink, fontSize: 12, fontWeight: FontWeight.bold)),
        ),
      ],
    );
  }

  Widget _buildRow(String label, String? badge, bool value, ValueChanged<bool?>? onChanged) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(label, style: const TextStyle(color: MistralColors.ink, fontSize: 12)),
        if (badge != null)
          Text(badge, style: const TextStyle(color: MistralColors.green, fontSize: 11, fontWeight: FontWeight.bold))
        else
          Checkbox(
            value: value,
            activeColor: MistralColors.blue,
            onChanged: onChanged,
          )
      ],
    );
  }
}
