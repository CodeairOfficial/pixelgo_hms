import 'package:dartz/dartz.dart';
import 'package:hotel_app/core/error/failures.dart';
import 'package:hotel_app/features/rooms/domain/entities/amenity.dart';
import 'package:hotel_app/features/rooms/domain/entities/facility.dart';
import 'package:hotel_app/features/rooms/domain/entities/room.dart';
import 'package:hotel_app/features/rooms/domain/entities/room_type.dart';

abstract class RoomRepository {
  // Room Types
  Future<Either<Failure, List<RoomType>>> getRoomTypes({int page = 1});
  Future<Either<Failure, RoomType>> getRoomType(int id);
  Future<Either<Failure, RoomType>> createRoomType(Map<String, dynamic> params);
  Future<Either<Failure, RoomType>> updateRoomType(int id, Map<String, dynamic> params);
  Future<Either<Failure, void>> deleteRoomType(int id);

  // Rooms
  Future<Either<Failure, List<Room>>> getRooms({int page = 1});
  Future<Either<Failure, Room>> getRoom(int id);
  Future<Either<Failure, Room>> createRoom(Map<String, dynamic> params);
  Future<Either<Failure, Room>> updateRoom(int id, Map<String, dynamic> params);
  Future<Either<Failure, void>> deleteRoom(int id);

  // Utilities
  Future<Either<Failure, List<Amenity>>> getAmenities();
  Future<Either<Failure, List<Facility>>> getFacilities();
}
