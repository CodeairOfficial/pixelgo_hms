import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../widgets/base_report_widget.dart';

class ReportWaivedAmountsScreen extends StatefulWidget {
  const ReportWaivedAmountsScreen({super.key});

  @override
  State<ReportWaivedAmountsScreen> createState() => _ReportWaivedAmountsScreenState();
}

class _ReportWaivedAmountsScreenState extends State<ReportWaivedAmountsScreen> {
  final ApiClient _api = ApiClient();
  late final ReportConfig _config;

  @override
  void initState() {
    super.initState();
    _config = const ReportConfig(
      title: 'Waived Amounts',
      endpoint: '/report/waived-amounts',
      dataKey: 'bookings',
      columns: [
        ReportColumn(header: 'Booking #', field: 'booking_number'),
        ReportColumn(header: 'Guest', field: 'guest.name'),
        ReportColumn(header: 'Waiver Amount', field: 'waived_off_amount', isCurrency: true),
        ReportColumn(header: 'Reason', field: 'waiver_reason'),
        ReportColumn(header: 'Waived By', field: 'waived_by_name'),
        ReportColumn(header: 'Date', field: 'waived_at'),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return BaseReportWidget(config: _config, apiClient: _api);
  }
}
