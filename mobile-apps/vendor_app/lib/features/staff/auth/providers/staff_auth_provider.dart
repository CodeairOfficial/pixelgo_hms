import 'dart:convert';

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

/// Staff session, backed by the REAL backend — no dummy staff, no fake
/// delays, no hardcoded outlets.
///
/// Flow: staff logs in through AuthProvider.login(staff) which posts to
/// POST /api/staff/login and persists the returned `user` object as
/// `staff_user`. [loadFromSession] reads it and fetches the staff
/// member's real outlets from GET /api/staff/outlets (outlets under
/// the parent owner). [switchOutlet] posts to
/// POST /api/staff/outlets/switch. [verifySimAndLinkDevice] posts to
/// POST /api/staff/auth/verify-sim.
///
/// Known backend limits (already in the fake-API audit register, NOT
/// fixed here — the fix program owns them): switchOutlet has no
/// ownership check, and the active outlet is stored in the Laravel
/// session, which is stateless over the token API, so the app keeps
/// the active outlet locally after a successful switch.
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

  StaffRole get currentStaffRole {
    if (_currentStaff == null) return StaffRole.frontDesk;
    switch (_currentStaff!.role.toLowerCase()) {
      case 'waiter':
      case 'pos':
        return StaffRole.waiterPOS;
      case 'chef':
      case 'kitchen':
        return StaffRole.kitchenKDS;
      case 'housekeeping':
      case 'cleaner':
        return StaffRole.housekeeping;
      case 'laundry':
        return StaffRole.laundry;
      case 'maintenance':
      case 'engineer':
        return StaffRole.maintenance;
      case 'bar':
        return StaffRole.barOperator;
      case 'front_desk':
      default:
        return StaffRole.frontDesk;
    }
  }

  /// Restore the staff session after login (or app restart): read the
  /// persisted staff user, then fetch the real authorized outlets.
  /// Returns false when there is no staff session (caller sends the
  /// user to /login). Never invents a staff member.
  Future<bool> loadFromSession() async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();
    try {
      final stored = await _storage.read(key: 'staff_user');
      if (stored == null || stored.isEmpty) return false;
      final userJson = jsonDecode(stored) as Map<String, dynamic>;
      // Owner serializes firstname/lastname + a `name` accessor; the
      // model reads `name`, falling back to firstname + lastname.
      final name = (userJson['name']?.toString() ?? '').trim().isEmpty
          ? [
              userJson['firstname']?.toString() ?? '',
              userJson['lastname']?.toString() ?? '',
            ].join(' ').trim()
          : userJson['name'].toString();
      _currentStaff = StaffUserModel(
        id: (userJson['id'] as num?)?.toInt() ?? 0,
        name: name.isEmpty ? 'Staff Member' : name,
        email: userJson['email']?.toString() ?? '',
        phone: userJson['phone']?.toString() ??
            userJson['mobile']?.toString(),
        // Staff rows carry no role column today; the shell defaults to
        // front_desk. Role-based tabs come from the RBAC work, not here.
        role: userJson['role']?.toString() ?? 'front_desk',
        primaryOutletId: (userJson['outlet_id'] as num?)?.toInt() ?? 0,
        activeOutletId: (userJson['outlet_id'] as num?)?.toInt() ?? 0,
        authorizedOutlets: const [],
        isSimLinked: userJson['sim_hash'] != null,
        simHash: userJson['sim_hash']?.toString(),
        deviceFingerprint: userJson['device_fingerprint']?.toString(),
      );

      final res = await _api.get('/outlets');
      final data = res is Map ? res as Map<String, dynamic> : <String, dynamic>{};
      final outletsRaw = data['outlets'] as List<dynamic>? ?? [];
      final outlets = outletsRaw
          .whereType<Map>()
          .map((o) => OutletModel.fromJson(Map<String, dynamic>.from(o)))
          .where((o) => o.id > 0)
          .toList();
      final currentId = (data['current_outlet_id'] as num?)?.toInt() ??
          _currentStaff!.activeOutletId;
      _currentStaff = StaffUserModel(
        id: _currentStaff!.id,
        name: _currentStaff!.name,
        email: _currentStaff!.email,
        phone: _currentStaff!.phone,
        role: _currentStaff!.role,
        primaryOutletId: _currentStaff!.primaryOutletId,
        activeOutletId: currentId,
        authorizedOutlets: outlets,
        simHash: _currentStaff!.simHash,
        deviceFingerprint: _currentStaff!.deviceFingerprint,
        isSimLinked: _currentStaff!.isSimLinked,
      );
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

  /// Link this device's SIM + fingerprint to the staff account via the
  /// real endpoint. Returns true only when the backend confirms.
  Future<bool> verifySimAndLinkDevice(
    String simHash,
    String deviceFingerprint,
  ) async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();
    try {
      final res = await _api.post('/auth/verify-sim', {
        'sim_hash': simHash,
        'device_fingerprint': deviceFingerprint,
        'phone_number': _currentStaff?.phone ?? '',
      });
      final ok = res is Map && (res['is_linked'] == true || res['staff_id'] != null);
      if (ok && _currentStaff != null) {
        _currentStaff = StaffUserModel(
          id: _currentStaff!.id,
          name: _currentStaff!.name,
          email: _currentStaff!.email,
          phone: _currentStaff!.phone,
          role: _currentStaff!.role,
          primaryOutletId: _currentStaff!.primaryOutletId,
          activeOutletId: _currentStaff!.activeOutletId,
          authorizedOutlets: _currentStaff!.authorizedOutlets,
          simHash: simHash,
          deviceFingerprint: deviceFingerprint,
          isSimLinked: true,
        );
      }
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
      final data = res is Map ? res as Map<String, dynamic> : <String, dynamic>{};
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
