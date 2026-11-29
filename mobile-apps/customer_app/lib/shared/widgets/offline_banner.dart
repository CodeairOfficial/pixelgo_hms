import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

/// A6: honest offline banner. Shown only when the screen is displaying
/// cached data because the network failed. It names the state plainly
/// ("You are offline — showing saved results") and never presents
/// cached data as live.
class OfflineBanner extends StatelessWidget {
  final DateTime? savedAt;

  const OfflineBanner({super.key, this.savedAt});

  @override
  Widget build(BuildContext context) {
    final when = savedAt != null
        ? 'Saved ${savedAt!.toLocal().toString().split('.').first}'
        : 'Saved earlier';
    return Semantics(
      label: 'You are offline. Showing saved results. $when.',
      child: Container(
        width: double.infinity,
        color: MistralColors.yellow,
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
        child: Row(
          children: [
            const Icon(Icons.wifi_off, color: Colors.white, size: 20),
            const SizedBox(width: 8),
            Expanded(
              child: Text(
                'You are offline — showing saved results ($when). Prices may have changed.',
                style: const TextStyle(color: MistralColors.ink, fontSize: 13),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
