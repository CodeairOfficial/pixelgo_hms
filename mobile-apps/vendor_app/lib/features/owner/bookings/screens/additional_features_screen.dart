import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class AdditionalFeaturesScreen extends StatefulWidget {
  const AdditionalFeaturesScreen({super.key});

  @override
  State<AdditionalFeaturesScreen> createState() => _AdditionalFeaturesScreenState();
}

class _AdditionalFeaturesScreenState extends State<AdditionalFeaturesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  Map<String, dynamic> _stats = {};

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      // Fetch overview counts from each pricing area
      final seasonal = await _api.get('/pricing/seasonal');
      final demand = await _api.get('/pricing/demand');
      final discounts = await _api.get('/pricing/discounts');
      final corporate = await _api.get('/pricing/corporate');
      setState(() {
        _stats = {
          'Seasonal Rules': (seasonal['rules']?['total'] ?? seasonal['items']?['total'] ?? 0),
          'Demand Rules': (demand['rules']?['total'] ?? demand['items']?['total'] ?? 0),
          'Discounts': (discounts['items']?['total'] ?? discounts['discounts']?['total'] ?? 0),
          'Corporate Rates': (corporate['items']?['total'] ?? corporate['rates']?['total'] ?? 0),
        };
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Additional Features')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : Padding(
              padding: const EdgeInsets.all(16),
              child: Wrap(
                spacing: 16,
                runSpacing: 16,
                children: _stats.entries.map((e) => Chip(label: Text('${e.key}: ${e.value}'))).toList(),
              ),
            ),
    );
  }
}
