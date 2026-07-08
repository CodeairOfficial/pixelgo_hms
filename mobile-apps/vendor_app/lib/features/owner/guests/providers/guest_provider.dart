import 'package:flutter/foundation.dart';
import 'package:shared_core/core/api/api_client.dart';

class GuestProvider with ChangeNotifier {
  final ApiClient _api = ApiClient();

  // --- Guest list state ---
  List<Map<String, dynamic>> _guests = [];
  bool _guestListLoading = false;
  bool _guestListPaging = false;
  String? _guestListError;
  int _guestPage = 1;
  int _guestLastPage = 1;
  String _searchQuery = '';
  String? _moduleTypeFilter;
  String? _outletIdFilter;
  String? _statusFilter;

  List<Map<String, dynamic>> get guests => _guests;
  bool get guestListLoading => _guestListLoading;
  bool get guestListPaging => _guestListPaging;
  String? get guestListError => _guestListError;
  int get guestPage => _guestPage;
  int get guestLastPage => _guestLastPage;
  bool get guestHasMore => _guestPage < _guestLastPage;
  String get searchQuery => _searchQuery;
  String? get moduleTypeFilter => _moduleTypeFilter;
  String? get outletIdFilter => _outletIdFilter;
  String? get statusFilter => _statusFilter;

  // --- Guest detail state ---
  Map<String, dynamic>? _guestDetail;
  bool _guestDetailLoading = false;
  String? _guestDetailError;

  Map<String, dynamic>? get guestDetail => _guestDetail;
  bool get guestDetailLoading => _guestDetailLoading;
  String? get guestDetailError => _guestDetailError;

  // --- In-house guests state ---
  List<Map<String, dynamic>> _inHouseGuests = [];
  bool _inHouseLoading = false;
  String? _inHouseError;
  String _inHouseSearch = '';
  String? _inHouseModuleFilter;
  String? _inHouseOutletFilter;

  List<Map<String, dynamic>> get inHouseGuests => _inHouseGuests;
  bool get inHouseLoading => _inHouseLoading;
  String? get inHouseError => _inHouseError;
  String get inHouseSearch => _inHouseSearch;
  String? get inHouseModuleFilter => _inHouseModuleFilter;
  String? get inHouseOutletFilter => _inHouseOutletFilter;

  // --- Outlets for filter ---
  List<Map<String, dynamic>> _outlets = [];
  bool _outletsLoading = false;

  List<Map<String, dynamic>> get outlets => _outlets;
  bool get outletsLoading => _outletsLoading;

  // --- Toggle state ---
  int _togglingGuestId = 0;
  bool get isToggling => _togglingGuestId != 0;

  // --- Export state ---
  bool _exporting = false;
  bool get exporting => _exporting;

  // ============================================
  // Guest list
  // ============================================

  Future<void> setFilters({
    String? search,
    String? moduleType,
    String? outletId,
    String? status,
  }) async {
    _searchQuery = search ?? '';
    _moduleTypeFilter = moduleType;
    _outletIdFilter = outletId;
    _statusFilter = status;
    _guestPage = 1;
    _guests = [];
    notifyListeners();
    await _fetchGuestList();
  }

  Future<void> _fetchGuestList() async {
    _guestListLoading = _guestPage == 1;
    if (_guestListLoading) _guestListError = null;
    notifyListeners();

    try {
      final params = <String, String>{
        'page': _guestPage.toString(),
        'per_page': '20',
      };
      if (_searchQuery.isNotEmpty) params['search'] = _searchQuery;
      if (_moduleTypeFilter != null) params['module_type'] = _moduleTypeFilter!;
      if (_outletIdFilter != null) params['outlet_id'] = _outletIdFilter!;
      if (_statusFilter != null) params['status'] = _statusFilter!;

      final qs = params.entries
          .map((e) => '${e.key}=${Uri.encodeComponent(e.value)}')
          .join('&');
      final res = await _api.get('/owner/guests?$qs');

      if (res is Map) {
        final data = res['data'] is List
            ? List<Map<String, dynamic>>.from(
                (res['data'] as List).whereType<Map>().map((e) => Map<String, dynamic>.from(e)))
            : <Map<String, dynamic>>[];
        final paginator = res is Map ? res : <String, dynamic>{};
        _guestLastPage = int.tryParse(paginator['last_page']?.toString() ?? '') ?? 1;

        if (_guestPage == 1) {
          _guests = data;
        } else {
          _guests = [..._guests, ...data];
        }
      }

      _guestListError = null;
    } catch (e) {
      _guestListError = e.toString();
      if (_guestPage > 1) _guestPage -= 1;
    } finally {
      _guestListLoading = false;
      _guestListPaging = false;
      notifyListeners();
    }
  }

  Future<void> loadGuests() async {
    _guestPage = 1;
    _guests = [];
    await _fetchGuestList();
  }

  Future<void> refreshGuests() async {
    _guestPage = 1;
    _guests = [];
    _guestListLoading = true;
    _guestListError = null;
    notifyListeners();
    await _fetchGuestList();
  }

  Future<void> loadMoreGuests() async {
    if (_guestListPaging || !guestHasMore) return;
    _guestListPaging = true;
    _guestPage += 1;
    notifyListeners();
    await _fetchGuestList();
  }

