import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'website_pages_screen.dart';
import 'website_settings_screen.dart';
import 'website_testimonials_screen.dart';

class WebsiteDashboardScreen extends StatefulWidget {
  const WebsiteDashboardScreen({super.key});

  @override
  State<WebsiteDashboardScreen> createState() => _WebsiteDashboardScreenState();
}

class _WebsiteDashboardScreenState extends State<WebsiteDashboardScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  Map<String, dynamic>? _website;
  Map<String, dynamic>? _stats;

  @override
  void initState() {
    super.initState();
    _fetchDashboard();
  }

  Future<void> _fetchDashboard() async {
    try {
      final response = await _api.get('/website');
      if (mounted) {
        setState(() {
          _website = response['website'];
          _stats = response['stats'];
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    if (_website == null) {
      return Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.public_off, size: 64, color: MistralColors.muted),
            const SizedBox(height: 16),
            const Text('Website Not Configured', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            const Text('Please configure your website settings to get started.'),
            const SizedBox(height: 24),
            ElevatedButton(
              onPressed: () {
                // Group 10 (S3): this used to show a snackbar telling
                // the vendor to "Go to Settings menu to configure" —
                // the settings screen exists, so navigate to it.
                Navigator.of(context).push(
                  MaterialPageRoute(builder: (_) => const WebsiteSettingsScreen()),
                );
              },
              child: const Text('Setup Website'),
            )
          ],
        ),
      );
    }

    return SingleChildScrollView(
      padding: const EdgeInsets.all(24.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('Website Dashboard', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
          const SizedBox(height: 24),
          GridView.count(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            crossAxisCount: MediaQuery.of(context).size.width > 800 ? 4 : (MediaQuery.of(context).size.width > 500 ? 2 : 1),
            crossAxisSpacing: 16,
            mainAxisSpacing: 16,
            childAspectRatio: 2,
            children: [
              _StatCard(title: 'Total Pages', value: _stats?['pages']?.toString() ?? '0', icon: Icons.pages, color: MistralColors.blue),
              _StatCard(title: 'Pending Testimonials', value: _stats?['testimonials_pending']?.toString() ?? '0', icon: Icons.comment, color: MistralColors.orange),
              _StatCard(title: 'Active Features', value: _stats?['features']?.toString() ?? '0', icon: Icons.star, color: MistralColors.green),
              _StatCard(title: 'Total Visitors', value: _stats?['total_visitors']?.toString() ?? '0', icon: Icons.people, color: MistralColors.blue),
            ],
          ),
          const SizedBox(height: 32),
          Card(
            child: Padding(
              padding: const EdgeInsets.all(24.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('Quick Actions', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 16),
                  Wrap(
                    spacing: 16,
                    runSpacing: 16,
                    children: [
                      // Group 10 (S4): all three chips were dead
                      // (onPressed: () {}). Each now pushes its screen —
                      // the same Navigator.push(MaterialPageRoute(...))
                      // pattern the bookings and dashboard screens use.
                      ActionChip(
                        avatar: const Icon(Icons.settings),
                        label: const Text('Theme Settings'),
                        onPressed: () => Navigator.of(context).push(
                          MaterialPageRoute(builder: (_) => const WebsiteSettingsScreen()),
                        ),
                      ),
                      ActionChip(
                        avatar: const Icon(Icons.note_add),
                        label: const Text('Add New Page'),
                        onPressed: () => Navigator.of(context).push(
                          MaterialPageRoute(builder: (_) => const WebsitePagesScreen()),
                        ),
                      ),
                      ActionChip(
                        avatar: const Icon(Icons.rate_review),
                        label: const Text('Review Testimonials'),
                        onPressed: () => Navigator.of(context).push(
                          MaterialPageRoute(builder: (_) => const WebsiteTestimonialsScreen()),
                        ),
                      ),
                    ],
                  )
                ],
              ),
            ),
          )
        ],
      ),
    );
  }
}

class _StatCard extends StatelessWidget {
  final String title;
  final String value;
  final IconData icon;
  final Color color;

  const _StatCard({required this.title, required this.value, required this.icon, required this.color});

  @override
  Widget build(BuildContext context) {
    return Card(
      elevation: 2,
      child: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(color: color.withAlpha(25), borderRadius: BorderRadius.circular(12)),
              child: Icon(icon, color: color, size: 32),
            ),
            const SizedBox(width: 16),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Text(title, style: const TextStyle(color: MistralColors.muted, fontSize: 14)),
                  const SizedBox(height: 4),
                  Text(value, style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
