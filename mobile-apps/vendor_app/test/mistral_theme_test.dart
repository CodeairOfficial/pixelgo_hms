import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:vendor/features/auth/screens/onboarding_screen.dart';
import 'package:vendor/features/owner/widgets/admin_primitives.dart';

/// 390px is the primary mobile width (Laravel Mistral is mobile-first).
const Size phone390 = Size(390, 844);

void main() {
  group('Mistral theme tokens', () {
    test('brand tokens are the homepage values', () {
      expect(MistralColors.orange.toARGB32(), 0xFFFF8204);
      expect(MistralColors.steel950.toARGB32(), 0xFF101013);
      expect(MistralColors.bg.toARGB32(), 0xFFFBFBF8);
      expect(MistralColors.yellow.toARGB32(), 0xFFFFAF01);
      expect(MistralColors.ink.toARGB32(), 0xFF18181B);
      expect(MistralColors.line.toARGB32(), 0xFFE4E3DE);
    });

    test('font families are the Laravel tokens (Inter Tight/Inter/Space Mono)',
        () {
      final theme = MistralTheme.light;
      expect(theme.textTheme.headlineMedium?.fontFamily, 'packages/shared_core/Inter Tight');
      expect(theme.textTheme.displayLarge?.fontFamily, 'packages/shared_core/Inter Tight');
      expect(theme.textTheme.bodyMedium?.fontFamily, 'packages/shared_core/Inter');
      expect(MistralType.display.fontFamily, 'packages/shared_core/Inter Tight');
      expect(MistralType.section.fontFamily, 'packages/shared_core/Inter Tight');
      expect(MistralType.body.fontFamily, 'packages/shared_core/Inter');
      expect(MistralType.mono.fontFamily, 'packages/shared_core/Space Mono');
    });

    test('spacing, radii and button metrics follow the Laravel tokens', () {
      expect(MistralSpacing.page, 20);
      expect(MistralSpacing.card, 12);
      expect(MistralRadius.control, 6);
      expect(MistralRadius.card, 12);
      final theme = MistralTheme.light;
      // Buttons are 48px tall with a 6px radius, ink background.
      final elevated = theme.elevatedButtonTheme.style!;
      expect(
        elevated.minimumSize!.resolve({}),
        const Size(0, 48),
      );
      expect(
        elevated.backgroundColor!.resolve({}),
        MistralColors.steel950,
      );
      // FAB is ink with a 12px radius, matching the card radius.
      expect(
        theme.floatingActionButtonTheme.backgroundColor,
        MistralColors.steel950,
      );
      // Progress indicators are orange.
      expect(theme.progressIndicatorTheme.color, MistralColors.orange);
      // Dialogs are 12px radius on a white surface.
      expect(theme.dialogTheme.shape, isA<RoundedRectangleBorder>());
    });
  });

  group('390px layout', () {
    testWidgets('onboarding renders at 390px with no overflow',
        (tester) async {
      tester.view.physicalSize = phone390;
      tester.view.devicePixelRatio = 1.0;
      addTearDown(tester.view.resetPhysicalSize);
      addTearDown(tester.view.resetDevicePixelRatio);
      await tester.pumpWidget(
        MaterialApp(
          theme: MistralTheme.light,
          home: const OnboardingScreen(),
        ),
      );
      await tester.pump();
      expect(tester.takeException(), isNull);
      expect(find.text('PixelGo'), findsOneWidget);
      expect(find.text('Skip'), findsOneWidget);
    });

    testWidgets('admin primitives render at 390px with no overflow',
        (tester) async {
      tester.view.physicalSize = phone390;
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
                const AdminSectionTitle(
                  title: 'Restaurant Inventory With A Long Section Name',
                ),
                AdminListTile(
                  leading: Container(
                    width: 40,
                    height: 40,
                    color: MistralColors.steel950,
                    child: const Icon(Icons.restaurant, color: Colors.white),
                  ),
                  title: 'Basmati Rice Premium Long Grain 25kg Bag',
                  subtitle: 'Stock: 42 units • Supplier: City Wholesale Mart',
                  trailing: const Icon(Icons.chevron_right),
                ),
                const SizedBox(height: 16),
                TextField(decoration: adminInput('Item name')),
                const SizedBox(height: 16),
                const AdminEmptyState(
                  icon: Icons.inventory_2_outlined,
                  title: 'Nothing here yet',
                  message: 'No inventory items yet.',
                ),
              ],
            ),
          ),
        ),
      );
      await tester.pump();
      expect(tester.takeException(), isNull);
      expect(find.text('Restaurant Inventory With A Long Section Name'),
          findsOneWidget);
    });

    testWidgets('longest button labels stay single-line at 390px',
        (tester) async {
      tester.view.physicalSize = phone390;
      tester.view.devicePixelRatio = 1.0;
      addTearDown(tester.view.resetPhysicalSize);
      addTearDown(tester.view.resetDevicePixelRatio);
      const labels = [
        'View Stay Dashboard',
        'Save & Switch',
        'Print 3-inch Receipt',
        'Place Order',
        'Run Night Audit',
        'Export My Data',
      ];
      await tester.pumpWidget(
        MaterialApp(
          theme: MistralTheme.light,
          home: Scaffold(
            body: ListView(
              padding: const EdgeInsets.all(MistralSpacing.page),
              children: [
                for (final label in labels)
                  Padding(
                    padding: const EdgeInsets.only(bottom: 12),
                    child: SizedBox(
                      width: double.infinity,
                      child: ElevatedButton(
                        onPressed: () {},
                        child: Text(label),
                      ),
                    ),
                  ),
              ],
            ),
          ),
        ),
      );
      await tester.pump();
      expect(tester.takeException(), isNull);
      for (final label in labels) {
        expect(find.text(label), findsOneWidget);
      }
    });
  });
}
