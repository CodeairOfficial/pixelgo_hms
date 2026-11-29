import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

import 'banquet_booking_screen.dart';

/// Guest-facing venue discovery for banquet booking. Replaces the previous
/// `BanquetBookingScreen(venue: {})` empty-map entry point that surfaced from
/// `booking_options_screen.dart:93`.
///
/// Backend route: `GET /api/user/banquets/venues` → `{venues: [...]}` of
/// active EventVenue rows (any vendor). Tapping a card hands a fully-formed
/// venue map (including id, name, capacity, hourly_rate, daily_rate, type)
/// to BanquetBookingScreen.
class BanquetVenuesScreen extends StatefulWidget {
  const BanquetVenuesScreen({super.key});

  @override
  State<BanquetVenuesScreen> createState() => _BanquetVenuesScreenState();
}

class _BanquetVenuesScreenState extends State<BanquetVenuesScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _error;
  List<dynamic> _venues = [];

  @override
  void initState() {
    super.initState();
    _fetchVenues();
  }

  Future<void> _fetchVenues() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final res = await _api.get('/user/banquets/venues');
      if (!mounted) return;
      setState(() {
        _venues = res['venues'] is List ? List<dynamic>.from(res['venues']) : [];
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString();
        _loading = false;
      });
    }
  }

  String _typeLabel(String? t) {
    switch (t) {
      case 'banquet':
        return 'Banquet Hall';
      case 'lawn':
        return 'Lawn / Garden';
      case 'meeting_room':
        return 'Meeting Room';
      default:
        return t ?? 'Venue';
    }
  }

  IconData _typeIcon(String? t) {
    switch (t) {
      case 'lawn':
        return Icons.park;
      case 'meeting_room':
        return Icons.meeting_room;
      default:
        return Icons.celebration;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Banquet Halls & Lawns'),
        backgroundColor: MistralColors.sky,
        foregroundColor: Colors.white,
      ),
      body: RefreshIndicator(
        onRefresh: _fetchVenues,
        child: _loading
            ? const Center(child: CircularProgressIndicator())
            : _error != null
                ? Center(
                    child: Padding(
                      padding: const EdgeInsets.all(24),
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
                          const SizedBox(height: 12),
                          Text('Failed to load venues: $_error', textAlign: TextAlign.center),
                          const SizedBox(height: 12),
                          ElevatedButton.icon(
                            icon: const Icon(Icons.refresh),
                            label: const Text('Retry'),
                            onPressed: _fetchVenues,
                          ),
                        ],
                      ),
                    ),
                  )
                : _venues.isEmpty
                    ? ListView(
                        physics: const AlwaysScrollableScrollPhysics(),
                        padding: const EdgeInsets.all(24),
                        children: const [
                          SizedBox(height: 80),
                          Icon(Icons.celebration_outlined, size: 64, color: MistralColors.muted),
                          SizedBox(height: 12),
                          Center(child: Text('No banquet venues available right now.')),
                        ],
                      )
                    : ListView.builder(
                        physics: const AlwaysScrollableScrollPhysics(),
                        padding: const EdgeInsets.all(12),
                        itemCount: _venues.length,
                        itemBuilder: (context, i) {
                          final v = Map<String, dynamic>.from(_venues[i] as Map);
                          final type = v['type']?.toString();
                          final capacity = v['capacity'];
                          final hourly = v['hourly_rate'];
                          final daily = v['daily_rate'];
                          return Card(
                            elevation: 2,
                            margin: const EdgeInsets.symmetric(vertical: 8),
                            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                            child: InkWell(
                              borderRadius: BorderRadius.circular(12),
                              onTap: () => Navigator.push(
                                context,
                                MaterialPageRoute(
                                  builder: (_) => BanquetBookingScreen(venue: v),
                                ),
                              ),
                              child: Padding(
                                padding: const EdgeInsets.all(16),
                                child: Row(
                                  children: [
                                    Container(
                                      width: 56,
                                      height: 56,
                                      decoration: BoxDecoration(
                                        color: MistralColors.sky,
                                        borderRadius: BorderRadius.circular(12),
                                      ),
                                      child: Icon(_typeIcon(type), color: MistralColors.blue, size: 28),
                                    ),
                                    const SizedBox(width: 16),
                                    Expanded(
                                      child: Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          Text(
                                            v['name']?.toString() ?? 'Venue',
                                            style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                                          ),
                                          const SizedBox(height: 4),
                                          Text(_typeLabel(type),
                                              style: TextStyle(color: MistralColors.ink2, fontSize: 12)),
                                          const SizedBox(height: 6),
                                          Wrap(
                                            spacing: 8,
                                            children: [
                                              if (capacity != null)
                                                Chip(
                                                  label: Text('Up to $capacity',
                                                      style: const TextStyle(fontSize: 11)),
                                                  padding: EdgeInsets.zero,
                                                  materialTapTargetSize: MaterialTapTargetSize.shrinkWrap,
                                                ),
                                              if (hourly != null && (hourly is num ? hourly > 0 : true))
                                                Chip(
                                                  label: Text('₹$hourly/hr',
                                                      style: const TextStyle(fontSize: 11)),
                                                  padding: EdgeInsets.zero,
                                                  materialTapTargetSize: MaterialTapTargetSize.shrinkWrap,
                                                ),
                                              if (daily != null && (daily is num ? daily > 0 : true))
                                                Chip(
                                                  label: Text('₹$daily/day',
                                                      style: const TextStyle(fontSize: 11)),
                                                  padding: EdgeInsets.zero,
                                                  materialTapTargetSize: MaterialTapTargetSize.shrinkWrap,
                                                ),
                                            ],
                                          ),
                                        ],
                                      ),
                                    ),
                                    const Icon(Icons.chevron_right, color: MistralColors.muted),
                                  ],
                                ),
                              ),
                            ),
                          );
                        },
                      ),
      ),
    );
  }
}
