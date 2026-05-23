import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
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
              const Icon(Icons.hotel, size: 80, color: Colors.blue),
              const SizedBox(height: 24),
              const Text(
                'PixelGo HMS',
                style: TextStyle(fontSize: 28, fontWeight: FontWeight.bold),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 8),
              const Text(
                'Multi-Tenant Login',
                textAlign: TextAlign.center,
                style: TextStyle(color: Colors.grey),
              ),
              const SizedBox(height: 24),
              SegmentedButton<UserRole>(
                segments: const [
                  ButtonSegment(value: UserRole.admin, label: Text('Admin')),
                  ButtonSegment(value: UserRole.owner, label: Text('Vendor')),
                  ButtonSegment(value: UserRole.staff, label: Text('Staff')),
                  ButtonSegment(value: UserRole.guest, label: Text('Guest')),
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
                  color: Colors.red.shade100,
                  child: Text(auth.error!, style: const TextStyle(color: Colors.red)),
                ),
              const SizedBox(height: 16),
              TextField(
                controller: _usernameCtrl,
                keyboardType: _selectedRole == UserRole.owner
                    ? TextInputType.emailAddress
                    : TextInputType.text,
                decoration: InputDecoration(
                  labelText: _selectedRole == UserRole.owner
                      ? 'Email'
                      : 'Username / Email',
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
                decoration: const InputDecoration(
                  labelText: 'Password',
                  border: OutlineInputBorder(),
                  prefixIcon: Icon(Icons.lock),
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
                          if (_selectedRole == UserRole.admin) context.go('/admin/dashboard');
                          else if (_selectedRole == UserRole.owner) context.go('/shift-selection');
                          else if (_selectedRole == UserRole.staff) context.go('/staff/dashboard');
                          else if (_selectedRole == UserRole.guest) context.go('/guest/dashboard');
                        }
                      },
                child: auth.isLoading
                    ? const CircularProgressIndicator()
                    : const Text('LOGIN', style: TextStyle(fontSize: 16)),
              ),
              const SizedBox(height: 16),
              TextButton(
                onPressed: () {
                  context.push('/register');
                },
                child: const Text('Don\'t have an account? Sign up here'),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
