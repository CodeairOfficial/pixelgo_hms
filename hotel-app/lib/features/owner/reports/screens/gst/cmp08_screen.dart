import 'package:flutter/material.dart';
import '../../../../../core/api/api_client.dart';

class OwnerCmp08Screen extends StatefulWidget {
  const OwnerCmp08Screen({Key? key}) : super(key: key);

  @override
  _OwnerCmp08ScreenState createState() => _OwnerCmp08ScreenState();
}

class _OwnerCmp08ScreenState extends State<OwnerCmp08Screen> {
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  Future<void> _fetchData() async {
    try {
      final response = await ApiClient().get('owner/gst/report/cmp08');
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
      appBar: AppBar(title: const Text('CMP-08 (Composition) Report')),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : const Center(child: Text('CMP-08 Data will be displayed here.')),
    );
  }
}
