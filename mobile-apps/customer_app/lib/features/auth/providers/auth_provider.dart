import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/notification_service.dart';

enum UserRole { admin, owner, staff, guest, none }

/// Verification step for a signed-in guest.
/// Email verification is handled via Hostinger SMTP (updates@pixelgo.live).
/// Mobile SMS verification is disabled because no SMS gateway is configured.
enum VerificationStep { profile, email, done }

class AuthProvider with ChangeNotifier {
  final ApiClient _api = ApiClient();
  final _storage = const FlutterSecureStorage();

  bool _isAuthenticated = false;
  UserRole _role = UserRole.none;
  bool _isLoading = false;
  String? _error;
  Map<String, dynamic>? _user;

  bool get isAuthenticated => _isAuthenticated;
  UserRole get role => _role;
  bool get isLoading => _isLoading;
  String? get error => _error;
  Map<String, dynamic>? get user => _user;

  bool get isProfileComplete => _user == null || _user?['profile_complete'] == 1 || _user?['profile_complete'] == true;
  bool get isEmailVerified => _user == null || _user?['ev'] == 1 || _user?['ev'] == true;
  bool get isMobileVerified => true; // No SMS API configured: mobile verification is disabled

  VerificationStep get verificationStep {
    if (!isProfileComplete) return VerificationStep.profile;
    if (!isEmailVerified) return VerificationStep.email;
    return VerificationStep.done;
  }

  bool get needsVerification =>
      _isAuthenticated && _role == UserRole.guest && _user != null && verificationStep != VerificationStep.done;

  void clearError() {
    if (_error != null) {
      _error = null;
      notifyListeners();
    }
  }

  Future<void> checkAuth() async {
    final token = await _storage.read(key: 'auth_token');
    final roleStr = await _storage.read(key: 'user_role');
    final userDataStr = await _storage.read(key: 'user_data');

    // S4-42: guest app — only the guest role is valid. A missing role
    // string predates role storage and means a guest token; a stored
    // admin/owner/staff role is stale (another app's login) and must not
    // authenticate here.
    if (roleStr == null || roleStr == 'guest') {
      _role = UserRole.guest;
      _isAuthenticated = token != null;
      if (userDataStr != null) {
        try {
          _user = Map<String, dynamic>.from(jsonDecode(userDataStr));
        } catch (_) {}
      }
    } else {
      _role = UserRole.none;
      _isAuthenticated = false;
      _user = null;
    }

    notifyListeners();
  }

  /// After a restart with a stored token, probe the backend user-info to keep
  /// the profile fresh. Never resets profile_complete to 0 on network errors.
  Future<void> probeVerification() async {
    if (!_isAuthenticated || _role != UserRole.guest) return;
    try {
      final res = await _api.get('/user-info');
      if (res is Map) {
        final userData = res['user'] is Map ? res['user'] : res;
        _user = Map<String, dynamic>.from(userData);
        try {
          await _storage.write(key: 'user_data', value: jsonEncode(_user));
        } catch (_) {}
        notifyListeners();
      }
    } catch (e) {
      final errStr = e.toString().toLowerCase();
      if (errStr.contains('verify') || errStr.contains('unverified')) {
        if (_user != null) {
          _user = {...?_user, 'ev': 0};
        } else {
          _user = {'profile_complete': 1, 'ev': 0, 'sv': 1};
        }
        try {
          await _storage.write(key: 'user_data', value: jsonEncode(_user));
        } catch (_) {}
        notifyListeners();
      }
    }
  }

  void _applyUser(dynamic response) {
    if (response is Map) {
      final user = response['user'] is Map ? response['user'] : response;
      if (user is Map) {
        _user = Map<String, dynamic>.from(user);
        try {
          _storage.write(key: 'user_data', value: jsonEncode(_user));
        } catch (_) {}
      }
    }
  }

