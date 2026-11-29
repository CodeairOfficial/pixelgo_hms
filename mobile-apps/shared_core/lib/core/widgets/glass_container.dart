import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

/// Plain Mistral card. Was a frosted-glass container (blur + gradient);
/// glass/blur decoration is banned by the Laravel design tokens, so this is
/// now a white surface with a 1px line border and 12px radius, never both
/// border and shadow. Same constructor shape as before minus the removed
/// `sigmaX`/`sigmaY`/`opacity` blur params.
class GlassContainer extends StatelessWidget {
  final Widget child;
  final double borderRadius;
  final EdgeInsetsGeometry? padding;
  final EdgeInsetsGeometry? margin;
  final double? width;
  final double? height;
  final BoxBorder? border;

  const GlassContainer({
    super.key,
    required this.child,
    this.borderRadius = 12.0,
    this.padding,
    this.margin,
    this.width,
    this.height,
    this.border,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: margin,
      width: width,
      height: height,
      padding: padding,
      decoration: BoxDecoration(
        color: MistralColors.surface,
        borderRadius: BorderRadius.circular(borderRadius),
        border: border ?? Border.all(color: MistralColors.line),
      ),
      child: child,
    );
  }
}
