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
  bool _isSearching = false;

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
    final q = query.trim();
    if (q.length < 2) {
      setState(() {
        _isSearching = false;
        _searchResults = [];
      });
      return;
    }
    setState(() => _isSearching = true);
    _debounce = Timer(const Duration(milliseconds: 300), () async {
      final provider = context.read<DiscoveryProvider>();
      final results = await provider.searchCities(q);
      if (!mounted) return;
      setState(() {
        _isSearching = false;
        _searchResults = results;
      });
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
        desiredAccuracy: LocationAccuracy.medium,
        timeLimit: const Duration(seconds: 10),
      );
      final provider = context.read<DiscoveryProvider>();

      // 1. Try real reverse geocode first using Google Maps Geocoding API from backend
      final resolved = await provider.reverseGeocode(position.latitude, position.longitude);
      if (resolved != null && resolved['city'] != null && resolved['city'].toString().isNotEmpty) {
        if (!mounted) return;
        _selectCity(resolved['city'].toString());
        return;
      }

      // 2. Fallback to nearest city with coordinates from provider.locations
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
          nearest = loc['city']?.toString() ?? loc['name']?.toString();
        }
      }
      if (nearest != null && nearest.isNotEmpty) {
        if (!mounted) return;
        _selectCity(nearest!);
        return;
      }

      _showLocationNote('Could not resolve your city from GPS coordinates. Please select from the list below.');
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
    if (_isSearching) {
      return const SliverFillRemaining(
        child: Center(
          child: CircularProgressIndicator(),
        ),
      );
    }

    final query = _searchController.text.trim();

    if (_searchResults.isEmpty) {
      return SliverToBoxAdapter(
        child: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
          child: Column(
            children: [
              Card(
                elevation: 0,
                color: theme.colorScheme.primaryContainer.withValues(alpha: 0.3),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                  side: BorderSide(color: theme.colorScheme.primary.withValues(alpha: 0.3)),
                ),
                child: ListTile(
                  leading: CircleAvatar(
                    backgroundColor: theme.colorScheme.primary,
                    child: const Icon(Icons.check, color: Colors.white, size: 20),
                  ),
                  title: Text('Use "$query"', style: const TextStyle(fontWeight: FontWeight.bold)),
                  subtitle: Text('Search all venues & hotels in $query'),
                  trailing: const Icon(Icons.arrow_forward_ios, size: 16),
                  onTap: () => _selectCity(query),
                ),
              ),
              const SizedBox(height: 32),
              const Icon(Icons.location_city, size: 48, color: MistralColors.muted),
              const SizedBox(height: 12),
              Text('No matching pre-indexed cities for "$query"',
                  style: const TextStyle(color: MistralColors.muted)),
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
          final label = city['label']?.toString() ?? '';
          final country = city['country']?.toString() ?? '';
          final vendorCount =
              int.tryParse(city['vendor_count']?.toString() ?? '0') ?? 0;
          final isLocal = city['is_local'] == true;

          return ListTile(
            leading: CircleAvatar(
              backgroundColor: isLocal
                  ? const Color(0xFFFF8204).withValues(alpha: 0.12)
                  : theme.colorScheme.primaryContainer,
              child: Icon(
                isLocal ? Icons.hotel : Icons.location_on_outlined,
                color: isLocal ? const Color(0xFFFF8204) : theme.colorScheme.primary,
                size: 20,
              ),
            ),
            title: Text(name,
                style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 15)),
            subtitle: Text(
              label.isNotEmpty
                  ? (vendorCount > 0 ? '$label · $vendorCount venues' : label)
                  : (vendorCount > 0 ? '$country · $vendorCount venues' : country),
              style: TextStyle(
                fontSize: 12,
                color: isLocal ? const Color(0xFFFF8204) : MistralColors.muted,
              ),
            ),
            trailing: const Icon(Icons.chevron_right, size: 18),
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
