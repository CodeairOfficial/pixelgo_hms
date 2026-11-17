import 'dart:async';
import 'dart:convert';
import 'package:firebase_messaging/firebase_messaging.dart';
import 'package:flutter_local_notifications/flutter_local_notifications.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import '../api/api_client.dart';

class NotificationService {
  static final NotificationService _instance = NotificationService._internal();
  factory NotificationService() => _instance;
  NotificationService._internal();

  // _fcm is LAZY on purpose: reading FirebaseMessaging.instance calls
  // Firebase.app(), which throws on web (Firebase is never initialized
  // there — no web app in the Firebase project, no JS SDK loaded; see
  // main.dart). This singleton is constructed from AuthProvider.login()
  // on web, so an eager initializer throws on EVERY successful web login
  // (after the token is already stored): "type 'NullError' is not a
  // subtype of type 'JavaScriptObject'". FCM entry points below return
  // early on web, so _fcm is never touched there.
  late final FirebaseMessaging _fcm = FirebaseMessaging.instance;
  final FlutterLocalNotificationsPlugin _localNotifications = FlutterLocalNotificationsPlugin();
  final ApiClient _api = ApiClient();
  final _storage = const FlutterSecureStorage();

  // Stream to dispatch notification click events to the subscribing app router
  static final StreamController<Map<String, dynamic>> onClickNotification = StreamController<Map<String, dynamic>>.broadcast();

  Future<void> initialize() async {
    // No Firebase on web (see main.dart): never touch FCM here.
    if (kIsWeb) return;
    // 1. Request permissions
    await _fcm.requestPermission(
      alert: true,
      badge: true,
      sound: true,
    );

    // 2. Initialize Local Notifications for foreground
    const initializationSettingsAndroid = AndroidInitializationSettings('@mipmap/ic_launcher');
    const initializationSettingsIOS = DarwinInitializationSettings();
    const initializationSettings = InitializationSettings(
      android: initializationSettingsAndroid,
      iOS: initializationSettingsIOS,
    );

    await _localNotifications.initialize(
      settings: initializationSettings,
      onDidReceiveNotificationResponse: (NotificationResponse response) {
        final payload = response.payload;
        if (payload != null && payload.isNotEmpty) {
          try {
            final Map<String, dynamic> data = Map<String, dynamic>.from(jsonDecode(payload));
            _handleMessageClick(data);
          } catch (_) {}
        }
      },
    );

    // 3. Setup Foreground Message Handler
    FirebaseMessaging.onMessage.listen((RemoteMessage message) {
      _showLocalNotification(message);
    });

    // 4. Handle Notification clicks from background/terminated states
    FirebaseMessaging.onMessageOpenedApp.listen((RemoteMessage message) {
      _handleMessageClick(message.data);
    });

    // Check if app was opened from a terminated state via notification click
    _fcm.getInitialMessage().then((RemoteMessage? message) {
      if (message != null) {
        _handleMessageClick(message.data);
      }
    });

    // 5. Get FCM Token and sync with backend
    String? token = await _fcm.getToken();
    if (token != null) {
      _syncToken(token);
    }

    // Listen for token refreshes
    _fcm.onTokenRefresh.listen(_syncToken);
  }

  void _handleMessageClick(Map<String, dynamic> data) {
    onClickNotification.add(data);
  }

  void _showLocalNotification(RemoteMessage message) {
    final notification = message.notification;
    if (notification == null) return;

    final payloadString = jsonEncode(message.data);

    _localNotifications.show(
      id: notification.hashCode,
      title: notification.title,
      body: notification.body,
      notificationDetails: const NotificationDetails(
        android: AndroidNotificationDetails(
          'pixelgo_hms_channel',
          'PixelGo HMS Notifications',
          channelDescription: 'Important system notifications',
          importance: Importance.max,
          priority: Priority.high,
        ),
        iOS: DarwinNotificationDetails(),
      ),
      payload: payloadString,
    );
  }

  Future<void> _syncToken(String token) async {
    final roleStr = await _storage.read(key: 'user_role');
    // At boot user_role is unset (login screen hasn't run yet) and the
    // token sync silently no-ops. Call [syncTokenNow] right after login
    // completes so the device gets registered server-side.
    if (roleStr == null) return;
    try {
      final endpoint = switch (roleStr) {
        'admin' => '/api/admin/notification/update-fcm-token',
        'guest' => '/api/user/notifications/update-fcm-token',
        'staff' => '/api/staff/notifications/update-fcm-token',
        _       => '/api/owner/notifications/update-fcm-token',
      };
      // B4: register the token with the role + scope it serves, so the
      // server can route pushes by role and outlet instead of blasting
      // every device the vendor owns. Scope keys are the same ones
      // ApiClient persists for the X-Property-Id / X-Outlet-Id headers.
      final payload = <String, dynamic>{'token': token};
      if (roleStr == 'owner' || roleStr == 'staff') {
        final roleName = await _storage.read(key: 'user_role_name');
        final propertyId = await _storage.read(key: 'active_property_id');
        final outletId = await _storage.read(key: 'active_outlet_id');
        if (roleName != null && roleName.isNotEmpty) payload['role'] = roleName;
        final prop = int.tryParse(propertyId ?? '');
        if (prop != null && prop > 0) payload['property_id'] = prop;
        final out = int.tryParse(outletId ?? '');
        if (out != null && out > 0) payload['outlet_id'] = out;
      }
      await _api.postRaw(endpoint, payload);
    } catch (e) {
      if (kDebugMode) {
        print('Failed to sync FCM token: $e');
      }
    }
  }

  /// Fetch the current FCM token and POST it to the appropriate role-scoped
  /// backend endpoint. Call this right after a successful login (when
  /// `user_role` is finally populated in secure storage) so the device
  /// can receive push notifications addressed to the new user.
  ///
  /// `initialize()` runs at app boot — at which point `user_role` is unset,
  /// so the initial token sync silently no-ops. This method bridges that gap.
  Future<void> syncTokenNow() async {
    // No Firebase on web (see main.dart): there is no FCM token to sync.
    // Do NOT touch _fcm here — its lazy initializer throws on web.
    if (kIsWeb) return;
    try {
      final token = await _fcm.getToken();
      if (token != null) {
        await _syncToken(token);
      }
    } catch (e) {
      if (kDebugMode) {
        print('Failed to fetch FCM token: $e');
      }
    }
  }

  Future<List<dynamic>> fetchNotifications() async {
    final roleStr = await _storage.read(key: 'user_role');
    if (roleStr != 'owner') return [];
    try {
      final response = await _api.get('/notifications');
      return response['notifications']?['data'] ?? [];
    } catch (e) {
      return [];
    }
  }
}
