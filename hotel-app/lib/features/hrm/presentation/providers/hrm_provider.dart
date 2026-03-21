import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/features/hrm/data/datasources/hrm_remote_data_source.dart';

final hrmDataSourceProvider = Provider<HrmRemoteDataSource>((ref) {
  return HrmRemoteDataSource(client: ref.read(apiClientProvider));
});

final attendanceProvider = FutureProvider.autoDispose<Map<String, dynamic>>((ref) async {
  final ds = ref.read(hrmDataSourceProvider);
  return ds.getAttendance();
});
