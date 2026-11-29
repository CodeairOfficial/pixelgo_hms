import 'package:flutter/material.dart';
import '../theme/app_mistral_theme.dart';

/// Astryx Design System - Meta-grade UI Components for Flutter.
/// Built strictly following Astryx Design Principles:
/// - 4pt/8pt strict grid (4, 8, 12, 16, 20, 24, 32)
/// - Clean light surface (#FFFFFF) on mistral canvas (#FBFBF8)
/// - Hairline 1px border (#E4E3DE), 0 elevation (no heavy drop shadows)
/// - 6dp control radius, 12dp card radius, 999dp pill radius
/// - Signature PixelGo orange (#FF8204) accent & dark ink (#18181B) typography

/// Meta-grade surface card with 12px radius, 1px border, 0 elevation.
class AstryxCard extends StatelessWidget {
  final Widget child;
  final EdgeInsetsGeometry padding;
  final EdgeInsetsGeometry? margin;
  final VoidCallback? onTap;
  final Color? backgroundColor;
  final Color? borderColor;
  final double borderRadius;
  final bool clipContent;

  const AstryxCard({
    super.key,
    required this.child,
    this.padding = const EdgeInsets.all(16.0),
    this.margin,
    this.onTap,
    this.backgroundColor,
    this.borderColor,
    this.borderRadius = MistralRadius.card,
    this.clipContent = true,
  });

  @override
  Widget build(BuildContext context) {
    Widget content = Padding(
      padding: padding,
      child: child,
    );

    if (onTap != null) {
      content = Material(
        color: Colors.transparent,
        child: InkWell(
          borderRadius: BorderRadius.circular(borderRadius),
          onTap: onTap,
          splashColor: MistralColors.orange.withValues(alpha: 0.08),
          highlightColor: MistralColors.bgSoft,
          child: content,
        ),
      );
    }

    return Container(
      margin: margin,
      decoration: BoxDecoration(
        color: backgroundColor ?? MistralColors.surface,
        borderRadius: BorderRadius.circular(borderRadius),
        border: Border.all(
          color: borderColor ?? MistralColors.line,
          width: 1.0,
        ),
      ),
      clipBehavior: clipContent ? Clip.antiAlias : Clip.none,
      child: content,
    );
  }
}

/// Astryx semantic status pill (Active, Confirmed, Pending, Urgent, Cancelled).
enum AstryxStatusVariant {
  success,
  warning,
  error,
  info,
  neutral,
  accent,
}

class AstryxStatusBadge extends StatelessWidget {
  final String label;
  final AstryxStatusVariant variant;
  final IconData? icon;
  final bool isDense;

  const AstryxStatusBadge({
    super.key,
    required this.label,
    this.variant = AstryxStatusVariant.neutral,
    this.icon,
    this.isDense = false,
  });

  Color get _bg {
    switch (variant) {
      case AstryxStatusVariant.success:
        return MistralColors.mint.withValues(alpha: 0.35);
      case AstryxStatusVariant.warning:
        return MistralColors.yellow.withValues(alpha: 0.20);
      case AstryxStatusVariant.error:
        return MistralColors.errorTint;
      case AstryxStatusVariant.info:
        return MistralColors.sky.withValues(alpha: 0.30);
      case AstryxStatusVariant.accent:
        return MistralColors.orange.withValues(alpha: 0.15);
      case AstryxStatusVariant.neutral:
        return MistralColors.bgSoft;
    }
  }

  Color get _fg {
    switch (variant) {
      case AstryxStatusVariant.success:
        return MistralColors.green;
      case AstryxStatusVariant.warning:
        return const Color(0xFFB45309);
      case AstryxStatusVariant.error:
        return MistralColors.redDark;
      case AstryxStatusVariant.info:
        return MistralColors.blue;
      case AstryxStatusVariant.accent:
        return MistralColors.orangeDeep;
      case AstryxStatusVariant.neutral:
        return MistralColors.ink2;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: EdgeInsets.symmetric(
        horizontal: isDense ? 8 : 10,
        vertical: isDense ? 3 : 5,
      ),
      decoration: BoxDecoration(
        color: _bg,
        borderRadius: BorderRadius.circular(MistralRadius.pill),
        border: Border.all(
          color: _fg.withValues(alpha: 0.25),
          width: 0.8,
        ),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        crossAxisAlignment: CrossAxisAlignment.center,
        children: [
          if (icon != null) ...[
            Icon(icon, size: isDense ? 11 : 13, color: _fg),
            const SizedBox(width: 4),
          ],
          Text(
            label,
            style: TextStyle(
              fontFamily: 'packages/shared_core/Inter',
              fontSize: isDense ? 10.5 : 11.5,
              fontWeight: FontWeight.w600,
              color: _fg,
              letterSpacing: 0.2,
              height: 1.2,
            ),
          ),
        ],
      ),
    );
  }
}

