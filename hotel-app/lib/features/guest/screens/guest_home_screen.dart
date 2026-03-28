import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';
import 'hotel_detail_screen.dart';
import 'banquet_booking_screen.dart';
import 'restaurant_menu_screen.dart';
import 'bar_menu_screen.dart';

class GuestHomeScreen extends StatefulWidget {
  const GuestHomeScreen({super.key});

  @override
  State<GuestHomeScreen> createState() => _GuestHomeScreenState();
}

class _GuestHomeScreenState extends State<GuestHomeScreen> {
  final ApiClient _api = ApiClient();
  List<dynamic> _venues = [];
  bool _isLoadingVenues = true;

  @override
  void initState() {
    super.initState();
    _fetchVenues();
  }

  Future<void> _fetchVenues() async {
    try {
      final response = await _api.get('/banquets/venues');
      if (mounted) {
        setState(() {
          _venues = response['venues'] ?? [];
          _isLoadingVenues = false;
        });
      }
    } catch (e) {
      if (mounted) setState(() => _isLoadingVenues = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Hotel App'),
        actions: [
          IconButton(
            icon: const Icon(Icons.notifications_outlined),
            onPressed: () {},
          ),
        ],
      ),
      body: _isLoadingVenues 
        ? const Center(child: CircularProgressIndicator())
        : SingleChildScrollView(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                _buildSearchBar(context),
                _buildCategories(context),
                _buildFeaturedHotels(context),
                _buildPopularBanquets(context),
              ],
            ),
          ),
    );
  }

  Widget _buildSearchBar(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.all(16.0),
      child: GestureDetector(
        onTap: () {
          // Navigate to search tab
        },
        child: Container(
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
          decoration: BoxDecoration(
            color: Colors.grey.shade100,
            borderRadius: BorderRadius.circular(12),
            border: Border.all(color: Colors.grey.shade300),
          ),
          child: const Row(
            children: [
              Icon(Icons.search, color: Colors.grey),
              SizedBox(width: 8),
              Text(
                'Where are you going?',
                style: TextStyle(color: Colors.grey, fontSize: 16),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildCategories(BuildContext context) {
    final categories = [
      {'icon': Icons.hotel, 'label': 'Hotels', 'route': 'hotels'},
      {'icon': Icons.event_seat, 'label': 'Banquets', 'route': 'banquets'},
      {'icon': Icons.restaurant, 'label': 'Restaurant', 'route': 'restaurant'},
      {'icon': Icons.local_bar, 'label': 'Bar', 'route': 'bar'},
    ];

    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 16.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: categories.map((cat) {
            return GestureDetector(
              onTap: () {
                if (cat['route'] == 'banquets') {
                  if (_venues.isNotEmpty) {
                    Navigator.push(context, MaterialPageRoute(builder: (_) => BanquetBookingScreen(venue: _venues.first)));
                  } else {
                    ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('No venues available right now')));
                  }
                } else if (cat['route'] == 'restaurant') {
                  Navigator.push(context, MaterialPageRoute(builder: (_) => const RestaurantMenuScreen()));
              } else if (cat['route'] == 'bar') {
                Navigator.push(context, MaterialPageRoute(builder: (_) => const BarMenuScreen()));
              }
            },
            child: Column(
              children: [
                Container(
                  padding: const EdgeInsets.all(16),
                  decoration: BoxDecoration(
                    color: Colors.blue.shade50,
                    shape: BoxShape.circle,
                  ),
                  child: Icon(cat['icon'] as IconData, color: Colors.blue),
                ),
                const SizedBox(height: 8),
                Text(cat['label'] as String, style: const TextStyle(fontWeight: FontWeight.w500)),
              ],
            ),
          );
        }).toList(),
      ),
    );
  }

  Widget _buildFeaturedHotels(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Padding(
          padding: EdgeInsets.fromLTRB(16, 24, 16, 12),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text('Featured Hotels', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
              Text('See All', style: TextStyle(color: Colors.blue)),
            ],
          ),
        ),
        SizedBox(
          height: 250,
          child: ListView.builder(
            scrollDirection: Axis.horizontal,
            padding: const EdgeInsets.symmetric(horizontal: 16),
            itemCount: 3,
            itemBuilder: (context, index) {
              return GestureDetector(
                onTap: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (context) => const HotelDetailScreen(hotelId: 1),
                    ),
                  );
                },
                child: Container(
                  width: 280,
                  margin: const EdgeInsets.only(right: 16),
                  decoration: BoxDecoration(
                    borderRadius: BorderRadius.circular(16),
                    color: Colors.white,
                    boxShadow: [
                      BoxShadow(color: Colors.black.withValues(alpha: 0.05), blurRadius: 10),
                    ],
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Container(
                        height: 150,
                        decoration: const BoxDecoration(
                          borderRadius: BorderRadius.vertical(top: Radius.circular(16)),
                          image: DecorationImage(
                            image: NetworkImage('https://images.unsplash.com/photo-1566073771259-6a8506099945'),
                            fit: BoxFit.cover,
                          ),
                        ),
                      ),
                      Padding(
                        padding: const EdgeInsets.all(12.0),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text('Grand Plaza Hotel', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                            const SizedBox(height: 4),
                            Row(
                              children: [
                                Icon(Icons.location_on, size: 14, color: Colors.grey.shade600),
                                const SizedBox(width: 4),
                                Text('Downtown City', style: TextStyle(color: Colors.grey.shade600, fontSize: 12)),
                                const Spacer(),
                                const Text('\$120/night', style: TextStyle(color: Colors.blue, fontWeight: FontWeight.bold)),
                              ],
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              );
            },
          ),
        ),
      ],
    );
  }

  Widget _buildPopularBanquets(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Padding(
          padding: EdgeInsets.fromLTRB(16, 24, 16, 12),
          child: Text('Popular Banquets', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
        ),
        ListView.builder(
          physics: const NeverScrollableScrollPhysics(),
          shrinkWrap: true,
          padding: const EdgeInsets.symmetric(horizontal: 16),
          itemCount: 3,
          itemBuilder: (context, index) {
            return Card(
              margin: const EdgeInsets.only(bottom: 12),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              child: ListTile(
                onTap: () {
                  final dummyVenue = {
                    'id': 1,
                    'name': 'Royal Crystal Hall',
                    'price': '500',
                    'capacity': '500',
                    'description': 'A beautiful hall for your events.',
                    'image': 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3',
                  };
                  Navigator.push(context, MaterialPageRoute(builder: (_) => BanquetBookingScreen(venue: dummyVenue)));
                },
                contentPadding: const EdgeInsets.all(12),
                leading: ClipRRect(
                  borderRadius: BorderRadius.circular(8),
                  child: Image.network(
                    'https://images.unsplash.com/photo-1519167758481-83f550bb49b3',
                    width: 80,
                    height: 80,
                    fit: BoxFit.cover,
                  ),
                ),
                title: const Text('Royal Crystal Hall', style: TextStyle(fontWeight: FontWeight.bold)),
                subtitle: const Text('Capacity: 500 Guests'),
                trailing: const Icon(Icons.arrow_forward_ios, size: 16),
              ),
            );
          },
        ),
        const SizedBox(height: 24),
      ],
    );
  }
}
