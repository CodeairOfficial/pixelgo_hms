import 'dart:async';
import 'package:flutter/material.dart';
import 'package:flutter_localizations/flutter_localizations.dart';
import 'dart:ui';
import 'package:provider/provider.dart';
import 'dart:io';
import 'package:path_provider/path_provider.dart';
import 'package:permission_handler/permission_handler.dart';
import 'package:firebase_core/firebase_core.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/notification_service.dart';
import 'package:shared_core/core/theme/theme_provider.dart';
import 'package:shared_core/core/theme/app_themes.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import 'core/routes/app_router.dart';
import 'features/auth/providers/auth_provider.dart';
import 'features/guest/providers/cart_provider.dart';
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
  
  try {
    await Firebase.initializeApp();
    await NotificationService().initialize();
  } catch (e) {
    debugPrint('Firebase not fully configured yet: $e');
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

    runApp(
      MultiProvider(
        providers: [
          Provider(create: (_) => ApiClient()),
          ChangeNotifierProvider.value(value: authProvider),
          ChangeNotifierProvider(create: (_) => DiscoveryProvider()),
          ChangeNotifierProvider(create: (_) => BookingLookupProvider()),
          ChangeNotifierProvider(create: (_) => CartProvider()),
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
  
  @override
  void initState() {
    super.initState();
    _requestPermissionsAndLog();
    _setupNotificationListener();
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
    return Consumer2<ThemeProvider, LocaleProvider>(
      builder: (context, themeProvider, localeProvider, child) {
        // Sprint 9.1 — vernacular UI: en + hi + ta seeded. Add to
        // AppStrings.supportedLocales to extend.
        return InheritedLocaleProvider(
          provider: localeProvider,
          child: MaterialApp.router(
            title: 'PixelGo Guest',
            theme: AppThemes.lightTheme,
            darkTheme: AppThemes.darkTheme,
            themeMode: themeProvider.themeMode,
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
