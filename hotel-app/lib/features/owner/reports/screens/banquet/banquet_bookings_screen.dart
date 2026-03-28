import 'package:flutter/material.dart';
import '../../../../../core/api/api_client.dart';

class BanquetBookingsScreen extends StatefulWidget {
  const BanquetBookingsScreen({Key? key}) : super(key: key);

  @override
  _BanquetBookingsScreenState createState() => _BanquetBookingsScreenState();
}

class _BanquetBookingsScreenState extends State<BanquetBookingsScreen> {
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  Future<void> _fetchData() async {
    try {
      final response = await ApiClient().get('owner/banquet/report/bookings');
      // Handle response data here
    } catch (e) {
      // Handle error
    } finally {
      if (mounted) {
        setState(() {
          isLoading = false;
        });
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Banquet Booking Reports')),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : const Center(child: Text('Banquet Booking Data will be displayed here.')),
    );
  }
}
