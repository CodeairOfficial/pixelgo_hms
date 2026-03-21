import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/features/rooms/data/datasources/room_remote_data_source.dart';
import 'package:hotel_app/features/rooms/data/repositories/room_repository_impl.dart';
import 'package:hotel_app/features/rooms/domain/entities/amenity.dart';
import 'package:hotel_app/features/rooms/domain/entities/facility.dart';
import 'package:hotel_app/features/rooms/domain/entities/room.dart';
import 'package:hotel_app/features/rooms/domain/entities/room_type.dart';
import 'package:hotel_app/features/rooms/domain/repositories/room_repository.dart';

// Data Source
final roomRemoteDataSourceProvider = Provider<RoomRemoteDataSource>((ref) {
  return RoomRemoteDataSourceImpl(
    client: ref.read(apiClientProvider),
    sharedPreferences: ref.read(sharedPreferencesProvider),
  );
});

// Repository
final roomRepositoryProvider = Provider<RoomRepository>((ref) {
  return RoomRepositoryImpl(
    remoteDataSource: ref.read(roomRemoteDataSourceProvider),
  );
});

// Providers
final roomsNotifierProvider = AsyncNotifierProvider<RoomsNotifier, List<Room>>(() {
  return RoomsNotifier();
});

class RoomsNotifier extends AsyncNotifier<List<Room>> {
  late RoomRepository _repository;
  
  @override
  Future<List<Room>> build() async {
    _repository = ref.read(roomRepositoryProvider);
    return _fetchRooms(page: 1);
  }

  Future<List<Room>> _fetchRooms({required int page}) async {
    final result = await _repository.getRooms(page: page);
    
    return result.fold(
      (failure) {
        throw failure;
      },
      (rooms) {
        return rooms;
      },
    );
  }

  Future<void> refresh() async {
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(() => _fetchRooms(page: 1));
  }

  Future<void> addRoom(Map<String, dynamic> params) async {
    final result = await _repository.createRoom(params);
    result.fold(
      (failure) => throw failure,
      (room) => refresh(),
    );
  }

  Future<void> updateRoom(int id, Map<String, dynamic> params) async {
    final result = await _repository.updateRoom(id, params);
    result.fold(
      (failure) => throw failure,
      (room) => refresh(),
    );
  }

  Future<void> deleteRoom(int id) async {
    final result = await _repository.deleteRoom(id);
    result.fold(
      (failure) => throw failure,
      (_) => refresh(),
    );
  }
}

final roomTypesNotifierProvider = AsyncNotifierProvider<RoomTypesNotifier, List<RoomType>>(() {
  return RoomTypesNotifier();
});

class RoomTypesNotifier extends AsyncNotifier<List<RoomType>> {
  late RoomRepository _repository;
  
  @override
  Future<List<RoomType>> build() async {
    _repository = ref.read(roomRepositoryProvider);
    return _fetchRoomTypes(page: 1);
  }

  Future<List<RoomType>> _fetchRoomTypes({required int page}) async {
    final result = await _repository.getRoomTypes(page: page);
    
    return result.fold(
      (failure) {
        throw failure;
      },
      (roomTypes) {
        return roomTypes;
      },
    );
  }

  Future<void> refresh() async {
    state = const AsyncValue.loading();
    state = await AsyncValue.guard(() => _fetchRoomTypes(page: 1));
  }

  Future<void> addRoomType(Map<String, dynamic> params) async {
    final result = await _repository.createRoomType(params);
    result.fold(
      (failure) => throw failure,
      (roomType) => refresh(),
    );
  }

  Future<void> updateRoomType(int id, Map<String, dynamic> params) async {
    final result = await _repository.updateRoomType(id, params);
    result.fold(
      (failure) => throw failure,
      (roomType) => refresh(),
    );
  }

  Future<void> deleteRoomType(int id) async {
    final result = await _repository.deleteRoomType(id);
    result.fold(
      (failure) => throw failure,
      (_) => refresh(),
    );
  }
}

final amenitiesProvider = FutureProvider<List<Amenity>>((ref) async {
  final repository = ref.read(roomRepositoryProvider);
  final result = await repository.getAmenities();
  return result.fold(
    (failure) => throw failure,
    (amenities) => amenities,
  );
});

final facilitiesProvider = FutureProvider<List<Facility>>((ref) async {
  final repository = ref.read(roomRepositoryProvider);
  final result = await repository.getFacilities();
  return result.fold(
    (failure) => throw failure,
    (facilities) => facilities,
  );
});
