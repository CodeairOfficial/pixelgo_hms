import 'dart:async';
import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import '../../auth/providers/auth_provider.dart';
import '../providers/discovery_provider.dart';

/// Instant Booking & Hold screen.
/// Places an automated 10-minute hold on real room inventory via POST /api/v1/user/bookings/hold,
/// displays an active hold countdown timer, shows the itemized GST price breakup,
/// and commits the instant reservation via POST /api/v1/user/bookings.
class BookingRequestScreen extends StatefulWidget {
  final int ownerId;
  final int roomTypeId;
  final String roomTypeName;
  final num fare;
  final int maxAdult;
  final int maxChild;
  final String? initialCheckIn;
  final String? initialCheckOut;
  final int initialAdults;
  final int initialChildren;
  final int initialRooms;

  const BookingRequestScreen({
    super.key,
    required this.ownerId,
    required this.roomTypeId,
    required this.roomTypeName,
    required this.fare,
    required this.maxAdult,
    required this.maxChild,
    this.initialCheckIn,
    this.initialCheckOut,
    this.initialAdults = 2,
    this.initialChildren = 0,
    this.initialRooms = 1,
  });

  @override
  State<BookingRequestScreen> createState() => _BookingRequestScreenState();
}

class _BookingRequestScreenState extends State<BookingRequestScreen> {
  final _formKey = GlobalKey<FormState>();
  final _dateFmt = DateFormat('yyyy-MM-dd');
  final _displayDateFmt = DateFormat('EEE, dd MMM yyyy');

  DateTime? _checkIn;
  DateTime? _checkOut;
  late int _totalRooms;
  late int _adults;
  late int _children;

  final _contactNameCtrl = TextEditingController();
  final _contactNumberCtrl = TextEditingController();
  final _contactEmailCtrl = TextEditingController();
  final _gstinCtrl = TextEditingController();

  // Hold State
  bool _isPlacingHold = false;
  String? _holdError;
  String? _holdToken;
  Map<String, dynamic>? _priceBreakup;
  Timer? _countdownTimer;
  int _secondsRemaining = 0;

  bool _submittingBooking = false;

  // S4-18: coupon + loyalty burn, both validated by the server.
  final _couponCtrl = TextEditingController();
  double _couponDiscount = 0;
  String? _couponError;
  bool _couponApplying = false;
  bool _couponApplied = false;

  Map<String, dynamic>? _loyaltyQuote;
  bool _loyaltyLoading = false;
  String? _loyaltyError;
  int _pointsToBurn = 0;
  final _pointsCtrl = TextEditingController();

  List<Map<String, dynamic>> _extraServices = [];
  final Set<int> _selectedExtraServiceIds = {};

  double get _extraServicesTotal {
    double sum = 0;
    for (final svc in _extraServices) {
      final id = (svc['id'] as num?)?.toInt();
      if (id != null && _selectedExtraServiceIds.contains(id)) {
        sum += (svc['cost'] as num?)?.toDouble() ?? 0;
      }
    }
    return sum;
  }

  double get _preDiscountTotal {
    final breakupTotal = (_priceBreakup?['total_amount'] as num?)?.toDouble();
    if (breakupTotal != null) return breakupTotal;
    final base = widget.fare.toDouble() * _totalRooms * _nights;
    final tax = (_priceBreakup?['tax_amount'] as num?)?.toDouble() ?? 0;
    return base + tax;
  }

  double get _loyaltyValue {
    if (_loyaltyQuote == null || _pointsToBurn <= 0) return 0;
    final pointValue = (_loyaltyQuote!['point_value_rs'] as num?)?.toDouble() ?? 0;
    return _pointsToBurn * pointValue;
  }

  double get _payableTotal => (_preDiscountTotal + _extraServicesTotal - _couponDiscount - _loyaltyValue).clamp(0, double.infinity);

