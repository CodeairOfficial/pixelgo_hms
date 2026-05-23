import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import '../../../core/api/api_client.dart';
import '../../../core/config/app_config.dart';

class HotelDetailScreen extends StatefulWidget {
  final int hotelId;
  final String? checkIn;
  final String? checkOut;
  final int? adults;
  final int? children;
  final int? rooms;

  const HotelDetailScreen({
    super.key,
    required this.hotelId,
    this.checkIn,
    this.checkOut,
    this.adults,
    this.children,
    this.rooms,
  });

  @override
  State<HotelDetailScreen> createState() => _HotelDetailScreenState();
}

class _HotelDetailScreenState extends State<HotelDetailScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _error;
  Map<String, dynamic> _hotel = {};
  Map<String, dynamic> _setting = {};
  List<dynamic> _roomTypes = [];
  List<dynamic> _facilities = [];
  List<dynamic> _amenities = [];
  List<dynamic> _coverPhotos = [];
  String _roomTypeImageUrl = '';

  @override
  void initState() {
    super.initState();
    _fetchHotelDetails();
  }

  Future<void> _fetchHotelDetails() async {
    setState(() {
      _isLoading = true;
      _error = null;
    });
    try {
      final query = <String, String>{};
      if (widget.checkIn != null && widget.checkOut != null) {
        query['check_in'] = widget.checkIn!;
        query['checkout'] = widget.checkOut!;
        final roomCount = widget.rooms ?? 1;
        final adultPerRoom = ((widget.adults ?? 2) / roomCount).ceil();
        final childPerRoom = roomCount > 0 ? ((widget.children ?? 0) / roomCount).floor() : 0;
        for (var i = 0; i < roomCount; i++) {
          query['rooms[$i][total_adult]'] = adultPerRoom.toString();
          query['rooms[$i][total_child]'] = childPerRoom.toString();
        }
      }

      final response = await _api.getRaw('/api/hotel/detail/${widget.hotelId}',
          query: query.isEmpty ? null : query);
      if (!mounted) return;

      final hotel = response is Map && response['hotel'] is Map
          ? Map<String, dynamic>.from(response['hotel'])
          : <String, dynamic>{};
      setState(() {
        _hotel = hotel;
        _setting = hotel['hotel_setting'] is Map ? Map<String, dynamic>.from(hotel['hotel_setting']) : {};
        _roomTypes = hotel['room_types'] is List ? hotel['room_types'] : [];
        _coverPhotos = hotel['cover_photos'] is List ? hotel['cover_photos'] : [];
        _facilities = response['facilities'] is List ? response['facilities'] : [];
        _amenities = response['amenities'] is List ? response['amenities'] : [];
        _roomTypeImageUrl = response['room_type_image_url']?.toString() ?? '';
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

  void _bookRoom(Map<String, dynamic> roomType) {
    final params = <String, String>{
      'owner_id': widget.hotelId.toString(),
      'room_type_id': roomType['id'].toString(),
      'room_type_name': roomType['name']?.toString() ?? 'Room',
      'fare': (roomType['fare'] ?? roomType['daily_price'] ?? '0').toString(),
      'max_adult': (roomType['total_adult'] ?? 2).toString(),
      'max_child': (roomType['total_child'] ?? 0).toString(),
    };
    if (widget.checkIn != null) params['check_in'] = widget.checkIn!;
    if (widget.checkOut != null) params['checkout'] = widget.checkOut!;
    if (widget.adults != null) params['adults'] = widget.adults.toString();
    if (widget.children != null) params['children'] = widget.children.toString();
    if (widget.rooms != null) params['rooms'] = widget.rooms.toString();

    final qs = params.entries.map((e) => '${e.key}=${Uri.encodeComponent(e.value)}').join('&');
    context.push('/guest/booking-request?$qs');
  }

  String _hotelImage() {
    if (_coverPhotos.isNotEmpty) {
      final p = _coverPhotos.first;
      final filename = p is Map ? p['image']?.toString() : null;
      if (filename != null && filename.isNotEmpty) {
        return '${AppConfig.baseDomain}/assets/images/hotel/cover/${widget.hotelId}/$filename';
      }
    }
    final logo = _setting['logo']?.toString() ?? _setting['hotel_image']?.toString();
    if (logo != null && logo.isNotEmpty) {
      return '${AppConfig.baseDomain}/assets/images/hotel/${widget.hotelId}/$logo';
    }
    return '';
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return const Scaffold(
        body: Center(child: CircularProgressIndicator()),
      );
    }
    if (_error != null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Hotel')),
        body: Center(
          child: Padding(
            padding: const EdgeInsets.all(24),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                const Icon(Icons.error_outline, color: Colors.red, size: 48),
                const SizedBox(height: 12),
                Text(_error!, textAlign: TextAlign.center, style: const TextStyle(color: Colors.red)),
                const SizedBox(height: 12),
                ElevatedButton(onPressed: _fetchHotelDetails, child: const Text('Retry')),
              ],
            ),
          ),
        ),
      );
    }

    final hotelName = _setting['hotel_name']?.toString() ?? _hotel['fullname']?.toString() ?? 'Hotel';
    final hotelImage = _hotelImage();

    return Scaffold(
      appBar: AppBar(title: Text(hotelName)),
      body: RefreshIndicator(
        onRefresh: _fetchHotelDetails,
        child: SingleChildScrollView(
          physics: const AlwaysScrollableScrollPhysics(),
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              ClipRRect(
                borderRadius: BorderRadius.circular(12),
                child: SizedBox(
                  height: 220,
                  width: double.infinity,
                  child: hotelImage.isNotEmpty
                      ? Image.network(hotelImage, fit: BoxFit.cover,
                          errorBuilder: (_, __, ___) => Container(
                            color: Colors.grey.shade200,
                            child: const Icon(Icons.hotel, size: 64, color: Colors.grey),
                          ))
                      : Container(
                          color: Colors.grey.shade200,
                          child: const Icon(Icons.hotel, size: 64, color: Colors.grey),
                        ),
                ),
              ),
              const SizedBox(height: 16),
              Text(hotelName, style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
              if (_setting['address'] != null) ...[
                const SizedBox(height: 6),
                Row(
                  children: [
                    Icon(Icons.location_on_outlined, size: 16, color: Colors.grey.shade600),
                    const SizedBox(width: 4),
                    Expanded(
                      child: Text(_setting['address'].toString(),
                          style: TextStyle(color: Colors.grey.shade700)),
                    ),
                  ],
                ),
              ],
              if (_setting['description'] != null) ...[
                const SizedBox(height: 16),
                Text(_setting['description'].toString()),
              ],
              if (_amenities.isNotEmpty) ...[
                const SizedBox(height: 20),
                const Text('Amenities', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 8),
                Wrap(
                  spacing: 8,
                  runSpacing: 8,
                  children: _amenities.map((a) {
                    final name = a is Map ? a['name']?.toString() ?? '' : a.toString();
                    return Chip(label: Text(name));
                  }).toList(),
                ),
              ],
              if (_facilities.isNotEmpty) ...[
                const SizedBox(height: 20),
                const Text('Facilities', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 8),
                Wrap(
                  spacing: 8,
                  runSpacing: 8,
                  children: _facilities.map((f) {
                    final name = f is Map ? f['name']?.toString() ?? '' : f.toString();
                    return Chip(label: Text(name), backgroundColor: Colors.blue.shade50);
                  }).toList(),
                ),
              ],
              const SizedBox(height: 24),
              const Text('Available Rooms', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
              const SizedBox(height: 12),
              if (_roomTypes.isEmpty)
                Padding(
                  padding: const EdgeInsets.symmetric(vertical: 24),
                  child: Center(
                    child: Text(
                      widget.checkIn != null
                          ? 'No rooms available for the selected dates'
                          : 'No room types listed',
                      style: TextStyle(color: Colors.grey.shade600),
                    ),
                  ),
                )
              else
                ..._roomTypes.map((rt) => _buildRoomTypeCard(rt as Map<String, dynamic>)),
              const SizedBox(height: 24),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildRoomTypeCard(Map<String, dynamic> rt) {
    final name = rt['name']?.toString() ?? 'Room';
    final fare = rt['fare'] ?? rt['daily_price'] ?? '0';
    final adult = rt['total_adult'] ?? 2;
    final child = rt['total_child'] ?? 0;
    final imageFile = rt['image']?.toString();
    final imageUrl = (imageFile != null && imageFile.isNotEmpty && _roomTypeImageUrl.isNotEmpty)
        ? '${AppConfig.baseDomain}/$_roomTypeImageUrl/$imageFile'
        : null;
    final available = rt['available_rooms'];

    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      clipBehavior: Clip.antiAlias,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          if (imageUrl != null)
            SizedBox(
              height: 140,
              child: Image.network(imageUrl, fit: BoxFit.cover,
                  errorBuilder: (_, __, ___) => Container(color: Colors.grey.shade200, child: const Icon(Icons.bed))),
            ),
          Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Expanded(child: Text(name, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold))),
                    Text('$fare / night',
                        style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.blue)),
                  ],
                ),
                const SizedBox(height: 8),
                Row(
                  children: [
                    Icon(Icons.person, size: 16, color: Colors.grey.shade600),
                    const SizedBox(width: 4),
                    Text('$adult adult${adult == 1 ? '' : 's'}'),
                    if (child != 0) ...[
                      const SizedBox(width: 12),
                      Icon(Icons.child_care, size: 16, color: Colors.grey.shade600),
                      const SizedBox(width: 4),
                      Text('$child child'),
                    ],
                    if (available != null) ...[
                      const Spacer(),
                      Text('$available available',
                          style: TextStyle(color: Colors.green.shade700, fontWeight: FontWeight.w600)),
                    ],
                  ],
                ),
                if (rt['description'] != null) ...[
                  const SizedBox(height: 8),
                  Text(rt['description'].toString(),
                      maxLines: 2, overflow: TextOverflow.ellipsis,
                      style: TextStyle(color: Colors.grey.shade700, fontSize: 13)),
                ],
                const SizedBox(height: 12),
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    onPressed: () => _bookRoom(rt),
                    child: const Text('Book Now'),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
