import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/constants/indian_states.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import '../providers/auth_provider.dart';

/// Guest verification flow: profile -> email code -> SMS code.
///
/// The backend enforces this order (see AuthProvider): profile completion
/// first (`registration.complete`), then email, then mobile (`check.status`
/// blocks every authed call until all three are done). Each step calls the
/// real endpoint; no step is skipped or faked. Codes are sent by the
/// backend (email via mail, SMS via the configured gateway); the app never
/// invents or displays a code.
class VerificationScreen extends StatefulWidget {
  const VerificationScreen({super.key});

  @override
  State<VerificationScreen> createState() => _VerificationScreenState();
}

class _VerificationScreenState extends State<VerificationScreen> {
  final _usernameCtrl = TextEditingController();
  final _mobileCtrl = TextEditingController();
  final _addressCtrl = TextEditingController();
  final _cityCtrl = TextEditingController();
  final _stateCtrl = TextEditingController();
  final _zipCtrl = TextEditingController();
  final _codeCtrl = TextEditingController();

  List<Map<String, dynamic>> _countries = [];
  Map<String, dynamic>? _selectedCountry;
  bool _countriesLoading = true;
  // S4-26: true when the countries list failed to load — the dropdown
  // must not silently shrink to a hardcoded India-only list.
  bool _countriesError = false;
  String? _selectedState;
  bool _codeRequested = false;
  String? _localError;
  String? _notice;

  @override
  void initState() {
    super.initState();
    _loadCountries();
  }

  @override
  void dispose() {
    _usernameCtrl.dispose();
    _mobileCtrl.dispose();
    _addressCtrl.dispose();
    _cityCtrl.dispose();
    _stateCtrl.dispose();
    _zipCtrl.dispose();
    _codeCtrl.dispose();
    super.dispose();
  }

  Future<void> _loadCountries() async {
    setState(() {
      _countriesLoading = true;
      _countriesError = false;
    });
    try {
      final res = await ApiClient().getPublic('get-countries');
      final list = res is Map ? (res['countries'] as List<dynamic>? ?? []) : [];
      final countries = list.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList();
      if (!mounted) return;
      setState(() {
        _countries = countries;
        _countriesLoading = false;
        // India is only the *default selection* over the full list,
        // never the only option.
        _selectedCountry = countries.firstWhere(
          (c) => (c['code']?.toString() ?? '').toUpperCase() == 'IN',
          orElse: () => countries.isNotEmpty ? countries.first : {},
        );
      });
    } catch (_) {
      if (!mounted) return;
      setState(() {
        _countriesLoading = false;
        _countriesError = true;
        _selectedCountry = null;
      });
    }
  }

  Future<void> _requestCodeIfNeeded(VerificationStep step) async {
    if (_codeRequested || (step != VerificationStep.email && step != VerificationStep.sms)) return;
    _codeRequested = true;
    final auth = context.read<AuthProvider>();
    final ok = await auth.requestVerificationCode();
    if (!mounted) return;
    setState(() {
      _notice = ok
          ? (step == VerificationStep.email
              ? 'A 6-digit code was sent to your email.'
              : 'A 6-digit code was sent to your mobile.')
          : null;
    });
  }

  Future<void> _submitProfile() async {
    final auth = context.read<AuthProvider>();
    final country = _selectedCountry;
    if (country == null) {
      setState(() => _localError = 'Please pick your country first.');
      return;
    }
    if (_usernameCtrl.text.trim().length < 6) {
      setState(() => _localError = 'Username needs at least 6 characters (lowercase letters, digits, _).');
      return;
    }
    if (_mobileCtrl.text.trim().isEmpty) {
      setState(() => _localError = 'Please enter your mobile number.');
      return;
    }
    setState(() => _localError = null);
    final ok = await auth.completeProfile(
      countryCode: (country['code'] ?? 'IN').toString(),
      country: (country['name'] ?? 'India').toString(),
      mobileCode: (country['dial_code'] ?? '91').toString(),
      username: _usernameCtrl.text.trim().toLowerCase(),
      mobile: _mobileCtrl.text.trim(),
      address: _addressCtrl.text.trim(),
      city: _cityCtrl.text.trim(),
      state: _stateCtrl.text.trim(),
      zip: _zipCtrl.text.trim(),
    );
    if (!mounted) return;
    if (ok) {
      setState(() {
        _codeRequested = false;
        _notice = null;
      });
    }
  }

