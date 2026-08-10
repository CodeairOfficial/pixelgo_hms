import 'package:flutter/material.dart';

class ContextualMetric extends StatelessWidget {
  final String label;
  final String value;
  final String? trend;
  final String? secondary;
  final IconData? icon;
  final Color? accentColor;
  final bool isLoading;

  const ContextualMetric({
    super.key,
    required this.label,
    required this.value,
    this.trend,
    this.secondary,
    this.icon,
    this.accentColor,
    this.isLoading = false,
  });

  factory ContextualMetric.againstYesterday({
    required String label,
    required num current,
    required num yesterday,
    IconData? icon,
    Color? accentColor,
  }) {
    final diff = current - yesterday;
    final pct = yesterday > 0 ? ((diff / yesterday) * 100).round() : 0;
    final arrow = pct >= 0 ? Icon(Icons.arrow_upward, size: 14, color: Color(pct >= 0 ? 0xFF4CAF50 : 0xFFF44336)) : const Icon(Icons.arrow_downward, size: 14, color: Color(0xFFF44336));
    return ContextualMetric(
      label: label,
      value: current.toString(),
      trend: '$pct% vs yesterday',
      icon: icon,
      accentColor: accentColor,
    );
  }

  factory ContextualMetric.againstCapacity({
    required String label,
    required num used,
    required num total,
    IconData? icon,
    Color? accentColor,
  }) {
    final pct = total > 0 ? ((used / total) * 100).round() : 0;
    final color = pct >= 90 ? Colors.red : pct >= 70 ? Colors.orange : Colors.green;
    return ContextualMetric(
      label: label,
      value: '$used / $total',
      trend: '$pct% used',
      icon: icon,
      accentColor: color,
    );
  }

  @override
  Widget build(BuildContext context) {
    return Card(
      elevation: 0,
      color: (accentColor ?? Theme.of(context).colorScheme.primaryContainer).withAlpha(30),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: Padding(
        padding: const EdgeInsets.all(14),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                if (icon != null) ...[
                  Icon(icon, size: 18, color: accentColor ?? Theme.of(context).colorScheme.primary),
                  const SizedBox(width: 6),
                ],
                Text(label, style: TextStyle(fontSize: 12, color: Colors.grey.shade600, fontWeight: FontWeight.w500)),
              ],
            ),
            const SizedBox(height: 6),
            if (isLoading)
              const SizedBox(height: 20, width: 20, child: CircularProgressIndicator(strokeWidth: 2))
            else
              Text(value, style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
            if (trend != null) ...[
              const SizedBox(height: 4),
              Text(trend!, style: const TextStyle(fontSize: 11, color: Colors.black54)),
            ],
            if (secondary != null) ...[
              const SizedBox(height: 2),
              Text(secondary!, style: const TextStyle(fontSize: 11, color: Colors.black45)),
            ],
          ],
        ),
      ),
    );
  }
}
