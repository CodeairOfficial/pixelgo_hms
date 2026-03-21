import 'package:dartz/dartz.dart';
import 'package:hotel_app/features/auth/data/datasources/auth_remote_data_source.dart';
import 'package:hotel_app/features/auth/domain/entities/user.dart';
import 'package:hotel_app/features/auth/domain/repositories/auth_repository.dart';

class AuthRepositoryImpl implements AuthRepository {
  final AuthRemoteDataSource remoteDataSource;

  AuthRepositoryImpl({required this.remoteDataSource});

  @override
  Future<Either<String, User>> login(String username, String password) async {
    try {
      final user = await remoteDataSource.login(username, password);
      return Right(user);
    } catch (e) {
      return Left(e.toString().replaceAll('Exception: ', ''));
    }
  }

  @override
  Future<Either<String, User>> getUserInfo() async {
    try {
      final user = await remoteDataSource.getUserInfo();
      return Right(user);
    } catch (e) {
      return Left(e.toString().replaceAll('Exception: ', ''));
    }
  }

  @override
  Future<Either<String, User>> updateProfile(Map<String, dynamic> data) async {
    try {
      final user = await remoteDataSource.updateProfile(data);
      return Right(user);
    } catch (e) {
      return Left(e.toString().replaceAll('Exception: ', ''));
    }
  }

  @override
  Future<Either<String, void>> changePassword(String currentPassword, String newPassword, String newPasswordConfirmation) async {
    try {
      await remoteDataSource.changePassword(currentPassword, newPassword, newPasswordConfirmation);
      return const Right(null);
    } catch (e) {
      return Left(e.toString().replaceAll('Exception: ', ''));
    }
  }
}
