import 'dart:io';
import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_core/core/api/api_client.dart';

class HotelSettingsScreen extends StatefulWidget {
  const HotelSettingsScreen({super.key});

  @override
  State<HotelSettingsScreen> createState() => _HotelSettingsScreenState();
}

class _HotelSettingsScreenState extends State<HotelSettingsScreen> {
  final ApiClient _api = ApiClient();
  final _storage = const FlutterSecureStorage();
  bool _loading = true;
  Map<String, dynamic>? _setting;
  List<dynamic> _images = [];
  final Set<int> _keepCoverPhotoIds = {};
  final List<File> _newCoverPhotos = [];
  File? _logoFile;
  final _formKey = GlobalKey<FormState>();

  final _hotelAddressCtrl = TextEditingController();
  final _latitudeCtrl = TextEditingController();
  final _longitudeCtrl = TextEditingController();
  final _googlePlaceIdCtrl = TextEditingController();
  final _taxNameCtrl = TextEditingController();
  final _gstinCtrl = TextEditingController();
  final _taxPercentageCtrl = TextEditingController();
  // Sprint 4 India compliance fields — opt-in tier + FSSAI + liquor.
  final _fssaiCtrl = TextEditingController();
  final _liquorLicenceCtrl = TextEditingController();
  final _liquorPermitHolderCtrl = TextEditingController();
  bool _isSpecifiedPremises = false;
  final _checkinTimeCtrl = TextEditingController();
  final _checkoutTimeCtrl = TextEditingController();
  final _upcomingCheckinDaysCtrl = TextEditingController();
  final _upcomingCheckoutDaysCtrl = TextEditingController();
  final _roomExtensionTimeLimitCtrl = TextEditingController();
  final _gracePeriodCtrl = TextEditingController();
  final _lateCheckoutLimitCtrl = TextEditingController();
  final _descriptionCtrl = TextEditingController();
  final _cancellationPolicyCtrl = TextEditingController();
  final _subdomainCtrl = TextEditingController();
  final _customDomainCtrl = TextEditingController();
  bool _kycRequired = false;
  bool _landingEnabled = false;
  bool _guestSiteEnabled = false;
  bool _guestRestaurantEnabled = false;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  @override
  void dispose() {
    _hotelAddressCtrl.dispose();
    _latitudeCtrl.dispose();
    _longitudeCtrl.dispose();
    _googlePlaceIdCtrl.dispose();
    _taxNameCtrl.dispose();
    _gstinCtrl.dispose();
    _taxPercentageCtrl.dispose();
    _fssaiCtrl.dispose();
    _liquorLicenceCtrl.dispose();
    _liquorPermitHolderCtrl.dispose();
    _checkinTimeCtrl.dispose();
    _checkoutTimeCtrl.dispose();
    _upcomingCheckinDaysCtrl.dispose();
    _upcomingCheckoutDaysCtrl.dispose();
    _roomExtensionTimeLimitCtrl.dispose();
    _gracePeriodCtrl.dispose();
    _lateCheckoutLimitCtrl.dispose();
    _descriptionCtrl.dispose();
    _cancellationPolicyCtrl.dispose();
    _subdomainCtrl.dispose();
    _customDomainCtrl.dispose();
    super.dispose();
  }

