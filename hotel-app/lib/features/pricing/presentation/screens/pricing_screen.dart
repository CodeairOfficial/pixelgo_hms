import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/features/pricing/presentation/providers/pricing_provider.dart';

class PricingScreen extends ConsumerWidget {
  const PricingScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    return DefaultTabController(
      length: 2,
      child: Scaffold(
        appBar: AppBar(
          title: const Text('Pricing Management'),
          bottom: const TabBar(
            tabs: [
              Tab(text: 'Seasonal'),
              Tab(text: 'Demand-Based'),
            ],
          ),
          actions: [
            IconButton(
              icon: const Icon(Icons.add),
              onPressed: () {
                // Determine active tab
                // DefaultTabController doesn't easily expose index without a separate controller.
                // Simple hack: Show dialog or bottom sheet to ask which type
                _showAddDialog(context);
              },
            ),
          ],
        ),
        body: const TabBarView(
          children: [
            SeasonalRulesTab(),
            DemandRulesTab(),
          ],
        ),
      ),
    );
  }

  void _showAddDialog(BuildContext context) {
    showModalBottomSheet(
      context: context,
      builder: (ctx) => Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          ListTile(
            leading: const Icon(Icons.calendar_today),
            title: const Text('Seasonal Rule'),
            onTap: () {
              Navigator.pop(ctx);
              context.push('/pricing/create', extra: 'seasonal');
            },
          ),
          ListTile(
            leading: const Icon(Icons.trending_up),
            title: const Text('Demand Rule'),
            onTap: () {
              Navigator.pop(ctx);
              context.push('/pricing/create', extra: 'demand');
            },
          ),
        ],
      ),
    );
  }
}

class SeasonalRulesTab extends ConsumerWidget {
  const SeasonalRulesTab({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final rulesAsync = ref.watch(seasonalRulesProvider);

    return rulesAsync.when(
      data: (rules) {
        if (rules.isEmpty) return const Center(child: Text('No seasonal rules'));
        return ListView.builder(
          padding: EdgeInsets.all(16.w),
          itemCount: rules.length,
          itemBuilder: (context, index) {
            final rule = rules[index];
            return Card(
              child: ListTile(
                title: Text(rule['name'] ?? ''),
                subtitle: Text('${rule['start_date']} to ${rule['end_date']}'),
                trailing: Text('${rule['daily_adjustment']}'),
              ),
            );
          },
        );
      },
      loading: () => const Center(child: CircularProgressIndicator()),
      error: (e, _) => Center(child: Text('Error: $e')),
    );
  }
}

class DemandRulesTab extends ConsumerWidget {
  const DemandRulesTab({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final rulesAsync = ref.watch(demandRulesProvider);

    return rulesAsync.when(
      data: (rules) {
        if (rules.isEmpty) return const Center(child: Text('No demand rules'));
        return ListView.builder(
          padding: EdgeInsets.all(16.w),
          itemCount: rules.length,
          itemBuilder: (context, index) {
            final rule = rules[index];
            return Card(
              child: ListTile(
                title: Text(rule['name'] ?? ''),
                subtitle: Text('Occupancy: ${rule['occupancy_threshold_min']}% - ${rule['occupancy_threshold_max']}%'),
                trailing: Text('${rule['daily_adjustment']}'),
              ),
            );
          },
        );
      },
      loading: () => const Center(child: CircularProgressIndicator()),
      error: (e, _) => Center(child: Text('Error: $e')),
    );
  }
}
