import 'dart:convert';
import 'dart:math' as math;
import 'package:flutter/foundation.dart';
import 'package:http/http.dart' as http;
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/marketplace_analytics.dart';
import 'package:shared_core/core/services/offline_cache_service.dart';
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
  String _activeModule = 'hotel';
  Map<String, dynamic>? _upcomingBooking;
  bool _upcomingLoaded = false;

  // Marketplace instant search state
  List<Map<String, dynamic>> _marketplaceResults = [];
  bool _isSearchingMarketplace = false;
  String? _marketplaceError;
  // A6: true when the results on screen came from the offline cache
  // because the network failed — the UI shows the offline banner.
  bool _showingCachedResults = false;
  DateTime? _cachedResultsSavedAt;

  // Phase 4: Wishlist state
  List<Map<String, dynamic>> _wishlist = [];
  final Set<int> _wishlistedOutletIds = {};
  final Set<int> _wishlistedHotelIds = {};
  bool _loadingWishlist = false;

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

  // Marketplace getters
  List<Map<String, dynamic>> get marketplaceResults => List.unmodifiable(_marketplaceResults);
  bool get isSearchingMarketplace => _isSearchingMarketplace;
  String? get marketplaceError => _marketplaceError;
  bool get showingCachedResults => _showingCachedResults;
  DateTime? get cachedResultsSavedAt => _cachedResultsSavedAt;

  // Wishlist getters
  List<Map<String, dynamic>> get wishlist => List.unmodifiable(_wishlist);
  bool get loadingWishlist => _loadingWishlist;
  bool isSaved({int? outletId, int? hotelId}) {
    if (outletId != null && _wishlistedOutletIds.contains(outletId)) return true;
    if (hotelId != null && _wishlistedHotelIds.contains(hotelId)) return true;
    return false;
  }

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

  static const List<Map<String, dynamic>> _kIndianCities = [
    {'city': 'Indore', 'state': 'Madhya Pradesh', 'country': 'India', 'latitude': 22.7196, 'longitude': 75.8577},
    {'city': 'Bhopal', 'state': 'Madhya Pradesh', 'country': 'India', 'latitude': 23.2599, 'longitude': 77.4126},
    {'city': 'Ujjain', 'state': 'Madhya Pradesh', 'country': 'India', 'latitude': 23.1765, 'longitude': 75.7885},
    {'city': 'Jabalpur', 'state': 'Madhya Pradesh', 'country': 'India', 'latitude': 23.1815, 'longitude': 79.9864},
    {'city': 'Gwalior', 'state': 'Madhya Pradesh', 'country': 'India', 'latitude': 26.2183, 'longitude': 78.1828},
    {'city': 'Mumbai', 'state': 'Maharashtra', 'country': 'India', 'latitude': 19.0760, 'longitude': 72.8777},
    {'city': 'Pune', 'state': 'Maharashtra', 'country': 'India', 'latitude': 18.5204, 'longitude': 73.8567},
    {'city': 'Nagpur', 'state': 'Maharashtra', 'country': 'India', 'latitude': 21.1458, 'longitude': 79.0882},
    {'city': 'Nashik', 'state': 'Maharashtra', 'country': 'India', 'latitude': 19.9975, 'longitude': 73.7898},
    {'city': 'Delhi', 'state': 'Delhi', 'country': 'India', 'latitude': 28.7041, 'longitude': 77.1025},
    {'city': 'New Delhi', 'state': 'Delhi', 'country': 'India', 'latitude': 28.6139, 'longitude': 77.2090},
    {'city': 'Bengaluru', 'state': 'Karnataka', 'country': 'India', 'latitude': 12.9716, 'longitude': 77.5946},
    {'city': 'Hyderabad', 'state': 'Telangana', 'country': 'India', 'latitude': 17.3850, 'longitude': 78.4867},
    {'city': 'Ahmedabad', 'state': 'Gujarat', 'country': 'India', 'latitude': 23.0225, 'longitude': 72.5714},
    {'city': 'Surat', 'state': 'Gujarat', 'country': 'India', 'latitude': 21.1702, 'longitude': 72.8311},
    {'city': 'Chennai', 'state': 'Tamil Nadu', 'country': 'India', 'latitude': 13.0827, 'longitude': 80.2707},
    {'city': 'Kolkata', 'state': 'West Bengal', 'country': 'India', 'latitude': 22.5726, 'longitude': 88.3639},
    {'city': 'Jaipur', 'state': 'Rajasthan', 'country': 'India', 'latitude': 26.9124, 'longitude': 75.7873},
    {'city': 'Udaipur', 'state': 'Rajasthan', 'country': 'India', 'latitude': 24.5854, 'longitude': 73.7125},
    {'city': 'Lucknow', 'state': 'Uttar Pradesh', 'country': 'India', 'latitude': 26.8467, 'longitude': 80.9462},
    {'city': 'Kanpur', 'state': 'Uttar Pradesh', 'country': 'India', 'latitude': 26.4499, 'longitude': 80.3319},
    {'city': 'Varanasi', 'state': 'Uttar Pradesh', 'country': 'India', 'latitude': 25.3176, 'longitude': 82.9739},
    {'city': 'Agra', 'state': 'Uttar Pradesh', 'country': 'India', 'latitude': 27.1767, 'longitude': 78.0081},
    {'city': 'Chandigarh', 'state': 'Chandigarh', 'country': 'India', 'latitude': 30.7333, 'longitude': 76.7794},
    {'city': 'Goa', 'state': 'Goa', 'country': 'India', 'latitude': 15.2993, 'longitude': 74.1240},
    {'city': 'Kochi', 'state': 'Kerala', 'country': 'India', 'latitude': 9.9312, 'longitude': 76.2673},
    {'city': 'Patna', 'state': 'Bihar', 'country': 'India', 'latitude': 25.5941, 'longitude': 85.1376},
  ];

  Future<List<Map<String, dynamic>>> searchCities(String query) async {
    final q = query.trim();
    if (q.length < 2) return [];

    final List<Map<String, dynamic>> results = [];
    final Set<String> seen = {};

    // 1. Query Backend API
    try {
      final response = await _api.getPublic('public/cities/search?q=${Uri.encodeComponent(q)}');
      final list = _asList(response);
      for (final item in list) {
        final name = (item['city'] ?? item['name'] ?? '').toString();
        if (name.isNotEmpty && seen.add(name.toLowerCase())) {
          results.add(Map<String, dynamic>.from(item));
        }
      }
    } catch (_) {}

    // 2. Query Photon Geocoding API if backend returned few or empty
    if (results.length < 3) {
      try {
        final url = Uri.parse('https://photon.komoot.io/api/?q=${Uri.encodeComponent(q)}&limit=6');
        final resp = await http.get(url, headers: {'User-Agent': 'PixelGo-HMS/5.1.0'}).timeout(const Duration(seconds: 3));
        if (resp.statusCode == 200) {
          final data = jsonDecode(resp.body);
          final features = data['features'] as List? ?? [];
          for (final f in features) {
            final props = f['properties'] as Map? ?? {};
            final name = props['name']?.toString() ?? '';
            if (name.isEmpty || !seen.add(name.toLowerCase())) continue;
            final state = props['state']?.toString() ?? '';
            final country = props['country']?.toString() ?? 'India';
            final coords = f['geometry']?['coordinates'] as List?;
            results.add({
              'city': name,
              'name': name,
              'state': state,
              'country': country,
              'label': '$name${state.isNotEmpty ? ', $state' : ''}, $country',
              'vendor_count': 0,
              'latitude': coords != null && coords.length > 1 ? coords[1] : null,
              'longitude': coords != null && coords.isNotEmpty ? coords[0] : null,
              'is_local': false,
            });
          }
        }
      } catch (_) {}
    }

    // 3. Match against built-in Indian cities dataset
    final qLower = q.toLowerCase();
    for (final c in _kIndianCities) {
      final city = c['city'].toString();
      final state = c['state'].toString();
      if ((city.toLowerCase().contains(qLower) || state.toLowerCase().contains(qLower)) &&
          seen.add(city.toLowerCase())) {
        results.add({
          'city': city,
          'name': city,
          'state': state,
          'country': 'India',
          'label': '$city, $state, India',
          'vendor_count': 0,
          'latitude': c['latitude'],
          'longitude': c['longitude'],
          'is_local': false,
        });
      }
    }

    return results;
  }

  Future<Map<String, dynamic>?> reverseGeocode(double lat, double lng) async {
    // 1. Try backend
    try {
      final response = await _api.getPublic('public/places/reverse-geocode?lat=$lat&lng=$lng');
      if (response is Map && response['status'] == 'success' && response['data'] is Map) {
        return Map<String, dynamic>.from(response['data'] as Map);
      }
    } catch (_) {}

    // 2. Direct OpenStreetMap Nominatim fallback
    try {
      final url = Uri.parse('https://nominatim.openstreetmap.org/reverse?lat=$lat&lon=$lng&format=json');
      final resp = await http.get(url, headers: {'User-Agent': 'PixelGo-HMS/5.1.0 (contact@pixelgo.live)'}).timeout(const Duration(seconds: 4));
      if (resp.statusCode == 200) {
        final data = jsonDecode(resp.body);
        final addr = data['address'] as Map? ?? {};
        final city = addr['city'] ?? addr['town'] ?? addr['city_district'] ?? addr['county'] ?? addr['state_district'];
        final state = addr['state']?.toString() ?? '';
        final country = addr['country']?.toString() ?? 'India';
        if (city != null && city.toString().isNotEmpty) {
          return {
            'city': city.toString(),
            'name': city.toString(),
            'state': state,
            'country': country,
            'formatted_address': data['display_name'] ?? '$city, $state',
            'latitude': lat,
            'longitude': lng,
          };
        }
      }
    } catch (_) {}

    // 3. Distance match to built-in Indian cities
    Map<String, dynamic>? closest;
    double minDistance = double.infinity;
    for (final c in _kIndianCities) {
      final cLat = (c['latitude'] as num).toDouble();
      final cLng = (c['longitude'] as num).toDouble();
      final d = math.sqrt(math.pow(cLat - lat, 2) + math.pow(cLng - lng, 2));
      if (d < minDistance) {
        minDistance = d;
        closest = c;
      }
    }
    if (closest != null && minDistance < 1.0) {
      return {
        'city': closest['city'],
        'name': closest['city'],
        'state': closest['state'],
        'country': closest['country'],
        'formatted_address': '${closest['city']}, ${closest['state']}, India',
        'latitude': lat,
        'longitude': lng,
      };
    }

    return null;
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
    _selectedVendor = null; // S4-34: never show the previous vendor.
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

  /// Multi-vendor instant marketplace search (GET /api/public/search)
  /// Queries properties with date availability, capacity, pricing, and ratings
  Future<void> searchMarketplace({
    String? city,
    String? query,
    String? vertical,
    String? checkIn,
    String? checkOut,
    int? guests,
    int? rooms,
    num? minPrice,
    num? maxPrice,
    String? sort,
    int page = 1,
  }) async {
    final searchCity = (city != null && city.isNotEmpty) ? city : _selectedCity;
    if (searchCity.isEmpty && (query == null || query.trim().isEmpty)) {
      _marketplaceResults = [];
      _isSearchingMarketplace = false;
      notifyListeners();
      return;
    }
    _isSearchingMarketplace = true;
    _marketplaceError = null;
    notifyListeners();

    // Cache key is the full query string, built once so the offline
    // fallback looks up exactly what the success path stored.
    String cacheKey = '';
    try {
      final qParams = <String, String>{
        'page': page.toString(),
      };
      if (searchCity.isNotEmpty) {
        qParams['city'] = searchCity;
      }
      final searchVertical = vertical ?? _activeModule;
      if (searchVertical.isNotEmpty) qParams['vertical'] = searchVertical;
      if (checkIn != null && checkIn.isNotEmpty) qParams['check_in'] = checkIn;
      if (checkOut != null && checkOut.isNotEmpty) qParams['check_out'] = checkOut;
      if (guests != null && guests > 0) qParams['guests'] = guests.toString();
      if (rooms != null && rooms > 0) qParams['rooms'] = rooms.toString();
      if (minPrice != null && minPrice > 0) qParams['min_price'] = minPrice.toString();
      if (maxPrice != null && maxPrice > 0) qParams['max_price'] = maxPrice.toString();
      if (sort != null && sort.isNotEmpty) qParams['sort'] = sort;
      if (query != null && query.trim().isNotEmpty) qParams['search'] = query.trim();

      final qs = qParams.entries.map((e) => '${e.key}=${Uri.encodeComponent(e.value)}').join('&');
      cacheKey = qs;
      // A6: measure real search timing (reported, never claimed).
      MarketplaceAnalytics.instance.startTimer('search');
      final response = await _api.getPublic('public/search?$qs');
      await MarketplaceAnalytics.instance.stopAndReport('search');

      final dynamic raw = response is Map ? (response['results'] ?? response['data']) : response;
      if (raw is List) {
        _marketplaceResults = List<Map<String, dynamic>>.from(raw);
      } else if (raw is Map && raw['results'] is List) {
        _marketplaceResults = List<Map<String, dynamic>>.from(raw['results']);
      } else {
        _marketplaceResults = [];
      }
      // A6: cache the last good search for offline use.
      _showingCachedResults = false;
      _cachedResultsSavedAt = null;
      try {
        await OfflineCacheService.instance.putSearch(
          qs,
          jsonEncode(_marketplaceResults),
        );
      } catch (_) {
        // Cache failure must never break search.
      }
    } catch (e) {
      _marketplaceError = e.toString().replaceFirst('Exception: ', '');
      // A6: offline — serve the last cached search honestly, flagged
      // so the UI shows the offline banner instead of fresh results.
      try {
        final cached = await OfflineCacheService.instance.getSearch(cacheKey);
        if (cached != null) {
          final decoded = jsonDecode(cached.payload);
          if (decoded is List) {
            _marketplaceResults =
                List<Map<String, dynamic>>.from(decoded);
            _showingCachedResults = true;
            _cachedResultsSavedAt = cached.savedAt;
            _marketplaceError = null;
          }
        }
      } catch (_) {
        // No cache: the error above stands.
      }
      if (!_showingCachedResults) _marketplaceResults = [];
    } finally {
      _isSearchingMarketplace = false;
      notifyListeners();
    }
  }

  /// Places a 10-minute hold on room inventory (POST /api/v1/user/bookings/hold)
  /// A1: every hold carries a fresh Idempotency-Key so a retried tap or
  /// a dropped connection can never create a second hold.
  String _newIdempotencyKey() {
    final rand = math.Random();
    return 'idem_${DateTime.now().microsecondsSinceEpoch}_${rand.nextInt(1 << 32)}';
  }

  Future<Map<String, dynamic>> createHold({
    required int roomTypeId,
    required String checkIn,
    required String checkOut,
    required int rooms,
    String bookingType = 'daily',
  }) async {
    final normalizedBookingType = (bookingType == 'room' || bookingType.isEmpty) ? 'daily' : bookingType;
    final body = {
      'room_type_id': roomTypeId,
      'check_in': checkIn,
      'check_out': checkOut,
      'rooms': rooms,
      'booking_type': normalizedBookingType,
    };
    final response = await _api.postRaw(
      '/api/v1/user/bookings/hold',
      body,
      extraHeaders: {'Idempotency-Key': _newIdempotencyKey()},
    );
    if (response is Map) {
      return Map<String, dynamic>.from(response['data'] is Map ? response['data'] : response);
    }
    throw Exception('Failed to place inventory hold.');
  }

  /// Completes an atomic instant booking with the held inventory (POST /api/v1/user/bookings)
  /// A1: accepts an optional coupon code and loyalty points to burn;
  /// the server validates both inside the booking transaction.
  Future<Map<String, dynamic>> createInstantBooking({
    required String holdToken,
    required String contactName,
    required String contactNumber,
    String? contactEmail,
    String? customerGstin,
    String? placeOfSupply,
    String paymentMethod = 'pay_at_hotel',
    String? couponCode,
    int loyaltyPointsToBurn = 0,
    List<int>? extraServices,
  }) async {
    final body = {
      'hold_token': holdToken,
      'contact_name': contactName,
      'contact_number': contactNumber,
      if (contactEmail != null && contactEmail.isNotEmpty) 'contact_email': contactEmail,
      if (customerGstin != null && customerGstin.isNotEmpty) 'customer_gstin': customerGstin,
      if (placeOfSupply != null && placeOfSupply.isNotEmpty) 'place_of_supply': placeOfSupply,
      'payment_method': paymentMethod,
      if (couponCode != null && couponCode.isNotEmpty) 'coupon_code': couponCode,
      if (loyaltyPointsToBurn > 0) 'loyalty_points_to_burn': loyaltyPointsToBurn,
      if (extraServices != null && extraServices.isNotEmpty) 'extra_services': extraServices,
    };
    final response = await _api.postRaw(
      '/api/v1/user/bookings',
      body,
      extraHeaders: {'Idempotency-Key': _newIdempotencyKey()},
    );
    if (response is Map) {
      return Map<String, dynamic>.from(response['data'] is Map ? response['data'] : response);
    }
    throw Exception('Instant booking could not be completed.');
  }

  /// A1: validate a coupon against an order amount (no consumption yet).
  Future<Map<String, dynamic>> applyCoupon({
    required String code,
    required double amount,
    required int ownerId,
    int? outletId,
  }) async {
    final response = await _api.postRaw('/api/v1/user/bookings/coupon/apply', {
      'code': code,
      'amount': amount,
      'owner_id': ownerId,
      if (outletId != null) 'outlet_id': outletId,
    });
    if (response is Map) {
      return Map<String, dynamic>.from(
          response['data'] is Map ? response['data'] : response);
    }
    throw Exception('Coupon could not be applied.');
  }

  /// A1/A4: loyalty-burn quote for a booking total.
  Future<Map<String, dynamic>> loyaltyQuote(double amount) async {
    final response = await _api
        .postRaw('/api/v1/user/bookings/loyalty-quote', {'amount': amount});
    if (response is Map) {
      return Map<String, dynamic>.from(
          response['data'] is Map ? response['data'] : response);
    }
    throw Exception('Loyalty quote failed.');
  }

  /// A1: modify a booking's dates and/or room count before check-in.
  Future<Map<String, dynamic>> modifyBooking({
    required int bookingId,
    String? checkIn,
    String? checkOut,
    int? rooms,
  }) async {
    final response = await _api.patchRaw('/api/v1/user/bookings/$bookingId/modify', {
      if (checkIn != null) 'check_in': checkIn,
      if (checkOut != null) 'check_out': checkOut,
      if (rooms != null) 'rooms': rooms,
    });
    if (response is Map) {
      return Map<String, dynamic>.from(
          response['data'] is Map ? response['data'] : response);
    }
    throw Exception('Booking could not be modified.');
  }

  /// A4: one-tap rebook from a completed booking — returns a fresh hold.
  Future<Map<String, dynamic>> rebookBooking({
    required int bookingId,
    required String checkIn,
    required String checkOut,
    int? rooms,
  }) async {
    final response = await _api.postRaw('/api/v1/user/bookings/$bookingId/rebook', {
      'check_in': checkIn,
      'check_out': checkOut,
      if (rooms != null) 'rooms': rooms,
    });
    if (response is Map) {
      return Map<String, dynamic>.from(
          response['data'] is Map ? response['data'] : response);
    }
    throw Exception('Booking could not be rebooked.');
  }

  /// A4: create a price alert from a search result.
  Future<Map<String, dynamic>> createPriceAlert({
    required int outletId,
    required double targetPrice,
    int? roomTypeId,
    String? city,
    String? checkIn,
    String? checkOut,
  }) async {
    final response = await _api.postRaw('/api/v1/user/price-alerts', {
      'outlet_id': outletId,
      'target_price': targetPrice,
      if (roomTypeId != null) 'room_type_id': roomTypeId,
      if (city != null && city.isNotEmpty) 'city': city,
      if (checkIn != null && checkIn.isNotEmpty) 'check_in': checkIn,
      if (checkOut != null && checkOut.isNotEmpty) 'check_out': checkOut,
    });
    if (response is Map) {
      return Map<String, dynamic>.from(
          response['data'] is Map ? response['data'] : response);
    }
    throw Exception('Price alert could not be created.');
  }

  /// A3: charge-to-room folio for a booking.
  Future<Map<String, dynamic>> fetchFolio(int bookingId) async {
    final response =
        await _api.getRaw('/api/v1/user/bookings/$bookingId/folio');
    if (response is Map) {
      return Map<String, dynamic>.from(
          response['data'] is Map ? response['data'] : response);
    }
    throw Exception('Folio could not be loaded.');
  }

  /// Phase 4: Fetch wishlist items (GET /api/v1/user/wishlist)
  Future<void> fetchWishlist() async {
    _loadingWishlist = true;
    notifyListeners();
    try {
      final res = await _api.getRaw('/api/v1/user/wishlist');
      final dynamic raw = res is Map ? (res['items'] ?? res['data']) : res;
      if (raw is List) {
        _wishlist = List<Map<String, dynamic>>.from(raw);
      } else if (raw is Map && raw['items'] is List) {
        _wishlist = List<Map<String, dynamic>>.from(raw['items']);
      } else {
        _wishlist = [];
      }
      _wishlistedOutletIds.clear();
      _wishlistedHotelIds.clear();
      for (final item in _wishlist) {
        final outId = (item['outlet_id'] as num?)?.toInt();
        if (outId != null && outId > 0) _wishlistedOutletIds.add(outId);
        final hotId = (item['hotel_id'] as num?)?.toInt();
        if (hotId != null && hotId > 0) _wishlistedHotelIds.add(hotId);
      }
    } catch (_) {
      _wishlist = [];
    } finally {
      _loadingWishlist = false;
      notifyListeners();
    }
  }

  /// Phase 4: Toggle saved status for an outlet/hotel (POST /api/v1/user/wishlist/toggle)
  Future<bool> toggleWishlist({int? outletId, int? hotelId}) async {
    try {
      final body = <String, dynamic>{};
      if (outletId != null) body['outlet_id'] = outletId;
      if (hotelId != null) body['hotel_id'] = hotelId;

      final res = await _api.postRaw('/api/v1/user/wishlist/toggle', body);
      final isSaved = res is Map && (res['is_saved'] == true || (res['data'] is Map && res['data']['is_saved'] == true));

      if (isSaved) {
        if (outletId != null) _wishlistedOutletIds.add(outletId);
        if (hotelId != null) _wishlistedHotelIds.add(hotelId);
      } else {
        if (outletId != null) _wishlistedOutletIds.remove(outletId);
        if (hotelId != null) _wishlistedHotelIds.remove(hotelId);
      }
      // Refresh list in background
      // ignore: discarded_futures
      fetchWishlist();
      notifyListeners();
      return isSaved;
    } catch (e) {
      // S4-29: the caller must show "Could not save — try again" and
      // leave local state alone; returning false would lie about it.
      throw Exception(e.toString().replaceFirst('Exception: ', ''));
    }
  }

  /// Phase 4: Fetch verified reviews for an outlet or hotel (GET /api/public/outlets/{id}/reviews)
  /// S4-30: throws on failure — the caller shows an error state with Retry
  /// instead of silently pretending there are no reviews.
  Future<Map<String, dynamic>> fetchOutletReviews(int propertyId) async {
    final res = await _api.getPublic('public/outlets/$propertyId/reviews');
    if (res is Map) {
      return Map<String, dynamic>.from(res['data'] is Map ? res['data'] : res);
    }
    throw Exception('Failed to load reviews.');
  }

  /// Phase 4: Submit a verified guest review (POST /api/v1/user/hotels/{id}/review)
  Future<Map<String, dynamic>> submitReview({
    required int propertyId,
    required int rating,
    String? comment,
    int? bookingId,
    bool isOutlet = true,
  }) async {
    final endpoint = isOutlet
        ? '/api/v1/user/outlets/$propertyId/review'
        : '/api/v1/user/hotels/$propertyId/review';
    final body = {
      'rating': rating,
      if (comment != null && comment.isNotEmpty) 'comment': comment,
      if (bookingId != null && bookingId > 0) 'booking_id': bookingId,
    };
    final res = await _api.postRaw(endpoint, body);
    if (res is Map) {
      return Map<String, dynamic>.from(res['data'] is Map ? res['data'] : res);
    }
    throw Exception('Failed to submit review.');
  }

  /// Phase 5: Fetch restaurant menu (GET /api/public/restaurants/{outletId}/menu)
  /// S4-30: throws on failure so the caller can show an error state.
  Future<Map<String, dynamic>> fetchRestaurantMenu(int outletId) async {
    final res = await _api.getPublic('public/restaurants/$outletId/menu');
    if (res is Map) {
      return Map<String, dynamic>.from(res['data'] is Map ? res['data'] : res);
    }
    throw Exception('Failed to load menu.');
  }

  /// Phase 5: Fetch bar menu (GET /api/public/bars/{outletId}/menu)
  Future<Map<String, dynamic>> fetchBarMenu(int outletId) async {
    final res = await _api.getPublic('public/bars/$outletId/menu');
    if (res is Map) {
      return Map<String, dynamic>.from(res['data'] is Map ? res['data'] : res);
    }
    throw Exception('Failed to load menu.');
  }

  /// S4-24: outlet time slots for a date
  /// (GET /api/public/restaurants|bars/{outletId}/slots?date=YYYY-MM-DD&type=restaurant|bar).
  /// Returns the slot list; an empty list means the venue has not
  /// configured slots (the caller must say so, not invent times).
  Future<List<Map<String, dynamic>>> fetchOutletSlots({
    required int outletId,
    required String date,
    required String type,
  }) async {
    final res = await _api.getPublic(
      'public/${type == 'bar' ? 'bars' : 'restaurants'}/$outletId/slots?date=$date&type=$type',
    );
    if (res is Map) {
      final data = res['data'] is Map ? res['data'] as Map : res;
      final raw = data['slots'];
      if (raw is List) return List<Map<String, dynamic>>.from(raw);
    }
    return [];
  }

  /// Phase 5: Book a dining or bar table (POST /api/v1/user/dining/{outletId}/table-reservations)
  Future<Map<String, dynamic>> bookDiningTable({
    required int outletId,
    required String guestName,
    required String guestPhone,
    required int guestsCount,
    required String reservationDate,
    required String timeSlot,
    String? guestEmail,
    String? specialRequests,
    String reservationType = 'restaurant',
    int? outletSlotId,
    String? dateOfBirth,
    bool? ageConfirmed,
  }) async {
    final body = {
      'guest_name': guestName,
      'guest_phone': guestPhone,
      if (guestEmail != null && guestEmail.isNotEmpty) 'guest_email': guestEmail,
      'guests_count': guestsCount,
      'reservation_date': reservationDate,
      'time_slot': timeSlot,
      if (specialRequests != null && specialRequests.isNotEmpty) 'special_requests': specialRequests,
      'reservation_type': reservationType,
      if (outletSlotId != null) 'outlet_slot_id': outletSlotId,
      if (dateOfBirth != null && dateOfBirth.isNotEmpty) 'date_of_birth': dateOfBirth,
      if (ageConfirmed != null) 'age_confirmed': ageConfirmed,
    };
    final res = await _api.postRaw('/api/v1/user/dining/$outletId/table-reservations', body);
    if (res is Map) {
      return Map<String, dynamic>.from(res['data'] is Map ? res['data'] : res);
    }
    throw Exception('Failed to book table.');
  }

  /// Phase 5: Place food order to kitchen (POST /api/v1/user/restaurants/{outletId}/orders)
  Future<Map<String, dynamic>> placeRestaurantOrder({
    required int outletId,
    required List<Map<String, dynamic>> items,
    required String guestName,
    required String guestMobile,
    String mode = 'dine_in',
    int? tableId,
    String? roomNo,
  }) async {
    final body = {
      'items': items,
      'guest_name': guestName,
      'guest_mobile': guestMobile,
      'mode': mode,
      if (tableId != null) 'table_id': tableId,
      if (roomNo != null && roomNo.isNotEmpty) 'room_no': roomNo,
    };
    final res = await _api.postRaw('/api/v1/user/restaurants/$outletId/orders', body);
    if (res is Map) {
      return Map<String, dynamic>.from(res['data'] is Map ? res['data'] : res);
    }
    throw Exception('Failed to place food order.');
  }

  Future<Map<String, dynamic>> placeBarOrder({
    required int outletId,
    required List<Map<String, dynamic>> items,
    required String guestName,
    required String guestMobile,
    String mode = 'dine_in',
    int? tableId,
    String? roomNo,
    String? dateOfBirth,
    bool? ageConfirmed,
  }) async {
    final body = {
      'items': items,
      'guest_name': guestName,
      'guest_mobile': guestMobile,
      'mode': mode,
      if (tableId != null) 'table_id': tableId,
      if (roomNo != null && roomNo.isNotEmpty) 'room_no': roomNo,
      if (dateOfBirth != null && dateOfBirth.isNotEmpty) 'date_of_birth': dateOfBirth,
      if (ageConfirmed != null) 'age_confirmed': ageConfirmed,
    };
    final res = await _api.postRaw('/api/v1/user/bars/$outletId/orders', body);
    if (res is Map) {
      return Map<String, dynamic>.from(res['data'] is Map ? res['data'] : res);
    }
    throw Exception('Failed to place bar order.');
  }

  static const _kSavedOfferCode = 'saved_offer_code';

  /// S4-18: the code a guest saved from an offer deep link, prefilled at
  /// checkout. SharedPreferences so it survives the search flow.
  Future<void> saveOfferCode(String code) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(_kSavedOfferCode, code.trim());
  }

  Future<String?> loadSavedOfferCode() async {
    final prefs = await SharedPreferences.getInstance();
    final code = prefs.getString(_kSavedOfferCode);
    return code != null && code.trim().isNotEmpty ? code.trim() : null;
  }

  Future<void> clearSavedOfferCode() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(_kSavedOfferCode);
  }

  void clearSelection() {
    _selectedVendor = null;
    _selectedOutlet = null;
    notifyListeners();
  }
}