  // S4-42: guest-only login. The admin/owner/staff endpoints belong to
  // the owner/staff apps; this app never had a role picker.
  Future<bool> login(String loginId, String password) async {
    _isLoading = true;
    _error = null;
    notifyListeners();

    try {
      final response = await _api.postRaw('/api/user/login', {
        'username': loginId, // Laravel expects 'username' in the payload
        'password': password,
      });

      final token = response['access_token'] ?? response['token'];
      if (token != null) {
        await _storage.write(key: 'auth_token', value: token);
        await _storage.write(key: 'user_role', value: UserRole.guest.name);

        // Register this device with the backend for push notifications.
        // NotificationService.initialize() runs at boot before user_role
        // exists in storage, so its initial token sync silently no-ops.
        // syncTokenNow() bridges that gap.
        // ignore: discarded_futures
        NotificationService().syncTokenNow();

        _applyUser(response);
        _isAuthenticated = true;
        _role = UserRole.guest;
        _isLoading = false;
        notifyListeners();
        return true;
      }
      _error = 'Login failed. Please try again.';
      _isLoading = false;
      notifyListeners();
      return false;
    } catch (e) {
      _error = e.toString();
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  Future<bool> socialLogin(String provider, String token) async {
    _isLoading = true;
    _error = null;
    notifyListeners();
    try {
      final response = await _api.postRaw('/api/social-login', {
        'provider': provider,
        'token': token,
      });
      final accessToken = response['access_token'] ?? response['token'];
      if (accessToken != null) {
        await _storage.write(key: 'auth_token', value: accessToken);
        await _storage.write(key: 'user_role', value: UserRole.guest.name);
        // ignore: discarded_futures
        NotificationService().syncTokenNow();
        _applyUser(response);
        _isAuthenticated = true;
        _role = UserRole.guest;
        _isLoading = false;
        notifyListeners();
        return true;
      }
      _error = 'Social sign-in failed. Please try again.';
      _isLoading = false;
      notifyListeners();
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
        _applyUser(response);
        _isAuthenticated = true;
        // Push registration — see comment in login() above.
        // ignore: discarded_futures
        NotificationService().syncTokenNow();
      } else {
        _error = 'Registration failed. Please try again.';
      }
    } catch (e) {
      _error = e.toString();
      throw Exception(_error);
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  /// Step 1 of verification: complete the profile.
  /// POST /api/user-data-submit {country_code, country, mobile_code,
  /// username, mobile, address?, city?, state?, zip?}. Username must be
  /// unique, min 6 chars, lowercase letters/digits/underscore only.
  /// Returns true on success; sets [error] otherwise. A backend
  /// 'already_completed' answer is treated as success.
  Future<bool> completeProfile({
    required String countryCode,
    required String country,
    required String mobileCode,
    required String username,
    required String mobile,
    String? address,
    String? city,
    String? state,
    String? zip,
  }) async {
    _isLoading = true;
    _error = null;
    notifyListeners();
    try {
      final response = await _api.post('/user-data-submit', {
        'country_code': countryCode,
        'country': country,
        'mobile_code': mobileCode,
        'username': username,
        'mobile': mobile,
        if (address != null && address.isNotEmpty) 'address': address,
        if (city != null && city.isNotEmpty) 'city': city,
        if (state != null && state.isNotEmpty) 'state': state,
        if (zip != null && zip.isNotEmpty) 'zip': zip,
      });
      _applyUser(response);
      _isLoading = false;
      notifyListeners();
      return true;
    } catch (e) {
      final message = e.toString();
      if (message.contains('already completed')) {
        _user = {...?_user, 'profile_complete': 1};
        try {
          await _storage.write(key: 'user_data', value: jsonEncode(_user));
        } catch (_) {}
        _isLoading = false;
        notifyListeners();
        return true;
      }
      _error = message;
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  /// Asks the backend to send email verification code via Hostinger SMTP.
  Future<bool> requestVerificationCode() async {
    _isLoading = true;
    _error = null;
    notifyListeners();
    try {
      await _api.get('/authorization');
      _isLoading = false;
      notifyListeners();
      return true;
    } catch (e) {
      final message = e.toString();
      if (message.contains('already verified')) {
        _user = {...?_user, 'ev': 1, 'sv': 1, 'profile_complete': 1};
        try {
          await _storage.write(key: 'user_data', value: jsonEncode(_user));
        } catch (_) {}
        _isLoading = false;
        notifyListeners();
        return true;
      }
      _error = message;
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  /// Resend the email verification code.
  Future<bool> resendVerificationCode([String type = 'email']) async {
    _isLoading = true;
    _error = null;
    notifyListeners();
    try {
      await _api.get('/resend-verify/email');
      _isLoading = false;
      notifyListeners();
      return true;
    } catch (e) {
      _error = e.toString();
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  /// POST /api/verify-email {code}. Sets ev=1 and profile_complete=1 on success.
  Future<bool> verifyEmail(String code) async {
    _isLoading = true;
    _error = null;
    notifyListeners();
    try {
      final response = await _api.post('/verify-email', {'code': code.trim()});
      _applyUser(response);
      _user = {...?_user, 'ev': 1, 'sv': 1, 'profile_complete': 1};
      try {
        await _storage.write(key: 'user_data', value: jsonEncode(_user));
      } catch (_) {}
      _isLoading = false;
      notifyListeners();
      return true;
    } catch (e) {
      _error = e.toString();
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  /// Mobile SMS verification is disabled: no SMS gateway configured.
  Future<bool> verifyMobile(String code) async {
    _user = {...?_user, 'sv': 1};
    try {
      await _storage.write(key: 'user_data', value: jsonEncode(_user));
    } catch (_) {}
    notifyListeners();
    return true;
  }

  /// Revoke the token server-side and clear local state.
  Future<void> logout() async {
    try {
      await _api.post('/logout', {});
    } catch (_) {}
    await _storage.delete(key: 'auth_token');
    await _storage.delete(key: 'user_role');
    await _storage.delete(key: 'user_data');
    _isAuthenticated = false;
    _role = UserRole.none;
    _user = null;
    notifyListeners();
  }
}
