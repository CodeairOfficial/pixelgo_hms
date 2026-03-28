import 'package:flutter/material.dart';
import '../../../../../core/api/api_client.dart';

class BarDailySalesScreen extends StatefulWidget {
  const BarDailySalesScreen({Key? key}) : super(key: key);

  @override
  _BarDailySalesScreenState createState() => _BarDailySalesScreenState();
}

class _BarDailySalesScreenState extends State<BarDailySalesScreen> {
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  Future<void> _fetchData() async {
    try {
      final response = await ApiClient().get('owner/bar/report/daily-sales');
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
      appBar: AppBar(title: const Text('Bar Daily Sales Report')),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : const Center(child: Text('Bar Daily Sales Data will be displayed here.')),
    );
  }
}
