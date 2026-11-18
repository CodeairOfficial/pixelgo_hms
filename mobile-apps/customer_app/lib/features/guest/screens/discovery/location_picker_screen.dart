import 'dart:async';
import 'dart:math' as math;
import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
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
    // Home/search screens watch the provider, so they refetch on their own.
    Navigator.of(context).pop();
  }

  // S4-10: real GPS via geolocator, matched to the nearest city the
  // backend serves (locations carry average outlet coordinates). On
  // denial / no service / no city with coordinates, the screen says so
  // honestly instead of pretending to detect anything.
  bool _locating = false;

  Future<void> _useCurrentLocation() async {
    if (_locating) return;
    setState(() => _locating = true);
    try {
      final serviceOn = await Geolocator.isLocationServiceEnabled();
      if (!serviceOn) {
        _showLocationNote('Location services are off. Please turn them on, or pick a city manually.');
        return;
      }
      var permission = await Geolocator.checkPermission();
      if (permission == LocationPermission.denied) {
        permission = await Geolocator.requestPermission();
      }
      if (permission == LocationPermission.denied ||
          permission == LocationPermission.deniedForever) {
        _showLocationNote('Location permission is off. Please pick a city manually, or enable it in Settings.');
        return;
      }
      final position = await Geolocator.getCurrentPosition(
        locationSettings: const LocationSettings(accuracy: LocationAccuracy.city),
      );
      final provider = context.read<DiscoveryProvider>();
      if (provider.locations.isEmpty) await provider.fetchLocations();
      String? nearest;
      var nearestKm = double.infinity;
      for (final loc in provider.locations) {
        final lat = (loc['latitude'] as num?)?.toDouble();
        final lng = (loc['longitude'] as num?)?.toDouble();
        if (lat == null || lng == null) continue;
        final km = Geolocator.distanceBetween(position.latitude, position.longitude, lat, lng) / 1000;
        if (km < nearestKm) {
          nearestKm = km;
          nearest = loc['city']?.toString();
        }
      }
      if (nearest == null || nearest.isEmpty) {
        _showLocationNote('No nearby city with stays was found. Please pick a city manually.');
        return;
      }
      if (!mounted) return;
      _selectCity(nearest);
    } catch (e) {
      _showLocationNote('Could not detect your location. Please pick a city manually.');
    } finally {
      if (mounted) setState(() => _locating = false);
    }
  }

  void _showLocationNote(String message) {
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(message)));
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
                      onPressed: _locating ? null : _useCurrentLocation,
                      icon: _locating
                          ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2))
                          : const Icon(Icons.my_location),
                      label: Text(_locating ? 'Detecting…' : 'Use Current Location'),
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
              Icon(Icons.location_city, size: 48, color: MistralColors.muted),
              SizedBox(height: 12),
              Text('No cities found',
                  style: TextStyle(color: MistralColors.muted)),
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
              const Icon(Icons.error_outline, size: 48, color: MistralColors.red),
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
              style: TextStyle(color: MistralColors.muted)),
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
