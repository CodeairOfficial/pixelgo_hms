import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:flutter/services.dart';
import 'package:intl/intl.dart';
import 'package:shared_core/core/api/api_client.dart';

// ---------------------------------------------------------------------------
// Configuration classes
// ---------------------------------------------------------------------------

class ReportConfig {
  final String title;
  final String endpoint;
  final List<ReportColumn> columns;
  final String dataKey; // key in response JSON that holds the list, e.g. 'bookings'

  const ReportConfig({
    required this.title,
    required this.endpoint,
    required this.columns,
    this.dataKey = 'data',
  });
}

class ReportColumn {
  final String header;
  final String field; // dot-notation path like 'guest.name' or simple 'id'
  final bool isCurrency;

  const ReportColumn({
    required this.header,
    required this.field,
    this.isCurrency = false,
  });
}

// ---------------------------------------------------------------------------
// The reusable base widget
// ---------------------------------------------------------------------------

class BaseReportWidget extends StatefulWidget {
  final ReportConfig config;
  final ApiClient apiClient;

  const BaseReportWidget({
    super.key,
    required this.config,
    required this.apiClient,
  });

  @override
  State<BaseReportWidget> createState() => _BaseReportWidgetState();
}

class _BaseReportWidgetState extends State<BaseReportWidget> {
  final _fromController = TextEditingController();
  final _toController = TextEditingController();
  final _dateFormat = DateFormat('yyyy-MM-dd');

  bool _loading = false;
  String? _error;
  List<dynamic> _rows = [];

  ReportConfig get _config => widget.config;

  @override
  void initState() {
    super.initState();
    // Default to current month
    final now = DateTime.now();
    _fromController.text = _dateFormat.format(DateTime(now.year, now.month, 1));
    _toController.text = _dateFormat.format(now);
    _fetch();
  }

  @override
  void dispose() {
    _fromController.dispose();
    _toController.dispose();
    super.dispose();
  }

