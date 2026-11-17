import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class WeatherIntegrationScreen extends StatefulWidget {
  const WeatherIntegrationScreen({super.key});

  @override
  State<WeatherIntegrationScreen> createState() => _WeatherIntegrationScreenState();
}

class _WeatherIntegrationScreenState extends State<WeatherIntegrationScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  Map<String, dynamic>? _setting;
  Map<String, dynamic>? _weather;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/weather');
      setState(() {
        _setting = res['setting'];
        _weather = res['weather'];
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
      appBar: AppBar(title: const Text('Weather Integration')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  if (_setting != null)
                    Text('Hotel Location: ${_setting?['hotel_address'] ?? 'N/A'} (${_setting?['latitude'] ?? 'N/A'}, ${_setting?['longitude'] ?? 'N/A'})'),
                  const SizedBox(height: 12),
                  if (_weather == null)
                    const Text('Weather unavailable (missing API key or coordinates)', style: TextStyle(color: MistralColors.muted))
                  else
                    Card(
                      child: ListTile(
                        leading: const Icon(Icons.cloud),
                        title: Text('${_weather?['name'] ?? 'Location'} • ${_weather?['weather']?[0]?['main'] ?? ''}'),
                        subtitle: Text('Temp: ${_weather?['main']?['temp'] ?? ''}°C • Humidity: ${_weather?['main']?['humidity'] ?? ''}%'),
                        trailing: Text('${_weather?['sys']?['country'] ?? ''}'),
                      ),
                    ),
                ],
              ),
            ),
    );
  }
}
