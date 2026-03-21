import 'package:dartz/dartz.dart';
import 'package:hotel_app/core/error/failures.dart';
import 'package:hotel_app/features/bookings/domain/entities/booking.dart';

abstract class BookingRepository {
  Future<Either<Failure, List<Booking>>> getBookings({int page = 1});
  Future<Either<Failure, Booking>> getBookingDetails(int id);
}
