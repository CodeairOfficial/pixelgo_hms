import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../providers/auth_provider.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/i18n/app_strings.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _usernameCtrl = TextEditingController();
  final _passwordCtrl = TextEditingController();
  final UserRole _selectedRole = UserRole.guest;

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthProvider>();

    return Scaffold(
      body: Center(
        child: Container(
          constraints: const BoxConstraints(maxWidth: 400),
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              const Icon(Icons.hotel, size: 80, color: Colors.blue),
              const SizedBox(height: 24),
              const Text(
                'PixelGo HMS',
                style: TextStyle(fontSize: 28, fontWeight: FontWeight.bold),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 8),
              const Text(
                'Guest Portal',
                textAlign: TextAlign.center,
                style: TextStyle(color: Colors.grey),
              ),
              const SizedBox(height: 24),
              if (auth.error != null)
                Container(
                  padding: const EdgeInsets.all(12),
                  color: Colors.red.shade100,
                  child: Text(auth.error!, style: const TextStyle(color: Colors.red)),
                ),
              const SizedBox(height: 16),
              TextField(
                controller: _usernameCtrl,
                keyboardType: TextInputType.emailAddress,
                decoration: InputDecoration(
                  labelText: AppStrings.t(context, 'auth.email_or_username'),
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
                ),
                onPressed: auth.isLoading
                    ? null
                    : () async {
                        final success = await context.read<AuthProvider>().login(
                              _usernameCtrl.text,
                              _passwordCtrl.text,
                              _selectedRole,
                            );
                        if (success && mounted) {
                          context.go('/guest/dashboard');
                        }
                      },
                child: auth.isLoading
                    ? const CircularProgressIndicator()
                    : Text(AppStrings.t(context, 'auth.login').toUpperCase(),
                        style: const TextStyle(fontSize: 16)),
              ),
              const SizedBox(height: 8),
              TextButton(
                onPressed: () => context.push('/forgot-password'),
                child: Text(AppStrings.t(context, 'auth.forgot_password')),
              ),
              TextButton(
                onPressed: () {
                  context.push('/register');
                },
                child: Text(AppStrings.t(context, 'auth.register')),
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
