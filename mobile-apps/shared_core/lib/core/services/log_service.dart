import 'dart:async';
import 'dart:io';
import 'package:flutter/foundation.dart';
import 'package:flutter/material.dart';
import 'package:path_provider/path_provider.dart';

class LogService {
  LogService._privateConstructor();
  static final LogService instance = LogService._privateConstructor();

  static const String _logFileName = 'app_errors.log';
  static const String _backupLogFileName = 'app_errors.log.1';
  static const int _maxFileSizeBytes = 500 * 1024; // 500 KB

  File? _logFile;
  File? _backupLogFile;
  final List<String> _pendingLogs = [];
  bool _isWriting = false;
  
  // Track current route for contextual debugging
  String currentRoute = 'Unknown';

  Future<void> init() async {
    // Web has no application-documents directory (path_provider throws
    // MissingPluginException there); file logging is skipped on web and
    // logs stay in memory only (see _processQueue).
    if (kIsWeb) return;
    try {
      final directory = await getApplicationDocumentsDirectory();
      _logFile = File('${directory.path}/$_logFileName');
      _backupLogFile = File('${directory.path}/$_backupLogFileName');

      // Write an initial boot log
      await logInfo('--- App started / LogService initialized ---', tag: 'SYSTEM');
    } catch (e) {
      debugPrint('Error initializing LogService: $e');
    }
  }

  Future<void> logInfo(String message, {String tag = 'INFO'}) async {
    _enqueueLog('INFO', tag, message);
  }

  Future<void> logWarning(String message, {String tag = 'WARNING'}) async {
    _enqueueLog('WARNING', tag, message);
  }

  Future<void> logError(
    String message, {
    String tag = 'ERROR',
    dynamic error,
    StackTrace? stackTrace,
  }) async {
    var fullMessage = message;
    if (error != null) {
      fullMessage += '\nException: $error';
    }
    if (stackTrace != null) {
      fullMessage += '\nStackTrace:\n$stackTrace';
    }
    _enqueueLog('ERROR', tag, fullMessage);
  }

  void _enqueueLog(String level, String tag, String message) {
    final timestamp = DateTime.now().toIso8601String();
    final formattedLog = '[$timestamp] [$level] [$tag] [Screen: $currentRoute]\n$message\n----------------------------------------\n';
    
    // Always print to console in debug mode
    if (kDebugMode) {
      print(formattedLog);
    }
    
    _pendingLogs.add(formattedLog);
    _processQueue();
  }

  Future<void> _processQueue() async {
    if (_isWriting || _pendingLogs.isEmpty) return;
    _isWriting = true;

    try {
      // Web has no application-documents directory: path_provider throws
      // MissingPluginException there. The old code re-queued the failed
      // entry forever (the finally block re-invoked _processQueue while
      // the entry was still pending), which spun the event loop and
      // wedged the whole web app before its first frame (renderer ~80%
      // CPU, no frame, CDP evaluate starved; 447 identical
      // MissingPluginException prints in 75s). On web, keep logs in
      // memory only.
      if (kIsWeb) {
        _pendingLogs.clear();
        return;
      }

      if (_logFile == null) {
        final directory = await getApplicationDocumentsDirectory();
        _logFile = File('${directory.path}/$_logFileName');
        _backupLogFile = File('${directory.path}/$_backupLogFileName');
      }

      while (_pendingLogs.isNotEmpty) {
        final log = _pendingLogs.removeAt(0);
        await _rotateIfNeeded();
        await _logFile!.writeAsString(log, mode: FileMode.append, flush: true);
      }
    } catch (e) {
      debugPrint('Error writing log to file: $e');
      // Drop the failed batch: re-queueing it unconditionally used to
      // spin forever when file setup itself failed (web).
      _pendingLogs.clear();
    } finally {
      _isWriting = false;
      // If new logs were added while writing, process them
      if (_pendingLogs.isNotEmpty) {
        _processQueue();
      }
    }
  }

  Future<void> _rotateIfNeeded() async {
    try {
      if (_logFile == null || !await _logFile!.exists()) return;

      final length = await _logFile!.length();
      if (length >= _maxFileSizeBytes) {
        if (_backupLogFile != null) {
          if (await _backupLogFile!.exists()) {
            await _backupLogFile!.delete();
          }
          await _logFile!.rename(_backupLogFile!.path);
        }
        // Recreate clean file
        await _logFile!.create();
      }
    } catch (e) {
      debugPrint('Error rotating log files: $e');
    }
  }

  Future<String> getLogs() async {
    try {
      final directory = await getApplicationDocumentsDirectory();
      final logFile = File('${directory.path}/$_logFileName');
      final backupFile = File('${directory.path}/$_backupLogFileName');
      
      var contents = '';
      if (backupFile.existsSync()) {
        contents += '=== BACKUP LOGS (Older) ===\n';
        contents += await backupFile.readAsString();
        contents += '\n=== CURRENT LOGS (Newer) ===\n';
      }
      if (logFile.existsSync()) {
        contents += await logFile.readAsString();
      } else {
        contents += 'No logs recorded yet.';
      }
      return contents;
    } catch (e) {
      return 'Error reading logs: $e';
    }
  }

  Future<void> clearLogs() async {
    try {
      final directory = await getApplicationDocumentsDirectory();
      final logFile = File('${directory.path}/$_logFileName');
      final backupFile = File('${directory.path}/$_backupLogFileName');

      if (logFile.existsSync()) {
        await logFile.delete();
      }
      if (backupFile.existsSync()) {
        await backupFile.delete();
      }
      
      await logInfo('Logs cleared.', tag: 'SYSTEM');
    } catch (e) {
      debugPrint('Error clearing logs: $e');
    }
  }
}

class LoggingNavigatorObserver extends NavigatorObserver {
  @override
  void didPush(Route<dynamic> route, Route<dynamic>? previousRoute) {
    super.didPush(route, previousRoute);
    _updateRoute(route);
  }

  @override
  void didReplace({Route<dynamic>? newRoute, Route<dynamic>? oldRoute}) {
    super.didReplace(newRoute: newRoute, oldRoute: oldRoute);
    if (newRoute != null) _updateRoute(newRoute);
  }

  @override
  void didPop(Route<dynamic> route, Route<dynamic>? previousRoute) {
    super.didPop(route, previousRoute);
    if (previousRoute != null) _updateRoute(previousRoute);
  }

  void _updateRoute(Route<dynamic> route) {
    final routeName = route.settings.name ?? route.settings.arguments?.toString() ?? route.toString();
    LogService.instance.currentRoute = routeName;
    LogService.instance.logInfo('Navigated to $routeName', tag: 'NAVIGATION');
  }
}

