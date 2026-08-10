import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../widgets/base_report_widget.dart';

class ReportBookingsScreen extends StatefulWidget {
  const ReportBookingsScreen({super.key});

  @override
  State<ReportBookingsScreen> createState() => _ReportBookingsScreenState();
}

class _ReportBookingsScreenState extends State<ReportBookingsScreen> {
  final ApiClient _api = ApiClient();
  late final ReportConfig _config;

  @override
  void initState() {
    super.initState();
    _config = const ReportConfig(
      title: 'Booking Report',
      endpoint: '/report/bookings',
      dataKey: 'bookings',
      columns: [
        ReportColumn(header: 'Booking #', field: 'booking_number'),
        ReportColumn(header: 'Guest Name', field: 'guest.name'),
        ReportColumn(header: 'Check In', field: 'check_in'),
        ReportColumn(header: 'Check Out', field: 'check_out'),
        ReportColumn(header: 'Total Amount', field: 'total_amount', isCurrency: true),
        ReportColumn(header: 'Paid', field: 'paid_amount', isCurrency: true),
        ReportColumn(header: 'Due', field: 'due_amount', isCurrency: true),
        ReportColumn(header: 'Status', field: 'status'),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return BaseReportWidget(config: _config, apiClient: _api);
  }
}
