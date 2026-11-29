import 'package:flutter/material.dart';

/// PixelGo Mistral design tokens, ported 1:1 from the live homepage
/// (`core/resources/views/templates/basic/mistral_home.blade.php` and
/// `redesign-2026-11-10/DESIGN-TOKENS.md`).
///
/// Light only, one accent (orange #ff8204). No gradients, no second accent,
/// no pill buttons (6px radius), cards 12px with a 1px border OR a soft
/// shadow, never both.
class MistralColors {
  static const bg = Color(0xFFFBFBF8);
  static const bgSoft = Color(0xFFF5F4EF);
  static const bgTert = Color(0xFFEBE9E0);
  static const surface = Color(0xFFFFFFFF);
  static const ink = Color(0xFF18181B);
  static const ink2 = Color(0xFF3A3A41);
  static const muted = Color(0xFF6D6D78);
  static const steel950 = Color(0xFF101013);
  static const steel900 = Color(0xFF1A1A1E);
  static const line = Color(0xFFE4E3DE);
  static const yellow = Color(0xFFFFAF01);
  static const orange = Color(0xFFFF8204);
  static const orangeDeep = Color(0xFFFF5229);
  static const orangeLight = Color(0xFFFFE8D1);
  static const red = Color(0xFFE51300);
  static const redDark = Color(0xFFC4001D);
  static const green = Color(0xFF0A6C3A);
  static const greenDeep = Color(0xFF07522C);
  static const mint = Color(0xFFA8DCC0);
  static const blue = Color(0xFF1D6FE0);
  static const sky = Color(0xFFA9CCF5);
  /// Error banner tint, already used by the customer auth screens.
  static const errorTint = Color(0xFFFDECEA);
}

/// Spacing scale (4pt grid) and radii from DESIGN-TOKENS.md.
/// Page padding 20, card padding 12, section gaps 24/16, gaps 8/12/16/24.
class MistralSpacing {
  static const double page = 20;
  static const double card = 12;
  static const double section = 24;
  static const double sectionSmall = 16;
  static const double gapSmall = 8;
  static const double gap = 12;
  static const double gapLarge = 16;
  static const double gapXLarge = 24;
}

class MistralRadius {
  /// Buttons, inputs, small controls.
  static const double control = 6;
  /// Cards, dialogs, sheets.
  static const double card = 12;
  /// Small tags only.
  static const double pill = 999;
}

