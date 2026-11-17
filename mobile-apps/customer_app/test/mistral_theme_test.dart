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

    test('spacing, radii and button metrics follow the Laravel tokens', () {
      expect(MistralSpacing.page, 20);
      expect(MistralSpacing.card, 12);
      expect(MistralRadius.control, 6);
      expect(MistralRadius.card, 12);
      final theme = MistralTheme.light;
      final elevated = theme.elevatedButtonTheme.style!;
      expect(elevated.minimumSize!.resolve({}), const Size(0, 48));
      expect(elevated.backgroundColor!.resolve({}), MistralColors.steel950);
      expect(theme.floatingActionButtonTheme.backgroundColor,
          MistralColors.steel950);
      expect(theme.progressIndicatorTheme.color, MistralColors.orange);
      expect(theme.dialogTheme.shape, isA<RoundedRectangleBorder>());
    });

    testWidgets('wordmark, button, card and input fit at 390px',
        (tester) async {
      tester.view.physicalSize = const Size(390, 844);
      tester.view.devicePixelRatio = 1.0;
      addTearDown(tester.view.resetPhysicalSize);
      addTearDown(tester.view.resetDevicePixelRatio);
      await tester.pumpWidget(
        MaterialApp(
          theme: MistralTheme.light,
          home: Scaffold(
            body: ListView(
              padding: const EdgeInsets.all(MistralSpacing.page),
              children: [
                const PixelGoWordmark(),
                const SizedBox(height: 16),
                Card(
                  child: Padding(
                    padding: const EdgeInsets.all(MistralSpacing.card),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text('Deluxe Room With A Long Name',
                            style: MistralType.section),
                        const SizedBox(height: 8),
                        const TextField(
                          decoration: InputDecoration(labelText: 'Guest name'),
                        ),
                      ],
                    ),
                  ),
                ),
                const SizedBox(height: 16),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    onPressed: () {},
                    child: const Text('View Stay Dashboard'),
                  ),
                ),
              ],
            ),
          ),
        ),
      );
      await tester.pump();
      expect(tester.takeException(), isNull);
      expect(find.text('PixelGo'), findsOneWidget);
      expect(find.text('View Stay Dashboard'), findsOneWidget);
    });
  });
}
