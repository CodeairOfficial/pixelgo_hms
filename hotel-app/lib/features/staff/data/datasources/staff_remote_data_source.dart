import 'package:dio/dio.dart';
import 'package:hotel_app/core/error/failures.dart';
import 'package:hotel_app/core/network/api_client.dart';

class StaffRemoteDataSource {
  final ApiClient client;
  StaffRemoteDataSource({required this.client});

  Future<Map<String, dynamic>> getStaff({int page = 1}) async {
    try {
      final response = await client.dio.get('owner/staff', queryParameters: {'page': page});
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to load staff');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> saveStaff(Map<String, dynamic> data) async {
    try {
      final response = await client.dio.post('owner/staff', data: data);
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to save staff');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> toggleStaffStatus(int id) async {
    try {
      final response = await client.dio.post('owner/staff/$id/toggle-status');
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to toggle status');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  // Roles & Permissions
  Future<Map<String, dynamic>> getRoles() async {
    try {
      final response = await client.dio.get('owner/roles');
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to load roles');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> saveRole(Map<String, dynamic> data) async {
    try {
      final response = data['id'] != null
          ? await client.dio.put('owner/roles/${data['id']}', data: data)
          : await client.dio.post('owner/roles', data: data);
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to save role');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<void> deleteRole(int id) async {
    try {
      final response = await client.dio.delete('owner/roles/$id');
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to delete role');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<List<dynamic>> getPermissions() async {
    try {
      final response = await client.dio.get('owner/permissions');
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data']['permissions'] as List;
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to load permissions');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }
}
