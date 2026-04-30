import 'package:flutter/foundation.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import '../../../core/api/api_client.dart';

class OutletProvider with ChangeNotifier {
  final ApiClient _api = ApiClient();
  final _storage = const FlutterSecureStorage();
  
  Map<String, dynamic>? _currentOutlet;
  List<Map<String, dynamic>> _outlets = [];
  bool _loading = false;
  String? _error;

  Map<String, dynamic>? get currentOutlet => _currentOutlet;
  List<Map<String, dynamic>> get outlets => _outlets;
  bool get loading => _loading;
  String? get error => _error;

  Future<void> loadOutlets() async {
    _loading = true;
    _error = null;
    notifyListeners();

    try {
      // Fetch outlets for the current business module
      final data = await _api.get('/business-outlets');
      _outlets = List<Map<String, dynamic>>.from(data['outlets'] ?? []);
      
      // Load current outlet from storage
      final outletId = await _api.getCurrentOutletId();
      if (outletId != null && _outlets.isNotEmpty) {
        _currentOutlet = _outlets.firstWhere(
          (outlet) => outlet['id'].toString() == outletId,
          orElse: () => _outlets.first,
        );
      } else if (_outlets.isNotEmpty) {
        _currentOutlet = _outlets.first;
        await _api.setCurrentOutletId(_currentOutlet!['id'].toString());
      }
    } catch (e) {
      _error = e.toString();
    } finally {
      _loading = false;
      notifyListeners();
    }
  }

  Future<void> setCurrentOutlet(Map<String, dynamic> outlet) async {
    _currentOutlet = outlet;
    await _api.setCurrentOutletId(outlet['id'].toString());
    notifyListeners();
  }

  Future<void> clearCurrentOutlet() async {
    _currentOutlet = null;
    await _api.setCurrentOutletId(null);
    notifyListeners();
  }

  Future<void> refreshOutlets() async {
    await loadOutlets();
  }

  Future<Map<String, dynamic>> createOutlet(Map<String, dynamic> data) async {
    _loading = true;
    notifyListeners();

    try {
      final result = await _api.post('/business-outlets/store', data);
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
      final result = await _api.post('/business-outlets/$id/update', data);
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
      await _api.post('/business-outlets/$id/delete', {});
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
      await _api.post('/business-outlets/$id/toggle-status', {});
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