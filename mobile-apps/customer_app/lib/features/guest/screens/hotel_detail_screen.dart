import 'package:flutter/material.dart';

class HotelDetailScreen extends StatefulWidget {
  final Map<String, dynamic> hotel;

  const HotelDetailScreen({Key? key, required this.hotel}) : super(key: key);

  @override
  State<HotelDetailScreen> createState() => _HotelDetailScreenState();
}

class _HotelDetailScreenState extends State<HotelDetailScreen> {
  int? _selectedRoomIdx;

  final List<Map<String, dynamic>> _rooms = [
    {
      'id': 1,
      'name': 'Deluxe Heritage Room',
      'bed': '1 King Bed',
      'price': 3499,
      'size': '380 sq.ft',
      'view': 'City / Pool View',
      'photos': ['https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800'],
      'amenities': ['Free Breakfast', 'Free Wi-Fi', 'AC', 'Minibar'],
    },
    {
      'id': 2,
      'name': 'Royal Executive Suite',
      'bed': '1 Super King Bed + Living Lounge',
      'price': 6200,
      'size': '650 sq.ft',
      'view': 'Garden & Palace View',
      'photos': ['https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800'],
      'amenities': ['Bathtub & Jacuzzi', 'Butler Service', 'Free Breakfast', 'Airport Transfer'],
    },
  ];

