import 'package:dartz/dartz.dart';
import 'package:hotel_app/core/error/failures.dart';
import 'package:hotel_app/features/bookings/data/datasources/booking_remote_data_source.dart';
import 'package:hotel_app/features/bookings/domain/entities/booking.dart';
import 'package:hotel_app/features/bookings/domain/repositories/booking_repository.dart';

class BookingRepositoryImpl implements BookingRepository {
  final BookingRemoteDataSource remoteDataSource;

  BookingRepositoryImpl({required this.remoteDataSource});

  @override
  Future<Either<Failure, List<Booking>>> getBookings({int page = 1}) async {
    try {
      final bookings = await remoteDataSource.getBookings(page: page);
      return Right(bookings);
    } on Failure catch (e) {
      return Left(e);
    } catch (e) {
      return Left(ServerFailure(message: e.toString()));
    }
  }

  @override
  Future<Either<Failure, Booking>> getBookingDetails(int id) async {
    try {
      final booking = await remoteDataSource.getBookingDetails(id);
      return Right(booking);
    } on Failure catch (e) {
      return Left(e);
    } catch (e) {
      return Left(ServerFailure(message: e.toString()));
    }
  }
}
