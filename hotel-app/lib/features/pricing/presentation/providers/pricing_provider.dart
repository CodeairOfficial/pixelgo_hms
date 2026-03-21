import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/features/pricing/data/datasources/pricing_remote_data_source.dart';

final pricingDataSourceProvider = Provider<PricingRemoteDataSource>((ref) {
  return PricingRemoteDataSource(client: ref.read(apiClientProvider));
});

final seasonalRulesProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final ds = ref.read(pricingDataSourceProvider);
  final result = await ds.getSeasonalRules();
  return (result['rules']?['data'] ?? []) as List;
});

final demandRulesProvider = FutureProvider.autoDispose<List<dynamic>>((ref) async {
  final ds = ref.read(pricingDataSourceProvider);
  final result = await ds.getDemandRules();
  return (result['rules']?['data'] ?? []) as List;
});
