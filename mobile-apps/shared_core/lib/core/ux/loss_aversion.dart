import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

class LossAversionDialog {
  static Future<bool> confirmDestructive({
    required BuildContext context,
    required String title,
    required List<String> assetsAtRisk,
    required String confirmLabel,
    String? keepLabel,
    Color? confirmColor,
  }) {
    return showDialog<bool>(
      context: context,
      barrierDismissible: false,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: Row(
          children: [
            Icon(Icons.warning_amber_rounded, color: MistralColors.orangeDeep, size: 24),
            const SizedBox(width: 8),
            Expanded(child: Text(title, style: const TextStyle(fontSize: 17))),
          ],
        ),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('If you proceed, you will lose:', style: TextStyle(fontWeight: FontWeight.w500)),
            const SizedBox(height: 8),
            ...assetsAtRisk.map((asset) => Padding(
              padding: const EdgeInsets.only(bottom: 4),
              child: Row(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Icon(Icons.close, size: 16, color: MistralColors.red),
                  const SizedBox(width: 8),
                  Expanded(child: Text(asset, style: const TextStyle(fontSize: 14))),
                ],
              ),
            )),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(ctx).pop(false),
            child: Text(keepLabel ?? 'Keep Editing', style: const TextStyle(fontWeight: FontWeight.w600)),
          ),
          const SizedBox(width: 4),
          FilledButton(
            onPressed: () => Navigator.of(ctx).pop(true),
            style: FilledButton.styleFrom(backgroundColor: confirmColor ?? MistralColors.red),
            child: Text(confirmLabel),
          ),
        ],
      ),
    ).then((v) => v ?? false);
  }

  static Future<bool> confirmDeleteBooking({
    required BuildContext context,
    required dynamic booking,
  }) {
    final assets = <String>[];
    if (booking is Map) {
      final rooms = booking['rooms'] as List<dynamic>? ?? [];
      final roomNames = rooms.map((r) => r['type'] ?? r['number'] ?? 'Room').join(', ');
      if (roomNames.isNotEmpty) assets.add('Room(s): $roomNames');
      assets.add('Check-in: ${booking['check_in'] ?? 'N/A'}');
      if (booking['total_amount'] != null) {
        assets.add('Paid amount: ₹${booking['total_amount']}');
      }
    }
    return confirmDestructive(
      context: context,
      title: 'Cancel This Booking?',
      assetsAtRisk: assets,
      confirmLabel: 'Cancel Booking',
      keepLabel: 'Keep Booking',
    );
  }

  static Future<bool> confirmDeleteItem({
    required BuildContext context,
    required String itemName,
    int dependents = 0,
  }) {
    final assets = <String>['"$itemName"'];
    if (dependents > 0) assets.add('$dependents linked record(s)');
    return confirmDestructive(
      context: context,
      title: 'Delete $itemName?',
      assetsAtRisk: assets,
      confirmLabel: 'Delete Permanently',
    );
  }
}
