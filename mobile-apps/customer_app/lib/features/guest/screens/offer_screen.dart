import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:flutter/services.dart';
import 'package:go_router/go_router.dart';
import '../providers/discovery_provider.dart';
import 'package:shared_core/core/utils/marketplace_accessibility.dart';
import 'package:shared_core/core/widgets/marketplace_action_button.dart';

/// A6: offer deep-link landing (pixelgo://offer/<code>).
/// Shows the coupon code and sends the guest to search; the code is
/// applied at checkout through the coupon apply endpoint.
class OfferScreen extends StatelessWidget {
  final String code;

  const OfferScreen({super.key, required this.code});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Offer'),
        backgroundColor: MarketplaceAccessibility.ink,
        foregroundColor: Colors.white,
      ),
      body: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            const Icon(Icons.local_offer,
                color: MarketplaceAccessibility.mistralOrange, size: 56),
            const SizedBox(height: 16),
            Text(
              'Offer code: $code',
              textAlign: TextAlign.center,
              style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            const Text(
              'Saved for checkout — it will be prefilled on the booking screen.',
              textAlign: TextAlign.center,
              style: TextStyle(color: MistralColors.muted),
            ),
            const SizedBox(height: 24),
            Semantics(
              button: true,
              label: 'Copy offer code $code',
              child: OutlinedButton.icon(
                onPressed: () async {
                  await Clipboard.setData(ClipboardData(text: code));
                  if (context.mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(
                      const SnackBar(content: Text('Offer code copied')),
                    );
                  }
                },
                icon: const Icon(Icons.copy),
                label: const Text('Copy code'),
                style: OutlinedButton.styleFrom(
                  minimumSize: const Size.fromHeight(
                      MarketplaceAccessibility.minTapTarget),
                ),
              ),
            ),
            const SizedBox(height: 12),
            MarketplaceActionButton(
              label: 'Find a stay',
              semanticLabel: 'Find a stay to use this offer',
              onPressed: () async {
                // S4-18: save the code so checkout can prefill it.
                await context.read<DiscoveryProvider>().saveOfferCode(code);
                if (context.mounted) context.go('/guest/search');
              },
            ),
          ],
        ),
      ),
    );
  }
}
