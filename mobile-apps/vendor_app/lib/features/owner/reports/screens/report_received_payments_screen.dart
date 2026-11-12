import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../widgets/base_report_widget.dart';

class ReportReceivedPaymentsScreen extends StatefulWidget {
  const ReportReceivedPaymentsScreen({super.key});

  @override
  State<ReportReceivedPaymentsScreen> createState() =>
      _ReportReceivedPaymentsScreenState();
}

class _ReportReceivedPaymentsScreenState
    extends State<ReportReceivedPaymentsScreen> {
  final ApiClient _api = ApiClient();
  late final ReportConfig _config;

  @override
  void initState() {
    super.initState();
    _config = const ReportConfig(
      title: 'Received Payments',
      endpoint: '/report/payments/received/history',
      dataKey: 'paymentLog',
      columns: [
        ReportColumn(header: 'Date', field: 'created_at'),
        ReportColumn(header: 'Amount', field: 'amount', isCurrency: true),
        ReportColumn(header: 'Booking', field: 'booking_number'),
        ReportColumn(header: 'Payment Method', field: 'method'),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return BaseReportWidget(config: _config, apiClient: _api);
  }
}
