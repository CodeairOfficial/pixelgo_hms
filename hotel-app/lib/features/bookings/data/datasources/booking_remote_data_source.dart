import 'package:dio/dio.dart';
import 'package:hotel_app/core/error/failures.dart';
import 'package:hotel_app/core/network/api_client.dart';
import 'package:hotel_app/features/bookings/data/models/booking_model.dart';

abstract class BookingRemoteDataSource {
  Future<List<BookingModel>> getBookings({int page = 1});
  Future<BookingModel> getBookingDetails(int id);
}

class BookingRemoteDataSourceImpl implements BookingRemoteDataSource {
  final ApiClient client;

  BookingRemoteDataSourceImpl({required this.client});

  @override
  Future<List<BookingModel>> getBookings({int page = 1}) async {
    try {
      final response = await client.dio.get(
        'owner/bookings',
        queryParameters: {'page': page},
      );
      
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        final bookingsData = response.data['data']['bookings']['data'] as List;
        return bookingsData.map((json) => BookingModel.fromJson(json)).toList();
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to load bookings',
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

  @override
  Future<BookingModel> getBookingDetails(int id) async {
    try {
      final response = await client.dio.get('/owner/bookings/$id');
      
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        final bookingData = response.data['data']['booking'];
        return BookingModel.fromJson(bookingData);
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to load booking details',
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
