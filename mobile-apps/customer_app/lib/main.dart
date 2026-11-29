import 'dart:async';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:flutter_localizations/flutter_localizations.dart';
import 'dart:ui';
import 'package:provider/provider.dart';
import 'dart:io';
import 'package:path_provider/path_provider.dart';
import 'package:permission_handler/permission_handler.dart';
import 'package:app_links/app_links.dart';
import 'package:firebase_core/firebase_core.dart';
import 'package:shared_core/core/services/deep_link_service.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/notification_service.dart';
import 'package:shared_core/core/theme/theme_provider.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import 'core/routes/app_router.dart';
import 'features/auth/providers/auth_provider.dart';
import 'features/guest/providers/discovery_provider.dart';
import 'features/guest/providers/booking_lookup_provider.dart';

Future<void> _writeLog(String message) async {
  try {
    if (Platform.isAndroid) {
      final appDir = await getApplicationDocumentsDirectory();
      final appFile = File('${appDir.path}/PixelGo_customer_log.txt');
      final timestamp = DateTime.now().toIso8601String();
      final logEntry = '[$timestamp] $message\n\n';
      await appFile.writeAsString(logEntry, mode: FileMode.append);
    }
  } catch (e) {
    debugPrint('Failed to write log: $e');
  }
}

void main() async {
  WidgetsFlutterBinding.ensureInitialized();

  // Firebase: Android/iOS read their platform config files. Web has no
  // firebase_options.dart (no web app registered in the Firebase project
  // yet — see FLUTTER-WORK-LOG.md F-4), so Firebase is skipped on web
  // instead of failing silently inside the try/catch.
  if (!kIsWeb) {
    try {
      await Firebase.initializeApp();
      await NotificationService().initialize();
    } catch (e) {
      debugPrint('Firebase not fully configured yet: $e');
    }
  } else {
    debugPrint('Firebase skipped on web: firebase_options.dart is missing (no web app in Firebase project pixelgohms yet).');
  }

  FlutterError.onError = (FlutterErrorDetails details) {
    FlutterError.presentError(details);
    _writeLog('FlutterError: ${details.exceptionAsString()}\nStack: ${details.stack}');
  };

  PlatformDispatcher.instance.onError = (error, stack) {
    _writeLog('PlatformError: $error\nStack: $stack');
    return true;
  };

  runZonedGuarded(() async {
    final authProvider = AuthProvider();
    try {
      await authProvider.checkAuth();
      // A stored token may belong to an unverified guest: probe so the
      // router can send them to the verification flow instead of a
      // dashboard whose authed calls all fail with 'unverified'.
      await authProvider.probeVerification();
    } catch (e, stack) {
      _writeLog('AuthCheckError: $e\nStack: $stack');
    }

    ApiClient.onUnauthorized = () async {
      try {
        await authProvider.logout();
      } catch (e, stack) {
        _writeLog('UnauthorizedLogoutError: $e\nStack: $stack');
      }
    };

    // Sprint 9.1 — locale provider is bootstrapped before runApp so the
    // first frame already shows the user's preferred language.
    final localeProvider = LocaleProvider();
    await localeProvider.bootstrap();

    // Discovery state (city, last search, last viewed) is restored before
    // the first frame so home renders from it without a network round-trip.
    final discoveryProvider = DiscoveryProvider();
    await discoveryProvider.bootstrap();

    // S4-20: persisted active/saved bookings load once at startup, so
    // My Stay shows the active booking without a pull-to-refresh.
    final bookingLookupProvider = BookingLookupProvider();
    await bookingLookupProvider.loadSavedBookings();
    // ignore: discarded_futures
    discoveryProvider.fetchUpcomingBooking();

    runApp(
      MultiProvider(
        providers: [
          Provider(create: (_) => ApiClient()),
          ChangeNotifierProvider.value(value: authProvider),
          ChangeNotifierProvider.value(value: discoveryProvider),
          ChangeNotifierProvider.value(value: bookingLookupProvider),
          ChangeNotifierProvider(create: (_) => ThemeProvider()),
          ChangeNotifierProvider.value(value: localeProvider),
        ],
        child: const PixelGoCustomerApp(),
      ),
    );
  }, (error, stack) {
    _writeLog('ZonedGuardedError: $error\nStack: $stack');
  });
}

class PixelGoCustomerApp extends StatefulWidget {
  const PixelGoCustomerApp({super.key});

  @override
  State<PixelGoCustomerApp> createState() => _PixelGoCustomerAppState();
}

class _PixelGoCustomerAppState extends State<PixelGoCustomerApp> {
  StreamSubscription? _notifSubscription;
  StreamSubscription<Uri>? _linkSubscription;
  late final AppLinks _appLinks;

  @override
  void initState() {
    super.initState();
    _requestPermissionsAndLog();
    _setupNotificationListener();
    _setupDeepLinkListener();
  }

  // S4-12: cold start + warm links route through DeepLinkService into
  // go_router. Unknown links are ignored (app stays on its current page).
  Future<void> _setupDeepLinkListener() async {
    _appLinks = AppLinks();
    try {
      final initial = await _appLinks.getInitialLink();
      if (initial != null) _routeDeepLink(initial.toString());
    } catch (e) {
      debugPrint('Deep link initial check failed: $e');
    }
    _linkSubscription = _appLinks.uriLinkStream.listen(
      (uri) => _routeDeepLink(uri.toString()),
      onError: (Object e) => debugPrint('Deep link stream error: $e'),
    );
  }

  void _routeDeepLink(String link) {
    final route = DeepLinkService.parseToRoute(link);
    if (route != null) router.push(route);
  }

  void _setupNotificationListener() {
    _notifSubscription = NotificationService.onClickNotification.stream.listen((data) {
      final action = data['app_click_action']?.toString();
      if (action == 'BOOKINGS') {
        router.push('/guest/bookings');
      }
    });
  }

  @override
  void dispose() {
    _notifSubscription?.cancel();
    _linkSubscription?.cancel();
    super.dispose();
  }

  Future<void> _requestPermissionsAndLog() async {
    if (Platform.isAndroid) {
      try {
        if (await Permission.storage.isDenied) {
          await Permission.storage.request();
        }
        final appDir = await getApplicationDocumentsDirectory();
        _writeLog('App Started successfully. Log stored safely at: ${appDir.path}/PixelGo_customer_log.txt');
      } catch (e, stack) {
        _writeLog('Error requesting permissions: $e\nStack: $stack');
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Consumer<LocaleProvider>(
      builder: (context, localeProvider, child) {
        // Sprint 9.1 — vernacular UI: en + hi + ta seeded. Add to
        // AppStrings.supportedLocales to extend.
        return InheritedLocaleProvider(
          provider: localeProvider,
          child: MaterialApp.router(
            title: 'PixelGo Guest',
            // Mistral theme, light only (the homepage is light-only).
            // ThemeProvider is kept for settings but no longer switches
            // the app theme: both slots point at the Mistral light theme.
            theme: MistralTheme.light,
            darkTheme: MistralTheme.light,
            themeMode: ThemeMode.light,
            routerConfig: router,
            debugShowCheckedModeBanner: false,
            locale: localeProvider.locale,
            supportedLocales: AppStrings.supportedLocales,
            localizationsDelegates: const [
              GlobalMaterialLocalizations.delegate,
              GlobalWidgetsLocalizations.delegate,
              GlobalCupertinoLocalizations.delegate,
            ],
          ),
        );
      },
    );
  }
}