/// ONE typography scale for the customer app (Phase 1 consistency fix,
/// 2026-11-11). Every text style in the guest screens maps to exactly one
/// of these roles; no ad-hoc fontSize/weight anywhere. Sizes used: 28 / 20
/// / 18 / 15 / 14 / 12 / 11. Spacing grid is 4pt (gaps 8 / 12 / 16 / 24,
/// tight step 4; page padding 20, card padding 12, section gaps 24/16).
/// see [MistralTheme] elevated/outlined themes (48 tall, radius 6, label
/// 15/600, full-width primary CTAs).
/// Font families are namespaced `packages/shared_core/...` because the
/// font files are declared in shared_core's pubspec: Flutter registers
/// package fonts under that prefix, and the plain names would fall back
/// to the system font on device (and to blocks in widget tests).
class MistralType {
  /// Auth hero titles ("Welcome back", "Join PixelGo HMS").
  static const display = TextStyle(
      fontFamily: 'packages/shared_core/Inter Tight', fontSize: 28, fontWeight: FontWeight.w600, letterSpacing: -0.7, color: MistralColors.ink, height: 1.25);
  /// AppBar titles + in-page screen titles.
  static const screen = TextStyle(
      fontFamily: 'packages/shared_core/Inter Tight', fontSize: 20, fontWeight: FontWeight.w600, letterSpacing: -0.5, color: MistralColors.ink, height: 1.3);
  /// Section headings ("Places in Mumbai", "Book by occasion").
  static const section = TextStyle(
      fontFamily: 'packages/shared_core/Inter Tight', fontSize: 18, fontWeight: FontWeight.w600, letterSpacing: -0.45, color: MistralColors.ink, height: 1.35);
  /// Card / row titles (vendor name, outlet name, trip name).
  static const card = TextStyle(
      fontFamily: 'packages/shared_core/Inter Tight', fontSize: 15, fontWeight: FontWeight.w700, color: MistralColors.ink, height: 1.35);
  /// Descriptions, subtitles.
  static const body = TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 14, color: MistralColors.ink2, height: 1.5);
  /// List titles, labels, emphasized body.
  static const bodyStrong = TextStyle(
      fontFamily: 'packages/shared_core/Inter', fontSize: 14, fontWeight: FontWeight.w600, color: MistralColors.ink, height: 1.5);
  /// Meta lines, helper text.
  static const caption = TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 12, color: MistralColors.muted, height: 1.4);
  /// Module chips.
  static const chip = TextStyle(
      fontFamily: 'packages/shared_core/Inter', fontSize: 11, fontWeight: FontWeight.w500, color: MistralColors.ink2, height: 1.4);
  /// Data, tags and numbers (Laravel --font-m: Space Mono).
  static const mono = TextStyle(
      fontFamily: 'packages/shared_core/Space Mono', fontSize: 13, color: MistralColors.ink2, height: 1.4);

  /// Coloured inline actions ("Manage").
  static const action = TextStyle(
      fontFamily: 'packages/shared_core/Inter', fontSize: 12, fontWeight: FontWeight.w700, color: MistralColors.orange, height: 1.4);
}

/// The pixel hotel-building mark from the homepage logo, as data.
/// 8x8 grid, 8px cells on a 64x64 canvas; the mark itself is the 6x6
/// block from (8,8) to (56,56). Values are the pixel colours; null means
/// the cell is empty (ink background shows through).
///
/// Source: the inline SVG in mistral_home.blade.php line 567, decoded
/// cell by cell. Do not "improve" it: this exact pattern is the brand.
class PixelGoMarkData {
  static const int size = 8;
  // Full 8x8 grid: cell (row, col) maps to SVG rect at x=col*8, y=row*8.
  static const List<List<Color?>> cells = [
    // y = 0
    [null, null, null, null, null, null, null, null],
    // y = 8
    [null, null, MistralColors.orange, MistralColors.orange,
     MistralColors.orange, MistralColors.orange, null, null],
    // y = 16
    [null, MistralColors.orange, MistralColors.orange, MistralColors.orange,
     MistralColors.orange, MistralColors.orange, MistralColors.orange, null],
    // y = 24
    [null, MistralColors.orange, MistralColors.yellow, MistralColors.orange,
     MistralColors.orange, MistralColors.yellow, MistralColors.orange, null],
    // y = 32
    [null, MistralColors.orange, MistralColors.orange, MistralColors.orange,
     MistralColors.orange, MistralColors.orange, MistralColors.orange, null],
    // y = 40
    [null, MistralColors.orange, MistralColors.yellow, MistralColors.orange,
     MistralColors.orange, MistralColors.yellow, MistralColors.orange, null],
    // y = 48
    [null, MistralColors.orange, MistralColors.orange, null,
     null, MistralColors.orange, MistralColors.orange, null],
    // y = 56
    [null, null, null, null, null, null, null, null],
  ];
}

/// The PixelGo mark: ink rounded square with the pixel hotel building.
/// Never a generic letter logo (user hard rule).
class PixelGoMark extends StatelessWidget {
  final double size;
  final double borderRadius;

  const PixelGoMark({super.key, this.size = 27, this.borderRadius = 7});

  @override
  Widget build(BuildContext context) {
    final cell = size / PixelGoMarkData.size;
    return Container(
      width: size,
      height: size,
      decoration: BoxDecoration(
        color: MistralColors.steel950,
        borderRadius: BorderRadius.circular(borderRadius),
      ),
      child: CustomPaint(painter: _PixelMarkPainter(cellSize: cell)),
    );
  }
}

