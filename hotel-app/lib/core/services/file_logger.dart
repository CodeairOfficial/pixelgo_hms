import 'dart:io';
import 'package:intl/intl.dart';
import 'package:logger/logger.dart';
import 'package:path_provider/path_provider.dart';
import 'package:permission_handler/permission_handler.dart';

class FileLogger {
  static final Logger _logger = Logger(
    printer: PrettyPrinter(
      methodCount: 0,
      errorMethodCount: 8,
      lineLength: 120,
      colors: true,
      printEmojis: true,
      printTime: true,
    ),
  );

  static Future<void> log(String message, {dynamic error, StackTrace? stackTrace, String level = 'INFO'}) async {
    // Print to console
    if (level == 'ERROR') {
      _logger.e(message, error: error, stackTrace: stackTrace);
    } else {
      _logger.i(message);
    }

    // Write to file
    try {
      await _writeToFile(message, error: error, stackTrace: stackTrace, level: level);
    } catch (e) {
      print('Failed to write log to file: $e');
    }
  }

  static Future<void> _writeToFile(String message, {dynamic error, StackTrace? stackTrace, required String level}) async {
    if (Platform.isAndroid) {
      if (await Permission.storage.request().isGranted || 
          await Permission.manageExternalStorage.request().isGranted) {
        
        // Try to get external storage directory
        final directory = Directory('/storage/emulated/0/Download/HotelAppLogs');
        if (!await directory.exists()) {
          await directory.create(recursive: true);
        }

        final now = DateTime.now();
        final dateStr = DateFormat('yyyy-MM-dd').format(now);
        final timeStr = DateFormat('HH:mm:ss').format(now);
        final file = File('${directory.path}/log_$dateStr.txt');

        final logEntry = StringBuffer();
        logEntry.writeln('[$timeStr] [$level] $message');
        if (error != null) {
          logEntry.writeln('Error: $error');
        }
        if (stackTrace != null) {
          logEntry.writeln('StackTrace: $stackTrace');
        }
        logEntry.writeln('--------------------------------------------------');

        await file.writeAsString(logEntry.toString(), mode: FileMode.append);
      }
    }
  }
}
