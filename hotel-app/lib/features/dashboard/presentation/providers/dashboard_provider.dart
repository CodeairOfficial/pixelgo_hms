import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/features/dashboard/data/datasources/dashboard_remote_data_source.dart';
import 'package:hotel_app/features/dashboard/data/repositories/dashboard_repository_impl.dart';
import 'package:hotel_app/features/dashboard/domain/entities/dashboard_stats.dart';
import 'package:hotel_app/features/dashboard/domain/repositories/dashboard_repository.dart';

// Data Source
final dashboardRemoteDataSourceProvider = Provider<DashboardRemoteDataSource>((ref) {
  return DashboardRemoteDataSourceImpl(client: ref.read(apiClientProvider));
});

// Repository
final dashboardRepositoryProvider = Provider<DashboardRepository>((ref) {
  return DashboardRepositoryImpl(
    remoteDataSource: ref.read(dashboardRemoteDataSourceProvider),
  );
});

// Provider
final dashboardNotifierProvider = AsyncNotifierProvider<DashboardNotifier, DashboardStats?>(() {
  return DashboardNotifier();
});

class DashboardNotifier extends AsyncNotifier<DashboardStats?> {
  late DashboardRepository _repository;

  @override
  Future<DashboardStats?> build() async {
    _repository = ref.read(dashboardRepositoryProvider);
    return _fetchStats();
  }

  Future<DashboardStats?> _fetchStats() async {
    final result = await _repository.getDashboardStats();
    
    return result.fold(
      (failure) {
        throw failure;
      },
      (stats) => stats,
    );
  }

  Future<void> refresh() async {
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(() => _fetchStats());
  }
}
