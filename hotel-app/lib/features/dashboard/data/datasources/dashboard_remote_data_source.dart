import 'package:dio/dio.dart';
import 'package:hotel_app/core/error/failures.dart';
import 'package:hotel_app/core/network/api_client.dart';
import 'package:hotel_app/features/dashboard/data/models/dashboard_stats_model.dart';

abstract class DashboardRemoteDataSource {
  Future<DashboardStatsModel> getDashboardStats();
}

class DashboardRemoteDataSourceImpl implements DashboardRemoteDataSource {
  final ApiClient client;

  DashboardRemoteDataSourceImpl({required this.client});

  @override
  Future<DashboardStatsModel> getDashboardStats() async {
    try {
      final response = await client.dio.get('owner/dashboard');
      
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        final data = response.data['data'];
        return DashboardStatsModel.fromJson(data);
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to load dashboard',
        );
      }
    } on DioException catch (e) {
      throw ServerFailure(
        message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error',
      );
    } catch (e) {
      throw ServerFailure(message: e.toString());
    }
  }
}
