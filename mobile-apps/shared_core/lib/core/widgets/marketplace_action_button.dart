import 'package:flutter/material.dart';
import '../utils/marketplace_accessibility.dart';

/// A6: the marketplace action button. Guarantees a minimum 48dp tap
/// target and a screen-reader label on every action, so no marketplace
/// CTA can ship smaller or unlabeled.
class MarketplaceActionButton extends StatelessWidget {
  final String label;
  final VoidCallback? onPressed;
  final String? semanticLabel;
  final bool isPrimary;
  final Widget? icon;

  const MarketplaceActionButton({
    super.key,
    required this.label,
    required this.onPressed,
    this.semanticLabel,
    this.isPrimary = true,
    this.icon,
  });

  @override
  Widget build(BuildContext context) {
    final child = Row(
      mainAxisSize: MainAxisSize.min,
      mainAxisAlignment: MainAxisAlignment.center,
      children: [
        if (icon != null) ...[icon!, const SizedBox(width: 8)],
        Flexible(
          child: Text(
            label,
            style: TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.bold,
              color: isPrimary ? Colors.white : MarketplaceAccessibility.ink,
            ),
            overflow: TextOverflow.ellipsis,
          ),
        ),
      ],
    );

    final button = SizedBox(
      width: double.infinity,
      height: MarketplaceAccessibility.minTapTarget,
      child: isPrimary
          ? ElevatedButton(
              onPressed: onPressed,
              style: ElevatedButton.styleFrom(
                backgroundColor: MarketplaceAccessibility.mistralOrange,
                foregroundColor: Colors.white,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
              ),
              child: child,
            )
          : OutlinedButton(
              onPressed: onPressed,
              style: OutlinedButton.styleFrom(
                foregroundColor: MarketplaceAccessibility.ink,
                side: const BorderSide(color: MarketplaceAccessibility.ink),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
              ),
              child: child,
            ),
    );

    return Semantics(
      button: true,
      label: semanticLabel ?? label,
      child: button,
    );
  }
}
