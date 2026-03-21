import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/features/hotels/data/datasources/hotel_remote_data_source.dart';

final hotelDataSourceProvider = Provider<HotelRemoteDataSource>((ref) {
  return HotelRemoteDataSource(client: ref.read(apiClientProvider));
});

final extraServiceDataSourceProvider = Provider<ExtraServiceRemoteDataSource>((ref) {
  return ExtraServiceRemoteDataSource(client: ref.read(apiClientProvider));
});

final notificationDataSourceProvider = Provider<NotificationRemoteDataSource>((ref) {
  return NotificationRemoteDataSource(client: ref.read(apiClientProvider));
});

final hotelsListProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final ds = ref.read(hotelDataSourceProvider);
  return ds.getHotels();
});

final extraServicesProvider = FutureProvider.autoDispose<Map<String, dynamic>>((ref) async {
  final ds = ref.read(extraServiceDataSourceProvider);
  return ds.getServices();
});

final notificationsProvider = FutureProvider.autoDispose<Map<String, dynamic>>((ref) async {
  final ds = ref.read(notificationDataSourceProvider);
  return ds.getNotifications();
});
