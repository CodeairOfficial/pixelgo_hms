import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

/// Screen the vendor uses to provision a Razorpay Route linked sub-merchant
/// account. The platform admin's Razorpay keys are the sole entry point for
/// all charges; this screen only registers the vendor's account as a transfer
/// destination so the vendor share of each booking is auto-split into it.
class RazorpayKycScreen extends StatefulWidget {
  const RazorpayKycScreen({super.key});

  @override
  State<RazorpayKycScreen> createState() => _RazorpayKycScreenState();
}

class _RazorpayKycScreenState extends State<RazorpayKycScreen> {
  final ApiClient _api = ApiClient();
  final _formKey = GlobalKey<FormState>();

  bool _loading = true;
  bool _submitting = false;
  String? _loadError;

  String? _razorpayAccountId;
  String _kycStatus = 'pending';
  bool _platformConfigured = true;

  String _businessType = 'individual';
  final _panCtrl = TextEditingController();
  final _gstCtrl = TextEditingController();
  final _bankAccCtrl = TextEditingController();
  final _bankIfscCtrl = TextEditingController();
  // Group 10 (K7/FA-380): the backend now requires a real registered
  // address (Razorpay rejected the old 'Street'/'City' placeholders)
  // and the bank account holder name, which is the beneficiary name
  // the bank account is registered under.
  final _holderNameCtrl = TextEditingController();
  String _bankAccountType = 'savings';
  final _streetCtrl = TextEditingController();
  final _cityCtrl = TextEditingController();
  final _stateCtrl = TextEditingController();
  final _postalCtrl = TextEditingController();

  static const _businessTypes = [
    'individual',
    'partnership',
    'proprietorship',
    'public_limited',
    'private_limited',
    'trust',
    'society',
    'llp',
  ];

  @override
  void initState() {
    super.initState();
    _fetchStatus();
  }

  @override
  void dispose() {
    _panCtrl.dispose();
    _gstCtrl.dispose();
    _bankAccCtrl.dispose();
    _bankIfscCtrl.dispose();
    _holderNameCtrl.dispose();
    _streetCtrl.dispose();
    _cityCtrl.dispose();
    _stateCtrl.dispose();
    _postalCtrl.dispose();
    super.dispose();
  }

