import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/ux/goal_progress.dart';
import '../../providers/active_module_provider.dart';

class VendorOnboardingBanner extends StatelessWidget {
  const VendorOnboardingBanner({super.key});

  @override
  Widget build(BuildContext context) {
    final modProvider = context.watch<ActiveModuleProvider>();
    final activeMode = modProvider.activeModule;

    return GoalProgress(
      title: 'Setup Progress',
      steps: const [
        GoalStep(label: 'Business Active', icon: Icons.business),
        GoalStep(label: 'Add Services', icon: Icons.add_business),
        GoalStep(label: 'Website Live', icon: Icons.language),
        GoalStep(label: 'Go Live', icon: Icons.rocket_launch),
      ],
      currentStep: 2,
      vertical: true,
    );
  }
}

class FormDraftManager {
  static final Map<String, Map<String, dynamic>> _drafts = {};

  static void saveDraft(String key, Map<String, dynamic> data) {
    _drafts[key] = Map<String, dynamic>.from(data);
    _drafts[key]!['_saved_at'] = DateTime.now().toIso8601String();
  }

  static Map<String, dynamic>? getDraft(String key) {
    return _drafts[key];
  }

  static void clearDraft(String key) {
    _drafts.remove(key);
  }

  static List<String> pendingDraftKeys() {
    return _drafts.keys.toList();
  }

  static int get pendingCount => _drafts.length;

  static bool hasDraft(String key) => _drafts.containsKey(key);

  static List<Map<String, dynamic>> get pendingDrafts {
    return _drafts.entries.map((e) => {'key': e.key, ...e.value}).toList();
  }
}
