import 'package:flutter/material.dart';
import 'hotel_detail_screen.dart'; // Or hotel search
import 'banquet_booking_screen.dart';
import 'resort_booking_screen.dart';

class BookingOptionsScreen extends StatelessWidget {
  const BookingOptionsScreen({Key? key}) : super(key: key);

  Widget _buildOptionCard(BuildContext context, String title, String subtitle, IconData icon, Color color, VoidCallback onTap) {
    return Card(
      elevation: 4,
      margin: const EdgeInsets.symmetric(vertical: 10, horizontal: 16),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15)),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(15),
        child: Container(
          padding: const EdgeInsets.all(20),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(15),
            gradient: LinearGradient(
              colors: [color.withOpacity(0.8), color],
              begin: Alignment.topLeft,
              end: Alignment.bottomRight,
            ),
          ),
          child: Row(
            children: [
              Container(
                padding: const EdgeInsets.all(12),
                decoration: const BoxDecoration(
                  color: Colors.white24,
                  shape: BoxShape.circle,
                ),
                child: Icon(icon, color: Colors.white, size: 40),
              ),
              const SizedBox(width: 20),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(title, style: const TextStyle(color: Colors.white, fontSize: 22, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 5),
                    Text(subtitle, style: const TextStyle(color: Colors.white70, fontSize: 14)),
                  ],
                ),
              ),
              const Icon(Icons.arrow_forward_ios, color: Colors.white, size: 20),
            ],
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Bookings', style: TextStyle(color: Colors.black87, fontWeight: FontWeight.bold)),
        backgroundColor: Colors.transparent,
        elevation: 0,
        iconTheme: const IconThemeData(color: Colors.black87),
      ),
      body: ListView(
        physics: const BouncingScrollPhysics(),
        children: [
          const Padding(
            padding: EdgeInsets.all(16.0),
            child: Text('What would you like to book today?', style: TextStyle(fontSize: 24, fontWeight: FontWeight.w800, color: Colors.black87)),
          ),
          _buildOptionCard(
            context, 
            'Hotel', 
            'Book luxury rooms and suites', 
            Icons.hotel, 
            Colors.blue.shade600,
            () => Navigator.push(context, MaterialPageRoute(builder: (_) => const HotelDetailScreen(hotelId: 1))) // Adjust route as per actual hotel search
          ),
          _buildOptionCard(
            context, 
            'Resort', 
            'Day outings & overnight stay packages', 
            Icons.pool, 
            Colors.teal.shade500,
            () => Navigator.push(context, MaterialPageRoute(builder: (_) => const ResortBookingScreen()))
          ),
          _buildOptionCard(
            context, 
            'Banquet Hall & Lawns', 
            'Perfect for events & weddings', 
            Icons.celebration, 
            Colors.purple.shade500,
            () => Navigator.push(context, MaterialPageRoute(builder: (_) => const BanquetBookingScreen()))
          ),
        ],
      ),
    );
  }
}
