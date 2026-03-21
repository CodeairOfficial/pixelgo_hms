import 'package:equatable/equatable.dart';
import 'package:hotel_app/features/rooms/domain/entities/amenity.dart';
import 'package:hotel_app/features/rooms/domain/entities/facility.dart';

class RoomType extends Equatable {
  final int id;
  final String name;
  final int totalAdult;
  final int totalChild;
  final double dailyPrice;
  final int roomsCount;
  final String? description;
  final List<String> beds;
  final List<Amenity> amenities;
  final List<Facility> facilities;
  // TODO: Add images support

  const RoomType({
    required this.id,
    required this.name,
    required this.totalAdult,
    required this.totalChild,
    required this.dailyPrice,
    this.roomsCount = 0,
    this.description,
    this.beds = const [],
    this.amenities = const [],
    this.facilities = const [],
  });

  @override
  List<Object?> get props => [
        id,
        name,
        totalAdult,
        totalChild,
        dailyPrice,
        roomsCount,
        description,
        beds,
        amenities,
        facilities,
      ];
}
