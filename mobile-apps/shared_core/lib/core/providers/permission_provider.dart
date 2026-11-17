import 'package:flutter/foundation.dart';
import '../api/api_client.dart';

/// Phase 2: Role-Based Access Control (RBAC) Permission Provider.
/// 
/// Single source of truth in Flutter for evaluating user permissions.
/// Supports super-owner bypass, direct dot-notation codes, wildcard matching,
/// and bidirectional legacy alias resolution.
class PermissionProvider with ChangeNotifier {
  final ApiClient _api = ApiClient();

  List<String> _permissions = [];
  String _roleName = 'Staff';
  bool _isSuperOwner = false;
  bool _loading = false;

  List<String> get permissions => List.unmodifiable(_permissions);
  String get roleName => _roleName;
  bool get isSuperOwner => _isSuperOwner || _permissions.contains('*') || _permissions.contains('owner.*');
  bool get loading => _loading;

  /// Code aliases mapping modern dot-notation codes to legacy wildcard patterns
  static const Map<String, List<String>> _codeAliases = {
    'bookings.view': ['owner.booking.*', 'owner.bookings.*', 'owner.manage.booking.*'],
    'bookings.create': ['owner.book.room.*', 'owner.booking.*'],
    'bookings.edit': ['owner.manage.booking.*', 'owner.booking.*'],
    'bookings.checkin_checkout': ['owner.manage.booking.*', 'owner.booking.*'],
    'bookings.refund_void': ['owner.cancel.booking.*'],
    'guest_requests.manage': ['owner.guest.requests.*'],
    'guest_requests.view': ['owner.guest.requests.*'],
    'pos.view': ['owner.restaurant.pos.*', 'owner.restaurant.*'],
    'pos.sell': ['owner.restaurant.pos.*', 'owner.restaurant.order.*', 'owner.restaurant.*'],
    'pos.void': ['owner.restaurant.order.*', 'owner.restaurant.*'],
    'kds.view': ['owner.restaurant.kitchen.*', 'owner.restaurant.*'],
    'kds.update': ['owner.restaurant.kitchen.*', 'owner.restaurant.*'],
    'menu.manage': ['owner.restaurant.menu.*', 'owner.restaurant.*'],
    'inventory.manage': ['owner.restaurant.inventory.*', 'owner.restaurant.*'],
    'bar.view': ['owner.bar.*'],
    'bar.sell': ['owner.bar.*', 'owner.restaurant.pos.*'],
    'bar.excise': ['owner.bar.*'],
    'housekeeping.view': ['owner.housekeeping.*', 'owner.cleaning.*'],
    'housekeeping.manage': ['owner.housekeeping.*', 'owner.cleaning.*'],
    'housekeeping.own_tasks': ['owner.housekeeping.*'],
    'maintenance.view': ['owner.maintenance.*'],
    'maintenance.manage': ['owner.maintenance.*'],
    'pricing.view': ['owner.pricing.*', 'owner.discount.*'],
    'pricing.edit': ['owner.pricing.*', 'owner.discount.*'],
    'reports.view': ['owner.report.*', 'owner.chart.*'],
    'reports.gst': ['owner.report.*'],
    'hrm.view': ['owner.staff.*'],
    'hrm.manage': ['owner.staff.*'],
    'hrm.payroll': ['owner.staff.*'],
    'roles.manage': ['owner.roles.*'],
    'team.manage': ['owner.staff.*'],
    'settings.view': ['owner.hotel.setting.*', 'owner.domain.*', 'owner.theme.*'],
    'settings.edit': ['owner.hotel.setting.*', 'owner.domain.*', 'owner.theme.*'],
    'finance.view': ['owner.payment.*', 'owner.deposit.*'],
    'finance.withdraw': ['owner.withdraw.*'],
    'website.manage': ['owner.theme.*', 'owner.domain.*'],
    'audit.view': ['owner.report.*'],
  };

  /// Set permissions directly (e.g. from login or scope payload)
  void setPermissions({
    required List<String> permissions,
    String? roleName,
    bool isSuperOwner = false,
  }) {
    _permissions = List<String>.from(permissions);
    if (roleName != null) _roleName = roleName;
    _isSuperOwner = isSuperOwner || _permissions.contains('*') || _permissions.contains('owner.*');
    notifyListeners();
  }

  /// Check if the user is authorized to perform the action specified by [code].
  bool can(String code) {
    if (isSuperOwner) return true;
    if (_permissions.isEmpty) return false;

    // 1. Direct match
    if (_permissions.contains(code)) return true;

    // 2. Wildcard match from granted patterns
    for (final pattern in _permissions) {
      if (_matchesWildcard(pattern, code)) {
        return true;
      }
    }

    // 3. Alias match (modern code against legacy patterns)
    if (_codeAliases.containsKey(code)) {
      final aliases = _codeAliases[code]!;
      for (final alias in aliases) {
        for (final pattern in _permissions) {
          if (_matchesWildcard(pattern, alias) || _matchesWildcard(alias, pattern)) {
            return true;
          }
        }
      }
    }

    return false;
  }

  /// Check if user has ANY of the given permission codes.
  bool canAny(List<String> codes) {
    if (isSuperOwner) return true;
    return codes.any(can);
  }

  /// Check if user has ALL of the given permission codes.
  bool canAll(List<String> codes) {
    if (isSuperOwner) return true;
    return codes.every(can);
  }

  /// Refresh user's permissions from the scope API
  Future<void> refresh() async {
    _loading = true;
    notifyListeners();

    try {
      final res = await _api.get('/scope');
      final data = res is Map<String, dynamic> && res.containsKey('data')
          ? (res['data'] as Map<String, dynamic>)
          : (res as Map<String, dynamic>);

      final user = data['user'] as Map<String, dynamic>?;
      if (user != null) {
        final perms = List<String>.from(user['permissions'] ?? []);
        final isOwner = user['is_owner'] == true;
        final role = user['role']?.toString() ?? 'Staff';
        setPermissions(permissions: perms, roleName: role, isSuperOwner: isOwner);
      }
    } catch (e) {
      debugPrint('[PermissionProvider] refresh error: $e');
    } finally {
      _loading = false;
      notifyListeners();
    }
  }

  /// Clear permissions on logout
  void clear() {
    _permissions = [];
    _roleName = 'Staff';
    _isSuperOwner = false;
    notifyListeners();
  }

  static bool _matchesWildcard(String pattern, String candidate) {
    if (pattern == candidate) return true;
    if (pattern == '*') return true;
    if (pattern.endsWith('.*')) {
      final prefix = pattern.substring(0, pattern.length - 2);
      return candidate == prefix || candidate.startsWith('$prefix.');
    }
    if (pattern.endsWith('*')) {
      final prefix = pattern.substring(0, pattern.length - 1);
      return candidate.startsWith(prefix);
    }
    return false;
  }
}
