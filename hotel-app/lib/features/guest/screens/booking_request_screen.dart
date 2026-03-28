import 'package:flutter/material.dart';

class BookingRequestScreen extends StatelessWidget {
  final int? hotelId;
  final int? roomId;
  
  const BookingRequestScreen({super.key, this.hotelId, this.roomId});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Booking Request'),
      ),
      body: const Center(
        child: Padding(
          padding: EdgeInsets.all(20),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(Icons.info_outline, size: 64, color: Colors.blue),
              SizedBox(height: 20),
              Text(
                'Legacy Booking Screen',
                style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
              ),
              SizedBox(height: 12),
              Text(
                'This screen is kept as a fallback for older routes. For quick booking, use the bottom sheet from the hotel detail screen.',
                textAlign: TextAlign.center,
                style: TextStyle(fontSize: 16, color: Colors.grey),
              ),
              SizedBox(height: 20),
              Text(
                'To use the new 60-second booking flow:',
                textAlign: TextAlign.center,
                style: TextStyle(fontWeight: FontWeight.bold),
              ),
              SizedBox(height: 12),
              Text('1. Go to hotel details'),
              Text('2. Tap "Book Now" on any room'),
              Text('3. Use the quick booking bottom sheet'),
              Text('4. Pay directly with Razorpay'),
            ],
          ),
        ),
      ),
    );
  }
}