class _PixelMarkPainter extends CustomPainter {
  final double cellSize;
  const _PixelMarkPainter({required this.cellSize});

  @override
  void paint(Canvas canvas, Size size) {
    for (var row = 0; row < PixelGoMarkData.size; row++) {
      for (var col = 0; col < PixelGoMarkData.size; col++) {
        final color = PixelGoMarkData.cells[row][col];
        if (color == null) continue;
        canvas.drawRect(
          Rect.fromLTWH(col * cellSize, row * cellSize, cellSize, cellSize),
          Paint()..color = color,
        );
      }
    }
  }

  @override
  bool shouldRepaint(covariant CustomPainter oldDelegate) => false;
}

/// PixelGo wordmark: mark + "PixelGo" with "HMS" mono small below,
/// as on the homepage header.
class PixelGoWordmark extends StatelessWidget {
  final double markSize;
  final double fontSize;

  const PixelGoWordmark({super.key, this.markSize = 27, this.fontSize = 18});

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        PixelGoMark(size: markSize),
        const SizedBox(width: 10),
        Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'PixelGo',
              style: TextStyle(
                fontFamily: 'packages/shared_core/Inter Tight',
                fontSize: fontSize,
                fontWeight: FontWeight.w700,
                letterSpacing: -0.02 * fontSize,
                color: MistralColors.ink,
                height: 1,
              ),
            ),
            const SizedBox(height: 3),
            const Text(
              'HMS',
              style: TextStyle(
                fontFamily: 'packages/shared_core/Inter',
                fontSize: 9,
                letterSpacing: 0.3 * 9,
                color: MistralColors.muted,
                height: 1,
              ),
            ),
          ],
        ),
      ],
    );
  }
}

