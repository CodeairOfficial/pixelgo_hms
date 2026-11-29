import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../widgets/base_report_widget.dart';

class ReportBookingActionsScreen extends StatefulWidget {
  const ReportBookingActionsScreen({super.key});

  @override
  State<ReportBookingActionsScreen> createState() => _ReportBookingActionsScreenState();
}

class _ReportBookingActionsScreenState extends State<ReportBookingActionsScreen> {
  final ApiClient _api = ApiClient();
  late final ReportConfig _config;

  @override
  void initState() {
    super.initState();
    _config = const ReportConfig(
      title: 'Booking Actions',
      endpoint: '/report/booking-actions',
      dataKey: 'bookingLog',
      columns: [
        ReportColumn(header: 'Time', field: 'created_at'),
        ReportColumn(header: 'Booking', field: 'booking_number'),
        ReportColumn(header: 'Action', field: 'action_type'),
        ReportColumn(header: 'Action By', field: 'action_by_name'),
        ReportColumn(header: 'Notes', field: 'notes'),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return BaseReportWidget(config: _config, apiClient: _api);
  }
}
