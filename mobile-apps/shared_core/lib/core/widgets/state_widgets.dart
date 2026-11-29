import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

/// Standard empty-state placeholder for list screens — replaces bare
/// "No data" Text widgets. Keep visuals neutral; let the icon do the work.
class EmptyState extends StatelessWidget {
  final String message;
  final IconData icon;
  final VoidCallback? onRetry;
  final String retryLabel;

  const EmptyState({
    super.key,
    required this.message,
    this.icon = Icons.inbox_outlined,
    this.onRetry,
    this.retryLabel = 'Refresh',
  });

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(icon, size: 64, color: theme.disabledColor),
            const SizedBox(height: 16),
            Text(
              message,
              textAlign: TextAlign.center,
              style: theme.textTheme.bodyMedium?.copyWith(
                color: theme.disabledColor,
              ),
            ),
            if (onRetry != null) ...[
              const SizedBox(height: 16),
              OutlinedButton.icon(
                onPressed: onRetry,
                icon: const Icon(Icons.refresh, size: 18),
                label: Text(retryLabel),
              ),
            ],
          ],
        ),
      ),
    );
  }
}

/// Error-state placeholder. Use for caught exceptions in list screens.
class ErrorState extends StatelessWidget {
  final String message;
  final VoidCallback? onRetry;

  const ErrorState({super.key, required this.message, this.onRetry});

  @override
  Widget build(BuildContext context) {
    return EmptyState(
      icon: Icons.error_outline,
      message: message,
      onRetry: onRetry,
      retryLabel: 'Try again',
    );
  }
}

/// Skeleton loader for list rows — animated grey shimmer-lite blocks.
class ListSkeleton extends StatelessWidget {
  final int itemCount;
  final double itemHeight;

  const ListSkeleton({super.key, this.itemCount = 6, this.itemHeight = 72});

  @override
  Widget build(BuildContext context) {
    return ListView.separated(
      padding: const EdgeInsets.all(16),
      itemCount: itemCount,
      separatorBuilder: (_, __) => const SizedBox(height: 8),
      itemBuilder: (_, __) => _SkeletonBlock(height: itemHeight),
    );
  }
}

class _SkeletonBlock extends StatefulWidget {
  final double height;
  const _SkeletonBlock({required this.height});

  @override
  State<_SkeletonBlock> createState() => _SkeletonBlockState();
}

class _SkeletonBlockState extends State<_SkeletonBlock>
    with SingleTickerProviderStateMixin {
  late final AnimationController _ctrl;

  @override
  void initState() {
    super.initState();
    _ctrl = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 1100),
    )..repeat(reverse: true);
  }

  @override
  void dispose() {
    _ctrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return AnimatedBuilder(
      animation: _ctrl,
      builder: (context, _) {
        final brightness = Theme.of(context).brightness;
        final base = brightness == Brightness.dark
            ? MistralColors.line
            : MistralColors.ink.withValues(alpha: 0.07);
        final highlight = brightness == Brightness.dark
            ? MistralColors.line
            : MistralColors.ink.withValues(alpha: 0.15);
        return Container(
          height: widget.height,
          decoration: BoxDecoration(
            color: Color.lerp(base, highlight, _ctrl.value),
            borderRadius: BorderRadius.circular(8),
          ),
        );
      },
    );
  }
}
