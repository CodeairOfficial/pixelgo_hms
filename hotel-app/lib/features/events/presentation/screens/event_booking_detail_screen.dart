import 'package:flutter/material.dart';
import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import 'package:hotel_app/core/constants/app_constants.dart';

class EventBookingDetailScreen extends StatefulWidget {
  final Map<String, dynamic> booking;
  const EventBookingDetailScreen({Key? key, required this.booking}) : super(key: key);

  @override
  _EventBookingDetailScreenState createState() => _EventBookingDetailScreenState();
}

class _EventBookingDetailScreenState extends State<EventBookingDetailScreen> {
  
  Map<String, dynamic> _currentBooking = {};
  bool _isUpdating = false;

  @override
  void initState() {
    super.initState();
    _currentBooking = widget.booking;
  }

  Future<void> _addItemToBEO(String itemName, String quantity, String unitPrice) async {
    setState(() => _isUpdating = true);
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('auth_token');
      
      final response = await http.post(
        Uri.parse('${AppConstants.baseUrl}owner/events/bookings/${_currentBooking['id']}/add-item'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
        body: json.encode({
          'item_name': itemName,
          'quantity': int.tryParse(quantity) ?? 1,
          'unit_price': double.tryParse(unitPrice) ?? 0.0,
        }),
      );

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['success'] == true) {
          setState(() {
            _currentBooking = data['data'];
          });
          ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Item added to BEO bill')));
        }
      } else {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Failed to add item')));
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Network Error')));
    } finally {
      setState(() => _isUpdating = false);
    }
  }

  void _showAddFnbModal() {
    final itemNameController = TextEditingController();
    final quantityController = TextEditingController();
    final unitPriceController = TextEditingController();

    showDialog(
      context: context,
      builder: (context) {
        return AlertDialog(
          title: const Text('Add F&B / POS Item'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextFormField(controller: itemNameController, decoration: const InputDecoration(labelText: 'Item Name')),
              TextFormField(controller: quantityController, decoration: const InputDecoration(labelText: 'Quantity'), keyboardType: TextInputType.number),
              TextFormField(controller: unitPriceController, decoration: const InputDecoration(labelText: 'Unit Price'), keyboardType: TextInputType.number),
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () {
                Navigator.pop(context);
                if (itemNameController.text.isNotEmpty && quantityController.text.isNotEmpty && unitPriceController.text.isNotEmpty) {
                  _addItemToBEO(itemNameController.text, quantityController.text, unitPriceController.text);
                }
              },
              child: const Text('Add to Bill'),
            ),
          ],
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    final b = _currentBooking;
    return Scaffold(
      appBar: AppBar(title: Text('BEO: ${b['booking_number'] ?? ''}')),
      body: _isUpdating 
        ? const Center(child: CircularProgressIndicator()) 
        : SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Card(
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(b['event_name'] ?? '', style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
                    const Divider(),
                    Text('Date: ${b['event_date']}'),
                    Text('Time: ${b['start_time']} - ${b['end_time']}'),
                    Text('Guests: ${b['guest_count']}'),
                    const SizedBox(height: 10),
                    Chip(label: Text((b['status'] ?? 'pending').toUpperCase())),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 20),
            const Text('Financials (BEO)', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            Card(
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  children: [
                    Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [const Text('Subtotal'), Text('₹${b['subtotal']}')]),
                    Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [const Text('Tax (GST)'), Text('₹${b['tax']}')]),
                    const Divider(),
                    Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [const Text('Total', style: TextStyle(fontWeight: FontWeight.bold)), Text('₹${b['total_amount']}', style: const TextStyle(fontWeight: FontWeight.bold))]),
                    Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [const Text('Paid Deposit', style: TextStyle(color: Colors.green)), Text('₹${b['paid_amount'] ?? 0}', style: const TextStyle(color: Colors.green))]),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 20),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                icon: const Icon(Icons.restaurant),
                label: const Text('Add F&B / Inventory Item'),
                onPressed: _showAddFnbModal,
              ),
            ),
          ],
        ),
      ),
    );
  }
}
