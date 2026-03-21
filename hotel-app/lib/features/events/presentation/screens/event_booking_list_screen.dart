import 'package:flutter/material.dart';
import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import 'package:hotel_app/core/constants/app_constants.dart';

class EventBookingListScreen extends StatefulWidget {
  const EventBookingListScreen({Key? key}) : super(key: key);

  @override
  _EventBookingListScreenState createState() => _EventBookingListScreenState();
}

class _EventBookingListScreenState extends State<EventBookingListScreen> {
  List<dynamic> _bookings = [];
  bool _isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchBookings();
  }

  Future<void> _fetchBookings() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('auth_token');
      
      final response = await http.get(
        Uri.parse('${AppConstants.baseUrl}owner/events/bookings'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      );

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['success'] == true) {
          setState(() {
            _bookings = data['data'];
            _isLoading = false;
          });
        }
      } else {
        setState(() => _isLoading = false);
      }
    } catch (e) {
      setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Event Bookings'),
      ),
      body: _isLoading 
        ? const Center(child: CircularProgressIndicator())
        : _bookings.isEmpty 
          ? const Center(child: Text('No bookings found'))
          : ListView.builder(
              padding: const EdgeInsets.all(16.0),
              itemCount: _bookings.length,
              itemBuilder: (context, index) {
                final booking = _bookings[index];
                return Card(
                  elevation: 2,
                  margin: const EdgeInsets.only(bottom: 12.0),
                  child: ListTile(
                    contentPadding: const EdgeInsets.all(16.0),
                    title: Text(booking['event_name'] ?? 'N/A', style: const TextStyle(fontWeight: FontWeight.bold)),
                    subtitle: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const SizedBox(height: 5),
                        Text('BEO: ${booking['booking_number']}'),
                        Text('Date: ${booking['event_date']}'),
                        Text('Total: ₹${booking['total_amount']}', style: const TextStyle(color: Colors.green, fontWeight: FontWeight.bold)),
                      ],
                    ),
                    trailing: Chip(
                      label: Text((booking['status'] ?? 'pending').toUpperCase(), style: const TextStyle(fontSize: 10, color: Colors.white)),
                      backgroundColor: booking['status'] == 'approved' ? Colors.green : Colors.orange,
                    ),
                  ),
                );
              },
            ),
    );
  }
}
