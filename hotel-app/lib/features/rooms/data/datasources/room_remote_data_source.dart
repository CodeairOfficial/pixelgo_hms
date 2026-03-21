import 'dart:convert';
import 'package:dio/dio.dart';
import 'package:hotel_app/core/error/failures.dart';
import 'package:hotel_app/core/network/api_client.dart';
import 'package:hotel_app/features/rooms/data/models/amenity_model.dart';
import 'package:hotel_app/features/rooms/data/models/facility_model.dart';
import 'package:hotel_app/features/rooms/data/models/room_model.dart';
import 'package:hotel_app/features/rooms/data/models/room_type_model.dart';
import 'package:shared_preferences/shared_preferences.dart';

abstract class RoomRemoteDataSource {
  Future<List<RoomModel>> getRooms({int page = 1});
  Future<RoomModel> getRoom(int id);
  Future<RoomModel> createRoom(Map<String, dynamic> params);
  Future<RoomModel> updateRoom(int id, Map<String, dynamic> params);
  Future<void> deleteRoom(int id);

  Future<List<RoomTypeModel>> getRoomTypes({int page = 1});
  Future<RoomTypeModel> getRoomType(int id);
  Future<RoomTypeModel> createRoomType(Map<String, dynamic> params);
  Future<RoomTypeModel> updateRoomType(int id, Map<String, dynamic> params);
  Future<void> deleteRoomType(int id);

  Future<List<AmenityModel>> getAmenities();
  Future<List<FacilityModel>> getFacilities();
}

class RoomRemoteDataSourceImpl implements RoomRemoteDataSource {
  final ApiClient client;
  final SharedPreferences sharedPreferences;

  RoomRemoteDataSourceImpl({required this.client, required this.sharedPreferences});

