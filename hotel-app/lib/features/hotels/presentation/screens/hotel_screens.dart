import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/auth/presentation/providers/auth_provider.dart';
import 'package:hotel_app/core/utils/error_message_utils.dart';
import 'package:hotel_app/core/widgets/crud_list_screen.dart';

/// Hotel Settings - matches owner/hotel/setting.blade.php
class HotelSettingsScreen extends ConsumerStatefulWidget {
  const HotelSettingsScreen({super.key});

  @override
  ConsumerState<HotelSettingsScreen> createState() => _HotelSettingsScreenState();
}

class _HotelSettingsScreenState extends ConsumerState<HotelSettingsScreen> {
  bool _isLoading = true;
  bool _isSaving = false;
  String? _error;

  final _hotelNameCtrl = TextEditingController();
  final _phoneCtrl = TextEditingController();
  final _emailCtrl = TextEditingController();
  final _addressCtrl = TextEditingController();
  final _taxCtrl = TextEditingController();
  final _checkInTimeCtrl = TextEditingController();
  final _checkOutTimeCtrl = TextEditingController();
  bool _guestSiteEnabled = false;
  bool _landingPageEnabled = false;

  @override
  void initState() {
    super.initState();
    _loadSettings();
  }

  @override
  void dispose() {
    _hotelNameCtrl.dispose();
    _phoneCtrl.dispose();
    _emailCtrl.dispose();
    _addressCtrl.dispose();
    _taxCtrl.dispose();
    _checkInTimeCtrl.dispose();
    _checkOutTimeCtrl.dispose();
    super.dispose();
  }

  Future<void> _loadSettings() async {
    setState(() { _isLoading = true; _error = null; });
    try {
      final client = ref.read(apiClientProvider);
      final response = await client.dio.get('owner/hotel/settings');
      final data = response.data;
      if (data is Map<String, dynamic>) {
        Map<String, dynamic> s = data['data'] ?? data;
        // Unwrap if nested
        if (s.length == 1 && !s.containsKey('hotel_name')) {
          final first = s.values.first;
          if (first is Map<String, dynamic>) s = first;
        }
        _hotelNameCtrl.text = s['hotel_name']?.toString() ?? '';
        _phoneCtrl.text = s['phone']?.toString() ?? '';
        _emailCtrl.text = s['email']?.toString() ?? '';
        _addressCtrl.text = s['address']?.toString() ?? '';
        _taxCtrl.text = s['tax_percentage']?.toString() ?? '0';
        _checkInTimeCtrl.text = s['check_in_time']?.toString() ?? '14:00';
        _checkOutTimeCtrl.text = s['check_out_time']?.toString() ?? '12:00';
        _guestSiteEnabled = s['guest_site_enabled'] == 1 || s['guest_site_enabled'] == true;
        _landingPageEnabled = s['landing_page_enabled'] == 1 || s['landing_page_enabled'] == true;
      }
    } catch (e) {
      _error = ErrorMessageUtils.generate(e);
    }
    setState(() => _isLoading = false);
  }

