import 'package:equatable/equatable.dart';
import 'package:hotel_app/features/rooms/domain/entities/room_type.dart';

class Room extends Equatable {
  final int id;
  final String roomNumber;
  final int status; // 1 = Active, 0 = Inactive/Disable
  final RoomType? roomType;

  const Room({
    required this.id,
    required this.roomNumber,
    required this.status,
    this.roomType,
  });

  @override
  List<Object?> get props => [id, roomNumber, status, roomType];
}
