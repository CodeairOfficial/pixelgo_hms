import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:hotel_app/core/network/api_client.dart';
import 'package:hotel_app/features/auth/data/datasources/auth_remote_data_source.dart';
import 'package:hotel_app/features/auth/data/repositories/auth_repository_impl.dart';
import 'package:hotel_app/features/auth/domain/repositories/auth_repository.dart';
import 'package:hotel_app/features/auth/domain/entities/user.dart';
import 'package:shared_preferences/shared_preferences.dart';

// Shared Preferences Provider
final sharedPreferencesProvider = Provider<SharedPreferences>((ref) {
  throw UnimplementedError(); // Initialized in main.dart
});

// Api Client Provider
final apiClientProvider = Provider<ApiClient>((ref) {
  final prefs = ref.read(sharedPreferencesProvider);
  return ApiClient(prefs);
});

// Data Source Provider
final authRemoteDataSourceProvider = Provider<AuthRemoteDataSource>((ref) {
  return AuthRemoteDataSourceImpl(
    client: ref.read(apiClientProvider),
    sharedPreferences: ref.read(sharedPreferencesProvider),
  );
});

// Repository Provider
final authRepositoryProvider = Provider<AuthRepository>((ref) {
  return AuthRepositoryImpl(
    remoteDataSource: ref.read(authRemoteDataSourceProvider),
  );
});

// Auth State Provider
final authStateProvider = AsyncNotifierProvider<AuthNotifier, void>(() {
  return AuthNotifier();
});

class AuthNotifier extends AsyncNotifier<void> {
  late final AuthRepository _repository;

  @override
  Future<void> build() async {
    _repository = ref.read(authRepositoryProvider);
    // You could check for existing token here and validate it
  }

  Future<void> login(String username, String password) async {
    state = const AsyncValue.loading();
    final result = await _repository.login(username, password);
    
    result.fold(
      (failure) => state = AsyncValue.error(failure, StackTrace.current),
      (user) {
        state = const AsyncValue.data(null);
        // Refresh authProvider to fetch user info
        ref.invalidate(authProvider);
      },
    );
  }
}

// User Provider (authProvider)
final authProvider = AsyncNotifierProvider<UserNotifier, User?>(() {
  return UserNotifier();
});

class UserNotifier extends AsyncNotifier<User?> {
  @override
  Future<User?> build() async {
    final prefs = ref.read(sharedPreferencesProvider);
    final token = prefs.getString('auth_token');
    
    if (token == null) return null;

    final repository = ref.read(authRepositoryProvider);
    final result = await repository.getUserInfo();
    
    return result.fold(
      (failure) => null,
      (user) => user,
    );
  }

  Future<void> logout() async {
    final prefs = ref.read(sharedPreferencesProvider);
    await prefs.remove('auth_token');
    state = const AsyncValue.data(null);
  }

  Future<void> updateProfile(Map<String, dynamic> data) async {
    state = const AsyncValue.loading();
    final repository = ref.read(authRepositoryProvider);
    final result = await repository.updateProfile(data);
    
    result.fold(
      (failure) => state = AsyncValue.error(failure, StackTrace.current),
      (user) => state = AsyncValue.data(user),
    );
  }

  Future<void> changePassword(String currentPassword, String newPassword, String newPasswordConfirmation) async {
    // We don't change state to loading here because we don't want to rebuild the whole app or profile screen
    // Instead we return a Future that the UI can await
    final repository = ref.read(authRepositoryProvider);
    final result = await repository.changePassword(currentPassword, newPassword, newPasswordConfirmation);
    
    result.fold(
      (failure) => throw Exception(failure),
      (_) => null,
    );
  }
}
