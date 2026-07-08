class AppConfig {
  static const String baseDomain = String.fromEnvironment(
    'BASE_DOMAIN',
    defaultValue: 'https://pixelgo.live',
  );

  static const String appEnv = String.fromEnvironment(
    'APP_ENV',
    defaultValue: 'production',
  );

  static bool get isProduction => appEnv == 'production';
}
