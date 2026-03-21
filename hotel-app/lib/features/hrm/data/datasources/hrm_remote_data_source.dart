import 'package:dio/dio.dart';
import 'package:hotel_app/core/error/failures.dart';
import 'package:hotel_app/core/network/api_client.dart';

class HrmRemoteDataSource {
  final ApiClient client;
  HrmRemoteDataSource({required this.client});

  Future<Map<String, dynamic>> getAttendance({int page = 1}) async {
    try {
      final response = await client.dio.get('owner/hrm/attendance', queryParameters: {'page': page});
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: 'Failed to load attendance');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> clockIn() async {
    try {
      final response = await client.dio.post('owner/hrm/attendance/clock-in');
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to clock in');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> clockOut() async {
    try {
      final response = await client.dio.post('owner/hrm/attendance/clock-out');
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to clock out');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }
}
