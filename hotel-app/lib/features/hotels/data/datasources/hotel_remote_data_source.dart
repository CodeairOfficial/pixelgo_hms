import 'package:dio/dio.dart';
import 'package:hotel_app/core/error/failures.dart';
import 'package:hotel_app/core/network/api_client.dart';

class HotelRemoteDataSource {
  final ApiClient client;
  HotelRemoteDataSource({required this.client});

  Future<List<dynamic>> getHotels() async {
    try {
      final response = await client.dio.get('owner/hotels');
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data']['hotels'] as List;
      }
      throw ServerFailure(message: 'Failed to load hotels');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> getHotelDetails(int id) async {
    try {
      final response = await client.dio.get('owner/hotels/$id');
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: 'Failed to load hotel details');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> createHotel(Map<String, dynamic> data) async {
    try {
      final response = await client.dio.post('owner/hotels', data: data);
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: 'Failed to create hotel');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> updateHotel(int id, Map<String, dynamic> data) async {
    try {
      final response = await client.dio.put('owner/hotels/$id', data: data);
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: 'Failed to update hotel');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> toggleActive(int id) async {
    try {
      final response = await client.dio.post('owner/hotels/$id/toggle-active');
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: 'Failed');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> setDefault(int id) async {
    try {
      final response = await client.dio.post('owner/hotels/$id/set-default');
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: 'Failed');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> deleteHotel(int id) async {
    try {
      final response = await client.dio.delete('owner/hotels/$id');
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: 'Failed');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> switchHotel(int id) async {
    try {
      final response = await client.dio.post('owner/hotels/$id/switch');
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: 'Failed');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }
}

class ExtraServiceRemoteDataSource {
  final ApiClient client;
  ExtraServiceRemoteDataSource({required this.client});

  Future<Map<String, dynamic>> getServices({int page = 1}) async {
    try {
      final response = await client.dio.get('owner/services', queryParameters: {'page': page});
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: 'Failed to load services');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> saveService(Map<String, dynamic> data) async {
    try {
      final response = await client.dio.post('owner/services', data: data);
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: 'Failed to save service');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> toggleStatus(int id) async {
    try {
      final response = await client.dio.post('owner/services/$id/toggle-status');
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: 'Failed');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }
}

class NotificationRemoteDataSource {
  final ApiClient client;
  NotificationRemoteDataSource({required this.client});

  Future<Map<String, dynamic>> getNotifications({int page = 1}) async {
    try {
      final response = await client.dio.get('owner/notifications', queryParameters: {'page': page});
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: 'Failed to load notifications');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> markRead(int id) async {
    try {
      await client.dio.post('owner/notifications/$id/read');
    } on DioException catch (_) {}
  }

  Future<void> markAllRead() async {
    try {
      await client.dio.post('owner/notifications/read-all');
    } on DioException catch (_) {}
  }
}