  Future<void> _fetch() async {
    try {
      final data = await _api.get('/hotel/setting');
      final setting = data['setting'] ?? {};
      final generalSetting = data['generalSetting'] ?? {};
      final images = data['images'] ?? [];
      String? subdomain;
      String? customDomain;
      final activeHotelId = await _storage.read(key: 'active_hotel_id');
      if (activeHotelId != null && activeHotelId.isNotEmpty) {
        try {
          final hotelData = await _api.get('/hotels/$activeHotelId/edit');
          final website = hotelData['hotel']?['vendor_website'];
          if (website is Map) {
            subdomain = website['subdomain']?.toString();
            customDomain = website['custom_domain']?.toString();
          }
        } catch (_) {}
      }
      setState(() {
        _setting = setting;
        _images = images is List ? images : [];
        _keepCoverPhotoIds
          ..clear()
          ..addAll(_images.map((e) => e is Map ? e['id'] : null).whereType<int>());
        _newCoverPhotos.clear();
        _logoFile = null;
        _hotelAddressCtrl.text = setting['hotel_address']?.toString() ?? '';
        _latitudeCtrl.text = setting['latitude']?.toString() ?? '';
        _longitudeCtrl.text = setting['longitude']?.toString() ?? '';
        _googlePlaceIdCtrl.text = setting['google_place_id']?.toString() ?? '';
        _taxNameCtrl.text = setting['tax_name']?.toString() ?? '';
        _gstinCtrl.text = setting['gstin']?.toString() ?? '';
        _taxPercentageCtrl.text = setting['tax_percentage']?.toString() ?? '';
        // Sprint 4 — India compliance hydration (graceful when columns
        // haven't been migrated yet → strings stay empty, switch stays false).
        _fssaiCtrl.text = setting['fssai_licence_number']?.toString() ?? '';
        _liquorLicenceCtrl.text = setting['liquor_licence_number']?.toString() ?? '';
        _liquorPermitHolderCtrl.text = setting['liquor_permit_holder']?.toString() ?? '';
        _isSpecifiedPremises = setting['is_specified_premises'] == 1 ||
            setting['is_specified_premises'] == true;
        _checkinTimeCtrl.text = setting['checkin_time']?.toString() ?? '';
        _checkoutTimeCtrl.text = setting['checkout_time']?.toString() ?? '';
        _upcomingCheckinDaysCtrl.text = setting['upcoming_checkin_days']?.toString() ?? '';
        _upcomingCheckoutDaysCtrl.text = setting['upcoming_checkout_days']?.toString() ?? '';
        _roomExtensionTimeLimitCtrl.text = setting['room_extension_time_limit']?.toString() ?? '';
        _gracePeriodCtrl.text = generalSetting['default_grace_period_minutes']?.toString() ?? '';
        _lateCheckoutLimitCtrl.text = generalSetting['late_checkout_hourly_limit']?.toString() ?? '';
        _descriptionCtrl.text = setting['description']?.toString() ?? '';
        _cancellationPolicyCtrl.text = setting['cancellation_policy']?.toString() ?? '';
        _kycRequired = setting['kyc_required_for_booking'] == 1;
        _landingEnabled = setting['landing_page_enabled'] == 1;
        _guestSiteEnabled = setting['guest_site_enabled'] == 1;
        _guestRestaurantEnabled = setting['guest_restaurant_enabled'] == 1;
        _subdomainCtrl.text = subdomain ?? '';
        _customDomainCtrl.text = customDomain ?? '';
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _save() async {
    if (_setting == null) return;
    if (!_formKey.currentState!.validate()) return;
    try {
      final payload = <String, dynamic>{
        'hotel_address': _hotelAddressCtrl.text.trim(),
        'latitude': double.tryParse(_latitudeCtrl.text.trim()),
        'longitude': double.tryParse(_longitudeCtrl.text.trim()),
        'google_place_id': _googlePlaceIdCtrl.text.trim().isEmpty ? null : _googlePlaceIdCtrl.text.trim(),
        'tax_name': _taxNameCtrl.text.trim(),
        'gstin': _gstinCtrl.text.trim(),
        'tax_percentage': double.tryParse(_taxPercentageCtrl.text.trim()) ?? 0,
        // Sprint 4 India compliance — empty strings → null so partial saves
        // don't overwrite previously-set values with empties accidentally.
        if (_fssaiCtrl.text.trim().isNotEmpty)
          'fssai_licence_number': _fssaiCtrl.text.trim(),
        if (_liquorLicenceCtrl.text.trim().isNotEmpty)
          'liquor_licence_number': _liquorLicenceCtrl.text.trim(),
        if (_liquorPermitHolderCtrl.text.trim().isNotEmpty)
          'liquor_permit_holder': _liquorPermitHolderCtrl.text.trim(),
        'is_specified_premises': _isSpecifiedPremises,
        'checkin_time': _checkinTimeCtrl.text.trim(),
        'checkout_time': _checkoutTimeCtrl.text.trim(),
        'upcoming_checkin_days': int.tryParse(_upcomingCheckinDaysCtrl.text.trim()) ?? 1,
        'upcoming_checkout_days': int.tryParse(_upcomingCheckoutDaysCtrl.text.trim()) ?? 1,
        'room_extension_time_limit': int.tryParse(_roomExtensionTimeLimitCtrl.text.trim()) ?? 1,
        'description': _descriptionCtrl.text.trim(),
        'cancellation_policy': _cancellationPolicyCtrl.text.trim(),
        if (_kycRequired) 'kyc_required_for_booking': '1',
        if (_landingEnabled) 'landing_page_enabled': '1',
        if (_guestSiteEnabled) 'guest_site_enabled': '1',
        if (_guestRestaurantEnabled) 'guest_restaurant_enabled': '1',
        'default_grace_period_minutes': int.tryParse(_gracePeriodCtrl.text.trim()) ?? 30,
        'late_checkout_hourly_limit': int.tryParse(_lateCheckoutLimitCtrl.text.trim()) ?? 4,
        'subdomain': _subdomainCtrl.text.trim().isEmpty ? null : _subdomainCtrl.text.trim(),
        'custom_domain': _customDomainCtrl.text.trim().isEmpty ? null : _customDomainCtrl.text.trim(),
      };

      final hasFiles = _logoFile != null || _newCoverPhotos.isNotEmpty;
      if (hasFiles) {
        final fields = payload.map((k, v) => MapEntry(k, v?.toString() ?? ''));
        final fileFields = <String, List<File>>{};
        if (_logoFile != null) fileFields['image'] = [_logoFile!];
        if (_newCoverPhotos.isNotEmpty) fileFields['cover_photos[]'] = _newCoverPhotos;
        await _api.multipartPostMany(
          '/hotel/setting/update/${_setting!['id']}',
          fields: fields,
          arrayFields: {'old': _keepCoverPhotoIds.map((e) => e.toString()).toList()},
          fileFields: fileFields,
        );
      } else {
        payload['old'] = _keepCoverPhotoIds.toList();
        await _api.post('/hotel/setting/update/${_setting!['id']}', payload);
      }

      await _fetch();
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Settings saved')));
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Hotel Settings')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _setting == null
              ? const Center(child: Text('No settings found'))
              : Form(
                  key: _formKey,
                  child: SingleChildScrollView(
                    padding: const EdgeInsets.all(16),
                    child: Column(
                      children: [
                        TextFormField(controller: _hotelAddressCtrl, decoration: const InputDecoration(labelText: 'Hotel Address'), validator: (v)=> (v==null||v.isEmpty)?'Required':null),
                        Row(
                          children: [
                            Expanded(child: TextFormField(controller: _latitudeCtrl, decoration: const InputDecoration(labelText: 'Latitude'), keyboardType: TextInputType.number)),
                            const SizedBox(width: 12),
                            Expanded(child: TextFormField(controller: _longitudeCtrl, decoration: const InputDecoration(labelText: 'Longitude'), keyboardType: TextInputType.number)),
                          ],
                        ),
                        TextFormField(controller: _googlePlaceIdCtrl, decoration: const InputDecoration(labelText: 'Google Place ID')),
                        Row(
                          children: [
                            Expanded(child: TextFormField(controller: _taxNameCtrl, decoration: const InputDecoration(labelText: 'Tax Name'), validator: (v)=> (v==null||v.isEmpty)?'Required':null)),
                            const SizedBox(width: 12),
                            Expanded(child: TextFormField(controller: _gstinCtrl, decoration: const InputDecoration(labelText: 'GSTIN'))),
                          ],
                        ),
                        Row(
                          children: [
                            Expanded(child: TextFormField(controller: _taxPercentageCtrl, decoration: const InputDecoration(labelText: 'Tax %'), keyboardType: TextInputType.number, validator: (v)=> (v==null||v.isEmpty)?'Required':null)),
                            const SizedBox(width: 12),
                            Expanded(child: TextFormField(controller: _roomExtensionTimeLimitCtrl, decoration: const InputDecoration(labelText: 'Room Extension Time Limit (hrs)'), keyboardType: TextInputType.number, validator: (v)=> (v==null||v.isEmpty)?'Required':null)),
                          ],
                        ),
                        // Sprint 4 — India compliance section. Vendors set
                        // their FSSAI + state liquor licence here so every
                        // F&B / bar bill prints them; is_specified_premises
                        // determines whether GST tier mode applies 12/18 vs
                        // the flat tax_percentage above.
                        const SizedBox(height: 16),
                        const Align(
                          alignment: Alignment.centerLeft,
                          child: Text('India Compliance',
                              style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                        ),
                        const SizedBox(height: 8),
                        SwitchListTile(
                          contentPadding: EdgeInsets.zero,
                          value: _isSpecifiedPremises,
                          onChanged: (v) => setState(() => _isSpecifiedPremises = v),
                          title: const Text('Specified premises (GST tier eligible)'),
                          subtitle: const Text(
                            'Check if any unit\'s prior-FY accommodation value '
                            'exceeded ₹7,500/night. F&B inside = 18% w/ITC; else 5% w/o ITC.',
                            style: TextStyle(fontSize: 11),
                          ),
                        ),
                        TextFormField(
                          controller: _fssaiCtrl,
                          decoration: const InputDecoration(
                            labelText: 'FSSAI Licence Number',
                            helperText: 'Printed on every F&B bill',
                          ),
                        ),
                        Row(
                          children: [
                            Expanded(child: TextFormField(
                              controller: _liquorLicenceCtrl,
                              decoration: const InputDecoration(
                                labelText: 'Liquor Licence Number',
                                helperText: 'State-issued; printed on bar bills',
                              ),
                            )),
                            const SizedBox(width: 12),
                            Expanded(child: TextFormField(
                              controller: _liquorPermitHolderCtrl,
                              decoration: const InputDecoration(labelText: 'Permit Holder Name'),
                            )),
                          ],
                        ),
                        const SizedBox(height: 16),
                        Row(
                          children: [
                            Expanded(child: TextFormField(controller: _checkinTimeCtrl, decoration: const InputDecoration(labelText: 'Check-in Time (HH:mm)'), validator: (v)=> (v==null||v.isEmpty)?'Required':null)),
                            const SizedBox(width: 12),
                            Expanded(child: TextFormField(controller: _checkoutTimeCtrl, decoration: const InputDecoration(labelText: 'Check-out Time (HH:mm)'), validator: (v)=> (v==null||v.isEmpty)?'Required':null)),
                          ],
                        ),
                        Row(
                          children: [
                            Expanded(child: TextFormField(controller: _upcomingCheckinDaysCtrl, decoration: const InputDecoration(labelText: 'Upcoming Check-in Days'), keyboardType: TextInputType.number, validator: (v)=> (v==null||v.isEmpty)?'Required':null)),
                            const SizedBox(width: 12),
                            Expanded(child: TextFormField(controller: _upcomingCheckoutDaysCtrl, decoration: const InputDecoration(labelText: 'Upcoming Check-out Days'), keyboardType: TextInputType.number, validator: (v)=> (v==null||v.isEmpty)?'Required':null)),
                          ],
                        ),
                        Row(
                          children: [
                            Expanded(child: TextFormField(controller: _gracePeriodCtrl, decoration: const InputDecoration(labelText: 'Default Grace Period (min)'), keyboardType: TextInputType.number)),
                            const SizedBox(width: 12),
                            Expanded(child: TextFormField(controller: _lateCheckoutLimitCtrl, decoration: const InputDecoration(labelText: 'Late Checkout Hourly Limit'), keyboardType: TextInputType.number)),
                          ],
                        ),
                        TextFormField(controller: _descriptionCtrl, decoration: const InputDecoration(labelText: 'Description'), maxLines: 3, validator: (v)=> (v==null||v.isEmpty)?'Required':null),
                        TextFormField(controller: _cancellationPolicyCtrl, decoration: const InputDecoration(labelText: 'Cancellation Policy'), maxLines: 3, validator: (v)=> (v==null||v.isEmpty)?'Required':null),
                        SwitchListTile(value: _kycRequired, onChanged: (v)=> setState(()=> _kycRequired=v), title: const Text('KYC required for booking')),
                        SwitchListTile(value: _landingEnabled, onChanged: (v)=> setState(()=> _landingEnabled=v), title: const Text('Landing page enabled')),
                        SwitchListTile(value: _guestSiteEnabled, onChanged: (v)=> setState(()=> _guestSiteEnabled=v), title: const Text('Guest site enabled')),
                        SwitchListTile(value: _guestRestaurantEnabled, onChanged: (v)=> setState(()=> _guestRestaurantEnabled=v), title: const Text('Guest restaurant enabled')),
                        const SizedBox(height: 8),
                        TextFormField(controller: _subdomainCtrl, decoration: const InputDecoration(labelText: 'Subdomain')),
                        TextFormField(controller: _customDomainCtrl, decoration: const InputDecoration(labelText: 'Custom Domain')),
                        const SizedBox(height: 16),
                        Align(alignment: Alignment.centerLeft, child: Text('Logo', style: Theme.of(context).textTheme.titleMedium)),
                        OutlinedButton.icon(
                          icon: const Icon(Icons.image),
                          label: Text(_logoFile == null ? 'Pick Logo (optional)' : 'Logo Selected'),
                          onPressed: () async {
                            final picked = await FilePicker.platform.pickFiles(type: FileType.image);
                            if (picked == null || picked.files.isEmpty) return;
                            final path = picked.files.single.path;
                            if (path == null) return;
                            setState(() => _logoFile = File(path));
                          },
                        ),
                        const SizedBox(height: 8),
                        Row(
                          children: [
                            Text('Cover Photos', style: Theme.of(context).textTheme.titleMedium),
                            const SizedBox(width: 8),
                            Text(
                              '(${_keepCoverPhotoIds.length} kept + ${_newCoverPhotos.length} new)',
                              style: const TextStyle(fontSize: 12, color: MistralColors.muted),
                            ),
                          ],
                        ),
                        const SizedBox(height: 6),
                        if (_images.isNotEmpty || _newCoverPhotos.isNotEmpty)
                          SizedBox(
                            height: 120,
                            child: ListView(
                              scrollDirection: Axis.horizontal,
                              children: [
                                ..._images.map((img) {
                                  final id = img is Map ? img['id'] : null;
                                  final src = img is Map ? img['src']?.toString() : null;
                                  final keep = id != null && _keepCoverPhotoIds.contains(id);
                                  return Padding(
                                    padding: const EdgeInsets.only(right: 8),
                                    child: Stack(
                                      children: [
                                        Container(
                                          width: 140,
                                          height: 110,
                                          decoration: BoxDecoration(
                                            color: MistralColors.muted.withValues(alpha: 0.15),
                                            borderRadius: BorderRadius.circular(8),
                                            border: Border.all(
                                              color: keep ? MistralColors.green : MistralColors.red,
                                              width: 2,
                                            ),
                                            image: src != null && src.startsWith('http')
                                                ? DecorationImage(image: NetworkImage(src), fit: BoxFit.cover)
                                                : null,
                                          ),
                                          child: src != null && src.startsWith('http')
                                              ? null
                                              : const Center(child: Icon(Icons.image, color: MistralColors.muted)),
                                        ),
                                        Positioned(
                                          top: 4,
                                          right: 4,
                                          child: GestureDetector(
                                            onTap: id == null
                                                ? null
                                                : () => setState(() {
                                                      if (keep) {
                                                        _keepCoverPhotoIds.remove(id);
                                                      } else {
                                                        _keepCoverPhotoIds.add(id);
                                                      }
                                                    }),
                                            child: CircleAvatar(
                                              radius: 12,
                                              backgroundColor: keep ? MistralColors.red : MistralColors.green,
                                              child: Icon(
                                                keep ? Icons.close : Icons.refresh,
                                                size: 14,
                                                color: Colors.white,
                                              ),
                                            ),
                                          ),
                                        ),
                                      ],
                                    ),
                                  );
                                }),
                                ..._newCoverPhotos.asMap().entries.map((entry) {
                                  final i = entry.key;
                                  final file = entry.value;
                                  return Padding(
                                    padding: const EdgeInsets.only(right: 8),
                                    child: Stack(
                                      children: [
                                        Container(
                                          width: 140,
                                          height: 110,
                                          decoration: BoxDecoration(
                                            borderRadius: BorderRadius.circular(8),
                                            border: Border.all(color: MistralColors.blue, width: 2),
                                            image: DecorationImage(image: FileImage(file), fit: BoxFit.cover),
                                          ),
                                        ),
                                        const Positioned(
                                          bottom: 4,
                                          left: 4,
                                          child: Chip(
                                            label: Text('NEW', style: TextStyle(color: MistralColors.ink, fontSize: 9)),
                                            backgroundColor: MistralColors.blue,
                                            padding: EdgeInsets.zero,
                                            materialTapTargetSize: MaterialTapTargetSize.shrinkWrap,
                                          ),
                                        ),
                                        Positioned(
                                          top: 4,
                                          right: 4,
                                          child: GestureDetector(
                                            onTap: () => setState(() => _newCoverPhotos.removeAt(i)),
                                            child: const CircleAvatar(
                                              radius: 12,
                                              backgroundColor: MistralColors.red,
                                              child: Icon(Icons.close, size: 14, color: Colors.white),
                                            ),
                                          ),
                                        ),
                                      ],
                                    ),
                                  );
                                }),
                              ],
                            ),
                          ),
                        const SizedBox(height: 6),
                        OutlinedButton.icon(
                          icon: const Icon(Icons.photo_library),
                          label: Text(_newCoverPhotos.isEmpty ? 'Add Cover Photos' : 'Add More (${_newCoverPhotos.length} pending)'),
                          onPressed: () async {
                            final picked = await FilePicker.platform.pickFiles(type: FileType.image, allowMultiple: true);
                            if (picked == null) return;
                            final paths = picked.files.map((f) => f.path).whereType<String>().toList();
                            if (paths.isEmpty) return;
                            setState(() => _newCoverPhotos.addAll(paths.map((p) => File(p))));
                          },
                        ),
                        const SizedBox(height: 16),
                        Row(
                          children: [
                            ElevatedButton.icon(onPressed: _save, icon: const Icon(Icons.save), label: const Text('Save Settings')),
                            const SizedBox(width: 12),
                            OutlinedButton.icon(onPressed: _fetch, icon: const Icon(Icons.refresh), label: const Text('Reload')),
                          ],
                        )
                      ],
                    ),
                  ),
                ),
    );
  }
}
