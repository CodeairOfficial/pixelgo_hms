import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:hotel_app/core/network/api_client.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';

class GenericRepository {
  final ApiClient _apiClient;
  final String resourcePath;

  GenericRepository(this._apiClient, String path) 
      : resourcePath = path.startsWith('owner/') ? path : 'owner/$path';

  Future<List<dynamic>> getAll() async {
    final response = await _apiClient.dio.get(resourcePath);
    // Handle different response structures:
    // 1. Direct list: [{}, {}]
    // 2. GenericController: { "status": "success", "data": [{}, {}] }
    // 3. responseSuccess: { "remark": "x", "status": "success", "data": { "key": { "data": [...] } } }
    // 4. Paginated: { "data": [...], "meta": ... }
    
    final data = response.data;
    if (data is List) {
      return data;
    } else if (data is Map<String, dynamic>) {
      if (data.containsKey('data')) {
        final inner = data['data'];
        if (inner is List) {
          return inner;
        } else if (inner is Map<String, dynamic>) {
          // responseSuccess format: data contains named keys
          // Look for a List or a paginated object with a 'data' key
          for (var v in inner.values) {
            if (v is List) {
              return v;
            } else if (v is Map<String, dynamic> && v.containsKey('data') && v['data'] is List) {
              return v['data'] as List;
            }
          }
        }
      }
    }
    return [];
  }

  Future<dynamic> create(Map<String, dynamic> data) async {
    return await _apiClient.dio.post(resourcePath, data: data);
  }

  Future<dynamic> update(String id, Map<String, dynamic> data) async {
    return await _apiClient.dio.post('$resourcePath/$id/update', data: data); // Some APIs use POST for update
  }

  Future<void> delete(String id) async {
    await _apiClient.dio.delete('$resourcePath/$id');
  }
}

// Provider Family
final genericRepositoryProvider = Provider.family<GenericRepository, String>((ref, resourcePath) {
  final apiClient = ref.watch(apiClientProvider);
  return GenericRepository(apiClient, resourcePath);
});

final genericListProvider = FutureProvider.family<List<dynamic>, String>((ref, resourcePath) async {
  final repository = ref.watch(genericRepositoryProvider(resourcePath));
  return await repository.getAll();
});
