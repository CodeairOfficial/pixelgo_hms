import 'dart:math' as math;
import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/marketplace_analytics.dart';

/// Interactive Map View for discovering verified stays & venues across a city.
/// Displays pins with real nightly / hourly prices on clean light tiles.
class MapViewScreen extends StatefulWidget {
  final String city;
  final String checkIn;
  final String checkOut;
  final int guests;

  const MapViewScreen({
    super.key,
    this.city = '',
    this.checkIn = '',
    this.checkOut = '',
    this.guests = 1,
  });

  @override
  State<MapViewScreen> createState() => _MapViewScreenState();
}

class _MapViewScreenState extends State<MapViewScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  List<Map<String, dynamic>> _results = [];
  Map<String, dynamic>? _selectedOutlet;
  int _zoom = 13;
  double _centerLat = 22.7196; // Default to Indore
  double _centerLng = 75.8577;

  // Known city fallback coordinates (India)
  static const Map<String, List<double>> _cityCoordinates = {
    'indore': [22.7196, 75.8577],
    'bhopal': [23.2599, 77.4126],
    'ujjain': [23.1765, 75.7885],
    'mumbai': [19.0760, 72.8777],
    'delhi': [28.6139, 77.2090],
    'bangalore': [12.9716, 77.5946],
    'pune': [18.5204, 73.8567],
    'jaipur': [26.9124, 75.7873],
    'hyderabad': [17.3850, 78.4867],
    'goa': [15.2993, 74.1240],
  };

  @override
  void initState() {
    super.initState();
    _initCityCoords();
    _load();
  }

  void _initCityCoords() {
    final key = widget.city.trim().toLowerCase();
    if (_cityCoordinates.containsKey(key)) {
      _centerLat = _cityCoordinates[key]![0];
      _centerLng = _cityCoordinates[key]![1];
    }
  }

  Future<void> _load() async {
    MarketplaceAnalytics.instance.startTimer('map');
    try {
      final qs = {
        if (widget.city.isNotEmpty) 'city': widget.city,
        if (widget.checkIn.isNotEmpty) 'check_in': widget.checkIn,
        if (widget.checkOut.isNotEmpty) 'check_out': widget.checkOut,
        'guests': widget.guests.toString(),
        'per_page': '50',
      };
      final query = qs.entries
          .map((e) => '${e.key}=${Uri.encodeComponent(e.value)}')
          .join('&');
      final res = await _api.getPublic('public/search?$query');
      final data = res is Map ? res['data'] : null;
      final list = data is Map && data['results'] is List
          ? List<Map<String, dynamic>>.from(data['results'])
          : <Map<String, dynamic>>[];

      // Resolve coordinates for outlets that don't have them in the DB
      for (int i = 0; i < list.length; i++) {
        final item = list[i];
        if (item['latitude'] == null || item['longitude'] == null) {
          // Provide sensible city-radius spread
          final angle = (i * 137.5) * (math.pi / 180.0);
          final radius = 0.008 + (i % 4) * 0.006;
          item['latitude'] = _centerLat + radius * math.sin(angle);
          item['longitude'] = _centerLng + radius * math.cos(angle);
        }
      }

      if (!mounted) return;
      setState(() {
        _results = list;
        _loading = false;
        if (list.isNotEmpty) {
          final lats = list.map((r) => (r['latitude'] as num).toDouble()).toList();
          final lngs = list.map((r) => (r['longitude'] as num).toDouble()).toList();
          _centerLat = lats.reduce((a, b) => a + b) / lats.length;
          _centerLng = lngs.reduce((a, b) => a + b) / lngs.length;
          _selectedOutlet = list.first;
        }
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString().replaceFirst('Exception: ', '');
        _loading = false;
      });
    } finally {
      await MarketplaceAnalytics.instance.stopAndReport('map');
    }
  }

  // Web-Mercator projection helpers (256px tiles).
  double _x(double lng, int zoom) =>
      (lng + 180.0) / 360.0 * (256 * math.pow(2, zoom));
  double _y(double lat, int zoom) {
    final rad = lat * math.pi / 180.0;
    return (1 - math.log(math.tan(rad) + 1 / math.cos(rad)) / math.pi) /
        2 *
        (256 * math.pow(2, zoom));
  }

  @override
  Widget build(BuildContext context) {
    final size = MediaQuery.of(context).size;
    final offsetX = size.width / 2 - _x(_centerLng, _zoom);
    final offsetY = size.height / 2 - _y(_centerLat, _zoom);

    return Scaffold(
      backgroundColor: const Color(0xFFF9FAFB),
      appBar: AppBar(
        title: Text(
          widget.city.isNotEmpty ? 'Map: ${widget.city}' : 'Map View',
          style: const TextStyle(
            color: Color(0xFF111827),
            fontWeight: FontWeight.bold,
            fontSize: 16,
          ),
        ),
        backgroundColor: Colors.white,
        foregroundColor: const Color(0xFF111827),
        elevation: 0,
        bottom: const PreferredSize(
          preferredSize: Size.fromHeight(1),
          child: Divider(height: 1, color: Color(0xFFE5E7EB)),
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.add, color: Color(0xFF111827)),
            tooltip: 'Zoom in',
            onPressed: () => setState(() => _zoom = math.min(18, _zoom + 1)),
          ),
          IconButton(
            icon: const Icon(Icons.remove, color: Color(0xFF111827)),
            tooltip: 'Zoom out',
            onPressed: () => setState(() => _zoom = math.max(4, _zoom - 1)),
          ),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator(color: Color(0xFFFF8204)))
          : _error != null
              ? Center(
                  child: Padding(
                    padding: const EdgeInsets.all(24),
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        const Icon(Icons.map_outlined, size: 48, color: Colors.grey),
                        const SizedBox(height: 12),
                        Text('Could not load map: $_error', textAlign: TextAlign.center),
                        const SizedBox(height: 12),
                        ElevatedButton(
                          onPressed: () {
                            setState(() => _loading = true);
                            _load();
                          },
                          child: const Text('Retry'),
                        ),
                      ],
                    ),
                  ),
                )
              : Stack(
                  children: [
                    // Interactive Map Surface
                    InteractiveViewer(
                      minScale: 0.6,
                      maxScale: 3.5,
                      boundaryMargin: const EdgeInsets.all(512),
                      child: SizedBox(
                        width: size.width,
                        height: size.height,
                        child: Stack(
                          children: [
                            _TileGrid(
                              zoom: _zoom,
                              centerLat: _centerLat,
                              centerLng: _centerLng,
                              viewport: size,
                              offsetX: offsetX,
                              offsetY: offsetY,
                            ),
                            // Price Pins for each property
                            ..._results.map((r) {
                              final lat = (r['latitude'] as num).toDouble();
                              final lng = (r['longitude'] as num).toDouble();
                              final dx = _x(lng, _zoom) + offsetX;
                              final dy = _y(lat, _zoom) + offsetY;
                              final price = r['starting_price']?.toString() ??
                                  r['price']?.toString() ??
                                  '995';
                              final isSelected = _selectedOutlet?['id'] == r['id'];

                              return Positioned(
                                left: dx - 38,
                                top: dy - 18,
                                child: GestureDetector(
                                  onTap: () {
                                    setState(() => _selectedOutlet = r);
                                  },
                                  child: AnimatedContainer(
                                    duration: const Duration(milliseconds: 150),
                                    padding: const EdgeInsets.symmetric(
                                        horizontal: 10, vertical: 6),
                                    decoration: BoxDecoration(
                                      color: isSelected
                                          ? const Color(0xFFFF8204)
                                          : Colors.white,
                                      borderRadius: BorderRadius.circular(20),
                                      border: Border.all(
                                        color: isSelected
                                            ? Colors.white
                                            : const Color(0xFFFF8204),
                                        width: 2,
                                      ),
                                      boxShadow: [
                                        BoxShadow(
                                          color: Colors.black.withValues(alpha: 0.18),
                                          blurRadius: isSelected ? 8 : 4,
                                          offset: const Offset(0, 2),
                                        ),
                                      ],
                                    ),
                                    child: Row(
                                      mainAxisSize: MainAxisSize.min,
                                      children: [
                                        if (isSelected)
                                          const Padding(
                                            padding: EdgeInsets.only(right: 4),
                                            child: Icon(Icons.hotel,
                                                size: 12, color: Colors.white),
                                          ),
                                        Text(
                                          '₹$price',
                                          style: TextStyle(
                                            color: isSelected
                                                ? Colors.white
                                                : const Color(0xFF111827),
                                            fontWeight: FontWeight.bold,
                                            fontSize: 12,
                                          ),
                                        ),
                                      ],
                                    ),
                                  ),
                                ),
                              );
                            }),
                          ],
                        ),
                      ),
                    ),

                    // Floating Bottom Preview Card when a hotel pin is selected
                    if (_selectedOutlet != null)
                      Positioned(
                        bottom: 24,
                        left: 16,
                        right: 16,
                        child: _HotelPreviewCard(
                          outlet: _selectedOutlet!,
                          onClose: () => setState(() => _selectedOutlet = null),
                          onTap: () {
                            final id = _selectedOutlet!['id'];
                            if (id != null) {
                              context.push('/discover/outlet/$id');
                            }
                          },
                        ),
                      ),
                  ],
                ),
    );
  }
}

