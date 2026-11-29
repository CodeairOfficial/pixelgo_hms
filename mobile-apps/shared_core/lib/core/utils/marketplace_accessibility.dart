import 'dart:math' as math;
import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

/// A6: accessibility helpers for the marketplace.
///
/// Contrast, checked by hand against WCAG 2.1 (normal text needs
/// 4.5:1, large text 3:1):
///   - ink #101013 on white: ~18.7:1 — passes for all text.
///   - Mistral orange #ff8204 on white: ~2.9:1 — FAILS for normal text.
///     Orange is used only for large/bold text, icons, fills, and
///     borders, never for body text on white. Orange text is allowed
///     on an ink background (~5.9:1, passes for large text and UI
///     components; body copy on ink still uses white).
///   - white on ink #101013: ~18.7:1 — passes for all text.
///
/// Tap targets: every marketplace action button is at least 48dp tall
/// (see MarketplaceActionButton) and every interactive row carries a
/// Semantics label.
class MarketplaceAccessibility {
  MarketplaceAccessibility._();

  static const Color ink = MistralColors.steel950;
  static const Color mistralOrange = MistralColors.orange;

  /// Relative luminance per WCAG 2.1.
  static double _luminance(Color color) {
    double channel(double v) {
      return v <= 0.03928 ? v / 12.92 : math.pow((v + 0.055) / 1.055, 2.4).toDouble();
    }

    return 0.2126 * channel(color.r) +
        0.7152 * channel(color.g) +
        0.0722 * channel(color.b);
  }

  /// WCAG contrast ratio between two colors (1.0 – 21.0).
  static double contrastRatio(Color a, Color b) {
    final la = _luminance(a);
    final lb = _luminance(b);
    final lighter = math.max(la, lb);
    final darker = math.min(la, lb);
    return (lighter + 0.05) / (darker + 0.05);
  }

  /// True when the foreground/background pair passes WCAG AA for the
  /// given text size. Orange on white fails here for normal text — by
  /// design; callers must not use it for body copy.
  static bool passesAa(Color foreground, Color background, {bool largeText = false}) {
    return contrastRatio(foreground, background) >= (largeText ? 3.0 : 4.5);
  }

  /// Minimum tap-target size for marketplace actions (dp).
  static const double minTapTarget = 48.0;
}
