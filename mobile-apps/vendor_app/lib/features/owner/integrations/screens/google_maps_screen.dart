import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class GoogleMapsIntegrationScreen extends StatefulWidget {
  const GoogleMapsIntegrationScreen({super.key});

  @override
  State<GoogleMapsIntegrationScreen> createState() => _GoogleMapsIntegrationScreenState();
}

class _GoogleMapsIntegrationScreenState extends State<GoogleMapsIntegrationScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _hotels = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/maps');
      setState(() {
        _hotels = res['hotels'] ?? [];
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Google Maps Integration')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: ListView.separated(
                itemCount: _hotels.length,
                separatorBuilder: (_, __) => const Divider(height: 1),
                itemBuilder: (ctx, i) {
                  final h = _hotels[i];
                  return ListTile(
                    leading: const CircleAvatar(child: Icon(Icons.location_pin)),
                    title: Text(h['hotel']?['name'] ?? 'Hotel'),
                    subtitle: Text('Lat: ${h['latitude'] ?? 'N/A'}  •  Lng: ${h['longitude'] ?? 'N/A'}\nPlace ID: ${h['google_place_id'] ?? 'N/A'}'),
                  );
                },
              ),
            ),
    );
  }
}
