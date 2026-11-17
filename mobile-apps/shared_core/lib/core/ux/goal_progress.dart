import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

class GoalProgress extends StatelessWidget {
  final List<GoalStep> steps;
  final int currentStep;
  final String? title;
  final bool vertical;
  final double stepHeight;

  const GoalProgress({
    super.key,
    required this.steps,
    required this.currentStep,
    this.title,
    this.vertical = false,
    this.stepHeight = 60,
  });

  factory GoalProgress.onboarding({
    required int currentStep,
    required int totalSteps,
    String? title,
  }) {
    final steps = <GoalStep>[
      const GoalStep(label: 'System Bootstrapped', icon: Icons.check_circle_outline),
      const GoalStep(label: 'Workspace Ready', icon: Icons.dashboard_outlined),
    ];
    for (var i = 2; i < totalSteps; i++) {
      steps.add(GoalStep(label: 'Step ${i + 1}', icon: Icons.circle_outlined));
    }
    return GoalProgress(steps: steps, currentStep: currentStep, title: title);
  }

  @override
  Widget build(BuildContext context) {
    final color = Theme.of(context).colorScheme;
    return Card(
      elevation: 0,
      color: color.primaryContainer.withAlpha(40),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            if (title != null) ...[
              Text(title!, style: TextStyle(fontSize: 15, fontWeight: FontWeight.w600, color: color.onSurface)),
              const SizedBox(height: 12),
            ],
            if (vertical)
              ...steps.asMap().entries.map((e) => _verticalStep(e.key, e.value, color))
            else
              SizedBox(
                height: stepHeight,
                child: Row(
                  children: steps.asMap().entries.map((e) {
                    return Expanded(child: _horizontalStep(e.key, e.value, color));
                  }).toList(),
                ),
              ),
          ],
        ),
      ),
    );
  }

  Widget _horizontalStep(int index, GoalStep step, ColorScheme color) {
    final done = index < currentStep;
    final active = index == currentStep;
    return Column(
      mainAxisSize: MainAxisSize.min,
      children: [
        Row(
          children: [
            if (index > 0)
              Expanded(child: Container(height: 2, color: done ? color.primary : MistralColors.line)),
            Container(
              width: 28, height: 28,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: done ? color.primary : active ? color.primary.withAlpha(40) : MistralColors.bgTert,
                border: Border.all(color: done || active ? color.primary : MistralColors.muted, width: 2),
              ),
              child: done
                  ? Icon(Icons.check, size: 16, color: color.onPrimary)
                  : (active ? Icon(Icons.play_arrow, size: 14, color: color.primary) : null),
            ),
            if (index < steps.length - 1)
              Expanded(child: Container(height: 2, color: done ? color.primary : MistralColors.line)),
          ],
        ),
        const SizedBox(height: 4),
        Text(step.label, style: TextStyle(fontSize: 10, color: active ? color.primary : MistralColors.muted, fontWeight: active ? FontWeight.w600 : FontWeight.normal)),
      ],
    );
  }

  Widget _verticalStep(int index, GoalStep step, ColorScheme color) {
    final done = index < currentStep;
    final active = index == currentStep;
    return Padding(
      padding: const EdgeInsets.only(bottom: 8),
      child: Row(
      children: [
        Container(width: 2, height: 28, color: done ? color.primary : MistralColors.line),
        const SizedBox(width: 12),
        Icon(
          done ? Icons.check_circle : (active ? Icons.play_circle_outline : step.icon),
          size: 20,
          color: done ? MistralColors.green : active ? color.primary : MistralColors.muted,
        ),
        const SizedBox(width: 8),
        Text(step.label, style: TextStyle(fontSize: 13, fontWeight: active ? FontWeight.w600 : FontWeight.normal)),
      ],
    ));
  }
}

class GoalStep {
  final String label;
  final IconData icon;
  const GoalStep({required this.label, required this.icon});
}
