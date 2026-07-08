import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../../widgets/base_report_widget.dart';

class BarTopItemsScreen extends StatefulWidget {
  const BarTopItemsScreen({super.key});

  @override
  State<BarTopItemsScreen> createState() => _BarTopItemsScreenState();
}

class _BarTopItemsScreenState extends State<BarTopItemsScreen> {
  final ApiClient _api = ApiClient();
  late final ReportConfig _config;

  @override
  void initState() {
    super.initState();
    _config = const ReportConfig(
      title: 'Bar Top Items',
      endpoint: '/bar/report/top-items',
      dataKey: 'items',
      columns: [
        ReportColumn(header: 'Rank', field: 'rank'),
        ReportColumn(header: 'Item', field: 'name'),
        ReportColumn(header: 'Category', field: 'category'),
        ReportColumn(header: 'Qty Sold', field: 'qty_sold'),
        ReportColumn(header: 'Revenue', field: 'revenue', isCurrency: true),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return BaseReportWidget(config: _config, apiClient: _api);
  }
}
