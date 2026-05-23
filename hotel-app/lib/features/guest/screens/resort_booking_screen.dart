import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';
import '../../../../core/config/app_config.dart';

import 'resort_packages_screen.dart';

class ResortBookingScreen extends StatefulWidget {
  const ResortBookingScreen({super.key});

  @override
  State<ResortBookingScreen> createState() => _ResortBookingScreenState();
}

class _ResortBookingScreenState extends State<ResortBookingScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _error;
  List<dynamic> _resorts = [];

  @override
  void initState() {
    super.initState();
    _fetchResorts();
  }

  Future<void> _fetchResorts() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });
    try {
      final response = await _api.get('/resorts');
      if (!mounted) return;
      setState(() {
        _resorts = (response is Map && response['resorts'] is List)
            ? response['resorts']
            : (response is List ? response : []);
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

  String _resortName(Map resort) {
    final fn = resort['firstname']?.toString() ?? '';
    final ln = resort['lastname']?.toString() ?? '';
    final combined = ('$fn $ln').trim();
    return combined.isEmpty ? (resort['name']?.toString() ?? 'Resort') : combined;
  }

  String? _resortImageUrl(Map resort) {
    final raw = resort['image']?.toString();
    if (raw == null || raw.isEmpty) return null;
    if (raw.startsWith('http')) return raw;
    return '${AppConfig.baseDomain}/assets/images/hotel/${resort['id']}/$raw';
  }

  void _openPackages(Map resort) {
    Navigator.push(
      context,
      MaterialPageRoute(
        builder: (_) => ResortPackagesScreen(
          ownerId: resort['id'] as int,
          resortName: _resortName(resort),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Book Resort Packages', style: TextStyle(color: Colors.black87)),
        backgroundColor: Colors.white,
        iconTheme: const IconThemeData(color: Colors.black87),
        elevation: 0,
      ),
      body: _buildBody(),
    );
  }

  Widget _buildBody() {
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }
    if (_error != null) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, color: Colors.red, size: 48),
              const SizedBox(height: 12),
              Text(_error!, textAlign: TextAlign.center, style: const TextStyle(color: Colors.red)),
              const SizedBox(height: 12),
              ElevatedButton(onPressed: _fetchResorts, child: const Text('Retry')),
            ],
          ),
        ),
      );
    }
    if (_resorts.isEmpty) {
      return const Center(child: Text('No resorts available at the moment.'));
    }
    return RefreshIndicator(
      onRefresh: _fetchResorts,
      child: ListView.builder(
        padding: const EdgeInsets.all(16),
        itemCount: _resorts.length,
        itemBuilder: (context, index) {
          final resort = _resorts[index] as Map;
          final imgUrl = _resortImageUrl(resort);
          return Card(
            margin: const EdgeInsets.only(bottom: 16),
            elevation: 3,
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            child: InkWell(
              onTap: () => _openPackages(resort),
              borderRadius: BorderRadius.circular(12),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  SizedBox(
                    height: 150,
                    width: double.infinity,
                    child: imgUrl != null
                        ? Image.network(
                            imgUrl,
                            fit: BoxFit.cover,
                            errorBuilder: (_, __, ___) => Container(
                              color: Colors.teal.shade50,
                              child: const Icon(Icons.pool, size: 48, color: Colors.teal),
                            ),
                          )
                        : Container(
                            color: Colors.teal.shade50,
                            child: const Icon(Icons.pool, size: 48, color: Colors.teal),
                          ),
                  ),
                  Padding(
                    padding: const EdgeInsets.all(16.0),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(_resortName(resort), style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                        const SizedBox(height: 8),
                        const Row(
                          children: [
                            Icon(Icons.pool, size: 16, color: Colors.teal),
                            SizedBox(width: 5),
                            Text('Day Outings & Overnight Packages'),
                          ],
                        ),
                        const SizedBox(height: 12),
                        ElevatedButton(
                          onPressed: () => _openPackages(resort),
                          style: ElevatedButton.styleFrom(
                            backgroundColor: Colors.teal,
                            minimumSize: const Size(double.infinity, 40),
                          ),
                          child: const Text('View Packages', style: TextStyle(color: Colors.white)),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }
}
