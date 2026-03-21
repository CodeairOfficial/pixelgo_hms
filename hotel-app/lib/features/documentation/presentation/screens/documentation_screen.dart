import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:hotel_app/core/theme/app_theme.dart';

class DocumentationScreen extends ConsumerWidget {
  const DocumentationScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    // Static list for now as we don't have the API schema
    final List<Map<String, String>> topics = [
      {'title': 'Getting Started', 'subtitle': 'Basic setup and configuration'},
      {'title': 'Managing Bookings', 'subtitle': 'How to create and manage bookings'},
      {'title': 'Restaurant Management', 'subtitle': 'Setting up menu and orders'},
      {'title': 'Website Builder', 'subtitle': 'Customizing your hotel website'},
      {'title': 'HRM & Payroll', 'subtitle': 'Managing staff and salaries'},
      {'title': 'Reports & Analytics', 'subtitle': 'Understanding your business data'},
    ];

    return Scaffold(
      backgroundColor: AppColors.background,
      appBar: AppBar(title: const Text('Documentation')),
      body: ListView.separated(
        padding: EdgeInsets.all(16.w),
        itemCount: topics.length,
        separatorBuilder: (context, index) => SizedBox(height: 12.h),
        itemBuilder: (context, index) {
          final topic = topics[index];
          return Card(
            child: ListTile(
              title: Text(topic['title']!, style: TextStyle(fontWeight: FontWeight.bold)),
              subtitle: Text(topic['subtitle']!),
              trailing: const Icon(Icons.chevron_right),
              onTap: () {
                // In a real app, navigate to detail
                showDialog(
                  context: context,
                  builder: (context) => AlertDialog(
                    title: Text(topic['title']!),
                    content: const Text('Detailed documentation content will appear here.'),
                    actions: [TextButton(onPressed: () => Navigator.pop(context), child: const Text('Close'))],
                  ),
                );
              },
            ),
          );
        },
      ),
    );
  }
}
