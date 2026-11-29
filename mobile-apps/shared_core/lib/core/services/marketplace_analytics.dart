import 'dart:async';
import 'package:flutter/foundation.dart';
import '../api/api_client.dart';

/// A6: marketplace analytics — client-side measurement hooks.
///
/// Only durations actually measured on the device are reported; nothing
/// here invents a number. Home/search timing is measured with a
/// stopwatch around the network call and posted best-effort to
/// POST /api/v1/user/marketplace/analytics/events (event `timing`).
/// Funnel events (search, hold, booking) are recorded by the backend;
/// the app only adds the client-measured ones. A failed post is
/// swallowed: analytics must never break booking or search.
class MarketplaceAnalytics {
  MarketplaceAnalytics._();
  static final MarketplaceAnalytics instance = MarketplaceAnalytics._();

  final ApiClient _api = ApiClient();
  final Map<String, Stopwatch> _timers = {};

  /// Start timing a screen load (e.g. 'home', 'search').
  void startTimer(String screen) {
    _timers[screen] = Stopwatch()..start();
  }

  /// Stop the timer and report the measured duration. Returns the
  /// measured milliseconds, or null when no timer was running.
  Future<int?> stopAndReport(String screen) async {
    final timer = _timers.remove(screen);
    if (timer == null) return null;
    timer.stop();
    final ms = timer.elapsedMilliseconds;
    await record('timing', {
      'screen': screen,
      'duration_ms': ms,
    });
    return ms;
  }

  /// Record one analytics event. Best-effort: never throws.
  Future<void> record(String event, [Map<String, dynamic>? properties]) async {
    try {
      await _api.postRaw(
        '/api/v1/user/marketplace/analytics/events',
        {'event': event, 'properties': properties ?? {}},
      );
    } catch (e) {
      debugPrint('MarketplaceAnalytics record failed (ignored): $e');
    }
  }
}
