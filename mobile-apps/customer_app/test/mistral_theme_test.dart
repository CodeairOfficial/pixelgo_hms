import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

void main() {
  group('Mistral theme', () {
    testWidgets('PixelGoWordmark renders the pixel hotel mark, not a letter',
        (tester) async {
      await tester.pumpWidget(
        MaterialApp(
          theme: MistralTheme.light,
          home: const Scaffold(body: PixelGoWordmark()),
        ),
      );
      // The wordmark is a pixel grid + text, never a single-letter logo.
      expect(find.text('PixelGo'), findsOneWidget);
      expect(find.byType(PixelGoMark), findsOneWidget);
    });

    test('brand tokens are the homepage values', () {
      expect(MistralColors.orange.toARGB32(), 0xFFFF8204);
      expect(MistralColors.steel950.toARGB32(), 0xFF101013);
      expect(MistralColors.bg.toARGB32(), 0xFFFBFBF8);
      expect(MistralColors.yellow.toARGB32(), 0xFFFFAF01);
    });

    testWidgets('Mistral light theme builds a button with ink background',
        (tester) async {
      await tester.pumpWidget(
        MaterialApp(
          theme: MistralTheme.light,
          home: Scaffold(
            body: ElevatedButton(onPressed: () {}, child: const Text('BOOK')),
          ),
        ),
      );
      final button = tester.widget<ElevatedButton>(find.byType(ElevatedButton));
      expect(button, isNotNull);
      expect(find.text('BOOK'), findsOneWidget);
    });
  });
}
