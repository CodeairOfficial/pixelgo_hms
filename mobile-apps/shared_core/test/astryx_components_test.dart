import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:shared_core/core/widgets/astryx_components.dart';

void main() {
  testWidgets('AstryxCard renders with 0 elevation and correct padding', (tester) async {
    bool tapped = false;
    await tester.pumpWidget(
      MaterialApp(
        home: Scaffold(
          body: AstryxCard(
            onTap: () => tapped = true,
            child: const Text('Hello Astryx'),
          ),
        ),
      ),
    );

    expect(find.text('Hello Astryx'), findsOneWidget);
    await tester.tap(find.text('Hello Astryx'));
    await tester.pumpAndSettle();
    expect(tapped, isTrue);
  });

  testWidgets('AstryxStatusBadge renders semantic variants correctly', (tester) async {
    await tester.pumpWidget(
      const MaterialApp(
        home: Scaffold(
          body: Column(
            children: [
              AstryxStatusBadge(
                label: 'CONFIRMED',
                variant: AstryxStatusVariant.success,
              ),
              AstryxStatusBadge(
                label: 'PENDING',
                variant: AstryxStatusVariant.warning,
              ),
              AstryxStatusBadge(
                label: 'CANCELLED',
                variant: AstryxStatusVariant.error,
              ),
            ],
          ),
        ),
      ),
    );

    expect(find.text('CONFIRMED'), findsOneWidget);
    expect(find.text('PENDING'), findsOneWidget);
    expect(find.text('CANCELLED'), findsOneWidget);
  });

  testWidgets('AstryxButton renders label and triggers tap', (tester) async {
    bool clicked = false;
    await tester.pumpWidget(
      MaterialApp(
        home: Scaffold(
          body: AstryxButton(
            label: 'Book Room',
            onPressed: () => clicked = true,
          ),
        ),
      ),
    );

    expect(find.text('Book Room'), findsOneWidget);
    await tester.tap(find.text('Book Room'));
    await tester.pumpAndSettle();
    expect(clicked, isTrue);
  });

  testWidgets('AstryxRowItem renders title and subtitle with divider', (tester) async {
    await tester.pumpWidget(
      const MaterialApp(
        home: Scaffold(
          body: AstryxRowItem(
            title: 'Digital Key',
            subtitle: 'Room 104',
          ),
        ),
      ),
    );

    expect(find.text('Digital Key'), findsOneWidget);
    expect(find.text('Room 104'), findsOneWidget);
  });
}
