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
  String? _packagesError;
  String? _availabilityMessage;
  String? _availabilityError;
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
    setState(() {
      _loadingPackages = true;
      _packagesError = null;
    });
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
    } catch (e) {
      if (mounted) {
        setState(() {
          _packagesError = e.toString().replaceFirst('Exception: ', '');
          _loadingPackages = false;
        });
      }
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
        _availabilityError = null;
        _alternativeDate = data?['alternative_date']?.toString();
        _checkingAvailability = false;
      });
    } catch (e) {
      if (mounted) {
        setState(() {
          _availabilityMessage = null;
          _availabilityError = e.toString().replaceFirst('Exception: ', '');
          _alternativeDate = null;
          _checkingAvailability = false;
        });
      }
    }
  }

  int get _days {
    if (_selectedDate == null) return 1;
    final end = _endDate ?? _selectedDate!;
    return end.difference(_selectedDate!).inDays + 1;
  }

  int get _hoursForDuration {
    switch (_selectedDuration) {
      case 'half_day':
        return 4; // 10:00-14:00, see _timesForDuration in the confirm screen
      case 'custom':
        return 5; // 18:00-23:00
      case 'full_day':
      default:
        return 12; // 10:00-22:00
    }
  }

  double get _hallPrice {
    final daily = double.tryParse(widget.venue['daily_price']?.toString() ?? '0') ?? 0;
    if (daily > 0) return daily * _days;
    final hourly = double.tryParse(widget.venue['hourly_price']?.toString() ?? '0') ?? 0;
    return hourly * _hoursForDuration * _days;
  }

  double get _packagePrice {
    if (_selectedPackage == null) return 0;
    final price = double.tryParse(_selectedPackage!['price']?.toString() ?? '0') ?? 0;
    return _selectedPackage!['pricing_type']?.toString() == 'per_guest'
        ? price * _guestCount
        : price;
  }

  void _calculateTotal() {
    _totalPrice = _hallPrice + _packagePrice;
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
            // Venue Image (S4-37): EventVenue has no image column, so
            // most venues carry no URL — show a placeholder, never an
            // empty NetworkImage.
            Builder(builder: (context) {
              final imageUrl = (widget.venue['image']?.toString() ??
                      widget.venue['photo']?.toString() ??
                      '')
                  .trim();
              if (imageUrl.isEmpty) return _venueImagePlaceholder();
              return ClipRRect(
                borderRadius: BorderRadius.circular(12),
                child: Image.network(
                  imageUrl,
                  height: 200,
                  width: double.infinity,
                  fit: BoxFit.cover,
                  errorBuilder: (_, _, _) => _venueImagePlaceholder(),
                ),
              );
            }),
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
            if (!_checkingAvailability && _availabilityError != null) ...[
              Container(
                width: double.infinity,
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: MistralColors.errorTint,
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Row(
                  children: [
                    Expanded(child: Text('Could not check availability: $_availabilityError')),
                    TextButton(
                      onPressed: _selectedDate == null ? null : () => _checkAvailability(_selectedDate!),
                      child: const Text('Retry'),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 12),
            ],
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
                            final capacity = (widget.venue['capacity'] as num?)?.toInt();
                            if (capacity != null && capacity > 0 && _guestCount + 5 > capacity) {
                              ScaffoldMessenger.of(context).showSnackBar(
                                SnackBar(content: Text('This venue seats at most $capacity guests.')),
                              );
                              return;
                            }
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
            if (!_loadingPackages && _packagesError != null)
              Card(
                child: Padding(
                  padding: const EdgeInsets.all(16),
                  child: Row(
                    children: [
                      Expanded(child: Text('Could not load packages: $_packagesError')),
                      TextButton(onPressed: _loadPackages, child: const Text('Retry')),
                    ],
                  ),
                ),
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
                    _buildPriceRow(
                      'Venue · ${_selectedDuration == 'half_day' ? 'Half Day (4h)' : _selectedDuration == 'full_day' ? 'Full Day' : 'Custom (5h)'}${_days > 1 ? ' × $_days days' : ''}',
                      '₹${_hallPrice.toStringAsFixed(2)}',
                    ),
                    if (_selectedPackage != null)
                      _buildPriceRow(
                        '${_selectedPackage!['name']} Package${_selectedPackage!['pricing_type'] == 'per_guest' ? ' × $_guestCount guests' : ''}',
                        '₹${_packagePrice.toStringAsFixed(2)}',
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
                          style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: MistralColors.orange),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    const Text(
                      // The server confirms the final price at booking —
                      // this mirrors its formula and is an estimate.
                      'Estimate — the venue confirms the final price at booking.',
                      style: TextStyle(fontSize: 12, color: MistralColors.muted),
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
                  backgroundColor: MistralColors.orange,
                  foregroundColor: Colors.black,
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

  Widget _venueImagePlaceholder() {
    return Container(
      height: 200,
      width: double.infinity,
      decoration: BoxDecoration(
        color: MistralColors.bgSoft,
        borderRadius: BorderRadius.circular(12),
      ),
      child: const Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(Icons.celebration_outlined, size: 48, color: MistralColors.muted),
          SizedBox(height: 8),
          Text('No venue photo available', style: TextStyle(color: MistralColors.muted)),
        ],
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
  final TextEditingController _eventNameController = TextEditingController();
  final TextEditingController _contactPersonController = TextEditingController();
  final TextEditingController _contactPhoneController = TextEditingController();

  @override
  void initState() {
    super.initState();
    // Pre-fill the contact person from the signed-in guest's name when
    // the booking flow passed one; otherwise the guest types it.
    final preset = widget.bookingData['contactPerson']?.toString() ?? '';
    if (preset.isNotEmpty) _contactPersonController.text = preset;
  }

  @override
  void dispose() {
    _eventNameController.dispose();
    _contactPersonController.dispose();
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
          // S4-22: real values from the form. event_type is not sent —
          // EventBooking has no such column.
          'event_name': _eventNameController.text.trim(),
          'event_date': eventDateStr,
          if (endDateStr != null) 'end_date': endDateStr,
          'start_time': times.start,
          'end_time': times.end,
          'guest_count': (widget.bookingData['guestCount'] as num?)?.toInt() ?? 1,
          'contact_person': _contactPersonController.text.trim(),
          'contact_phone': _contactPhoneController.text.trim(),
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
        // S4-23: no booking number means the booking did not complete
        // — never present it as a held slot / enquiry.
        throw Exception('Booking was not confirmed — no booking number came back. Please try again or check My Bookings.');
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
              child: Column(
                children: [
                  TextFormField(
                    controller: _eventNameController,
                    decoration: const InputDecoration(
                      labelText: 'Event name *',
                      hintText: 'e.g. Wedding reception',
                      border: OutlineInputBorder(),
                      prefixIcon: Icon(Icons.celebration_outlined),
                    ),
                    validator: (value) =>
                        (value == null || value.trim().isEmpty) ? 'Event name is required' : null,
                  ),
                  const SizedBox(height: 16),
                  TextFormField(
                    controller: _contactPersonController,
                    decoration: const InputDecoration(
                      labelText: 'Contact person *',
                      border: OutlineInputBorder(),
                      prefixIcon: Icon(Icons.person_outline),
                    ),
                    validator: (value) =>
                        (value == null || value.trim().isEmpty) ? 'Contact person is required' : null,
                  ),
                  const SizedBox(height: 16),
                  TextFormField(
                    controller: _contactPhoneController,
                    decoration: const InputDecoration(
                      labelText: 'Contact Phone Number',
                      border: OutlineInputBorder(),
                      prefixIcon: Icon(Icons.phone),
                    ),
                    keyboardType: TextInputType.phone,
                    validator: (value) => value?.isEmpty ?? true ? 'Phone number is required' : null,
                  ),
                ],
              ),
            ),
            
            const SizedBox(height: 32),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: _isSubmitting ? null : _submitBooking,
                style: ElevatedButton.styleFrom(
                  backgroundColor: MistralColors.orange,
                  foregroundColor: Colors.black,
                  padding: const EdgeInsets.symmetric(vertical: 16),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
                child: _isSubmitting 
                    ? const CircularProgressIndicator(color: Colors.black)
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
