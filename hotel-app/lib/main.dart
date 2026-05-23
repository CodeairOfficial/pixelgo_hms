import 'dart:async';
import 'package:flutter/material.dart';
import 'dart:ui';
import 'package:provider/provider.dart';
import 'dart:io';
import 'package:path_provider/path_provider.dart';
import 'package:permission_handler/permission_handler.dart';
import 'package:firebase_core/firebase_core.dart';
import 'core/api/api_client.dart';
import 'core/routes/app_router.dart';
import 'features/auth/providers/auth_provider.dart';
import 'features/guest/providers/cart_provider.dart';
import 'features/owner/providers/active_module_provider.dart';
import 'features/owner/providers/outlet_provider.dart';
import 'core/services/notification_service.dart';
import 'core/theme/theme_provider.dart';
import 'core/theme/app_themes.dart';

Future<void> _writeLog(String message) async {
  try {
    if (Platform.isAndroid) {
      // Use the standard application documents directory as a primary foolproof location
      // because Download folder might be heavily restricted in Android 11+ regardless of permissions
      final appDir = await getApplicationDocumentsDirectory();
      final appFile = File('${appDir.path}/PixelGo_log.txt');
      
      final timestamp = DateTime.now().toIso8601String();
      final logEntry = '[$timestamp] $message\n\n';
      
      // Write to internal app directory (always succeeds)
      await appFile.writeAsString(logEntry, mode: FileMode.append);

      // Attempt to write to public Download folder
      try {
        final directory = Directory('/storage/emulated/0/Download');
        if (await directory.exists()) {
          final file = File('${directory.path}/PixelGo_log.txt');
          await file.writeAsString(logEntry, mode: FileMode.append);
        }
      } catch (_) {
        // Ignore failure to write to public download
      }
      
      // Attempt to write to external fallback
      try {
        final fallbackDir = await getExternalStorageDirectory();
        if (fallbackDir != null) {
          final fallbackFile = File('${fallbackDir.path}/PixelGo_log.txt');
          await fallbackFile.writeAsString(logEntry, mode: FileMode.append);
        }
      } catch (_) {
        // Ignore failure to write to external
      }
    }
  } catch (e) {
    debugPrint('Failed to write log: $e');
  }
}

void main() async {
  // Ensure binding is initialized before anything else
  WidgetsFlutterBinding.ensureInitialized();
  
  try {
    await Firebase.initializeApp();
    await NotificationService().initialize();
  } catch (e) {
    debugPrint('Firebase not fully configured yet: $e');
  }

  // Set up unhandled error catchers before runZonedGuarded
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

    // Wire the 401 hook so the API layer can force a logout + redirect
    // without depending on Flutter widgets directly.
    ApiClient.onUnauthorized = () async {
      try {
        await authProvider.logout();
      } catch (e, stack) {
        _writeLog('UnauthorizedLogoutError: $e\nStack: $stack');
      }
      // GoRouter's redirect rule sends unauthenticated users to /login
      // automatically once authProvider notifies listeners.
    };

    runApp(
      MultiProvider(
        providers: [
          Provider(create: (_) => ApiClient()),
          ChangeNotifierProvider.value(value: authProvider),
          ChangeNotifierProvider(create: (_) => CartProvider()),
          ChangeNotifierProvider(create: (_) => ActiveModuleProvider()),
          ChangeNotifierProvider(create: (_) => OutletProvider()),
          ChangeNotifierProvider(create: (_) => ThemeProvider()),
        ],
        child: const PixelGoApp(),
      ),
    );
  }, (error, stack) {
    _writeLog('ZonedGuardedError: $error\nStack: $stack');
  });
}

class PixelGoApp extends StatefulWidget {
  const PixelGoApp({super.key});

  @override
  State<PixelGoApp> createState() => _PixelGoAppState();
}

class _PixelGoAppState extends State<PixelGoApp> {
  
  @override
  void initState() {
    super.initState();
    _requestPermissionsAndLog();
  }

  Future<void> _requestPermissionsAndLog() async {
    if (Platform.isAndroid) {
      try {
        // Proactively request permissions when the app UI first loads
        if (await Permission.manageExternalStorage.isDenied) {
          await Permission.manageExternalStorage.request();
        }
        if (await Permission.storage.isDenied) {
          await Permission.storage.request();
        }
        
        final appDir = await getApplicationDocumentsDirectory();
        _writeLog('App Started successfully. Permissions checked. Log stored safely at: ${appDir.path}/PixelGo_log.txt');
      } catch (e, stack) {
        _writeLog('Error requesting permissions: $e\nStack: $stack');
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Consumer<ThemeProvider>(
      builder: (context, themeProvider, child) {
        final isDarkMode = themeProvider.isDarkMode;
        
        return MaterialApp.router(
          title: 'PixelGo HMS',
          theme: AppThemes.lightTheme,
          darkTheme: AppThemes.darkTheme,
          themeMode: themeProvider.themeMode,
          routerConfig: router,
        );
      },
    );
  }
}
