import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../../widgets/base_report_widget.dart';

class BarInventoryConsumptionScreen extends StatefulWidget {
  const BarInventoryConsumptionScreen({super.key});

  @override
  State<BarInventoryConsumptionScreen> createState() => _BarInventoryConsumptionScreenState();
}

class _BarInventoryConsumptionScreenState extends State<BarInventoryConsumptionScreen> {
  final ApiClient _api = ApiClient();
  late final ReportConfig _config;

  @override
  void initState() {
    super.initState();
    _config = const ReportConfig(
      title: 'Bar Inventory Consumption',
      endpoint: '/bar/report/inventory-consumption',
      dataKey: 'consumption',
      columns: [
        ReportColumn(header: 'Item', field: 'name'),
        ReportColumn(header: 'Opening Stock', field: 'opening_stock'),
        ReportColumn(header: 'Purchased', field: 'purchased'),
        ReportColumn(header: 'Consumed', field: 'consumed'),
        ReportColumn(header: 'Closing Stock', field: 'closing_stock'),
        ReportColumn(header: 'Wastage', field: 'wastage'),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return BaseReportWidget(config: _config, apiClient: _api);
  }
}
