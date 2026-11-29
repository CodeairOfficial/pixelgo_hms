import 'package:flutter/material.dart';
import 'package:google_sign_in/google_sign_in.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import '../providers/auth_provider.dart';
import 'package:go_router/go_router.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _usernameCtrl = TextEditingController();
  final _passwordCtrl = TextEditingController();
  UserRole _selectedRole = UserRole.owner;

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthProvider>();

    return Scaffold(
      backgroundColor: Colors.white,
      body: SafeArea(
        child: Center(
          child: SingleChildScrollView(
            padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 20),
            child: Container(
              constraints: const BoxConstraints(maxWidth: 400),
              padding: const EdgeInsets.all(24),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(16),
                border: Border.all(color: const Color(0xFFE5E7EB)),
                boxShadow: [
                  BoxShadow(
                    color: Colors.black.withValues(alpha: 0.04),
                    blurRadius: 12,
                    offset: const Offset(0, 4),
                  ),
                ],
              ),
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  const Icon(Icons.hotel, size: 64, color: Color(0xFFFF8204)),
                  const SizedBox(height: 16),
                  const Text(
                    'PixelGo HMS',
                    style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: Color(0xFF111827)),
                    textAlign: TextAlign.center,
                  ),
                  const SizedBox(height: 6),
                  const Text(
                    'Vendor & Staff Portal',
                    textAlign: TextAlign.center,
                    style: TextStyle(color: MistralColors.muted, fontSize: 13),
                  ),
                  const SizedBox(height: 20),
                  SegmentedButton<UserRole>(
                    segments: const [
                      ButtonSegment(value: UserRole.owner, label: Text('Vendor')),
                      ButtonSegment(value: UserRole.staff, label: Text('Staff')),
                    ],
                    selected: {_selectedRole},
                    onSelectionChanged: (Set<UserRole> newSelection) {
                      setState(() {
                        _selectedRole = newSelection.first;
                      });
                    },
                  ),
                  const SizedBox(height: 24),
                  if (auth.error != null)
                    Container(
                      padding: const EdgeInsets.all(12),
                      margin: const EdgeInsets.only(bottom: 16),
                      decoration: BoxDecoration(
                        color: const Color(0xFFFDECEA),
                        borderRadius: BorderRadius.circular(8),
                        border: Border.all(color: MistralColors.red),
                      ),
                      child: Text(auth.error!.replaceFirst('Exception: ', ''), style: const TextStyle(color: MistralColors.red)),
                    ),
                  TextField(
                    controller: _usernameCtrl,
                    keyboardType: _selectedRole == UserRole.owner
                        ? TextInputType.emailAddress
                        : TextInputType.text,
                    decoration: InputDecoration(
                      labelText: _selectedRole == UserRole.owner
                          ? AppStrings.t(context, 'auth.email')
                          : AppStrings.t(context, 'auth.email_or_username'),
                      helperText: _selectedRole == UserRole.owner
                          ? 'Vendors log in with registered email'
                          : null,
                      border: const OutlineInputBorder(),
                      prefixIcon: const Icon(Icons.person),
                    ),
                  ),
                  const SizedBox(height: 16),
                  TextField(
                    controller: _passwordCtrl,
                    obscureText: true,
                    decoration: InputDecoration(
                      labelText: AppStrings.t(context, 'auth.password'),
                      border: const OutlineInputBorder(),
                      prefixIcon: const Icon(Icons.lock),
                    ),
                  ),
                  const SizedBox(height: 24),
                  ElevatedButton(
                    style: ElevatedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(vertical: 16),
                      backgroundColor: const Color(0xFF111827),
                      foregroundColor: Colors.white,
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    ),
                    onPressed: auth.isLoading
                        ? null
                        : () async {
                            final success = await context.read<AuthProvider>().login(
                                  _usernameCtrl.text.trim(),
                                  _passwordCtrl.text,
                                  _selectedRole,
                                );
                            if (success && mounted) {
                              if (_selectedRole == UserRole.owner) {
                                context.go('/shift-selection');
                              } else if (_selectedRole == UserRole.staff) {
                                context.go('/staff/dashboard');
                              }
                            }
                          },
                    child: auth.isLoading
                        ? const SizedBox(
                            width: 20, height: 20,
                            child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                        : FittedBox(
                            fit: BoxFit.scaleDown,
                            child: Text(AppStrings.t(context, 'auth.login').toUpperCase(),
                                style: const TextStyle(fontSize: 15, fontWeight: FontWeight.bold)),
                          ),
                  ),
                  if (_selectedRole == UserRole.owner) ...[
                    const SizedBox(height: 12),
                    OutlinedButton.icon(
                      onPressed: auth.isLoading
                          ? null
                          : () async {
                              try {
                                final googleSignIn = GoogleSignIn(
                                  serverClientId: '1002286704211-lbuun3ktfpg16j7puv6ndc78pdlp3fcm.apps.googleusercontent.com',
                                  scopes: ['email', 'profile'],
                                );
                                final account = await googleSignIn.signIn();
                                if (account == null) return;
                                final authn = await account.authentication;
                                final idToken = authn.idToken;
                                if (idToken == null || idToken.isEmpty) {
                                  if (mounted) {
                                    ScaffoldMessenger.of(context).showSnackBar(
                                      const SnackBar(content: Text('Google sign-in did not return a token. Please try again.')),
                                    );
                                  }
                                  return;
                                }
                                final success = await context
                                    .read<AuthProvider>()
                                    .socialLogin('google', idToken, role: UserRole.owner);
                                if (success && mounted) {
                                  context.go('/shift-selection');
                                } else if (mounted) {
                                  ScaffoldMessenger.of(context).showSnackBar(
                                    SnackBar(content: Text((auth.error ?? 'Google sign-in failed').replaceFirst('Exception: ', ''))),
                                  );
                                }
                              } catch (e) {
                                if (mounted) {
                                  final msg = e.toString().contains('ApiException: 10')
                                      ? 'Google Sign-In configuration error (ApiException: 10). Please ensure SHA-1 certificate fingerprint is registered in Firebase Console.'
                                      : 'Google sign-in failed: ${e.toString().replaceFirst('Exception: ', '')}';
                                  ScaffoldMessenger.of(context).showSnackBar(
                                    SnackBar(content: Text(msg)),
                                  );
                                }
                              }
                            },
                      icon: const Icon(Icons.g_mobiledata, size: 28),
                      label: const FittedBox(
                        fit: BoxFit.scaleDown,
                        child: Text('Continue with Google'),
                      ),
                      style: OutlinedButton.styleFrom(
                        padding: const EdgeInsets.symmetric(vertical: 12),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                      ),
                    ),
                  ],
                  const SizedBox(height: 16),
                  _VendorLanguagePickerStrip(),
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }
}

class _VendorLanguagePickerStrip extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    final provider = LocaleProvider.of(context);
    if (provider == null) return const SizedBox.shrink();
    final current = provider.locale.languageCode;
    return Wrap(
      alignment: WrapAlignment.center,
      spacing: 6,
      runSpacing: 4,
      children: [
        for (final loc in AppStrings.supportedLocales)
          ChoiceChip(
            label: Text(
              _label(loc.languageCode),
              style: TextStyle(
                fontSize: 11,
                color: current == loc.languageCode ? Colors.white : const Color(0xFF374151),
                fontWeight: current == loc.languageCode ? FontWeight.bold : FontWeight.normal,
              ),
            ),
            selected: current == loc.languageCode,
            selectedColor: const Color(0xFF111827),
            backgroundColor: const Color(0xFFF3F4F6),
            onSelected: (_) => provider.setLocale(loc),
          ),
      ],
    );
  }

  String _label(String code) {
    switch (code) {
      case 'hi':
        return 'हिन्दी';
      case 'ta':
        return 'தமிழ்';
      case 'en':
      default:
        return 'English';
    }
  }
}
