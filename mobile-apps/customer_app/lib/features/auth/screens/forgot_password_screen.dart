import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

/// 3-step forgot password flow:
///   1. Enter username/email → POST /api/password/email returns `{email}`
///   2. Enter received code  → POST /api/password/verify-code
///   3. Set new password     → POST /api/password/reset
///
/// Endpoints confirmed in `routes/api.php` and
/// `Api/Auth/ForgotPasswordController`. ApiClient guest base URL is
/// `$baseDomain/api`, so all calls go straight via [_api.postRaw].
class ForgotPasswordScreen extends StatefulWidget {
  const ForgotPasswordScreen({super.key});

  @override
  State<ForgotPasswordScreen> createState() => _ForgotPasswordScreenState();
}

class _ForgotPasswordScreenState extends State<ForgotPasswordScreen> {
  final ApiClient _api = ApiClient();
  final _usernameCtrl = TextEditingController();
  final _codeCtrl = TextEditingController();
  final _passwordCtrl = TextEditingController();
  final _passwordConfirmCtrl = TextEditingController();

  int _step = 0; // 0 = request code, 1 = verify code, 2 = set password
  String? _email;
  bool _busy = false;
  String? _error;

  Future<void> _requestCode() async {
    if (_usernameCtrl.text.trim().isEmpty) {
      setState(() => _error = AppStrings.t(context, 'auth.enter_user_first'));
      return;
    }
    setState(() {
      _busy = true;
      _error = null;
    });
    try {
      final res = await _api.postRaw('/api/password/email', {
        'value': _usernameCtrl.text.trim(),
      });
      if (!mounted) return;
      setState(() {
        // Backend returns {email: '...'} so we can show it as a confirmation.
        _email = res is Map ? res['email']?.toString() : null;
        _step = 1;
        _busy = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString();
        _busy = false;
      });
    }
  }

  Future<void> _verifyCode() async {
    if (_codeCtrl.text.trim().isEmpty) {
      setState(() => _error = AppStrings.t(context, 'auth.enter_code_first'));
      return;
    }
    setState(() {
      _busy = true;
      _error = null;
    });
    try {
      await _api.postRaw('/api/password/verify-code', {
        'email': _email,
        'code': _codeCtrl.text.trim(),
      });
      if (!mounted) return;
      setState(() {
        _step = 2;
        _busy = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString();
        _busy = false;
      });
    }
  }

  Future<void> _resetPassword() async {
    if (_passwordCtrl.text.length < 6) {
      setState(() => _error = AppStrings.t(context, 'auth.password_too_short'));
      return;
    }
    if (_passwordCtrl.text != _passwordConfirmCtrl.text) {
      setState(() => _error = AppStrings.t(context, 'auth.passwords_no_match'));
      return;
    }
    setState(() {
      _busy = true;
      _error = null;
    });
    try {
      await _api.postRaw('/api/password/reset', {
        'email': _email,
        'token': _codeCtrl.text.trim(),
        'password': _passwordCtrl.text,
        'password_confirmation': _passwordConfirmCtrl.text,
      });
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Password reset — please log in with the new password.'),
          backgroundColor: MistralColors.green,
        ),
      );
      context.go('/login');
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString();
        _busy = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(title: Text(AppStrings.t(context, 'auth.forgot_password'))),
      body: Center(
        child: Container(
          constraints: const BoxConstraints(maxWidth: 480),
          margin: const EdgeInsets.all(24),
          padding: const EdgeInsets.all(24),
          decoration: BoxDecoration(
            color: MistralColors.surface,
            border: Border.all(color: MistralColors.line),
            borderRadius: BorderRadius.circular(12),
          ),
          child: SingleChildScrollView(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                _stepIndicator(),
                const SizedBox(height: 24),
                if (_error != null)
                  Container(
                    padding: const EdgeInsets.all(12),
                    decoration: BoxDecoration(
                      color: const Color(0xFFFDECEA),
                      border: Border.all(color: MistralColors.red),
                      borderRadius: BorderRadius.circular(6),
                    ),
                    child: Text(_error!.replaceFirst('Exception: ', ''),
                        style: const TextStyle(color: MistralColors.redDark)),
                  ),
                if (_error != null) const SizedBox(height: 12),
                if (_step == 0) ..._buildRequestStep(),
                if (_step == 1) ..._buildVerifyStep(),
                if (_step == 2) ..._buildResetStep(),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _stepIndicator() {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceEvenly,
      children: List.generate(3, (i) {
        final active = i <= _step;
        return Expanded(
          child: Container(
            margin: EdgeInsets.symmetric(horizontal: i == 1 ? 4 : 0),
            height: 4,
            color: active ? MistralColors.orange : MistralColors.line,
          ),
        );
      }),
    );
  }

  List<Widget> _buildRequestStep() => [
        const Text('Enter your username or email to receive a code',
            style: TextStyle(fontWeight: FontWeight.bold)),
        const SizedBox(height: 12),
        TextField(
          controller: _usernameCtrl,
          keyboardType: TextInputType.emailAddress,
          decoration: InputDecoration(
            labelText: AppStrings.t(context, 'auth.email_or_username'),
            border: const OutlineInputBorder(),
          ),
        ),
        const SizedBox(height: 16),
        ElevatedButton(
          onPressed: _busy ? null : _requestCode,
          child: _busy
              ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2))
              : Text(AppStrings.t(context, 'auth.send_code')),
        ),
      ];

  List<Widget> _buildVerifyStep() => [
        Text('${AppStrings.t(context, 'auth.code_sent_prefix')} ${_email ?? "your inbox"}.',
            style: const TextStyle(fontWeight: FontWeight.bold)),
        const SizedBox(height: 12),
        TextField(
          controller: _codeCtrl,
          keyboardType: TextInputType.number,
          decoration: InputDecoration(
            labelText: AppStrings.t(context, 'auth.verify_code'),
            border: const OutlineInputBorder(),
          ),
        ),
        const SizedBox(height: 16),
        ElevatedButton(
          onPressed: _busy ? null : _verifyCode,
          child: _busy
              ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2))
              : Text(AppStrings.t(context, 'auth.verify')),
        ),
        TextButton(
          onPressed: _busy ? null : () => setState(() => _step = 0),
          child: Text(AppStrings.t(context, 'auth.resend')),
        ),
      ];

  List<Widget> _buildResetStep() => [
        const Text('Set your new password', style: TextStyle(fontWeight: FontWeight.bold)),
        const SizedBox(height: 12),
        TextField(
          controller: _passwordCtrl,
          obscureText: true,
          decoration: InputDecoration(
            labelText: AppStrings.t(context, 'auth.new_password'),
            border: const OutlineInputBorder(),
          ),
        ),
        const SizedBox(height: 12),
        TextField(
          controller: _passwordConfirmCtrl,
          obscureText: true,
          decoration: InputDecoration(
            labelText: AppStrings.t(context, 'auth.confirm_password'),
            border: const OutlineInputBorder(),
          ),
        ),
        const SizedBox(height: 16),
        ElevatedButton(
          onPressed: _busy ? null : _resetPassword,
          child: _busy
              ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2))
              : Text(AppStrings.t(context, 'auth.reset_password')),
        ),
      ];
}
