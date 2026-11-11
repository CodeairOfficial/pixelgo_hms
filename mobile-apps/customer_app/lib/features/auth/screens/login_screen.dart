import 'package:flutter/material.dart';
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
  final UserRole _selectedRole = UserRole.guest;
  bool _obscure = true;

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
              mainAxisAlignment: MainAxisAlignment.center,
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                const PixelGoWordmark(),
                const SizedBox(height: 24),
                const Text(
                  'Welcome back',
                  style: TextStyle(fontSize: 28, fontWeight: FontWeight.w600, color: MistralColors.ink, letterSpacing: -0.7),
                ),
                const SizedBox(height: 8),
                const Text(
                  'Log in to book stays, restaurants, banquets and more.',
                  style: TextStyle(color: MistralColors.ink2),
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
                      style: const TextStyle(color: MistralColors.redDark),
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
                                _selectedRole,
                              );
                          if (success && mounted) {
                            context.go('/guest/dashboard');
                          }
                        },
                  child: auth.isLoading
                      ? const SizedBox(
                          width: 20, height: 20,
                          child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                      : Text(AppStrings.t(context, 'auth.login').toUpperCase(),
                          style: const TextStyle(fontSize: 16)),
                ),
                const SizedBox(height: 8),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    TextButton(
                      onPressed: () => context.push('/forgot-password'),
                      child: Text(AppStrings.t(context, 'auth.forgot_password')),
                    ),
                    TextButton(
                      onPressed: () => context.push('/register'),
                      child: Text(AppStrings.t(context, 'auth.register')),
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
            labelStyle: TextStyle(
              color: current == loc.languageCode ? Colors.white : MistralColors.ink,
            ),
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
