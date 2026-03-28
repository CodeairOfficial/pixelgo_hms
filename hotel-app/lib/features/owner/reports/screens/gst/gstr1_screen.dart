import 'package:flutter/material.dart';
import '../../../../../core/api/api_client.dart';

class OwnerGstr1Screen extends StatefulWidget {
  const OwnerGstr1Screen({Key? key}) : super(key: key);

  @override
  _OwnerGstr1ScreenState createState() => _OwnerGstr1ScreenState();
}

class _OwnerGstr1ScreenState extends State<OwnerGstr1Screen> {
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  Future<void> _fetchData() async {
    try {
      final response = await ApiClient().get('owner/gst/report/gstr1');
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
      appBar: AppBar(title: const Text('GSTR-1 (Sales) Report')),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : const Center(child: Text('GSTR-1 Data will be displayed here.')),
    );
  }
}