  Future<void> _saveSettings() async {
    setState(() => _isSaving = true);
    try {
      final client = ref.read(apiClientProvider);
      await client.dio.post('owner/hotel/settings', data: {
        'hotel_name': _hotelNameCtrl.text,
        'phone': _phoneCtrl.text,
        'email': _emailCtrl.text,
        'address': _addressCtrl.text,
        'tax_percentage': double.tryParse(_taxCtrl.text) ?? 0,
        'check_in_time': _checkInTimeCtrl.text,
        'check_out_time': _checkOutTimeCtrl.text,
        'guest_site_enabled': _guestSiteEnabled ? 1 : 0,
        'landing_page_enabled': _landingPageEnabled ? 1 : 0,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Settings saved'), backgroundColor: Colors.green),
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

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(
        title: const Text('Hotel Settings'),
        actions: [
          if (!_isLoading)
            TextButton.icon(
              onPressed: _isSaving ? null : _saveSettings,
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
              ? Center(child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Icon(Icons.error_outline, size: 48.sp, color: Colors.red),
                    SizedBox(height: 12.h),
                    Text(_error!, style: TextStyle(fontSize: 14.sp, color: Colors.grey)),
                    SizedBox(height: 16.h),
                    ElevatedButton(onPressed: _loadSettings, child: const Text('Retry')),
                  ],
                ))
              : ListView(
                  padding: EdgeInsets.all(16.w),
                  children: [
                    _field('Hotel Name', _hotelNameCtrl),
                    _field('Phone', _phoneCtrl, type: TextInputType.phone),
                    _field('Email', _emailCtrl, type: TextInputType.emailAddress),
                    _field('Address', _addressCtrl, maxLines: 2),
                    _field('Tax Percentage (%)', _taxCtrl, type: const TextInputType.numberWithOptions(decimal: true)),
                    _field('Check-in Time', _checkInTimeCtrl, hint: '14:00'),
                    _field('Check-out Time', _checkOutTimeCtrl, hint: '12:00'),
                    SizedBox(height: 8.h),
                    Card(child: SwitchListTile(
                      title: Text('Guest Site', style: TextStyle(fontSize: 15.sp, fontWeight: FontWeight.w600)),
                      value: _guestSiteEnabled,
                      activeThumbColor: AppColors.primary,
                      onChanged: (v) => setState(() => _guestSiteEnabled = v),
                    )),
                    SizedBox(height: 8.h),
                    Card(child: SwitchListTile(
                      title: Text('Landing Page', style: TextStyle(fontSize: 15.sp, fontWeight: FontWeight.w600)),
                      value: _landingPageEnabled,
                      activeThumbColor: AppColors.primary,
                      onChanged: (v) => setState(() => _landingPageEnabled = v),
                    )),
                    SizedBox(height: 24.h),
                    SizedBox(
                      width: double.infinity, height: 48.h,
                      child: ElevatedButton(
                        onPressed: _isSaving ? null : _saveSettings,
                        style: ElevatedButton.styleFrom(backgroundColor: AppColors.primary, shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10.r))),
                        child: _isSaving
                            ? const CircularProgressIndicator(color: Colors.white)
                            : Text('Save Settings', style: TextStyle(fontSize: 16.sp, color: Colors.white)),
                      ),
                    ),
                  ],
                ),
    );
  }

  Widget _field(String label, TextEditingController ctrl, {TextInputType? type, int maxLines = 1, String? hint}) {
    return Padding(
      padding: EdgeInsets.only(bottom: 12.h),
      child: Card(
        child: Padding(
          padding: EdgeInsets.all(12.w),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(label, style: TextStyle(fontSize: 14.sp, fontWeight: FontWeight.w600, color: AppColors.textPrimary)),
              SizedBox(height: 6.h),
              TextFormField(
                controller: ctrl,
                keyboardType: type,
                maxLines: maxLines,
                decoration: InputDecoration(
                  border: const OutlineInputBorder(),
                  filled: true, fillColor: Colors.grey.shade50,
                  hintText: hint,
                  contentPadding: EdgeInsets.symmetric(horizontal: 12.w, vertical: 10.h),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

/// Payment Systems - matches owner/hotel/payment_systems.blade.php
class PaymentSystemsScreen extends StatelessWidget {
  const PaymentSystemsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Payment Systems',
      apiPath: 'owner/hotel/payment-systems',
      itemLabel: 'Payment System',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'type', label: 'Type'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'System Name', required: true),
        CrudField(key: 'type', label: 'Type', type: CrudFieldType.dropdown, options: [
          CrudOption(value: 'cash', label: 'Cash'),
          CrudOption(value: 'card', label: 'Card'),
          CrudOption(value: 'upi', label: 'UPI'),
          CrudOption(value: 'bank_transfer', label: 'Bank Transfer'),
          CrudOption(value: 'razorpay', label: 'Razorpay'),
          CrudOption(value: 'other', label: 'Other'),
        ]),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'),
          CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Custom Domains - matches owner/domains/index.blade.php
class CustomDomainsScreen extends StatelessWidget {
  const CustomDomainsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Custom Domains',
      apiPath: 'owner/hotel/domains',
      itemLabel: 'Domain',
      nameKey: 'domain',
      columns: [
        CrudColumn(key: 'domain', label: 'Domain'),
        CrudColumn(key: 'type', label: 'Type'),
        CrudColumn(key: 'is_verified', label: 'Verified'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'domain', label: 'Domain Name', required: true, hint: 'example.com'),
        CrudField(key: 'type', label: 'Type', type: CrudFieldType.dropdown, options: [
          CrudOption(value: 'subdomain', label: 'Subdomain'),
          CrudOption(value: 'custom', label: 'Custom Domain'),
        ]),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'),
          CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}
