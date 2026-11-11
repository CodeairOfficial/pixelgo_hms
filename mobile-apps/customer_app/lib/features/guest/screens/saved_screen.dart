import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

/// Saved tab. There is no wishlist API yet (no route in routes/api.php,
/// no wishlist in the app), so this is an honest empty state — never a
/// fake list. TODO: add GET/POST /api/wishlist when the backend ships it.
class SavedScreen extends StatelessWidget {
  const SavedScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(title: const Text('Saved')),
      body: Center(
        child: Padding(
          padding: const EdgeInsets.all(32),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.bookmark_outline, size: 48, color: MistralColors.muted),
              const SizedBox(height: 12),
              const Text('Nothing saved yet',
                  style: TextStyle(fontSize: 17, fontWeight: FontWeight.w700, color: MistralColors.ink)),
              const SizedBox(height: 6),
              const Text(
                'Saved places will live here once saving is available.',
                textAlign: TextAlign.center,
                style: TextStyle(color: MistralColors.muted),
              ),
              const SizedBox(height: 16),
              ElevatedButton(
                onPressed: () => context.go('/guest/dashboard'),
                child: const Text('DISCOVER PLACES'),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
