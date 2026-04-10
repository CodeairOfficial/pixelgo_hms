import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

import 'resort_packages_screen.dart';

class ResortBookingScreen extends StatefulWidget {
  const ResortBookingScreen({Key? key}) : super(key: key);

  @override
  State<ResortBookingScreen> createState() => _ResortBookingScreenState();
}

class _ResortBookingScreenState extends State<ResortBookingScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _resorts = [];

  @override
  void initState() {
    super.initState();
    _fetchResorts();
  }

  Future<void> _fetchResorts() async {
    try {
      final response = await _api.get('/resorts');
      if (mounted) {
        setState(() {
          _resorts = response['data']['resorts'] ?? [];
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Book Resort Packages', style: TextStyle(color: Colors.black87)),
        backgroundColor: Colors.white,
        iconTheme: const IconThemeData(color: Colors.black87),
        elevation: 0,
      ),
      body: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _resorts.isEmpty
              ? const Center(child: Text('No resorts available at the moment.'))
              : ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: _resorts.length,
                  itemBuilder: (context, index) {
                    final resort = _resorts[index];
                    return Card(
                      margin: const EdgeInsets.only(bottom: 16),
                      elevation: 3,
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                      child: InkWell(
                        onTap: () {
                          Navigator.push(
                            context,
                            MaterialPageRoute(
                              builder: (_) => ResortPackagesScreen(
                                ownerId: resort['id'],
                                resortName: resort['firstname'] + ' ' + resort['lastname'],
                              ),
                            ),
                          );
                        },
                        borderRadius: BorderRadius.circular(12),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Container(
                              height: 150,
                              decoration: BoxDecoration(
                                borderRadius: const BorderRadius.vertical(top: Radius.circular(12)),
                                image: DecorationImage(
                                  image: NetworkImage(resort['image'] ?? 'https://via.placeholder.com/400x150?text=Resort'),
                                  fit: BoxFit.cover,
                                ),
                              ),
                            ),
                            Padding(
                              padding: const EdgeInsets.all(16.0),
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(resort['firstname'] + ' ' + resort['lastname'], style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                                  const SizedBox(height: 8),
                                  const Row(
                                    children: [
                                      Icon(Icons.pool, size: 16, color: Colors.teal),
                                      SizedBox(width: 5),
                                      Text('Day Outings & Overnight Packages'),
                                    ],
                                  ),
                                  const SizedBox(height: 12),
                                  ElevatedButton(
                                    onPressed: () {},
                                    style: ElevatedButton.styleFrom(
                                      backgroundColor: Colors.teal,
                                      minimumSize: const Size(double.infinity, 40),
                                    ),
                                    child: const Text('View Packages'),
                                  ),
                                ],
                              ),
                            ),
                          ],
                        ),
                      ),
                    );
                  },
                ),
    );
  }
}