  Future<void> _fetchStatus() async {
    setState(() {
      _loading = true;
      _loadError = null;
    });
    try {
      final res = await _api.get('/payment-gateways/kyc');
      if (!mounted) return;
      final kyc = res is Map && res['kyc'] is Map
          ? Map<String, dynamic>.from(res['kyc'])
          : <String, dynamic>{};
      setState(() {
        _razorpayAccountId = kyc['razorpay_account_id']?.toString();
        _kycStatus = (kyc['kyc_status']?.toString().isNotEmpty == true)
            ? kyc['kyc_status'].toString()
            : 'pending';
        _businessType = (kyc['business_type']?.toString().isNotEmpty == true)
            ? kyc['business_type'].toString()
            : 'individual';
        _panCtrl.text = kyc['pan_number']?.toString() ?? '';
        _gstCtrl.text = kyc['gst_number']?.toString() ?? '';
        _bankAccCtrl.text = kyc['bank_account_number']?.toString() ?? '';
        _bankIfscCtrl.text = kyc['bank_ifsc']?.toString() ?? '';
        // Group 10 (K7): pre-fill the saved registered address so a
        // re-submit (to complete a missing stakeholder / bank account)
        // does not make the vendor re-type it.
        final address = kyc['address'];
        if (address is Map) {
          _streetCtrl.text = address['address']?.toString() ?? '';
          _cityCtrl.text = address['city']?.toString() ?? '';
          _stateCtrl.text = address['state']?.toString() ?? '';
          _postalCtrl.text = address['zip']?.toString() ?? '';
        }
        _platformConfigured = res is Map
            ? (res['platform_razorpay_configured'] == true)
            : true;
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loadError = e.toString();
        _loading = false;
      });
    }
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    setState(() => _submitting = true);
    try {
      final res = await _api.post('/payment-gateways/kyc', {
        'business_type': _businessType,
        'pan_number': _panCtrl.text.trim(),
        'gst_number': _gstCtrl.text.trim(),
        'bank_account_number': _bankAccCtrl.text.trim(),
        'bank_ifsc': _bankIfscCtrl.text.trim(),
        'bank_account_holder_name': _holderNameCtrl.text.trim(),
        'bank_account_type': _bankAccountType,
        'street1': _streetCtrl.text.trim(),
        'city': _cityCtrl.text.trim(),
        'state': _stateCtrl.text.trim(),
        'postal_code': _postalCtrl.text.trim(),
      });
      if (!mounted) return;
      final kyc = res is Map && res['kyc'] is Map
          ? Map<String, dynamic>.from(res['kyc'])
          : <String, dynamic>{};
      final warnings = (kyc['warnings'] is List)
          ? List<String>.from(kyc['warnings'] as List)
          : <String>[];
      setState(() {
        _razorpayAccountId = kyc['razorpay_account_id']?.toString();
        _kycStatus = kyc['kyc_status']?.toString() ?? _kycStatus;
        _submitting = false;
      });
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(warnings.isNotEmpty
              ? warnings.first
              : _razorpayAccountId != null
                  ? 'Razorpay account linked. Awaiting verification.'
                  : 'KYC details saved.'),
          backgroundColor: warnings.isNotEmpty ? MistralColors.orange : MistralColors.green,
        ),
      );
    } catch (e) {
      if (!mounted) return;
      setState(() => _submitting = false);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Submission failed: $e')),
      );
    }
  }

  Color _statusColor(String status) {
    switch (status.toLowerCase()) {
      case 'verified':
      case 'activated':
      case 'live':
        return MistralColors.green;
      case 'rejected':
      case 'failed':
        return MistralColors.red;
      case 'pending':
      case 'under_review':
        return MistralColors.orange;
      default:
        return MistralColors.muted;
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Center(child: CircularProgressIndicator());

    final isLinked = (_razorpayAccountId ?? '').isNotEmpty;
    final isNarrow = MediaQuery.of(context).size.width < 480;

    return Scaffold(
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: SingleChildScrollView(
          child: Form(
            key: _formKey,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    const Expanded(
                      child: Text(
                        'Razorpay Payouts (KYC)',
                        style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                        overflow: TextOverflow.ellipsis,
                      ),
                    ),
                    IconButton(
                      icon: const Icon(Icons.refresh),
                      onPressed: _fetchStatus,
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                Text(
                  'All bookings are paid through the platform\'s Razorpay account. '
                  'Linking your business below lets Razorpay auto-split your share '
                  'into your bank account after every payment, minus the platform commission.',
                  style: TextStyle(color: MistralColors.ink2, fontSize: 13),
                ),
                if (!_platformConfigured) ...[
                  const SizedBox(height: 12),
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: MistralColors.red.withValues(alpha: 0.08),
                      borderRadius: BorderRadius.circular(8),
                    ),
                    child: const Row(
                      children: [
                        Icon(Icons.error_outline, color: MistralColors.red),
                        SizedBox(width: 8),
                        Expanded(
                          child: Text(
                            'Platform Razorpay is not configured yet. Contact the platform admin.',
                            style: TextStyle(fontSize: 13),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
                const SizedBox(height: 16),
                Card(
                  child: Padding(
                    padding: const EdgeInsets.all(16),
                    child: Row(
                      children: [
                        CircleAvatar(
                          backgroundColor: _statusColor(_kycStatus).withValues(alpha: 0.15),
                          child: Icon(
                            isLinked ? Icons.verified_user : Icons.lock_open,
                            color: _statusColor(_kycStatus),
                          ),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                isLinked ? 'Linked account' : 'Not linked',
                                style: const TextStyle(fontWeight: FontWeight.bold),
                              ),
                              if (isLinked) ...[
                                const SizedBox(height: 4),
                                Text(_razorpayAccountId!,
                                    style: TextStyle(color: MistralColors.ink2, fontSize: 12)),
                                const SizedBox(height: 4),
                                Text(
                                  'Status: ${_kycStatus.toUpperCase()}',
                                  style: TextStyle(
                                    color: _statusColor(_kycStatus),
                                    fontWeight: FontWeight.w600,
                                    fontSize: 12,
                                  ),
                                ),
                              ] else
                                Text(
                                  'Submit the form below to create your linked account.',
                                  style: TextStyle(color: MistralColors.ink2, fontSize: 12),
                                ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
                const SizedBox(height: 16),
                DropdownButtonFormField<String>(
                  initialValue: _businessType,
                  decoration: const InputDecoration(
                    labelText: 'Business type *',
                    border: OutlineInputBorder(),
                  ),
                  items: _businessTypes
                      .map((t) => DropdownMenuItem(
                            value: t,
                            child: Text(t.replaceAll('_', ' ').toUpperCase()),
                          ))
                      .toList(),
                  onChanged: isLinked ? null : (v) => setState(() => _businessType = v ?? 'individual'),
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _panCtrl,
                  decoration: const InputDecoration(
                    labelText: 'PAN number *',
                    border: OutlineInputBorder(),
                    helperText: 'e.g. ABCDE1234F',
                  ),
                  textCapitalization: TextCapitalization.characters,
                  validator: (v) => (v == null || v.trim().length < 10)
                      ? 'PAN is required'
                      : null,
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _gstCtrl,
                  decoration: const InputDecoration(
                    labelText: 'GST number (optional)',
                    border: OutlineInputBorder(),
                  ),
                  textCapitalization: TextCapitalization.characters,
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _bankAccCtrl,
                  decoration: const InputDecoration(
                    labelText: 'Bank account number *',
                    border: OutlineInputBorder(),
                  ),
                  keyboardType: TextInputType.number,
                  validator: (v) => (v == null || v.trim().length < 6)
                      ? 'Bank account is required'
                      : null,
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _bankIfscCtrl,
                  decoration: const InputDecoration(
                    labelText: 'Bank IFSC *',
                    border: OutlineInputBorder(),
                    helperText: 'e.g. HDFC0001234',
                  ),
                  textCapitalization: TextCapitalization.characters,
                  validator: (v) => (v == null || v.trim().length < 8)
                      ? 'IFSC is required'
                      : null,
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _holderNameCtrl,
                  decoration: const InputDecoration(
                    labelText: 'Bank account holder name *',
                    border: OutlineInputBorder(),
                    helperText: 'Name as on the bank account',
                  ),
                  textCapitalization: TextCapitalization.words,
                  validator: (v) => (v == null || v.trim().isEmpty)
                      ? 'Account holder name is required'
                      : null,
                ),
                const SizedBox(height: 12),
                DropdownButtonFormField<String>(
                  initialValue: _bankAccountType,
                  decoration: const InputDecoration(
                    labelText: 'Bank account type *',
                    border: OutlineInputBorder(),
                  ),
                  items: const [
                    DropdownMenuItem(value: 'savings', child: Text('Savings')),
                    DropdownMenuItem(value: 'current', child: Text('Current')),
                  ],
                  onChanged:
                      isLinked ? null : (v) => setState(() => _bankAccountType = v ?? 'savings'),
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _streetCtrl,
                  decoration: const InputDecoration(
                    labelText: 'Registered street address *',
                    border: OutlineInputBorder(),
                    helperText: 'Razorpay rejects placeholder addresses',
                  ),
                  validator: (v) => (v == null || v.trim().isEmpty)
                      ? 'Street address is required'
                      : null,
                ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: TextFormField(
                        controller: _cityCtrl,
                        decoration: const InputDecoration(
                          labelText: 'City *',
                          border: OutlineInputBorder(),
                        ),
                        validator: (v) => (v == null || v.trim().isEmpty)
                            ? 'City is required'
                            : null,
                      ),
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: TextFormField(
                        controller: _stateCtrl,
                        decoration: const InputDecoration(
                          labelText: 'State *',
                          border: OutlineInputBorder(),
                        ),
                        validator: (v) => (v == null || v.trim().isEmpty)
                            ? 'State is required'
                            : null,
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                TextFormField(
                  controller: _postalCtrl,
                  decoration: const InputDecoration(
                    labelText: 'PIN code *',
                    border: OutlineInputBorder(),
                    helperText: '6-digit PIN code',
                  ),
                  keyboardType: TextInputType.number,
                  validator: (v) => (v == null || !RegExp(r'^[0-9]{6}$').hasMatch(v.trim()))
                      ? 'Enter a 6-digit PIN code'
                      : null,
                ),
                const SizedBox(height: 20),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton.icon(
                    style: ElevatedButton.styleFrom(
                      backgroundColor: MistralColors.steel950,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                    ),
                    icon: _submitting
                        ? const SizedBox(
                            height: 18,
                            width: 18,
                            child: CircularProgressIndicator(
                              strokeWidth: 2,
                              valueColor: AlwaysStoppedAnimation<Color>(Colors.white),
                            ),
                          )
                        : Icon(isLinked ? Icons.save : Icons.verified_user),
                    label: Text(
                      _submitting
                          ? 'Submitting…'
                          : isLinked
                              ? 'Update local KYC details'
                              : 'Submit for verification',
                    ),
                    onPressed: _submitting ? null : _submit,
                  ),
                ),
                if (_loadError != null) ...[
                  const SizedBox(height: 12),
                  Text('Failed to load: $_loadError',
                      style: const TextStyle(color: MistralColors.red, fontSize: 12)),
                ],
                const SizedBox(height: 24),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
