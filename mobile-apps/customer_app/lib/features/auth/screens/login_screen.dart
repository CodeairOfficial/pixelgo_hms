import 'package:flutter/material.dart';
import 'package:google_sign_in/google_sign_in.dart';
import 'package:provider/provider.dart';
import '../providers/auth_provider.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _usernameCtrl = TextEditingController();
  final _passwordCtrl = TextEditingController();
  bool _obscure = true;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (mounted) {
        context.read<AuthProvider>().clearError();
      }
    });
  }

  @override
  void dispose() {
    _usernameCtrl.dispose();
    _passwordCtrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthProvider>();

    return Scaffold(
      backgroundColor: MistralColors.bg,
      body: Center(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(20),
          child: Container(
            constraints: const BoxConstraints(maxWidth: 480),
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: MistralColors.surface,
              border: Border.all(color: MistralColors.line),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                const PixelGoWordmark(),
                const SizedBox(height: 24),
                const Text(
                  'Welcome back',
                  style: MistralType.display,
                ),
                const SizedBox(height: 8),
                const Text(
                  'Log in to book stays, restaurants, banquets and more.',
                  style: MistralType.body,
                ),
                const SizedBox(height: 24),
                if (auth.error != null)
                  Container(
                    padding: const EdgeInsets.all(12),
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
                if (auth.error != null) const SizedBox(height: 16),
                TextField(
                  controller: _usernameCtrl,
                  keyboardType: TextInputType.emailAddress,
                  decoration: InputDecoration(
                    labelText: AppStrings.t(context, 'auth.email_or_username'),
                    prefixIcon: const Icon(Icons.person_outline),
                  ),
                ),
                const SizedBox(height: 16),
                TextField(
                  controller: _passwordCtrl,
                  obscureText: _obscure,
                  decoration: InputDecoration(
                    labelText: AppStrings.t(context, 'auth.password'),
                    prefixIcon: const Icon(Icons.lock_outline),
                    suffixIcon: IconButton(
                      icon: Icon(_obscure ? Icons.visibility_outlined : Icons.visibility_off_outlined),
                      onPressed: () => setState(() => _obscure = !_obscure),
                    ),
                  ),
                ),
                const SizedBox(height: 24),
                ElevatedButton(
                  onPressed: auth.isLoading
                      ? null
                      : () async {
                          final success = await context.read<AuthProvider>().login(
                                _usernameCtrl.text.trim(),
                                _passwordCtrl.text,
                              );
                          if (success && mounted) {
                            context.go('/guest/dashboard');
                          }
                        },
                  child: auth.isLoading
                      ? const SizedBox(
                          width: 20, height: 20,
                          child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                      : FittedBox(
                          fit: BoxFit.scaleDown,
                          child: Text(AppStrings.t(context, 'auth.login').toUpperCase()),
                        ),
                ),
                const SizedBox(height: 16),
                // S4-39: Google sign-in — id token verified server-side
                // by POST /api/social-login. Facebook is not offered:
                // no Facebook app is configured for this client.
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
                            if (account == null) return; // user cancelled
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
                    minimumSize: const Size(double.infinity, 50),
                  ),
                ),
                const SizedBox(height: 8),
                Wrap(
                  alignment: WrapAlignment.spaceBetween,
                  crossAxisAlignment: WrapCrossAlignment.center,
                  spacing: 4,
                  runSpacing: 4,
                  children: [
                    TextButton(
                      onPressed: () => context.push('/forgot-password'),
                      child: Text(
                        AppStrings.t(context, 'auth.forgot_password'),
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                      ),
                    ),
                    TextButton(
                      onPressed: () => context.push('/register'),
                      child: Text(
                        AppStrings.t(context, 'auth.register'),
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                      ),
                    ),
                  ],
                ),
                // Sprint 9.1 — quick language picker so first-time users can
                // switch before login. After login the choice persists via
                // LocaleProvider's secure-storage backing.
                const SizedBox(height: 8),
                _LanguagePickerStrip(),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

/// Minimal language switch — taps update [LocaleProvider] which
/// triggers a MaterialApp rebuild with the new locale + persists to
/// secure storage for next launch.
class _LanguagePickerStrip extends StatelessWidget {
  @override
  Widget build(BuildContext context) {
    final provider = LocaleProvider.of(context);
    if (provider == null) return const SizedBox.shrink();
    final current = provider.locale.languageCode;
    return Wrap(
      alignment: WrapAlignment.center,
      spacing: 4,
      children: [
        for (final loc in AppStrings.supportedLocales)
          ChoiceChip(
            label: Text(_label(loc.languageCode)),
            selected: current == loc.languageCode,
            selectedColor: MistralColors.steel950,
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
