import 'package:flutter/foundation.dart';
import '../api/api_client.dart';

class ScopeProvider with ChangeNotifier {
  final ApiClient _api = ApiClient();

  bool _loading = false;
  String? _error;
  int _scopeVersion = 0;

  // Active Scope
  int? _activePropertyId;
  String? _activePropertyName;
  int? _activeOutletId;
  String? _activeOutletName;
  String _activeModule = 'hotel';
  // B3: 'single' (one outlet) or 'all' (aggregated cross-property scope).
  String _scopeMode = 'single';
  bool _allBranchesAvailable = false;
  // B4: login-as state from GET /scope (banner + return action).
  Map<String, dynamic>? _loginAs;

  // B1: open POS order guard. The POS screen registers the placed order
  // id (setOpenPosOrder) and whether an unplaced cart is in progress
  // (setPosCartActive). A switch while either is set is blocked until the
  // order is saved as a draft (server holds it) or the cart is placed as
  // a draft by the POS screen via [onDraftPosCart].
  int? _openPosOrderId;
  bool _posCartActive = false;
  Future<bool> Function()? onDraftPosCart;
  bool _posOrderBlocked = false;
  Map<String, dynamic>? _pendingSwitch;

  // Tree & User
  List<Map<String, dynamic>> _properties = [];
  List<Map<String, dynamic>> _standaloneOutlets = [];
  Map<String, dynamic>? _user;
  List<String> _permissions = [];

  bool get loading => _loading;
  String? get error => _error;
  int get scopeVersion => _scopeVersion;

  int? get activePropertyId => _activePropertyId;
  String? get activePropertyName => _activePropertyName;
  int? get activeOutletId => _activeOutletId;
  String? get activeOutletName => _activeOutletName;
  String get activeModule => _activeModule;
  String get scopeMode => _scopeMode;
  bool get isAllBranchesScope => _scopeMode == 'all';
  bool get allBranchesAvailable => _allBranchesAvailable;
  Map<String, dynamic>? get loginAs => _loginAs;
  bool get isLoginAsActive => _loginAs?['active'] == true;
  int? get openPosOrderId => _openPosOrderId;
  bool get posCartActive => _posCartActive;
  bool get hasOpenPosOrder => _openPosOrderId != null || _posCartActive;
  bool get posOrderBlocked => _posOrderBlocked;
  Map<String, dynamic>? get pendingSwitch => _pendingSwitch;

  /// B1: called by the POS screen when an order is placed and still open,
  /// cleared when it is paid / voided / held.
  void setOpenPosOrder(int? orderId) {
    if (_openPosOrderId == orderId) return;
    _openPosOrderId = orderId;
    notifyListeners();
  }

  /// B1: called by the POS screen when its cart gains / loses items.
  void setPosCartActive(bool active) {
    if (_posCartActive == active) return;
    _posCartActive = active;
    notifyListeners();
  }

  void clearPosOrderBlock() {
    _posOrderBlocked = false;
    _pendingSwitch = null;
    notifyListeners();
  }

  List<Map<String, dynamic>> get properties => _properties;
  List<Map<String, dynamic>> get standaloneOutlets => _standaloneOutlets;
  Map<String, dynamic>? get user => _user;
  List<String> get permissions => _permissions;

  /// B3 rule, in one place so the server (ScopeController), the switcher
  /// and the role-matrix test all agree: "All branches" is owner and
  /// Property Manager only, never branch managers or any other role.
  static bool allBranchesAllowedFor({required bool isOwner, required String roleName}) {
    return isOwner || roleName == 'Property Manager';
  }

  bool get isOwner => _user?['is_owner'] == true;
  String get userRole => _user?['role']?.toString() ?? 'Staff';

  /// True if there is more than 1 selectable branch/property in total
  bool get hasMultipleScopes {
    int count = 0;
    for (final p in _properties) {
      final branches = (p['branches'] as List?) ?? [];
      count += branches.length;
    }
    count += _standaloneOutlets.length;
    return count > 1 || _properties.length > 1;
  }

  /// Compact single-line label for the AppBar scope row
  String get compactScopeLabel {
    final prop = _activePropertyName ?? 'Property';
    final branch = _activeOutletName ?? 'Main Branch';
    if (_activePropertyName == null || _activePropertyName == _activeOutletName) {
      return branch;
    }
    return '$prop / $branch';
  }

  bool can(String code) {
    if (isOwner || _permissions.contains('*') || _permissions.contains('owner.*')) return true;
    if (_permissions.contains(code)) return true;
    for (final pattern in _permissions) {
      if (pattern == '*' || pattern == 'owner.*') return true;
      if (pattern.endsWith('.*')) {
        final prefix = pattern.substring(0, pattern.length - 2);
        if (code == prefix || code.startsWith('$prefix.')) return true;
      }
    }
    return false;
  }

