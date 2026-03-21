import 'package:flutter/material.dart';
import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import 'package:hotel_app/core/constants/app_constants.dart';

class CreateEventBookingScreen extends StatefulWidget {
  const CreateEventBookingScreen({Key? key}) : super(key: key);

  @override
  _CreateEventBookingScreenState createState() => _CreateEventBookingScreenState();
}

class _CreateEventBookingScreenState extends State<CreateEventBookingScreen> {
  final _formKey = GlobalKey<FormState>();
  final _eventNameController = TextEditingController();
  final _guestCountController = TextEditingController();
  final _hallPriceController = TextEditingController();
  
  String? _selectedVenue;
  String? _selectedPackage;
  DateTime? _eventDate;
  TimeOfDay? _startTime;
  TimeOfDay? _endTime;

  List<dynamic> _venues = [];
  List<dynamic> _packages = [];
  bool _isLoadingData = true;
  bool _isSubmitting = false;

  @override
  void initState() {
    super.initState();
    _fetchDashboardData();
  }

  Future<void> _fetchDashboardData() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('auth_token');
      
      final response = await http.get(
        Uri.parse('${AppConstants.baseUrl}owner/events/dashboard'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      );

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['success'] == true) {
          setState(() {
            _venues = data['data']['venues'] ?? [];
            _packages = data['data']['packages'] ?? [];
            _isLoadingData = false;
          });
        }
      } else {
        setState(() => _isLoadingData = false);
      }
    } catch (e) {
      setState(() => _isLoadingData = false);
    }
  }

  Future<void> _submitBooking() async {
    if (!_formKey.currentState!.validate() || _eventDate == null || _startTime == null || _endTime == null) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please fill all required fields including dates and times')));
      return;
    }

    setState(() => _isSubmitting = true);

    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('auth_token');
      
      final String dateStr = "${_eventDate!.year}-${_eventDate!.month.toString().padLeft(2, '0')}-${_eventDate!.day.toString().padLeft(2, '0')}";
      final String startStr = "${_startTime!.hour.toString().padLeft(2, '0')}:${_startTime!.minute.toString().padLeft(2, '0')}";
      final String endStr = "${_endTime!.hour.toString().padLeft(2, '0')}:${_endTime!.minute.toString().padLeft(2, '0')}";

      final response = await http.post(
        Uri.parse('${AppConstants.baseUrl}owner/events/bookings'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
        body: json.encode({
          'event_name': _eventNameController.text,
          'venue_id': _selectedVenue,
          'package_id': _selectedPackage,
          'guest_count': int.tryParse(_guestCountController.text) ?? 1,
          'event_date': dateStr,
          'start_time': startStr,
          'end_time': endStr,
          'hall_price': double.tryParse(_hallPriceController.text) ?? 0.0,
        }),
      );

      final data = json.decode(response.body);

      if (response.statusCode == 200 || response.statusCode == 201) {
        if (data['success'] == true) {
          ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Booking Created Successfully')));
          Navigator.pop(context, true); // Return true to indicate success
        } else {
          ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(data['message'] ?? 'Failed to create booking')));
        }
      } else {
        // Handle validation errors or conflict (409)
        String errorMsg = data['message'] ?? 'Failed to create booking';
        if (data['errors'] != null) {
           errorMsg = data['errors'].values.first[0];
        }
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(errorMsg)));
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('An error occurred. Please try again.')));
    } finally {
      setState(() => _isSubmitting = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Create Event Booking'),
      ),
      body: _isLoadingData 
        ? const Center(child: CircularProgressIndicator())
        : Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(16.0),
          children: [
            TextFormField(
              controller: _eventNameController,
              decoration: const InputDecoration(labelText: 'Event Name', border: OutlineInputBorder()),
              validator: (v) => v!.isEmpty ? 'Required' : null,
            ),
            const SizedBox(height: 16),
            DropdownButtonFormField<String>(
              decoration: const InputDecoration(labelText: 'Select Venue', border: OutlineInputBorder()),
              value: _selectedVenue,
              items: _venues.map<DropdownMenuItem<String>>((v) => DropdownMenuItem(value: v['id'].toString(), child: Text(v['name']))).toList(),
              onChanged: (v) => setState(() => _selectedVenue = v),
              validator: (v) => v == null ? 'Required' : null,
            ),
            const SizedBox(height: 16),
            DropdownButtonFormField<String>(
              decoration: const InputDecoration(labelText: 'Select Package (Optional)', border: OutlineInputBorder()),
              value: _selectedPackage,
              items: _packages.map<DropdownMenuItem<String>>((p) => DropdownMenuItem(value: p['id'].toString(), child: Text(p['name']))).toList(),
              onChanged: (v) => setState(() => _selectedPackage = v),
            ),
            const SizedBox(height: 16),
            TextFormField(
              controller: _guestCountController,
              decoration: const InputDecoration(labelText: 'Expected Guests', border: OutlineInputBorder()),
              keyboardType: TextInputType.number,
              validator: (v) => v!.isEmpty ? 'Required' : null,
            ),
            const SizedBox(height: 16),
            Row(
              children: [
                Expanded(
                  child: ElevatedButton.icon(
                    icon: const Icon(Icons.calendar_today),
                    label: Text(_eventDate == null ? 'Select Date' : _eventDate!.toString().split(' ')[0]),
                    onPressed: () async {
                      final d = await showDatePicker(
                        context: context,
                        initialDate: DateTime.now(),
                        firstDate: DateTime.now(),
                        lastDate: DateTime(2030),
                      );
                      if (d != null) setState(() => _eventDate = d);
                    },
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),
            Row(
              children: [
                Expanded(
                  child: ElevatedButton.icon(
                    icon: const Icon(Icons.access_time),
                    label: Text(_startTime == null ? 'Start Time' : _startTime!.format(context)),
                    onPressed: () async {
                      final t = await showTimePicker(context: context, initialTime: TimeOfDay.now());
                      if (t != null) setState(() => _startTime = t);
                    },
                  ),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: ElevatedButton.icon(
                    icon: const Icon(Icons.access_time_filled),
                    label: Text(_endTime == null ? 'End Time' : _endTime!.format(context)),
                    onPressed: () async {
                      final t = await showTimePicker(context: context, initialTime: TimeOfDay.now());
                      if (t != null) setState(() => _endTime = t);
                    },
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),
            TextFormField(
              controller: _hallPriceController,
              decoration: const InputDecoration(labelText: 'Hall Price', border: OutlineInputBorder()),
              keyboardType: TextInputType.number,
              validator: (v) => v!.isEmpty ? 'Required' : null,
            ),
            const SizedBox(height: 32),
            ElevatedButton(
              style: ElevatedButton.styleFrom(padding: const EdgeInsets.all(16)),
              onPressed: _isSubmitting ? null : _submitBooking,
              child: _isSubmitting 
                ? const SizedBox(height: 20, width: 20, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                : const Text('Save Event Booking (Generate BEO)'),
            )
          ],
        ),
      ),
    );
  }
}
