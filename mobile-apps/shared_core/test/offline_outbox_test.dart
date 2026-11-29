import 'package:flutter_test/flutter_test.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:shared_core/core/services/offline_outbox_service.dart';

void main() {
  TestWidgetsFlutterBinding.ensureInitialized();

  setUp(() {
    SharedPreferences.setMockInitialValues({});
  });

  test('OutboxItem serialization and deserialization', () {
    final item = OutboxItem(
      id: 'test_1',
      type: 'pos_order',
      endpoint: '/api/v1/pos/orders',
      payload: {'table_id': 5, 'total': 1250},
      idempotencyKey: 'idemp_12345',
      createdAt: DateTime.parse('2026-11-17T11:00:00Z'),
      retryCount: 1,
    );

    final json = item.toJson();
    expect(json['id'], 'test_1');
    expect(json['type'], 'pos_order');
    expect(json['endpoint'], '/api/v1/pos/orders');
    expect(json['idempotencyKey'], 'idemp_12345');
    expect(json['retryCount'], 1);

    final restored = OutboxItem.fromJson(json);
    expect(restored.id, item.id);
    expect(restored.type, item.type);
    expect(restored.payload['table_id'], 5);
    expect(restored.retryCount, 1);
  });

  test('OfflineOutboxService enqueue and persistence', () async {
    final outbox = OfflineOutboxService();
    await outbox.init();

    await outbox.enqueue(
      type: 'housekeeping_status',
      endpoint: '/api/v1/housekeeping/update',
      payload: {'room_id': 102, 'status': 'clean'},
    );

    expect(outbox.items.length, greaterThanOrEqualTo(1));
    expect(outbox.pendingCount.value, greaterThanOrEqualTo(1));

    final lastItem = outbox.items.last;
    expect(lastItem.type, 'housekeeping_status');
    expect(lastItem.endpoint, '/api/v1/housekeeping/update');
    expect(lastItem.payload['status'], 'clean');
  });
}