  Future<void> loadScope() async {
    _loading = true;
    _error = null;
    notifyListeners();

    try {
      final res = await _api.get('/scope');
      final data = res is Map<String, dynamic> && res.containsKey('data') 
          ? (res['data'] as Map<String, dynamic>) 
          : (res as Map<String, dynamic>);

      final current = data['current_scope'] as Map<String, dynamic>? ?? {};
      _activePropertyId = current['property_id'] != null ? int.tryParse(current['property_id'].toString()) : null;
      _activePropertyName = current['property_name']?.toString();
      _activeOutletId = current['outlet_id'] != null ? int.tryParse(current['outlet_id'].toString()) : null;
      _activeOutletName = current['outlet_name']?.toString();
      _activeModule = current['module']?.toString() ?? 'hotel';
      _scopeMode = current['scope_mode']?.toString() ?? 'single';
      if (_scopeMode == 'all') _activeOutletId = null;
      _allBranchesAvailable = data['all_branches_available'] == true;
      _loginAs = data['login_as'] as Map<String, dynamic>?;

      _properties = List<Map<String, dynamic>>.from(data['properties'] ?? []);
      _standaloneOutlets = List<Map<String, dynamic>>.from(data['standalone_outlets'] ?? []);
      _user = data['user'] as Map<String, dynamic>?;
      _permissions = List<String>.from(_user?['permissions'] ?? []);

      // Persist active scope
      if (_activePropertyId != null) {
        await _api.setCurrentPropertyId(_activePropertyId.toString());
      }
      if (_activeOutletId != null && _activeOutletId! > 0) {
        await _api.setCurrentOutletId(_activeOutletId.toString());
      }

      _scopeVersion++;
    } catch (e) {
      _error = e.toString();
    } finally {
      _loading = false;
      notifyListeners();
    }
  }

  Future<bool> switchScope({int? propertyId, int? outletId, String? module, String? scopeMode, bool saveDraft = false}) async {
    _loading = true;
    notifyListeners();

    try {
      final payload = <String, dynamic>{};
      if (propertyId != null) payload['property_id'] = propertyId;
      if (outletId != null) payload['outlet_id'] = outletId;
      if (module != null) payload['module'] = module;
      if (scopeMode != null) payload['scope_mode'] = scopeMode;
      // B1: tell the server about the caller's open POS order so it can
      // block (409 POS_ORDER_OPEN) or hold it as a draft.
      if (_openPosOrderId != null) payload['open_pos_order_id'] = _openPosOrderId;
      if (saveDraft) payload['save_draft'] = true;

      final res = await _api.post('/scope/switch', payload);
      final data = res is Map<String, dynamic> && res.containsKey('data')
          ? (res['data'] as Map<String, dynamic>)
          : (res as Map<String, dynamic>);
      final current = data['current_scope'] as Map<String, dynamic>? ?? {};

      _activePropertyId = current['property_id'] != null ? int.tryParse(current['property_id'].toString()) : _activePropertyId;
      _activePropertyName = current['property_name']?.toString() ?? _activePropertyName;
      _activeOutletId = current['outlet_id'] != null ? int.tryParse(current['outlet_id'].toString()) : _activeOutletId;
      _activeOutletName = current['outlet_name']?.toString() ?? _activeOutletName;
      _activeModule = current['module']?.toString() ?? _activeModule;
      _scopeMode = current['scope_mode']?.toString() ?? _scopeMode;
      if (_scopeMode == 'all') {
        _activeOutletId = null;
        _activeOutletName = null;
        _openPosOrderId = null;
        _posCartActive = false;
      }

      if (data['permissions'] != null) {
        _permissions = List<String>.from(data['permissions']);
      }

      // Persist active headers (clear the outlet header in all-branches mode:
      // writes need a single outlet, enforced server-side by outlet.resolve).
      if (_activePropertyId != null) {
        await _api.setCurrentPropertyId(_activePropertyId.toString());
      }
      if (_scopeMode == 'all') {
        await _api.setCurrentOutletId(null);
      } else if (_activeOutletId != null && _activeOutletId! > 0) {
        await _api.setCurrentOutletId(_activeOutletId.toString());
      }

      _posOrderBlocked = false;
      _pendingSwitch = null;
      _scopeVersion++;
      notifyListeners();
      return true;
    } catch (e) {
      _error = e.toString();
      // B1: the server refused because the caller's POS order is open.
      // Keep the requested target so the sheet can offer "Save as draft".
      if (_error!.contains('POS_ORDER_OPEN')) {
        _posOrderBlocked = true;
        _pendingSwitch = <String, dynamic>{
          'propertyId': propertyId,
          'outletId': outletId,
          'module': module,
          'scopeMode': scopeMode,
        }..removeWhere((_, v) => v == null);
      }
      notifyListeners();
      return false;
    } finally {
      _loading = false;
      notifyListeners();
    }
  }

  /// B1: save the blocking POS order as a draft, then complete the switch
  /// the user already asked for. For an unplaced cart, the POS screen's
  /// [onDraftPosCart] places it as a held order first; when no POS screen
  /// is registered the switch stays blocked and this returns false.
  Future<bool> draftOpenPosOrderAndSwitch() async {
    if (_posCartActive && _openPosOrderId == null) {
      final draft = onDraftPosCart;
      if (draft == null) return false;
      final placed = await draft();
      if (!placed) return false;
    }
    final pending = _pendingSwitch;
    _posOrderBlocked = false;
    return switchScope(
      propertyId: pending?['propertyId'] as int?,
      outletId: pending?['outletId'] as int?,
      module: pending?['module'] as String?,
      scopeMode: pending?['scopeMode'] as String?,
      saveDraft: true,
    );
  }

  /// B3: switch to the aggregated "All branches" scope for one property.
  /// Owner and Property Manager only (server enforces; the switcher hides
  /// the row for everyone else).
  Future<bool> switchToAllBranches(int propertyId) {
    return switchScope(propertyId: propertyId, scopeMode: 'all');
  }
}
