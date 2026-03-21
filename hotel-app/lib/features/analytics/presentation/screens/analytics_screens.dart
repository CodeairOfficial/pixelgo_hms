import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/core/utils/error_message_utils.dart';
import 'package:hotel_app/core/widgets/crud_list_screen.dart';

// ─── Analytics ─── (matches owner/analytics/*.blade.php)

class FinancialReportsScreen extends StatelessWidget {
  const FinancialReportsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Financial Reports', apiPath: 'owner/analytics/financial', itemLabel: 'Report',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'metric',
      columns: [
        CrudColumn(key: 'metric', label: 'Metric'),
        CrudColumn(key: 'value', label: 'Value'),
        CrudColumn(key: 'period', label: 'Period'),
        CrudColumn(key: 'change', label: 'Change %'),
      ],
      formFields: [],
    );
  }
}

class GuestAnalyticsScreen extends StatelessWidget {
  const GuestAnalyticsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Guest Analytics', apiPath: 'owner/analytics/guests', itemLabel: 'Metric',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'metric',
      columns: [
        CrudColumn(key: 'metric', label: 'Metric'),
        CrudColumn(key: 'value', label: 'Value'),
        CrudColumn(key: 'period', label: 'Period'),
      ],
      formFields: [],
    );
  }
}

// ─── Integrations ─── (matches owner/integrations/*.blade.php)

class IntegrationMapsScreen extends ConsumerStatefulWidget {
  const IntegrationMapsScreen({super.key});
  @override
  ConsumerState<IntegrationMapsScreen> createState() => _IntegrationMapsScreenState();
}

class _IntegrationMapsScreenState extends _IntegrationSettingsState<IntegrationMapsScreen> {}

class IntegrationWeatherScreen extends ConsumerStatefulWidget {
  const IntegrationWeatherScreen({super.key});
  @override
  ConsumerState<IntegrationWeatherScreen> createState() => _IntegrationWeatherScreenState();
}

class _IntegrationWeatherScreenState extends _IntegrationSettingsState<IntegrationWeatherScreen> {}

class IntegrationWhatsAppScreen extends ConsumerStatefulWidget {
  const IntegrationWhatsAppScreen({super.key});
  @override
  ConsumerState<IntegrationWhatsAppScreen> createState() => _IntegrationWhatsAppScreenState();
}

class _IntegrationWhatsAppScreenState extends _IntegrationSettingsState<IntegrationWhatsAppScreen> {}

abstract class _IntegrationSettingsState<T extends ConsumerStatefulWidget> extends ConsumerState<T> {
  bool _isLoading = true;
  bool _isSaving = false;
  String? _error;
  final _formData = <String, TextEditingController>{};

  String get _title {
    if (widget is IntegrationMapsScreen) return 'Google Maps';
    if (widget is IntegrationWeatherScreen) return 'Weather';
    return 'WhatsApp';
  }

  String get _apiPath {
    if (widget is IntegrationMapsScreen) return 'owner/integrations/maps';
    if (widget is IntegrationWeatherScreen) return 'owner/integrations/weather';
    return 'owner/integrations/whatsapp';
  }

  List<String> get _fields {
    if (widget is IntegrationMapsScreen) return ['api_key', 'latitude', 'longitude'];
    if (widget is IntegrationWeatherScreen) return ['api_key', 'city', 'units'];
    return ['api_key', 'phone_number_id', 'business_account_id', 'default_message'];
  }

  @override
  void initState() {
    super.initState();
    for (var f in _fields) {
      _formData[f] = TextEditingController();
    }
    _load();
  }

  @override
  void dispose() {
    for (var c in _formData.values) c.dispose();
    super.dispose();
  }

  Future<void> _load() async {
    setState(() { _isLoading = true; _error = null; });
    try {
      final client = ref.read(apiClientProvider);
      final response = await client.dio.get(_apiPath);
      final data = response.data;
      if (data is Map<String, dynamic>) {
        Map<String, dynamic> s = data['data'] ?? data;
        if (s.length == 1 && !_fields.any((f) => s.containsKey(f))) {
          final first = s.values.first;
          if (first is Map<String, dynamic>) {
            s = first;
          }
        }
        for (var f in _fields) {
          _formData[f]?.text = s[f]?.toString() ?? '';
        }
      }
    } catch (e) {
      _error = ErrorMessageUtils.generate(e);
    }
    setState(() => _isLoading = false);
  }

  Future<void> _save() async {
    setState(() => _isSaving = true);
    try {
      final client = ref.read(apiClientProvider);
      final data = <String, dynamic>{};
      for (var f in _fields) {
        data[f] = _formData[f]?.text ?? '';
      }
      await client.dio.post(_apiPath, data: data);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Saved successfully'), backgroundColor: Colors.green),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: ${ErrorMessageUtils.generate(e)}'), backgroundColor: Colors.red),
        );
      }
    }
    if (mounted) setState(() => _isSaving = false);
  }

  String _formatLabel(String key) => key.split('_').map((w) => w[0].toUpperCase() + w.substring(1)).join(' ');

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: Text(_title),
        actions: [
          if (!_isLoading)
            TextButton.icon(
              onPressed: _isSaving ? null : _save,
              icon: _isSaving
                  ? SizedBox(width: 16.w, height: 16.w, child: const CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                  : const Icon(Icons.save, color: Colors.white),
              label: Text(_isSaving ? 'Saving...' : 'Save', style: const TextStyle(color: Colors.white)),
            ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(child: Column(mainAxisAlignment: MainAxisAlignment.center, children: [
                  Icon(Icons.error_outline, size: 48.sp, color: Colors.red),
                  SizedBox(height: 12.h),
                  Text(_error!, style: TextStyle(fontSize: 14.sp, color: Colors.grey)),
                  SizedBox(height: 16.h),
                  ElevatedButton(onPressed: _load, child: const Text('Retry')),
                ]))
              : ListView(
                  padding: EdgeInsets.all(16.w),
                  children: [
                    ..._fields.map((f) => Padding(
                      padding: EdgeInsets.only(bottom: 16.h),
                      child: Card(child: Padding(
                        padding: EdgeInsets.all(12.w),
                        child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                          Text(_formatLabel(f), style: TextStyle(fontSize: 14.sp, fontWeight: FontWeight.w600)),
                          SizedBox(height: 6.h),
                          TextFormField(
                            controller: _formData[f],
                            maxLines: f.contains('message') ? 3 : 1,
                            decoration: InputDecoration(
                              border: const OutlineInputBorder(),
                              filled: true, fillColor: Colors.grey.shade50,
                            ),
                          ),
                        ]),
                      )),
                    )),
                    SizedBox(height: 16.h),
                    SizedBox(width: double.infinity, height: 48.h,
                      child: ElevatedButton(
                        onPressed: _isSaving ? null : _save,
                        style: ElevatedButton.styleFrom(backgroundColor: AppColors.primary),
                        child: Text('Save', style: TextStyle(fontSize: 16.sp, color: Colors.white)),
                      ),
                    ),
                  ],
                ),
    );
  }
}

class IntegrationReviewsScreen extends StatelessWidget {
  const IntegrationReviewsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Reviews', apiPath: 'owner/integrations/reviews', itemLabel: 'Review',
      canAdd: false, canDelete: false, canEdit: false,
      columns: [
        CrudColumn(key: 'source', label: 'Source'),
        CrudColumn(key: 'rating', label: 'Rating'),
        CrudColumn(key: 'review', label: 'Review'),
        CrudColumn(key: 'date', label: 'Date'),
      ],
      nameKey: 'source', formFields: [],
    );
  }
}
