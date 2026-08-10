import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/api/api_client.dart';


class BanquetBookingScreen extends StatefulWidget {
  final Map<String, dynamic> venue;
  
  const BanquetBookingScreen({super.key, required this.venue});

  @override
  State<BanquetBookingScreen> createState() => _BanquetBookingScreenState();
}

class _BanquetBookingScreenState extends State<BanquetBookingScreen> {
  DateTime? _selectedDate;
  String _selectedDuration = 'full_day'; // 'half_day', 'full_day', 'custom'
  int _guestCount = 50;
  double _totalPrice = 0;
  Map<String, dynamic>? _selectedPackage;

  @override
  void initState() {
    super.initState();
    _calculateTotal();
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
      });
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
              style: TextStyle(color: Colors.grey.shade600),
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
                  border: Border.all(color: Colors.grey.shade300),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Row(
                  children: [
                    const Icon(Icons.calendar_today, color: Colors.blue),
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

            // Duration Selector (Improved UX - chips instead of dual time pickers)
            const Text(
              'Duration',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            const Text(
              'Select how long you need the venue',
              style: TextStyle(color: Colors.grey),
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
                      style: TextStyle(fontSize: 12, color: Colors.grey),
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
              style: TextStyle(color: Colors.grey),
            ),
            const SizedBox(height: 12),
            ...(widget.venue['packages'] as List? ?? []).map((package) {
              return Card(
                margin: const EdgeInsets.only(bottom: 12),
                child: ListTile(
                  leading: const Icon(Icons.celebration, color: Colors.blue),
                  title: Text(package['name'] ?? 'Package'),
                  subtitle: Text(package['description'] ?? ''),
                  trailing: Text('\$${package['price'] ?? '0'}'),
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
              color: Colors.blue.shade50,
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
                    _buildPriceRow('Venue Base Price', '\$${widget.venue['base_price'] ?? '0'}'),
                    if (_selectedPackage != null)
                      _buildPriceRow('${_selectedPackage!['name']} Package', '\$${_selectedPackage!['price'] ?? '0'}'),
                    _buildPriceRow(
                      'Duration (${_selectedDuration == 'half_day' ? 'Half Day' : _selectedDuration == 'full_day' ? 'Full Day' : 'Custom'})',
                      _selectedDuration == 'half_day' ? '-40%' : _selectedDuration == 'custom' ? '+50%' : 'Base',
                    ),
                    if (_guestCount > (widget.venue['base_guest_count'] ?? 50))
                      _buildPriceRow(
                        'Extra Guests (${_guestCount - (widget.venue['base_guest_count'] ?? 50)})',
                        '\$${((_guestCount - (widget.venue['base_guest_count'] ?? 50)) * (double.tryParse(widget.venue['surcharge_per_guest']?.toString() ?? '0') ?? 0)).toStringAsFixed(2)}',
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
                          '\$${_totalPrice.toStringAsFixed(2)}',
                          style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: Colors.blue),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Text(
                      'Price updates live as you change duration or guest count',
                      style: TextStyle(fontSize: 12, color: Colors.blue.shade700),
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
                  backgroundColor: Colors.blue,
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
      backgroundColor: Colors.grey.shade100,
    );
  }

  Widget _buildPriceRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 8.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: TextStyle(color: Colors.grey.shade700)),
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

        final requestData = {
          'event_name': widget.bookingData['eventName'] ?? 'Banquet Event',
          'event_type': widget.bookingData['eventType'] ?? 'general',
          'event_date': eventDateStr,
          'start_time': times.start,
          'end_time': times.end,
          'guest_count': int.tryParse(widget.bookingData['guestCount'].toString()) ?? 50,
          'contact_person': widget.bookingData['contactPerson'] ?? 'Guest',
          'contact_phone': _contactPhoneController.text,
          'venue_id': widget.bookingData['venue']?['id'],
        };

        await _api.postRaw('/api/user/banquets/quick-book', requestData);

        if (!mounted) return;
        // Backend (Api/User/BanquetController::quickBook) creates the
        // EventBooking in 'pending' state and notifies the vendor — there's
        // no immediate Razorpay order to launch yet because pricing depends
        // on the vendor's quotation. So the right hand-off is to take the
        // guest to their bookings list with a clear "awaiting quotation"
        // message instead of just popping with a generic snackbar.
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
          Text(label, style: const TextStyle(color: Colors.grey, fontSize: 16)),
          Text(value, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
        ],
      ),
    );
  }
}
