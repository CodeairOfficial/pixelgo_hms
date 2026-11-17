import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/api/api_client.dart';


class BanquetBookingScreen extends StatefulWidget {
  final Map<String, dynamic> venue;
  
  const BanquetBookingScreen({super.key, required this.venue});

  @override
  State<BanquetBookingScreen> createState() => _BanquetBookingScreenState();
}

class _BanquetBookingScreenState extends State<BanquetBookingScreen> {
  final ApiClient _api = ApiClient();
  DateTime? _selectedDate;
  DateTime? _endDate;
  String _selectedDuration = 'full_day'; // 'half_day', 'full_day', 'custom'
  int _guestCount = 50;
  double _totalPrice = 0;
  Map<String, dynamic>? _selectedPackage;
  // A2: packages + live availability from the server.
  List<dynamic> _packages = [];
  bool _loadingPackages = false;
  String? _availabilityMessage;
  String? _alternativeDate;
  bool _checkingAvailability = false;

  @override
  void initState() {
    super.initState();
    _calculateTotal();
    _loadPackages();
  }

  String _dateStr(DateTime d) =>
      '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

  Future<void> _loadPackages() async {
    final venueId = widget.venue['id'];
    if (venueId == null) return;
    setState(() => _loadingPackages = true);
    try {
      final res = await _api
          .getRaw('/api/user/banquets/venues/$venueId/packages');
      final data = res is Map ? res['data'] : null;
      if (!mounted) return;
      setState(() {
        _packages = data is Map && data['packages'] is List
            ? List<dynamic>.from(data['packages'])
            : [];
        _loadingPackages = false;
      });
    } catch (_) {
      if (mounted) setState(() => _loadingPackages = false);
    }
  }

  Future<void> _checkAvailability(DateTime date) async {
    final venueId = widget.venue['id'];
    if (venueId == null) return;
    setState(() => _checkingAvailability = true);
    try {
      final res = await _api.postRaw('/api/user/banquets/check-availability', {
        'venue_id': venueId,
        'event_date': _dateStr(date),
      });
      final data = res is Map ? res['data'] : null;
      if (!mounted) return;
      setState(() {
        _availabilityMessage = data?['message']?.toString();
        _alternativeDate = data?['alternative_date']?.toString();
        _checkingAvailability = false;
      });
    } catch (_) {
      if (mounted) {
        setState(() {
          _availabilityMessage = null;
          _alternativeDate = null;
          _checkingAvailability = false;
        });
      }
    }
  }

  void _calculateTotal() {
    double basePrice = double.tryParse(widget.venue['base_price']?.toString() ?? '0') ?? 0;
    double packagePrice = _selectedPackage != null ? double.tryParse(_selectedPackage!['price']?.toString() ?? '0') ?? 0 : 0;
    
    // Apply duration multiplier
    double durationMultiplier = 1.0;
    if (_selectedDuration == 'half_day') durationMultiplier = 0.6;
    if (_selectedDuration == 'full_day') durationMultiplier = 1.0;
    if (_selectedDuration == 'custom') durationMultiplier = 1.5;
    
    // Calculate guest surcharge (if any)
    double guestSurcharge = 0;
    final baseGuestCount = widget.venue['base_guest_count'] ?? 50;
    if (_guestCount > baseGuestCount) {
      final extraGuests = _guestCount - baseGuestCount;
      final surchargePerGuest = double.tryParse(widget.venue['surcharge_per_guest']?.toString() ?? '0') ?? 0;
      guestSurcharge = extraGuests * surchargePerGuest;
    }
    
    _totalPrice = (basePrice + packagePrice) * durationMultiplier + guestSurcharge;
  }

  Future<void> _selectDate(BuildContext context) async {
    final DateTime? picked = await showDatePicker(
      context: context,
      initialDate: _selectedDate ?? DateTime.now(),
      firstDate: DateTime.now(),
      lastDate: DateTime.now().add(const Duration(days: 365)),
    );
    if (picked != null) {
      setState(() {
        _selectedDate = picked;
        _endDate = null;
      });
      await _checkAvailability(picked);
    }
  }