/// Astryx Section Header with optional action link.
class AstryxSectionHeader extends StatelessWidget {
  final String title;
  final String? subtitle;
  final String? actionLabel;
  final VoidCallback? onAction;
  final EdgeInsetsGeometry padding;

  const AstryxSectionHeader({
    super.key,
    required this.title,
    this.subtitle,
    this.actionLabel,
    this.onAction,
    this.padding = const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
  });

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: padding,
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.end,
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisSize: MainAxisSize.min,
              children: [
                Text(
                  title,
                  style: MistralType.section,
                ),
                if (subtitle != null) ...[
                  const SizedBox(height: 3),
                  Text(
                    subtitle!,
                    style: MistralType.caption,
                  ),
                ],
              ],
            ),
          ),
          if (actionLabel != null && onAction != null)
            GestureDetector(
              onTap: onAction,
              behavior: HitTestBehavior.opaque,
              child: Padding(
                padding: const EdgeInsets.symmetric(vertical: 4, horizontal: 4),
                child: Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Text(
                      actionLabel!,
                      style: MistralType.action,
                    ),
                    const SizedBox(width: 3),
                    const Icon(
                      Icons.arrow_forward_ios_rounded,
                      size: 11,
                      color: MistralColors.orange,
                    ),
                  ],
                ),
              ),
            ),
        ],
      ),
    );
  }
}

/// Astryx Metric Card - Dense enterprise KPI tile.
class AstryxMetricTile extends StatelessWidget {
  final String label;
  final String value;
  final IconData? icon;
  final String? trend;
  final bool isPositiveTrend;
  final Color? accentColor;
  final VoidCallback? onTap;

  const AstryxMetricTile({
    super.key,
    required this.label,
    required this.value,
    this.icon,
    this.trend,
    this.isPositiveTrend = true,
    this.accentColor,
    this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    final effectiveAccent = accentColor ?? MistralColors.orange;

    return AstryxCard(
      padding: const EdgeInsets.all(14),
      onTap: onTap,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Expanded(
                child: Text(
                  label,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: MistralType.caption.copyWith(
                    fontWeight: FontWeight.w500,
                  ),
                ),
              ),
              if (icon != null)
                Container(
                  padding: const EdgeInsets.all(6),
                  decoration: BoxDecoration(
                    color: effectiveAccent.withValues(alpha: 0.12),
                    borderRadius: BorderRadius.circular(6),
                  ),
                  child: Icon(icon, size: 16, color: effectiveAccent),
                ),
            ],
          ),
          const SizedBox(height: 8),
          Text(
            value,
            style: MistralType.mono.copyWith(
              fontSize: 22,
              fontWeight: FontWeight.w700,
              color: MistralColors.ink,
              letterSpacing: -0.5,
            ),
          ),
          if (trend != null) ...[
            const SizedBox(height: 6),
            Row(
              children: [
                Icon(
                  isPositiveTrend ? Icons.trending_up_rounded : Icons.trending_down_rounded,
                  size: 14,
                  color: isPositiveTrend ? MistralColors.green : MistralColors.red,
                ),
                const SizedBox(width: 4),
                Text(
                  trend!,
                  style: TextStyle(
                    fontFamily: 'packages/shared_core/Inter',
                    fontSize: 11,
                    fontWeight: FontWeight.w600,
                    color: isPositiveTrend ? MistralColors.green : MistralColors.red,
                  ),
                ),
              ],
            ),
          ],
        ],
      ),
    );
  }
}

/// Astryx Enterprise Row - Dense edge-to-edge row with subtle divider.
class AstryxRowItem extends StatelessWidget {
  final Widget? leading;
  final String title;
  final String? subtitle;
  final Widget? trailing;
  final VoidCallback? onTap;
  final bool showDivider;
  final EdgeInsetsGeometry padding;

