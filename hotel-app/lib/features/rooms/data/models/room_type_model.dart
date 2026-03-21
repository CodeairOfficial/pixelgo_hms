import 'package:hotel_app/features/rooms/data/models/amenity_model.dart';
import 'package:hotel_app/features/rooms/data/models/facility_model.dart';
import 'package:hotel_app/features/rooms/domain/entities/room_type.dart';

class RoomTypeModel extends RoomType {
  const RoomTypeModel({
    required super.id,
    required super.name,
    required super.totalAdult,
    required super.totalChild,
    required super.dailyPrice,
    super.roomsCount,
    super.description,
    super.beds,
    super.amenities,
    super.facilities,
  });

  factory RoomTypeModel.fromJson(Map<String, dynamic> json) {
    return RoomTypeModel(
      id: json['id'],
      name: json['name'] ?? '',
      totalAdult: int.tryParse(json['total_adult']?.toString() ?? '0') ?? 0,
      totalChild: int.tryParse(json['total_child']?.toString() ?? '0') ?? 0,
      dailyPrice: double.tryParse(json['daily_price']?.toString() ?? '0') ?? 0.0,
      roomsCount: int.tryParse(json['rooms_count']?.toString() ?? '0') ?? 0,
      description: json['description'],
      beds: json['beds'] != null
          ? (json['beds'] as List).map((e) => e.toString()).toList()
          : const [],
      amenities: json['amenities'] != null
          ? (json['amenities'] as List)
              .map((e) => AmenityModel.fromJson(e))
              .toList()
          : const [],
      facilities: json['facilities'] != null
          ? (json['facilities'] as List)
              .map((e) => FacilityModel.fromJson(e))
              .toList()
          : const [],
    );
  }
}