  Future<void> _selectEndDate(BuildContext context) async {
    if (_selectedDate == null) return;
    final DateTime? picked = await showDatePicker(
      context: context,
      initialDate: _selectedDate!.add(const Duration(days: 1)),
      firstDate: _selectedDate!,
      lastDate: DateTime.now().add(const Duration(days: 365)),
    );
    if (picked != null) {
      setState(() => _endDate = picked);
    }
  }

  Widget _buildDurationChip(String label, String value, IconData icon) {
    return ChoiceChip(
      label: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 16),
          const SizedBox(width: 6),
          Text(label),
        ],
      ),
      selected: _selectedDuration == value,
      onSelected: (selected) {
        setState(() {
          _selectedDuration = value;
          _calculateTotal();
        });
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(widget.venue['name'] ?? 'Banquet Booking'),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Venue Image
            Container(
              height: 200,
              width: double.infinity,
              decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(12),
                image: DecorationImage(
                  image: NetworkImage(widget.venue['image'] ?? ''),
                  fit: BoxFit.cover,
                ),
              ),
            ),
            const SizedBox(height: 16),

            // Venue Information
            Text(
              widget.venue['name'] ?? 'Venue',
              style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            Text(
              widget.venue['description'] ?? '',
              style: TextStyle(color: MistralColors.muted),
            ),
            const SizedBox(height: 16),
            Wrap(
              spacing: 8,
              runSpacing: 8,
              children: <Widget>[
                _buildFeatureChip(Icons.restaurant, 'Catering Available'),
                _buildFeatureChip(Icons.ac_unit, 'Air Conditioned'),
                _buildFeatureChip(Icons.wifi, 'Free WiFi'),
                _buildFeatureChip(Icons.music_note, 'Sound System'),
                _buildFeatureChip(Icons.local_parking, 'Valet Parking'),
              ],
            ),
            const SizedBox(height: 24),

            // Date Selection
            const Text(
              'Event Date',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            InkWell(
              onTap: () => _selectDate(context),
              child: Container(
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  border: Border.all(color: MistralColors.line),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Row(
                  children: [
                    const Icon(Icons.calendar_today, color: MistralColors.blue),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Text(
                        _selectedDate != null
                            ? _selectedDate!.toLocal().toString().split(' ')[0]
                            : 'Select event date',
                        style: const TextStyle(fontSize: 16),
                      ),
                    ),
                    const Icon(Icons.chevron_right),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),

            // A2: live availability for the picked date, with the next
            // free date offered when the venue is booked.
            if (_checkingAvailability)
              const Padding(
                padding: EdgeInsets.only(bottom: 12),
                child: Text('Checking availability…',
                    style: TextStyle(color: MistralColors.muted)),
              ),
            if (!_checkingAvailability && _availabilityMessage != null) ...[
              Semantics(
                label: 'Availability: $_availabilityMessage',
                child: Container(
                  width: double.infinity,
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    color: _availabilityMessage == 'Available'
                        ? MistralColors.mint
                        : MistralColors.errorTint,
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        _availabilityMessage!,
                        style: TextStyle(
                            fontWeight: FontWeight.w600,
                            color: _availabilityMessage == 'Available'
                                ? MistralColors.greenDeep
                                : MistralColors.redDark),
                      ),
                      if (_alternativeDate != null &&
                          _availabilityMessage != 'Available') ...[
                        const SizedBox(height: 8),
                        TextButton(
                          onPressed: () async {
                            final alt = DateTime.tryParse(_alternativeDate!);
                            if (alt == null) return;
                            setState(() {
                              _selectedDate = alt;
                              _endDate = null;
                            });
                            await _checkAvailability(alt);
                          },
                          child: Text('Use $_alternativeDate instead'),
                        ),
                      ],
                    ],
                  ),
                ),
              ),
              const SizedBox(height: 12),
            ],

            // A2: multi-day end date (optional).
            const Text(
              'End Date (multi-day, optional)',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            InkWell(
              onTap: () => _selectEndDate(context),
              child: Container(
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  border: Border.all(color: MistralColors.line),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Row(
                  children: [
                    const Icon(Icons.calendar_today, color: MistralColors.blue),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Text(
                        _endDate != null
                            ? _dateStr(_endDate!)
                            : 'Same day (single-day event)',
                        style: const TextStyle(fontSize: 16),
                      ),
                    ),
                    const Icon(Icons.chevron_right),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Duration Selector (Improved UX - chips instead of dual time pickers)
            const Text(
              'Duration',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            const Text(
              'Select how long you need the venue',
              style: TextStyle(color: MistralColors.muted),
            ),
            const SizedBox(height: 12),
            Wrap(
              spacing: 12,
              runSpacing: 12,
              children: [
                _buildDurationChip('Half Day (4h)', 'half_day', Icons.access_time),
                _buildDurationChip('Full Day (8h)', 'full_day', Icons.event),
                _buildDurationChip('Custom', 'custom', Icons.settings),
              ],
            ),
            const SizedBox(height: 24),

            // Guest Count Stepper (Improved UX - +/- stepper instead of text field)
            const Text(
              'Number of Guests',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            Card(
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Text('Guest Count'),
                        Text(
                          '$_guestCount guests',
                          style: const TextStyle(fontWeight: FontWeight.bold),
                        ),
                      ],
                    ),
                    const SizedBox(height: 12),
                    Row(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.remove_circle_outline, size: 32),
                          onPressed: () {
                            if (_guestCount > 10) {
                              setState(() {
                                _guestCount -= 5;
                                _calculateTotal();
                              });
                            }
                          },
                        ),
                        Container(
                          width: 100,
                          padding: const EdgeInsets.symmetric(vertical: 8),
                          child: Center(
                            child: Text(
                              '$_guestCount',
                              style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
                            ),
                          ),
                        ),
                        IconButton(
                          icon: const Icon(Icons.add_circle_outline, size: 32),
                          onPressed: () {
                            setState(() {
                              _guestCount += 5;
                              _calculateTotal();
                            });
                          },
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    const Text(
                      'Minimum: 10 guests • Adjust in increments of 5',
                      style: TextStyle(fontSize: 12, color: MistralColors.muted),
                      textAlign: TextAlign.center,
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),

            // Package Selection (Optional)
            const Text(
              'Optional Packages',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            const Text(
              'Add-on services for your event',
              style: TextStyle(color: MistralColors.muted),
            ),
            const SizedBox(height: 12),
            if (_loadingPackages)
              const Padding(
                padding: EdgeInsets.only(bottom: 12),
                child: Text('Loading packages…',
                    style: TextStyle(color: MistralColors.muted)),
              ),
            ...(_packages.isNotEmpty
                    ? _packages
                    : (widget.venue['packages'] as List? ?? []))
                .map((package) {
              return Card(
                margin: const EdgeInsets.only(bottom: 12),
                child: ListTile(
                  leading: const Icon(Icons.celebration, color: MistralColors.blue),
                  title: Text(package['name'] ?? 'Package'),
                  subtitle: Text(package['description'] ?? ''),
                  trailing: Text('₹${package['price'] ?? '0'}'),
                  selected: _selectedPackage == package,
                  onTap: () {
                    setState(() {
                      _selectedPackage = _selectedPackage == package ? null : package;
                      _calculateTotal();
                    });
                  },
                ),
              );
            }),
            const SizedBox(height: 24),

            // Live Price Update (Improved UX - shows price changes in real-time)
            Card(
              color: MistralColors.sky,
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'Price Summary',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 12),
                    _buildPriceRow('Venue Base Price', '₹${widget.venue['base_price'] ?? '0'}'),
                    if (_selectedPackage != null)
                      _buildPriceRow('${_selectedPackage!['name']} Package', '₹${_selectedPackage!['price'] ?? '0'}'),
                    _buildPriceRow(
                      'Duration (${_selectedDuration == 'half_day' ? 'Half Day' : _selectedDuration == 'full_day' ? 'Full Day' : 'Custom'})',
                      _selectedDuration == 'half_day' ? '-40%' : _selectedDuration == 'custom' ? '+50%' : 'Base',
                    ),
                    if (_guestCount > (widget.venue['base_guest_count'] ?? 50))
                      _buildPriceRow(
                        'Extra Guests (${_guestCount - (widget.venue['base_guest_count'] ?? 50)})',
                        '₹${((_guestCount - (widget.venue['base_guest_count'] ?? 50)) * (double.tryParse(widget.venue['surcharge_per_guest']?.toString() ?? '0') ?? 0)).toStringAsFixed(2)}',
                      ),
                    const Divider(height: 24),
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Text(
                          'Total',
                          style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
                        ),
                        Text(
                          '₹${_totalPrice.toStringAsFixed(2)}',
                          style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: MistralColors.blue),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Text(
                      'Price updates live as you change duration or guest count',
                      style: TextStyle(fontSize: 12, color: MistralColors.blue),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 32),

            // Book Now Button
            SizedBox(
              width: double.infinity,
              height: 56,
              child: ElevatedButton(
                onPressed: _selectedDate != null ? () {
                  // Navigate to confirmation screen
                  final bookingData = {
                    'venue': widget.venue,
                    'date': _selectedDate,
                    'endDate': _endDate,
                    'duration': _selectedDuration,
                    'guestCount': _guestCount,
                    'package': _selectedPackage,
                    'totalAmount': _totalPrice,
                  };
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (context) => BanquetConfirmScreen(bookingData: bookingData),
                    ),
                  );
                } : null,
                style: ElevatedButton.styleFrom(
                  backgroundColor: MistralColors.blue,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                ),
                child: const Text(
                  'Continue to Confirmation',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                ),
              ),
            ),
            const SizedBox(height: 20),
          ],
        ),
      ),
    );
  }

  Widget _buildFeatureChip(IconData icon, String label) {
    return Chip(
      avatar: Icon(icon, size: 16),
      label: Text(label),
      backgroundColor: MistralColors.bgSoft,
    );
  }

  Widget _buildPriceRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 8.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: TextStyle(color: MistralColors.ink2)),
          Text(value, style: const TextStyle(fontWeight: FontWeight.bold)),
        ],
      ),
    );
  }
}

