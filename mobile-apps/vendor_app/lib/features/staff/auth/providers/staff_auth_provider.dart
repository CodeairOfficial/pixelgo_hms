import 'dart:math';

import 'package:flutter/foundation.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../models/staff_user_model.dart';

enum StaffRole {
  frontDesk,
  waiterPOS,
  kitchenKDS,
  housekeeping,
  laundry,
  maintenance,
  barOperator,
}

/// Staff session, backed by the REAL backend — no invented staff, no fake
/// delays, no hardcoded outlets.
///
/// Flow: staff logs in through AuthProvider.login(staff) which posts to
/// POST /api/staff/login. [loadFromSession] then bootstraps from
/// GET /api/staff/me (Group 8): identity, RBAC role name + permission
/// codes, authorised outlets, active outlet and device-linked state.
/// [switchOutlet] posts to POST /api/staff/outlets/switch (the backend
/// rejects unauthorised outlets with 403). [linkDevice] posts to
/// POST /api/staff/auth/verify-device: the backend binds the device
/// fingerprint on first link and rejects a different fingerprint
/// afterwards; the SIM hash is gone (roadmap §5 #11).
class StaffAuthProvider extends ChangeNotifier {
  final ApiClient _api = ApiClient();
  final _storage = const FlutterSecureStorage();

  StaffUserModel? _currentStaff;
  OutletModel? _activeOutlet;
  bool _isLoading = false;
  String? _errorMessage;

  StaffUserModel? get currentStaff => _currentStaff;
  OutletModel? get activeOutlet => _activeOutlet;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;

  /// Map the backend RBAC role name to a staff role. Template names
  /// are phrases ('Front Desk', 'Restaurant POS / Waiter', 'Kitchen /
  /// Chef'), so match on the normalised name, not on exact strings.
  StaffRole get currentStaffRole {
    if (_currentStaff == null) return StaffRole.frontDesk;
    final role =
        _currentStaff!.role.toLowerCase().replaceAll(RegExp(r'[^a-z]'), '');
    if (role.contains('frontdesk')) return StaffRole.frontDesk;
    if (role.contains('waiter') || role.contains('pos')) {
      return StaffRole.waiterPOS;
    }
    if (role.contains('chef') || role.contains('kitchen')) {
      return StaffRole.kitchenKDS;
    }
    if (role.contains('housekeep') ||
        role.contains('cleaner') ||
        role.contains('laundry')) {
      return StaffRole.housekeeping;
    }
    if (role.contains('maintenance') || role.contains('engineer')) {
      return StaffRole.maintenance;
    }
    if (role.contains('bar')) return StaffRole.barOperator;
    return StaffRole.frontDesk;
  }

  /// Restore the staff session from the backend (login or app restart).
  /// Returns false when there is no valid staff session (caller sends
  /// the user to /login). Never invents a staff member.
  Future<bool> loadFromSession() async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();
    try {
      final res = await _api.get('/me');
      final data =
          res is Map ? Map<String, dynamic>.from(res) : <String, dynamic>{};
      _currentStaff = StaffUserModel.fromJson(data);
      if (_currentStaff!.id <= 0) return false;
      final outlets = _currentStaff!.authorizedOutlets;
      final currentId = _currentStaff!.activeOutletId;
      _activeOutlet = outlets.isEmpty
          ? null
          : outlets.firstWhere(
              (o) => o.id == currentId,
              orElse: () => outlets.first,
            );
      return true;
    } catch (e) {
      _errorMessage = e.toString().replaceFirst('Exception: ', '');
      _currentStaff = null;
      _activeOutlet = null;
      return false;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  /// Bind this device to the staff account. The fingerprint is a random
  /// id generated once and kept in secure storage (web has no stable
  /// device id); the backend binds it on first link and rejects a
  /// different fingerprint afterwards. Returns true only when the
  /// backend confirms.
  Future<bool> linkDevice() async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();
    try {
      var fingerprint = await _storage.read(key: 'device_fingerprint');
      if (fingerprint == null || fingerprint.isEmpty) {
        final rand = Random().nextInt(0xFFFFFF).toRadixString(16);
        fingerprint =
            'device-${DateTime.now().millisecondsSinceEpoch}-$rand';
        await _storage.write(key: 'device_fingerprint', value: fingerprint);
      }
      final res = await _api.post('/auth/verify-device', {
        'device_fingerprint': fingerprint,
        'phone_number': _currentStaff?.phone ?? '',
      });
      final ok =
          res is Map && (res['is_linked'] == true || res['staff_id'] != null);
      if (ok) await loadFromSession();
      return ok;
    } catch (e) {
      _errorMessage = e.toString().replaceFirst('Exception: ', '');
      return false;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  /// Switch the active outlet via the real endpoint. On success the
  /// active outlet becomes the backend-confirmed one; on failure the
  /// previous outlet stays active and [_errorMessage] is set.
  Future<bool> switchOutlet(OutletModel newOutlet) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();
    try {
      final res = await _api.post('/outlets/switch', {
        'outlet_id': newOutlet.id,
      });
      final data =
          res is Map ? res as Map<String, dynamic> : <String, dynamic>{};
      final confirmed = data['active_outlet'] as Map?;
      if (confirmed != null) {
        _activeOutlet =
            OutletModel.fromJson(Map<String, dynamic>.from(confirmed));
      } else {
        _activeOutlet = newOutlet;
      }
      return true;
    } catch (e) {
      _errorMessage = e.toString().replaceFirst('Exception: ', '');
      return false;
    } finally {
      _isLoading = false;
      notifyListeners();
    }
  }

  Future<void> clearSession() async {
    await _storage.delete(key: 'staff_user');
    _currentStaff = null;
    _activeOutlet = null;
    notifyListeners();
  }
}
