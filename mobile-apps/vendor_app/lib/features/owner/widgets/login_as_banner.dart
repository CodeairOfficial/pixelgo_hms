import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/providers/scope_provider.dart';
import '../../auth/providers/auth_provider.dart';
import '../../staff/auth/providers/staff_auth_provider.dart';

/// B4: login-as banner.
///
/// Shown while the current session is an impersonation token (owner acting
/// as staff, 30-minute expiry — see LoginAsController). It floats over the
/// body content (Positioned) so it adds nothing to the persistent chrome
/// budget (B5: at most 112px). "Return" revokes the impersonation token
/// server-side and sends the user back to the login screen, where the
/// owner signs in again with their own account.
class LoginAsBanner extends StatelessWidget {
  const LoginAsBanner({super.key});

  @override
  Widget build(BuildContext context) {
    final scope = context.watch<ScopeProvider>();
    if (!scope.isLoginAsActive) return const SizedBox.shrink();

    final loginAs = scope.loginAs ?? {};
    final byName = loginAs['by_owner_name']?.toString() ?? 'Owner';
    final expiresAt = loginAs['expires_at']?.toString();

    return Container(
      height: 36,
      padding: const EdgeInsets.symmetric(horizontal: 12),
      decoration: BoxDecoration(
        color: MistralColors.orange,
        borderRadius: BorderRadius.circular(18),
        boxShadow: [
          BoxShadow(
              color: MistralColors.ink.withValues(alpha: 0.15),
              blurRadius: 8,
              offset: const Offset(0, 2)),
        ],
      ),
      child: Row(
        children: [
          const Icon(Icons.visibility_rounded, size: 16, color: Colors.white),
          const SizedBox(width: 8),
          Expanded(
            child: Text(
              'Acting as staff for $byName${expiresAt != null ? ' · until $expiresAt' : ''}',
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(
                fontSize: 12,
                fontWeight: FontWeight.w700,
                color: Colors.white,
              ),
            ),
          ),
          const SizedBox(width: 8),
          InkWell(
            onTap: () async {
              try {
                await ApiClient().post('/login-as/exit', {});
              } catch (_) {}
              if (!context.mounted) return;
              await context.read<AuthProvider>().logout();
              try {
                await context.read<StaffAuthProvider>().clearSession();
              } catch (_) {}
              if (context.mounted) context.go('/login');
            },
            child: const Text(
              'Return',
              style: TextStyle(
                fontSize: 12,
                fontWeight: FontWeight.w800,
                color: Colors.white,
                decoration: TextDecoration.underline,
              ),
            ),
          ),
        ],
      ),
    );
  }
}
