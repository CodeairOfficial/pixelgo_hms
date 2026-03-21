import 'package:hotel_app/features/rooms/data/models/room_type_model.dart';
import 'package:hotel_app/features/rooms/domain/entities/room.dart';

class RoomModel extends Room {
  const RoomModel({
    required super.id,
    required super.roomNumber,
    required super.status,
    super.roomType,
  });

  factory RoomModel.fromJson(Map<String, dynamic> json) {
    return RoomModel(
      id: json['id'],
      roomNumber: json['room_number']?.toString() ?? '',
      status: int.tryParse(json['status']?.toString() ?? '1') ?? 1,
      roomType: json['room_type'] != null
          ? RoomTypeModel.fromJson(json['room_type'])
          : null,
    );
  }
}
