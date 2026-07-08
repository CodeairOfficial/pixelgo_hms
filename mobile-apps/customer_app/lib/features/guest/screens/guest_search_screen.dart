import 'dart:async';
import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:intl/intl.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/config/app_config.dart';

class GuestSearchScreen extends StatefulWidget {
  const GuestSearchScreen({super.key});

  @override
  State<GuestSearchScreen> createState() => _GuestSearchScreenState();
}

class _GuestSearchScreenState extends State<GuestSearchScreen> {
  final ApiClient _api = ApiClient();
  final TextEditingController _cityCtrl = TextEditingController();
  final _dateFmt = DateFormat('yyyy-MM-dd');

  Timer? _debounce;
  List<dynamic> _citySuggestions = [];
  Map<String, dynamic>? _selectedCity;

  DateTime? _checkIn;
  DateTime? _checkOut;
  int _adults = 2;
  int _children = 0;
  int _rooms = 1;

  bool _searching = false;
  String? _error;
  List<dynamic> _results = [];
  bool _hasSearched = false;

  @override
  void dispose() {
    _debounce?.cancel();
    _cityCtrl.dispose();
    super.dispose();
  }

  void _onCityChanged(String value) {
    _debounce?.cancel();
    if (value.trim().length < 2) {
      setState(() => _citySuggestions = []);
      return;
    }
    _debounce = Timer(const Duration(milliseconds: 350), () => _fetchCities(value.trim()));
  }

  Future<void> _fetchCities(String keyword) async {
    try {
      final res = await _api.getRaw('/api/search-cities', query: {'keywords': keyword});
      if (!mounted) return;
      setState(() {
        _citySuggestions = (res is Map && res['cities'] is Map && res['cities']['data'] is List)
            ? res['cities']['data']
            : (res is Map && res['cities'] is List ? res['cities'] : []);
      });
    } catch (_) {
      if (mounted) setState(() => _citySuggestions = []);
    }
  }

  Future<void> _pickDateRange() async {
    final now = DateTime.now();
    final range = await showDateRangePicker(
      context: context,
      firstDate: now,
      lastDate: now.add(const Duration(days: 365)),
      initialDateRange: _checkIn != null && _checkOut != null
          ? DateTimeRange(start: _checkIn!, end: _checkOut!)
          : DateTimeRange(start: now, end: now.add(const Duration(days: 1))),
    );
    if (range != null) {
      setState(() {
        _checkIn = range.start;
        _checkOut = range.end;
      });
    }
  }

