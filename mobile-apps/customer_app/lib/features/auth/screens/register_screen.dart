import 'package:flutter/material.dart';
import 'package:google_sign_in/google_sign_in.dart';
import 'package:shared_core/core/config/app_config.dart';
import 'package:provider/provider.dart';
import 'package:go_router/go_router.dart';
import 'package:url_launcher/url_launcher.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import '../providers/auth_provider.dart';

/// Guest registration. Password rules mirror the backend validator
/// (`Password::min(6)->mixedCase()->numbers()->symbols()` when the
/// `secure_password` setting is on, which it is): the old screen only
/// checked length, so valid-looking passwords failed server-side with a
/// confusing error.
class RegisterScreen extends StatefulWidget {
  const RegisterScreen({super.key});

  @override
  State<RegisterScreen> createState() => _RegisterScreenState();
}

class _RegisterScreenState extends State<RegisterScreen> {
  final _formKey = GlobalKey<FormState>();
  final _firstNameController = TextEditingController();
  final _lastNameController = TextEditingController();
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();
  bool _obscure = true;

  @override
  void dispose() {
    _firstNameController.dispose();
    _lastNameController.dispose();
    _emailController.dispose();
    _passwordController.dispose();
    super.dispose();
  }

  String? _validatePassword(String? value) {
    final v = value ?? '';
    if (v.length < 6) return AppStrings.t(context, 'auth.password_too_short');
    if (!RegExp(r'[A-Z]').hasMatch(v)) return 'Add at least one capital letter.';
    if (!RegExp(r'[a-z]').hasMatch(v)) return 'Add at least one small letter.';
    if (!RegExp(r'[0-9]').hasMatch(v)) return 'Add at least one number.';
    if (!RegExp(r'[^A-Za-z0-9]').hasMatch(v)) return 'Add at least one symbol (e.g. @ or #).';
    return null;
  }

