import 'package:flutter/material.dart';
import '../../../../../core/api/api_client.dart';

class OwnerGstr9Screen extends StatefulWidget {
  const OwnerGstr9Screen({Key? key}) : super(key: key);

  @override
  _OwnerGstr9ScreenState createState() => _OwnerGstr9ScreenState();
}

class _OwnerGstr9ScreenState extends State<OwnerGstr9Screen> {
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  Future<void> _fetchData() async {
    try {
      final response = await ApiClient().get('owner/gst/report/gstr9');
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
      appBar: AppBar(title: const Text('GSTR-9 (Annual) Report')),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : const Center(child: Text('GSTR-9 Data will be displayed here.')),
    );
  }
}
