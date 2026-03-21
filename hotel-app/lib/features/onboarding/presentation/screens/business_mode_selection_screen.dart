import 'package:flutter/material.dart';
import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import 'package:hotel_app/core/constants/app_constants.dart';

class BusinessModeSelectionScreen extends StatefulWidget {
  const BusinessModeSelectionScreen({Key? key}) : super(key: key);

  @override
  _BusinessModeSelectionScreenState createState() => _BusinessModeSelectionScreenState();
}

class _BusinessModeSelectionScreenState extends State<BusinessModeSelectionScreen> {
  final Map<String, bool> _modes = {
    'Hotel': false,
    'Restaurant': false,
    'Bar': false,
    'Banquet': false,
  };

  bool _isSubmitting = false;

  Future<void> _submitSelection() async {
    final selectedModes = _modes.entries
        .where((entry) => entry.value)
        .map((entry) => entry.key)
        .toList();

    if (selectedModes.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Please select at least one business mode.')),
      );
      return;
    }

    setState(() => _isSubmitting = true);

    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('auth_token');

      final response = await http.post(
        Uri.parse('${AppConstants.baseUrl}owner/onboarding/business-modes'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
        body: json.encode({
          'business_modes': selectedModes,
        }),
      );

      if (response.statusCode == 200) {
        // Proceed to Documents Upload Screen
        Navigator.of(context).pushReplacementNamed('/onboarding/documents');
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Failed to update business modes. Please try again.')),
        );
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Network error. Please try again.')),
      );
    } finally {
      setState(() => _isSubmitting = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Select Business Mode'),
        centerTitle: true,
      ),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            const Text(
              'Customize Your Experience',
              style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
              textAlign: TextAlign.center,
            ),
            const SizedBox(height: 10),
            const Text(
              'Select one or multiple modes to configure your unified dashboard, reports, and master billing features.',
              textAlign: TextAlign.center,
              style: TextStyle(color: Colors.grey),
            ),
            const SizedBox(height: 30),
            Expanded(
              child: ListView(
                children: _modes.keys.map((String mode) {
                  return Card(
                    margin: const EdgeInsets.symmetric(vertical: 8.0),
                    child: CheckboxListTile(
                      title: Text(mode, style: const TextStyle(fontWeight: FontWeight.w600)),
                      subtitle: Text(_getDescription(mode)),
                      value: _modes[mode],
                      onChanged: (bool? value) {
                        setState(() {
                          _modes[mode] = value ?? false;
                        });
                      },
                      secondary: _getIcon(mode),
                    ),
                  );
                }).toList(),
              ),
            ),
            ElevatedButton(
              onPressed: _isSubmitting ? null : _submitSelection,
              style: ElevatedButton.styleFrom(
                padding: const EdgeInsets.symmetric(vertical: 16),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(8),
                ),
              ),
              child: _isSubmitting 
                  ? const SizedBox(height: 20, width: 20, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                  : const Text('Continue to Documents', style: TextStyle(fontSize: 18)),
            ),
          ],
        ),
      ),
    );
  }

  String _getDescription(String mode) {
    switch (mode) {
      case 'Hotel': return 'Manage rooms, bookings, and front desk operations.';
      case 'Restaurant': return 'POS, kitchen orders, tables, and food menus.';
      case 'Bar': return 'Liquor inventory, bar POS, and compliance reports.';
      case 'Banquet': return 'Event hall bookings, catering, and lawn management.';
      default: return '';
    }
  }

  Widget _getIcon(String mode) {
    IconData iconData;
    switch (mode) {
      case 'Hotel': iconData = Icons.hotel; break;
      case 'Restaurant': iconData = Icons.restaurant; break;
      case 'Bar': iconData = Icons.local_bar; break;
      case 'Banquet': iconData = Icons.event_seat; break;
      default: iconData = Icons.business;
    }
    return Icon(iconData, color: Theme.of(context).primaryColor);
  }
}