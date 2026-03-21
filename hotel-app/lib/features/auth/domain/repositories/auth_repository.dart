import 'package:dartz/dartz.dart';
import 'package:hotel_app/features/auth/domain/entities/user.dart';

abstract class AuthRepository {
  Future<Either<String, User>> login(String username, String password);
  Future<Either<String, User>> getUserInfo();
  Future<Either<String, User>> updateProfile(Map<String, dynamic> data);
  Future<Either<String, void>> changePassword(String currentPassword, String newPassword, String newPasswordConfirmation);
}
