import 'package:flutter/material.dart';
import '../../../../../core/api/api_client.dart';

class BanquetRevenueScreen extends StatefulWidget {
  const BanquetRevenueScreen({Key? key}) : super(key: key);

  @override
  _BanquetRevenueScreenState createState() => _BanquetRevenueScreenState();
}

class _BanquetRevenueScreenState extends State<BanquetRevenueScreen> {
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  Future<void> _fetchData() async {
    try {
      final response = await ApiClient().get('owner/banquet/report/revenue');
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
      appBar: AppBar(title: const Text('Banquet Revenue Reports')),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : const Center(child: Text('Banquet Revenue Data will be displayed here.')),
    );
  }
}
