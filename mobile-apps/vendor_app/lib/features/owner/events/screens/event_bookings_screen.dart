import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/razorpay_service.dart';

class EventBookingsScreen extends StatefulWidget {
  const EventBookingsScreen({super.key});

  @override
  State<EventBookingsScreen> createState() => _EventBookingsScreenState();
}

class _EventBookingsScreenState extends State<EventBookingsScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _bookings = [];
  List<dynamic> _venues = [];
  List<dynamic> _packages = [];
  // Set when the venue/package lookup fails, so the create form can tell
  // "could not load" apart from "no active venue exists yet".
  String? _lookupError;

  @override
  void initState() {
    super.initState();
    _bootstrap();
  }

  Future<void> _bootstrap() async {
    _lookupError = null;
    await Future.wait([_fetchBookings(), _fetchVenues(), _fetchPackages()]);
  }

  Future<void> _fetchBookings() async {
    try {
      final response = await _api.get('/features/events/bookings/');
      if (!mounted) return;
      setState(() {
        final raw = response['bookings'];
        if (raw is Map && raw['data'] is List) {
          _bookings = List<dynamic>.from(raw['data']);
        } else if (raw is List) {
          _bookings = raw;
        } else {
          _bookings = [];
        }
        _isLoading = false;
      });
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _fetchVenues() async {
    try {
      final response = await _api.get('/features/events/venues/');
      if (!mounted) return;
      final raw = response['venues'];
      List<dynamic> list;
      if (raw is Map && raw['data'] is List) {
        list = List<dynamic>.from(raw['data']);
      } else if (raw is List) {
        list = raw;
      } else {
        list = [];
      }
      setState(() {
        _venues = list.where((v) => v['status'] == 1).toList();
      });
    } catch (e) {
      if (mounted) setState(() => _lookupError = e.toString());
    }
  }

  Future<void> _fetchPackages() async {
    try {
      final response = await _api.get('/features/events/packages/');
      if (!mounted) return;
      final raw = response['packages'];
      List<dynamic> list;
      if (raw is Map && raw['data'] is List) {
        list = List<dynamic>.from(raw['data']);
      } else if (raw is List) {
        list = raw;
      } else {
        list = [];
      }
      setState(() {
        _packages = list.where((p) => p['status'] == 1).toList();
      });
    } catch (e) {
      if (mounted) setState(() => _lookupError = e.toString());
    }
  }

  void _showCreateBookingForm() {
    if (_lookupError != null) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Could not load venues/packages: $_lookupError'),
          action: SnackBarAction(label: 'Retry', onPressed: _bootstrap),
        ),
      );
      return;
    }
    if (_venues.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Add at least one active venue first.')),
      );
      return;
    }
    final eventNameCtrl = TextEditingController();
    final guestCountCtrl = TextEditingController(text: '50');
    final hallPriceCtrl = TextEditingController();
    final cateringPriceCtrl = TextEditingController(text: '0');
    final decorPriceCtrl = TextEditingController(text: '0');
    final discountCtrl = TextEditingController(text: '0');
    DateTime eventDate = DateTime.now().add(const Duration(days: 1));
    TimeOfDay startTime = const TimeOfDay(hour: 10, minute: 0);
    TimeOfDay endTime = const TimeOfDay(hour: 14, minute: 0);
    int venueId = _venues.first['id'] as int;
    int? packageId;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (ctx) => StatefulBuilder(
        builder: (ctx, setSheetState) {
          final venuePackages =
              _packages.where((p) => p['venue_id'] == venueId).toList();
          // Reset package if it doesn't belong to selected venue.
          if (packageId != null && !venuePackages.any((p) => p['id'] == packageId)) {
            packageId = null;
          }
          return Padding(
            padding: EdgeInsets.only(
              left: 16,
              right: 16,
              top: 16,
              bottom: 16 + MediaQuery.of(ctx).viewInsets.bottom,
            ),
            child: SingleChildScrollView(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('New Event Booking',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 12),
                  TextField(
                    controller: eventNameCtrl,
                    decoration: const InputDecoration(
                      labelText: 'Event name *',
                      border: OutlineInputBorder(),
                    ),
                  ),
                  const SizedBox(height: 12),
                  DropdownButtonFormField<int>(
                    initialValue: venueId,
                    decoration: const InputDecoration(
                      labelText: 'Venue *',
                      border: OutlineInputBorder(),
                    ),
                    items: _venues
                        .map<DropdownMenuItem<int>>((v) => DropdownMenuItem<int>(
                              value: v['id'] as int,
                              child: Text(v['name']?.toString() ?? 'Venue',
                                  overflow: TextOverflow.ellipsis),
                            ))
                        .toList(),
                    onChanged: (v) => setSheetState(() => venueId = v ?? venueId),
                  ),
                  const SizedBox(height: 12),
                  DropdownButtonFormField<int?>(
                    initialValue: packageId,
                    decoration: const InputDecoration(
                      labelText: 'Package (optional)',
                      border: OutlineInputBorder(),
                    ),
                    items: [
                      const DropdownMenuItem<int?>(value: null, child: Text('— None —')),
                      ...venuePackages.map<DropdownMenuItem<int?>>((p) =>
                          DropdownMenuItem<int?>(
                            value: p['id'] as int,
                            child: Text(
                              '${p['name']} • ₹${p['price']}',
                              overflow: TextOverflow.ellipsis,
                            ),
                          )),
                    ],
                    onChanged: (v) => setSheetState(() => packageId = v),
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      Expanded(
                        child: InkWell(
                          onTap: () async {
                            final picked = await showDatePicker(
                              context: ctx,
                              initialDate: eventDate,
                              firstDate: DateTime.now(),
                              lastDate: DateTime.now().add(const Duration(days: 365)),
                            );
                            if (picked != null) setSheetState(() => eventDate = picked);
                          },
                          child: InputDecorator(
                            decoration: const InputDecoration(
                              labelText: 'Event date *',
                              border: OutlineInputBorder(),
                            ),
                            child: Text(
                              '${eventDate.year}-${eventDate.month.toString().padLeft(2, '0')}-${eventDate.day.toString().padLeft(2, '0')}',
                            ),
                          ),
                        ),
                      ),
                      const SizedBox(width: 8),
                      Expanded(
                        child: TextField(
                          controller: guestCountCtrl,
                          keyboardType: TextInputType.number,
                          decoration: const InputDecoration(
                            labelText: 'Guests *',
                            border: OutlineInputBorder(),
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      Expanded(
                        child: InkWell(
                          onTap: () async {
                            final picked = await showTimePicker(context: ctx, initialTime: startTime);
                            if (picked != null) setSheetState(() => startTime = picked);
                          },
                          child: InputDecorator(
                            decoration: const InputDecoration(
                              labelText: 'Start *',
                              border: OutlineInputBorder(),
                            ),
                            child: Text(_fmtTime(startTime)),
                          ),
                        ),
                      ),
                      const SizedBox(width: 8),
                      Expanded(
                        child: InkWell(
                          onTap: () async {
                            final picked = await showTimePicker(context: ctx, initialTime: endTime);
                            if (picked != null) setSheetState(() => endTime = picked);
                          },
                          child: InputDecorator(
                            decoration: const InputDecoration(
                              labelText: 'End *',
                              border: OutlineInputBorder(),
                            ),
                            child: Text(_fmtTime(endTime)),
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  TextField(
                    controller: hallPriceCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(
                      labelText: 'Hall price (₹) *',
                      border: OutlineInputBorder(),
                    ),
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      Expanded(
                        child: TextField(
                          controller: cateringPriceCtrl,
                          keyboardType: TextInputType.number,
                          decoration: const InputDecoration(
                            labelText: 'Catering (₹)',
                            border: OutlineInputBorder(),
                          ),
                        ),
                      ),
                      const SizedBox(width: 8),
                      Expanded(
                        child: TextField(
                          controller: decorPriceCtrl,
                          keyboardType: TextInputType.number,
                          decoration: const InputDecoration(
                            labelText: 'Decoration (₹)',
                            border: OutlineInputBorder(),
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  TextField(
                    controller: discountCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(
                      labelText: 'Discount (₹)',
                      border: OutlineInputBorder(),
                    ),
                  ),
                  const SizedBox(height: 16),
                  Row(
                    children: [
                      Expanded(
                        child: TextButton(
                          onPressed: () => Navigator.pop(ctx),
                          child: const Text('Cancel'),
                        ),
                      ),
                      const SizedBox(width: 8),
                      Expanded(
                        child: ElevatedButton(
                          onPressed: () async {
                            if (eventNameCtrl.text.trim().isEmpty) {
                              ScaffoldMessenger.of(ctx).showSnackBar(
                                const SnackBar(content: Text('Event name is required.')),
                              );
                              return;
                            }
                            final guestCount = int.tryParse(guestCountCtrl.text) ?? 0;
                            final hallPrice = double.tryParse(hallPriceCtrl.text) ?? -1;
                            if (guestCount < 1 || hallPrice < 0) {
                              ScaffoldMessenger.of(ctx).showSnackBar(
                                const SnackBar(content: Text('Guest count ≥ 1 and a non-negative hall price are required.')),
                              );
                              return;
                            }
                            if (!_isAfter(endTime, startTime)) {
                              ScaffoldMessenger.of(ctx).showSnackBar(
                                const SnackBar(content: Text('End time must be after start time.')),
                              );
                              return;
                            }
                            final body = <String, dynamic>{
                              'venue_id': venueId,
                              if (packageId != null) 'package_id': packageId,
                              'event_name': eventNameCtrl.text.trim(),
                              'event_date':
                                  '${eventDate.year}-${eventDate.month.toString().padLeft(2, '0')}-${eventDate.day.toString().padLeft(2, '0')}',
                              'start_time': _fmtTime(startTime),
                              'end_time': _fmtTime(endTime),
                              'guest_count': guestCount,
                              'hall_price': hallPrice,
                              'catering_price': double.tryParse(cateringPriceCtrl.text) ?? 0,
                              'decoration_price': double.tryParse(decorPriceCtrl.text) ?? 0,
                              'discount': double.tryParse(discountCtrl.text) ?? 0,
                            };
                            try {
                              final res = await _api.post('/features/events/bookings/store', body);
                              if (!mounted) return;
                              Navigator.pop(ctx);
                              _fetchBookings();
                              ScaffoldMessenger.of(context).showSnackBar(
                                const SnackBar(
                                  content: Text('Event booking created.'),
                                  backgroundColor: MistralColors.green,
                                ),
                              );
                              final bookingId = res is Map
                                  ? (res['id'] is int
                                      ? res['id'] as int
                                      : int.tryParse(res['id']?.toString() ?? '') ?? 0)
                                  : 0;
                              if (bookingId > 0) {
                                _offerPayNow(bookingId);
                              }
                            } catch (e) {
                              if (mounted) {
                                ScaffoldMessenger.of(context).showSnackBar(
                                  SnackBar(content: Text('Error: $e')),
                                );
                              }
                            }
                          },
                          child: const Text('Create'),
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }

  void _offerPayNow(int bookingId) {
    showDialog<void>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Take payment now?'),
        content: const Text('Pay outstanding due via Razorpay. The vendor share is auto-split via Razorpay Route.'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Later')),
          ElevatedButton(
            onPressed: () {
              Navigator.pop(ctx);
              _initiateRazorpay(bookingId);
            },
            child: const Text('Pay with Razorpay'),
          ),
        ],
      ),
    );
  }

  Future<void> _initiateRazorpay(int bookingId) async {
    Map<String, dynamic>? rp;
    try {
      final res = await _api.post('/features/events/bookings/razorpay/initiate/$bookingId', {});
      rp = res['razorpay'] != null ? Map<String, dynamic>.from(res['razorpay']) : null;
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Razorpay error: $e')));
      }
      return;
    }
    if (rp == null) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Razorpay initiation failed: missing payload')),
        );
      }
      return;
    }
    await _launchRazorpay(bookingId, rp);
  }

  Future<void> _launchRazorpay(int bookingId, Map<String, dynamic> rp) async {
    if (rp['vendor_linked'] == false) {
      final proceed = await showDialog<bool>(
        context: context,
        builder: (ctx) => AlertDialog(
          title: const Text('Razorpay KYC pending'),
          content: const Text(
            'You haven\'t linked a Razorpay account yet, so this payment will '
            'land in the platform account until your KYC is complete. '
            'Continue anyway?',
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
            ElevatedButton(onPressed: () => Navigator.pop(ctx, true), child: const Text('Continue')),
          ],
        ),
      );
      if (proceed != true || !mounted) return;
    }

    final result = await RazorpayService.launchOnce(
      key: rp['key']?.toString() ?? '',
      orderId: rp['order_id']?.toString() ?? '',
      amountInPaise: (rp['amount_paise'] is int)
          ? rp['amount_paise'] as int
          : int.tryParse(rp['amount_paise']?.toString() ?? '') ??
              (((rp['amount'] as num?) ?? 0) * 100).toInt(),
      currency: rp['currency']?.toString() ?? 'INR',
      name: 'Event Booking',
      description: rp['description']?.toString() ?? 'Event booking payment',
      notes: {'event_booking_id': bookingId},
    );

    if (!mounted) return;

    switch (result.status) {
      case RazorpayResultStatus.success:
        try {
          await _api.post('/features/events/bookings/razorpay/verify/$bookingId', {
            'razorpay_order_id': result.orderId,
            'razorpay_payment_id': result.paymentId,
            'razorpay_signature': result.signature,
          });
          if (!mounted) return;
          _fetchBookings();
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text('Payment verified — booking confirmed'),
              backgroundColor: MistralColors.green,
            ),
          );
        } catch (e) {
          if (mounted) {
            ScaffoldMessenger.of(context).showSnackBar(
              SnackBar(content: Text('Verification failed: $e')),
            );
          }
        }
        break;
      case RazorpayResultStatus.failure:
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Payment failed: ${result.errorMessage ?? "cancelled"}'),
            backgroundColor: MistralColors.red,
          ),
        );
        break;
      case RazorpayResultStatus.externalWallet:
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('External wallet selected: ${result.walletName ?? ""}')),
        );
        break;
    }
  }

  String _fmtTime(TimeOfDay t) =>
      '${t.hour.toString().padLeft(2, '0')}:${t.minute.toString().padLeft(2, '0')}';

  bool _isAfter(TimeOfDay a, TimeOfDay b) =>
      a.hour > b.hour || (a.hour == b.hour && a.minute > b.minute);

  void _showBookingDetails(dynamic booking) {
    final due = ((booking['total_amount'] as num?) ?? 0) -
        ((booking['paid_amount'] as num?) ?? 0);
    final bookingId = booking['id'] is int
        ? booking['id'] as int
        : int.tryParse(booking['id']?.toString() ?? '') ?? 0;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (ctx) => Padding(
        padding: EdgeInsets.only(
          left: 16,
          right: 16,
          top: 16,
          bottom: 16 + MediaQuery.of(ctx).viewInsets.bottom,
        ),
        child: SingleChildScrollView(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            mainAxisSize: MainAxisSize.min,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Expanded(
                    child: Text(
                      '#${booking['booking_number'] ?? booking['id']}',
                      style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                      overflow: TextOverflow.ellipsis,
                    ),
                  ),
                  IconButton(icon: const Icon(Icons.close), onPressed: () => Navigator.pop(ctx)),
                ],
              ),
              const Divider(),
              _kv('Event', booking['event_name']?.toString() ?? '—'),
              _kv('Date', booking['event_date']?.toString() ?? '—'),
              _kv('Time',
                  '${booking['start_time'] ?? ''} → ${booking['end_time'] ?? ''}'),
              _kv('Venue', booking['venue']?['name']?.toString() ?? '—'),
              _kv('Package', booking['package']?['name']?.toString() ?? '—'),
              _kv('Guests', booking['guest_count']?.toString() ?? '—'),
              const Divider(),
              _kv('Hall', '₹${booking['hall_price'] ?? 0}'),
              _kv('Catering', '₹${booking['catering_price'] ?? 0}'),
              _kv('Decoration', '₹${booking['decoration_price'] ?? 0}'),
              _kv('Tax', '₹${booking['tax'] ?? 0}'),
              _kv('Discount', '₹${booking['discount'] ?? 0}'),
              _kv('Total', '₹${booking['total_amount'] ?? 0}'),
              _kv('Paid', '₹${booking['paid_amount'] ?? 0}'),
              _kv('Due', '₹${due.toStringAsFixed(2)}',
                  valueColor: due > 0 ? MistralColors.red : MistralColors.green),
              _kv('Status', (booking['status'] ?? 'pending').toString().toUpperCase()),
              const SizedBox(height: 16),
              if (due > 0 && bookingId > 0)
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton.icon(
                    style: ElevatedButton.styleFrom(
                      backgroundColor: MistralColors.steel950,
                      foregroundColor: Colors.white,
                    ),
                    icon: const Icon(Icons.payment),
                    label: Text('Pay ₹${due.toStringAsFixed(2)}'),
                    onPressed: () {
                      Navigator.pop(ctx);
                      _initiateRazorpay(bookingId);
                    },
                  ),
                ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _kv(String k, String v, {Color? valueColor}) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 4),
        child: Row(
          children: [
            SizedBox(width: 100, child: Text(k, style: const TextStyle(color: MistralColors.muted))),
            Expanded(
              child: Text(v,
                  style: TextStyle(fontWeight: FontWeight.w600, color: valueColor)),
            ),
          ],
        ),
      );

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    final isNarrow = MediaQuery.of(context).size.width < 480;

    return Scaffold(
      floatingActionButton: FloatingActionButton.extended(
        onPressed: _showCreateBookingForm,
        icon: const Icon(Icons.add),
        label: const Text('New Booking'),
      ),
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                const Expanded(
                  child: Text(
                    'Event Bookings',
                    style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
                IconButton(icon: const Icon(Icons.refresh), onPressed: _bootstrap),
              ],
            ),
            const SizedBox(height: 8),
            Expanded(
              child: Card(
                child: _bookings.isEmpty
                    ? const Center(child: Text('No event bookings yet.'))
                    : ListView.separated(
                        itemCount: _bookings.length,
                        separatorBuilder: (_, _) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          final b = _bookings[index];
                          final status = (b['status'] ?? 'pending').toString();
                          return ListTile(
                            leading: const CircleAvatar(
                              backgroundColor: MistralColors.steel950,
                              child: Icon(Icons.event, color: Colors.white),
                            ),
                            title: Text(b['event_name']?.toString() ??
                                b['booking_number']?.toString() ??
                                'Booking'),
                            subtitle: Text(
                              '${b['event_date'] ?? ''} • '
                              '${b['venue']?['name'] ?? 'Venue'} • '
                              '₹${b['total_amount'] ?? 0}',
                            ),
                            trailing: Chip(
                              label: Text(
                                status.toUpperCase(),
                                style: const TextStyle(color: MistralColors.ink, fontSize: 10),
                              ),
                              backgroundColor: status == 'confirmed'
                                  ? MistralColors.green
                                  : (status == 'cancelled' ? MistralColors.red : MistralColors.orange),
                              padding: EdgeInsets.zero,
                              materialTapTargetSize: MaterialTapTargetSize.shrinkWrap,
                            ),
                            onTap: () => _showBookingDetails(b),
                          );
                        },
                      ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
