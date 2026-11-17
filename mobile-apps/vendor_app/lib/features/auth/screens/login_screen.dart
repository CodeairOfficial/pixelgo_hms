import 'package:flutter/material.dart';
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
      body: Center(
        child: Container(
          constraints: const BoxConstraints(maxWidth: 400),
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              const Icon(Icons.hotel, size: 80, color: MistralColors.blue),
              const SizedBox(height: 24),
              const Text(
                'PixelGo HMS',
                style: TextStyle(fontSize: 28, fontWeight: FontWeight.bold),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 8),
              const Text(
                'Vendor & Staff Portal',
                textAlign: TextAlign.center,
                style: TextStyle(color: MistralColors.muted),
              ),
              const SizedBox(height: 24),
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
              const SizedBox(height: 32),
              if (auth.error != null)
                Container(
                  padding: const EdgeInsets.all(12),
                  color: MistralColors.errorTint,
                  child: Text(auth.error!, style: const TextStyle(color: MistralColors.red)),
                ),
              const SizedBox(height: 16),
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
                      ? 'Vendors log in with their registered email'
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
                          if (_selectedRole == UserRole.owner) {
                            context.go('/shift-selection');
                          } else if (_selectedRole == UserRole.staff) {
                            context.go('/staff/dashboard');
                          }
                        }
                      },
                child: auth.isLoading
                    ? const CircularProgressIndicator()
                    : Text(AppStrings.t(context, 'auth.login').toUpperCase(),
                        style: const TextStyle(fontSize: 16)),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
