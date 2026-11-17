import 'dart:async';
import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import '../providers/auth_provider.dart';

class SplashScreen extends StatefulWidget {
  const SplashScreen({super.key});

  @override
  State<SplashScreen> createState() => _SplashScreenState();
}

class _SplashScreenState extends State<SplashScreen>
    with SingleTickerProviderStateMixin {
  late AnimationController _animController;
  late Animation<double> _scaleAnimation;
  late Animation<double> _fadeAnimation;

  @override
  void initState() {
    super.initState();
    _animController = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 1600),
    );

    _scaleAnimation = Tween<double>(begin: 0.6, end: 1.0).animate(
      CurvedAnimation(parent: _animController, curve: Curves.easeOutBack),
    );

    _fadeAnimation = Tween<double>(
      begin: 0.0,
      end: 1.0,
    ).animate(CurvedAnimation(parent: _animController, curve: Curves.easeIn));

    _animController.forward();
    _startTransitionTimer();
  }

  @override
  void dispose() {
    _animController.dispose();
    super.dispose();
  }

  void _startTransitionTimer() {
    Timer(const Duration(milliseconds: 2500), () async {
      if (!mounted) return;

      // Perform auth verification check
      final auth = context.read<AuthProvider>();
      await auth.checkAuth();

      // Check onboarding progress
      final prefs = await SharedPreferences.getInstance();
      final completedOnboarding =
          prefs.getBool('completed_onboarding') ?? false;

      if (!mounted) return;

      if (!completedOnboarding) {
        context.go('/onboarding');
      } else {
        if (auth.isAuthenticated) {
          if (auth.role == UserRole.staff) {
            context.go('/staff/dashboard');
          } else if (auth.role == UserRole.owner) {
            context.go('/shift-selection');
          } else {
            context.go('/dashboard');
          }
        } else {
          context.go('/login');
        }
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.bg,
      body: Center(
        child: AnimatedBuilder(
          animation: _animController,
          builder: (context, child) {
            return Opacity(
              opacity: _fadeAnimation.value,
              child: Transform.scale(
                scale: _scaleAnimation.value,
                child: child,
              ),
            );
          },
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const PixelGoMark(size: 96, borderRadius: 20),
              const SizedBox(height: 24),
              Text(
                'PixelGo',
                style: MistralType.display.copyWith(fontSize: 32),
              ),
              const SizedBox(height: 8),
              const Text(
                'Hotel Management Suite',
                style: MistralType.body,
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 60),
              const SizedBox(
                width: 24,
                height: 24,
                child: CircularProgressIndicator(strokeWidth: 2.5),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
