import 'package:flutter/foundation.dart';
import 'package:shared_core/core/api/api_client.dart';

class DiscoveryProvider extends ChangeNotifier {
  final ApiClient _api = ApiClient();

  List<Map<String, dynamic>> _locations = [];
  List<Map<String, dynamic>> _vendors = [];
  Map<String, dynamic>? _selectedVendor;
  Map<String, dynamic>? _selectedOutlet;
  bool _isLoading = false;
  String? _error;
  String _selectedCity = '';
  String _activeModule = '';

  // IKEA Effect persistent state
  String? _lastViewedVendorSlug;
  String? _lastViewedVendorName;
  int? _lastViewedOutletId;
  String? _lastViewedOutletName;
  final List<String> _recentCities = [];
  bool _hasExistingState = false;

  List<Map<String, dynamic>> get locations => _locations;
  List<Map<String, dynamic>> get vendors => _vendors;
  Map<String, dynamic>? get selectedVendor => _selectedVendor;
  Map<String, dynamic>? get selectedOutlet => _selectedOutlet;
  bool get isLoading => _isLoading;
  String? get error => _error;
  String get selectedCity => _selectedCity;
  String get activeModule => _activeModule;

  // IKEA getters
  String? get lastViewedVendorSlug => _lastViewedVendorSlug;
  String? get lastViewedVendorName => _lastViewedVendorName;
  int? get lastViewedOutletId => _lastViewedOutletId;
  String? get lastViewedOutletName => _lastViewedOutletName;
  List<String> get recentCities => List.unmodifiable(_recentCities);
  bool get hasExistingState => _hasExistingState;

  void _markState() {
    _hasExistingState = _selectedCity.isNotEmpty || _recentCities.isNotEmpty || _lastViewedVendorSlug != null;
  }

  void _addRecentCity(String city) {
    _recentCities.remove(city);
    _recentCities.insert(0, city);
    if (_recentCities.length > 6) _recentCities.removeRange(6, _recentCities.length);
    _markState();
  }

  void trackVendorView(String slug, String name) {
    _lastViewedVendorSlug = slug;
    _lastViewedVendorName = name;
    _markState();
    notifyListeners();
  }

  void trackOutletView(int outletId, String name) {
    _lastViewedOutletId = outletId;
    _lastViewedOutletName = name;
    _markState();
    notifyListeners();
  }

  Future<void> fetchLocations() async {
    _isLoading = true; _error = null; notifyListeners();
    try {
      final response = await _api.get('public/locations');
      _locations = List<Map<String, dynamic>>.from(response['data'] ?? []);
    } catch (e) { _error = e.toString(); }
    _isLoading = false; notifyListeners();
  }

  Future<List<Map<String, dynamic>>> searchCities(String query) async {
    if (query.length < 2) return [];
    try {
      final response = await _api.get('public/cities/search?q=${Uri.encodeComponent(query)}');
      return List<Map<String, dynamic>>.from(response['data'] ?? []);
    } catch (e) {
      return [];
    }
  }

  void setCity(String city) {
    _selectedCity = city;
    _addRecentCity(city);
    notifyListeners();
    fetchVendors();
  }

  void setModuleFilter(String module) {
    _activeModule = module;
    notifyListeners();
    fetchVendors(module: module.isEmpty ? null : module);
  }

  Future<void> fetchVendors({String? module}) async {
    if (_selectedCity.isEmpty) return;
    _isLoading = true; _error = null; _activeModule = module ?? _activeModule;
    notifyListeners();
    try {
      var url = 'public/vendors?city=${Uri.encodeComponent(_selectedCity)}&per_page=20';
      if (_activeModule.isNotEmpty) url += '&module=$_activeModule';
      final response = await _api.get(url);
      _vendors = List<Map<String, dynamic>>.from(response['data'] ?? []);
    } catch (e) { _error = e.toString(); }
    _isLoading = false; notifyListeners();
  }

  Future<void> fetchVendorDetail(String slug) async {
    _isLoading = true; notifyListeners();
    try {
      final response = await _api.get('public/vendors/$slug');
      _selectedVendor = response['data'] as Map<String, dynamic>;
      final name = _selectedVendor?['owner_name'] ?? _selectedVendor?['title'] ?? '';
      trackVendorView(slug, name.toString());
    } catch (e) { _error = e.toString(); }
    _isLoading = false; notifyListeners();
  }

  Future<void> fetchOutletDetail(int outletId) async {
    _isLoading = true; notifyListeners();
    try {
      final response = await _api.get('public/outlets/$outletId');
      _selectedOutlet = response['data'] as Map<String, dynamic>;
      final name = _selectedOutlet?['name'] ?? '';
      trackOutletView(outletId, name.toString());
    } catch (e) { _error = e.toString(); }
    _isLoading = false; notifyListeners();
  }

  List<Map<String, dynamic>> getOutletsByModule(String moduleCode) {
    if (_selectedVendor == null) return [];
    final modules = _selectedVendor!['modules'] as List<dynamic>? ?? [];
    for (final mod in modules) {
      if (mod is Map && (mod['code'] == moduleCode || mod['slug'] == moduleCode)) {
        return List<Map<String, dynamic>>.from(mod['outlets'] ?? []);
      }
    }
    return [];
  }

  /// Persisted filter state for smart defaults across navigation
  Map<String, dynamic> _lastSearchFilters = {};

  Map<String, dynamic> get lastSearchFilters => Map.unmodifiable(_lastSearchFilters);

  void saveSearchFilters({int? adults, int? children, int? rooms, String? checkIn, String? checkOut}) {
    if (adults != null) _lastSearchFilters['adults'] = adults;
    if (children != null) _lastSearchFilters['children'] = children;
    if (rooms != null) _lastSearchFilters['rooms'] = rooms;
    if (checkIn != null) _lastSearchFilters['check_in'] = checkIn;
    if (checkOut != null) _lastSearchFilters['checkout'] = checkOut;
    notifyListeners();
  }

  void clearSelection() {
    _selectedVendor = null;
    _selectedOutlet = null;
    notifyListeners();
  }
}
