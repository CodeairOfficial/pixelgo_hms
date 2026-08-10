import 'package:flutter/material.dart';
import 'hotel_detail_screen.dart';

class GuestSearchScreen extends StatefulWidget {
  final String category;
  final String city;

  const GuestSearchScreen({
    Key? key,
    required this.category,
    required this.city,
  }) : super(key: key);

  @override
  State<GuestSearchScreen> createState() => _GuestSearchScreenState();
}

class _GuestSearchScreenState extends State<GuestSearchScreen> {
  late String _activeCategory;
  late String _activeCity;

  final List<String> _categories = ['All', 'Hotels', 'Resorts', 'Restaurants', 'Bars', 'Banquets'];

  final List<Map<String, dynamic>> _allListings = [
    {
      'id': 101,
      'name': 'The Royal Haveli Palace & Spa',
      'city': 'Jaipur, Rajasthan',
      'category': 'Resorts',
      'rating': 4.9,
      'reviews': 1420,
      'price': 4800,
      'image': 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800',
      'tag': 'Luxury Heritage Resort',
      'amenities': ['Swimming Pool', 'Spa', 'Free Breakfast', 'Valet Parking'],
    },
    {
      'id': 102,
      'name': 'PixelGo Grand Plaza Hotel',
      'city': 'Jaipur, Rajasthan',
      'category': 'Hotels',
      'rating': 4.8,
      'reviews': 890,
      'price': 3299,
      'image': 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800',
      'tag': 'Business & Leisure Hotel',
      'amenities': ['POS Dining', 'Free Wi-Fi', 'Gym', 'EV Charger'],
    },
    {
      'id': 103,
      'name': 'Imperial Banquet & Convention Center',
      'city': 'Jaipur, Rajasthan',
      'category': 'Banquets',
      'rating': 4.9,
      'reviews': 510,
      'price': 45000,
      'image': 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=800',
      'tag': 'Weddings & BEO Events',
      'amenities': ['1000 Capacity', 'Stage & Sound', 'Catering POS', 'Bridal Suite'],
    },
    {
      'id': 104,
      'name': 'Saffron Fine Dining Restaurant & POS',
      'city': 'Jaipur, Rajasthan',
      'category': 'Restaurants',
      'rating': 4.7,
      'reviews': 1150,
      'price': 1200,
      'image': 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800',
      'tag': 'Multi-Cuisine POS Dining',
      'amenities': ['Table Reservation', 'KOT Express', 'Bar Counter'],
    },
    {
      'id': 105,
      'name': 'Skydeck Rooftop Bar & Lounge',
      'city': 'Jaipur, Rajasthan',
      'category': 'Bars',
      'rating': 4.9,
      'reviews': 780,
      'price': 2200,
      'image': 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=800',
      'tag': 'Rooftop Cocktail Bar',
      'amenities': ['Live DJ', 'Excise Drinks', 'VIP Booths'],
    },
  ];

  @override
  void initState() {
    super.initState();
    _activeCategory = widget.category;
    _activeCity = widget.city;
  }