// Banquet Confirmation Screen
class BanquetConfirmScreen extends StatefulWidget {
  final Map<String, dynamic> bookingData;

  const BanquetConfirmScreen({super.key, required this.bookingData});

  @override
  State<BanquetConfirmScreen> createState() => _BanquetConfirmScreenState();
}

class _BanquetConfirmScreenState extends State<BanquetConfirmScreen> {
  final _formKey = GlobalKey<FormState>();
  final ApiClient _api = ApiClient();
  bool _isSubmitting = false;
  final TextEditingController _contactPhoneController = TextEditingController();

  @override
  void dispose() {
    _contactPhoneController.dispose();
    super.dispose();
  }

  /// Map the duration choice from the previous screen onto a (start, end)
  /// time pair so we stop hardcoding 10:00–12:00 (which made every booking
  /// look like a 2-hour slot regardless of what the guest selected).
  ({String start, String end}) _timesForDuration() {
    final duration = widget.bookingData['duration']?.toString() ?? 'full_day';
    switch (duration) {
      case 'half_day':
        return (start: '10:00', end: '14:00'); // 4 hr lunch slot
      case 'custom':
        return (start: '18:00', end: '23:00'); // dinner default
      case 'full_day':
      default:
        return (start: '10:00', end: '22:00'); // full-day lunch+dinner
    }
  }

