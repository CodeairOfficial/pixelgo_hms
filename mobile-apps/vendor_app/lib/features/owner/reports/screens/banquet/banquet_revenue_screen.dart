import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../../widgets/base_report_widget.dart';

class BanquetRevenueScreen extends StatefulWidget {
  const BanquetRevenueScreen({super.key});

  @override
  State<BanquetRevenueScreen> createState() => _BanquetRevenueScreenState();
}

class _BanquetRevenueScreenState extends State<BanquetRevenueScreen> {
  final ApiClient _api = ApiClient();
  late final ReportConfig _config;

  @override
  void initState() {
    super.initState();
    _config = const ReportConfig(
      title: 'Banquet Revenue',
      endpoint: '/banquet/report/revenue',
      dataKey: 'revenue',
      columns: [
        ReportColumn(header: 'Period', field: 'period'),
        ReportColumn(header: 'Events', field: 'events_count'),
        ReportColumn(header: 'Gross', field: 'gross_revenue', isCurrency: true),
        ReportColumn(header: 'Tax', field: 'tax_amount', isCurrency: true),
        ReportColumn(header: 'Net', field: 'net_revenue', isCurrency: true),
        ReportColumn(header: 'Avg Per Event', field: 'avg_revenue_per_event', isCurrency: true),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return BaseReportWidget(config: _config, apiClient: _api);
  }
}
