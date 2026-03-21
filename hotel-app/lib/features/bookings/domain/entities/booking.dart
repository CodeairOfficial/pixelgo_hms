import 'package:equatable/equatable.dart';

class Booking extends Equatable {
  final int id;
  final String bookingNumber;
  final String status; // You might want to map this to an enum later
  final double totalAmount;
  final double paidAmount;
  final String checkIn;
  final String checkOut;
  final String guestName;
  final String roomNumber;
  final String roomType;
  
  // Detailed fields
  final String? email;
  final String? mobile;
  final double? dueAmount;
  final List<dynamic>? payments; // Can be typed properly later
  final List<dynamic>? extraServices; // Can be typed properly later

  const Booking({
    required this.id,
    required this.bookingNumber,
    required this.status,
    required this.totalAmount,
    required this.paidAmount,
    required this.checkIn,
    required this.checkOut,
    required this.guestName,
    required this.roomNumber,
    required this.roomType,
    this.email,
    this.mobile,
    this.dueAmount,
    this.payments,
    this.extraServices,
  });

  @override
  List<Object?> get props => [
        id,
        bookingNumber,
        status,
        totalAmount,
        paidAmount,
        checkIn,
        checkOut,
        guestName,
        roomNumber,
        roomType,
        email,
        mobile,
        dueAmount,
        payments,
        extraServices,
      ];
}
