import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';

/// A6: offline cache for home and search.
///
/// Stores the last successful home/search payloads in SharedPreferences.
/// When the network fails, the app shows the cached payload with an
/// honest offline banner instead of an empty screen or stale data
/// presented as fresh. Every cached entry carries its saved time; the
/// caller decides the staleness label. Nothing here claims the cache
/// is live data.
class OfflineCacheService {
  OfflineCacheService._();
  static final OfflineCacheService instance = OfflineCacheService._();

  static const String _homeKey = 'marketplace_offline_home_v1';
  static const String _searchKeyPrefix = 'marketplace_offline_search_v1_';

  Future<void> putHome(String jsonPayload) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(_homeKey, jsonEncode({
      'saved_at': DateTime.now().toIso8601String(),
      'payload': jsonPayload,
    }));
  }

  Future<({String payload, DateTime savedAt})?> getHome() async {
    final prefs = await SharedPreferences.getInstance();
    final raw = prefs.getString(_homeKey);
    if (raw == null) return null;
    try {
      final decoded = jsonDecode(raw) as Map<String, dynamic>;
      return (
        payload: decoded['payload'] as String,
        savedAt: DateTime.parse(decoded['saved_at'] as String),
      );
    } catch (_) {
      return null;
    }
  }

  Future<void> putSearch(String cacheKey, String jsonPayload) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(_searchKeyPrefix + cacheKey, jsonEncode({
      'saved_at': DateTime.now().toIso8601String(),
      'payload': jsonPayload,
    }));
  }

  Future<({String payload, DateTime savedAt})?> getSearch(String cacheKey) async {
    final prefs = await SharedPreferences.getInstance();
    final raw = prefs.getString(_searchKeyPrefix + cacheKey);
    if (raw == null) return null;
    try {
      final decoded = jsonDecode(raw) as Map<String, dynamic>;
      return (
        payload: decoded['payload'] as String,
        savedAt: DateTime.parse(decoded['saved_at'] as String),
      );
    } catch (_) {
      return null;
    }
  }
}
