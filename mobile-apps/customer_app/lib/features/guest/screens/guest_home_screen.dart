import 'package:flutter/material.dart';
import 'package:shared_core/core/widgets/glass_card.dart';
import 'guest_search_screen.dart';
import 'hotel_detail_screen.dart';
import 'guest_profile_screen.dart';

class GuestHomeScreen extends StatefulWidget {
  const GuestHomeScreen({super.key});

  @override
  State<GuestHomeScreen> createState() => _GuestHomeScreenState();
}

class _GuestHomeScreenState extends State<GuestHomeScreen> {
  String _selectedCity = 'Jaipur, Rajasthan';
  String _selectedCategory = 'Hotels';

  final List<Map<String, dynamic>> _categories = [
    {'name': 'Hotels', 'icon': Icons.hotel_rounded, 'badge': 'Stay'},
    {'name': 'Resorts', 'icon': Icons.villa_rounded, 'badge': 'Luxury'},
    {'name': 'Restaurants', 'icon': Icons.restaurant_rounded, 'badge': 'Dine'},
    {'name': 'Bars', 'icon': Icons.local_bar_rounded, 'badge': 'Nightlife'},
    {'name': 'Banquets', 'icon': Icons.celebration_rounded, 'badge': 'Events'},
  ];

  final List<Map<String, dynamic>> _featuredHotels = [
    {
      'id': 1,
      'name': 'The Royal Haveli & Spa Resort',
      'city': 'Jaipur',
      'rating': 4.9,
      'reviews': 1280,
      'price': 4200,
      'image': 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800',
      'amenities': ['Free Pool', 'Spa', 'Bar', 'Free Breakfast'],
      'type': 'Resort',
    },
    {
      'id': 2,
      'name': 'PixelGo Grand Plaza & Banquets',
      'city': 'Jaipur',
      'rating': 4.8,
      'reviews': 940,
      'price': 3499,
      'image': 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800',
      'amenities': ['Banquet Hall', 'POS Restaurant', 'Free Wi-Fi'],
      'type': 'Hotels',
    },
    {
      'id': 3,
      'name': 'Skydeck Rooftop Bar & Fine Dining',
      'city': 'Jaipur',
      'rating': 4.9,
      'reviews': 650,
      'price': 1800,
      'image': 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800',
      'amenities': ['Live DJ', 'Cocktail Bar', 'Valet Parking'],
      'type': 'Bars',
    },
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFF0B0F17), // Deep Obsidian
      body: SafeArea(
        child: SingleChildScrollView(
          physics: const BouncingScrollPhysics(),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // 1. MakeMyTrip Header with City Selector
              Padding(
                padding: const EdgeInsets.all(20.0),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.between,
                  children: [
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          'YOUR LOCATION',
                          style: TextStyle(
                            color: Color(0xFFD4AF37),
                            fontSize: 10,
                            fontWeight: FontWeight.bold,
                            letterSpacing: 1.2,
                          ),
                        ),
                        const SizedBox(height: 4),
                        GestureDetector(
                          onTap: () => _showCityPicker(context),
                          child: Row(
                            children: [
                              const Icon(Icons.location_on_rounded, color: Color(0xFFD4AF37), size: 18),
                              const SizedBox(width: 4),
                              Text(
                                _selectedCity,
                                style: const TextStyle(
                                  color: Colors.white,
                                  fontSize: 18,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              const Icon(Icons.keyboard_arrow_down_rounded, color: Colors.white70),
                            ],
                          ),
                        ),
                      ],
                    ),
                    GestureDetector(
                      onTap: () {
                        Navigator.push(context, MaterialPageRoute(builder: (_) => const GuestProfileScreen()));
                      },
                      child: Container(
                        padding: const EdgeInsets.all(2),
                        decoration: BoxDecoration(
                          shape: BoxShape.circle,
                          border: Border.all(color: const Color(0xFFD4AF37), width: 1.5),
                        ),
                        child: const CircleAvatar(
                          radius: 20,
                          backgroundColor: Color(0xFF1E293B),
                          child: Icon(Icons.person_rounded, color: Colors.white),
                        ),
                      ),
                    ),
                  ],
                ),
              ),

