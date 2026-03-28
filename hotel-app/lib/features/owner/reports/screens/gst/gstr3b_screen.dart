import 'package:flutter/material.dart';
import '../../../../../core/api/api_client.dart';

class OwnerGstr3bScreen extends StatefulWidget {
  const OwnerGstr3bScreen({Key? key}) : super(key: key);

  @override
  _OwnerGstr3bScreenState createState() => _OwnerGstr3bScreenState();
}

class _OwnerGstr3bScreenState extends State<OwnerGstr3bScreen> {
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  Future<void> _fetchData() async {
    try {
      final response = await ApiClient().get('owner/gst/report/gstr3b');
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
      appBar: AppBar(title: const Text('GSTR-3B (Summary) Report')),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : const Center(child: Text('GSTR-3B Data will be displayed here.')),
    );
  }
}
