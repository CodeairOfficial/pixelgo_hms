import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../../widgets/base_report_widget.dart';

class BanquetBookingsScreen extends StatefulWidget {
  const BanquetBookingsScreen({super.key});

  @override
  State<BanquetBookingsScreen> createState() => _BanquetBookingsScreenState();
}

class _BanquetBookingsScreenState extends State<BanquetBookingsScreen> {
  final ApiClient _api = ApiClient();
  late final ReportConfig _config;

  @override
  void initState() {
    super.initState();
    _config = const ReportConfig(
      title: 'Banquet Bookings',
      endpoint: '/banquet/report/bookings',
      dataKey: 'bookings',
      columns: [
        ReportColumn(header: 'Booking #', field: 'booking_number'),
        ReportColumn(header: 'Event Date', field: 'event_date'),
        ReportColumn(header: 'Venue', field: 'venue.name'),
        ReportColumn(header: 'Package', field: 'package.name'),
        ReportColumn(header: 'Guests', field: 'guest_count'),
        ReportColumn(header: 'Total', field: 'total_amount', isCurrency: true),
        ReportColumn(header: 'Status', field: 'status'),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return BaseReportWidget(config: _config, apiClient: _api);
  }
}
