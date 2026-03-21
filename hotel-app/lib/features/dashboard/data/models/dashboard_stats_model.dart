import 'package:hotel_app/features/auth/data/models/user_model.dart';
import 'package:hotel_app/features/bookings/data/models/booking_model.dart';
import 'package:hotel_app/features/dashboard/domain/entities/dashboard_stats.dart';

class DashboardStatsModel extends DashboardStats {
  const DashboardStatsModel({
    required super.user,
    required super.totalBookings,
    required super.runningBookings,
    required super.bookingRequests,
    required super.totalRooms,
    super.recentBookings,
  });

  factory DashboardStatsModel.fromJson(Map<String, dynamic> json) {
    final stats = json['stats'] ?? {};
    final recentBookingsJson = stats['recent_bookings'] as List<dynamic>? ?? [];

    return DashboardStatsModel(
      user: UserModel.fromJson(json['user']),
      totalBookings: stats['total_bookings'] ?? 0,
      runningBookings: stats['running_bookings'] ?? 0,
      bookingRequests: stats['booking_requests'] ?? 0,
      totalRooms: stats['total_rooms'] ?? 0,
      recentBookings: recentBookingsJson
          .map((e) => BookingModel.fromJson(e as Map<String, dynamic>))
          .toList(),
    );
  }
}