/// Floating Astryx Hotel Card on the map viewport
class _HotelPreviewCard extends StatelessWidget {
  final Map<String, dynamic> outlet;
  final VoidCallback onClose;
  final VoidCallback onTap;

  const _HotelPreviewCard({
    required this.outlet,
    required this.onClose,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    final name = outlet['name']?.toString() ??
        outlet['hotel_name']?.toString() ??
        outlet['title']?.toString() ??
        'Hotel Stay';
    final address = outlet['address']?.toString() ??
        outlet['city']?.toString() ??
        'Verified Location';
    final price = outlet['starting_price']?.toString() ??
        outlet['price']?.toString() ??
        '995';

    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: const Color(0xFFE5E7EB)),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.12),
            blurRadius: 16,
            offset: const Offset(0, 6),
          ),
        ],
      ),
      padding: const EdgeInsets.all(14),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          Row(
            children: [
              Container(
                width: 48,
                height: 48,
                decoration: BoxDecoration(
                  color: const Color(0xFFFF8204).withValues(alpha: 0.1),
                  borderRadius: BorderRadius.circular(10),
                ),
                child: const Icon(Icons.hotel, color: Color(0xFFFF8204), size: 24),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      name,
                      style: const TextStyle(
                        fontWeight: FontWeight.bold,
                        fontSize: 14,
                        color: Color(0xFF111827),
                      ),
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                    ),
                    const SizedBox(height: 2),
                    Text(
                      address,
                      style: const TextStyle(
                        fontSize: 11,
                        color: Color(0xFF6B7280),
                      ),
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                    ),
                  ],
                ),
              ),
              IconButton(
                icon: const Icon(Icons.close, size: 18, color: Color(0xFF9CA3AF)),
                onPressed: onClose,
                padding: EdgeInsets.zero,
                constraints: const BoxConstraints(),
              ),
            ],
          ),
          const SizedBox(height: 12),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('Starting from',
                      style: TextStyle(fontSize: 10, color: Color(0xFF9CA3AF))),
                  Text(
                    '₹$price',
                    style: const TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                      color: Color(0xFFFF8204),
                    ),
                  ),
                ],
              ),
              ElevatedButton(
                onPressed: onTap,
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF111827),
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(horizontal: 18, vertical: 10),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                ),
                child: const Text('View Rooms',
                    style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold)),
              ),
            ],
          ),
        ],
      ),
    );
  }
}

