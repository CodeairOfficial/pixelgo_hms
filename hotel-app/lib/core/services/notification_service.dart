import 'package:firebase_messaging/firebase_messaging.dart';
import 'package:flutter_local_notifications/flutter_local_notifications.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import '../api/api_client.dart';

class NotificationService {
  static final NotificationService _instance = NotificationService._internal();
  factory NotificationService() => _instance;
  NotificationService._internal();

  final FirebaseMessaging _fcm = FirebaseMessaging.instance;
  final FlutterLocalNotificationsPlugin _localNotifications = FlutterLocalNotificationsPlugin();
  final ApiClient _api = ApiClient();
  final _storage = const FlutterSecureStorage();

  Future<void> initialize() async {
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
    );

    // 3. Setup Foreground Message Handler
    FirebaseMessaging.onMessage.listen((RemoteMessage message) {
      _showLocalNotification(message);
    });

    // 4. Get FCM Token and sync with backend
    String? token = await _fcm.getToken();
    if (token != null) {
      _syncToken(token);
    }

    // Listen for token refreshes
    _fcm.onTokenRefresh.listen(_syncToken);
  }

  void _showLocalNotification(RemoteMessage message) {
    final notification = message.notification;
    if (notification == null) return;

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
    );
  }

  Future<void> _syncToken(String token) async {
    final roleStr = await _storage.read(key: 'user_role');
    if (roleStr == null) return;
    try {
      final endpoint = switch (roleStr) {
        'admin' => '/api/admin/notification/update-fcm-token',
        'guest' => '/api/user/notifications/update-fcm-token',
        'staff' => '/api/staff/notifications/update-fcm-token',
        _       => '/api/owner/notifications/update-fcm-token',
      };
      await _api.postRaw(endpoint, {'token': token});
    } catch (e) {
      if (kDebugMode) {
        print('Failed to sync FCM token: $e');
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
