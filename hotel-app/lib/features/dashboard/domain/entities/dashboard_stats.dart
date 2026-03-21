import 'package:equatable/equatable.dart';
import 'package:hotel_app/features/auth/domain/entities/user.dart';
import 'package:hotel_app/features/bookings/domain/entities/booking.dart';

class DashboardStats extends Equatable {
  final User user;
  final int totalBookings;
  final int runningBookings;
  final int bookingRequests;
  final int totalRooms;
  final List<Booking> recentBookings;

  const DashboardStats({
    required this.user,
    required this.totalBookings,
    required this.runningBookings,
    required this.bookingRequests,
    required this.totalRooms,
    this.recentBookings = const [],
  });

  @override
  List<Object?> get props => [
        user,
        totalBookings,
        runningBookings,
        bookingRequests,
        totalRooms,
        recentBookings,
      ];
}