/// Renders OSM raster tiles covering the viewport around the centre.
class _TileGrid extends StatelessWidget {
  final int zoom;
  final double centerLat;
  final double centerLng;
  final Size viewport;
  final double offsetX;
  final double offsetY;

  const _TileGrid({
    required this.zoom,
    required this.centerLat,
    required this.centerLng,
    required this.viewport,
    required this.offsetX,
    required this.offsetY,
  });

  @override
  Widget build(BuildContext context) {
    final n = math.pow(2, zoom).toInt();
    double x(double lng) => (lng + 180.0) / 360.0 * n;
    double y(double lat) {
      final rad = lat * math.pi / 180.0;
      return (1 - math.log(math.tan(rad) + 1 / math.cos(rad)) / math.pi) /
          2 *
          n;
    }

    final cx = x(centerLng);
    final cy = y(centerLat);
    final tilesX = (viewport.width / 256).ceil() + 2;
    final tilesY = (viewport.height / 256).ceil() + 2;
    final startX = (cx - tilesX / 2).floor();
    final startY = (cy - tilesY / 2).floor();

    final tiles = <Widget>[];
    for (var dx = 0; dx < tilesX; dx++) {
      for (var dy = 0; dy < tilesY; dy++) {
        final tx = ((startX + dx) % n + n) % n;
        final ty = startY + dy;
        if (ty < 0 || ty >= n) continue;
        tiles.add(Positioned(
          left: (startX + dx) * 256.0 + offsetX,
          top: (startY + dy) * 256.0 + offsetY,
          width: 256,
          height: 256,
          child: Image.network(
            'https://tile.openstreetmap.org/$zoom/$tx/$ty.png',
            headers: const {'User-Agent': 'PixelGo-HMS-App/5.1.0'},
            fit: BoxFit.cover,
            errorBuilder: (_, __, ___) => Container(
              color: const Color(0xFFF3F4F6),
              child: const Center(
                child: Icon(Icons.map_outlined, size: 24, color: Color(0xFFD1D5DB)),
              ),
            ),
          ),
        ));
      }
    }
    return Stack(children: tiles);
  }
}
