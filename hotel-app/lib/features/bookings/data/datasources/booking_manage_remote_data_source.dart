import 'package:dio/dio.dart';
import 'package:hotel_app/core/error/failures.dart';
import 'package:hotel_app/core/network/api_client.dart';

class BookingManageRemoteDataSource {
  final ApiClient client;
  BookingManageRemoteDataSource({required this.client});

  Future<Map<String, dynamic>> getBookings(String filter, {int page = 1}) async {
    try {
      final response = await client.dio.get(
        'owner/booking-manage/$filter',
        queryParameters: {'page': page},
      );
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to load bookings');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> getBookingDetails(int id) async {
    try {
      final response = await client.dio.get('owner/booking-manage/$id');
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed to load booking');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> handoverKey(int id) async {
    try {
      final response = await client.dio.post('owner/booking-manage/$id/key-handover');
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> checkoutBooking(int id) async {
    try {
      final response = await client.dio.post('owner/booking-manage/$id/checkout');
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> addCharge(int id, double amount, String reason) async {
    try {
      final response = await client.dio.post('owner/booking-manage/$id/add-charge', data: {
        'amount': amount,
        'reason': reason,
      });
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> subtractCharge(int id, double amount, String reason) async {
    try {
      final response = await client.dio.post('owner/booking-manage/$id/subtract-charge', data: {
        'amount': amount,
        'reason': reason,
      });
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> cancelBooking(int id, {String? reason}) async {
    try {
      final response = await client.dio.post('owner/booking-manage/$id/cancel', data: {
        if (reason != null) 'reason': reason,
      });
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  // Booking Requests
  Future<Map<String, dynamic>> getBookingRequests({int page = 1}) async {
    try {
      final response = await client.dio.get('owner/booking-manage/requests/all', queryParameters: {'page': page});
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }

  Future<Map<String, dynamic>> cancelRequest(int id) async {
    try {
      final response = await client.dio.post('owner/booking-manage/requests/$id/cancel');
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return response.data['data'];
      }
      throw ServerFailure(message: response.data['message']?.toString() ?? 'Failed');
    } on DioException catch (e) {
      throw ServerFailure(message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error');
    }
  }
}
