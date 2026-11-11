import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_preferences/shared_preferences.dart';

class DiscoveryProvider extends ChangeNotifier {
  final ApiClient _api = ApiClient();

  static const _kCity = 'discovery_city';
  static const _kFilters = 'discovery_last_search';
  static const _kLastVendorSlug = 'discovery_last_vendor_slug';
  static const _kLastVendorName = 'discovery_last_vendor_name';
  static const _kLastOutletId = 'discovery_last_outlet_id';
  static const _kLastOutletName = 'discovery_last_outlet_name';
  static const _kRecentCities = 'discovery_recent_cities';

  List<Map<String, dynamic>> _locations = [];
  List<Map<String, dynamic>> _vendors = [];
  Map<String, dynamic>? _selectedVendor;
  Map<String, dynamic>? _selectedOutlet;
  bool _isLoading = false;
  String? _error;
  String _selectedCity = '';
  String _activeModule = '';
  Map<String, dynamic>? _upcomingBooking;
  bool _upcomingLoaded = false;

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
  Map<String, dynamic>? get upcomingBooking => _upcomingBooking;
  bool get upcomingLoaded => _upcomingLoaded;
  bool get hasSearched => _lastSearchFilters.isNotEmpty;

  /// Restores persisted discovery state (city, last search, last viewed).
  /// Call once at startup; home renders from it before any network call.
  Future<void> bootstrap() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final city = prefs.getString(_kCity) ?? '';
      final filtersRaw = prefs.getString(_kFilters);
      if (filtersRaw != null && filtersRaw.isNotEmpty) {
        final decoded = jsonDecode(filtersRaw);
        if (decoded is Map) _lastSearchFilters = Map<String, dynamic>.from(decoded);
      }
      _lastViewedVendorSlug = prefs.getString(_kLastVendorSlug);
      _lastViewedVendorName = prefs.getString(_kLastVendorName);
      _lastViewedOutletId = prefs.getInt(_kLastOutletId);
      _lastViewedOutletName = prefs.getString(_kLastOutletName);
      _recentCities
        ..clear()
        ..addAll(prefs.getStringList(_kRecentCities) ?? []);
      if (city.isNotEmpty) {
        _selectedCity = city;
        _addRecentCity(city);
      }
      _markState();
      notifyListeners();
      if (_selectedCity.isNotEmpty) {
        // ignore: discarded_futures
        fetchVendors();
      }
    } catch (_) {
      // Persistence is a convenience, never a blocker.
    }
  }

  Future<void> _persist() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      if (_selectedCity.isNotEmpty) {
        await prefs.setString(_kCity, _selectedCity);
      }
      await prefs.setString(_kFilters, jsonEncode(_lastSearchFilters));
      if (_lastViewedVendorSlug != null) {
        await prefs.setString(_kLastVendorSlug, _lastViewedVendorSlug!);
      }
      if (_lastViewedVendorName != null) {
        await prefs.setString(_kLastVendorName, _lastViewedVendorName!);
      }
      if (_lastViewedOutletId != null) {
        await prefs.setInt(_kLastOutletId, _lastViewedOutletId!);
      }
      if (_lastViewedOutletName != null) {
        await prefs.setString(_kLastOutletName, _lastViewedOutletName!);
      }
      await prefs.setStringList(_kRecentCities, _recentCities);
    } catch (_) {}
  }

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
    // ignore: discarded_futures
    _persist();
  }

  void trackOutletView(int outletId, String name) {
    _lastViewedOutletId = outletId;
    _lastViewedOutletName = name;
    _markState();
    notifyListeners();
    // ignore: discarded_futures
    _persist();
  }

  /// `_processResponse` unwraps the `{status, data}` envelope, so a list
  /// payload arrives as a bare List and `response['data']` throws
  /// "Invalid argument (index): 'data'" on it (locations, cities/search,
  /// vendors all return lists). Accept both shapes.
  static List<Map<String, dynamic>> _asList(dynamic response) {
    final data =
        response is List ? response : (response is Map ? response['data'] : null);
    if (data is! List) return <Map<String, dynamic>>[];
    return List<Map<String, dynamic>>.from(data);
  }

  Future<void> fetchLocations() async {
    _isLoading = true; _error = null; notifyListeners();
    try {
      final response = await _api.getPublic('public/locations');
      _locations = _asList(response);
    } catch (e) { _error = e.toString(); }
    _isLoading = false; notifyListeners();
  }

  Future<List<Map<String, dynamic>>> searchCities(String query) async {
    if (query.length < 2) return [];
    try {
      final response = await _api.getPublic('public/cities/search?q=${Uri.encodeComponent(query)}');
      return _asList(response);
    } catch (e) {
      return [];
    }
  }

  void setCity(String city) {
    _selectedCity = city;
    _addRecentCity(city);
    notifyListeners();
    // ignore: discarded_futures
    _persist();
    fetchVendors();
  }

  void setModuleFilter(String module) {
    _activeModule = module;
    notifyListeners();
    fetchVendors(module: module.isEmpty ? null : module);
  }

  Future<void> fetchVendors({String? module, String? search}) async {
    if (_selectedCity.isEmpty) return;
    _isLoading = true; _error = null; _activeModule = module ?? _activeModule;
    notifyListeners();
    try {
      var url = 'public/vendors?city=${Uri.encodeComponent(_selectedCity)}&per_page=20';
      if (_activeModule.isNotEmpty) url += '&module=$_activeModule';
      // The vendors endpoint supports ?search= (matches seo_title and
      // the owner's first/last name). Wired to the search screen's field.
      if (search != null && search.trim().isNotEmpty) {
        url += '&search=${Uri.encodeComponent(search.trim())}';
      }
      final response = await _api.getPublic(url);
      _vendors = _asList(response);
    } catch (e) { _error = e.toString(); }
    _isLoading = false; notifyListeners();
  }

  Future<Map<String, dynamic>?> fetchVendorDetail(String slug) async {
    _isLoading = true; notifyListeners();
    try {
      final response = await _api.getPublic('public/vendors/$slug');
      _selectedVendor = response['data'] as Map<String, dynamic>;
      final name = _selectedVendor?['owner_name'] ?? _selectedVendor?['title'] ?? '';
      trackVendorView(slug, name.toString());
      return _selectedVendor;
    } catch (e) { _error = e.toString(); return null; }
    finally { _isLoading = false; notifyListeners(); }
  }

  Future<void> fetchOutletDetail(int outletId) async {
    _isLoading = true; notifyListeners();
    try {
      final response = await _api.getPublic('public/outlets/$outletId');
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

  Map<String, Map<String, dynamic>> _occasionOutlets = {};
  bool _occasionLoading = false;

  Map<String, Map<String, dynamic>> get occasionOutlets =>
      Map.unmodifiable(_occasionOutlets);
  bool get occasionLoading => _occasionLoading;

  /// One representative outlet per vertical, picked from real vendor data
  /// in the current city (first outlet of the first vendor that has one).
  /// Used only for the home "Book by occasion" tiles. A vertical with no
  /// outlet in this city simply has no tile — never a placeholder.
  Future<void> fetchOccasionOutlets() async {
    if (_selectedCity.isEmpty || _vendors.isEmpty || _occasionLoading) return;
    _occasionLoading = true;
    notifyListeners();
    try {
      const modules = ['resort', 'restaurant', 'banquet', 'bar'];
      final found = <String, Map<String, dynamic>>{};
      for (final vendor in _vendors.take(4)) {
        if (found.length == modules.length) break;
        final slug = vendor['slug']?.toString() ?? '';
        if (slug.isEmpty) continue;
        try {
          final res = await _api.getPublic('public/vendors/$slug');
          final data = res is Map ? res as Map<String, dynamic> : <String, dynamic>{};
          final mods = data['modules'] as List<dynamic>? ?? [];
          for (final mod in mods) {
            if (mod is! Map) continue;
            final code = (mod['module']?.toString() ?? mod['slug']?.toString() ?? '');
            if (!modules.contains(code) || found.containsKey(code)) continue;
            final outlets = mod['outlets'] as List<dynamic>? ?? [];
            if (outlets.isNotEmpty && outlets.first is Map) {
              found[code] = Map<String, dynamic>.from(outlets.first as Map);
            }
          }
        } catch (_) {}
      }
      _occasionOutlets = found;
    } catch (_) {}
    _occasionLoading = false;
    notifyListeners();
  }

  /// Next upcoming active booking for the signed-in guest, or null.
  /// Source: GET /api/booking/history (auth:sanctum, guest role). Returns
  /// null for logged-out users instead of throwing.
  Future<void> fetchUpcomingBooking() async {
    _upcomingLoaded = false;
    try {
      final response = await _api.get('/booking/history');
      final list = response is Map
          ? (response['data'] as List<dynamic>? ??
              response['bookings'] as List<dynamic>? ?? [])
          : [];
      Map<String, dynamic>? next;
      final now = DateTime.now();
      for (final item in list) {
        if (item is! Map) continue;
        final row = Map<String, dynamic>.from(item);
        final status = (row['status']?.toString() ?? '').toLowerCase();
        if (status.contains('cancel') || status.contains('refund')) continue;
        final checkInRaw = row['check_in']?.toString() ?? row['checkin_date']?.toString();
        if (checkInRaw == null || checkInRaw.isEmpty) continue;
        final checkIn = DateTime.tryParse(checkInRaw);
        if (checkIn == null) continue;
        if (checkIn.isBefore(now.subtract(const Duration(days: 1)))) continue;
        if (next == null) {
          next = row;
        } else {
          final prevRaw = next['check_in']?.toString() ?? next['checkin_date']?.toString();
          final prev = DateTime.tryParse(prevRaw ?? '');
          if (prev == null || checkIn.isBefore(prev)) next = row;
        }
      }
      _upcomingBooking = next;
    } catch (_) {
      _upcomingBooking = null;
    }
    _upcomingLoaded = true;
    notifyListeners();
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
    // ignore: discarded_futures
    _persist();
  }

  void clearSelection() {
    _selectedVendor = null;
    _selectedOutlet = null;
    notifyListeners();
  }
}
