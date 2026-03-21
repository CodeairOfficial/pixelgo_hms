import 'package:dio/dio.dart';
import 'package:hotel_app/core/error/failures.dart';
import 'package:hotel_app/core/network/api_client.dart';

class RestaurantRemoteDataSource {
  final ApiClient client;
  RestaurantRemoteDataSource({required this.client});

  Future<Map<String, dynamic>> getCategories({int page = 1}) async {
    try {
      final response = await client.dio.get('owner/restaurant/categories', queryParameters: {'page': page});
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to load categories');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<void> saveCategory(Map<String, dynamic> data) async {
    try {
      final id = data['id'];
      final formData = FormData.fromMap(data);
      
      final response = id != null
          ? await client.dio.post('owner/restaurant/categories/$id/update', data: formData)
          : await client.dio.post('owner/restaurant/categories', data: formData);
          
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to save category');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<void> deleteCategory(int id) async {
    try {
      final response = await client.dio.delete('owner/restaurant/categories/$id');
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: 'Failed to delete');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  // Items
  Future<Map<String, dynamic>> getItems({int page = 1}) async {
    try {
      final response = await client.dio.get('owner/restaurant/items', queryParameters: {'page': page});
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to load items');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<void> saveItem(Map<String, dynamic> data) async {
    try {
      final id = data['id'];
      final formData = FormData.fromMap(data);
      
      final response = id != null
          ? await client.dio.post('owner/restaurant/items/$id/update', data: formData)
          : await client.dio.post('owner/restaurant/items', data: formData);

      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to save item');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }
  
  Future<void> deleteItem(int id) async {
    try {
      final response = await client.dio.delete('owner/restaurant/items/$id');
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: 'Failed to delete');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> getTables({int page = 1}) async {
    try {
      final response = await client.dio.get('owner/restaurant/tables', queryParameters: {'page': page});
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: 'Failed to load tables');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  // Orders
  Future<Map<String, dynamic>> getOrders({int? status, int page = 1}) async {
    try {
      final response = await client.dio.get('owner/restaurant/orders', queryParameters: {
        'page': page,
        if (status != null) 'status': status,
      });
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: 'Failed to load orders');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> createOrder(Map<String, dynamic> data) async {
    try {
      final response = await client.dio.post('owner/restaurant/orders', data: data);
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: 'Failed to create order');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }

  Future<void> updateOrderStatus(int id, int status) async {
    try {
      final response = await client.dio.post('owner/restaurant/orders/$id/status', data: {'status': status});
      if (response.statusCode == 200 && response.data['status'] == 'success') return;
      throw ServerFailure(message: 'Failed to update status');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? 'Network error');
    }
  }
}
