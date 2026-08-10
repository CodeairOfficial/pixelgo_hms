import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:provider/provider.dart';
import '../providers/auth_provider.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:shared_core/core/widgets/glass_container.dart';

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
    final size = MediaQuery.of(context).size;
    
    Widget content;
    if (_isLoading) {
      content = const Center(
        child: CircularProgressIndicator(
          valueColor: AlwaysStoppedAnimation<Color>(Color(0xFF6366F1)),
        ),
      );
    } else if (_error != null) {
      content = Center(
        child: GlassContainer(
          width: 400,
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(Icons.error_outline, color: Colors.redAccent, size: 48),
              const SizedBox(height: 16),
              Text(
                _error!,
                style: const TextStyle(color: Colors.white, fontSize: 14),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 20),
              ElevatedButton(
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF6366F1),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                ),
                onPressed: _fetchOptions,
                child: const Text('Retry', style: TextStyle(color: Colors.white)),
              )
            ],
          ),
        ),
      );
    } else {
      final filteredHotels = _hotels.where((h) => h['business_type'] == _selectedMode).toList();
      
      content = Center(
        child: SingleChildScrollView(
          child: Container(
            constraints: const BoxConstraints(maxWidth: 450),
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 24),
            child: GlassContainer(
              padding: const EdgeInsets.all(24),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                mainAxisSize: MainAxisSize.min,
                children: [
                  const Icon(Icons.business_center, color: Color(0xFF6366F1), size: 48),
                  const SizedBox(height: 16),
                  const Text(
                    'Select Business Module',
                    style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.white),
                    textAlign: TextAlign.center,
                  ),
                  const SizedBox(height: 16),
                  Wrap(
                    spacing: 10,
                    runSpacing: 10,
                    alignment: WrapAlignment.center,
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
                        selectedColor: const Color(0xFF6366F1),
                        backgroundColor: Colors.white.withOpacity(0.06),
                        labelStyle: TextStyle(
                          color: isSelected ? Colors.white : Colors.white70,
                          fontWeight: isSelected ? FontWeight.bold : FontWeight.normal,
                        ),
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(8),
                          side: BorderSide(
                            color: isSelected ? const Color(0xFF6366F1) : Colors.white.withOpacity(0.1),
                          ),
                        ),
                      );
                    }).toList(),
                  ),
                  const SizedBox(height: 32),
                  const Text(
                    'Select Property',
                    style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.white),
                    textAlign: TextAlign.center,
                  ),
                  const SizedBox(height: 12),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 12),
                    decoration: BoxDecoration(
                      color: Colors.black.withOpacity(0.3),
                      borderRadius: BorderRadius.circular(8),
                      border: Border.all(color: Colors.white.withOpacity(0.15)),
                    ),
                    child: DropdownButtonHideUnderline(
                      child: DropdownButton<dynamic>(
                        value: _selectedHotel,
                        isExpanded: true,
                        dropdownColor: const Color(0xFF0F1227),
                        hint: const Text('Select a property...', style: TextStyle(color: Colors.white54)),
                        style: const TextStyle(color: Colors.white),
                        icon: const Icon(Icons.arrow_drop_down, color: Colors.white70),
                        items: filteredHotels.map((h) {
                          return DropdownMenuItem<dynamic>(
                            value: h,
                            child: Text(h['name'].toString()),
                          );
                        }).toList(),
                        onChanged: (val) {
                          setState(() => _selectedHotel = val);
                        },
                      ),
                    ),
                  ),
                  const SizedBox(height: 40),
                  
                  // Clock-in button
                  Container(
                    decoration: BoxDecoration(
                      borderRadius: BorderRadius.circular(12),
                      gradient: (_selectedMode != null && _selectedHotel != null)
                          ? const LinearGradient(
                              colors: [Color(0xFF6366F1), Color(0xFFEC4899)],
                            )
                          : null,
                      color: (_selectedMode == null || _selectedHotel == null)
                          ? Colors.white.withOpacity(0.08)
                          : null,
                      boxShadow: (_selectedMode != null && _selectedHotel != null)
                          ? [
                              BoxShadow(
                                color: const Color(0xFF6366F1).withOpacity(0.4),
                                blurRadius: 16,
                                offset: const Offset(0, 4),
                              ),
                            ]
                          : null,
                    ),
                    child: ElevatedButton.icon(
                      icon: const Icon(Icons.access_time, color: Colors.white),
                      label: const Text('Clock-In & Start Shift', style: TextStyle(fontSize: 16, color: Colors.white, fontWeight: FontWeight.bold)),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.transparent,
                        shadowColor: Colors.transparent,
                        padding: const EdgeInsets.all(16),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                      ),
                      onPressed: (_selectedMode != null && _selectedHotel != null) ? _startShift : null,
                    ),
                  ),
                  
                  const SizedBox(height: 16),
                  
                  OutlinedButton.icon(
                    icon: const Icon(Icons.logout, color: Colors.white70),
                    label: const Text('Cancel & Logout', style: TextStyle(color: Colors.white70)),
                    style: OutlinedButton.styleFrom(
                      padding: const EdgeInsets.all(16),
                      side: BorderSide(color: Colors.white.withOpacity(0.2)),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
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
        ),
      );
    }

    return Scaffold(
      backgroundColor: Colors.transparent,
      body: Stack(
        children: [
          // Background mesh and orbs
          Container(
            decoration: const BoxDecoration(
              gradient: LinearGradient(
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
                colors: [
                  Color(0xFF050714),
                  Color(0xFF0C102C),
                  Color(0xFF030409),
                ],
              ),
            ),
          ),
          Positioned(
            top: -120,
            right: -120,
            child: Container(
              width: 320,
              height: 320,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                gradient: RadialGradient(
                  colors: [
                    const Color(0xFF6366F1).withOpacity(0.38),
                    const Color(0xFF6366F1).withOpacity(0.0),
                  ],
                ),
              ),
            ),
          ),
          Positioned(
            bottom: -80,
            left: -80,
            child: Container(
              width: 350,
              height: 350,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                gradient: RadialGradient(
                  colors: [
                    const Color(0xFFEC4899).withOpacity(0.32),
                    const Color(0xFFEC4899).withOpacity(0.0),
                  ],
                ),
              ),
            ),
          ),
          Positioned(
            top: size.height * 0.35,
            right: size.width * 0.05,
            child: Container(
              width: 250,
              height: 250,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                gradient: RadialGradient(
                  colors: [
                    const Color(0xFF06B6D4).withOpacity(0.18),
                    const Color(0xFF06B6D4).withOpacity(0.0),
                  ],
                ),
              ),
            ),
          ),
          
          // Scaffold content
          Scaffold(
            backgroundColor: Colors.transparent,
            appBar: AppBar(
              title: const Text('Start Your Shift', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
              elevation: 0,
              backgroundColor: Colors.transparent,
              centerTitle: true,
              automaticallyImplyLeading: false,
            ),
            body: content,
          ),
        ],
      ),
    );
  }
}
