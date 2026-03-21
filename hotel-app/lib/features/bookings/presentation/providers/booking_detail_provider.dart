import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:hotel_app/features/bookings/domain/entities/booking.dart';
import 'package:hotel_app/features/bookings/presentation/providers/booking_provider.dart';

final bookingDetailProvider = FutureProvider.autoDispose.family<Booking, int>((ref, id) async {
  final repository = ref.read(bookingRepositoryProvider);
  final result = await repository.getBookingDetails(id);
  
  return result.fold(
    (failure) => throw failure,
    (booking) => booking,
  );
});