  // ============================================
  // Guest detail
  // ============================================

  Future<void> loadGuestDetail(int guestId) async {
    _guestDetailLoading = true;
    _guestDetail = null;
    _guestDetailError = null;
    notifyListeners();

    try {
      final res = await _api.get('/owner/guests/$guestId');
      if (res is Map) {
        _guestDetail = Map<String, dynamic>.from(res);
      }
    } catch (e) {
      _guestDetailError = e.toString();
    } finally {
      _guestDetailLoading = false;
      notifyListeners();
    }
  }

  // ============================================
  // In-house guests
  // ============================================

  Future<void> setInHouseFilters({
    String? search,
    String? moduleType,
    String? outletId,
  }) async {
    _inHouseSearch = search ?? '';
    _inHouseModuleFilter = moduleType;
    _inHouseOutletFilter = outletId;
    notifyListeners();
    await _fetchInHouseGuests();
  }

  Future<void> loadInHouseGuests() async {
    _inHouseSearch = '';
    _inHouseModuleFilter = null;
    _inHouseOutletFilter = null;
    await _fetchInHouseGuests();
  }

  Future<void> refreshInHouseGuests() async {
    await _fetchInHouseGuests();
  }

  Future<void> _fetchInHouseGuests() async {
    _inHouseLoading = true;
    _inHouseError = null;
    notifyListeners();

    try {
      final params = <String, String>{};
      if (_inHouseSearch.isNotEmpty) params['search'] = _inHouseSearch;
      if (_inHouseModuleFilter != null) params['module_type'] = _inHouseModuleFilter!;
      if (_inHouseOutletFilter != null) params['outlet_id'] = _inHouseOutletFilter!;

      final qs = params.entries
          .map((e) => '${e.key}=${Uri.encodeComponent(e.value)}')
          .join('&');
      final endpoint = qs.isNotEmpty
          ? '/owner/guests/in-house?$qs'
          : '/owner/guests/in-house';
      final res = await _api.get(endpoint);

      if (res is Map) {
        final data = res['data'] is List
            ? List<Map<String, dynamic>>.from(
                (res['data'] as List).whereType<Map>().map((e) => Map<String, dynamic>.from(e)))
            : <Map<String, dynamic>>[];
        _inHouseGuests = data;
      } else if (res is List) {
        _inHouseGuests = List<Map<String, dynamic>>.from(
            res.whereType<Map>().map((e) => Map<String, dynamic>.from(e)));
      }

      _inHouseError = null;
    } catch (e) {
      _inHouseError = e.toString();
    } finally {
      _inHouseLoading = false;
      notifyListeners();
    }
  }

  // ============================================
  // Outlets for filter dropdown
  // ============================================

  Future<void> loadOutlets({String module = 'hotel'}) async {
    _outletsLoading = true;
    notifyListeners();

    try {
      final res = await _api.get('/owner/guests/outlets?module=$module');
      if (res is Map) {
        final list = res['outlets'] ?? res['data'] ?? [];
        _outlets = list is List
            ? List<Map<String, dynamic>>.from(
                list.whereType<Map>().map((e) => Map<String, dynamic>.from(e)))
            : <Map<String, dynamic>>[];
      }
    } catch (_) {
      _outlets = [];
    } finally {
      _outletsLoading = false;
      notifyListeners();
    }
  }

  // ============================================
  // Toggle guest active status
  // ============================================

  Future<void> toggleGuestStatus(int guestId) async {
    _togglingGuestId = guestId;
    notifyListeners();

    try {
      await _api.post('/owner/guests/$guestId/toggle', {});
      if (_guestDetail != null && _guestDetail!['id'] == guestId) {
        final updated = Map<String, dynamic>.from(_guestDetail!);
        final currentStatus = updated['is_active'];
        if (currentStatus is bool) {
          updated['is_active'] = !currentStatus;
        } else if (currentStatus == 1 || currentStatus == '1') {
          updated['is_active'] = false;
        } else {
          updated['is_active'] = true;
        }
        _guestDetail = updated;
      }
      final idx = _guests.indexWhere((g) => g['id'] == guestId);
      if (idx != -1) {
        final g = Map<String, dynamic>.from(_guests[idx]);
        final s = g['is_active'];
        if (s is bool) {
          g['is_active'] = !s;
        } else if (s == 1 || s == '1') {
          g['is_active'] = false;
        } else {
          g['is_active'] = true;
        }
        _guests[idx] = g;
      }
      notifyListeners();
    } catch (_) {
    } finally {
      _togglingGuestId = 0;
      notifyListeners();
    }
  }

  // ============================================
  // CSV Export
  // ============================================

  Future<void> exportCsv() async {
    _exporting = true;
    notifyListeners();

    try {
      await _api.get('/owner/guests/export/csv');
    } catch (_) {
    } finally {
      _exporting = false;
      notifyListeners();
    }
  }

  // ============================================
  // Helpers
  // ============================================

  static bool isActive(dynamic val) {
    if (val is bool) return val;
    if (val is int) return val == 1;
    if (val is String) return val == '1' || val.toLowerCase() == 'active';
    return true;
  }

  void clearGuestDetail() {
    _guestDetail = null;
    _guestDetailError = null;
    notifyListeners();
  }
}
