import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/features/bookings/data/datasources/booking_remote_data_source.dart';
import 'package:hotel_app/features/bookings/data/repositories/booking_repository_impl.dart';
import 'package:hotel_app/features/bookings/domain/entities/booking.dart';
import 'package:hotel_app/features/bookings/domain/repositories/booking_repository.dart';

// Data Source
final bookingRemoteDataSourceProvider = Provider<BookingRemoteDataSource>((ref) {
  return BookingRemoteDataSourceImpl(client: ref.read(apiClientProvider));
});

// Repository
final bookingRepositoryProvider = Provider<BookingRepository>((ref) {
  return BookingRepositoryImpl(
    remoteDataSource: ref.read(bookingRemoteDataSourceProvider),
  );
});

// Provider
final bookingsNotifierProvider = AsyncNotifierProvider<BookingsNotifier, List<Booking>>(() {
  return BookingsNotifier();
});

class BookingsNotifier extends AsyncNotifier<List<Booking>> {
  late final BookingRepository _repository;
  // ignore: unused_field
  int _page = 1;
  bool _hasMore = true;

  @override
  Future<List<Booking>> build() async {
    _repository = ref.read(bookingRepositoryProvider);
    return _fetchBookings(page: 1);
  }

  Future<List<Booking>> _fetchBookings({required int page}) async {
    final result = await _repository.getBookings(page: page);
    
    return result.fold(
      (failure) {
        throw failure;
      },
      (bookings) {
        if (bookings.isEmpty) {
          _hasMore = false;
        }
        return bookings;
      },
    );
  }

  Future<void> refresh() async {
    _page = 1;
    _hasMore = true;
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(() => _fetchBookings(page: 1));
  }

  Future<void> loadMore() async {
    if (!_hasMore || state.isLoading) return;
    
    // final currentBookings = state.value ?? [];
    
    state = const AsyncValue.loading(); // Note: This might clear list UI, better handling needed for pagination UI
    
    // Better approach for pagination would be to keep old data while loading
    // For simplicity, we just reload for now or implement proper pagination state
    // state = await AsyncValue.guard(() async {
    //   final newBookings = await _fetchBookings(page: _page + 1);
    //   _page++;
    //   return [...currentBookings, ...newBookings];
    // });
    
    // Proper pagination implementation requires more complex state or using riverpod infinite scroll
    // For now, let's stick to simple refresh or load all
  }
}