  @override
  Future<List<RoomModel>> getRooms({int page = 1}) async {
    try {
      final response = await client.dio.get(
        'owner/rooms',
        queryParameters: {'page': page},
      );
      
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        final roomsData = response.data['data']['rooms']['data'] as List;
        return roomsData.map((json) => RoomModel.fromJson(json)).toList();
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to load rooms',
        );
      }
    } on DioException catch (e) {
      throw ServerFailure(
        message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error',
      );
    } catch (e) {
      throw ServerFailure(message: e.toString());
    }
  }

  @override
  Future<RoomModel> getRoom(int id) async {
    try {
      final response = await client.dio.get('/owner/rooms/$id');
      
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return RoomModel.fromJson(response.data['data']['room']);
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to load room',
        );
      }
    } on DioException catch (e) {
      throw ServerFailure(
        message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error',
      );
    } catch (e) {
      throw ServerFailure(message: e.toString());
    }
  }

  @override
  Future<RoomModel> createRoom(Map<String, dynamic> params) async {
    try {
      final response = await client.dio.post('/owner/rooms', data: params);
      
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return RoomModel.fromJson(response.data['data']['room']);
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to create room',
        );
      }
    } on DioException catch (e) {
      throw ServerFailure(
        message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error',
      );
    } catch (e) {
      throw ServerFailure(message: e.toString());
    }
  }

  @override
  Future<RoomModel> updateRoom(int id, Map<String, dynamic> params) async {
    try {
      final response = await client.dio.put('owner/rooms/$id', data: params);
      
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return RoomModel.fromJson(response.data['data']['room']);
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to update room',
        );
      }
    } on DioException catch (e) {
      throw ServerFailure(
        message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error',
      );
    } catch (e) {
      throw ServerFailure(message: e.toString());
    }
  }

  @override
  Future<void> deleteRoom(int id) async {
    try {
      final response = await client.dio.delete('/owner/rooms/$id');
      
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return;
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to delete room',
        );
      }
    } on DioException catch (e) {
      throw ServerFailure(
        message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error',
      );
    } catch (e) {
      throw ServerFailure(message: e.toString());
    }
  }

  @override
  Future<List<RoomTypeModel>> getRoomTypes({int page = 1}) async {
    // Try to get from cache first if page is 1
    if (page == 1) {
      final cachedData = sharedPreferences.getString('cached_room_types');
      if (cachedData != null) {
        try {
          final List<dynamic> jsonList = json.decode(cachedData);
          if (jsonList.isNotEmpty) {
             // We could return this, but let's try network first to be fresh
          }
        } catch (e) {
          // Ignore cache error
        }
      }
    }

    try {
      final response = await client.dio.get(
        'owner/room-types',
        queryParameters: {'page': page},
      );
      
      // If the response is wrapped in a success status, proceed
      if (response.statusCode == 200) {
        // Some APIs return directly the list, some wrap it.
        // Let's inspect the data structure more defensively.
        dynamic responseData = response.data;
        List<dynamic> roomTypesData = [];

        // Helper to extract list from potential wrappers
        if (responseData is List) {
          roomTypesData = responseData;
        } else if (responseData is Map<String, dynamic>) {
          // Check for 'data' wrapper
          if (responseData.containsKey('data')) {
            final data = responseData['data'];
            if (data is List) {
              roomTypesData = data;
            } else if (data is Map<String, dynamic>) {
              // Check for nested 'room_types' or 'data' inside 'data'
              if (data.containsKey('room_types')) {
                final rt = data['room_types'];
                if (rt is List) {
                  roomTypesData = rt;
                } else if (rt is Map<String, dynamic> && rt.containsKey('data') && rt['data'] is List) {
                   roomTypesData = rt['data'];
                }
              } else if (data.containsKey('room-types')) {
                final rt = data['room-types'];
                if (rt is List) {
                  roomTypesData = rt;
                } else if (rt is Map<String, dynamic> && rt.containsKey('data') && rt['data'] is List) {
                   roomTypesData = rt['data'];
                }
              } else if (data.containsKey('data') && data['data'] is List) {
                 roomTypesData = data['data'];
              }
            }
          } 
          
          // If 'data' wrapper didn't yield a list, check root keys
        if (roomTypesData.isEmpty) {
           if (responseData.containsKey('room_types')) {
              final rt = responseData['room_types'];
              if (rt is List) {
                roomTypesData = rt;
              } else if (rt is Map<String, dynamic> && rt.containsKey('data') && rt['data'] is List) {
                 roomTypesData = rt['data'];
              }
           } else if (responseData.containsKey('room-types')) {
              final rt = responseData['room-types'];
              if (rt is List) {
                roomTypesData = rt;
              } else if (rt is Map<String, dynamic> && rt.containsKey('data') && rt['data'] is List) {
                 roomTypesData = rt['data'];
              }
           } else if (responseData.containsKey('types')) {
              final rt = responseData['types'];
              if (rt is List) {
                roomTypesData = rt;
              } else if (rt is Map<String, dynamic> && rt.containsKey('data') && rt['data'] is List) {
                 roomTypesData = rt['data'];
              }
           }
        }
        
        // Final attempt: Check data['types']
         if (roomTypesData.isEmpty && responseData is Map<String, dynamic> && responseData.containsKey('data')) {
            final data = responseData['data'];
            if (data is Map<String, dynamic> && data.containsKey('types')) {
               final rt = data['types'];
               if (rt is List) {
                 roomTypesData = rt;
               } else if (rt is Map<String, dynamic> && rt.containsKey('data') && rt['data'] is List) {
                  roomTypesData = rt['data'];
               }
            }
         }
        }
        
        // Cache if we found data
        if (page == 1 && roomTypesData.isNotEmpty) {
          sharedPreferences.setString('cached_room_types', json.encode(roomTypesData));
        }

        return roomTypesData.map((json) => RoomTypeModel.fromJson(json)).toList();
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to load room types',
        );
      }
    } on DioException catch (e) {
      // If network fails and we have cache (page 1), return cache
      if (page == 1) {
        final cachedData = sharedPreferences.getString('cached_room_types');
        if (cachedData != null) {
           final List<dynamic> jsonList = json.decode(cachedData);
           return jsonList.map((json) => RoomTypeModel.fromJson(json)).toList();
        }
      }
      throw ServerFailure(
        message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error',
      );
    } catch (e) {
      throw ServerFailure(message: e.toString());
    }
  }

  @override
  Future<RoomTypeModel> getRoomType(int id) async {
    try {
      final response = await client.dio.get('/owner/room-types/$id');
      
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return RoomTypeModel.fromJson(response.data['data']['room_type']);
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to load room type',
        );
      }
    } on DioException catch (e) {
      throw ServerFailure(
        message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error',
      );
    } catch (e) {
      throw ServerFailure(message: e.toString());
    }
  }

  @override
  Future<RoomTypeModel> createRoomType(Map<String, dynamic> params) async {
    try {
      final response = await client.dio.post('/owner/room-types', data: params);
      
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return RoomTypeModel.fromJson(response.data['data']['room_type']);
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to create room type',
        );
      }
    } on DioException catch (e) {
      throw ServerFailure(
        message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error',
      );
    } catch (e) {
      throw ServerFailure(message: e.toString());
    }
  }

  @override
  Future<RoomTypeModel> updateRoomType(int id, Map<String, dynamic> params) async {
    try {
      final response = await client.dio.put('owner/room-types/$id', data: params);
      
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return RoomTypeModel.fromJson(response.data['data']['room_type']);
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to update room type',
        );
      }
    } on DioException catch (e) {
      throw ServerFailure(
        message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error',
      );
    } catch (e) {
      throw ServerFailure(message: e.toString());
    }
  }

  @override
  Future<void> deleteRoomType(int id) async {
    try {
      final response = await client.dio.delete('owner/room-types/$id');
      
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        return;
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to delete room type',
        );
      }
    } on DioException catch (e) {
      throw ServerFailure(
        message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error',
      );
    } catch (e) {
      throw ServerFailure(message: e.toString());
    }
  }

  @override
  Future<List<AmenityModel>> getAmenities() async {
    try {
      final response = await client.dio.get('owner/amenities');
      
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        final list = response.data['data']['amenities'] as List;
        return list.map((json) => AmenityModel.fromJson(json)).toList();
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to load amenities',
        );
      }
    } on DioException catch (e) {
      throw ServerFailure(
        message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error',
      );
    } catch (e) {
      throw ServerFailure(message: e.toString());
    }
  }

  @override
  Future<List<FacilityModel>> getFacilities() async {
    try {
      final response = await client.dio.get('owner/facilities');
      
      if (response.statusCode == 200 && response.data['status'] == 'success') {
        final list = response.data['data']['facilities'] as List;
        return list.map((json) => FacilityModel.fromJson(json)).toList();
      } else {
        throw ServerFailure(
          message: response.data['message']?.toString() ?? 'Failed to load facilities',
        );
      }
    } on DioException catch (e) {
      throw ServerFailure(
        message: e.response?.data['message']?.toString() ?? e.message ?? 'Network error',
      );
    } catch (e) {
      throw ServerFailure(message: e.toString());
    }
  }
}