  Future<void> _pickGuests() async {
    await showModalBottomSheet(
      context: context,
      builder: (ctx) {
        return StatefulBuilder(builder: (ctx, setLocal) {
          Widget counter(String label, int value, VoidCallback onMinus, VoidCallback onPlus) {
            return Padding(
              padding: const EdgeInsets.symmetric(vertical: 8),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(label, style: const TextStyle(fontSize: 16)),
                  Row(
                    children: [
                      IconButton(icon: const Icon(Icons.remove_circle_outline), onPressed: onMinus),
                      SizedBox(width: 32, child: Text('$value', textAlign: TextAlign.center)),
                      IconButton(icon: const Icon(Icons.add_circle_outline), onPressed: onPlus),
                    ],
                  ),
                ],
              ),
            );
          }

          return Padding(
            padding: const EdgeInsets.all(20),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                const Text('Guests & Rooms', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 16),
                counter('Rooms', _rooms,
                    () => setLocal(() => _rooms = (_rooms - 1).clamp(1, 10)),
                    () => setLocal(() => _rooms = (_rooms + 1).clamp(1, 10))),
                counter('Adults', _adults,
                    () => setLocal(() => _adults = (_adults - 1).clamp(1, 20)),
                    () => setLocal(() => _adults = (_adults + 1).clamp(1, 20))),
                counter('Children', _children,
                    () => setLocal(() => _children = (_children - 1).clamp(0, 10)),
                    () => setLocal(() => _children = (_children + 1).clamp(0, 10))),
                const SizedBox(height: 12),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    onPressed: () {
                      setState(() {});
                      Navigator.pop(ctx);
                    },
                    child: const Text('Done'),
                  ),
                ),
              ],
            ),
          );
        });
      },
    );
  }

  Future<void> _submitSearch() async {
    if (_selectedCity == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Pick a city to search')),
      );
      return;
    }
    if (_checkIn == null || _checkOut == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Pick check-in and check-out dates')),
      );
      return;
    }

    setState(() {
      _searching = true;
      _error = null;
      _hasSearched = true;
    });

    final adultPerRoom = (_adults / _rooms).ceil();
    final childPerRoom = _rooms > 0 ? (_children / _rooms).floor() : 0;

    final query = <String, String>{
      'city_id': _selectedCity!['id'].toString(),
      'check_in': _dateFmt.format(_checkIn!),
      'checkout': _dateFmt.format(_checkOut!),
    };
    for (var i = 0; i < _rooms; i++) {
      query['rooms[$i][total_adult]'] = adultPerRoom.toString();
      query['rooms[$i][total_child]'] = childPerRoom.toString();
    }

    try {
      final res = await _api.getRaw('/api/hotel/search', query: query);
      if (!mounted) return;
      List<dynamic> hotels = [];
      if (res is Map) {
        if (res['hotels'] is Map && res['hotels']['data'] is List) {
          hotels = res['hotels']['data'];
        } else if (res['hotels'] is List) {
          hotels = res['hotels'];
        } else if (res['data'] is List) {
          hotels = res['data'];
        }
      }
      setState(() {
        _results = hotels;
        _searching = false;
      });
    } catch (e) {
      if (mounted) {
        setState(() {
          _searching = false;
          _error = e.toString().replaceFirst('Exception: ', '');
        });
      }
    }
  }

  String _formatDates() {
    if (_checkIn == null || _checkOut == null) return 'Select dates';
    return '${DateFormat('d MMM').format(_checkIn!)} → ${DateFormat('d MMM').format(_checkOut!)}';
  }

  String _formatGuests() => '$_rooms room${_rooms > 1 ? 's' : ''} · $_adults adult${_adults > 1 ? 's' : ''}'
      '${_children > 0 ? ' · $_children child${_children > 1 ? 'ren' : ''}' : ''}';

  Widget _buildResultCard(Map<String, dynamic> hotel) {
    final setting = hotel['hotel_setting'] is Map ? hotel['hotel_setting'] as Map : {};
    final name = setting['hotel_name']?.toString() ?? hotel['fullname']?.toString() ?? 'Hotel';
    final image = setting['hotel_image']?.toString();
    final minFare = hotel['minimum_fare'];
    final imageUrl = (image != null && image.isNotEmpty)
        ? '${AppConfig.baseDomain}/assets/images/hotel/${hotel['id']}/$image'
        : null;

    return Card(
      margin: const EdgeInsets.symmetric(vertical: 8, horizontal: 16),
      clipBehavior: Clip.antiAlias,
      child: InkWell(
        onTap: () => context.push('/guest/hotel/${hotel['id']}'),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            SizedBox(
              height: 160,
              child: imageUrl != null
                  ? Image.network(imageUrl, fit: BoxFit.cover,
                      errorBuilder: (_, __, ___) => Container(
                        color: Colors.grey.shade200,
                        child: const Icon(Icons.hotel, size: 48, color: Colors.grey),
                      ))
                  : Container(
                      color: Colors.grey.shade200,
                      child: const Icon(Icons.hotel, size: 48, color: Colors.grey),
                    ),
            ),
            Padding(
              padding: const EdgeInsets.all(12),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(name, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                  if (setting['address'] != null) ...[
                    const SizedBox(height: 4),
                    Text(setting['address'].toString(),
                        maxLines: 1, overflow: TextOverflow.ellipsis,
                        style: TextStyle(color: Colors.grey.shade700, fontSize: 13)),
                  ],
                  const SizedBox(height: 8),
                  if (minFare != null)
                    Text('From $minFare / night',
                        style: const TextStyle(fontWeight: FontWeight.w600, color: Colors.blue)),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Search Hotels'), elevation: 0),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              children: [
                TextField(
                  controller: _cityCtrl,
                  onChanged: _onCityChanged,
                  decoration: InputDecoration(
                    hintText: 'City or destination',
                    prefixIcon: const Icon(Icons.location_on_outlined),
                    border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
                    filled: true,
                    fillColor: Colors.grey.shade50,
                    suffixIcon: _selectedCity != null
                        ? IconButton(
                            icon: const Icon(Icons.check_circle, color: Colors.green),
                            onPressed: () => setState(() {
                              _selectedCity = null;
                              _cityCtrl.clear();
                              _citySuggestions = [];
                            }),
                          )
                        : null,
                  ),
                ),
                if (_citySuggestions.isNotEmpty && _selectedCity == null)
                  Container(
                    constraints: const BoxConstraints(maxHeight: 200),
                    decoration: BoxDecoration(
                      border: Border.all(color: Colors.grey.shade300),
                      borderRadius: BorderRadius.circular(8),
                    ),
                    margin: const EdgeInsets.only(top: 4),
                    child: ListView.builder(
                      shrinkWrap: true,
                      itemCount: _citySuggestions.length,
                      itemBuilder: (ctx, i) {
                        final city = _citySuggestions[i] as Map;
                        final country = city['country'] is Map ? city['country']['name'] : '';
                        return ListTile(
                          dense: true,
                          leading: const Icon(Icons.location_city, size: 18),
                          title: Text(city['name']?.toString() ?? ''),
                          subtitle: country != null && country.toString().isNotEmpty ? Text(country.toString()) : null,
                          onTap: () => setState(() {
                            _selectedCity = Map<String, dynamic>.from(city);
                            _cityCtrl.text = city['name']?.toString() ?? '';
                            _citySuggestions = [];
                          }),
                        );
                      },
                    ),
                  ),
                const SizedBox(height: 12),
                Row(
                  children: [
                    Expanded(
                      child: OutlinedButton.icon(
                        onPressed: _pickDateRange,
                        icon: const Icon(Icons.calendar_today, size: 18),
                        label: Text(_formatDates()),
                      ),
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: OutlinedButton.icon(
                        onPressed: _pickGuests,
                        icon: const Icon(Icons.person, size: 18),
                        label: Text(_formatGuests(), overflow: TextOverflow.ellipsis),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton.icon(
                    onPressed: _searching ? null : _submitSearch,
                    icon: _searching
                        ? const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                        : const Icon(Icons.search),
                    label: Text(_searching ? 'Searching…' : 'Search'),
                  ),
                ),
              ],
            ),
          ),
          Expanded(child: _buildResultsArea()),
        ],
      ),
    );
  }

  Widget _buildResultsArea() {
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
              ElevatedButton(onPressed: _submitSearch, child: const Text('Retry')),
            ],
          ),
        ),
      );
    }
    if (!_hasSearched) {
      return const Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.search, size: 64, color: Colors.grey),
            SizedBox(height: 16),
            Text('Pick a city and dates to find hotels', style: TextStyle(color: Colors.grey, fontSize: 15)),
          ],
        ),
      );
    }
    if (_searching) {
      return const Center(child: CircularProgressIndicator());
    }
    if (_results.isEmpty) {
      return const Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.hotel_outlined, size: 64, color: Colors.grey),
            SizedBox(height: 16),
            Text('No hotels match your criteria', style: TextStyle(color: Colors.grey, fontSize: 15)),
          ],
        ),
      );
    }
    return ListView.builder(
      itemCount: _results.length,
      itemBuilder: (ctx, i) => _buildResultCard(_results[i] as Map<String, dynamic>),
    );
  }
}
