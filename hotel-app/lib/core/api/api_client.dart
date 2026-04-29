import 'dart:convert';
import 'dart:io';
import 'package:http/http.dart' as http;
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

class ApiClient {
  static const String baseDomain = String.fromEnvironment(
    'API_BASE_DOMAIN',
    defaultValue: 'https://pixelgo.live',
  );
  final _storage = const FlutterSecureStorage();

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
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      if (token != null) 'Authorization': 'Bearer $token',
      if (activeHotelId != null && activeHotelId.isNotEmpty) 'X-Hotel-Id': activeHotelId,
    };
  }

  Future<Map<String, String>> _getMultipartHeaders() async {
    final headers = await _getHeaders();
    headers.remove('Content-Type');
    return headers;
  }

  Future<dynamic> get(String endpoint) async {
    final baseUrl = await _getBaseUrl();
    final response = await http.get(
      Uri.parse('$baseUrl$endpoint'),
      headers: await _getHeaders(),
    );
    return _processResponse(response);
  }

  Future<dynamic> post(String endpoint, Map<String, dynamic> data) async {   
    final baseUrl = await _getBaseUrl();
    final response = await http.post(
      Uri.parse('$baseUrl$endpoint'),
      headers: await _getHeaders(),
      body: jsonEncode(data),
    );
    return _processResponse(response);
  }

  Future<dynamic> postRaw(String path, Map<String, dynamic> data) async {    
    final response = await http.post(
      Uri.parse('$baseDomain$path'),
      headers: await _getHeaders(),
      body: jsonEncode(data),
    );
    return _processResponse(response);
  }

  Future<dynamic> delete(String endpoint) async {
    final baseUrl = await _getBaseUrl();
    final response = await http.delete(
      Uri.parse('$baseUrl$endpoint'),
      headers: await _getHeaders(),
    );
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
    
    final streamedResponse = await request.send();
    final response = await http.Response.fromStream(streamedResponse);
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

    final streamedResponse = await request.send();
    final response = await http.Response.fromStream(streamedResponse);
    return _processResponse(response);
  }

  dynamic _processResponse(http.Response response) {
    try {
      final decoded = jsonDecode(response.body);
      if (response.statusCode >= 200 && response.statusCode < 300) {
        if (decoded['status'] == 'error' || decoded['remark'] == 'validation_error') {
          final errorMsg = _extractErrorMessage(decoded['message']);
          throw Exception(errorMsg);      
        }
        return decoded['data'] ?? decoded;
      } else {
        final errorMsg = _extractErrorMessage(decoded['message']);
        throw Exception(errorMsg.isNotEmpty ? errorMsg : 'Server error: ${response.statusCode}');
      }
    } catch (e) {
      if (e is FormatException) {
        throw Exception('Invalid server response: ${response.statusCode} - ${response.body.length > 100 ? response.body.substring(0, 100) : response.body}');
      }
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
