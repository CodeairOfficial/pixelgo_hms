import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import '../../../core/api/api_client.dart';

class ResortPackagesScreen extends StatefulWidget {
  final int? ownerId;
  final String? resortName;

  const ResortPackagesScreen({super.key, this.ownerId, this.resortName});

  @override
  State<ResortPackagesScreen> createState() => _ResortPackagesScreenState();
}

class _ResortPackagesScreenState extends State<ResortPackagesScreen>
    with SingleTickerProviderStateMixin {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _error;

  List<dynamic> _resorts = [];
  List<dynamic> _dayOutingPackages = [];
  List<dynamic> _stayPackages = [];
  List<dynamic> _activities = [];

  late TabController _tabController;

  bool get _isResortList => widget.ownerId == null;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
    if (_isResortList) {
      _fetchResorts();
    } else {
      _fetchPackages();
    }
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  Future<void> _fetchResorts() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });
    try {
      final res = await _api.getRaw('/api/resorts');
      if (!mounted) return;
      List<dynamic> resorts = [];
      if (res is Map) {
        if (res['data'] is Map && res['data']['resorts'] is List) {
          resorts = res['data']['resorts'];
        } else if (res['resorts'] is List) {
          resorts = res['resorts'];
        }
      }
      setState(() {
        _resorts = resorts;
        _isLoading = false;
      });
    } catch (e) {
      if (mounted) {
        setState(() {
          _isLoading = false;
          _error = e.toString().replaceFirst('Exception: ', '');
        });
      }
    }
  }

  Future<void> _fetchPackages() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });
    try {
      final res = await _api.getRaw('/api/resorts/${widget.ownerId}/packages');
      if (!mounted) return;
      List<dynamic> packages = [];
      List<dynamic> activities = [];
      if (res is Map) {
        final data = res['data'] is Map ? res['data'] as Map : res;
        packages = data['packages'] is List ? data['packages'] : [];
        activities = data['activities'] is List ? data['activities'] : [];
      }
      setState(() {
        _dayOutingPackages = packages.where((p) => (p as Map)['type'] == 'day_outing').toList();
        _stayPackages = packages.where((p) => (p as Map)['type'] == 'overnight').toList();
        _activities = activities;
        _isLoading = false;
      });
    } catch (e) {
      if (mounted) {
        setState(() {
          _isLoading = false;
          _error = e.toString().replaceFirst('Exception: ', '');
        });
      }
    }
  }

  void _openPackageDetails(Map<String, dynamic> package) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
          borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) => Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(package['name']?.toString() ?? 'Package',
                style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
            const SizedBox(height: 6),
            if (package['timings'] != null)
              Text('Timings: ${package['timings']}', style: const TextStyle(color: Colors.grey)),
            const SizedBox(height: 16),
            if (package['description'] != null) ...[
              const Text('Description',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
              const SizedBox(height: 4),
              Text(package['description'].toString()),
              const SizedBox(height: 16),
            ],
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text('${package['price']} / adult',
                    style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold, color: Colors.teal)),
                ElevatedButton(
                  onPressed: () {
                    Navigator.pop(ctx);
                    context.push('/guest/resort-checkout', extra: {
                      'ownerId': widget.ownerId,
                      'package': package,
                      'activities': _activities,
                    });
                  },
                  style: ElevatedButton.styleFrom(backgroundColor: Colors.teal),
                  child: const Text('Book Now'),
                ),
              ],
            ),
            const SizedBox(height: 12),
          ],
        ),
      ),
    );
  }

  Widget _buildResortList() {
    if (_resorts.isEmpty) {
      return const Center(child: Text('No resorts available'));
    }
    return RefreshIndicator(
      onRefresh: _fetchResorts,
      child: ListView.builder(
        padding: const EdgeInsets.all(16),
        itemCount: _resorts.length,
        itemBuilder: (ctx, i) {
          final owner = _resorts[i] as Map;
          final hotelSetting = owner['hotel_setting'] is Map ? owner['hotel_setting'] as Map : {};
          final name = hotelSetting['hotel_name']?.toString() ??
              hotelSetting['name']?.toString() ??
              owner['fullname']?.toString() ??
              'Resort';
          return Card(
            margin: const EdgeInsets.only(bottom: 12),
            child: ListTile(
              leading: const CircleAvatar(
                backgroundColor: Colors.teal,
                child: Icon(Icons.pool, color: Colors.white),
              ),
              title: Text(name, style: const TextStyle(fontWeight: FontWeight.bold)),
              subtitle: hotelSetting['address'] != null ? Text(hotelSetting['address'].toString()) : null,
              trailing: const Icon(Icons.chevron_right),
              onTap: () => context.push('/guest/resorts/${owner['id']}?name=${Uri.encodeComponent(name)}'),
            ),
          );
        },
      ),
    );
  }

  Widget _buildPackageList(List<dynamic> packages) {
    if (packages.isEmpty) {
      return const Center(child: Text('No packages available.'));
    }
    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: packages.length,
      itemBuilder: (ctx, i) {
        final package = packages[i] as Map;
        return Card(
          margin: const EdgeInsets.only(bottom: 12),
          child: InkWell(
            onTap: () => _openPackageDetails(Map<String, dynamic>.from(package)),
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: Row(
                children: [
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(package['name']?.toString() ?? 'Package',
                            style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                        const SizedBox(height: 6),
                        if (package['timings'] != null)
                          Text(package['timings'].toString(),
                              style: const TextStyle(color: Colors.grey, fontSize: 13)),
                        const SizedBox(height: 8),
                        Text('${package['price']} per adult',
                            style: const TextStyle(color: Colors.teal, fontWeight: FontWeight.bold, fontSize: 16)),
                      ],
                    ),
                  ),
                  const Icon(Icons.arrow_forward_ios, color: Colors.grey, size: 18),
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
    final title = widget.resortName ?? (_isResortList ? 'Resorts' : 'Packages');
    return Scaffold(
      appBar: AppBar(
        title: Text(title),
        bottom: _isResortList
            ? null
            : TabBar(
                controller: _tabController,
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
                        const Icon(Icons.error_outline, color: Colors.red, size: 48),
                        const SizedBox(height: 12),
                        Text(_error!, textAlign: TextAlign.center),
                        const SizedBox(height: 12),
                        ElevatedButton(
                          onPressed: _isResortList ? _fetchResorts : _fetchPackages,
                          child: const Text('Retry'),
                        ),
                      ],
                    ),
                  ),
                )
              : _isResortList
                  ? _buildResortList()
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