  void _submitBooking() async {
    if (_formKey.currentState?.validate() ?? false) {
      setState(() => _isSubmitting = true);
      final times = _timesForDuration();
      try {
        final eventDate = widget.bookingData['date'] as DateTime?;
        // Backend expects 'event_date' as YYYY-MM-DD, not ISO 8601 with time.
        final eventDateStr = eventDate != null
            ? '${eventDate.year}-${eventDate.month.toString().padLeft(2, '0')}-${eventDate.day.toString().padLeft(2, '0')}'
            : null;
        final endDate = widget.bookingData['endDate'] as DateTime?;
        final endDateStr = endDate != null
            ? '${endDate.year}-${endDate.month.toString().padLeft(2, '0')}-${endDate.day.toString().padLeft(2, '0')}'
            : null;

        final requestData = {
          'event_name': widget.bookingData['eventName'] ?? 'Banquet Event',
          'event_type': widget.bookingData['eventType'] ?? 'general',
          'event_date': eventDateStr,
          if (endDateStr != null) 'end_date': endDateStr,
          'start_time': times.start,
          'end_time': times.end,
          'guest_count': int.tryParse(widget.bookingData['guestCount'].toString()) ?? 50,
          'contact_person': widget.bookingData['contactPerson'] ?? 'Guest',
          'contact_phone': _contactPhoneController.text,
          'venue_id': widget.bookingData['venue']?['id'],
          if (widget.bookingData['package']?['id'] != null)
            'package_id': widget.bookingData['package']['id'],
        };

        final response =
            await _api.postRaw('/api/user/banquets/quick-book', requestData);

        if (!mounted) return;
        // A2: the server now returns the real booking number, price
        // breakup and deep link — land on the dedicated confirmation
        // screen instead of a generic dialog.
        final data = response is Map ? response['data'] : null;
        final bookingNumber =
            data is Map ? data['booking_number']?.toString() : null;
        if (bookingNumber != null && bookingNumber.isNotEmpty) {
          final packageName =
              data is Map ? data['package_name']?.toString() : null;
          dynamic totalAmount;
          if (data is Map) {
            final breakup = data['price_breakup'];
            if (breakup is Map) totalAmount = breakup['total_amount'];
          }
          context.go('/guest/booking/$bookingNumber', extra: <String, dynamic>{
            'hotel_name': widget.bookingData['venue']?['name'],
            'room_type_name': packageName,
            'check_in': eventDateStr,
            if (endDateStr != null) 'check_out': endDateStr,
            'total_amount': totalAmount,
          });
          return;
        }
        // Fallback: no booking number came back — keep the old
        // "awaiting quotation" hand-off.
        showDialog(
          context: context,
          barrierDismissible: false,
          builder: (ctx) => AlertDialog(
            title: const Text('Enquiry sent'),
            content: const Text(
              'We\'ve held your slot. The venue will send a quotation soon — '
              'you\'ll get a notification to complete payment when it\'s ready.',
            ),
            actions: [
              TextButton(
                onPressed: () {
                  Navigator.pop(ctx);
                  context.go('/guest/bookings');
                },
                child: const Text('View my bookings'),
              ),
            ],
          ),
        );
      } catch (e) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text('Failed to confirm: $e')),
          );
        }
      } finally {
        if (mounted) setState(() => _isSubmitting = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Confirm Booking'),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Booking Summary', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 24),
            _buildSummaryRow('Venue', widget.bookingData['venue']['name'] ?? ''),
            _buildSummaryRow('Event Date', widget.bookingData['date']?.toString().split(' ')[0] ?? ''),
            _buildSummaryRow('Guests', widget.bookingData['guestCount']?.toString() ?? ''),
            
            const SizedBox(height: 32),
            const Text('Contact Information', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            
            Form(
              key: _formKey,
              child: TextFormField(
                controller: _contactPhoneController,
                decoration: const InputDecoration(
                  labelText: 'Contact Phone Number',
                  border: OutlineInputBorder(),
                  prefixIcon: Icon(Icons.phone),
                ),
                keyboardType: TextInputType.phone,
                validator: (value) => value?.isEmpty ?? true ? 'Phone number is required' : null,
              ),
            ),
            
            const SizedBox(height: 32),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: _isSubmitting ? null : _submitBooking,
                style: ElevatedButton.styleFrom(
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
                child: _isSubmitting 
                    ? const CircularProgressIndicator(color: Colors.white)
                    : const Text(
                        'Confirm & Book',
                        style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                      ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildSummaryRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: const TextStyle(color: MistralColors.muted, fontSize: 16)),
          Text(value, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
        ],
      ),
    );
  }
}