  void _handleRegister() async {
    if (_formKey.currentState?.validate() ?? false) {
      final auth = context.read<AuthProvider>();

      try {
        await auth.registerGuest(
          _firstNameController.text.trim(),
          _lastNameController.text.trim(),
          _emailController.text.trim(),
          _passwordController.text,
        );

        if (mounted && auth.isAuthenticated) {
          context.go('/guest/dashboard');
        }
      } catch (e) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text((auth.error ?? 'Registration failed').replaceFirst('Exception: ', ''))),
          );
        }
      }
    }
  }

  Future<void> _launchVendorRegistration() async {
    final url = Uri.parse('${AppConfig.baseDomain}/register-your-hotel');
    if (!await launchUrl(url)) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Could not open vendor registration page')),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthProvider>();

    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        title: FittedBox(
          fit: BoxFit.scaleDown,
          child: Text(AppStrings.t(context, 'auth.register')),
        ),
        elevation: 0,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20.0),
        child: Center(
          child: Container(
            constraints: const BoxConstraints(maxWidth: 480),
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: MistralColors.surface,
              border: Border.all(color: MistralColors.line),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Form(
              key: _formKey,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  const PixelGoWordmark(),
                  const SizedBox(height: 24),
                  const Text(
                    'Join PixelGo HMS',
                    style: MistralType.display,
                  ),
                  const SizedBox(height: 8),
                  const Text(
                    'Create a guest account to book rooms, banquets, and more.',
                    style: MistralType.body,
                  ),
                  const SizedBox(height: 24),
                  if (auth.error != null)
                    Container(
                      padding: const EdgeInsets.all(12),
                      margin: const EdgeInsets.only(bottom: 24),
                      decoration: BoxDecoration(
                        color: const Color(0xFFFDECEA),
                        border: Border.all(color: MistralColors.red),
                        borderRadius: BorderRadius.circular(6),
                      ),
                      child: Text(
                        auth.error!.replaceFirst('Exception: ', ''),
                        style: MistralType.body.copyWith(color: MistralColors.redDark),
                      ),
                    ),
                  Row(
                    children: [
                      Expanded(
                        child: TextFormField(
                          controller: _firstNameController,
                          decoration: InputDecoration(
                            labelText: AppStrings.t(context, 'auth.first_name'),
                          ),
                          validator: (value) => value?.isEmpty ?? true ? 'Required' : null,
                        ),
                      ),
                      const SizedBox(width: 16),
                      Expanded(
                        child: TextFormField(
                          controller: _lastNameController,
                          decoration: InputDecoration(
                            labelText: AppStrings.t(context, 'auth.last_name'),
                          ),
                          validator: (value) => value?.isEmpty ?? true ? 'Required' : null,
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 16),
                  TextFormField(
                    controller: _emailController,
                    decoration: InputDecoration(
                      labelText: AppStrings.t(context, 'auth.email'),
                      prefixIcon: const Icon(Icons.email_outlined),
                    ),
                    keyboardType: TextInputType.emailAddress,
                    validator: (value) {
                      final v = value?.trim() ?? '';
                      if (v.isEmpty) return 'Required';
                      if (!RegExp(r'^[^@\s]+@[^@\s]+\.[^@\s]+$').hasMatch(v)) {
                        return 'Enter a valid email address.';
                      }
                      return null;
                    },
                  ),
                  const SizedBox(height: 16),
                  TextFormField(
                    controller: _passwordController,
                    decoration: InputDecoration(
                      labelText: AppStrings.t(context, 'auth.password'),
                      hintText: 'Min 6 characters: A-Z, a-z, 0-9 and a symbol',
                      prefixIcon: const Icon(Icons.lock_outline),
                      suffixIcon: IconButton(
                        icon: Icon(_obscure ? Icons.visibility_outlined : Icons.visibility_off_outlined),
                        onPressed: () => setState(() => _obscure = !_obscure),
                      ),
                    ),
                    obscureText: _obscure,
                    validator: _validatePassword,
                  ),
                  const SizedBox(height: 24),
                  ElevatedButton(
                    onPressed: auth.isLoading ? null : _handleRegister,
                    child: auth.isLoading
                        ? const SizedBox(
                            height: 20,
                            width: 20,
                            child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
                          )
                        : FittedBox(
                            fit: BoxFit.scaleDown,
                            child: Text(AppStrings.t(context, 'auth.register').toUpperCase()),
                          ),
                  ),
                  const SizedBox(height: 16),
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
                                  .socialLogin('google', idToken);
                              if (success && mounted) {
                                context.go('/guest/dashboard');
                              } else if (mounted) {
                                ScaffoldMessenger.of(context).showSnackBar(
                                  SnackBar(content: Text((auth.error ?? 'Google sign-up failed').replaceFirst('Exception: ', ''))),
                                );
                              }
                            } catch (e) {
                              if (mounted) {
                                final msg = e.toString().contains('ApiException: 10')
                                    ? 'Google Sign-In configuration error (ApiException: 10). Please ensure SHA-1 certificate fingerprint is registered in Firebase Console.'
                                    : 'Google sign-up failed: ${e.toString().replaceFirst('Exception: ', '')}';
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
                      minimumSize: const Size(double.infinity, 50),
                    ),
                  ),
                  const SizedBox(height: 24),
                  const Divider(),
                  const SizedBox(height: 24),
                  const Text(
                    'Are you a Hotel Owner?',
                    textAlign: TextAlign.center,
                    style: MistralType.section,
                  ),
                  const SizedBox(height: 8),
                  const Text(
                    'Vendor registration requires business document verification (GST, FSSAI, etc.). Please apply via our web portal.',
                    textAlign: TextAlign.center,
                    style: MistralType.body,
                  ),
                  const SizedBox(height: 16),
                  OutlinedButton.icon(
                    onPressed: _launchVendorRegistration,
                    icon: const Icon(Icons.open_in_new),
                    label: const Text('Apply as Vendor'),
                  ),
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }
}
