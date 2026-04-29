import 'package:flutter/material.dart';
import '../../../owner/operations/screens/housekeeping_tasks_screen.dart';
import '../../../owner/operations/screens/laundry_screen.dart';
import '../../../owner/operations/screens/maintenance_screen.dart';
import '../../../owner/restaurant/screens/restaurant_kitchen_screen.dart';

class StaffDashboardScreen extends StatelessWidget {
  const StaffDashboardScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Staff Dashboard')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          ListTile(
            leading: const Icon(Icons.cleaning_services),
            title: const Text('Housekeeping Tasks'),
            trailing: const Icon(Icons.chevron_right),
            onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const HousekeepingTasksScreen())),
          ),
          const Divider(height: 1),
          ListTile(
            leading: const Icon(Icons.local_laundry_service),
            title: const Text('Laundry'),
            trailing: const Icon(Icons.chevron_right),
            onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const LaundryScreen())),
          ),
          const Divider(height: 1),
          ListTile(
            leading: const Icon(Icons.build),
            title: const Text('Maintenance'),
            trailing: const Icon(Icons.chevron_right),
            onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const MaintenanceScreen())),
          ),
          const Divider(height: 1),
          ListTile(
            leading: const Icon(Icons.restaurant),
            title: const Text('Kitchen'),
            trailing: const Icon(Icons.chevron_right),
            onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const RestaurantKitchenScreen())),
          ),
        ],
      ),
    );
  }
}

