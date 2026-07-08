import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../widgets/base_report_widget.dart';

class ReportLoyaltyTrackingScreen extends StatefulWidget {
  const ReportLoyaltyTrackingScreen({super.key});

  @override
  State<ReportLoyaltyTrackingScreen> createState() => _ReportLoyaltyTrackingScreenState();
}

class _ReportLoyaltyTrackingScreenState extends State<ReportLoyaltyTrackingScreen> {
  final ApiClient _api = ApiClient();
  late final ReportConfig _config;

  @override
  void initState() {
    super.initState();
    _config = const ReportConfig(
      title: 'Loyalty Tracking',
      endpoint: '/report/loyalty-tracking',
      dataKey: 'entries',
      columns: [
        ReportColumn(header: 'Guest', field: 'guest.name'),
        ReportColumn(header: 'Email', field: 'guest.email'),
        ReportColumn(header: 'Tier', field: 'tier'),
        ReportColumn(header: 'Points', field: 'points'),
        ReportColumn(header: 'Bookings', field: 'total_bookings'),
        ReportColumn(header: 'Lifetime Value', field: 'lifetime_value', isCurrency: true),
        ReportColumn(header: 'Last Visit', field: 'last_visit'),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return BaseReportWidget(config: _config, apiClient: _api);
  }
}
