import 'dart:io';
import 'dart:async';
import 'package:flutter/foundation.dart';
import 'package:path_provider/path_provider.dart';
import 'package:intl/intl.dart';

class CrashReportingService {
  static final CrashReportingService _instance = CrashReportingService._internal();

  factory CrashReportingService() {
    return _instance;
  }

  CrashReportingService._internal();

  Future<void> init() async {
    // Any initialization if needed
  }

  Future<void> logError(dynamic error, StackTrace? stackTrace) async {
    debugPrint('Caught error: $error');
    if (stackTrace != null) {
      debugPrint('Stack trace: $stackTrace');
    }

    try {
      final Directory? directory;
      if (Platform.isAndroid) {
        directory = await getExternalStorageDirectory();
      } else {
        directory = await getApplicationDocumentsDirectory();
      }

      if (directory != null) {
        final String timestamp = DateFormat('yyyy-MM-dd_HH-mm-ss').format(DateTime.now());
        final File file = File('${directory.path}/crash_log_$timestamp.txt');
        
        final String logContent = '''
Timestamp: $timestamp
Error: $error
StackTrace:
$stackTrace
''';

        await file.writeAsString(logContent);
        debugPrint('Crash log written to: ${file.path}');
      }
    } catch (e) {
      debugPrint('Failed to write crash log: $e');
    }
  }
}
