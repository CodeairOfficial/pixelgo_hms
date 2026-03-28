import 'package:flutter/material.dart';
import '../../../../../core/api/api_client.dart';

class BarTopItemsScreen extends StatefulWidget {
  const BarTopItemsScreen({Key? key}) : super(key: key);

  @override
  _BarTopItemsScreenState createState() => _BarTopItemsScreenState();
}

class _BarTopItemsScreenState extends State<BarTopItemsScreen> {
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  Future<void> _fetchData() async {
    try {
      final response = await ApiClient().get('owner/bar/report/top-items');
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
      appBar: AppBar(title: const Text('Bar Top Items Report')),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : const Center(child: Text('Bar Top Items Data will be displayed here.')),
    );
  }
}
