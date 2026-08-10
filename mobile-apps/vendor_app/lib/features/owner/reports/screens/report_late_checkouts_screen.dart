import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../widgets/base_report_widget.dart';

class ReportLateCheckoutsScreen extends StatefulWidget {
  const ReportLateCheckoutsScreen({super.key});

  @override
  State<ReportLateCheckoutsScreen> createState() => _ReportLateCheckoutsScreenState();
}

class _ReportLateCheckoutsScreenState extends State<ReportLateCheckoutsScreen> {
  final ApiClient _api = ApiClient();
  late final ReportConfig _config;

  @override
  void initState() {
    super.initState();
    _config = const ReportConfig(
      title: 'Late Checkouts',
      endpoint: '/report/late-checkouts',
      dataKey: 'bookings',
      columns: [
        ReportColumn(header: 'Booking #', field: 'booking_number'),
        ReportColumn(header: 'Guest', field: 'guest.name'),
        ReportColumn(header: 'Room(s)', field: 'room_numbers'),
        ReportColumn(header: 'Checkout Time', field: 'checkout_time'),
        ReportColumn(header: 'Late (hours)', field: 'late_checkout_hours'),
        ReportColumn(header: 'Charge', field: 'late_checkout_charge', isCurrency: true),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return BaseReportWidget(config: _config, apiClient: _api);
  }
}