  @override
  Widget build(BuildContext context) {
    final hotel = widget.hotel;

    return Scaffold(
      backgroundColor: const Color(0xFF0B0F17),
      body: Stack(
        children: [
          SingleChildScrollView(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Header Image Banner
                Stack(
                  children: [
                    Image.network(
                      hotel['image'],
                      height: 280,
                      width: double.infinity,
                      fit: BoxFit.cover,
                    ),
                    Container(
                      height: 280,
                      decoration: BoxDecoration(
                        gradient: LinearGradient(
                          begin: Alignment.topCenter,
                          end: Alignment.bottomCenter,
                          colors: [
                            Colors.black.withOpacity(0.4),
                            Colors.transparent,
                            const Color(0xFF0B0F17),
                          ],
                        ),
                      ),
                    ),
                    SafeArea(
                      child: Padding(
                        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.between,
                          children: [
                            CircleAvatar(
                              backgroundColor: Colors.black54,
                              child: IconButton(
                                icon: const Icon(Icons.arrow_back_rounded, color: Colors.white),
                                onPressed: () => Navigator.pop(context),
                              ),
                            ),
                            CircleAvatar(
                              backgroundColor: Colors.black54,
                              child: IconButton(
                                icon: const Icon(Icons.bookmark_border_rounded, color: Colors.white),
                                onPressed: () {
                                  ScaffoldMessenger.of(context).showSnackBar(
                                    const SnackBar(content: Text('Saved to Bookmarks!')),
                                  );
                                },
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                  ],
                ),

                Padding(
                  padding: const EdgeInsets.all(20.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.between,
                        children: [
                          Expanded(
                            child: Text(
                              hotel['name'],
                              style: const TextStyle(color: Colors.white, fontSize: 22, fontWeight: FontWeight.bold),
                            ),
                          ),
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                            decoration: BoxDecoration(
                              color: const Color(0xFFD4AF37).withOpacity(0.15),
                              borderRadius: BorderRadius.circular(12),
                              border: Border.all(color: const Color(0xFFD4AF37)),
                            ),
                            child: Row(
                              children: [
                                const Icon(Icons.star_rounded, color: Color(0xFFD4AF37), size: 16),
                                const SizedBox(width: 4),
                                Text(
                                  '${hotel['rating']}',
                                  style: const TextStyle(color: Color(0xFFD4AF37), fontWeight: FontWeight.bold, fontSize: 13),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),

                      const SizedBox(height: 6),
                      Text(
                        '📍 ${hotel['city']} • ${hotel['category'] ?? 'Hospitality Partner'}',
                        style: const TextStyle(color: Colors.white60, fontSize: 13),
                      ),

                      const Divider(color: Colors.white12, height: 30),

                      const Text('Hotel Amenities', style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold)),
                      const SizedBox(height: 12),

                      Wrap(
                        spacing: 10,
                        runSpacing: 10,
                        children: (hotel['amenities'] as List? ?? ['Swimming Pool', 'Spa', 'Free Breakfast', 'Valet Parking'])
                            .map((amenity) => Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                                  decoration: BoxDecoration(
                                    color: const Color(0xFF1E293B),
                                    borderRadius: BorderRadius.circular(12),
                                    border: Border.all(color: Colors.white12),
                                  ),
                                  child: Row(
                                    mainAxisSize: MainAxisSize.min,
                                    children: [
                                      const Icon(Icons.check_circle_outline_rounded, color: Color(0xFFD4AF37), size: 16),
                                      const SizedBox(width: 6),
                                      Text(amenity, style: const TextStyle(color: Colors.white, fontSize: 12)),
                                    ],
                                  ),
                                ))
                            .toList(),
                      ),

                      const Divider(color: Colors.white12, height: 30),

                      const Text('Select Room / Package', style: TextStyle(color: Colors.white, fontSize: 16, fontWeight: FontWeight.bold)),
                      const SizedBox(height: 12),

                      ...List.generate(_rooms.length, (idx) {
                        final room = _rooms[idx];
                        final isSelected = _selectedRoomIdx == idx;

                        return GestureDetector(
                          onTap: () => setState(() => _selectedRoomIdx = idx),
                          child: Container(
                            margin: const EdgeInsets.only(bottom: 12),
                            padding: const EdgeInsets.all(14),
                            decoration: BoxDecoration(
                              color: isSelected ? const Color(0xFF1E293B) : const Color(0xFF151D2A),
                              borderRadius: BorderRadius.circular(16),
                              border: Border.all(
                                color: isSelected ? const Color(0xFFD4AF37) : Colors.white12,
                                width: isSelected ? 2 : 1,
                              ),
                            ),
                            child: Row(
                              children: [
                                ClipRRect(
                                  borderRadius: BorderRadius.circular(12),
                                  child: Image.network(
                                    room['photos'][0],
                                    width: 80,
                                    height: 80,
                                    fit: BoxFit.cover,
                                  ),
                                ),
                                const SizedBox(width: 12),
                                Expanded(
                                  child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Text(room['name'], style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 14)),
                                      const SizedBox(height: 4),
                                      Text('${room['bed']} • ${room['size']}', style: const TextStyle(color: Colors.white54, fontSize: 11)),
                                      const SizedBox(height: 6),
                                      Text('₹${room['price']} / night', style: const TextStyle(color: Color(0xFFD4AF37), fontWeight: FontWeight.bold, fontSize: 15)),
                                    ],
                                  ),
                                ),
                                Radio<int>(
                                  value: idx,
                                  groupValue: _selectedRoomIdx,
                                  activeColor: const Color(0xFFD4AF37),
                                  onChanged: (val) => setState(() => _selectedRoomIdx = val),
                                ),
                              ],
                            ),
                          ),
                        );
                      }),

                      const SizedBox(height: 100),
                    ],
                  ),
                ),
              ],
            ),
          ),

          // Sticky Bottom Booking Bar
          Positioned(
            bottom: 0,
            left: 0,
            right: 0,
            child: Container(
              padding: const EdgeInsets.all(18),
              decoration: BoxDecoration(
                color: const Color(0xFF1E293B),
                borderRadius: const BorderRadius.vertical(top: Radius.circular(20)),
                boxShadow: [
                  BoxShadow(color: Colors.black.withOpacity(0.5), blurRadius: 16, offset: const Offset(0, -4)),
                ],
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.between,
                children: [
                  Column(
                    mainAxisSize: MainAxisSize.min,
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('Total Price (+Taxes)', style: TextStyle(color: Colors.white54, fontSize: 10)),
                      Text(
                        _selectedRoomIdx != null ? '₹${_rooms[_selectedRoomIdx!]['price']}' : '₹${hotel['price']}',
                        style: const TextStyle(color: Color(0xFFD4AF37), fontSize: 20, fontWeight: FontWeight.bold),
                      ),
                    ],
                  ),
                  ElevatedButton(
                    style: ElevatedButton.styleFrom(
                      backgroundColor: const Color(0xFFD4AF37),
                      padding: const EdgeInsets.symmetric(horizontal: 28, vertical: 14),
                    ),
                    onPressed: () {
                      ScaffoldMessenger.of(context).showSnackBar(
                        const SnackBar(
                          content: Text('Booking Confirmed! Digital Boarding Pass with QR generated. 🎉'),
                          backgroundColor: Colors.green,
                        ),
                      );
                    },
                    child: const Text('PROCEED TO BOOK 🚀', style: TextStyle(color: Colors.black, fontWeight: FontWeight.bold, fontSize: 13)),
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}
