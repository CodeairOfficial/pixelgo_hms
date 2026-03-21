import 'dart:async';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'core/router/app_router.dart';
import 'core/services/crash_reporting_service.dart';
import 'core/services/file_logger.dart';
import 'core/theme/app_theme.dart';
import 'features/auth/presentation/providers/auth_provider.dart';

void main() async {
  runZonedGuarded<Future<void>>(() async {
    WidgetsFlutterBinding.ensureInitialized();
    
    // Initialize crash reporting
    await CrashReportingService().init();

    // Catch Flutter errors
    FlutterError.onError = (FlutterErrorDetails details) {
      FlutterError.presentError(details);
      CrashReportingService().logError(details.exception, details.stack);
      FileLogger.log('Flutter Error: ${details.exception}', error: details.exception, stackTrace: details.stack, level: 'ERROR');
    };

    // Catch Platform dispatcher errors
    PlatformDispatcher.instance.onError = (error, stack) {
      CrashReportingService().logError(error, stack);
      FileLogger.log('Platform Error: $error', error: error, stackTrace: stack, level: 'ERROR');
      return true;
    };

    final sharedPreferences = await SharedPreferences.getInstance();

    runApp(ProviderScope(
      overrides: [
        sharedPreferencesProvider.overrideWithValue(sharedPreferences),
      ],
      child: const MyApp(),
    ));
  }, (error, stack) {
    CrashReportingService().logError(error, stack);
  });
}

class MyApp extends ConsumerWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final router = ref.watch(goRouterProvider);

    return ScreenUtilInit(
      designSize: const Size(375, 812),
      minTextAdapt: true,
      splitScreenMode: true,
      builder: (context, child) {
        return MaterialApp.router(
          title: 'Hotel Staff App',
          theme: AppTheme.lightTheme,
          routerConfig: router,
          debugShowCheckedModeBanner: false,
        );
      },
    );
  }
}
