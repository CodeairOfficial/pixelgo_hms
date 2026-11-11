import 'dart:async';

import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import '../search/vendor_grouping.dart';
import '../providers/discovery_provider.dart';
import 'discovery/location_picker_screen.dart';

/// Search results: one row per vendor, never one row per outlet. Mumbai has
/// a single vendor with 10 outlets, so the old outlet list rendered 10
/// near-identical rows. Grouping lives in vendor_grouping.dart (unit-tested).
/// A vendor's outlets are fetched from GET /api/public/vendors/{slug} (the
/// vendors list has no outlet arrays). No hardcoded listings, no prices, no
/// ratings — the list endpoint hardcodes 4.0 server-side, so ratings are
/// never shown.
class GuestSearchScreen extends StatefulWidget {
  const GuestSearchScreen({super.key});

  @override
  State<GuestSearchScreen> createState() => _GuestSearchScreenState();
}

class _GuestSearchScreenState extends State<GuestSearchScreen> {
  static const _moduleLabels = {
    'hotel': 'Hotel',
    'resort': 'Resort',
    'restaurant': 'Restaurant',
    'banquet': 'Banquet',
    'bar': 'Bar',
  };

  bool _loading = false;
  String? _error;
  final List<VendorSearchGroup> _vendors = [];
  final _searchCtrl = TextEditingController();
  Timer? _searchDebounce;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) => _loadResults());
  }

  @override
  void dispose() {
    _searchCtrl.dispose();
    _searchDebounce?.cancel();
    super.dispose();
  }

  void _onSearchChanged(String query) {
    _searchDebounce?.cancel();
    _searchDebounce = Timer(const Duration(milliseconds: 500), () {
      _loadResults(search: query.trim().isEmpty ? null : query.trim());
    });
  }

  Future<void> _loadResults({String? search}) async {
    final provider = context.read<DiscoveryProvider>();
    if (provider.selectedCity.isEmpty) {
      setState(() {
        _loading = false;
        _error = null;
        _vendors.clear();
      });
      return;
    }
    setState(() {
      _loading = true;
      _error = null;
      _vendors.clear();
    });
    try {
      await provider.fetchVendors(search: search);
      final module = provider.activeModule;
      final results = <Map<String, dynamic>>[];
      for (final vendor in provider.vendors) {
        final slug = vendor['slug']?.toString() ?? '';
        if (slug.isEmpty) continue;
        final detail = await provider.fetchVendorDetail(slug);
        if (detail == null) continue;
        final modules = detail['modules'] as List<dynamic>? ?? [];
        for (final mod in modules) {
          if (mod is! Map) continue;
          final code = (mod['module']?.toString() ?? mod['slug']?.toString() ?? '');
          if (module.isNotEmpty && code != module) continue;
          final outlets = mod['outlets'] as List<dynamic>? ?? [];
          for (final outlet in outlets) {
            if (outlet is! Map) continue;
            results.add({
              ...Map<String, dynamic>.from(outlet),
              '_vendor_name': detail['title']?.toString() ?? detail['name']?.toString() ?? '',
              '_vendor_slug': slug,
            });
          }
        }
      }
      if (!mounted) return;
      setState(() {
        _vendors.addAll(groupOutletsByVendor(results));
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString().replaceFirst('Exception: ', '');
        _loading = false;
      });
    }
  }

  void _openVendor(String slug) {
    if (slug.isEmpty) return;
    context.push('/discover/vendor/$slug');
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<DiscoveryProvider>();
    final moduleLabel = provider.activeModule.isEmpty
        ? 'All places'
        : _moduleLabels[provider.activeModule] ?? provider.activeModule;
    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        title: Text(provider.selectedCity.isEmpty ? 'Search' : provider.selectedCity),
        actions: [
          IconButton(
            icon: const Icon(Icons.location_on_outlined),
            tooltip: 'Change city',
            onPressed: () async {
              await Navigator.of(context).push(
                MaterialPageRoute(builder: (_) => const LocationPickerScreen()),
              );
              if (mounted) _loadResults();
            },
          ),
        ],
      ),
      body: provider.selectedCity.isEmpty
          ? _buildNoCity()
          : _loading
              ? const Center(child: CircularProgressIndicator(color: MistralColors.steel950))
              : _error != null
                  ? _buildError()
                  : _vendors.isEmpty
                      ? _buildEmpty(provider, moduleLabel)
                      : _buildResults(provider, moduleLabel),
    );
  }

  Widget _buildNoCity() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.location_city_outlined, size: 48, color: MistralColors.muted),
            const SizedBox(height: 16),
            const Text('Pick a city first', style: MistralType.screen),
            const SizedBox(height: 8),
            const Text('Places are listed by city.', style: MistralType.caption),
            const SizedBox(height: 16),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: () async {
                  await Navigator.of(context).push(
                    MaterialPageRoute(builder: (_) => const LocationPickerScreen()),
                  );
                  if (mounted) _loadResults();
                },
                child: const Text('CHOOSE CITY'),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildError() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.error_outline, size: 48, color: MistralColors.red),
            const SizedBox(height: 16),
            Text(_error!, textAlign: TextAlign.center, style: MistralType.body),
            const SizedBox(height: 16),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(onPressed: _loadResults, child: const Text('RETRY')),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildEmpty(DiscoveryProvider provider, String moduleLabel) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.search_off_outlined, size: 48, color: MistralColors.muted),
            const SizedBox(height: 16),
            Text('No $moduleLabel in ${provider.selectedCity} yet',
                textAlign: TextAlign.center, style: MistralType.screen),
            const SizedBox(height: 8),
            const Text('Try another vertical or city.', style: MistralType.caption),
          ],
        ),
      ),
    );
  }

  Widget _buildResults(DiscoveryProvider provider, String moduleLabel) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Padding(
          padding: const EdgeInsets.fromLTRB(20, 8, 20, 0),
          child: TextField(
            controller: _searchCtrl,
            onChanged: _onSearchChanged,
            textInputAction: TextInputAction.search,
            decoration: InputDecoration(
              hintText: 'Search places or owners in ${provider.selectedCity}',
              prefixIcon: const Icon(Icons.search),
              suffixIcon: _searchCtrl.text.isEmpty
                  ? null
                  : IconButton(
                      icon: const Icon(Icons.clear),
                      onPressed: () {
                        _searchCtrl.clear();
                        _loadResults();
                      },
                    ),
            ),
          ),
        ),
        Padding(
          padding: const EdgeInsets.fromLTRB(20, 12, 20, 12),
          child: Text(
            '${_vendors.length} ${_vendors.length == 1 ? 'vendor' : 'vendors'} · $moduleLabel · ${provider.selectedCity}',
            style: MistralType.caption,
          ),
        ),
        Expanded(
          child: ListView.builder(
            padding: const EdgeInsets.fromLTRB(20, 0, 20, 24),
            itemCount: _vendors.length,
            itemBuilder: (context, index) {
              final vendor = _vendors[index];
              return Padding(
                padding: const EdgeInsets.only(bottom: 12),
                child: Material(
                  color: MistralColors.surface,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                    side: const BorderSide(color: MistralColors.line),
                  ),
                  clipBehavior: Clip.antiAlias,
                  child: InkWell(
                    onTap: () => _openVendor(vendor.slug),
                    child: Padding(
                      padding: const EdgeInsets.all(12),
                      child: Row(
                        children: [
                          ClipRRect(
                            borderRadius: BorderRadius.circular(8),
                            child: Image.asset(
                              'assets/images/vendor_placeholder.png',
                              width: 48,
                              height: 48,
                              fit: BoxFit.cover,
                            ),
                          ),
                          const SizedBox(width: 12),
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(vendor.name,
                                    maxLines: 2,
                                    overflow: TextOverflow.ellipsis,
                                    style: MistralType.card),
                                const SizedBox(height: 4),
                                Text(
                                  '${vendor.outletCount} ${vendor.outletCount == 1 ? 'outlet' : 'outlets'}'
                                  '${vendor.city.isNotEmpty ? ' · ${vendor.city}' : ''}',
                                  maxLines: 1,
                                  overflow: TextOverflow.ellipsis,
                                  style: MistralType.caption,
                                ),
                                if (vendor.moduleCounts.isNotEmpty) ...[
                                  const SizedBox(height: 8),
                                  Wrap(
                                    spacing: 4,
                                    runSpacing: 4,
                                    children: vendor.moduleCounts.entries.map((e) {
                                      return Container(
                                        padding: const EdgeInsets.symmetric(
                                            horizontal: 8, vertical: 4),
                                        decoration: BoxDecoration(
                                          color: MistralColors.bgSoft,
                                          borderRadius: BorderRadius.circular(999),
                                        ),
                                        child: Text(
                                          '${_moduleLabels[e.key] ?? e.key} · ${e.value}',
                                          style: MistralType.chip,
                                        ),
                                      );
                                    }).toList(),
                                  ),
                                ],
                              ],
                            ),
                          ),
                          const Icon(Icons.chevron_right, color: MistralColors.muted),
                        ],
                      ),
                    ),
                  ),
                ),
              );
            },
          ),
        ),
      ],
    );
  }
}
