import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:provider/provider.dart';
import '../providers/auth_provider.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

class ShiftSelectionScreen extends StatefulWidget {
  const ShiftSelectionScreen({super.key});

  @override
  State<ShiftSelectionScreen> createState() => _ShiftSelectionScreenState();
}

class _ShiftSelectionScreenState extends State<ShiftSelectionScreen> {
  final ApiClient _api = ApiClient();
  final _storage = const FlutterSecureStorage();
  bool _isLoading = true;
  String? _error;

  List<String> _businessModes = [];
  bool _isLocked = false;
  List<dynamic> _hotels = [];

  String? _selectedMode;
  dynamic _selectedHotel;

  @override
  void initState() {
    super.initState();
    _fetchOptions();
  }

  Future<void> _fetchOptions() async {
    try {
      final res = await _api.get('/shift/options');
      if (res['remark'] == 'shift_bypass') {
        if (mounted) context.go('/dashboard');
        return;
      }
      
      final data = res['data'] ?? res;
      if(mounted) {
        setState(() {
          _businessModes = List<String>.from(data['business_modes'] ?? []);
          _isLocked = data['is_locked'] == true;
          _hotels = data['hotels'] ?? [];
          _isLoading = false;

          if (_isLocked && _businessModes.isNotEmpty) {
            _selectedMode = _businessModes.first;
          }
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _error = 'Failed to load shift options: $e';
          _isLoading = false;
        });
      }
    }
  }

  Future<void> _startShift() async {
    if (_selectedMode == null || _selectedHotel == null) return;
    
    setState(() => _isLoading = true);
    try {
      final res = await _api.post('/shift/start', {
        'business_mode': _selectedMode,
        'hotel_id': _selectedHotel['id'],
      });
      final data = res['data'] ?? res;
      final activeHotelId = data['active_hotel_id']?.toString() ?? _selectedHotel['id']?.toString();
      if (activeHotelId != null && activeHotelId.isNotEmpty) {
        await _storage.write(key: 'active_hotel_id', value: activeHotelId);
      }
      // If postRaw doesn't throw, the request was successful
      if (mounted) context.go('/dashboard');
    } catch (e) {
      if(mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString()))
        );
        setState(() => _isLoading = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return const Scaffold(body: Center(child: CircularProgressIndicator()));
    }

    if (_error != null) {
      return Scaffold(
        body: Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Text(_error!, style: const TextStyle(color: Colors.red)),
              TextButton(onPressed: _fetchOptions, child: const Text('Retry'))
            ],
          ),
        ),
      );
    }

    final filteredHotels = _hotels.where((h) => h['business_type'] == _selectedMode).toList();

    return Scaffold(
      backgroundColor: Colors.grey[100],
      appBar: AppBar(
        title: const Text('Start Your Shift'),
        elevation: 0,
        backgroundColor: Colors.white,
        foregroundColor: Colors.black,
        automaticallyImplyLeading: false,
      ),
      body: Center(
        child: Container(
          constraints: const BoxConstraints(maxWidth: 500),
          padding: const EdgeInsets.all(24),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              const Text('Select Business Module', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
              const SizedBox(height: 12),
              Wrap(
                spacing: 10,
                runSpacing: 10,
                children: _businessModes.map((mode) {
                  final isSelected = _selectedMode == mode;
                  if (_isLocked && !isSelected) return const SizedBox.shrink();

                  return ChoiceChip(
                    label: Text(mode.toUpperCase()),
                    selected: isSelected,
                    onSelected: (selected) {
                      setState(() {
                        _selectedMode = selected ? mode : null;
                        _selectedHotel = null; // reset property
                      });
                    },
                    selectedColor: Colors.blue,
                    labelStyle: TextStyle(color: isSelected ? Colors.white : Colors.black87),
                  );
                }).toList(),
              ),
              const SizedBox(height: 32),
              
              const Text('Select Property', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
              const SizedBox(height: 12),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 12),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(8),
                  border: Border.all(color: Colors.grey.shade300)
                ),
                child: DropdownButtonHideUnderline(
                  child: DropdownButton<dynamic>(
                    value: _selectedHotel,
                    isExpanded: true,
                    hint: const Text('Select a property...'),
                    items: filteredHotels.map((h) {
                      return DropdownMenuItem<dynamic>(
                        value: h,
                        child: Text(h['name'].toString()),
                      );
                    }).toList(),
                    onChanged: (val) {
                      setState(() => _selectedHotel = val);
                    },
                  )
                ),
              ),

              const SizedBox(height: 32),

              ElevatedButton.icon(
                icon: const Icon(Icons.access_time),
                label: const Text('Clock-In & Start Shift', style: TextStyle(fontSize: 16)),
                style: ElevatedButton.styleFrom(
                  padding: const EdgeInsets.all(16),
                ),
                onPressed: (_selectedMode != null && _selectedHotel != null) ? _startShift : null,
              ),
              const SizedBox(height: 12),
              OutlinedButton.icon(
                icon: const Icon(Icons.logout),
                label: const Text('Cancel & Logout'),
                style: OutlinedButton.styleFrom(
                  padding: const EdgeInsets.all(16)
                ),
                onPressed: () {
                   context.read<AuthProvider>().logout();
                   context.go('/login');
                },
              )
            ],
          ),
        ),
      ),
    );
  }
}
