import 'package:hotel_app/features/bookings/domain/entities/booking.dart';

class BookingModel extends Booking {
  const BookingModel({
    required super.id,
    required super.bookingNumber,
    required super.status,
    required super.totalAmount,
    required super.paidAmount,
    required super.checkIn,
    required super.checkOut,
    required super.guestName,
    required super.roomNumber,
    required super.roomType,
    super.email,
    super.mobile,
    super.dueAmount,
    super.payments,
    super.extraServices,
  });

  factory BookingModel.fromJson(Map<String, dynamic> json) {
    // Extract guest name and details from user relationship or guest relationship
    String guestName = 'Unknown';
    String? email;
    String? mobile;

    if (json['user'] != null) {
      guestName = '${json['user']['firstname']} ${json['user']['lastname']}';
      email = json['user']['email'];
      mobile = json['user']['mobile'];
    } else if (json['guest'] != null) {
       guestName = '${json['guest']['name']}';
       email = json['guest']['email'];
       mobile = json['guest']['mobile'];
    }

    // Extract room info
    String roomNumber = 'N/A';
    String roomType = 'N/A';
    
    // Handle multiple booked rooms
    if (json['booked_rooms'] != null && (json['booked_rooms'] as List).isNotEmpty) {
      final List bookedRooms = json['booked_rooms'];
      final firstRoom = bookedRooms[0];
      
      if (firstRoom['room'] != null) {
        roomNumber = firstRoom['room']['room_number']?.toString() ?? 'N/A';
      }
      
      if (firstRoom['room_type'] != null) {
        roomType = firstRoom['room_type']['name']?.toString() ?? 'N/A';
      }
      
      if (bookedRooms.length > 1) {
        roomNumber = '$roomNumber (+${bookedRooms.length - 1})';
      }
    }

    return BookingModel(
      id: json['id'],
      bookingNumber: json['booking_number']?.toString() ?? '',
      status: json['status']?.toString() ?? '0',
      totalAmount: double.tryParse(json['total_amount']?.toString() ?? '0') ?? 0.0,
      paidAmount: double.tryParse(json['paid_amount']?.toString() ?? '0') ?? 0.0,
      checkIn: json['check_in'] ?? '',
      checkOut: json['check_out'] ?? '',
      guestName: guestName,
      roomNumber: roomNumber,
      roomType: roomType,
      email: email,
      mobile: mobile,
      dueAmount: double.tryParse(json['due_amount']?.toString() ?? '0'),
      payments: json['payments'] as List<dynamic>?,
      extraServices: json['used_extra_service'] as List<dynamic>?,
    );
  }
}
