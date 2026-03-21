import 'package:dio/dio.dart';
import 'package:hotel_app/core/error/failures.dart';
import 'package:hotel_app/core/network/api_client.dart';

class PricingRemoteDataSource {
  final ApiClient client;
  PricingRemoteDataSource({required this.client});

  // Seasonal
  Future<Map<String, dynamic>> getSeasonalRules({int page = 1}) async {
    try {
      final response = await client.dio.get('owner/pricing/seasonal', queryParameters: {'page': page});
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: 'Failed to load rules');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> saveSeasonalRule(Map<String, dynamic> data) async {
    try {
      final response = await client.dio.post('owner/pricing/seasonal', data: data);
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: 'Failed to save rule');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> deleteSeasonalRule(int id) async {
    try {
      final response = await client.dio.delete('owner/pricing/seasonal/$id');
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: 'Failed to delete rule');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  // Demand
  Future<Map<String, dynamic>> getDemandRules({int page = 1}) async {
    try {
      final response = await client.dio.get('owner/pricing/demand', queryParameters: {'page': page});
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: 'Failed to load rules');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> saveDemandRule(Map<String, dynamic> data) async {
    try {
      final response = await client.dio.post('owner/pricing/demand', data: data);
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: 'Failed to save rule');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> deleteDemandRule(int id) async {
    try {
      final response = await client.dio.delete('owner/pricing/demand/$id');
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: 'Failed to delete rule');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }
}
