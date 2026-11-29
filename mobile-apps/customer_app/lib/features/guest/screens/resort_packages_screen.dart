import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'resort_checkout_screen.dart';

class ResortPackagesScreen extends StatefulWidget {
  final int ownerId;
  final String resortName;

  const ResortPackagesScreen({Key? key, required this.ownerId, required this.resortName}) : super(key: key);

  @override
  State<ResortPackagesScreen> createState() => _ResortPackagesScreenState();
}

class _ResortPackagesScreenState extends State<ResortPackagesScreen> with SingleTickerProviderStateMixin {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _error;
  List<dynamic> _dayOutingPackages = [];
  List<dynamic> _stayPackages = [];
  List<dynamic> _activities = [];
  late TabController _tabController;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
    _fetchPackages();
  }

  // S4-30: a failed fetch shows an error with Retry instead of an
  // empty "No packages available" that looks like the resort has none.
  Future<void> _fetchPackages() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });
    try {
      final response = await _api.get('/resorts/${widget.ownerId}/packages');
      if (mounted) {
        setState(() {
          final packages = response['packages'] as List<dynamic>? ?? [];
          _dayOutingPackages = packages.where((p) => p['type'] == 'day_outing').toList();
          _stayPackages = packages.where((p) => p['type'] == 'overnight').toList();
          _activities = response['activities'] as List<dynamic>? ?? [];
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _error = e.toString().replaceFirst('Exception: ', '');
          _isLoading = false;
        });
      }
    }
  }

  void _openPackageDetails(Map<String, dynamic> package) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (context) {
        return Padding(
          padding: const EdgeInsets.all(24.0),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(package['name'], style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
              const SizedBox(height: 10),
              Text('Timings: ${package['timings'] ?? 'N/A'}', style: const TextStyle(color: MistralColors.muted)),
              const SizedBox(height: 20),
              const Text('Description', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
              const SizedBox(height: 5),
              Text(package['description'] ?? 'No description available.'),
              const SizedBox(height: 20),
              if (package['inclusions'] != null && package['inclusions'] is List && package['inclusions'].isNotEmpty) ...[
                const Text('Inclusions', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 5),
                ...List.generate(package['inclusions'].length, (index) {
                  return Padding(
                    padding: const EdgeInsets.only(bottom: 4.0),
                    child: Row(
                      children: [
                        const Icon(Icons.check_circle, color: MistralColors.green, size: 18),
                        const SizedBox(width: 8),
                        Expanded(child: Text(package['inclusions'][index])),
                      ],
                    ),
                  );
                }),
                const SizedBox(height: 20),
              ],
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text('₹${package['price']}', style: const TextStyle(fontSize: 26, fontWeight: FontWeight.bold, color: MistralColors.orange)),
                  ElevatedButton(
                    onPressed: () {
                      Navigator.pop(context);
                      Navigator.push(
                        context,
                        MaterialPageRoute(
                          builder: (_) => ResortCheckoutScreen(
                            ownerId: widget.ownerId,
                            package: package,
                            activities: _activities,
                          ),
                        ),
                      );
                    },
                    style: ElevatedButton.styleFrom(
                      backgroundColor: MistralColors.orange,
                      foregroundColor: Colors.black,
                      padding: const EdgeInsets.symmetric(horizontal: 32, vertical: 12),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    ),
                    child: const Text('Book Now', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                  ),
                ],
              ),
              const SizedBox(height: 20),
            ],
          ),
        );
      },
    );
  }

  Widget _buildPackageList(List<dynamic> packages) {
    if (packages.isEmpty) {
      return const Center(child: Text('No packages available.'));
    }

    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: packages.length,
      itemBuilder: (context, index) {
        final package = packages[index];
        return Card(
          elevation: 2,
          margin: const EdgeInsets.only(bottom: 16),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
          child: InkWell(
            onTap: () => _openPackageDetails(package),
            borderRadius: BorderRadius.circular(12),
            child: Padding(
              padding: const EdgeInsets.all(16.0),
              child: Row(
                children: [
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(package['name'], style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                        const SizedBox(height: 8),
                        Text(package['timings'] ?? 'Flexible Timings', style: const TextStyle(color: MistralColors.muted, fontSize: 13)),
                        const SizedBox(height: 12),
                        Text('₹${package['price']} per adult', style: const TextStyle(color: MistralColors.orange, fontWeight: FontWeight.bold, fontSize: 16)),
                      ],
                    ),
                  ),
                  const Icon(Icons.arrow_forward_ios, color: MistralColors.muted, size: 18),
                ],
              ),
            ),
          ),
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(widget.resortName, style: const TextStyle(color: MistralColors.ink2)),
        backgroundColor: MistralColors.surface,
        iconTheme: const IconThemeData(color: MistralColors.ink2),
        elevation: 0,
        bottom: TabBar(
          controller: _tabController,
          labelColor: MistralColors.orange,
          unselectedLabelColor: MistralColors.muted,
          indicatorColor: MistralColors.orange,
          tabs: const [
            Tab(text: 'Day Outings'),
            Tab(text: 'Stay Packages'),
          ],
        ),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(
                  child: Padding(
                    padding: const EdgeInsets.all(24),
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        const Icon(Icons.error_outline, size: 48, color: MistralColors.red),
                        const SizedBox(height: 12),
                        Text('Could not load packages: $_error', textAlign: TextAlign.center),
                        const SizedBox(height: 12),
                        ElevatedButton.icon(
                          icon: const Icon(Icons.refresh),
                          label: const Text('Retry'),
                          onPressed: _fetchPackages,
                        ),
                      ],
                    ),
                  ),
                )
              : TabBarView(
              controller: _tabController,
              children: [
                _buildPackageList(_dayOutingPackages),
                _buildPackageList(_stayPackages),
              ],
            ),
    );
  }
}
