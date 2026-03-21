import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/features/staff/data/datasources/staff_remote_data_source.dart';

final staffDataSourceProvider = Provider<StaffRemoteDataSource>((ref) {
  return StaffRemoteDataSource(client: ref.read(apiClientProvider));
});

final staffListProvider = FutureProvider.autoDispose<Map<String, dynamic>>((ref) async {
  final ds = ref.read(staffDataSourceProvider);
  return ds.getStaff();
});

final rolesListProvider = FutureProvider.autoDispose<Map<String, dynamic>>((ref) async {
  final ds = ref.read(staffDataSourceProvider);
  return ds.getRoles();
});

final permissionsProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final ds = ref.read(staffDataSourceProvider);
  return ds.getPermissions();
});
