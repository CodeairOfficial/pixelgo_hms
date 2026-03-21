import 'package:dio/dio.dart';
import 'package:hotel_app/core/network/api_client.dart';
import 'package:hotel_app/features/auth/data/models/user_model.dart';
import 'package:shared_preferences/shared_preferences.dart';

abstract class AuthRemoteDataSource {
  Future<UserModel> login(String username, String password);
  Future<UserModel> getUserInfo();
  Future<UserModel> updateProfile(Map<String, dynamic> data);
  Future<void> changePassword(String currentPassword, String newPassword, String newPasswordConfirmation);
}

class AuthRemoteDataSourceImpl implements AuthRemoteDataSource {
  final ApiClient client;
  final SharedPreferences sharedPreferences;

  AuthRemoteDataSourceImpl({
    required this.client,
    required this.sharedPreferences,
  });

  @override
  Future<UserModel> login(String username, String password) async {
    try {
      final response = await client.dio.post(
        'owner/login',
        data: {
          'username': username,
          'password': password,
        },
      );

      final data = response.data;
      if (data['status'] == 'success') {
        final userData = data['data']['user'];
        final token = data['data']['access_token'];
        
        // Save token
        await sharedPreferences.setString('auth_token', token);
        
        return UserModel.fromJson(userData);
      } else {
        throw Exception(data['message']['error']?.first ?? 'Login failed');
      }
    } on DioException catch (e) {
      _handleDioError(e);
      rethrow;
    } catch (e) {
      throw Exception(e.toString());
    }
  }

  @override
  Future<UserModel> getUserInfo() async {
    try {
      final response = await client.dio.get('owner/user-info');
      final data = response.data;
      
      if (data['status'] == 'success') {
        return UserModel.fromJson(data['data']['user']);
      } else {
        throw Exception('Failed to fetch user info');
      }
    } on DioException catch (e) {
      _handleDioError(e);
      rethrow;
    } catch (e) {
      throw Exception(e.toString());
    }
  }

  @override
  Future<UserModel> updateProfile(Map<String, dynamic> data) async {
    try {
      final response = await client.dio.post(
        'owner/update-profile',
        data: data,
      );
      final responseData = response.data;
      
      if (responseData['status'] == 'success') {
         // Assuming API returns updated user, or we fetch it again. 
         // For now, let's fetch it again to be safe or parse if available.
         // If API doesn't return user, we might need to call getUserInfo()
         // Let's assume it returns user or we call getUserInfo
         if (responseData['data'] != null && responseData['data']['user'] != null) {
            return UserModel.fromJson(responseData['data']['user']);
         } else {
            return getUserInfo();
         }
      } else {
        throw Exception(responseData['message']?.first ?? 'Update failed');
      }
    } on DioException catch (e) {
      _handleDioError(e);
      rethrow;
    } catch (e) {
      throw Exception(e.toString());
    }
  }

  @override
  Future<void> changePassword(String currentPassword, String newPassword, String newPasswordConfirmation) async {
    try {
      final response = await client.dio.post(
        'owner/change-password',
        data: {
          'current_password': currentPassword,
          'password': newPassword,
          'password_confirmation': newPasswordConfirmation,
        },
      );
      final data = response.data;
      if (data['status'] != 'success') {
         throw Exception(data['message']['error']?.first ?? 'Password change failed');
      }
    } on DioException catch (e) {
      _handleDioError(e);
      rethrow;
    } catch (e) {
      throw Exception(e.toString());
    }
  }

  void _handleDioError(DioException e) {
      if (e.response?.data != null && e.response?.data is Map) {
         final errorData = e.response?.data as Map<String, dynamic>;
         if(errorData.containsKey('message') && errorData['message'] is Map) {
             final messages = errorData['message'] as Map<String, dynamic>;
             if(messages.containsKey('error')) {
               throw Exception(messages['error'][0]);
             }
         }
      }
      throw Exception(e.message ?? 'Connection error');
  }
}
