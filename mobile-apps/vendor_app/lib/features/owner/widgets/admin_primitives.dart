/// Shared visual primitives for vendor admin screens, in the Mistral
/// light design system (Laravel tokens: ink #101013, orange #ff8204,
/// 6px control radius, 12px card radius, 1px line border).
///
/// Was `dark_admin.dart` (white-on-dark gradient); renamed and converted
/// 2026-11-17. Same API shape so the restaurant screens using these
/// primitives needed only a rename, no logic change.
library;

import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

const Color kPanelBg = MistralColors.bgSoft;
const Color kSheetBg = MistralColors.surface;
const Color kAccent = MistralColors.steel950;

InputDecoration adminInput(String label) {
  return InputDecoration(
    isDense: true,
    labelText: label,
    labelStyle: const TextStyle(color: MistralColors.ink2, fontSize: 13),
    filled: true,
    fillColor: MistralColors.surface,
    border: OutlineInputBorder(
      borderRadius: BorderRadius.circular(6),
      borderSide: const BorderSide(color: MistralColors.line),
    ),
    enabledBorder: OutlineInputBorder(
      borderRadius: BorderRadius.circular(6),
      borderSide: const BorderSide(color: MistralColors.line),
    ),
    focusedBorder: OutlineInputBorder(
      borderRadius: BorderRadius.circular(6),
      borderSide: const BorderSide(color: MistralColors.orange, width: 1.5),
    ),
  );
}

/// Compact section heading the screens place above their list/grid.
class AdminSectionTitle extends StatelessWidget {
  final String title;
  final Widget? trailing;
  const AdminSectionTitle({super.key, required this.title, this.trailing});

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: Row(
        children: [
          Expanded(
            child: Text(title, style: MistralType.section),
          ),
          if (trailing != null) trailing!,
        ],
      ),
    );
  }
}

/// Inline empty state with an icon, message, and optional action button.
class AdminEmptyState extends StatelessWidget {
  final IconData icon;
  final String title;
  final String message;
  final String? actionLabel;
  final VoidCallback? onAction;
  const AdminEmptyState({
    super.key,
    required this.icon,
    required this.title,
    required this.message,
    this.actionLabel,
    this.onAction,
  });

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(icon, color: MistralColors.muted, size: 64),
            const SizedBox(height: 12),
            Text(title, style: MistralType.bodyStrong.copyWith(fontSize: 16)),
            const SizedBox(height: 6),
            Text(
              message,
              textAlign: TextAlign.center,
              style: MistralType.body.copyWith(fontSize: 13),
            ),
            if (actionLabel != null && onAction != null) ...[
              const SizedBox(height: 16),
              ElevatedButton.icon(
                onPressed: onAction,
                icon: const Icon(Icons.add),
                label: Text(actionLabel!),
              ),
            ],
          ],
        ),
      ),
    );
  }
}

/// Standard "could not load X" view used by every list screen on error.
class AdminErrorView extends StatelessWidget {
  final String title;
  final String message;
  final VoidCallback onRetry;
  const AdminErrorView({
    super.key,
    required this.title,
    required this.message,
    required this.onRetry,
  });

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
            const SizedBox(height: 12),
            Text(title, style: MistralType.bodyStrong.copyWith(fontSize: 16)),
            const SizedBox(height: 8),
            Text(message,
                textAlign: TextAlign.center,
                style: MistralType.body.copyWith(fontSize: 12)),
            const SizedBox(height: 16),
            ElevatedButton.icon(
              onPressed: onRetry,
              icon: const Icon(Icons.refresh),
              label: const Text('Retry'),
            ),
          ],
        ),
      ),
    );
  }
}

/// List row used by every admin list. Pass title/subtitle as `String`s;
/// the widget styles them. trailing is whatever you want
/// (PopupMenu, IconButtons, etc.).
class AdminListTile extends StatelessWidget {
  final Widget leading;
  final String title;
  final String? subtitle;
  final Widget? trailing;
  final VoidCallback? onTap;
  const AdminListTile({
    super.key,
    required this.leading,
    required this.title,
    this.subtitle,
    this.trailing,
    this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return ListTile(
      leading: leading,
      title: Text(title,
          style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.w600)),
      subtitle: subtitle != null
          ? Text(subtitle!,
              style: const TextStyle(color: MistralColors.muted, fontSize: 12))
          : null,
      trailing: trailing,
      onTap: onTap,
    );
  }
}

/// Confirm delete dialog.
Future<bool> confirmDelete(BuildContext context, {required String title, String? message}) async {
  final ok = await showDialog<bool>(
    context: context,
    builder: (c) => AlertDialog(
      title: Text(title),
      content: Text(message ?? 'Are you sure? This cannot be undone.'),
      actions: [
        TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
        ElevatedButton(
          style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red),
          onPressed: () => Navigator.pop(c, true),
          child: const Text('Delete'),
        ),
      ],
    ),
  );
  return ok == true;
}
