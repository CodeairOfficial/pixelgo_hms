import 'dart:async';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:flutter_localizations/flutter_localizations.dart';
import 'package:provider/provider.dart';
import 'dart:io';
import 'package:permission_handler/permission_handler.dart';
import 'package:firebase_core/firebase_core.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/notification_service.dart';
import 'package:shared_core/core/services/log_service.dart';
import 'package:shared_core/core/theme/theme_provider.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import 'package:shared_core/core/providers/scope_provider.dart';
import 'package:shared_core/core/providers/permission_provider.dart';
import 'package:shared_core/core/services/offline_outbox_service.dart';
import 'core/routes/app_router.dart';
import 'features/auth/providers/auth_provider.dart';
import 'features/staff/auth/providers/staff_auth_provider.dart';
import 'features/owner/providers/active_module_provider.dart';
import 'features/owner/providers/outlet_provider.dart';
import 'features/owner/guests/providers/guest_provider.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  
  // Initialize the persistent logging system
  await LogService.instance.init();

  // Initialize offline outbox queue for front desk & POS resilience (Phase 6)
  await OfflineOutboxService().init();
  
  // Firebase: Android/iOS read their platform config files. Web has no
  // firebase_options.dart (no web app registered in the Firebase project
  // yet — see FLUTTER-WORK-LOG.md F-4), so Firebase is skipped on web
  // instead of failing inside the try/catch on every boot.
  if (!kIsWeb) {
    try {
      await Firebase.initializeApp();
      await NotificationService().initialize();
    } catch (e, stack) {
      LogService.instance.logError('Firebase/Notification Init Error', tag: 'SYSTEM', error: e, stackTrace: stack);
    }
  } else {
    LogService.instance.logInfo('Firebase skipped on web: firebase_options.dart is missing (no web app in Firebase project pixelgohms yet).', tag: 'SYSTEM');
  }

  FlutterError.onError = (FlutterErrorDetails details) {
    FlutterError.presentError(details);
    LogService.instance.logError(
      'Flutter UI Error: ${details.exceptionAsString()}',
      tag: 'UI',
      error: details.exception,
      stackTrace: details.stack,
    );
  };

  PlatformDispatcher.instance.onError = (error, stack) {
    LogService.instance.logError(
      'Platform Error: $error',
      tag: 'PLATFORM',
      error: error,
      stackTrace: stack,
    );
    return true;
  };

  runZonedGuarded(() async {
    final authProvider = AuthProvider();
    try {
      await authProvider.checkAuth();
    } catch (e, stack) {
      LogService.instance.logError('Auth Check Failure', tag: 'AUTH', error: e, stackTrace: stack);
    }

    ApiClient.onUnauthorized = () async {
      try {
        await authProvider.logout();
      } catch (e, stack) {
        LogService.instance.logError('Session Expiration Logout Failure', tag: 'AUTH', error: e, stackTrace: stack);
      }
    };

    // Sprint 9.1 — locale provider loads the persisted language before
    // the first frame so vendors who set Hindi/Tamil keep it after restart.
    final localeProvider = LocaleProvider();
    await localeProvider.bootstrap();

    runApp(
      MultiProvider(
        providers: [
          Provider(create: (_) => ApiClient()),
          ChangeNotifierProvider.value(value: authProvider),
          // Group 8 (FA-338): the staff shell needs its provider.
          ChangeNotifierProvider(create: (_) => StaffAuthProvider()),
          ChangeNotifierProvider(create: (_) => ScopeProvider()),
          ChangeNotifierProvider(create: (_) => PermissionProvider()),
          ChangeNotifierProvider(create: (_) => ActiveModuleProvider()),
          ChangeNotifierProvider(create: (_) => OutletProvider()),
          ChangeNotifierProvider(create: (_) => GuestProvider()),
          ChangeNotifierProvider(create: (_) => ThemeProvider()),
          ChangeNotifierProvider.value(value: localeProvider),
        ],
        child: const PixelGoVendorApp(),
      ),
    );
  }, (error, stack) {
    LogService.instance.logError('Unhandled Zoned Guarded Error', tag: 'SYSTEM', error: error, stackTrace: stack);
  });
}

class PixelGoVendorApp extends StatefulWidget {
  const PixelGoVendorApp({super.key});

  @override
  State<PixelGoVendorApp> createState() => _PixelGoVendorAppState();
}

class _PixelGoVendorAppState extends State<PixelGoVendorApp> {
  StreamSubscription? _notifSubscription;
  
  @override
  void initState() {
    super.initState();
    _requestPermissionsAndLog();
    _setupNotificationListener();
  }

  void _setupNotificationListener() {
    _notifSubscription = NotificationService.onClickNotification.stream.listen((data) async {
      // B4: notification deep links switch scope first, then navigate.
      // The server puts property_id / outlet_id / route in the FCM data
      // payload (NotificationService::notifyRoleScope). Only allowlisted
      // in-app routes are followed; anything else falls through to the
      // legacy action handling below.
      final propertyId = int.tryParse(data['property_id']?.toString() ?? '');
      final outletId = int.tryParse(data['outlet_id']?.toString() ?? '');
      final route = data['route']?.toString();
      const allowedRoutes = {
        '/owner/notifications',
        '/dashboard',
        '/staff/dashboard',
        '/owner/audit-logs',
        '/owner/aggregated-dashboard',
        '/owner/night-audit',
        '/owner/guests',
      };
      if ((propertyId != null && propertyId > 0) || (outletId != null && outletId > 0)) {
        if (mounted) {
          try {
            await context.read<ScopeProvider>().switchScope(
              propertyId: propertyId,
              outletId: outletId,
            );
          } catch (e, stack) {
            LogService.instance.logError('Deep-link scope switch failed', tag: 'NOTIF', error: e, stackTrace: stack);
          }
        }
      }
      if (route != null && allowedRoutes.contains(route)) {
        router.push(route);
        return;
      }

      final action = data['app_click_action']?.toString();
      if (action == 'BOOKINGS' || action == 'TRANSACTIONS') {
        router.push('/owner/notifications');
      }
    });
  }

  @override
  void dispose() {
    _notifSubscription?.cancel();
    super.dispose();
  }

  Future<void> _requestPermissionsAndLog() async {
    try {
      if (Platform.isAndroid) {
        if (await Permission.storage.isDenied) {
          await Permission.storage.request();
        }
      }
      LogService.instance.logInfo('App started successfully', tag: 'SYSTEM');
    } catch (e, stack) {
      LogService.instance.logError('Error requesting permissions', tag: 'SYSTEM', error: e, stackTrace: stack);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Consumer2<ThemeProvider, LocaleProvider>(
      builder: (context, themeProvider, localeProvider, child) {
        return InheritedLocaleProvider(
          provider: localeProvider,
          child: MaterialApp.router(
            title: 'PixelGo Vendor/Staff',
            // Mistral theme (same as the customer app and the homepage):
            // light only, both slots point here so the old dark theme
            // never renders.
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