  Future<void> _submitCode(VerificationStep step) async {
    if (_codeCtrl.text.trim().isEmpty) {
      setState(() => _localError = 'Please enter the 6-digit code.');
      return;
    }
    setState(() => _localError = null);
    final auth = context.read<AuthProvider>();
    final ok = step == VerificationStep.email
        ? await auth.verifyEmail(_codeCtrl.text.trim())
        : await auth.verifyMobile(_codeCtrl.text.trim());
    if (!mounted) return;
    if (ok) {
      setState(() {
        _codeCtrl.clear();
        _codeRequested = false;
        _notice = null;
      });
      if (auth.verificationStep == VerificationStep.done) {
        context.go('/guest/dashboard');
      }
    }
  }

  Future<void> _resend(VerificationStep step) async {
    final auth = context.read<AuthProvider>();
    final ok = await auth.resendVerificationCode(step == VerificationStep.email ? 'email' : 'sms');
    if (!mounted) return;
    setState(() {
      _notice = ok ? 'A new code was sent.' : null;
    });
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthProvider>();
    final step = auth.verificationStep;

    if (step == VerificationStep.done) {
      WidgetsBinding.instance.addPostFrameCallback((_) {
        if (mounted) context.go('/guest/dashboard');
      });
      return const Scaffold(body: Center(child: CircularProgressIndicator()));
    }

    if (step == VerificationStep.email || step == VerificationStep.sms) {
      WidgetsBinding.instance.addPostFrameCallback((_) => _requestCodeIfNeeded(step));
    }

    final error = _localError ?? auth.error;
    final stepIndex = step == VerificationStep.profile ? 0 : step == VerificationStep.email ? 1 : 2;

    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        title: const Text('Verify your account'),
        automaticallyImplyLeading: false,
      ),
      body: Center(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(24),
          child: Container(
            constraints: const BoxConstraints(maxWidth: 480),
            padding: const EdgeInsets.all(24),
            decoration: BoxDecoration(
              color: MistralColors.surface,
              border: Border.all(color: MistralColors.line),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                const PixelGoWordmark(),
                const SizedBox(height: 20),
                Row(
                  children: List.generate(3, (i) {
                    final active = i <= stepIndex;
                    return Expanded(
                      child: Container(
                        margin: EdgeInsets.only(left: i == 0 ? 0 : 4, right: i == 2 ? 0 : 4),
                        height: 4,
                        decoration: BoxDecoration(
                          color: active ? MistralColors.orange : MistralColors.line,
                          borderRadius: BorderRadius.circular(2),
                        ),
                      ),
                    );
                  }),
                ),
                const SizedBox(height: 20),
                if (step == VerificationStep.profile) ...[
                  const Text('Complete your profile',
                      style: TextStyle(fontSize: 20, fontWeight: FontWeight.w600, color: MistralColors.ink)),
                  const SizedBox(height: 8),
                  const Text(
                    'Your bookings and payments need a username and a mobile number. This is a one-time step.',
                    style: TextStyle(color: MistralColors.ink2),
                  ),
                  const SizedBox(height: 20),
                  if (_countriesLoading)
                    const LinearProgressIndicator(color: MistralColors.orange)
                  else if (_countriesError)
                    Row(
                      children: [
                        const Expanded(
                          child: Text(
                            'Could not load the country list. Check your connection and try again.',
                            style: TextStyle(color: MistralColors.red),
                          ),
                        ),
                        const SizedBox(width: 8),
                        OutlinedButton(
                          onPressed: _loadCountries,
                          child: const Text('Retry'),
                        ),
                      ],
                    )
                  else
                    DropdownButtonFormField<Map<String, dynamic>>(
                      initialValue: _selectedCountry,
                      decoration: const InputDecoration(labelText: 'Country'),
                      items: _countries
                          .map((c) => DropdownMenuItem(
                                value: c,
                                child: Text('${c['name']} (+${c['dial_code']})'),
                              ))
                          .toList(),
                      onChanged: (c) => setState(() => _selectedCountry = c),
                    ),
                  const SizedBox(height: 16),
                  TextField(
                    controller: _usernameCtrl,
                    decoration: const InputDecoration(
                      labelText: 'Username',
                      hintText: 'min 6 characters, lowercase, digits or _',
                      prefixIcon: Icon(Icons.person_outline),
                    ),
                  ),
                  const SizedBox(height: 16),
                  TextField(
                    controller: _mobileCtrl,
                    keyboardType: TextInputType.phone,
                    decoration: InputDecoration(
                      labelText: 'Mobile number',
                      prefixText: '+${_selectedCountry?['dial_code'] ?? '91'} ',
                      prefixIcon: const Icon(Icons.phone_outlined),
                    ),
                  ),
                  const SizedBox(height: 16),
                  TextField(
                    controller: _cityCtrl,
                    decoration: const InputDecoration(
                      labelText: 'City (optional)',
                      prefixIcon: Icon(Icons.location_city_outlined),
                    ),
                  ),
                  const SizedBox(height: 16),
                  TextField(
                    controller: _addressCtrl,
                    decoration: const InputDecoration(
                      labelText: 'Address (optional)',
                      prefixIcon: Icon(Icons.home_outlined),
                    ),
                  ),
                  const SizedBox(height: 16),
                  Row(
                    children: [
                      Expanded(
                        child: DropdownButtonFormField<String>(
                          value: _selectedState,
                          isExpanded: true,
                          decoration: const InputDecoration(
                            labelText: 'State / UT',
                            contentPadding: EdgeInsets.symmetric(horizontal: 12, vertical: 14),
                          ),
                          hint: const Text('Select State', style: TextStyle(fontSize: 13)),
                          items: kIndianStates.map((s) {
                            return DropdownMenuItem<String>(
                              value: s.name,
                              child: Text(s.name, overflow: TextOverflow.ellipsis, style: const TextStyle(fontSize: 13)),
                            );
                          }).toList(),
                          onChanged: (val) {
                            setState(() {
                              _selectedState = val;
                              _stateCtrl.text = val ?? '';
                            });
                          },
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: TextField(
                          controller: _zipCtrl,
                          keyboardType: TextInputType.number,
                          decoration: const InputDecoration(labelText: 'PIN code (optional)'),
                        ),
                      ),
                    ],
                  ),
                ] else ...[
                  Text(
                    step == VerificationStep.email ? 'Verify your email' : 'Verify your mobile',
                    style: const TextStyle(fontSize: 20, fontWeight: FontWeight.w600, color: MistralColors.ink),
                  ),
                  const SizedBox(height: 8),
                  Text(
                    step == VerificationStep.email
                        ? 'Enter the 6-digit code sent to ${auth.user?['email'] ?? 'your email'}.'
                        : 'Enter the 6-digit code sent to your mobile by SMS.',
                    style: const TextStyle(color: MistralColors.ink2),
                  ),
                  const SizedBox(height: 20),
                  TextField(
                    controller: _codeCtrl,
                    keyboardType: TextInputType.number,
                    maxLength: 6,
                    decoration: const InputDecoration(
                      labelText: '6-digit code',
                      prefixIcon: Icon(Icons.key_outlined),
                      counterText: '',
                    ),
                  ),
                  const SizedBox(height: 8),
                  Align(
                    alignment: Alignment.centerRight,
                    child: TextButton(
                      onPressed: auth.isLoading ? null : () => _resend(step),
                      child: const Text('Resend code'),
                    ),
                  ),
                ],
                if (_notice != null) ...[
                  const SizedBox(height: 12),
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: MistralColors.mint.withValues(alpha: 0.35),
                      border: Border.all(color: MistralColors.mint),
                      borderRadius: BorderRadius.circular(6),
                    ),
                    child: Text(_notice!, style: const TextStyle(color: MistralColors.greenDeep)),
                  ),
                ],
                if (error != null) ...[
                  const SizedBox(height: 12),
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: const Color(0xFFFDECEA),
                      border: Border.all(color: MistralColors.red),
                      borderRadius: BorderRadius.circular(6),
                    ),
                    child: Text(error.replaceFirst('Exception: ', ''),
                        style: const TextStyle(color: MistralColors.redDark)),
                  ),
                ],
                const SizedBox(height: 24),
                ElevatedButton(
                  onPressed: auth.isLoading
                      ? null
                      : () {
                          if (step == VerificationStep.profile) {
                            _submitProfile();
                          } else {
                            _submitCode(step);
                          }
                        },
                  child: auth.isLoading
                      ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                      : Text(step == VerificationStep.profile ? 'SAVE AND CONTINUE' : 'VERIFY'),
                ),
                const SizedBox(height: 12),
                TextButton(
                  onPressed: () async {
                    await context.read<AuthProvider>().logout();
                    if (mounted) context.go('/discover');
                  },
                  child: const Text('Log out'),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
