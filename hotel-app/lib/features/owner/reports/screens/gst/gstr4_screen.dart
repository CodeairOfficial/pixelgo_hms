import 'package:flutter/material.dart';
import '../../../../../core/api/api_client.dart';

class OwnerGstr4Screen extends StatefulWidget {
  const OwnerGstr4Screen({Key? key}) : super(key: key);

  @override
  _OwnerGstr4ScreenState createState() => _OwnerGstr4ScreenState();
}

class _OwnerGstr4ScreenState extends State<OwnerGstr4Screen> {
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  Future<void> _fetchData() async {
    try {
      final response = await ApiClient().get('owner/gst/report/gstr4');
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
      appBar: AppBar(title: const Text('GSTR-4 (Composition) Report')),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : const Center(child: Text('GSTR-4 Data will be displayed here.')),
    );
  }
}
