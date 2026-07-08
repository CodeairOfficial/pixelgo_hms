import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../../../owner/operations/screens/housekeeping_tasks_screen.dart';
import '../../../owner/operations/screens/laundry_screen.dart';
import '../../../owner/operations/screens/maintenance_screen.dart';
import '../../../owner/restaurant/screens/restaurant_kitchen_screen.dart';

class StaffDashboardScreen extends StatefulWidget {
  const StaffDashboardScreen({super.key});

  @override
  State<StaffDashboardScreen> createState() => _StaffDashboardScreenState();
}

class _StaffDashboardScreenState extends State<StaffDashboardScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  Map<String, dynamic> _counts = {};
  String? _error;

  @override
  void initState() {
    super.initState();
    _fetchCounts();
  }

  Future<void> _fetchCounts() async {
    try {
      final results = await Future.wait([
        _api.get('/staff/housekeeping').catchError((_) => {'tasks': {'data': []}}),
        _api.get('/operations/laundry').catchError((_) => {'orders': []}),
        _api.get('/maintenance').catchError((_) => {'tickets': {'data': []}}),
        _api.get('/restaurant/kitchen').catchError((_) => {'orders': {'data': []}}),
      ]);

      if (mounted) {
        setState(() {
          _counts = {
            'housekeeping': ((results[0]['tasks']?['data'] as List?) ?? []).length,
            'laundry': ((results[1]['orders'] as List?) ?? []).length,
            'maintenance': ((results[2]['tickets']?['data'] as List?) ?? []).length,
            'kitchen': ((results[3]['orders']?['data'] as List?) ?? []).length,
          };
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _isLoading = false;
          _error = e.toString();
        });
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Staff Dashboard'),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: () {
              setState(() {
                _isLoading = true;
                _error = null;
              });
              _fetchCounts();
            },
          ),
        ],
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      Text('Failed to load: $_error'),
                      const SizedBox(height: 16),
                      ElevatedButton(onPressed: () => _fetchCounts(), child: const Text('Retry')),
                    ],
                  ),
                )
              : RefreshIndicator(
                  onRefresh: _fetchCounts,
                  child: ListView(
                    padding: const EdgeInsets.all(16),
                    children: [
                      _buildTile(
                        context,
                        icon: Icons.cleaning_services,
                        color: Colors.teal,
                        title: 'Housekeeping Tasks',
                        subtitle: '${_counts['housekeeping'] ?? 0} tasks assigned',
                        onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const HousekeepingTasksScreen())),
                      ),
                      const SizedBox(height: 12),
                      _buildTile(
                        context,
                        icon: Icons.local_laundry_service,
                        color: Colors.blue,
                        title: 'Laundry',
                        subtitle: '${_counts['laundry'] ?? 0} orders',
                        onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const LaundryScreen())),
                      ),
                      const SizedBox(height: 12),
                      _buildTile(
                        context,
                        icon: Icons.build,
                        color: Colors.orange,
                        title: 'Maintenance',
                        subtitle: '${_counts['maintenance'] ?? 0} tickets',
                        onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const MaintenanceScreen())),
                      ),
                      const SizedBox(height: 12),
                      _buildTile(
                        context,
                        icon: Icons.restaurant,
                        color: Colors.red,
                        title: 'Kitchen Orders',
                        subtitle: '${_counts['kitchen'] ?? 0} orders in queue',
                        onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const RestaurantKitchenScreen())),
                      ),
                    ],
                  ),
                ),
    );
  }

  Widget _buildTile(BuildContext context, {
    required IconData icon,
    required Color color,
    required String title,
    required String subtitle,
    required VoidCallback onTap,
  }) {
    return Card(
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
      child: InkWell(
        borderRadius: BorderRadius.circular(12),
        onTap: onTap,
        child: Padding(
          padding: const EdgeInsets.all(20),
          child: Row(
            children: [
              Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: color.withOpacity(0.1),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Icon(icon, color: color, size: 32),
              ),
              const SizedBox(width: 16),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(title, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                    const SizedBox(height: 4),
                    Text(subtitle, style: TextStyle(color: Colors.grey.shade600, fontSize: 14)),
                  ],
                ),
              ),
              Icon(Icons.chevron_right, color: Colors.grey.shade400),
            ],
          ),
        ),
      ),
    );
  }
}
