import 'package:flutter/foundation.dart';

class AppConfig {
  // Backend base URL, from --dart-define=BASE_DOMAIN. Default is the live
  // API; local dev passes its own value (see customer_app/DEVELOPMENT.md).
  // Never ship a local-only URL as the default.
  static const String _rawBaseDomain = String.fromEnvironment(
    'BASE_DOMAIN',
    defaultValue: 'https://pixelgo.live',
  );

  static const String appEnv = String.fromEnvironment(
    'APP_ENV',
    defaultValue: 'production',
  );

  /// Effective base domain. On Android, `127.0.0.1`/`localhost` point at
  /// the emulator itself, not the dev machine — rewrite a local
  /// dart-define to the emulator host gateway (10.0.2.2). Web/desktop and
  /// release builds are untouched.
  static String get baseDomain {
    if (defaultTargetPlatform == TargetPlatform.android && !kIsWeb) {
      if (_rawBaseDomain == 'http://127.0.0.1:8000' ||
          _rawBaseDomain == 'http://localhost:8000') {
        return 'http://10.0.2.2:8000';
      }
    }
    return _rawBaseDomain;
  }

  static bool get isProduction => appEnv == 'production';
}
