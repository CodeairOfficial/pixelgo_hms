import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/i18n/app_strings.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import '../providers/discovery_provider.dart';
import '../../auth/providers/auth_provider.dart';

class GuestBookingsScreen extends StatefulWidget {
  const GuestBookingsScreen({super.key});

  @override
  State<GuestBookingsScreen> createState() => _GuestBookingsScreenState();
}

class _GuestBookingsScreenState extends State<GuestBookingsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _bookings = [];

  @override
  void initState() {
    super.initState();
    if (!context.read<AuthProvider>().isAuthenticated) {
      _loading = false;
      return;
    }
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/booking/history');
      if (!mounted) return;
      setState(() {
        _bookings = res['bookings']?['data'] ?? res['bookings'] ?? [];
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() => _loading = false);
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  List<dynamic> _filterByTab(String type) {
    return _bookings.where((b) {
      final status = (b['status'] ?? '').toString().toLowerCase();
      if (type == 'Cancelled') return status.contains('cancel');
      if (type == 'Completed') return status.contains('complete') || status.contains('checked_out') || status.contains('checkedout');
      return !status.contains('cancel') && !status.contains('complete') && !status.contains('checked_out') && !status.contains('checkedout');
    }).toList();
  }

  Color _statusColor(String status) {
    final s = status.toLowerCase();
    if (s.contains('cancel')) return MistralColors.red;
    if (s.contains('complete') || s.contains('checked_out') || s.contains('checkedout')) return MistralColors.muted;
    return MistralColors.green;
  }

  Future<void> _openDetails(dynamic booking) async {
    final id = booking['id'];
    if (id == null) return;
    try {
      final res = await _api.get('/booking/detail/$id');
      if (!mounted) return;
      final detail = res['booking'] ?? {};
      // Allow cancel only when status is active AND check_in is still in
      // the future — matches the new backend cancelBooking precondition.
      final status = (detail['status'] ?? '').toString().toLowerCase();
      final isActive = status == '1' ||
          status.contains('active') ||
          (!status.contains('cancel') &&
              !status.contains('complete') &&
              !status.contains('checked'));
      final checkInRaw = detail['check_in']?.toString();
      DateTime? checkIn;
      if (checkInRaw != null && checkInRaw.isNotEmpty) {
        checkIn = DateTime.tryParse(checkInRaw);
      }
      final canCancel = isActive && (checkIn == null || checkIn.isAfter(DateTime.now()));

      showDialog(
        context: context,
        builder: (ctx) => AlertDialog(
          title: Text((detail['booking_number'] ?? 'Booking').toString()),
          content: SingleChildScrollView(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisSize: MainAxisSize.min,
              children: [
                Text('Status: ${(detail['status'] ?? '').toString()}'),
                if (checkInRaw != null && checkInRaw.isNotEmpty)
                  Text('Check-in: $checkInRaw'),
                if (detail['check_out'] != null)
                  Text('Check-out: ${detail['check_out']}'),
                if (detail['total_amount'] != null)
                  Text('Total: ₹${detail['total_amount']}'),
              ],
            ),
          ),
          actions: [
            if (canCancel)
              TextButton(
                style: TextButton.styleFrom(foregroundColor: MistralColors.red),
                onPressed: () {
                  Navigator.pop(ctx);
                  _cancelBooking(id);
                },
                child: Text(AppStrings.t(context, 'booking.cancel_booking')),
              ),
            TextButton(
                onPressed: () => Navigator.pop(ctx),
                child: Text(AppStrings.t(context, 'common.close'))),
          ],
        ),
      );
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  /// POST /api/booking/cancel/{id}. Allowed only before check-in (backend
  /// also enforces this). Asks for an optional reason.
  Future<void> _cancelBooking(dynamic id) async {
    final reasonCtrl = TextEditingController();
    final confirm = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text(AppStrings.t(context, 'booking.cancel_confirm_title')),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Text(AppStrings.t(context, 'booking.cancel_confirm_body')),
            const SizedBox(height: 12),
            TextField(
              controller: reasonCtrl,
              decoration: InputDecoration(
                labelText: AppStrings.t(context, 'booking.cancel_reason'),
                border: const OutlineInputBorder(),
              ),
            ),
          ],
        ),
        actions: [
          TextButton(
              onPressed: () => Navigator.pop(ctx, false),
              child: Text(AppStrings.t(context, 'booking.keep_booking'))),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red),
            onPressed: () => Navigator.pop(ctx, true),
            child: Text(AppStrings.t(context, 'booking.cancel_booking')),
          ),
        ],
      ),
    );
    if (confirm != true) return;

    try {
      await _api.post('/booking/cancel/$id', {
        'reason': reasonCtrl.text.trim(),
      });
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
            content: Text(AppStrings.t(context, 'booking.cancelled_snack')),
            backgroundColor: MistralColors.green),
      );
      _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Cancel failed: $e')));
      }
    }
  }

  /// A4: one-tap rebook from a completed booking. Picks new dates
  /// (default: the same stay one week later), creates a fresh hold
  /// through POST /api/v1/user/bookings/{id}/rebook, then confirms it
  /// with the original contact details and lands on the confirmation
  /// screen with the new real booking number.
  Future<void> _rebookBooking(dynamic booking) async {
    final bookingId = (booking['id'] as num?)?.toInt() ?? 0;
    if (bookingId <= 0) return;
    final oldIn = DateTime.tryParse((booking['check_in'] ?? '').toString());
    final oldOut = DateTime.tryParse((booking['check_out'] ?? '').toString());
    final now = DateTime.now();
    final initialRange = (oldIn != null && oldOut != null)
        ? DateTimeRange(
            start: oldIn.add(const Duration(days: 7)),
            end: oldOut.add(const Duration(days: 7)))
        : DateTimeRange(start: now.add(const Duration(days: 7)), end: now.add(const Duration(days: 8)));

    final picked = await showDateRangePicker(
      context: context,
      firstDate: now,
      lastDate: now.add(const Duration(days: 365)),
      initialDateRange: initialRange,
    );
    if (picked == null || !mounted) return;

    final fmt = (DateTime d) =>
        '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

    try {
      final provider = context.read<DiscoveryProvider>();
      final hold = await provider.rebookBooking(
        bookingId: bookingId,
        checkIn: fmt(picked.start),
        checkOut: fmt(picked.end),
      );
      final holdToken = hold['hold_token']?.toString();
      if (holdToken == null || holdToken.isEmpty) {
        throw Exception('No hold was created for the new dates.');
      }
      final total = hold['price_breakup']?['total_amount']?.toString() ?? '';
      if (!mounted) return;

      final confirm = await showDialog<bool>(
        context: context,
        builder: (ctx) => AlertDialog(
          title: const Text('Room held for 10 minutes'),
          content: Text(
              'Your room is held for ${fmt(picked.start)} to ${fmt(picked.end)}${total.isNotEmpty ? ' — total ₹$total' : ''}. Confirm to book it.'),
          actions: [
            TextButton(
                onPressed: () => Navigator.pop(ctx, false),
                child: const Text('Cancel')),
            ElevatedButton(
                onPressed: () => Navigator.pop(ctx, true),
                child: const Text('Confirm booking')),
          ],
        ),
      );
      if (confirm != true || !mounted) return;

      // Original contact details from the booking detail endpoint.
      final detailRes = await _api.get('/booking/detail/$bookingId');
      final detail = detailRes is Map ? (detailRes['booking'] ?? {}) : {};
      final contact = detail is Map ? (detail['contact_info'] ?? {}) : {};
      final name = (contact is Map ? contact['name']?.toString() : null) ?? '';
      final email = (contact is Map ? contact['email']?.toString() : null) ?? '';
      final mobile = (contact is Map ? contact['mobile']?.toString() : null) ?? '';
      if (name.isEmpty || mobile.isEmpty) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(const SnackBar(
              content: Text(
                  'Your original contact details are missing — please rebook from the property page.')));
        }
        return;
      }

      final result = await provider.createInstantBooking(
        holdToken: holdToken,
        contactName: name,
        contactNumber: mobile,
        contactEmail: email.isEmpty ? null : email,
      );
      if (!mounted) return;
      final number = result['booking_number']?.toString() ?? '';
      context.go('/guest/booking/$number', extra: <String, dynamic>{
        'hotel_name': result['hotel_name'],
        'room_type_name': result['room_type_name'],
        'check_in': result['check_in'],
        'check_out': result['check_out'],
        'nights': result['nights'],
        'total_amount': result['total_amount'],
      });
      _fetch();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text('Rebook failed: ${e.toString().replaceFirst('Exception: ', '')}')));
      }
    }
  }

  void _openReviewDialog(dynamic booking) {
    int rating = 5;
    final commentCtrl = TextEditingController();
    bool submitting = false;

    final bookingId = (booking['id'] as num?)?.toInt() ?? 0;
    final hotelId = (booking['hotel_id'] as num?)?.toInt() ?? 0;
    final outletId = (booking['outlet_id'] as num?)?.toInt() ?? 0;
    // S4-25: a review without a real property id would file against the
    // wrong property — the caller hides the Review button in that case,
    // and this guard is the backstop.
    final propId = outletId > 0 ? outletId : (hotelId > 0 ? hotelId : null);
    if (propId == null) return;
    final isOutlet = outletId > 0;

    final owner = booking['owner'] ?? {};
    final setting = owner is Map ? (owner['hotel_setting'] ?? owner['hotelSetting'] ?? {}) : {};
    final hotelName = setting is Map ? (setting['name'] ?? '').toString() : '';
    final displayName = hotelName.isNotEmpty
        ? hotelName
        : (booking['booking_number']?.toString().isNotEmpty == true
            ? 'Booking #${booking['booking_number']}'
            : 'Your stay');

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) => StatefulBuilder(
        builder: (context, setModalState) => Padding(
          padding: EdgeInsets.only(
            top: 20,
            left: 20,
            right: 20,
            bottom: MediaQuery.of(context).viewInsets.bottom + 20,
          ),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text('Rate & Review Stay', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                  IconButton(icon: const Icon(Icons.close), onPressed: () => Navigator.pop(ctx)),
                ],
              ),
              const SizedBox(height: 6),
              Text(displayName, style: const TextStyle(fontSize: 14, color: MistralColors.muted)),
              const SizedBox(height: 16),
              const Text('How was your experience?', style: TextStyle(fontWeight: FontWeight.w600)),
              const SizedBox(height: 8),
              Row(
                mainAxisAlignment: MainAxisAlignment.center,
                children: List.generate(5, (index) {
                  final starNum = index + 1;
                  return IconButton(
                    iconSize: 36,
                    icon: Icon(
                      starNum <= rating ? Icons.star : Icons.star_border,
                      color: MistralColors.yellow,
                    ),
                    onPressed: () => setModalState(() => rating = starNum),
                  );
                }),
              ),
              const SizedBox(height: 12),
              TextField(
                controller: commentCtrl,
                maxLines: 3,
                decoration: InputDecoration(
                  hintText: 'Share details of your stay (cleanliness, staff, amenities)...',
                  border: OutlineInputBorder(borderRadius: BorderRadius.circular(10)),
                  filled: true,
                  fillColor: MistralColors.bgSoft,
                ),
              ),
              const SizedBox(height: 16),
              SizedBox(
                width: double.infinity,
                height: 48,
                child: ElevatedButton(
                  onPressed: submitting
                      ? null
                      : () async {
                          setModalState(() => submitting = true);
                          try {
                            await context.read<DiscoveryProvider>().submitReview(
                              propertyId: propId,
                              rating: rating,
                              comment: commentCtrl.text.trim().isEmpty ? null : commentCtrl.text.trim(),
                              bookingId: bookingId,
                              isOutlet: isOutlet,
                            );
                            if (mounted) {
                              Navigator.pop(ctx);
                              ScaffoldMessenger.of(context).showSnackBar(
                                const SnackBar(
                                  content: Text('Thank you! Your verified review has been submitted for moderation.'),
                                  backgroundColor: MistralColors.green,
                                ),
                              );
                            }
                          } catch (e) {
                            setModalState(() => submitting = false);
                            if (mounted) {
                              ScaffoldMessenger.of(context).showSnackBar(
                                SnackBar(
                                  content: Text(e.toString().replaceFirst('Exception: ', '')),
                                  backgroundColor: MistralColors.red,
                                ),
                              );
                            }
                          }
                        },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: MistralColors.steel950,
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                  ),
                  child: submitting
                      ? const SizedBox(
                          width: 20,
                          height: 20,
                          child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2),
                        )
                      : const Text('SUBMIT VERIFIED REVIEW', style: TextStyle(fontWeight: FontWeight.bold)),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Future<void> _modifyBooking(dynamic booking) async {
    final bookingId = (booking['id'] as num?)?.toInt() ?? 0;
    if (bookingId <= 0) return;
    final now = DateTime.now();
    final currentIn = DateTime.tryParse((booking['check_in'] ?? '').toString()) ?? now;
    final currentOut = DateTime.tryParse((booking['check_out'] ?? '').toString()) ??
        currentIn.add(const Duration(days: 1));
    final picked = await showDateRangePicker(
      context: context,
      firstDate: now,
      lastDate: now.add(const Duration(days: 365)),
      initialDateRange: DateTimeRange(start: currentIn, end: currentOut),
    );
    if (picked == null || !mounted) return;
    final fmt = (DateTime d) =>
        '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';
    try {
      await context.read<DiscoveryProvider>().modifyBooking(
            bookingId: bookingId,
            checkIn: fmt(picked.start),
            checkOut: fmt(picked.end),
          );
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Booking dates updated')),
      );
      _fetch();
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Could not modify booking: ${e.toString().replaceFirst('Exception: ', '')}')),
      );
    }
  }

  Widget _buildList(String type) {
    final list = _filterByTab(type);
    if (_loading) return const Center(child: CircularProgressIndicator());
    if (list.isEmpty) return Center(child: Text(AppStrings.t(context, 'booking.no_bookings')));

    return RefreshIndicator(
      onRefresh: _fetch,
      child: ListView.builder(
        padding: const EdgeInsets.all(16),
        itemCount: list.length,
        itemBuilder: (context, index) {
          final b = list[index];
          final owner = b['owner'] ?? {};
          final setting = owner is Map ? (owner['hotel_setting'] ?? owner['hotelSetting'] ?? {}) : {};
          final hotelNameRaw = setting is Map ? (setting['name'] ?? '').toString() : '';
          final bookingNumber = (b['booking_number'] ?? '').toString();
          final hotelName = hotelNameRaw.isNotEmpty
              ? hotelNameRaw
              : (bookingNumber.isNotEmpty ? 'Booking #$bookingNumber' : 'Your stay');
          final status = (b['status'] ?? '').toString();
          final checkIn = (b['check_in'] ?? '').toString();
          final checkOut = (b['check_out'] ?? '').toString();
          final total = (b['total_amount'] ?? '').toString();
          final dueAmount = (b['due_amount'] as num?)?.toDouble() ?? 0;
          final bookingId = (b['id'] as num?)?.toInt() ?? 0;
          final hasPropertyId = ((b['outlet_id'] as num?)?.toInt() ?? 0) > 0 ||
              ((b['hotel_id'] as num?)?.toInt() ?? 0) > 0;
          final canModify = type == 'Upcoming' &&
              (status.toLowerCase() == 'confirmed' || status == '1' || status.toLowerCase().contains('active')) &&
              bookingId > 0;

          return Card(
            child: Padding(
              padding: const EdgeInsets.all(16.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Expanded(
                        child: Text(
                          hotelName,
                          style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 18),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                        decoration: BoxDecoration(
                          color: _statusColor(status).withOpacity(0.08),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Text(status.isEmpty ? 'N/A' : status, style: TextStyle(color: _statusColor(status), fontSize: 12)),
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      const Icon(Icons.calendar_today, size: 16, color: MistralColors.muted),
                      const SizedBox(width: 8),
                      Expanded(child: Text([checkIn, checkOut].where((s) => s.isNotEmpty).join(' → '))),
                    ],
                  ),
                  const Divider(height: 24),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text('Total: $total', style: const TextStyle(fontWeight: FontWeight.bold)),
                      Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          // S4-04: pay the outstanding balance for an unpaid
                          // booking — the payment screen's real entry point.
                          if (type == 'Upcoming' && dueAmount > 0 && bookingId > 0)
                            ElevatedButton.icon(
                              onPressed: () => context.push(
                                '/guest/payment/$bookingId',
                                extra: <String, dynamic>{
                                  'totalAmount': dueAmount,
                                  'guestName': b['guest_name'] ?? b['name'],
                                  'guestPhone': b['guest_phone'] ?? b['phone'],
                                  'guestEmail': b['guest_email'] ?? b['email'],
                                },
                              ),
                              icon: const Icon(Icons.payment_outlined, size: 14),
                              label: Text('Pay ₹${dueAmount.toStringAsFixed(0)}', style: const TextStyle(fontSize: 12)),
                              style: ElevatedButton.styleFrom(
                                backgroundColor: MistralColors.green,
                                foregroundColor: Colors.white,
                                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                                minimumSize: Size.zero,
                                tapTargetSize: MaterialTapTargetSize.shrinkWrap,
                              ),
                            ),
                          if (type == 'Upcoming' && dueAmount > 0 && bookingId > 0)
                            const SizedBox(width: 8),
                          if (type == 'Upcoming' && canModify) ...[
                            OutlinedButton.icon(
                              onPressed: () => _modifyBooking(b),
                              icon: const Icon(Icons.edit_calendar_outlined, size: 14),
                              label: const Text('Modify', style: TextStyle(fontSize: 12)),
                              style: OutlinedButton.styleFrom(
                                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                                minimumSize: Size.zero,
                                tapTargetSize: MaterialTapTargetSize.shrinkWrap,
                              ),
                            ),
                            const SizedBox(width: 8),
                          ],
                          // S4-25: Review only when the booking names a
                          // property to review against; Rebook stays
                          // available regardless.
                          if (type == 'Completed' && hasPropertyId) ...[
                            ElevatedButton.icon(
                              onPressed: () => _openReviewDialog(b),
                              icon: const Icon(Icons.star_outline, size: 14),
                              label: const Text('Review', style: TextStyle(fontSize: 12)),
                              style: ElevatedButton.styleFrom(
                                backgroundColor: MistralColors.yellow,
                                foregroundColor: Colors.white,
                                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                                minimumSize: Size.zero,
                                tapTargetSize: MaterialTapTargetSize.shrinkWrap,
                              ),
                            ),
                            const SizedBox(width: 8),
                          ],
                          if (type == 'Completed') ...[
                            // A4: one-tap rebook from a completed booking.
                            Semantics(
                              button: true,
                              label: 'Book this stay again for new dates',
                              child: OutlinedButton.icon(
                                onPressed: () => _rebookBooking(b),
                                icon: const Icon(Icons.replay, size: 16),
                                label: const Text('Rebook',
                                    style: TextStyle(fontSize: 12)),
                                style: OutlinedButton.styleFrom(
                                  padding: const EdgeInsets.symmetric(
                                      horizontal: 10, vertical: 6),
                                  minimumSize:
                                      const Size(0, 48),
                                ),
                              ),
                            ),
                            const SizedBox(width: 8),
                          ],
                          OutlinedButton(
                            onPressed: () => _openDetails(b),
                            child: const Text('View Details'),
                          ),
                        ],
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

  Widget _buildGuestView() {
    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        title: const Text('My Bookings', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 18, color: MistralColors.ink)),
        backgroundColor: MistralColors.surface,
        elevation: 0,
      ),
      body: Center(
        child: Padding(
          padding: const EdgeInsets.all(28.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Container(
                width: 80,
                height: 80,
                decoration: BoxDecoration(
                  color: MistralColors.orange.withValues(alpha: 0.12),
                  shape: BoxShape.circle,
                ),
                child: const Icon(Icons.calendar_month_rounded, size: 40, color: MistralColors.orange),
              ),
              const SizedBox(height: 20),
              const Text(
                'Track Your Reservations',
                style: TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: MistralColors.ink),
              ),
              const SizedBox(height: 8),
              const Text(
                'Have a reservation? Look up your booking without logging in, or sign in to sync all stays across your devices.',
                textAlign: TextAlign.center,
                style: TextStyle(fontSize: 13, color: MistralColors.muted, height: 1.4),
              ),
              const SizedBox(height: 24),
              Row(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  ElevatedButton(
                    onPressed: () => context.push('/login'),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: MistralColors.orange,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(horizontal: 22, vertical: 12),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(MistralRadius.control)),
                    ),
                    child: const Text('Sign In', style: TextStyle(fontWeight: FontWeight.w700)),
                  ),
                  const SizedBox(width: 12),
                  OutlinedButton.icon(
                    onPressed: () => context.push('/lookup-booking'),
                    icon: const Icon(Icons.search_rounded, size: 18),
                    label: const Text('Lookup Booking'),
                    style: OutlinedButton.styleFrom(
                      foregroundColor: MistralColors.ink,
                      side: const BorderSide(color: MistralColors.line),
                      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(MistralRadius.control)),
                    ),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final isAuth = context.watch<AuthProvider>().isAuthenticated;
    if (!isAuth) {
      return _buildGuestView();
    }

    return DefaultTabController(
      length: 3,
      child: Scaffold(
        appBar: AppBar(
          title: Text(AppStrings.t(context, 'booking.my_bookings')),
          bottom: TabBar(
            tabs: [
              Tab(text: AppStrings.t(context, 'booking.upcoming')),
              Tab(text: AppStrings.t(context, 'booking.completed')),
              Tab(text: AppStrings.t(context, 'booking.cancelled')),
            ],
          ),
        ),
        body: TabBarView(
          children: [
            _buildList('Upcoming'),
            _buildList('Completed'),
            _buildList('Cancelled'),
          ],
        ),
      ),
    );
  }
}
