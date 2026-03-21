import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/features/bookings/data/datasources/booking_manage_remote_data_source.dart';

final bookingManageDataSourceProvider = Provider<BookingManageRemoteDataSource>((ref) {
  return BookingManageRemoteDataSource(client: ref.read(apiClientProvider));
});

class BookingFilterNotifier extends Notifier<String> {
  @override
  String build() => 'all';
  void setFilter(String filter) => state = filter;
}

final bookingFilterProvider = NotifierProvider<BookingFilterNotifier, String>(BookingFilterNotifier.new);

final filteredBookingsProvider = FutureProvider.autoDispose<Map<String, dynamic>>((ref) async {
  final ds = ref.read(bookingManageDataSourceProvider);
  final filter = ref.watch(bookingFilterProvider);
  return ds.getBookings(filter);
});

final bookingRequestsProvider = FutureProvider.autoDispose<Map<String, dynamic>>((ref) async {
  final ds = ref.read(bookingManageDataSourceProvider);
  return ds.getBookingRequests();
});
