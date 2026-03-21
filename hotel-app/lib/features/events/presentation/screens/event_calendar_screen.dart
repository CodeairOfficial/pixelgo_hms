import 'package:flutter/material.dart';
import 'package:table_calendar/table_calendar.dart';
import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import 'event_booking_detail_screen.dart';
import 'package:hotel_app/core/constants/app_constants.dart';

class EventCalendarScreen extends StatefulWidget {
  const EventCalendarScreen({Key? key}) : super(key: key);

  @override
  _EventCalendarScreenState createState() => _EventCalendarScreenState();
}

class _EventCalendarScreenState extends State<EventCalendarScreen> {
  DateTime _focusedDay = DateTime.now();
  DateTime? _selectedDay;
  Map<DateTime, List<dynamic>> _events = {};
  bool _isLoading = false;

  @override
  void initState() {
    super.initState();
    _selectedDay = _focusedDay;
    _fetchEvents();
  }

  Future<void> _fetchEvents() async {
    setState(() => _isLoading = true);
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
          final List<dynamic> bookings = data['data'];
          final Map<DateTime, List<dynamic>> groupedEvents = {};
          
          for (var booking in bookings) {
            final dateStr = booking['event_date'];
            if (dateStr != null) {
              final date = DateTime.parse(dateStr);
              // Normalize date to remove time part for table_calendar
              final normalizedDate = DateTime.utc(date.year, date.month, date.day);
              if (groupedEvents[normalizedDate] == null) {
                groupedEvents[normalizedDate] = [];
              }
              groupedEvents[normalizedDate]!.add(booking);
            }
          }
          
          setState(() {
            _events = groupedEvents;
          });
        }
      }
    } catch (e) {
      // Handle error quietly in UI for now
    } finally {
      setState(() => _isLoading = false);
    }
  }

  List<dynamic> _getEventsForDay(DateTime day) {
    // Normalize the requested day
    final normalizedDate = DateTime.utc(day.year, day.month, day.day);
    return _events[normalizedDate] ?? [];
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Event Calendar'),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: _fetchEvents,
          )
        ],
      ),
      body: Column(
        children: [
          TableCalendar(
            firstDay: DateTime.utc(2020, 1, 1),
            lastDay: DateTime.utc(2030, 12, 31),
            focusedDay: _focusedDay,
            selectedDayPredicate: (day) => isSameDay(_selectedDay, day),
            onDaySelected: (selectedDay, focusedDay) {
              setState(() {
                _selectedDay = selectedDay;
                _focusedDay = focusedDay;
              });
            },
            eventLoader: _getEventsForDay,
            calendarStyle: const CalendarStyle(
              markerDecoration: BoxDecoration(
                color: Colors.blue,
                shape: BoxShape.circle,
              ),
            ),
          ),
          const SizedBox(height: 8.0),
          Expanded(
            child: _isLoading 
              ? const Center(child: CircularProgressIndicator())
              : _buildEventList(),
          ),
        ],
      ),
    );
  }

  Widget _buildEventList() {
    final selectedEvents = _selectedDay != null ? _getEventsForDay(_selectedDay!) : [];
    
    if (selectedEvents.isEmpty) {
      return const Center(child: Text('No events scheduled for this day.'));
    }

    return ListView.builder(
      itemCount: selectedEvents.length,
      itemBuilder: (context, index) {
        final event = selectedEvents[index];
        return Card(
          margin: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 8.0),
          child: ListTile(
            leading: const Icon(Icons.event, color: Colors.blue),
            title: Text(event['event_name'] ?? 'Unnamed Event'),
            subtitle: Text('${event['start_time']} - ${event['end_time']} | Venue: ${event['venue']?['name'] ?? 'N/A'}'),
            trailing: Chip(
              label: Text(
                (event['status'] ?? 'Pending').toUpperCase(),
                style: const TextStyle(fontSize: 10, color: Colors.white),
              ),
              backgroundColor: event['status'] == 'approved' ? Colors.green : Colors.orange,
            ),
            onTap: () {
              Navigator.push(
                context,
                MaterialPageRoute(
                  builder: (context) => EventBookingDetailScreen(booking: event),
                ),
              );
            },
          ),
        );
      },
    );
  }
}