  const AstryxRowItem({
    super.key,
    this.leading,
    required this.title,
    this.subtitle,
    this.trailing,
    this.onTap,
    this.showDivider = true,
    this.padding = const EdgeInsets.symmetric(horizontal: 16, vertical: 13),
  });

  @override
  Widget build(BuildContext context) {
    Widget row = Padding(
      padding: padding,
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.center,
        children: [
          if (leading != null) ...[
            leading!,
            const SizedBox(width: 14),
          ],
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisSize: MainAxisSize.min,
              children: [
                Text(
                  title,
                  style: MistralType.bodyStrong,
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                ),
                if (subtitle != null) ...[
                  const SizedBox(height: 2),
                  Text(
                    subtitle!,
                    style: MistralType.caption,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                  ),
                ],
              ],
            ),
          ),
          if (trailing != null) ...[
            const SizedBox(width: 12),
            trailing!,
          ] else if (onTap != null) ...[
            const SizedBox(width: 8),
            const Icon(
              Icons.chevron_right_rounded,
              size: 20,
              color: MistralColors.muted,
            ),
          ],
        ],
      ),
    );

    if (onTap != null) {
      row = InkWell(
        onTap: onTap,
        splashColor: MistralColors.orange.withValues(alpha: 0.08),
        highlightColor: MistralColors.bgSoft,
        child: row,
      );
    }

    if (showDivider) {
      return Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          row,
          const Divider(height: 1, indent: 16, endIndent: 16, color: MistralColors.line),
        ],
      );
    }

    return row;
  }
}

/// Astryx Primary / Accent Button (48dp height, 6dp radius).
enum AstryxButtonVariant {
  primary, // Dark ink
  accent,  // PixelGo Orange
  outline, // 1px line border
  ghost,   // Text only
}

class AstryxButton extends StatelessWidget {
  final String label;
  final VoidCallback? onPressed;
  final AstryxButtonVariant variant;
  final IconData? icon;
  final bool isLoading;
  final bool isFullWidth;
  final double height;

  const AstryxButton({
    super.key,
    required this.label,
    required this.onPressed,
    this.variant = AstryxButtonVariant.primary,
    this.icon,
    this.isLoading = false,
    this.isFullWidth = true,
    this.height = 48.0,
  });

  @override
  Widget build(BuildContext context) {
    Color bg;
    Color fg;
    BorderSide border = BorderSide.none;

    switch (variant) {
      case AstryxButtonVariant.primary:
        bg = MistralColors.steel950;
        fg = Colors.white;
        break;
      case AstryxButtonVariant.accent:
        bg = MistralColors.orange;
        fg = Colors.white;
        break;
      case AstryxButtonVariant.outline:
        bg = Colors.transparent;
        fg = MistralColors.ink;
        border = const BorderSide(color: MistralColors.line, width: 1.0);
        break;
      case AstryxButtonVariant.ghost:
        bg = Colors.transparent;
        fg = MistralColors.ink2;
        break;
    }

    Widget content = isLoading
        ? SizedBox(
            height: 20,
            width: 20,
            child: CircularProgressIndicator(
              strokeWidth: 2.2,
              color: fg,
            ),
          )
        : Row(
            mainAxisSize: MainAxisSize.min,
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              if (icon != null) ...[
                Icon(icon, size: 18, color: fg),
                const SizedBox(width: 8),
              ],
              Text(
                label,
                style: TextStyle(
                  fontFamily: 'packages/shared_core/Inter',
                  fontSize: 14.5,
                  fontWeight: FontWeight.w600,
                  color: fg,
                  letterSpacing: 0.2,
                ),
              ),
            ],
          );

    return SizedBox(
      width: isFullWidth ? double.infinity : null,
      height: height,
      child: Material(
        color: onPressed == null ? MistralColors.bgTert : bg,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(MistralRadius.control),
          side: border,
        ),
        clipBehavior: Clip.antiAlias,
        child: InkWell(
          onTap: isLoading ? null : onPressed,
          splashColor: fg.withValues(alpha: 0.12),
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16),
            child: Center(child: content),
          ),
        ),
      ),
    );
  }
}
