import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/features/restaurant/data/datasources/restaurant_remote_data_source.dart';

final restaurantDataSourceProvider = Provider<RestaurantRemoteDataSource>((ref) {
  // Assuming apiClientProvider is available from auth_provider or global
  // If apiClientProvider is not exported, we might need to find where it is or redefine it.
  // Based on previous read, it is in auth_provider.dart but not exported? 
  // Wait, I read auth_provider.dart and it had `final apiClientProvider = Provider...`.
  // So it should be accessible if I import it.
  return RestaurantRemoteDataSource(client: ref.read(apiClientProvider));
});

final categoriesProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final ds = ref.read(restaurantDataSourceProvider);
  final result = await ds.getCategories();
  return (result['categories']?['data'] ?? []) as List;
});

final itemsProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final ds = ref.read(restaurantDataSourceProvider);
  final result = await ds.getItems();
  return (result['items']?['data'] ?? []) as List;
});

final tablesProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final ds = ref.read(restaurantDataSourceProvider);
  final result = await ds.getTables();
  return (result['tables']?['data'] ?? []) as List;
});

final ordersProvider = FutureProvider.family.autoDispose<List<dynamic>, int?>((ref, status) async {
  final ds = ref.read(restaurantDataSourceProvider);
  final result = await ds.getOrders(status: status);
  return (result['orders']?['data'] ?? []) as List;
});
