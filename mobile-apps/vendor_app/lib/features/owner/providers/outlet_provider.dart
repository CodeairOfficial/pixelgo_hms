import 'package:flutter/foundation.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_core/core/api/api_client.dart';

class OutletProvider with ChangeNotifier {
  final ApiClient _api = ApiClient();
  final _storage = const FlutterSecureStorage();
  
  Map<String, dynamic>? _currentOutlet;
  List<Map<String, dynamic>> _outlets = [];
  bool _loading = false;
  String? _error;
  int _outletVersion = 0;

  Map<String, dynamic>? get currentOutlet => _currentOutlet;
  List<Map<String, dynamic>> get outlets => _outlets;
  bool get loading => _loading;
  String? get error => _error;

  /// Increments on every successful outlet switch (including the initial
  /// hydrate in [loadOutlets]). Screens that hold outlet-scoped data should
  /// watch this — e.g. `context.select<OutletProvider, int>((p) => p.outletVersion)`
  /// inside build, or `outletProvider.addListener(refetch)` in initState — and
  /// refetch when it changes. The X-Outlet-Id request header is updated
  /// before the counter advances, so any fetch triggered by the change will
  /// already be scoped to the new outlet.
  int get outletVersion => _outletVersion;

  Future<void> loadOutlets() async {
    _loading = true;
    _error = null;
    notifyListeners();

    try {
      // Fetch outlets for the current business module
      final data = await _api.get('/features/business-outlets');
      _outlets = List<Map<String, dynamic>>.from(data['outlets'] ?? []);
      
      // Load current outlet from storage
      final outletId = await _api.getCurrentOutletId();
      if (outletId != null && _outlets.isNotEmpty) {
        _currentOutlet = _outlets.firstWhere(
          (outlet) => outlet['id'].toString() == outletId,
          orElse: () => _outlets.first,
        );
        if (_currentOutlet!['id'].toString() != outletId) {
          await _api.setCurrentOutletId(_currentOutlet!['id'].toString());
        }
      } else if (_outlets.isNotEmpty) {
        _currentOutlet = _outlets.first;
        await _api.setCurrentOutletId(_currentOutlet!['id'].toString());
      }
      _outletVersion++;
    } catch (e) {
      _error = e.toString();
    } finally {
      _loading = false;
      notifyListeners();
    }
  }

  Future<void> setCurrentOutlet(Map<String, dynamic> outlet) async {
    final newId = outlet['id']?.toString();
    final currentId = _currentOutlet?['id']?.toString();
    if (newId == null) return;

    _currentOutlet = outlet;
    await _api.setCurrentOutletId(newId);
    if (newId != currentId) {
      _outletVersion++;
    }
    notifyListeners();
  }

  Future<void> clearCurrentOutlet() async {
    if (_currentOutlet == null) return;
    _currentOutlet = null;
    await _api.setCurrentOutletId(null);
    _outletVersion++;
    notifyListeners();
  }

  Future<void> refreshOutlets() async {
    await loadOutlets();
  }

  Future<Map<String, dynamic>> createOutlet(Map<String, dynamic> data) async {
    _loading = true;
    notifyListeners();

    try {
      final result = await _api.post('/features/business-outlets/store', data);
      await refreshOutlets();
      return result;
    } catch (e) {
      _error = e.toString();
      rethrow;
    } finally {
      _loading = false;
      notifyListeners();
    }
  }

  Future<Map<String, dynamic>> updateOutlet(int id, Map<String, dynamic> data) async {
    _loading = true;
    notifyListeners();

    try {
      final result = await _api.post('/features/business-outlets/$id/update', data);
      await refreshOutlets();
      return result;
    } catch (e) {
      _error = e.toString();
      rethrow;
    } finally {
      _loading = false;
      notifyListeners();
    }
  }

  Future<void> deleteOutlet(int id) async {
    _loading = true;
    notifyListeners();

    try {
      await _api.post('/features/business-outlets/$id/delete', {});
      await refreshOutlets();
    } catch (e) {
      _error = e.toString();
      rethrow;
    } finally {
      _loading = false;
      notifyListeners();
    }
  }

  Future<void> toggleOutletStatus(int id) async {
    _loading = true;
    notifyListeners();

    try {
      await _api.post('/features/business-outlets/$id/toggle-status', {});
      await refreshOutlets();
    } catch (e) {
      _error = e.toString();
      rethrow;
    } finally {
      _loading = false;
      notifyListeners();
    }
  }

  // Get outlets by module (business type)
  List<Map<String, dynamic>> getOutletsByModule(String module) {
    return _outlets.where((outlet) => outlet['module'] == module).toList();
  }

  // Get current outlet ID
  String? get currentOutletId => _currentOutlet?['id']?.toString();

  // Check if user has multiple outlets
  bool get hasMultipleOutlets => _outlets.length > 1;
}