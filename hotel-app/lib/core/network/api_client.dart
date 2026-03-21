import 'package:dio/dio.dart';
import 'package:hotel_app/core/constants/app_constants.dart';
import 'package:hotel_app/core/services/file_logger.dart';
import 'package:shared_preferences/shared_preferences.dart';

class ApiClient {
  final Dio _dio;
  final SharedPreferences _sharedPreferences;

  ApiClient(this._sharedPreferences)
      : _dio = Dio(
          BaseOptions(
            baseUrl: AppConstants.baseUrl,
            connectTimeout: const Duration(seconds: 30),
            receiveTimeout: const Duration(seconds: 30),
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
            },
          ),
        ) {
    _dio.interceptors.add(LogInterceptor(
      requestBody: true,
      responseBody: true,
    ));
    
    _dio.interceptors.add(InterceptorsWrapper(
      onRequest: (options, handler) {
        final token = _sharedPreferences.getString('auth_token');
        if (token != null) {
          options.headers['Authorization'] = 'Bearer $token';
        }
        FileLogger.log('Request: ${options.method} ${options.uri}', level: 'INFO');
        return handler.next(options);
      },
      onResponse: (response, handler) {
        FileLogger.log('Response: ${response.statusCode} ${response.requestOptions.uri}', level: 'INFO');
        return handler.next(response);
      },
      onError: (DioException e, handler) {
        FileLogger.log('API Error: ${e.message} ${e.requestOptions.uri}', error: e, level: 'ERROR');
        return handler.next(e);
      },
    ));
  }

  Dio get dio => _dio;
}
