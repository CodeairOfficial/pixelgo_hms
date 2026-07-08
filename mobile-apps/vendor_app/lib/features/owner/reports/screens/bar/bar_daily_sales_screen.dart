import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../../widgets/base_report_widget.dart';

class BarDailySalesScreen extends StatefulWidget {
  const BarDailySalesScreen({super.key});

  @override
  State<BarDailySalesScreen> createState() => _BarDailySalesScreenState();
}

class _BarDailySalesScreenState extends State<BarDailySalesScreen> {
  final ApiClient _api = ApiClient();
  late final ReportConfig _config;

  @override
  void initState() {
    super.initState();
    _config = const ReportConfig(
      title: 'Bar Daily Sales',
      endpoint: '/bar/report/daily-sales',
      dataKey: 'sales',
      columns: [
        ReportColumn(header: 'Date', field: 'date'),
        ReportColumn(header: 'Orders', field: 'order_count'),
        ReportColumn(header: 'Items Sold', field: 'items_sold'),
        ReportColumn(header: 'Gross', field: 'gross_amount', isCurrency: true),
        ReportColumn(header: 'Tax', field: 'tax_amount', isCurrency: true),
        ReportColumn(header: 'Net', field: 'net_amount', isCurrency: true),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return BaseReportWidget(config: _config, apiClient: _api);
  }
}