  @override
  void initState() {
    super.initState();
    if (widget.initialCheckIn != null && widget.initialCheckIn!.isNotEmpty) {
      _checkIn = DateTime.tryParse(widget.initialCheckIn!);
    }
    if (widget.initialCheckOut != null && widget.initialCheckOut!.isNotEmpty) {
      _checkOut = DateTime.tryParse(widget.initialCheckOut!);
    }

    // Default to tomorrow if not provided
    final now = DateTime.now();
    _checkIn ??= now;
    _checkOut ??= now.add(const Duration(days: 1));

    _totalRooms = widget.initialRooms.clamp(1, 10);
    _adults = widget.initialAdults.clamp(1, widget.maxAdult * 10);
    _children = widget.initialChildren.clamp(0, widget.maxChild * 10);

    // Pre-fill user contact info if logged in
    final auth = context.read<AuthProvider>();
    final user = auth.user;
    if (user != null) {
      final fname = user['firstname']?.toString() ?? '';
      final lname = user['lastname']?.toString() ?? '';
      final fullName = '$fname $lname'.trim();
      if (fullName.isNotEmpty) _contactNameCtrl.text = fullName;
      final mobile = user['mobile']?.toString() ?? '';
      if (mobile.isNotEmpty) _contactNumberCtrl.text = mobile;
      final email = user['email']?.toString() ?? '';
      if (email.isNotEmpty) _contactEmailCtrl.text = email;
    }

    WidgetsBinding.instance.addPostFrameCallback((_) async {
      final selectedOutlet = context.read<DiscoveryProvider>().selectedOutlet;
      final svcs = (selectedOutlet?['extra_services'] as List<dynamic>? ??
          selectedOutlet?['premium_services'] as List<dynamic>? ?? []);
      if (mounted) {
        setState(() {
          _extraServices = svcs.whereType<Map<String, dynamic>>().toList();
        });
      }
      _placeInventoryHold();
      final saved = await context.read<DiscoveryProvider>().loadSavedOfferCode();
      if (saved != null && mounted) setState(() => _couponCtrl.text = saved);
    });
  }

  @override
  void dispose() {
    _countdownTimer?.cancel();
    _couponCtrl.dispose();
    _pointsCtrl.dispose();
    _contactNameCtrl.dispose();
    _contactNumberCtrl.dispose();
    _contactEmailCtrl.dispose();
    _gstinCtrl.dispose();
    super.dispose();
  }

  int get _nights {
    if (_checkIn == null || _checkOut == null) return 1;
    final diff = _checkOut!.difference(_checkIn!).inDays;
    return diff > 0 ? diff : 1;
  }

