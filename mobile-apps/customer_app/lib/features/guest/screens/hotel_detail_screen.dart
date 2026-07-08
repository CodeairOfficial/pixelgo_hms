import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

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
  Map<String, dynamic> _hotel = {};
  List<dynamic> _rooms = [];
  List<String> _amenities = [];
  String _imageUrl = '';
  String _address = '';

  @override
  void initState() {
    super.initState();
    _fetchHotelDetails();
  }

  Future<void> _fetchHotelDetails() async {
    try {
      final response = await _api.get('/hotel/detail/${widget.hotelId}');
      if (mounted) {
        setState(() {
          final hotel = response['hotel'];
          if (hotel is Map<String, dynamic>) {
            _hotel = hotel;
          } else if (hotel is Map) {
            _hotel = Map<String, dynamic>.from(hotel);
          } else {
            _hotel = {};
          }
          final roomTypes = _hotel['room_types'] ?? _hotel['roomTypes'] ?? [];
          _rooms = roomTypes is List ? roomTypes : [];

          final amenitiesRaw = response['amenities'] ?? _hotel['amenities'] ?? [];
          if (amenitiesRaw is List) {
            _amenities = amenitiesRaw
                .map((a) {
                  if (a is Map) {
                    return (a['name'] ?? a['title'] ?? a['amenity_name'] ?? '').toString();
                  }
                  return a.toString();
                })
                .where((s) => s.trim().isNotEmpty)
                .toList();
          } else {
            _amenities = [];
          }

          final coverPhotos = _hotel['cover_photos'] ?? _hotel['coverPhotos'] ?? [];
          String coverUrl = '';
          if (coverPhotos is List && coverPhotos.isNotEmpty) {
            final first = coverPhotos.first;
            if (first is Map) {
              coverUrl = (first['cover_photo_url'] ?? first['coverPhotoUrl'] ?? '').toString();
            }
          }
          _imageUrl = (_hotel['image'] ?? coverUrl ?? '').toString();

          final setting = _hotel['hotel_setting'] ?? _hotel['hotelSetting'];
          _address = (_hotel['address'] ?? (setting is Map ? (setting['address'] ?? '') : '') ?? '').toString();
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
      }
    }
  }

  void _showBookingBottomSheet(Map<String, dynamic> room) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (context) => BookingBottomSheet(room: room, hotel: _hotel),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(_hotel['name'] ?? 'Hotel Details'),
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : SingleChildScrollView(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Hotel image
                  Container(
                    height: 200,
                    width: double.infinity,
                    decoration: BoxDecoration(
                      borderRadius: BorderRadius.circular(12),
                      color: Colors.grey.shade200,
                      image: _imageUrl.isNotEmpty
                          ? DecorationImage(
                              image: NetworkImage(_imageUrl),
                              fit: BoxFit.cover,
                            )
                          : null,
                    ),
                    child: _imageUrl.isEmpty ? const Icon(Icons.image, size: 48, color: Colors.grey) : null,
                  ),
                  const SizedBox(height: 16),

                  // Hotel info
                  Text(
                    _hotel['name'] ?? '',
                    style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 8),
                  Text(
                    _address,
                    style: TextStyle(color: Colors.grey.shade600),
                  ),
                  const SizedBox(height: 16),

                  // Amenities
                  const Text(
                    'Amenities',
                    style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 8),
                  Wrap(
                    spacing: 8,
                    runSpacing: 8,
                    children: _amenities.map((amenity) => Chip(label: Text(amenity))).toList(),
                  ),
                  const SizedBox(height: 24),

                  // Available Rooms
                  const Text(
                    'Available Rooms',
                    style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 12),
                  ..._rooms.map((room) => _buildRoomCard(room)).toList(),
                ],
              ),
            ),
    );
  }

  Widget _buildRoomCard(Map<String, dynamic> room) {
    final name = (room['name'] ?? room['type_name'] ?? 'Room').toString();
    final price = room['fare'] ?? room['daily_price'] ?? room['price_per_night'] ?? 0;
    final description = (room['description'] ?? '').toString();
    final availableRooms = room['available_rooms'];
    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Expanded(
                  child: Text(
                    name,
                    style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                ),
                Text(
                  '\$${price.toString()}/night',
                  style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Colors.blue),
                ),
              ],
            ),
            const SizedBox(height: 8),
            if (description.isNotEmpty) Text(description),
            const SizedBox(height: 12),
            Row(
              children: [
                Icon(Icons.bed, size: 16, color: Colors.grey.shade600),
                const SizedBox(width: 4),
                Text((room['beds'] is List && (room['beds'] as List).isNotEmpty) ? '${(room['beds'] as List).length} bed type(s)' : 'Beds'),
                if (availableRooms != null) ...[
                  const SizedBox(width: 16),
                  Icon(Icons.meeting_room, size: 16, color: Colors.grey.shade600),
                  const SizedBox(width: 4),
                  Text('Available: ${availableRooms.toString()}'),
                ],
              ],
            ),
            const SizedBox(height: 16),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: () => _showBookingBottomSheet(room),
                child: const Text('Book Now'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

// Booking Bottom Sheet
class BookingBottomSheet extends StatefulWidget {
  final Map<String, dynamic> room;
  final Map<String, dynamic> hotel;

  const BookingBottomSheet({super.key, required this.room, required this.hotel});

  @override
  State<BookingBottomSheet> createState() => _BookingBottomSheetState();
}

class _BookingBottomSheetState extends State<BookingBottomSheet> {
  DateTimeRange? _selectedDates;
  int _roomCount = 1;
  double _totalPrice = 0;

  @override
  void initState() {
    super.initState();
    _calculateTotal();
  }

  void _calculateTotal() {
    final rawPrice = widget.room['fare'] ?? widget.room['daily_price'] ?? widget.room['price_per_night'] ?? 0;
    final basePrice = double.tryParse(rawPrice.toString()) ?? 0;
    final days = _selectedDates != null ? _selectedDates!.duration.inDays : 1;
    _totalPrice = basePrice * days * _roomCount;
  }

  Future<void> _selectDates(BuildContext context) async {
    final DateTimeRange? picked = await showDateRangePicker(
      context: context,
      firstDate: DateTime.now(),
      lastDate: DateTime.now().add(const Duration(days: 365)),
      initialDateRange: _selectedDates,
    );
    if (picked != null) {
      setState(() {
        _selectedDates = picked;
        _calculateTotal();
      });
    }
  }

  void _handleBooking() {
    if (_selectedDates == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Please select check-in and check-out dates')),
      );
      return;
    }

    // Close the bottom sheet first
    Navigator.pop(context);
    
    // Simulate launching Razorpay SDK directly
    _launchRazorpay();
  }

  void _launchRazorpay() {
    // Show loading indicator
    showDialog(
      context: context,
      barrierDismissible: false,
      builder: (context) => const Center(child: CircularProgressIndicator()),
    );

    // Simulate Razorpay processing delay
    Future.delayed(const Duration(seconds: 2), () {
      if (!mounted) return;
      // Close loading indicator
      Navigator.pop(context);
      
      // Show Booking Confirmation Full-Screen Card
      _showBookingConfirmation();
    });
  }

  void _showBookingConfirmation() {
    final bookingId = 'BKG-${DateTime.now().millisecondsSinceEpoch.toString().substring(7)}';
    
    showDialog(
      context: context,
      useSafeArea: false,
      builder: (context) => Scaffold(
        appBar: AppBar(
          title: const Text('Booking Confirmed'),
          leading: IconButton(
            icon: const Icon(Icons.close),
            onPressed: () => Navigator.pop(context),
          ),
        ),
        body: Container(
          padding: const EdgeInsets.all(24),
          width: double.infinity,
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            crossAxisAlignment: CrossAxisAlignment.center,
            children: [
              const Icon(Icons.check_circle, color: Colors.green, size: 80),
              const SizedBox(height: 24),
              const Text(
                'Payment Successful!',
                style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 8),
              Text(
                'Your booking at ${widget.hotel['name']} is confirmed.',
                textAlign: TextAlign.center,
                style: TextStyle(fontSize: 16, color: Colors.grey.shade700),
              ),
              const SizedBox(height: 32),
              Card(
                elevation: 4,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                child: Padding(
                  padding: const EdgeInsets.all(20),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      _buildReceiptRow('Booking ID', bookingId),
                      const Divider(height: 24),
                      _buildReceiptRow('Room Type', widget.room['type_name']),
                      const SizedBox(height: 12),
                      _buildReceiptRow('Check-in', _selectedDates!.start.toLocal().toString().split(' ')[0]),
                      const SizedBox(height: 12),
                      _buildReceiptRow('Check-out', _selectedDates!.end.toLocal().toString().split(' ')[0]),
                      const SizedBox(height: 12),
                      _buildReceiptRow('Rooms', _roomCount.toString()),
                      const Divider(height: 24),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Text('Total Paid', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                          Text('\$$_totalPrice', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16, color: Colors.green)),
                        ],
                      ),
                    ],
                  ),
                ),
              ),
              const SizedBox(height: 32),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  icon: const Icon(Icons.share),
                  label: const Text('Share Receipt'),
                  style: ElevatedButton.styleFrom(
                    padding: const EdgeInsets.symmetric(vertical: 16),
                  ),
                  onPressed: () {
                    ScaffoldMessenger.of(context).showSnackBar(
                      const SnackBar(content: Text('Sharing receipt...')),
                    );
                  },
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildReceiptRow(String label, String value) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(label, style: TextStyle(color: Colors.grey.shade600)),
        Text(value, style: const TextStyle(fontWeight: FontWeight.w500)),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: const BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Text(
                'Quick Booking',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              IconButton(
                icon: const Icon(Icons.close),
                onPressed: () => Navigator.pop(context),
              ),
            ],
          ),
          const SizedBox(height: 16),

          // Date Range Selector
          Card(
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'Check-in / Check-out',
                    style: TextStyle(fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 8),
                  InkWell(
                    onTap: () => _selectDates(context),
                    child: Container(
                      padding: const EdgeInsets.all(12),
                      decoration: BoxDecoration(
                        border: Border.all(color: Colors.grey.shade300),
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Row(
                        children: [
                          const Icon(Icons.calendar_today, size: 20),
                          const SizedBox(width: 12),
                          Expanded(
                            child: Text(
                              _selectedDates != null
                                  ? '${_selectedDates!.start.toLocal().toString().split(' ')[0]} - ${_selectedDates!.end.toLocal().toString().split(' ')[0]}'
                                  : 'Select dates',
                            ),
                          ),
                          const Icon(Icons.chevron_right),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ),
          const SizedBox(height: 12),

          // Room Count Stepper
          Card(
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'Number of Rooms',
                    style: TextStyle(fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 8),
                  Row(
                    children: [
                      IconButton(
                        icon: const Icon(Icons.remove),
                        onPressed: () {
                          if (_roomCount > 1) {
                            setState(() {
                              _roomCount--;
                              _calculateTotal();
                            });
                          }
                        },
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 8),
                        decoration: BoxDecoration(
                          border: Border.all(color: Colors.grey.shade300),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Text(
                          '$_roomCount',
                          style: const TextStyle(fontSize: 18),
                        ),
                      ),
                      IconButton(
                        icon: const Icon(Icons.add),
                        onPressed: () {
                          setState(() {
                            _roomCount++;
                            _calculateTotal();
                          });
                        },
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ),
          const SizedBox(height: 12),

          // Price Summary
          Card(
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'Price Summary',
                    style: TextStyle(fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 12),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text('Room rate'),
                      Text('\$${widget.room['price_per_night'] ?? '0'} x $_roomCount room(s)'),
                    ],
                  ),
                  const SizedBox(height: 8),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text('Duration'),
                      Text(_selectedDates != null ? '${_selectedDates!.duration.inDays} nights' : '1 night'),
                    ],
                  ),
                  const Divider(height: 24),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        'Total',
                        style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                      ),
                      Text(
                        '\$$_totalPrice',
                        style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: Colors.blue),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ),
          const SizedBox(height: 20),

          // Book & Pay Button
          SizedBox(
            width: double.infinity,
            height: 56,
            child: ElevatedButton(
              onPressed: _selectedDates != null ? _handleBooking : null,
              style: ElevatedButton.styleFrom(
                backgroundColor: Colors.blue,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              ),
              child: const Text(
                'Book & Pay with Razorpay',
                style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
              ),
            ),
          ),
          const SizedBox(height: 8),
        ],
      ),
    );
  }
}
