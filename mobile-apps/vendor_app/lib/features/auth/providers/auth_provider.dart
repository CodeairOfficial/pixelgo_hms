import 'dart:convert';

import 'package:flutter/foundation.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/notification_service.dart';

enum UserRole { admin, owner, staff, guest, none }

class AuthProvider with ChangeNotifier {
  final ApiClient _api = ApiClient();
  final _storage = const FlutterSecureStorage();
  
  bool _isAuthenticated = false;
  UserRole _role = UserRole.none;
  bool _isLoading = false;
  String? _error;

  bool get isAuthenticated => _isAuthenticated;
  UserRole get role => _role;
  bool get isLoading => _isLoading;
  String? get error => _error;

  Future<void> checkAuth() async {
    final token = await _storage.read(key: 'auth_token');
    final roleStr = await _storage.read(key: 'user_role');
    
    _isAuthenticated = token != null;
    if (roleStr == 'admin') _role = UserRole.admin;
    else if (roleStr == 'owner') _role = UserRole.owner;
    else if (roleStr == 'staff') _role = UserRole.staff;
    else if (roleStr == 'guest') _role = UserRole.guest;
    
    notifyListeners();
  }

  Future<bool> login(String loginId, String password, UserRole loginRole) async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    String endpoint = '';
    if (loginRole == UserRole.admin) endpoint = '/api/admin/login';
    if (loginRole == UserRole.owner) endpoint = '/api/owner/login';
    if (loginRole == UserRole.staff) endpoint = '/api/staff/login';
    if (loginRole == UserRole.guest) endpoint = '/api/user/login';

    try {
      final response = await _api.postRaw(endpoint, {
        'username': loginId, // Laravel expects 'username' in the payload
        'password': password,
      });

      final token = response['access_token'] ?? response['token'];
      if (token != null) {
        await _storage.write(key: 'auth_token', value: token);
        await _storage.write(key: 'user_role', value: loginRole.name);

        // Register this device with the backend for push notifications.
        // NotificationService.initialize() runs at boot before user_role
        // exists in storage, so its initial token sync silently no-ops.
        // syncTokenNow() bridges that gap (customer app does the same
        // in its login(); without this the vendor app never receives
        // any push notification).
        // ignore: discarded_futures
        NotificationService().syncTokenNow();

        // Staff sessions need the staff identity (name, outlet, role) for
        // the staff shell: the backend has no staff /me endpoint, so the
        // login response's `user` object is persisted here and read by
        // StaffAuthProvider.loadFromSession(). Cleared on logout.
        if (loginRole == UserRole.staff && response['user'] is Map) {
          await _storage.write(
            key: 'staff_user',
            value: jsonEncode(response['user']),
          );
        }

        _isAuthenticated = true;
        _role = loginRole;
        _isLoading = false;
        notifyListeners();
        return true;
      }
      return false;
    } catch (e) {
      _error = e.toString();
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  Future<void> registerGuest(String firstName, String lastName, String email, String password) async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final requestData = {
        'firstname': firstName,
        'lastname': lastName,
        'email': email,
        'password': password,
        'password_confirmation': password,
        'agree': 'true', // Required if terms agreement is enabled on backend
      };

      final response = await _api.postRaw('/api/register', requestData);
      
      final token = response['access_token'] ?? response['token'];
      if (token != null) {
        // Since we only allow this for guests, force role to guest
        _role = UserRole.guest;
        await _storage.write(key: 'user_role', value: UserRole.guest.name);
        await _storage.write(key: 'auth_token', value: token);
        // Push registration — see comment in login() above.
        // ignore: discarded_futures
        NotificationService().syncTokenNow();
        _isAuthenticated = true;
      }
    } catch (e) {
      _error = e.toString();
      throw Exception(_error);
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> logout() async {
    await _storage.delete(key: 'auth_token');
    await _storage.delete(key: 'user_role');
    _isAuthenticated = false;
    _role = UserRole.none;
    notifyListeners();
  }
}