  // -------------------------------------------------------------------------
  // Data fetching
  // -------------------------------------------------------------------------

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _error = null;
    });

    try {
      final params = <String, String>{};
      final from = _fromController.text.trim();
      final to = _toController.text.trim();
      if (from.isNotEmpty) params['from'] = from;
      if (to.isNotEmpty) params['to'] = to;

      final qs = params.entries
          .map((e) =>
              '${Uri.encodeComponent(e.key)}=${Uri.encodeComponent(e.value)}')
          .join('&');
      final endpoint =
          '${_config.endpoint}${qs.isNotEmpty ? '?$qs' : ''}';

      final res = await widget.apiClient.get(endpoint);

      setState(() {
        final data = _extractData(res);
        _rows = data is List ? data : [];
        _loading = false;
      });
    } catch (e) {
      setState(() {
        _loading = false;
        _error = e.toString();
      });
    }
  }

  /// Try to extract the list from the API response using [dataKey] or
  /// common fallback patterns.
  List<dynamic>? _extractData(dynamic res) {
    if (res is List) return res;
    if (res is! Map) return null;

    // 1) Direct key match
    if (res[_config.dataKey] is List) return res[_config.dataKey];

    // 2) Nested envelope: { dataKey: { data: [...] } }
    final inner = res[_config.dataKey];
    if (inner is Map && inner['data'] is List) return inner['data'];

    // 3) Fallback: first list value found at the top level
    for (final v in res.values) {
      if (v is List) return v;
    }

    return null;
  }

  // -------------------------------------------------------------------------
  // Field resolution (supports dot-notation)
  // -------------------------------------------------------------------------

  dynamic _resolveField(dynamic item, String path) {
    final parts = path.split('.');
    dynamic current = item;
    for (final part in parts) {
      if (current is Map) {
        current = current[part];
      } else {
        return null;
      }
    }
    return current;
  }

  String _formatCell(dynamic value, ReportColumn col) {
    if (value == null) return '-';
    if (col.isCurrency) {
      final number = value is num ? value : num.tryParse(value.toString());
      if (number != null) {
        final formatted = NumberFormat('#,##0.00').format(number);
        return '₹u{20B9}$formatted';
      }
    }
    if (value is String && value.length > 40) {
      return '${value.substring(0, 40)}...';
    }
    return value.toString();
  }

  // -------------------------------------------------------------------------
  // Export (copy TSV to clipboard)
  // -------------------------------------------------------------------------

  Future<void> _exportToClipboard() async {
    if (_rows.isEmpty) return;

    final buf = StringBuffer();
    buf.writeln(_config.columns.map((c) => c.header).join('₹t'));
    for (final row in _rows) {
      buf.writeln(_config.columns
          .map((c) => _formatCell(_resolveField(row, c.field), c))
          .join('₹t'));
    }

    await Clipboard.setData(ClipboardData(text: buf.toString()));
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Report data copied to clipboard'),
          duration: Duration(seconds: 2),
        ),
      );
    }
  }

  // -------------------------------------------------------------------------
  // Date picker helper
  // -------------------------------------------------------------------------

  Future<void> _pickDate(TextEditingController controller) async {
    final picked = await showDatePicker(
      context: context,
      initialDate: DateTime.now(),
      firstDate: DateTime(2020),
      lastDate: DateTime.now().add(const Duration(days: 365)),
    );
    if (picked != null) {
      controller.text = _dateFormat.format(picked);
    }
  }

  // -------------------------------------------------------------------------
  // Build
  // -------------------------------------------------------------------------

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(_config.title),
        actions: [
          if (_rows.isNotEmpty)
            IconButton(
              icon: const Icon(Icons.copy),
              tooltip: 'Copy to clipboard',
              onPressed: _exportToClipboard,
            ),
        ],
      ),
      body: Column(
        children: [
          _buildDateRow(),
          const Divider(height: 1),
          Expanded(child: _buildContent()),
        ],
      ),
    );
  }

  Widget _buildDateRow() {
    return Padding(
      padding: const EdgeInsets.all(12),
      child: Row(
        children: [
          Expanded(
            child: TextField(
              controller: _fromController,
              decoration: InputDecoration(
                labelText: 'From',
                hintText: 'YYYY-MM-DD',
                border: const OutlineInputBorder(),
                isDense: true,
                suffixIcon: IconButton(
                  icon: const Icon(Icons.calendar_today, size: 18),
                  onPressed: () => _pickDate(_fromController),
                ),
              ),
            ),
          ),
          const SizedBox(width: 8),
          Expanded(
            child: TextField(
              controller: _toController,
              decoration: InputDecoration(
                labelText: 'To',
                hintText: 'YYYY-MM-DD',
                border: const OutlineInputBorder(),
                isDense: true,
                suffixIcon: IconButton(
                  icon: const Icon(Icons.calendar_today, size: 18),
                  onPressed: () => _pickDate(_toController),
                ),
              ),
            ),
          ),
          const SizedBox(width: 8),
          ElevatedButton.icon(
            onPressed: _loading ? null : _fetch,
            icon: const Icon(Icons.filter_list, size: 18),
            label: const Text('Filter'),
          ),
        ],
      ),
    );
  }

  Widget _buildContent() {
    if (_loading) {
      return const Center(child: CircularProgressIndicator());
    }

    if (_error != null) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(Icons.error_outline, size: 48, color: MistralColors.red),
              const SizedBox(height: 12),
              Text(
                _error!,
                textAlign: TextAlign.center,
                style: const TextStyle(color: MistralColors.red),
              ),
              const SizedBox(height: 16),
              ElevatedButton.icon(
                onPressed: _fetch,
                icon: const Icon(Icons.refresh),
                label: const Text('Retry'),
              ),
            ],
          ),
        ),
      );
    }

    if (_rows.isEmpty) {
      return const Center(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(Icons.inbox_outlined, size: 48, color: MistralColors.muted),
            SizedBox(height: 12),
            Text(
              'No records found for the selected date range.',
              style: TextStyle(color: MistralColors.muted, fontSize: 16),
            ),
          ],
        ),
      );
    }

    return _buildDataTable();
  }

  Widget _buildDataTable() {
    final columns = _config.columns;

    return Card(
      margin: const EdgeInsets.all(12),
      child: SingleChildScrollView(
        scrollDirection: Axis.horizontal,
        child: SizedBox(
          width: columns.length * 150.0 > MediaQuery.of(context).size.width - 24
              ? columns.length * 150.0
              : null,
          child: DataTable(
            columnSpacing: 24,
            headingRowHeight: 48,
            dataRowMinHeight: 40,
            dataRowMaxHeight: 56,
            columns: columns
                .map((c) => DataColumn(
                      label: Text(
                        c.header,
                        style: const TextStyle(
                          fontWeight: FontWeight.bold,
                          fontSize: 13,
                        ),
                      ),
                    ))
                .toList(),
            rows: _rows.map((item) {
              return DataRow(
                cells: columns.map((c) {
                  final raw = _resolveField(item, c.field);
                  return DataCell(
                    Text(
                      _formatCell(raw, c),
                      style: TextStyle(
                        fontSize: 13,
                        fontWeight: c.isCurrency ? FontWeight.w600 : null,
                      ),
                    ),
                  );
                }).toList(),
              );
            }).toList(),
          ),
        ),
      ),
    );
  }
}
