import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/features/operations/data/datasources/operations_remote_data_source.dart';

final operationsDataSourceProvider = Provider<OperationsRemoteDataSource>((ref) {
  return OperationsRemoteDataSource(client: ref.read(apiClientProvider));
});

final housekeepingTasksProvider = FutureProvider.family.autoDispose<Map<String, dynamic>, int?>((ref, status) async {
  final ds = ref.read(operationsDataSourceProvider);
  return ds.getHousekeepingTasks(status: status);
});
