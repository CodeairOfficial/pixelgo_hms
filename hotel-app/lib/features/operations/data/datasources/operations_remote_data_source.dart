import 'package:dio/dio.dart';
import 'package:hotel_app/core/error/failures.dart';
import 'package:hotel_app/core/network/api_client.dart';

class OperationsRemoteDataSource {
  final ApiClient client;
  OperationsRemoteDataSource({required this.client});

  Future<Map<String, dynamic>> getHousekeepingTasks({int? status, int page = 1}) async {
    try {
      final response = await client.dio.get('owner/operations/housekeeping', queryParameters: {
        'page': page,
        if (status != null) 'status': status,
      });
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: 'Failed to load tasks');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> updateTaskStatus(int id, int status) async {
    try {
      final response = await client.dio.post('owner/operations/housekeeping/$id/status', data: {'status': status});
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: 'Failed to update task');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }
}
