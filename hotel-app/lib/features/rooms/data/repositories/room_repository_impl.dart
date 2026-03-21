import 'package:dartz/dartz.dart';
import 'package:hotel_app/core/error/failures.dart';
import 'package:hotel_app/features/rooms/data/datasources/room_remote_data_source.dart';
import 'package:hotel_app/features/rooms/domain/entities/amenity.dart';
import 'package:hotel_app/features/rooms/domain/entities/facility.dart';
import 'package:hotel_app/features/rooms/domain/entities/room.dart';
import 'package:hotel_app/features/rooms/domain/entities/room_type.dart';
import 'package:hotel_app/features/rooms/domain/repositories/room_repository.dart';

class RoomRepositoryImpl implements RoomRepository {
  final RoomRemoteDataSource remoteDataSource;

  RoomRepositoryImpl({required this.remoteDataSource});

  @override
  Future<Either<Failure, List<Room>>> getRooms({int page = 1}) async {
    try {
      final rooms = await remoteDataSource.getRooms(page: page);
      return Right(rooms);
    } on Failure catch (e) {
      return Left(e);
    } catch (e) {
      return Left(ServerFailure(message: e.toString()));
    }
  }

  @override
  Future<Either<Failure, Room>> getRoom(int id) async {
    try {
      final room = await remoteDataSource.getRoom(id);
      return Right(room);
    } on Failure catch (e) {
      return Left(e);
    } catch (e) {
      return Left(ServerFailure(message: e.toString()));
    }
  }

  @override
  Future<Either<Failure, Room>> createRoom(Map<String, dynamic> params) async {
    try {
      final room = await remoteDataSource.createRoom(params);
      return Right(room);
    } on Failure catch (e) {
      return Left(e);
    } catch (e) {
      return Left(ServerFailure(message: e.toString()));
    }
  }

  @override
  Future<Either<Failure, Room>> updateRoom(int id, Map<String, dynamic> params) async {
    try {
      final room = await remoteDataSource.updateRoom(id, params);
      return Right(room);
    } on Failure catch (e) {
      return Left(e);
    } catch (e) {
      return Left(ServerFailure(message: e.toString()));
    }
  }

  @override
  Future<Either<Failure, void>> deleteRoom(int id) async {
    try {
      await remoteDataSource.deleteRoom(id);
      return const Right(null);
    } on Failure catch (e) {
      return Left(e);
    } catch (e) {
      return Left(ServerFailure(message: e.toString()));
    }
  }

  @override
  Future<Either<Failure, List<RoomType>>> getRoomTypes({int page = 1}) async {
    try {
      final roomTypes = await remoteDataSource.getRoomTypes(page: page);
      return Right(roomTypes);
    } on Failure catch (e) {
      return Left(e);
    } catch (e) {
      return Left(ServerFailure(message: e.toString()));
    }
  }

  @override
  Future<Either<Failure, RoomType>> getRoomType(int id) async {
    try {
      final roomType = await remoteDataSource.getRoomType(id);
      return Right(roomType);
    } on Failure catch (e) {
      return Left(e);
    } catch (e) {
      return Left(ServerFailure(message: e.toString()));
    }
  }

  @override
  Future<Either<Failure, RoomType>> createRoomType(Map<String, dynamic> params) async {
    try {
      final roomType = await remoteDataSource.createRoomType(params);
      return Right(roomType);
    } on Failure catch (e) {
      return Left(e);
    } catch (e) {
      return Left(ServerFailure(message: e.toString()));
    }
  }

  @override
  Future<Either<Failure, RoomType>> updateRoomType(int id, Map<String, dynamic> params) async {
    try {
      final roomType = await remoteDataSource.updateRoomType(id, params);
      return Right(roomType);
    } on Failure catch (e) {
      return Left(e);
    } catch (e) {
      return Left(ServerFailure(message: e.toString()));
    }
  }

  @override
  Future<Either<Failure, void>> deleteRoomType(int id) async {
    try {
      await remoteDataSource.deleteRoomType(id);
      return const Right(null);
    } on Failure catch (e) {
      return Left(e);
    } catch (e) {
      return Left(ServerFailure(message: e.toString()));
    }
  }

  @override
  Future<Either<Failure, List<Amenity>>> getAmenities() async {
    try {
      final amenities = await remoteDataSource.getAmenities();
      return Right(amenities);
    } on Failure catch (e) {
      return Left(e);
    } catch (e) {
      return Left(ServerFailure(message: e.toString()));
    }
  }

  @override
  Future<Either<Failure, List<Facility>>> getFacilities() async {
    try {
      final facilities = await remoteDataSource.getFacilities();
      return Right(facilities);
    } on Failure catch (e) {
      return Left(e);
    } catch (e) {
      return Left(ServerFailure(message: e.toString()));
    }
  }
}
