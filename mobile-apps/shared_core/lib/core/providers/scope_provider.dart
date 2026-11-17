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

  List<Map<String, dynamic>> get properties => _properties;
  List<Map<String, dynamic>> get standaloneOutlets => _standaloneOutlets;
  Map<String, dynamic>? get user => _user;
  List<String> get permissions => _permissions;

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

  Future<bool> switchScope({int? propertyId, int? outletId, String? module}) async {
    _loading = true;
    notifyListeners();

    try {
      final payload = <String, dynamic>{};
      if (propertyId != null) payload['property_id'] = propertyId;
      if (outletId != null) payload['outlet_id'] = outletId;
      if (module != null) payload['module'] = module;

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

      if (data['permissions'] != null) {
        _permissions = List<String>.from(data['permissions']);
      }

      // Persist active headers
      if (_activePropertyId != null) {
        await _api.setCurrentPropertyId(_activePropertyId.toString());
      }
      if (_activeOutletId != null && _activeOutletId! > 0) {
        await _api.setCurrentOutletId(_activeOutletId.toString());
      }

      _scopeVersion++;
      notifyListeners();
      return true;
    } catch (e) {
      _error = e.toString();
      notifyListeners();
      return false;
    } finally {
      _loading = false;
      notifyListeners();
    }
  }
}
