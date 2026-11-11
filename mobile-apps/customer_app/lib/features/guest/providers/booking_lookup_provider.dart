import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_preferences/shared_preferences.dart';

class BookingLookupProvider extends ChangeNotifier {
  final ApiClient _api = ApiClient();

  List<Map<String, dynamic>> _savedBookings = [];
  Map<String, dynamic>? _lookupResult;
  Map<String, dynamic>? _activeBooking;
  bool _isLoading = false;
  String? _error;

  List<Map<String, dynamic>> get savedBookings => _savedBookings;
  Map<String, dynamic>? get lookupResult => _lookupResult;
  Map<String, dynamic>? get activeBooking => _activeBooking;
  bool get isLoading => _isLoading;
  String? get error => _error;

  bool get hasActiveBooking => _activeBooking != null;

  Future<void> loadSavedBookings() async {
    final prefs = await SharedPreferences.getInstance();
    final raw = prefs.getString('saved_bookings');
    if (raw != null) {
      _savedBookings =
          (json.decode(raw) as List).cast<Map<String, dynamic>>();
    }
    final activeRaw = prefs.getString('active_booking');
    if (activeRaw != null) {
      _activeBooking = json.decode(activeRaw) as Map<String, dynamic>;
    }
    notifyListeners();
  }

  Future<bool> lookupBooking({
    required String bookingNumber,
    required String lastName,
  }) async {
    _isLoading = true;
    _error = null;
    _lookupResult = null;
    notifyListeners();
    try {
      final response = await _api.postPublic('bookings/lookup', {
        'booking_number': bookingNumber,
        'last_name': lastName,
      });
      _lookupResult = response['data'] as Map<String, dynamic>?;
      _isLoading = false;
      notifyListeners();
      return _lookupResult != null;
    } catch (e) {
      _error = e.toString();
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  Future<void> addToSavedBookings(Map<String, dynamic> booking) async {
    final number = booking['booking_number']?.toString() ?? '';
    final exists = _savedBookings.any(
      (b) => b['booking_number']?.toString() == number,
    );
    if (exists) return;
    _savedBookings.add(booking);
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('saved_bookings', json.encode(_savedBookings));
    notifyListeners();
  }

  Future<void> removeSavedBooking(String bookingNumber) async {
    _savedBookings.removeWhere(
      (b) => b['booking_number']?.toString() == bookingNumber,
    );
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('saved_bookings', json.encode(_savedBookings));
    notifyListeners();
  }

  bool isBookingSaved(String bookingNumber) {
    return _savedBookings.any(
      (b) => b['booking_number']?.toString() == bookingNumber,
    );
  }

  Future<void> setActiveBooking(Map<String, dynamic>? booking) async {
    _activeBooking = booking;
    final prefs = await SharedPreferences.getInstance();
    if (booking == null) {
      await prefs.remove('active_booking');
    } else {
      await prefs.setString('active_booking', json.encode(booking));
    }
    notifyListeners();
  }

  void clearLookup() {
    _lookupResult = null;
    _error = null;
    notifyListeners();
  }
}
