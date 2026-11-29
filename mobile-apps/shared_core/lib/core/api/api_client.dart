import 'dart:async';
import 'dart:collection';
import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import '../config/app_config.dart';
import '../services/log_service.dart';

/// Raised when a 401 is returned. Callers may catch this to suppress
/// duplicate snackbars while the global router redirects to /login.
class UnauthorizedException implements Exception {
  final String message;
  UnauthorizedException([this.message = 'Session expired']);
  @override
  String toString() => message;
}

class ApiClient {
  static String get baseDomain => AppConfig.baseDomain;
  final _storage = const FlutterSecureStorage();

  /// Called when the API returns 401. The app shell wires this to clear
  /// auth state + redirect to /login. Kept as a static hook so the
  /// ApiClient itself stays free of Flutter/Provider imports.
  static Future<void> Function()? onUnauthorized;

  Future<String> _getBaseUrl() async {
    final roleStr = await _storage.read(key: 'user_role');
    if (roleStr == 'admin') return '$baseDomain/api/admin';
    if (roleStr == 'guest') return '$baseDomain/api';
    if (roleStr == 'staff') return '$baseDomain/api/staff';
    return '$baseDomain/api/owner'; // default
  }

  Future<Map<String, String>> _getHeaders() async {
    final token = await _storage.read(key: 'auth_token');
    final activeHotelId = await _storage.read(key: 'active_hotel_id');
    final activePropertyId = await _storage.read(key: 'active_property_id');
    final activeOutletId = await _storage.read(key: 'active_outlet_id');
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'User-Agent': 'PixelGo-HMS-App',
      if (token != null) 'Authorization': 'Bearer $token',
      // X-Outlet-Id and X-Property-Id are the canonical scope keys
      if (activeOutletId != null && activeOutletId.isNotEmpty) 'X-Outlet-Id': activeOutletId,
      if (activePropertyId != null && activePropertyId.isNotEmpty) 'X-Property-Id': activePropertyId,
      if (activeHotelId != null && activeHotelId.isNotEmpty) 'X-Hotel-Id': activeHotelId,
    };
  }

  Future<Map<String, String>> _getMultipartHeaders() async {
    final headers = await _getHeaders();
    headers.remove('Content-Type');
    return headers;
  }

  Future<String?> getCurrentPropertyId() async {
    return _storage.read(key: 'active_property_id');
  }

  Future<void> setCurrentPropertyId(String? propertyId) async {
    if (propertyId == null || propertyId.isEmpty) {
      await _storage.delete(key: 'active_property_id');
      await _storage.delete(key: 'active_hotel_id');
    } else {
      await _storage.write(key: 'active_property_id', value: propertyId);
      await _storage.write(key: 'active_hotel_id', value: propertyId);
    }
  }

  Future<String?> getCurrentOutletId() async {
    return _storage.read(key: 'active_outlet_id');
  }

  Future<void> setCurrentOutletId(String? outletId) async {
    if (outletId == null || outletId.isEmpty) {
      await _storage.delete(key: 'active_outlet_id');
    } else {
      await _storage.write(key: 'active_outlet_id', value: outletId);
    }
  }

  Future<T> _withTimeout<T>(Future<T> future) async {
    try {
      return await future.timeout(const Duration(seconds: 15));
    } on TimeoutException catch (e, st) {
      LogService.instance.logError('Network request timeout (15s)', tag: 'API', error: e, stackTrace: st);
      throw Exception('Connection timeout. Please check your internet connection.');
    } on SocketException catch (e, st) {
      LogService.instance.logError('Network socket exception (No internet)', tag: 'API', error: e, stackTrace: st);
      throw Exception('No internet connection. Please verify your connection.');
    } catch (e, st) {
      LogService.instance.logError('Unhandled network connection error', tag: 'API', error: e, stackTrace: st);
      rethrow;
    }
  }

  Future<dynamic> get(String endpoint) async {
    final baseUrl = await _getBaseUrl();
    final response = await _withTimeout(http.get(
      Uri.parse('$baseUrl$endpoint'),
      headers: await _getHeaders(),
    ));
    return _processResponse(response);
  }

  /// Public (unauthenticated) endpoints live only under `/api` — never under
  /// a role base. [_getBaseUrl] defaults to `/api/owner` when no role is
  /// stored, so calling a public endpoint through [get]/[post] 404s for
  /// every logged-out user. Use these for `public/*`, `general-setting`,
  /// `bookings/lookup` and any other role-independent path.
  Future<dynamic> getPublic(String endpoint) async {
    final path = endpoint.startsWith('/') ? endpoint.substring(1) : endpoint;
    final response = await _withTimeout(http.get(
      Uri.parse('$baseDomain/api/$path'),
      headers: await _getHeaders(),
    ));
    return _processResponse(response);
  }

  Future<dynamic> postPublic(String endpoint, Map<String, dynamic> data) async {
    final path = endpoint.startsWith('/') ? endpoint.substring(1) : endpoint;
    final response = await _withTimeout(http.post(
      Uri.parse('$baseDomain/api/$path'),
      headers: await _getHeaders(),
      body: jsonEncode(data),
    ));
    return _processResponse(response);
  }

  Future<dynamic> post(String endpoint, Map<String, dynamic> data) async {
    final baseUrl = await _getBaseUrl();
    final response = await _withTimeout(http.post(
      Uri.parse('$baseUrl$endpoint'),
      headers: await _getHeaders(),
      body: jsonEncode(data),
    ));
    return _processResponse(response);
  }

  Future<dynamic> postRaw(String path, Map<String, dynamic> data,
      {Map<String, String>? extraHeaders}) async {
    final headers = await _getHeaders();
    if (extraHeaders != null) headers.addAll(extraHeaders);
    final response = await _withTimeout(http.post(
      Uri.parse('$baseDomain$path'),
      headers: headers,
      body: jsonEncode(data),
    ));
    return _processResponse(response);
  }

  /// PATCH with an absolute path (marketplace modify-booking endpoint).
  Future<dynamic> patchRaw(String path, Map<String, dynamic> data) async {
    final response = await _withTimeout(http.patch(
      Uri.parse('$baseDomain$path'),
      headers: await _getHeaders(),
      body: jsonEncode(data),
    ));
    return _processResponse(response);
  }

  /// DELETE with an absolute path (marketplace price-alert removal).
  Future<dynamic> deleteRaw(String path) async {
    final response = await _withTimeout(http.delete(
      Uri.parse('$baseDomain$path'),
      headers: await _getHeaders(),
    ));
    return _processResponse(response);
  }

  Future<dynamic> getRaw(String path, {Map<String, String>? query}) async {
    final base = '$baseDomain$path';
    final uri = (query != null && query.isNotEmpty)
        ? Uri.parse(base).replace(queryParameters: query)
        : Uri.parse(base);
    final response = await _withTimeout(http.get(uri, headers: await _getHeaders()));
    return _processResponse(response);
  }

  Future<dynamic> delete(String endpoint) async {
    final baseUrl = await _getBaseUrl();
    final response = await _withTimeout(http.delete(
      Uri.parse('$baseUrl$endpoint'),
      headers: await _getHeaders(),
    ));
    return _processResponse(response);
  }

  Future<dynamic> multipartPost(String path, String fileField, File file, {Map<String, String>? additionalFields}) async {
    final baseUrl = await _getBaseUrl();
    final url = Uri.parse('$baseUrl$path');

    final request = http.MultipartRequest('POST', url);
    request.headers.addAll(await _getMultipartHeaders());

    if (additionalFields != null) {
      request.fields.addAll(additionalFields);
    }

    request.files.add(await http.MultipartFile.fromPath(fileField, file.path));

    final streamedResponse = await _withTimeout(request.send());
    final response = await _withTimeout(http.Response.fromStream(streamedResponse));
    return _processResponse(response);
  }

  Future<dynamic> multipartPostRaw(String path, String fileField, File file, {Map<String, String>? additionalFields}) async {
    final url = Uri.parse('$baseDomain$path');
    final request = http.MultipartRequest('POST', url);
    request.headers.addAll(await _getMultipartHeaders());

    if (additionalFields != null) {
      request.fields.addAll(additionalFields);
    }
    request.files.add(await http.MultipartFile.fromPath(fileField, file.path));
    final streamedResponse = await _withTimeout(request.send());
    final response = await _withTimeout(http.Response.fromStream(streamedResponse));
    return _processResponse(response);
  }

  Future<dynamic> multipartPostMany(
    String path, {
    Map<String, String>? fields,
    Map<String, List<String>>? arrayFields,
    Map<String, List<File>>? fileFields,
  }) async {
    final baseUrl = await _getBaseUrl();
    final url = Uri.parse('$baseUrl$path');

    final request = http.MultipartRequest('POST', url);
    request.headers.addAll(await _getMultipartHeaders());

    if (fields != null) {
      request.fields.addAll(fields);
    }

    if (arrayFields != null) {
      for (final entry in arrayFields.entries) {
        final rawKey = entry.key;
        final baseKey = rawKey.endsWith('[]') ? rawKey.substring(0, rawKey.length - 2) : rawKey;
        for (var i = 0; i < entry.value.length; i++) {
          request.fields['$baseKey[$i]'] = entry.value[i];
        }
      }
    }

    if (fileFields != null) {
      for (final entry in fileFields.entries) {
        final isArray = entry.key.endsWith('[]') || entry.value.length > 1;
        final fieldName = isArray ? (entry.key.endsWith('[]') ? entry.key : '${entry.key}[]') : entry.key;
        for (final file in entry.value) {
          request.files.add(await http.MultipartFile.fromPath(fieldName, file.path));
        }
      }
    }

    final streamedResponse = await _withTimeout(request.send());
    final response = await _withTimeout(http.Response.fromStream(streamedResponse));
    return _processResponse(response);
  }

  dynamic _processResponse(http.Response response) {
    if (response.statusCode == 401) {
      // Fire-and-forget the global handler (clear storage + redirect to /login).
      final hook = onUnauthorized;
      if (hook != null) {
        // ignore: discarded_futures
        hook();
      }
      LogService.instance.logWarning('Session expired (401 Unauthorized) for URL: ${response.request?.url}', tag: 'API');
      throw UnauthorizedException();
    }
    if (response.statusCode == 429) {
      // Rate limit: the body is a plain {"message","retry_after"} envelope,
      // not the usual {status,message,data} shape.
      var retryAfter = 60;
      try {
        final decoded = jsonDecode(response.body);
        if (decoded is Map && decoded['retry_after'] is num) {
          retryAfter = (decoded['retry_after'] as num).toInt();
        }
      } catch (_) {}
      final minutes = (retryAfter / 60).ceil();
      throw Exception('Too many attempts. Please try again in $minutes minute${minutes == 1 ? '' : 's'}.');
    }
    try {
      final decoded = jsonDecode(response.body);
      if (response.statusCode >= 200 && response.statusCode < 300) {
        if (decoded is Map && (decoded['status'] == 'error' || decoded['remark'] == 'validation_error')) {
          final errorMsg = _extractErrorMessage(decoded['message']);
          LogService.instance.logError('API error response for [${response.request?.method}] ${response.request?.url}: $errorMsg', tag: 'API');
          throw Exception(errorMsg);
        }
        dynamic rawData;
        if (decoded is Map) {
          rawData = decoded['data'] ?? decoded;
        } else {
          // Endpoint returned a bare JSON array/scalar — no envelope to unwrap.
          rawData = decoded;
        }
        if (rawData is Map) {
          return EnvelopeCompatibleMap(Map<String, dynamic>.from(rawData));
        }
        return rawData;
      } else {
        String errorMsg = '';
        if (decoded is Map) {
          errorMsg = _extractErrorMessage(decoded['errors']);
          if (errorMsg.isEmpty) {
            errorMsg = _extractErrorMessage(decoded['message']);
          }
          if (errorMsg.isEmpty) {
            errorMsg = _extractErrorMessage(decoded['error']);
          }
        }
        final fullMsg = errorMsg.isNotEmpty ? errorMsg : 'Server error: ${response.statusCode}';
        LogService.instance.logError('HTTP ${response.statusCode} for [${response.request?.method}] ${response.request?.url}: $fullMsg', tag: 'API');
        throw Exception(fullMsg);
      }
    } catch (e, st) {
      if (e is FormatException) {
        // Non-JSON body (typically a 500 HTML error page). Never leak raw
        // HTML into the UI: log the detail, show a plain message.
        LogService.instance.logError('Non-JSON response (${response.statusCode}) from ${response.request?.url}', tag: 'API', error: e, stackTrace: st);
        throw Exception('Something went wrong on the server. Please try again.');
      }
      LogService.instance.logError('Exception during response processing for ${response.request?.url}', tag: 'API', error: e, stackTrace: st);
      rethrow;
    }
  }

  String _extractErrorMessage(dynamic message) {
    if (message == null) return '';
    if (message is String) return message;
    if (message is List && message.isNotEmpty) return message[0].toString();
    if (message is Map && message.isNotEmpty) {
      final firstVal = message.values.first;
      if (firstVal is List && firstVal.isNotEmpty) return firstVal[0].toString();
      return firstVal.toString();
    }
    return message.toString();
  }
}

class EnvelopeCompatibleMap extends MapView<String, dynamic> {
  EnvelopeCompatibleMap(Map<String, dynamic> map) : super(map);

  @override
  dynamic operator [](Object? key) {
    if (key == 'data' && !containsKey('data')) {
      return this;
    }
    final value = super[key];
    if (value is Map) {
      return EnvelopeCompatibleMap(Map<String, dynamic>.from(value));
    }
    return value;
  }
}
