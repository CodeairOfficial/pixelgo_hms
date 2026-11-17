import 'dart:math' as math;
import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/marketplace_analytics.dart';
import 'package:shared_core/core/utils/marketplace_accessibility.dart';

/// A6: map view with prices on pins.
///
/// No maps SDK is bundled with the app, so this renders real
/// OpenStreetMap raster tiles (tile.openstreetmap.org) in an
/// InteractiveViewer and positions price pins by projecting each
/// outlet's latitude/longitude. Pins are real search results with real
/// prices; outlets without coordinates are listed below the map
/// instead of being dropped silently.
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
  int _zoom = 12;
  double _centerLat = 21.1458; // Durg, fallback centre
  double _centerLng = 81.2789;

  @override
  void initState() {
    super.initState();
    _load();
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
      if (!mounted) return;
      setState(() {
        _results = list;
        _loading = false;
      });
      final withCoords = list.where((r) =>
          r['latitude'] != null && r['longitude'] != null).toList();
      if (withCoords.isNotEmpty) {
        final lats = withCoords
            .map((r) => (r['latitude'] as num).toDouble())
            .toList();
        final lngs = withCoords
            .map((r) => (r['longitude'] as num).toDouble())
            .toList();
        setState(() {
          _centerLat =
              lats.reduce((a, b) => a + b) / lats.length;
          _centerLng =
              lngs.reduce((a, b) => a + b) / lngs.length;
        });
      }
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
    final withCoords = _results
        .where((r) => r['latitude'] != null && r['longitude'] != null)
        .toList();
    final withoutCoords =
        _results.where((r) => r['latitude'] == null).toList();
    final size = MediaQuery.of(context).size;
    // World offset so the centre lat/lng sits in the middle of the
    // viewport: every tile and pin is positioned relative to it.
    final offsetX = size.width / 2 - _x(_centerLng, _zoom);
    final offsetY = size.height / 2 - _y(_centerLat, _zoom);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Map view'),
        backgroundColor: MarketplaceAccessibility.ink,
        foregroundColor: Colors.white,
        actions: [
          Semantics(
            button: true,
            label: 'Zoom in',
            child: IconButton(
              icon: const Icon(Icons.add),
              onPressed: () => setState(() => _zoom = math.min(18, _zoom + 1)),
            ),
          ),
          Semantics(
            button: true,
            label: 'Zoom out',
            child: IconButton(
              icon: const Icon(Icons.remove),
              onPressed: () => setState(() => _zoom = math.max(3, _zoom - 1)),
            ),
          ),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _error != null
              ? Center(child: Text('Could not load map: $_error'))
              : Column(
                  children: [
                    Expanded(
                      child: InteractiveViewer(
                        minScale: 0.5,
                        maxScale: 4,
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
                              ...withCoords.map((r) {
                                final lat =
                                    (r['latitude'] as num).toDouble();
                                final lng =
                                    (r['longitude'] as num).toDouble();
                                final dx = _x(lng, _zoom) + offsetX;
                                final dy = _y(lat, _zoom) + offsetY;
                                final price =
                                    r['starting_price']?.toString() ?? '—';
                                return Positioned(
                                  left: dx - 34,
                                  top: dy - 18,
                                  child: Semantics(
                                    button: true,
                                    label:
                                        '${r['name']}, starting at $price rupees per night',
                                    child: GestureDetector(
                                      onTap: () => context.push(
                                          '/discover/outlet/${r['id']}'),
                                      child: Container(
                                        constraints: const BoxConstraints(
                                            minHeight: 36, minWidth: 68),
                                        padding: const EdgeInsets.symmetric(
                                            horizontal: 10, vertical: 8),
                                        decoration: BoxDecoration(
                                          color: MarketplaceAccessibility.ink,
                                          borderRadius:
                                              BorderRadius.circular(18),
                                          border: Border.all(
                                              color: MarketplaceAccessibility
                                                  .mistralOrange,
                                              width: 2),
                                        ),
                                        child: Text(
                                          '₹$price',
                                          textAlign: TextAlign.center,
                                          style: const TextStyle(
                                              color: Colors.white,
                                              fontWeight: FontWeight.bold,
                                              fontSize: 13),
                                        ),
                                      ),
                                    ),
                                  ),
                                );
                              }),
                            ],
                          ),
                        ),
                      ),
                    ),
                    if (withoutCoords.isNotEmpty)
                      Container(
                        width: double.infinity,
                        color: MistralColors.bgSoft,
                        padding: const EdgeInsets.symmetric(
                            horizontal: 16, vertical: 10),
                        child: Text(
                          '${withoutCoords.length} result(s) have no map location and are not shown as pins.',
                          style: const TextStyle(fontSize: 13),
                        ),
                      ),
                  ],
                ),
    );
  }
}

/// Renders the OSM tiles covering the viewport around the centre.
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
            fit: BoxFit.cover,
            errorBuilder: (_, _, _) =>
                Container(color: MistralColors.bgTert),
          ),
        ));
      }
    }
    return Stack(children: tiles);
  }
}
