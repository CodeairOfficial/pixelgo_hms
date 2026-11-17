import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

class SmartDefaults {
  static const int maxVisibleOptions = 6;
  static const String seeMoreLabel = 'See more';

  static List<T> limitOptions<T>(List<T> items, {int max = 6}) {
    return items.length <= max ? items : items.take(max).toList();
  }

  static Widget limitedDropdown<T>({
    required List<T> items,
    required T? value,
    required String Function(T) labelBuilder,
    required ValueChanged<T?> onChanged,
    String? hint,
    int maxVisible = 6,
  }) {
    final visible = limitOptions(items, max: maxVisible);
    final hidden = items.length > maxVisible ? items.skip(maxVisible).toList() : <T>[];

    return Column(
      mainAxisSize: MainAxisSize.min,
      children: [
        if (hint != null) Text(hint, style: const TextStyle(color: MistralColors.muted, fontSize: 13)),
        const SizedBox(height: 4),
        Wrap(
          spacing: 6,
          runSpacing: 4,
          children: visible.map((item) {
            final label = labelBuilder(item);
            final selected = value == item;
            return ChoiceChip(
              label: Text(label),
              selected: selected,
              onSelected: (_) => onChanged(item),
              selectedColor: MistralColors.sky,
              labelStyle: TextStyle(
                fontSize: 12,
                color: selected ? MistralColors.blue : MistralColors.ink2,
              ),
            );
          }).toList(),
        ),
        if (hidden.isNotEmpty)
          ExpansionTile(
            tilePadding: EdgeInsets.zero,
            title: Text(seeMoreLabel, style: const TextStyle(fontSize: 12, color: MistralColors.blue)),
            children: hidden.map((item) {
              final label = labelBuilder(item);
              return ListTile(
                dense: true,
                title: Text(label, style: const TextStyle(fontSize: 13)),
                trailing: value == item ? const Icon(Icons.check, size: 18, color: MistralColors.blue) : null,
                onTap: () => onChanged(item),
              );
            }).toList(),
          ),
      ],
    );
  }

  static String? defaultDate({DateTime? base, int daysFromNow = 1}) {
    final d = base ?? DateTime.now();
    return DateTime(d.year, d.month, d.day + daysFromNow).toIso8601String().substring(0, 10);
  }

  static String? tomorrowDate() => defaultDate(daysFromNow: 1);
  static String? todayDate() => defaultDate(daysFromNow: 0);
  static String? weekLaterDate() => defaultDate(daysFromNow: 7);
}
