import 'package:flutter/material.dart';
import 'package:shared_core/core/services/offline_outbox_service.dart';

/// C1 offline indicator, wired to the real outbox: shows the number of
/// queued offline actions. Tapping it retries the sync now. Hidden
/// entirely when the queue is empty.
class OfflineSyncBadge extends StatelessWidget {
  const OfflineSyncBadge({super.key});

  @override
  Widget build(BuildContext context) {
    final outbox = OfflineOutboxService();
    return ValueListenableBuilder<int>(
      valueListenable: outbox.pendingCount,
      builder: (context, count, _) {
        if (count == 0) return const SizedBox.shrink();
        return Padding(
          padding: const EdgeInsets.only(right: 4),
          child: TextButton.icon(
            onPressed: () async {
              final synced = await outbox.syncOutbox();
              if (context.mounted) {
                ScaffoldMessenger.of(context).showSnackBar(
                  SnackBar(content: Text(synced > 0 ? 'Synced $synced queued action(s)' : 'Still offline — $count action(s) queued')),
                );
              }
            },
            icon: const Icon(Icons.cloud_off, size: 18),
            label: Text('$count queued', style: const TextStyle(fontSize: 12)),
          ),
        );
      },
    );
  }
}
