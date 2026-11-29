import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class OwnerGstr3bScreen extends StatefulWidget {
  const OwnerGstr3bScreen({Key? key}) : super(key: key);

  @override
  State<OwnerGstr3bScreen> createState() => _OwnerGstr3bScreenState();
}

class _OwnerGstr3bScreenState extends State<OwnerGstr3bScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  DateTime? _from;
  DateTime? _to;
  List<dynamic> _rows = [];
  Map<String, dynamic> _totals = {};
  Map<String, dynamic>? _summary;
  String? _periodFrom;
  String? _periodTo;
  List<String> _notes = [];

  final TextEditingController _fromCtrl = TextEditingController();
  final TextEditingController _toCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _from = DateTime.now().subtract(const Duration(days: 30));
    _to = DateTime.now();
    _fromCtrl.text = _fmtDate(_from!);
    _toCtrl.text = _fmtDate(_to!);
    _fetch();
  }

  @override
  void dispose() {
    _fromCtrl.dispose();
    _toCtrl.dispose();
    super.dispose();
  }

  String _fmtDate(DateTime d) =>
      '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

  Future<void> _pickDate(bool isFrom) async {
    final initial = isFrom ? (_from ?? DateTime.now()) : (_to ?? DateTime.now());
    final picked = await showDatePicker(
      context: context,
      initialDate: initial,
      firstDate: DateTime(2020),
      lastDate: DateTime.now().add(const Duration(days: 365)),
      helpText: isFrom ? 'Select From Date' : 'Select To Date',
    );
    if (picked != null) {
      setState(() {
        if (isFrom) {
          _from = picked;
          _fromCtrl.text = _fmtDate(picked);
        } else {
          _to = picked;
          _toCtrl.text = _fmtDate(picked);
        }
      });
    }
  }

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final params = <String, String>{};
      if (_from != null) params['from'] = _fmtDate(_from!);
      if (_to != null) params['to'] = _fmtDate(_to!);
      final qs = params.entries
          .map((e) =>
              '${Uri.encodeComponent(e.key)}=${Uri.encodeComponent(e.value)}')
          .join('&');
      final res =
          await _api.get('/gst/report/gstr3b${qs.isNotEmpty ? '?$qs' : ''}');
      if (!mounted) return;
      setState(() {
        _rows = (res['rows'] as List?)?.cast<dynamic>() ?? [];
        _totals =
            (res['totals'] as Map<String, dynamic>?)?.cast<String, dynamic>() ??
                {};
        _summary = (res['summary'] as Map<String, dynamic>?)?.cast<String, dynamic>();
        _periodFrom = res['period']?['from']?.toString();
        _periodTo = res['period']?['to']?.toString();
        _notes = (res['notes'] as List?)?.cast<String>() ?? [];
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString();
        _loading = false;
      });
    }
  }

  // ---------- display helpers ----------

  String _fmt(dynamic v) {
    if (v == null) return '--';
    if (v is double || v is num) return v.toStringAsFixed(2);
    return v.toString();
  }

  String _summaryLabel(String key) {
    const labels = {
      'outward_taxable_supplies': 'Outward Taxable Supplies',
      'outward_supplies_total': 'Outward Supplies Total',
      'integrated_tax': 'Integrated Tax (IGST)',
      'central_tax': 'Central Tax (CGST)',
      'state_tax': 'State Tax (SGST)',
      'cess': 'Cess',
      'itc_available': 'ITC Available',
      'tax_payable': 'Tax Payable',
    };
    return labels[key] ?? key.replaceAll('_', ' ');
  }

  Widget _buildPeriodBadge() {
    final from = _periodFrom ?? (_from != null ? _fmtDate(_from!) : '--');
    final to = _periodTo ?? (_to != null ? _fmtDate(_to!) : '--');
    return Card(
      margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
      color: Theme.of(context).colorScheme.primaryContainer,
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
        child: Row(
          children: [
            const Icon(Icons.date_range),
            const SizedBox(width: 8),
            Text('Period: $from  --  $to',
                style: Theme.of(context).textTheme.titleSmall),
          ],
        ),
      ),
    );
  }

  Widget _buildDatePickers() {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
      child: Row(
        children: [
          Expanded(
            child: TextField(
              controller: _fromCtrl,
              readOnly: true,
              decoration: const InputDecoration(
                labelText: 'From',
                isDense: true,
                border: OutlineInputBorder(),
                suffixIcon: Icon(Icons.calendar_today, size: 18),
              ),
              onTap: () => _pickDate(true),
            ),
          ),
          const SizedBox(width: 8),
          Expanded(
            child: TextField(
              controller: _toCtrl,
              readOnly: true,
              decoration: const InputDecoration(
                labelText: 'To',
                isDense: true,
                border: OutlineInputBorder(),
                suffixIcon: Icon(Icons.calendar_today, size: 18),
              ),
              onTap: () => _pickDate(false),
            ),
          ),
          const SizedBox(width: 8),
          ElevatedButton(
            onPressed: _fetch,
            child: const Text('Filter'),
          ),
        ],
      ),
    );
  }

  Widget _buildRowCard(dynamic r) {
    return Card(
      margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
      child: Padding(
        padding: const EdgeInsets.all(12),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Text(r['period']?.toString() ?? '',
                    style: Theme.of(context).textTheme.titleSmall),
                const Spacer(),
                Chip(
                  label: Text('${r['invoice_count'] ?? 0} invoices',
                      style: const TextStyle(fontSize: 11)),
                  visualDensity: VisualDensity.compact,
                ),
              ],
            ),
            const Divider(height: 16),
            Row(
              children: [
                const Icon(Icons.hotel, size: 14),
                const SizedBox(width: 4),
                const Text('Accommodation  ',
                    style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600)),
                Expanded(
                  child: Text(
                    'Taxable: ${_fmt(r['accommodation_taxable'])}  '
                    'Tax: ${_fmt(r['accommodation_tax'])}  '
                    'Gross: ${_fmt(r['accommodation_gross'])}',
                    style: const TextStyle(fontSize: 11),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 4),
            Row(
              children: [
                const Icon(Icons.restaurant, size: 14),
                const SizedBox(width: 4),
                const Text('F&B           ',
                    style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600)),
                Expanded(
                  child: Text(
                    'Taxable: ${_fmt(r['fnb_taxable'])}  '
                    'Tax: ${_fmt(r['fnb_tax'])}  '
                    'Gross: ${_fmt(r['fnb_gross'])}',
                    style: const TextStyle(fontSize: 11),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
              ],
            ),
            const Divider(height: 16),
            Wrap(
              spacing: 12,
              runSpacing: 4,
              children: [
                _labelValue('Taxable Total', _fmt(r['taxable_total'])),
                _labelValue('Tax Total', _fmt(r['tax_total'])),
                _labelValue('Gross Total', _fmt(r['gross_total'])),
              ],
            ),
            const SizedBox(height: 4),
            Wrap(
              spacing: 12,
              runSpacing: 4,
              children: [
                _labelValue('CGST', _fmt(r['cgst'])),
                _labelValue('SGST', _fmt(r['sgst'])),
                _labelValue('IGST', _fmt(r['igst'])),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _labelValue(String label, String value) {
    return Text.rich(TextSpan(children: [
      TextSpan(
          text: '$label: ',
          style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w600)),
      TextSpan(text: value, style: const TextStyle(fontSize: 11)),
    ]));
  }

  Widget _buildSummaryCard() {
    if (_summary == null || _summary!.isEmpty) return const SizedBox.shrink();
    return Card(
      margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
      color: Theme.of(context).colorScheme.tertiaryContainer,
      child: Padding(
        padding: const EdgeInsets.all(14),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('GSTR-3B Summary',
                style: Theme.of(context)
                    .textTheme
                    .titleSmall
                    ?.copyWith(fontWeight: FontWeight.bold)),
            const Divider(height: 16),
            for (final entry in _summary!.entries)
              Padding(
                padding: const EdgeInsets.symmetric(vertical: 3),
                child: Row(
                  children: [
                    Expanded(
                      child: Text(_summaryLabel(entry.key),
                          style: const TextStyle(fontSize: 13)),
                    ),
                    Text(_fmt(entry.value),
                        style: const TextStyle(
                            fontSize: 13, fontWeight: FontWeight.w600)),
                  ],
                ),
              ),
          ],
        ),
      ),
    );
  }

  Widget _buildTotalsCard() {
    if (_totals.isEmpty) return const SizedBox.shrink();
    return Card(
      margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
      color: Theme.of(context).colorScheme.secondaryContainer,
      child: Padding(
        padding: const EdgeInsets.all(14),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('Totals',
                style: Theme.of(context)
                    .textTheme
                    .titleSmall
                    ?.copyWith(fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            Wrap(spacing: 16, runSpacing: 6, children: [
              _labelValue('Invoices', '${_totals['invoice_count'] ?? 0}'),
              _labelValue('Accom. Taxable',
                  _fmt(_totals['accommodation_taxable'])),
              _labelValue('Accom. Tax', _fmt(_totals['accommodation_tax'])),
              _labelValue('Accom. Gross',
                  _fmt(_totals['accommodation_gross'])),
              _labelValue('F&B Taxable', _fmt(_totals['fnb_taxable'])),
              _labelValue('F&B Tax', _fmt(_totals['fnb_tax'])),
              _labelValue('F&B Gross', _fmt(_totals['fnb_gross'])),
              _labelValue('Taxable Total', _fmt(_totals['taxable_total'])),
              _labelValue('Tax Total', _fmt(_totals['tax_total'])),
              _labelValue('Gross Total', _fmt(_totals['gross_total'])),
              _labelValue('CGST', _fmt(_totals['cgst'])),
              _labelValue('SGST', _fmt(_totals['sgst'])),
              _labelValue('IGST', _fmt(_totals['igst'])),
            ]),
          ],
        ),
      ),
    );
  }

  Widget _buildNotes() {
    if (_notes.isEmpty) return const SizedBox.shrink();
    return Padding(
      padding: const EdgeInsets.fromLTRB(16, 0, 16, 24),
      child: Card(
        color: Theme.of(context).colorScheme.surfaceContainerHighest,
        child: Padding(
          padding: const EdgeInsets.all(12),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text('Notes',
                  style: Theme.of(context).textTheme.labelMedium
                      ?.copyWith(fontWeight: FontWeight.bold)),
              const SizedBox(height: 4),
              for (final n in _notes)
                Padding(
                  padding: const EdgeInsets.only(top: 2),
                  child: Text('$n',
                      style: const TextStyle(fontSize: 11)),
                ),
            ],
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('GSTR-3B (Summary) Report')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(
                  child: Padding(
                    padding: const EdgeInsets.all(24),
                    child: Column(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        const Icon(Icons.error_outline,
                            size: 48, color: MistralColors.red),
                        const SizedBox(height: 12),
                        Text(_error!, textAlign: TextAlign.center),
                        const SizedBox(height: 16),
                        ElevatedButton(
                            onPressed: _fetch,
                            child: const Text('Retry')),
                      ],
                    ),
                  ),
                )
              : RefreshIndicator(
                  onRefresh: _fetch,
                  child: ListView(
                    children: [
                      const SizedBox(height: 4),
                      _buildDatePickers(),
                      const SizedBox(height: 8),
                      _buildPeriodBadge(),
                      if (_rows.isEmpty)
                        const Padding(
                          padding: EdgeInsets.all(32),
                          child: Center(
                              child: Text('No data available for this period.')),
                        )
                      else ...[
                        _buildSummaryCard(),
                        for (final r in _rows) _buildRowCard(r),
                        _buildTotalsCard(),
                        _buildNotes(),
                      ],
                    ],
                  ),
                ),
    );
  }
}
