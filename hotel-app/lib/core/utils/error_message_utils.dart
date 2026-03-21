import 'dart:io';
import 'package:dio/dio.dart';
import 'package:hotel_app/core/error/failures.dart';

class ErrorMessageUtils {
  static String generate(dynamic error) {
    if (error is ServerFailure) {
      return error.message;
    } else if (error is DioException) {
      if (error.type == DioExceptionType.connectionTimeout ||
          error.type == DioExceptionType.receiveTimeout ||
          error.type == DioExceptionType.sendTimeout) {
        return 'Connection timed out. Please check your internet.';
      } else if (error.type == DioExceptionType.connectionError) {
        return 'No internet connection.';
      } else if (error.response != null) {
        return error.response?.data['message']?.toString() ?? 'Server error occurred.';
      }
    } else if (error is SocketException) {
      return 'No internet connection.';
    }
    return 'An unexpected error occurred. Please try again.';
  }
}