/// Mistral ThemeData for the Flutter apps. Light only (the homepage is
/// light-only); both the light and dark slots of MaterialApp point here so
/// the app never renders the old blue/indigo themes.
class MistralTheme {
  static ThemeData get light {
    const textTheme = TextTheme(
      displayLarge: TextStyle(
          fontFamily: 'packages/shared_core/Inter Tight', fontSize: 40, fontWeight: FontWeight.w600, letterSpacing: -1.0, color: MistralColors.ink, height: 1.2),
      displayMedium: TextStyle(
          fontFamily: 'packages/shared_core/Inter Tight', fontSize: 28, fontWeight: FontWeight.w600, letterSpacing: -0.7, color: MistralColors.ink, height: 1.25),
      headlineLarge: TextStyle(
          fontFamily: 'packages/shared_core/Inter Tight', fontSize: 24, fontWeight: FontWeight.w600, letterSpacing: -0.6, color: MistralColors.ink, height: 1.3),
      headlineMedium: TextStyle(
          fontFamily: 'packages/shared_core/Inter Tight', fontSize: 20, fontWeight: FontWeight.w600, letterSpacing: -0.5, color: MistralColors.ink, height: 1.3),
      titleLarge: TextStyle(
          fontFamily: 'packages/shared_core/Inter Tight', fontSize: 18, fontWeight: FontWeight.w600, letterSpacing: -0.45, color: MistralColors.ink, height: 1.35),
      titleMedium: TextStyle(
          fontFamily: 'packages/shared_core/Inter Tight', fontSize: 16, fontWeight: FontWeight.w600, letterSpacing: -0.4, color: MistralColors.ink, height: 1.4),
      titleSmall: TextStyle(
          fontFamily: 'packages/shared_core/Inter Tight', fontSize: 14, fontWeight: FontWeight.w600, letterSpacing: -0.35, color: MistralColors.ink, height: 1.4),
      bodyLarge: TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 16, color: MistralColors.ink2, height: 1.5),
      bodyMedium: TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 14, color: MistralColors.ink2, height: 1.5),
      bodySmall: TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 12, color: MistralColors.muted, height: 1.5),
      labelLarge: TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 14, fontWeight: FontWeight.w600, color: MistralColors.ink),
      labelMedium: TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 12, fontWeight: FontWeight.w600, color: MistralColors.ink),
      labelSmall: TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 11, fontWeight: FontWeight.w600, letterSpacing: 0.14 * 11, color: MistralColors.muted),
    );

    return ThemeData(
      brightness: Brightness.light,
      fontFamily: 'packages/shared_core/Inter',
      scaffoldBackgroundColor: MistralColors.bg,
      primaryColor: MistralColors.steel950,
      colorScheme: const ColorScheme.light(
        primary: MistralColors.steel950,
        onPrimary: Colors.white,
        primaryContainer: MistralColors.bgSoft,
        onPrimaryContainer: MistralColors.ink,
        secondary: MistralColors.orange,
        onSecondary: Colors.white,
        secondaryContainer: MistralColors.mint,
        onSecondaryContainer: MistralColors.greenDeep,
        surface: MistralColors.surface,
        onSurface: MistralColors.ink,
        surfaceContainerHighest: MistralColors.bgTert,
        onSurfaceVariant: MistralColors.muted,
        outline: MistralColors.line,
        outlineVariant: MistralColors.line,
        error: MistralColors.red,
        onError: Colors.white,
      ),
      textTheme: textTheme,
      appBarTheme: const AppBarTheme(
        backgroundColor: MistralColors.bg,
        foregroundColor: MistralColors.ink,
        elevation: 0,
        scrolledUnderElevation: 0,
        centerTitle: false,
        titleTextStyle: TextStyle(
            fontFamily: 'packages/shared_core/Inter Tight',
            fontSize: 20, fontWeight: FontWeight.w600, letterSpacing: -0.5, color: MistralColors.ink),
      ),
      bottomNavigationBarTheme: const BottomNavigationBarThemeData(
        backgroundColor: MistralColors.surface,
        selectedItemColor: MistralColors.steel950,
        unselectedItemColor: MistralColors.muted,
        elevation: 0,
        type: BottomNavigationBarType.fixed,
        showSelectedLabels: true,
        showUnselectedLabels: true,
      ),
      cardTheme: CardThemeData(
        color: MistralColors.surface,
        elevation: 0,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(12),
          side: const BorderSide(color: MistralColors.line),
        ),
      ),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: MistralColors.surface,
        contentPadding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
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
        errorBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(6),
          borderSide: const BorderSide(color: MistralColors.red),
        ),
        focusedErrorBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(6),
          borderSide: const BorderSide(color: MistralColors.red, width: 1.5),
        ),
        hintStyle: const TextStyle(fontFamily: 'packages/shared_core/Inter', color: MistralColors.muted),
        labelStyle: const TextStyle(fontFamily: 'packages/shared_core/Inter', color: MistralColors.ink2),
      ),
      elevatedButtonTheme: ElevatedButtonThemeData(
        style: ElevatedButton.styleFrom(
          backgroundColor: MistralColors.steel950,
          foregroundColor: Colors.white,
          minimumSize: const Size(0, 48),
          padding: const EdgeInsets.symmetric(horizontal: 16),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(6)),
          textStyle: const TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 15, fontWeight: FontWeight.w600, letterSpacing: 0.5),
        ),
      ),
      outlinedButtonTheme: OutlinedButtonThemeData(
        style: OutlinedButton.styleFrom(
          foregroundColor: MistralColors.ink,
          minimumSize: const Size(0, 48),
          padding: const EdgeInsets.symmetric(horizontal: 16),
          side: const BorderSide(color: MistralColors.line),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(6)),
          textStyle: const TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 15, fontWeight: FontWeight.w600, letterSpacing: 0.5),
        ),
      ),
      textButtonTheme: TextButtonThemeData(
        style: TextButton.styleFrom(
          foregroundColor: MistralColors.ink,
          textStyle: const TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 14, fontWeight: FontWeight.w600),
        ),
      ),
      chipTheme: ChipThemeData(
        backgroundColor: MistralColors.surface,
        selectedColor: MistralColors.steel950,
        labelStyle: const TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 12, fontWeight: FontWeight.w600, color: MistralColors.ink),
        secondaryLabelStyle: const TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 12, fontWeight: FontWeight.w600, color: Colors.white),
        side: const BorderSide(color: MistralColors.line),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(999)),
        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
      ),
      snackBarTheme: const SnackBarThemeData(
        backgroundColor: MistralColors.steel950,
        contentTextStyle: TextStyle(fontFamily: 'packages/shared_core/Inter', color: Colors.white, fontSize: 14),
        behavior: SnackBarBehavior.floating,
        shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.all(Radius.circular(6))),
      ),
      dividerTheme: const DividerThemeData(color: MistralColors.line, thickness: 1),
      navigationBarTheme: const NavigationBarThemeData(
        backgroundColor: MistralColors.surface,
        indicatorColor: MistralColors.bgSoft,
        labelTextStyle: WidgetStatePropertyAll(
            TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 12, fontWeight: FontWeight.w600, color: MistralColors.ink)),
        iconTheme: WidgetStatePropertyAll(IconThemeData(color: MistralColors.ink)),
      ),
      floatingActionButtonTheme: const FloatingActionButtonThemeData(
        backgroundColor: MistralColors.steel950,
        foregroundColor: Colors.white,
        elevation: 0,
        shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.all(Radius.circular(12))),
      ),
      dialogTheme: const DialogThemeData(
        backgroundColor: MistralColors.surface,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.all(Radius.circular(12)),
          side: BorderSide(color: MistralColors.line),
        ),
        titleTextStyle: TextStyle(
            fontFamily: 'packages/shared_core/Inter Tight',
            fontSize: 18, fontWeight: FontWeight.w600, color: MistralColors.ink),
        contentTextStyle: TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 14, color: MistralColors.ink2),
      ),
      progressIndicatorTheme: const ProgressIndicatorThemeData(
        color: MistralColors.orange,
        linearTrackColor: MistralColors.bgTert,
        circularTrackColor: MistralColors.bgTert,
      ),
      tabBarTheme: const TabBarThemeData(
        labelColor: MistralColors.ink,
        unselectedLabelColor: MistralColors.muted,
        indicatorColor: MistralColors.orange,
        labelStyle: TextStyle(fontFamily: 'packages/shared_core/Inter', fontSize: 14, fontWeight: FontWeight.w600),
      ),
      switchTheme: SwitchThemeData(
        thumbColor: WidgetStateProperty.resolveWith(
            (s) => s.contains(WidgetState.selected) ? Colors.white : MistralColors.muted),
        trackColor: WidgetStateProperty.resolveWith((s) =>
            s.contains(WidgetState.selected) ? MistralColors.steel950 : MistralColors.bgTert),
      ),
      checkboxTheme: CheckboxThemeData(
        fillColor: WidgetStateProperty.resolveWith((s) =>
            s.contains(WidgetState.selected) ? MistralColors.steel950 : null),
        checkColor: const WidgetStatePropertyAll(Colors.white),
        side: const BorderSide(color: MistralColors.line),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(6)),
      ),
      radioTheme: RadioThemeData(
        fillColor: WidgetStateProperty.resolveWith((s) =>
            s.contains(WidgetState.selected) ? MistralColors.steel950 : MistralColors.muted),
      ),
      popupMenuTheme: const PopupMenuThemeData(
        color: MistralColors.surface,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.all(Radius.circular(12)),
          side: BorderSide(color: MistralColors.line),
        ),
        textStyle: TextStyle(fontSize: 14, color: MistralColors.ink),
      ),
    );
  }
}
