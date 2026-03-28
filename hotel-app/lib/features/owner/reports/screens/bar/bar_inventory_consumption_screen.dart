import 'package:flutter/material.dart';
import '../../../../../core/api/api_client.dart';

class BarInventoryConsumptionScreen extends StatefulWidget {
  const BarInventoryConsumptionScreen({Key? key}) : super(key: key);

  @override
  _BarInventoryConsumptionScreenState createState() => _BarInventoryConsumptionScreenState();
}

class _BarInventoryConsumptionScreenState extends State<BarInventoryConsumptionScreen> {
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  Future<void> _fetchData() async {
    try {
      final response = await ApiClient().get('owner/bar/report/inventory-consumption');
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
      appBar: AppBar(title: const Text('Bar Inventory Consumption')),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : const Center(child: Text('Bar Inventory Consumption Data will be displayed here.')),
    );
  }
}