  @override
  Widget build(BuildContext context) {
    final filteredListings = _allListings.where((item) {
      final matchesCategory = _activeCategory == 'All' || item['category'] == _activeCategory;
      return matchesCategory;
    }).toList();

    return Scaffold(
      backgroundColor: const Color(0xFF0B0F17),
      appBar: AppBar(
        backgroundColor: const Color(0xFF0B0F17),
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Explore in $_activeCity',
              style: const TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold),
            ),
            Text(
              '${filteredListings.length} Properties & Venues Available',
              style: const TextStyle(color: Color(0xFFD4AF37), fontSize: 11),
            ),
          ],
        ),
      ),
      body: Column(
        children: [
          // Filter Chips Bar
          Container(
            height: 50,
            padding: const EdgeInsets.symmetric(vertical: 6),
            child: ListView.builder(
              scrollDirection: Axis.horizontal,
              padding: const EdgeInsets.symmetric(horizontal: 16),
              itemCount: _categories.length,
              itemBuilder: (context, idx) {
                final cat = _categories[idx];
                final isSelected = _activeCategory == cat;

                return GestureDetector(
                  onTap: () => setState(() => _activeCategory = cat),
                  child: Container(
                    margin: const EdgeInsets.only(right: 8),
                    padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                    decoration: BoxDecoration(
                      color: isSelected ? const Color(0xFFD4AF37) : const Color(0xFF1E293B),
                      borderRadius: BorderRadius.circular(20),
                      border: Border.all(
                        color: isSelected ? const Color(0xFFD4AF37) : Colors.white12,
                      ),
                    ),
                    child: Text(
                      cat,
                      style: TextStyle(
                        color: isSelected ? Colors.black : Colors.white,
                        fontWeight: isSelected ? FontWeight.bold : FontWeight.normal,
                        fontSize: 12,
                      ),
                    ),
                  ),
                );
              },
            ),
          ),

          const SizedBox(height: 8),

          // Property Listings Cards
          Expanded(
            child: filteredListings.isEmpty
                ? const Center(
                    child: Text('No listings found in this category.', style: TextStyle(color: Colors.white54)),
                  )
                : ListView.builder(
                    padding: const EdgeInsets.all(16),
                    itemCount: filteredListings.length,
                    itemBuilder: (context, idx) {
                      final item = filteredListings[idx];
                      return GestureDetector(
                        onTap: () {
                          Navigator.push(
                            context,
                            MaterialPageRoute(builder: (_) => HotelDetailScreen(hotel: item)),
                          );
                        },
                        child: Container(
                          margin: const EdgeInsets.only(bottom: 18),
                          decoration: BoxDecoration(
                            color: const Color(0xFF1E293B),
                            borderRadius: BorderRadius.circular(20),
                            border: Border.all(color: Colors.white.withOpacity(0.1)),
                            boxShadow: [
                              BoxShadow(
                                color: Colors.black.withOpacity(0.3),
                                blurRadius: 12,
                                offset: const Offset(0, 6),
                              ),
                            ],
                          ),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Stack(
                                children: [
                                  ClipRRect(
                                    borderRadius: const BorderRadius.vertical(top: Radius.circular(20)),
                                    child: Image.network(
                                      item['image'],
                                      height: 170,
                                      width: double.infinity,
                                      fit: BoxFit.cover,
                                    ),
                                  ),
                                  Positioned(
                                    top: 12,
                                    left: 12,
                                    child: Container(
                                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                                      decoration: BoxDecoration(
                                        color: Colors.black.withOpacity(0.75),
                                        borderRadius: BorderRadius.circular(12),
                                        border: Border.all(color: const Color(0xFFD4AF37)),
                                      ),
                                      child: Text(
                                        item['tag'].toString().toUpperCase(),
                                        style: const TextStyle(color: Color(0xFFD4AF37), fontSize: 10, fontWeight: FontWeight.bold),
                                      ),
                                    ),
                                  ),
                                  Positioned(
                                    top: 12,
                                    right: 12,
                                    child: Container(
                                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                      decoration: BoxDecoration(
                                        color: Colors.black.withOpacity(0.8),
                                        borderRadius: BorderRadius.circular(12),
                                      ),
                                      child: Row(
                                        children: [
                                          const Icon(Icons.star_rounded, color: Color(0xFFD4AF37), size: 14),
                                          const SizedBox(width: 4),
                                          Text(
                                            '${item['rating']}',
                                            style: const TextStyle(color: Colors.white, fontSize: 12, fontWeight: FontWeight.bold),
                                          ),
                                        ],
                                      ),
                                    ),
                                  ),
                                ],
                              ),
                              Padding(
                                padding: const EdgeInsets.all(14),
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(
                                      item['name'],
                                      style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 16),
                                    ),
                                    const SizedBox(height: 4),
                                    Text(
                                      '${item['city']} • ${item['category']}',
                                      style: const TextStyle(color: Colors.white54, fontSize: 12),
                                    ),
                                    const SizedBox(height: 10),
                                    Wrap(
                                      spacing: 6,
                                      children: (item['amenities'] as List)
                                          .map((e) => Chip(
                                                backgroundColor: const Color(0xFF151D2A),
                                                padding: EdgeInsets.zero,
                                                label: Text(e, style: const TextStyle(color: Colors.white70, fontSize: 10)),
                                              ))
                                          .toList(),
                                    ),
                                    const Divider(color: Colors.white12, height: 20),
                                    Row(
                                      mainAxisAlignment: MainAxisAlignment.between,
                                      children: [
                                        Column(
                                          crossAxisAlignment: CrossAxisAlignment.start,
                                          children: [
                                            const Text('Price per night/event', style: TextStyle(color: Colors.white38, fontSize: 10)),
                                            Text(
                                              '₹${item['price']}',
                                              style: const TextStyle(color: Color(0xFFD4AF37), fontWeight: FontWeight.bold, fontSize: 18),
                                            ),
                                          ],
                                        ),
                                        ElevatedButton(
                                          style: ElevatedButton.styleFrom(
                                            backgroundColor: const Color(0xFFD4AF37),
                                            padding: const EdgeInsets.symmetric(horizontal: 18, vertical: 10),
                                          ),
                                          onPressed: () {
                                            Navigator.push(
                                              context,
                                              MaterialPageRoute(builder: (_) => HotelDetailScreen(hotel: item)),
                                            );
                                          },
                                          child: const Text('View Rooms & Book', style: TextStyle(color: Colors.black, fontWeight: FontWeight.bold, fontSize: 12)),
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
        ],
      ),
    );
  }
}