  Future<void> _placeInventoryHold() async {
    if (_checkIn == null || _checkOut == null) return;

    setState(() {
      _isPlacingHold = true;
      _holdError = null;
    });
    _countdownTimer?.cancel();

    try {
      final provider = context.read<DiscoveryProvider>();
      final inStr = _dateFmt.format(_checkIn!);
      final outStr = _dateFmt.format(_checkOut!);

      final result = await provider.createHold(
        roomTypeId: widget.roomTypeId,
        checkIn: inStr,
        checkOut: outStr,
        rooms: _totalRooms,
      );

      final token = result['hold_token']?.toString();
      final expiresAtStr = result['expires_at']?.toString();
      final breakup = result['price_breakup'] is Map
          ? Map<String, dynamic>.from(result['price_breakup'] as Map)
          : null;

      DateTime? expiresAt;
      if (expiresAtStr != null) {
        expiresAt = DateTime.tryParse(expiresAtStr);
      }
      expiresAt ??= DateTime.now().add(const Duration(minutes: 10));

      final ttl = expiresAt.difference(DateTime.now()).inSeconds;

      setState(() {
        _holdToken = token;
        _priceBreakup = breakup;
        _secondsRemaining = ttl > 0 ? ttl : 600;
        _isPlacingHold = false;
      });

      _startTimer();
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _isPlacingHold = false;
        _holdError = e.toString().replaceFirst('Exception: ', '');
      });
    }
  }

  void _startTimer() {
    _countdownTimer?.cancel();
    _countdownTimer = Timer.periodic(const Duration(seconds: 1), (timer) {
      if (!mounted) {
        timer.cancel();
        return;
      }
      setState(() {
        if (_secondsRemaining > 0) {
          _secondsRemaining--;
        } else {
          timer.cancel();
          _holdToken = null;
          _holdError = 'Your inventory hold has expired. Please refresh to lock rooms again.';
        }
      });
    });
  }

  String _formatTimer(int totalSeconds) {
    final m = (totalSeconds ~/ 60).toString().padLeft(2, '0');
    final s = (totalSeconds % 60).toString().padLeft(2, '0');
    return '$m:$s';
  }

  Future<void> _pickDates() async {
    final now = DateTime.now();
    final picked = await showDateRangePicker(
      context: context,
      firstDate: now,
      lastDate: now.add(const Duration(days: 365)),
      initialDateRange: DateTimeRange(start: _checkIn!, end: _checkOut!),
    );
    if (picked != null) {
      setState(() {
        _checkIn = picked.start;
        _checkOut = picked.end;
      });
      _placeInventoryHold();
    }
  }

  Future<void> _applyCoupon() async {
    final code = _couponCtrl.text.trim();
    if (code.isEmpty) {
      setState(() => _couponError = 'Enter a coupon code first.');
      return;
    }
    setState(() {
      _couponApplying = true;
      _couponError = null;
    });
    try {
      final res = await context.read<DiscoveryProvider>().applyCoupon(
            code: code,
            amount: _preDiscountTotal,
            ownerId: widget.ownerId,
          );
      if (!mounted) return;
      setState(() {
        _couponDiscount = (res['discount'] as num?)?.toDouble() ?? 0;
        _couponApplied = true;
        _couponApplying = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _couponError = e.toString().replaceFirst('Exception: ', '');
        _couponApplied = false;
        _couponDiscount = 0;
        _couponApplying = false;
      });
    }
  }

  Future<void> _fetchLoyaltyQuote() async {
    setState(() {
      _loyaltyLoading = true;
      _loyaltyError = null;
    });
    try {
      final quote = await context.read<DiscoveryProvider>().loyaltyQuote(_preDiscountTotal);
      if (!mounted) return;
      setState(() {
        _loyaltyQuote = quote;
        _loyaltyLoading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loyaltyError = e.toString().replaceFirst('Exception: ', '');
        _loyaltyLoading = false;
      });
    }
  }

  void _setPointsToBurn(String text) {
    final max = (_loyaltyQuote?['max_burnable_points'] as num?)?.toInt() ?? 0;
    final parsed = int.tryParse(text.trim()) ?? 0;
    setState(() => _pointsToBurn = parsed.clamp(0, max));
  }

  Future<void> _submitInstantBooking() async {
    if (!_formKey.currentState!.validate()) return;
    if (_holdToken == null || _secondsRemaining <= 0) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Hold has expired. Please refresh hold first.')),
      );
      return;
    }

    setState(() => _submittingBooking = true);

    try {
      final provider = context.read<DiscoveryProvider>();
      final result = await provider.createInstantBooking(
        holdToken: _holdToken!,
        contactName: _contactNameCtrl.text.trim(),
        contactNumber: _contactNumberCtrl.text.trim(),
        contactEmail: _contactEmailCtrl.text.trim().isEmpty ? null : _contactEmailCtrl.text.trim(),
        customerGstin: _gstinCtrl.text.trim().isEmpty ? null : _gstinCtrl.text.trim(),
        paymentMethod: 'pay_at_hotel',
        couponCode: _couponApplied && _couponCtrl.text.trim().isNotEmpty ? _couponCtrl.text.trim() : null,
        loyaltyPointsToBurn: _pointsToBurn,
        extraServices: _selectedExtraServiceIds.toList(),
      );

      _countdownTimer?.cancel();
      if (!mounted) return;

      final bookingNumber = result['booking_number']?.toString();
      if (bookingNumber == null || bookingNumber.isEmpty) {
        throw Exception('Booking was saved but no booking number came back. Please check My Bookings.');
      }
      final totalPaid = result['total_amount'] ?? _payableTotal;

      _showSuccessVoucherDialog(bookingNumber, totalPaid, result);
    } catch (e) {
      if (!mounted) return;
      setState(() => _submittingBooking = false);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(e.toString().replaceFirst('Exception: ', '')),
          backgroundColor: MistralColors.red,
        ),
      );
    }
  }

  void _showSuccessVoucherDialog(
      String bookingNumber, dynamic totalPaid, Map<String, dynamic> result) {
    showDialog(
      context: context,
      barrierDismissible: false,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        contentPadding: const EdgeInsets.all(24),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Container(
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                color: MistralColors.mint,
                shape: BoxShape.circle,
              ),
              child: const Icon(Icons.check_circle, color: MistralColors.green, size: 54),
            ),
            const SizedBox(height: 16),
            const Text(
              'Instant Booking Confirmed!',
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
              textAlign: TextAlign.center,
            ),
            const SizedBox(height: 8),
            Text(
              'Booking #$bookingNumber',
              style: const TextStyle(fontWeight: FontWeight.w600, color: MistralColors.steel950),
            ),
            const SizedBox(height: 16),
            Container(
              padding: const EdgeInsets.all(14),
              decoration: BoxDecoration(
                color: MistralColors.bgSoft,
                borderRadius: BorderRadius.circular(10),
              ),
              child: Column(
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text('Room Type', style: TextStyle(fontSize: 13, color: MistralColors.muted)),
                      Flexible(
                        child: Text(
                          widget.roomTypeName,
                          style: const TextStyle(fontSize: 13, fontWeight: FontWeight.bold),
                          textAlign: TextAlign.end,
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 8),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text('Dates', style: TextStyle(fontSize: 13, color: MistralColors.muted)),
                      Text(
                        '${DateFormat('dd MMM').format(_checkIn!)} - ${DateFormat('dd MMM').format(_checkOut!)} ($_nights N)',
                        style: const TextStyle(fontSize: 13, fontWeight: FontWeight.bold),
                      ),
                    ],
                  ),
                  const SizedBox(height: 8),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text('Rooms & Guests', style: TextStyle(fontSize: 13, color: MistralColors.muted)),
                      Text(
                        '$_totalRooms Room · $_adults Adults' + (_children > 0 ? ' · $_children Children' : ''),
                        style: const TextStyle(fontSize: 13, fontWeight: FontWeight.bold),
                      ),
                    ],
                  ),
                  const Divider(height: 16),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text('Payable at Property', style: TextStyle(fontSize: 13, fontWeight: FontWeight.bold)),
                      Text(
                        '₹$totalPaid',
                        style: const TextStyle(fontSize: 15, fontWeight: FontWeight.bold, color: MistralColors.green),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () {
              Navigator.pop(ctx);
              context.go('/guest/dashboard');
            },
            child: const Text('Back to Home'),
          ),
          ElevatedButton(
            onPressed: () {
              Navigator.pop(ctx);
              // A1: dedicated confirmation screen with the real number.
              context.go(
                '/guest/booking/$bookingNumber',
                extra: <String, dynamic>{
                  'hotel_name': result['hotel_name'],
                  'room_type_name': result['room_type_name'],
                  'check_in': result['check_in'],
                  'check_out': result['check_out'],
                  'nights': result['nights'],
                  'total_amount': result['total_amount'] ?? totalPaid,
                },
              );
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: MistralColors.steel950,
              foregroundColor: Colors.white,
            ),
            child: const Text('View confirmation'),
          ),
          ElevatedButton(
            onPressed: () {
              Navigator.pop(ctx);
              context.push('/guest/bookings');
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: MistralColors.steel950,
              foregroundColor: Colors.white,
            ),
            child: const Text('View My Bookings'),
          ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        title: const Text('Instant Booking & Checkout'),
      ),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            // Hold Banner
            _buildHoldBanner(),
            const SizedBox(height: 12),

            // Room Info Card
            _buildRoomCard(),
            const SizedBox(height: 12),

            // Dates & Capacity Card
            _buildStayDetailsCard(),
            const SizedBox(height: 12),

            // Price Breakdown Card
            _buildPriceBreakdownCard(),
            const SizedBox(height: 12),

            // S4-18: coupon + loyalty burn, validated by the server.
            _buildOffersCard(),
            const SizedBox(height: 12),

            _buildExtraServicesCard(),
            if (_extraServices.isNotEmpty) const SizedBox(height: 12),

            // Guest Details Card
            _buildGuestFormCard(),
            const SizedBox(height: 20),

            // Instant Confirm Button
            _buildConfirmButton(),
            const SizedBox(height: 24),
          ],
        ),
      ),
    );
  }

  Widget _buildHoldBanner() {
    if (_isPlacingHold) {
      return Container(
        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
        decoration: BoxDecoration(
          color: MistralColors.sky,
          borderRadius: BorderRadius.circular(10),
          border: Border.all(color: MistralColors.sky),
        ),
        child: const Row(
          children: [
            SizedBox(
              width: 16,
              height: 16,
              child: CircularProgressIndicator(strokeWidth: 2, color: MistralColors.blue),
            ),
            SizedBox(width: 10),
            Expanded(
              child: Text(
                'Holding inventory for 10 minutes...',
                style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: MistralColors.blue),
              ),
            ),
          ],
        ),
      );
    }

    if (_holdError != null) {
      return Container(
        padding: const EdgeInsets.all(12),
        decoration: BoxDecoration(
          color: MistralColors.errorTint,
          borderRadius: BorderRadius.circular(10),
          border: Border.all(color: MistralColors.errorTint),
        ),
        child: Row(
          children: [
            const Icon(Icons.error_outline, color: MistralColors.red, size: 20),
            const SizedBox(width: 8),
            Expanded(
              child: Text(
                _holdError!,
                style: const TextStyle(fontSize: 12, color: MistralColors.red),
              ),
            ),
            TextButton(
              onPressed: _placeInventoryHold,
              child: const Text('Retry', style: TextStyle(fontWeight: FontWeight.bold)),
            ),
          ],
        ),
      );
    }

    if (_holdToken != null) {
      final isExpiringSoon = _secondsRemaining <= 120;
      return Container(
        margin: const EdgeInsets.symmetric(vertical: 4),
        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
        decoration: BoxDecoration(
          color: isExpiringSoon
              ? const Color(0xFF7F1D1D).withValues(alpha: 0.18)
              : MistralColors.orange.withValues(alpha: 0.10),
          borderRadius: BorderRadius.circular(12),
          border: Border.all(
            color: isExpiringSoon ? MistralColors.red : MistralColors.orange,
            width: 1.5,
          ),
        ),
        child: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(8),
              decoration: BoxDecoration(
                color: isExpiringSoon ? MistralColors.red : MistralColors.orange,
                shape: BoxShape.circle,
              ),
              child: Icon(
                isExpiringSoon ? Icons.hourglass_bottom_rounded : Icons.lock_clock_rounded,
                color: Colors.white,
                size: 18,
              ),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Text(
                        isExpiringSoon ? 'Hold Expiring Soon!' : 'Rooms Held Exclusively for You',
                        style: TextStyle(
                          fontSize: 13,
                          fontWeight: FontWeight.bold,
                          color: isExpiringSoon ? MistralColors.red : MistralColors.orange,
                        ),
                      ),
                      const Spacer(),
                      Text(
                        _formatTimer(_secondsRemaining),
                        style: TextStyle(
                          fontFamily: 'monospace',
                          fontSize: 14,
                          fontWeight: FontWeight.w800,
                          color: isExpiringSoon ? MistralColors.red : MistralColors.orange,
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 2),
                  const Text(
                    'Complete booking to prevent release of rooms back to marketplace.',
                    style: TextStyle(fontSize: 11, color: MistralColors.muted),
                  ),
                ],
              ),
            ),
            const SizedBox(width: 8),
            IconButton(
              tooltip: 'Refresh hold',
              icon: const Icon(Icons.refresh, size: 20),
              color: isExpiringSoon ? MistralColors.red : MistralColors.orange,
              onPressed: _placeInventoryHold,
            ),
          ],
        ),
      );
    }

    return const SizedBox.shrink();
  }

  Widget _buildRoomCard() {
    return Card(
      elevation: 1,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
        side: const BorderSide(color: MistralColors.line),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Expanded(
                  child: Text(
                    widget.roomTypeName,
                    style: const TextStyle(fontSize: 17, fontWeight: FontWeight.bold),
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                  decoration: BoxDecoration(
                    color: MistralColors.mint,
                    borderRadius: BorderRadius.circular(6),
                  ),
                  child: const Text(
                    'Instant Confirmation',
                    style: TextStyle(fontSize: 11, fontWeight: FontWeight.bold, color: MistralColors.green),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 6),
            Text(
              '₹${widget.fare} / room / night',
              style: const TextStyle(fontSize: 15, fontWeight: FontWeight.bold, color: MistralColors.steel950),
            ),
            const SizedBox(height: 4),
            Text(
              'Max ${widget.maxAdult} Adults, ${widget.maxChild} Children per room',
              style: TextStyle(fontSize: 12, color: MistralColors.muted),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildStayDetailsCard() {
    return Card(
      elevation: 1,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
        side: const BorderSide(color: MistralColors.line),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('Stay Duration', style: TextStyle(fontWeight: FontWeight.bold)),
                TextButton.icon(
                  onPressed: _pickDates,
                  icon: const Icon(Icons.edit_calendar, size: 16),
                  label: const Text('Change Dates', style: TextStyle(fontSize: 12)),
                ),
              ],
            ),
            Row(
              children: [
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text('Check-In', style: TextStyle(fontSize: 11, color: MistralColors.muted)),
                      Text(
                        _displayDateFmt.format(_checkIn!),
                        style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600),
                      ),
                    ],
                  ),
                ),
                const Icon(Icons.arrow_forward, size: 16, color: MistralColors.muted),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.end,
                    children: [
                      const Text('Check-Out', style: TextStyle(fontSize: 11, color: MistralColors.muted)),
                      Text(
                        _displayDateFmt.format(_checkOut!),
                        style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const Divider(height: 24),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('Rooms to Book', style: TextStyle(fontSize: 14)),
                Row(
                  children: [
                    IconButton(
                      icon: const Icon(Icons.remove_circle_outline),
                      onPressed: _totalRooms > 1
                          ? () {
                              setState(() => _totalRooms--);
                              _placeInventoryHold();
                            }
                          : null,
                    ),
                    Text('$_totalRooms', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                    IconButton(
                      icon: const Icon(Icons.add_circle_outline),
                      onPressed: () {
                        setState(() => _totalRooms++);
                        _placeInventoryHold();
                      },
                    ),
                  ],
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildOffersCard() {
    final maxBurn = (_loyaltyQuote?['max_burnable_points'] as num?)?.toInt() ?? 0;
    final available = (_loyaltyQuote?['available_points'] as num?)?.toInt() ?? 0;
    return Card(
      elevation: 1,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
        side: const BorderSide(color: MistralColors.line),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Offers & Loyalty', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 15)),
            const SizedBox(height: 12),
            Row(
              children: [
                Expanded(
                  child: TextField(
                    controller: _couponCtrl,
                    textCapitalization: TextCapitalization.characters,
                    decoration: const InputDecoration(
                      labelText: 'Coupon code',
                      border: OutlineInputBorder(),
                      contentPadding: EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                    ),
                  ),
                ),
                const SizedBox(width: 8),
                ElevatedButton(
                  onPressed: _couponApplying ? null : _applyCoupon,
                  child: _couponApplying
                      ? const SizedBox(width: 16, height: 16, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                      : Text(_couponApplied ? 'Applied' : 'Apply'),
                ),
              ],
            ),
            if (_couponError != null) ...[
              const SizedBox(height: 6),
              Text(_couponError!, style: const TextStyle(color: MistralColors.red, fontSize: 12)),
            ],
            if (_couponApplied && _couponDiscount > 0) ...[
              const SizedBox(height: 6),
              Text('Coupon applied — you save ₹${_couponDiscount.toStringAsFixed(0)}.',
                  style: const TextStyle(color: MistralColors.green, fontSize: 12, fontWeight: FontWeight.w600)),
            ],
            const Divider(height: 24),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('Loyalty points', style: TextStyle(fontWeight: FontWeight.w600)),
                TextButton(
                  onPressed: _loyaltyLoading ? null : _fetchLoyaltyQuote,
                  child: Text(_loyaltyQuote == null ? 'Check my points' : 'Refresh'),
                ),
              ],
            ),
            if (_loyaltyLoading) const LinearProgressIndicator(),
            if (_loyaltyError != null)
              Text(_loyaltyError!, style: const TextStyle(color: MistralColors.red, fontSize: 12)),
            if (_loyaltyQuote != null) ...[
              Text('You have $available points · up to $maxBurn points usable on this booking '
                  '(worth ₹${(_loyaltyQuote!['discount_for_max_burn'] as num?)?.toStringAsFixed(0) ?? '0'}).',
                  style: const TextStyle(fontSize: 12, color: MistralColors.muted)),
              const SizedBox(height: 8),
              Row(
                children: [
                  Expanded(
                    child: TextField(
                      controller: _pointsCtrl,
                      keyboardType: TextInputType.number,
                      onChanged: _setPointsToBurn,
                      decoration: InputDecoration(
                        labelText: 'Points to use (max $maxBurn)',
                        border: const OutlineInputBorder(),
                        contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                      ),
                    ),
                  ),
                  const SizedBox(width: 8),
                  OutlinedButton(
                    onPressed: maxBurn <= 0
                        ? null
                        : () {
                            _pointsCtrl.text = '$maxBurn';
                            _setPointsToBurn('$maxBurn');
                          },
                    child: const Text('Use max'),
                  ),
                ],
              ),
              if (_loyaltyValue > 0)
                Padding(
                  padding: const EdgeInsets.only(top: 6),
                  child: Text('$_pointsToBurn points = ₹${_loyaltyValue.toStringAsFixed(0)} off.',
                      style: const TextStyle(color: MistralColors.green, fontSize: 12, fontWeight: FontWeight.w600)),
                ),
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildExtraServicesCard() {
    if (_extraServices.isEmpty) return const SizedBox.shrink();
    return Card(
      elevation: 1,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
        side: const BorderSide(color: MistralColors.line),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Row(
              children: [
                Icon(Icons.workspace_premium, color: MistralColors.orangeDeep, size: 20),
                SizedBox(width: 8),
                Text('Add-on Premium Services', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 15)),
              ],
            ),
            const SizedBox(height: 6),
            const Text('Optional hotel services for your stay:',
                style: TextStyle(fontSize: 12, color: MistralColors.muted)),
            const SizedBox(height: 10),
            ..._extraServices.map((svc) {
              final id = (svc['id'] as num?)?.toInt() ?? 0;
              final name = svc['name']?.toString() ?? 'Service';
              final cost = (svc['cost'] as num?)?.toDouble() ?? 0.0;
              final isChecked = _selectedExtraServiceIds.contains(id);
              return CheckboxListTile(
                value: isChecked,
                contentPadding: EdgeInsets.zero,
                dense: true,
                title: Text(name, style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 14)),
                subtitle: Text('₹${cost.toStringAsFixed(0)}', style: const TextStyle(fontWeight: FontWeight.bold, color: MistralColors.ink)),
                activeColor: MistralColors.orangeDeep,
                onChanged: (val) {
                  setState(() {
                    if (val == true) {
                      _selectedExtraServiceIds.add(id);
                    } else {
                      _selectedExtraServiceIds.remove(id);
                    }
                  });
                },
              );
            }),
          ],
        ),
      ),
    );
  }

  Widget _buildPriceBreakdownCard() {
    final base = _priceBreakup?['base_amount'] ?? (widget.fare * _totalRooms * _nights);
    final tax = _priceBreakup?['tax_amount'] ?? 0;
    final taxRate = _priceBreakup?['tax_rate'] ?? 0;
    // Total shown is _payableTotal (server breakup minus applied coupon
    // and loyalty discounts); see the rows above the total row.

    return Card(
      elevation: 1,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
        side: const BorderSide(color: MistralColors.line),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Price Breakdown', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 15)),
            const SizedBox(height: 12),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text('₹${widget.fare} × $_totalRooms room × $_nights night'),
                Text('₹$base', style: const TextStyle(fontWeight: FontWeight.w600)),
              ],
            ),
            const SizedBox(height: 6),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(taxRate > 0 ? 'GST ($taxRate%)' : 'Taxes & GST'),
                Text('₹$tax', style: const TextStyle(fontWeight: FontWeight.w600)),
              ],
            ),
            if (_priceBreakup != null && (_priceBreakup!['cgst'] != null || _priceBreakup!['sgst'] != null)) ...[
              const SizedBox(height: 3),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text('  • CGST (${(taxRate / 2).toStringAsFixed(1)}%)', style: const TextStyle(fontSize: 12, color: MistralColors.muted)),
                  Text('₹${_priceBreakup!['cgst'] ?? 0}', style: const TextStyle(fontSize: 12, color: MistralColors.muted)),
                ],
              ),
              const SizedBox(height: 3),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text('  • SGST (${(taxRate / 2).toStringAsFixed(1)}%)', style: const TextStyle(fontSize: 12, color: MistralColors.muted)),
                  Text('₹${_priceBreakup!['sgst'] ?? 0}', style: const TextStyle(fontSize: 12, color: MistralColors.muted)),
                ],
              ),
            ],
            if (_extraServicesTotal > 0) ...[
              const SizedBox(height: 6),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text('Premium Add-ons', style: TextStyle(color: MistralColors.orangeDeep, fontWeight: FontWeight.w600)),
                  Text('₹${_extraServicesTotal.toStringAsFixed(0)}', style: const TextStyle(color: MistralColors.orangeDeep, fontWeight: FontWeight.bold)),
                ],
              ),
            ],
            if (_couponApplied && _couponDiscount > 0) ...[
              const SizedBox(height: 6),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text('Coupon ${_couponCtrl.text.trim()}', style: const TextStyle(color: MistralColors.green, fontWeight: FontWeight.w600)),
                  Text('-₹${_couponDiscount.toStringAsFixed(0)}', style: const TextStyle(color: MistralColors.green, fontWeight: FontWeight.w600)),
                ],
              ),
            ],
            if (_loyaltyValue > 0) ...[
              const SizedBox(height: 6),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text('Loyalty points', style: TextStyle(color: MistralColors.green, fontWeight: FontWeight.w600)),
                  Text('-₹${_loyaltyValue.toStringAsFixed(0)}', style: const TextStyle(color: MistralColors.green, fontWeight: FontWeight.w600)),
                ],
              ),
            ],
            const Divider(height: 20),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('Total Amount Payable', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                Text(
                  '₹${_payableTotal.toStringAsFixed(0)}',
                  style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: MistralColors.steel950),
                ),
              ],
            ),
            if (_priceBreakup == null)
              const Padding(
                padding: EdgeInsets.only(top: 6),
                // S4-38: no server breakup — this is an estimate, not a quote.
                child: Text(
                  'Approx. total — taxes are calculated at confirmation.',
                  style: TextStyle(fontSize: 11, color: MistralColors.muted),
                ),
              ),
            const SizedBox(height: 6),
            const Text(
              'No advance payment required. Pay at property on check-in.',
              style: TextStyle(fontSize: 11, color: MistralColors.green, fontWeight: FontWeight.w600),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildGuestFormCard() {
    return Card(
      elevation: 1,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
        side: const BorderSide(color: MistralColors.line),
      ),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Guest Details', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 15)),
            const SizedBox(height: 12),
            TextFormField(
              controller: _contactNameCtrl,
              decoration: const InputDecoration(
                labelText: 'Full Name *',
                prefixIcon: Icon(Icons.person_outline),
              ),
              validator: (v) => (v == null || v.trim().isEmpty) ? 'Please enter guest full name' : null,
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _contactNumberCtrl,
              keyboardType: TextInputType.phone,
              decoration: const InputDecoration(
                labelText: 'Mobile Number *',
                prefixIcon: Icon(Icons.phone_outlined),
              ),
              validator: (v) => (v == null || v.trim().length < 8) ? 'Please enter a valid mobile number' : null,
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _contactEmailCtrl,
              keyboardType: TextInputType.emailAddress,
              decoration: const InputDecoration(
                labelText: 'Email Address (for confirmation voucher)',
                prefixIcon: Icon(Icons.email_outlined),
              ),
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _gstinCtrl,
              textCapitalization: TextCapitalization.characters,
              decoration: const InputDecoration(
                labelText: 'GSTIN (Optional for business invoice)',
                prefixIcon: Icon(Icons.receipt_long_outlined),
                helperText: 'Add company GSTIN to receive tax credit on business invoice',
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildConfirmButton() {
    final isHoldActive = _holdToken != null && _secondsRemaining > 0;

    if (!isHoldActive && !_isPlacingHold) {
      return SizedBox(
        width: double.infinity,
        height: 52,
        child: OutlinedButton.icon(
          onPressed: _placeInventoryHold,
          icon: const Icon(Icons.refresh, color: MistralColors.orange),
          label: const Text(
            'HOLD EXPIRED · TAP TO RE-LOCK ROOMS',
            style: TextStyle(fontSize: 13, fontWeight: FontWeight.bold, color: MistralColors.orange),
          ),
          style: OutlinedButton.styleFrom(
            side: const BorderSide(color: MistralColors.orange, width: 1.5),
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
          ),
        ),
      );
    }

    return SizedBox(
      width: double.infinity,
      height: 52,
      child: ElevatedButton(
        onPressed: (_submittingBooking || !isHoldActive) ? null : _submitInstantBooking,
        style: ElevatedButton.styleFrom(
          backgroundColor: MistralColors.orange,
          foregroundColor: Colors.black,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
        ),
        child: _submittingBooking
            ? const SizedBox(
                width: 24,
                height: 24,
                child: CircularProgressIndicator(color: Colors.black, strokeWidth: 2.5),
              )
            : const Text(
                'CONFIRM INSTANT BOOKING',
                style: TextStyle(fontSize: 14, fontWeight: FontWeight.bold, letterSpacing: 0.5),
              ),
      ),
    );
  }
}