              // 2. MakeMyTrip 5-Category Icon Grid
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 16.0),
                child: SizedBox(
                  height: 95,
                  child: ListView.builder(
                    scrollDirection: Axis.horizontal,
                    itemCount: _categories.length,
                    itemBuilder: (context, idx) {
                      final cat = _categories[idx];
                      final isSelected = _selectedCategory == cat['name'];

                      return GestureDetector(
                        onTap: () {
                          setState(() => _selectedCategory = cat['name']);
                          Navigator.push(
                            context,
                            MaterialPageRoute(
                              builder: (_) => GuestSearchScreen(
                                category: cat['name'],
                                city: _selectedCity,
                              ),
                            ),
                          );
                        },
                        child: Container(
                          width: 82,
                          margin: const EdgeInsets.only(right: 10),
                          child: Column(
                            children: [
                              Container(
                                width: 60,
                                height: 60,
                                decoration: BoxDecoration(
                                  color: isSelected
                                      ? const Color(0xFFD4AF37)
                                      : const Color(0xFF1E293B),
                                  borderRadius: BorderRadius.circular(20),
                                  boxShadow: isSelected
                                      ? [
                                          BoxShadow(
                                            color: const Color(0xFFD4AF37).withOpacity(0.4),
                                            blurRadius: 10,
                                            offset: const Offset(0, 4),
                                          )
                                        ]
                                      : [],
                                  border: Border.all(
                                    color: isSelected
                                        ? const Color(0xFFD4AF37)
                                        : Colors.white.withOpacity(0.1),
                                  ),
                                ),
                                child: Icon(
                                  cat['icon'],
                                  color: isSelected ? Colors.black : Colors.white,
                                  size: 26,
                                ),
                              ),
                              const SizedBox(height: 6),
                              Text(
                                cat['name'],
                                style: TextStyle(
                                  color: isSelected ? const Color(0xFFD4AF37) : Colors.white70,
                                  fontSize: 11,
                                  fontWeight: isSelected ? FontWeight.bold : FontWeight.w500,
                                ),
                                maxLines: 1,
                                overflow: TextOverflow.ellipsis,
                              ),
                            ],
                          ),
                        ),
                      );
                    },
                  ),
                ),
              ),

              const SizedBox(height: 10),

              // 3. MakeMyTrip Hero Floating Glass Search Widget
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 20.0),
                child: GlassCard(
                  borderRadius: 20,
                  padding: const EdgeInsets.all(18),
                  child: Column(
                    children: [
                      Row(
                        children: [
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: const [
                                Text('CHECK-IN / CHECK-OUT', style: TextStyle(color: Colors.white54, fontSize: 10, fontWeight: FontWeight.bold)),
                                SizedBox(height: 4),
                                Text('12 Aug - 15 Aug', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 14)),
                                Text('3 Nights', style: TextStyle(color: Color(0xFFD4AF37), fontSize: 11)),
                              ],
                            ),
                          ),
                          Container(height: 35, width: 1, color: Colors.white24),
                          Expanded(
                            child: Padding(
                              padding: const EdgeInsets.only(left: 16.0),
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: const [
                                  Text('GUESTS & ROOMS', style: TextStyle(color: Colors.white54, fontSize: 10, fontWeight: FontWeight.bold)),
                                  SizedBox(height: 4),
                                  Text('2 Guests, 1 Room', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 14)),
                                  Text('Deluxe Suite', style: TextStyle(color: Color(0xFFD4AF37), fontSize: 11)),
                                ],
                              ),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 16),
                      ElevatedButton.icon(
                        style: ElevatedButton.styleFrom(
                          backgroundColor: const Color(0xFFD4AF37),
                          minimumSize: const Size(double.infinity, 48),
                        ),
                        icon: const Icon(Icons.search_rounded, color: Colors.black),
                        label: Text(
                          'SEARCH IN ${_selectedCity.toUpperCase()}',
                          style: const TextStyle(color: Colors.black, fontWeight: FontWeight.bold, fontSize: 13),
                        ),
                        onPressed: () {
                          Navigator.push(
                            context,
                            MaterialPageRoute(
                              builder: (_) => GuestSearchScreen(
                                category: _selectedCategory,
                                city: _selectedCity,
                              ),
                            ),
                          );
                        },
                      ),
                    ],
                  ),
                ),
              ),

              const SizedBox(height: 24),

              // 4. Featured Properties Section
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 20.0),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.between,
                  children: [
                    Text(
                      'Popular in $_selectedCity',
                      style: const TextStyle(
                        color: Colors.white,
                        fontSize: 18,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    TextButton(
                      onPressed: () {
                        Navigator.push(
                          context,
                          MaterialPageRoute(
                            builder: (_) => GuestSearchScreen(
                              category: 'All',
                              city: _selectedCity,
                            ),
                          ),
                        );
                      },
                      child: const Text('View All', style: TextStyle(color: Color(0xFFD4AF37))),
                    ),
                  ],
                ),
              ),

              const SizedBox(height: 8),

              // Horizontal Hotel Cards List
              SizedBox(
                height: 280,
                child: ListView.builder(
                  scrollDirection: Axis.horizontal,
                  padding: const EdgeInsets.symmetric(horizontal: 20),
                  itemCount: _featuredHotels.length,
                  itemBuilder: (context, index) {
                    final hotel = _featuredHotels[index];
                    return GestureDetector(
                      onTap: () {
                        Navigator.push(
                          context,
                          MaterialPageRoute(
                            builder: (_) => HotelDetailScreen(hotel: hotel),
                          ),
                        );
                      },
                      child: Container(
                        width: 240,
                        margin: const EdgeInsets.only(right: 16),
                        decoration: BoxDecoration(
                          color: const Color(0xFF1E293B),
                          borderRadius: BorderRadius.circular(20),
                          border: Border.all(color: Colors.white.withOpacity(0.1)),
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Stack(
                              children: [
                                ClipRRect(
                                  borderRadius: const BorderRadius.vertical(top: Radius.circular(20)),
                                  child: Image.network(
                                    hotel['image'],
                                    height: 140,
                                    width: double.infinity,
                                    fit: BoxFit.cover,
                                  ),
                                ),
                                Positioned(
                                  top: 10,
                                  right: 10,
                                  child: Container(
                                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                    decoration: BoxDecoration(
                                      color: Colors.black.withOpacity(0.7),
                                      borderRadius: BorderRadius.circular(12),
                                    ),
                                    child: Row(
                                      children: [
                                        const Icon(Icons.star_rounded, color: Color(0xFFD4AF37), size: 14),
                                        const SizedBox(width: 4),
                                        Text(
                                          '${hotel['rating']}',
                                          style: const TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.bold),
                                        ),
                                      ],
                                    ),
                                  ),
                                ),
                              ],
                            ),
                            Padding(
                              padding: const EdgeInsets.all(12.0),
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    hotel['name'],
                                    style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 14),
                                    maxLines: 1,
                                    overflow: TextOverflow.ellipsis,
                                  ),
                                  const SizedBox(height: 4),
                                  Text(
                                    '${hotel['type']} • ${hotel['city']}',
                                    style: const TextStyle(color: Colors.white54, fontSize: 11),
                                  ),
                                  const SizedBox(height: 10),
                                  Row(
                                    mainAxisAlignment: MainAxisAlignment.between,
                                    children: [
                                      Column(
                                        crossAxisAlignment: CrossAxisAlignment.start,
                                        children: [
                                          const Text('Starting from', style: TextStyle(color: Colors.white38, fontSize: 9)),
                                          Text(
                                            '₹${hotel['price']}',
                                            style: const TextStyle(color: Color(0xFFD4AF37), fontWeight: FontWeight.bold, fontSize: 16),
                                          ),
                                        ],
                                      ),
                                      Container(
                                        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                                        decoration: BoxDecoration(
                                          color: const Color(0xFFD4AF37).withOpacity(0.15),
                                          borderRadius: BorderRadius.circular(12),
                                          border: Border.all(color: const Color(0xFFD4AF37)),
                                        ),
                                        child: const Text('Book', style: TextStyle(color: Color(0xFFD4AF37), fontSize: 11, fontWeight: FontWeight.bold)),
                                      ),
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

              const SizedBox(height: 30),
            ],
          ),
        ),
      ),
    );
  }

  void _showCityPicker(BuildContext context) {
    showModalBottomSheet(
      context: context,
      backgroundColor: const Color(0xFF151D2A),
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (ctx) {
        final cities = ['Jaipur, Rajasthan', 'Udaipur, Rajasthan', 'Mumbai, Maharashtra', 'Delhi NCR', 'Goa'];
        return Container(
          padding: const EdgeInsets.all(20),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text('Select City', style: TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold)),
              const Divider(color: Colors.white24),
              ...cities.map((city) => ListTile(
                    title: Text(city, style: const TextStyle(color: Colors.white)),
                    trailing: _selectedCity == city ? const Icon(Icons.check_circle_rounded, color: Color(0xFFD4AF37)) : null,
                    onTap: () {
                      setState(() => _selectedCity = city);
                      Navigator.pop(ctx);
                    },
                  )),
            ],
          ),
        );
      },
    );
  }
}
