import 'dart:async';
import 'dart:convert';
import 'package:flutter/foundation.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../api/api_client.dart';
import 'log_service.dart';

class OutboxItem {
  final String id;
  final String type; // e.g. 'check_in', 'housekeeping', 'pos_order'
  final String endpoint;
  final Map<String, dynamic> payload;
  final String idempotencyKey;
  final DateTime createdAt;
  int retryCount;

  OutboxItem({
    required this.id,
    required this.type,
    required this.endpoint,
    required this.payload,
    required this.idempotencyKey,
    required this.createdAt,
    this.retryCount = 0,
  });

  Map<String, dynamic> toJson() => {
        'id': id,
        'type': type,
        'endpoint': endpoint,
        'payload': payload,
        'idempotencyKey': idempotencyKey,
        'createdAt': createdAt.toIso8601String(),
        'retryCount': retryCount,
      };

  factory OutboxItem.fromJson(Map<String, dynamic> json) => OutboxItem(
        id: json['id'] as String,
        type: json['type'] as String,
        endpoint: json['endpoint'] as String,
        payload: Map<String, dynamic>.from(json['payload'] as Map),
        idempotencyKey: json['idempotencyKey'] as String,
        createdAt: DateTime.parse(json['createdAt'] as String),
        retryCount: (json['retryCount'] as num?)?.toInt() ?? 0,
      );
}

/// Offline outbox queue for front desk actions, housekeeping updates, and POS orders.
/// When offline or on unstable networks, operations are persisted locally and synced in FIFO order.
class OfflineOutboxService {
  static const String _kStorageKey = 'pixelgo_offline_outbox';
  static final OfflineOutboxService _instance = OfflineOutboxService._internal();
  factory OfflineOutboxService() => _instance;
  OfflineOutboxService._internal();

  final ApiClient _api = ApiClient();
  final List<OutboxItem> _items = [];
  final ValueNotifier<int> pendingCount = ValueNotifier<int>(0);
  bool _isSyncing = false;

  List<OutboxItem> get items => List.unmodifiable(_items);

  Future<void> init() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final raw = prefs.getString(_kStorageKey);
      if (raw != null && raw.isNotEmpty) {
        final dynamic decoded = jsonDecode(raw);
        if (decoded is List) {
          _items.clear();
          for (final item in decoded) {
            if (item is Map) {
              _items.add(OutboxItem.fromJson(Map<String, dynamic>.from(item)));
            }
          }
          pendingCount.value = _items.length;
        }
      }
    } catch (e, st) {
      LogService.instance.logError('Failed to load offline outbox', tag: 'OUTBOX', error: e, stackTrace: st);
    }
  }

  Future<void> _persist() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final data = jsonEncode(_items.map((i) => i.toJson()).toList());
      await prefs.setString(_kStorageKey, data);
      pendingCount.value = _items.length;
    } catch (e, st) {
      LogService.instance.logError('Failed to persist offline outbox', tag: 'OUTBOX', error: e, stackTrace: st);
    }
  }

  Future<void> enqueue({
    required String type,
    required String endpoint,
    required Map<String, dynamic> payload,
    String? idempotencyKey,
  }) async {
    final item = OutboxItem(
      id: DateTime.now().millisecondsSinceEpoch.toString(),
      type: type,
      endpoint: endpoint,
      payload: payload,
      idempotencyKey: idempotencyKey ?? 'idemp_${DateTime.now().microsecondsSinceEpoch}',
      createdAt: DateTime.now(),
    );
    _items.add(item);
    await _persist();
    LogService.instance.logInfo('Queued offline action [${item.type}] to ${item.endpoint}', tag: 'OUTBOX');

    // Trigger sync attempt
    // ignore: discarded_futures
    syncOutbox();
  }

  Future<int> syncOutbox() async {
    if (_isSyncing || _items.isEmpty) return 0;
    _isSyncing = true;
    int syncedCount = 0;

    final toProcess = List<OutboxItem>.from(_items);
    for (final item in toProcess) {
      try {
        final payload = {
          ...item.payload,
          'idempotency_key': item.idempotencyKey,
        };
        await _api.post(item.endpoint, payload);
        _items.removeWhere((i) => i.id == item.id);
        syncedCount++;
        LogService.instance.logInfo('Successfully synced action [${item.type}]', tag: 'OUTBOX');
      } catch (e) {
        item.retryCount++;
        LogService.instance.logWarning('Outbox action [${item.type}] failed (attempt ${item.retryCount}): $e', tag: 'OUTBOX');
        break; // Network still unavailable, wait for next attempt
      }
    }

    await _persist();
    _isSyncing = false;
    return syncedCount;
  }
}
