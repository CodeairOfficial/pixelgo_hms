import 'dart:async';
import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../providers/discovery_provider.dart';

class LocationPickerScreen extends StatefulWidget {
  const LocationPickerScreen({super.key});

  @override
  State<LocationPickerScreen> createState() => _LocationPickerScreenState();
}

class _LocationPickerScreenState extends State<LocationPickerScreen> {
  final _searchController = TextEditingController();
  List<Map<String, dynamic>> _searchResults = [];
  Timer? _debounce;
  bool _detecting = false;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<DiscoveryProvider>().fetchLocations();
    });
  }

  @override
  void dispose() {
    _searchController.dispose();
    _debounce?.cancel();
    super.dispose();
  }

  void _onSearchChanged(String query) {
    _debounce?.cancel();
    if (query.trim().length < 2) {
      setState(() => _searchResults = []);
      return;
    }
    _debounce = Timer(const Duration(milliseconds: 400), () async {
      final provider = context.read<DiscoveryProvider>();
      final results = await provider.searchCities(query.trim());
      if (!mounted) return;
      setState(() => _searchResults = results);
    });
  }

  void _selectCity(String city) {
    context.read<DiscoveryProvider>().setCity(city);
    Navigator.of(context).pushReplacementNamed('/guest/home-feed');
  }

  void _useCurrentLocation() {
    setState(() => _detecting = true);
    Future.delayed(const Duration(seconds: 2), () {
      if (!mounted) return;
      setState(() => _detecting = false);
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text(
            'Location detection requires GPS permissions. '
            'Please search or select a city manually.',
          ),
        ),
      );
    });
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<DiscoveryProvider>();
    final isSearching = _searchController.text.trim().length >= 2;
    final theme = Theme.of(context);

    return Scaffold(
      body: SafeArea(
        child: CustomScrollView(
          slivers: [
            SliverAppBar(
              title: const Text('Where are you?'),
              centerTitle: false,
              floating: true,
              snap: true,
            ),
            SliverToBoxAdapter(
              child: Padding(
                padding: const EdgeInsets.symmetric(horizontal: 20),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const SizedBox(height: 8),
                    OutlinedButton.icon(
                      onPressed: _detecting ? null : _useCurrentLocation,
                      icon: _detecting
                          ? const SizedBox(
                              width: 18,
                              height: 18,
                              child:
                                  CircularProgressIndicator(strokeWidth: 2),
                            )
                          : const Icon(Icons.my_location),
                      label: Text(
                        _detecting
                            ? 'Detecting location...'
                            : 'Use Current Location',
                      ),
                      style: OutlinedButton.styleFrom(
                        minimumSize: const Size(double.infinity, 52),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(14),
                        ),
                      ),
                    ),
                    const SizedBox(height: 20),
                    TextField(
                      controller: _searchController,
                      onChanged: _onSearchChanged,
                      decoration: InputDecoration(
                        hintText: 'Search city...',
                        prefixIcon: const Icon(Icons.search),
                        suffixIcon: _searchController.text.isNotEmpty
                            ? IconButton(
                                icon: const Icon(Icons.clear),
                                onPressed: () {
                                  _searchController.clear();
                                  setState(() => _searchResults = []);
                                },
                              )
                            : null,
                        filled: true,
                        fillColor: theme.colorScheme.surfaceContainerHighest
                            .withOpacity(0.5),
                        border: OutlineInputBorder(
                          borderRadius: BorderRadius.circular(14),
                          borderSide: BorderSide.none,
                        ),
                      ),
                    ),
                    const SizedBox(height: 24),
                  ],
                ),
              ),
            ),
            if (isSearching)
              _buildSearchResultsList(theme)
            else
              _buildPopularCitiesList(provider, theme),
          ],
        ),
      ),
    );
  }

  Widget _buildSearchResultsList(ThemeData theme) {
    if (_searchResults.isEmpty) {
      return const SliverFillRemaining(
        child: Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(Icons.location_city, size: 48, color: Colors.grey),
              SizedBox(height: 12),
              Text('No cities found',
                  style: TextStyle(color: Colors.grey)),
            ],
          ),
        ),
      );
    }
    return SliverList(
      delegate: SliverChildBuilderDelegate(
        (context, index) {
          final city = _searchResults[index];
          final name =
              city['name']?.toString() ?? city['city']?.toString() ?? '';
          final country = city['country']?.toString() ?? '';
          final vendorCount =
              city['vendor_count'] ?? city['vendors_count'] ?? 0;
          return ListTile(
            leading: CircleAvatar(
              backgroundColor: theme.colorScheme.primaryContainer,
              child: Icon(Icons.location_city,
                  color: theme.colorScheme.primary),
            ),
            title: Text(name,
                style: const TextStyle(fontWeight: FontWeight.w600)),
            subtitle: Text(
              [country, '$vendorCount venues']
                  .where((s) => s.toString().isNotEmpty)
                  .join(' · '),
            ),
            trailing: const Icon(Icons.chevron_right),
            onTap: () => _selectCity(name),
          );
        },
        childCount: _searchResults.length,
      ),
    );
  }

  Widget _buildPopularCitiesList(DiscoveryProvider provider, ThemeData theme) {
    if (provider.isLoading) {
      return const SliverFillRemaining(
        child: Center(child: CircularProgressIndicator()),
      );
    }
    if (provider.error != null) {
      return SliverFillRemaining(
        child: Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, size: 48, color: Colors.red),
              const SizedBox(height: 12),
              Text(provider.error!, textAlign: TextAlign.center),
              const SizedBox(height: 12),
              ElevatedButton(
                onPressed: provider.fetchLocations,
                child: const Text('Retry'),
              ),
            ],
          ),
        ),
      );
    }
    if (provider.locations.isEmpty) {
      return const SliverFillRemaining(
        child: Center(
          child: Text('No cities available',
              style: TextStyle(color: Colors.grey)),
        ),
      );
    }

    return SliverList(
      delegate: SliverChildBuilderDelegate(
        (context, index) {
          final city = provider.locations[index];
          final name =
              city['name']?.toString() ?? city['city']?.toString() ?? '';
          final country = city['country']?.toString() ?? '';
          final image = city['image']?.toString();
          final vendorCount =
              city['vendor_count'] ?? city['vendors_count'] ?? '';

          return Padding(
            padding:
                const EdgeInsets.symmetric(horizontal: 20, vertical: 4),
            child: Card(
              elevation: 0,
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(14),
                side: BorderSide(
                    color: theme.colorScheme.outlineVariant),
              ),
              child: InkWell(
                borderRadius: BorderRadius.circular(14),
                onTap: () => _selectCity(name),
                child: Padding(
                  padding: const EdgeInsets.all(16),
                  child: Row(
                    children: [
                      ClipRRect(
                        borderRadius: BorderRadius.circular(12),
                        child: image != null && image.isNotEmpty
                            ? Image.network(
                                image,
                                width: 64,
                                height: 64,
                                fit: BoxFit.cover,
                                errorBuilder: (_, __, ___) =>
                                    _cityPlaceholder(theme),
                              )
                            : _cityPlaceholder(theme),
                      ),
                      const SizedBox(width: 16),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              name,
                              style: const TextStyle(
                                fontSize: 17,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                            if (country.isNotEmpty) ...[
                              const SizedBox(height: 4),
                              Text(
                                country,
                                style: TextStyle(
                                  color:
                                      theme.colorScheme.onSurfaceVariant,
                                  fontSize: 13,
                                ),
                              ),
                            ],
                            if (vendorCount.toString().isNotEmpty) ...[
                              const SizedBox(height: 4),
                              Text(
                                '$vendorCount venues',
                                style: TextStyle(
                                  color: theme.colorScheme.primary,
                                  fontSize: 12,
                                  fontWeight: FontWeight.w500,
                                ),
                              ),
                            ],
                          ],
                        ),
                      ),
                      Icon(Icons.chevron_right,
                          color: theme.colorScheme.onSurfaceVariant),
                    ],
                  ),
                ),
              ),
            ),
          );
        },
        childCount: provider.locations.length,
      ),
    );
  }

  Widget _cityPlaceholder(ThemeData theme) {
    return Container(
      width: 64,
      height: 64,
      decoration: BoxDecoration(
        color: theme.colorScheme.primaryContainer,
        borderRadius: BorderRadius.circular(12),
      ),
      child:
          Icon(Icons.location_city, color: theme.colorScheme.primary),
    );
  }
}
