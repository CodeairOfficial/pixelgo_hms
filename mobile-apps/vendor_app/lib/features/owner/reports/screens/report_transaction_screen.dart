import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../widgets/base_report_widget.dart';

class ReportTransactionScreen extends StatefulWidget {
  const ReportTransactionScreen({super.key});

  @override
  State<ReportTransactionScreen> createState() =>
      _ReportTransactionScreenState();
}

class _ReportTransactionScreenState extends State<ReportTransactionScreen> {
  final ApiClient _api = ApiClient();
  late final ReportConfig _config;

  @override
  void initState() {
    super.initState();
    _config = const ReportConfig(
      title: 'Transactions',
      endpoint: '/report/transactions',
      dataKey: 'transactions',
      columns: [
        ReportColumn(header: 'Date', field: 'created_at'),
        ReportColumn(header: 'Type', field: 'type'),
        ReportColumn(header: 'Amount', field: 'amount', isCurrency: true),
        ReportColumn(header: 'Booking', field: 'booking_number'),
        ReportColumn(header: 'Reference', field: 'reference'),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return BaseReportWidget(config: _config, apiClient: _api);
  }
}
