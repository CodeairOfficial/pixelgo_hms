import 'package:flutter/foundation.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/notification_service.dart';

enum UserRole { admin, owner, staff, guest, none }

/// Verification step for a signed-in guest, from the login/register
/// response user object (ev / sv / profile_complete). The backend blocks
/// every authed call behind `check.status` (status + ev + sv) and blocks the
/// verify endpoints behind `registration.complete` (profile_complete), so a
/// new user must walk profile -> email -> sms in that order. There is no
/// way around it in the app: these are the real backend gates.
enum VerificationStep { profile, email, sms, done }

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

  bool get isProfileComplete => _user?['profile_complete'] == 1 || _user?['profile_complete'] == true;
  bool get isEmailVerified => _user?['ev'] == 1 || _user?['ev'] == true;
  bool get isMobileVerified => _user?['sv'] == 1 || _user?['sv'] == true;

  VerificationStep get verificationStep {
    if (!isProfileComplete) return VerificationStep.profile;
    if (!isEmailVerified) return VerificationStep.email;
    if (!isMobileVerified) return VerificationStep.sms;
    return VerificationStep.done;
  }

  bool get needsVerification =>
      _isAuthenticated && _role == UserRole.guest && verificationStep != VerificationStep.done;

  void clearError() {
    if (_error != null) {
      _error = null;
      notifyListeners();
    }
  }

  Future<void> checkAuth() async {
    final token = await _storage.read(key: 'auth_token');
    final roleStr = await _storage.read(key: 'user_role');

    // S4-42: guest app — only the guest role is valid. A missing role
    // string predates role storage and means a guest token; a stored
    // admin/owner/staff role is stale (another app's login) and must not
    // authenticate here.
    if (roleStr == null || roleStr == 'guest') {
      _role = UserRole.guest;
      _isAuthenticated = token != null;
    } else {
      _role = UserRole.none;
      _isAuthenticated = false;
    }

    notifyListeners();
  }

  /// After a restart with a stored token, the user object is gone. Probe
  /// the backend: GET /api/user-info succeeds only for fully verified users
  /// and returns the 'unverified' error otherwise. The error message is
  /// matched, not parsed for data, because ApiClient throws on status=error.
  Future<void> probeVerification() async {
    if (!_isAuthenticated || _role != UserRole.guest) return;
    try {
      final res = await _api.get('/user-info');
      if (res is Map) {
        _user = Map<String, dynamic>.from(res);
        notifyListeners();
      }
    } catch (e) {
      if (e.toString().toLowerCase().contains('verify')) {
        // Unverified: force the verification flow. profile/ev/sv are
        // unknown here, so start at the profile step; the backend's
        // user-data-submit answers 'already_completed' when done.
        _user = {'profile_complete': 0, 'ev': 0, 'sv': 0};
        notifyListeners();
      }
    }
  }

  void _applyUser(dynamic response) {
    if (response is Map) {
      final user = response['user'];
      if (user is Map) _user = Map<String, dynamic>.from(user);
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

  /// Asks the backend to send the next verification code (email first, then
  /// SMS once email is verified). GET /api/authorization. Returns true when
  /// a code was sent. Throws the backend message otherwise.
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
        _user = {...?_user, 'ev': 1, 'sv': 1};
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

  /// Resend the current code. GET /api/resend-verify/{email|sms}.
  /// The backend enforces a 2-minute cooldown.
  Future<bool> resendVerificationCode(String type) async {
    _isLoading = true;
    _error = null;
    notifyListeners();
    try {
      await _api.get('/resend-verify/$type');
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

  /// POST /api/verify-email {code}. Sets ev=1 on success.
  Future<bool> verifyEmail(String code) async {
    _isLoading = true;
    _error = null;
    notifyListeners();
    try {
      final response = await _api.post('/verify-email', {'code': code.trim()});
      _applyUser(response);
      _user = {...?_user, 'ev': 1};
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

  /// POST /api/verify-mobile {code}. Sets sv=1 on success.
  Future<bool> verifyMobile(String code) async {
    _isLoading = true;
    _error = null;
    notifyListeners();
    try {
      final response = await _api.post('/verify-mobile', {'code': code.trim()});
      _applyUser(response);
      _user = {...?_user, 'sv': 1};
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

  /// Group 8 (FA-092): revoke the token server-side first (POST
  /// /api/logout), then clear local state. A dead token 401s on the
  /// POST; local state is cleared regardless.
  Future<void> logout() async {
    try {
      await _api.post('/logout', {});
    } catch (_) {}
    await _storage.delete(key: 'auth_token');
    await _storage.delete(key: 'user_role');
    _isAuthenticated = false;
    _role = UserRole.none;
    _user = null;
    notifyListeners();
  }
}
