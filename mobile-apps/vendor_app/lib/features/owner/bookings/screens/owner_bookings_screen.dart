import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:flutter/services.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/offline_outbox_service.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../../../core/widgets/offline_sync_badge.dart';
import 'booked_rooms_screen.dart';
import 'extra_services_screen.dart';

class OwnerBookingsScreen extends StatefulWidget {
  final String status;
  const OwnerBookingsScreen({super.key, this.status = 'active'});

  @override
  State<OwnerBookingsScreen> createState() => _OwnerBookingsScreenState();
}

class _OwnerBookingsScreenState extends State<OwnerBookingsScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _bookings = [];
  int _page = 1;
  bool _hasMore = true;
  bool _paging = false;
  final _searchCtrl = TextEditingController();
  DateTimeRange? _dateRange;
  String? _lateCheckout;
  String? _waiverApplied;

  @override
  void initState() {
    super.initState();
    _fetchBookings();
  }

  @override
  void dispose() {
    _searchCtrl.dispose();
    super.dispose();
  }

  String _ymd(DateTime d) {
    final mm = d.month.toString().padLeft(2, '0');
    final dd = d.day.toString().padLeft(2, '0');
    return '${d.year}-$mm-$dd';
  }

  Future<void> _fetchBookings() async {
    try {
      String endpoint = '/booking/approved';
      if (widget.status == 'all') endpoint = '/booking/all-bookings';
      if (widget.status == 'canceled') endpoint = '/booking/canceled-bookings';
      if (widget.status == 'checkout') endpoint = '/booking/checked-out-booking';

      final params = <String, String>{'page': _page.toString()};
      if (_searchCtrl.text.trim().isNotEmpty) params['search'] = _searchCtrl.text.trim();
      if (_dateRange != null) {
        params['check_in'] = _ymd(_dateRange!.start);
        params['check_out'] = _ymd(_dateRange!.end);
      }
      if (_lateCheckout != null && _lateCheckout!.isNotEmpty) params['late_checkout'] = _lateCheckout!;
      if (_waiverApplied != null && _waiverApplied!.isNotEmpty) params['waiver_applied'] = _waiverApplied!;
      final qs = params.entries.map((e) => '${e.key}=${Uri.encodeComponent(e.value)}').join('&');

      final response = await _api.get('$endpoint?$qs');
      final list = response['bookings'] ?? {};
      final rows = list['data'] ?? [];
      final currentPage = int.tryParse(list['current_page']?.toString() ?? '') ?? _page;
      final lastPage = int.tryParse(list['last_page']?.toString() ?? '') ?? currentPage;
      if (mounted) {
        setState(() {
          if (_page == 1) {
            _bookings = rows;
          } else {
            _bookings = [..._bookings, ...rows];
          }
          _hasMore = currentPage < lastPage;
          _isLoading = false;
          _paging = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _refresh() async {
    setState(() {
      _isLoading = true;
      _page = 1;
      _hasMore = true;
    });
    await _fetchBookings();
  }

  Future<void> _loadMore() async {
    if (_paging || !_hasMore) return;
    setState(() {
      _paging = true;
      _page += 1;
    });
    await _fetchBookings();
  }

  String _formatStatus(int status) {
    if (status == 1) return 'Active';
    if (status == 3) return 'Canceled';
    if (status == 9) return 'Checked Out';
    return 'Pending';
  }

  Color _getStatusColor(int status) {
    if (status == 1) return MistralColors.green;
    if (status == 3) return MistralColors.red;
    if (status == 9) return MistralColors.muted;
    return MistralColors.orange;
  }

  Widget _buildBookingTypeBadge(String bookingType, dynamic durationHours, dynamic durationMonths) {
    Color color;
    String label;
    if (bookingType == 'hourly') {
      color = Colors.cyan;
      label = 'Hourly';
      if (durationHours != null) {
        final h = int.tryParse(durationHours.toString());
        if (h != null && h > 0) label = 'Hourly ($h h)';
      }
    } else if (bookingType == 'monthly') {
      color = MistralColors.orange;
      label = 'Monthly';
      if (durationMonths != null) {
        final m = int.tryParse(durationMonths.toString());
        if (m != null && m > 0) label = 'Monthly ($m m)';
      }
    } else {
      color = MistralColors.blue;
      label = 'Daily';
    }
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
      decoration: BoxDecoration(
        color: color.withOpacity(0.1),
        borderRadius: BorderRadius.circular(10),
        border: Border.all(color: color),
      ),
      child: Text(label, style: TextStyle(color: color, fontWeight: FontWeight.bold, fontSize: 11)),
    );
  }

  Future<void> _openBookingDetails(dynamic booking) async {
    final bookingId = booking['id'];
    if (bookingId == null) return;
    Map<String, dynamic>? details;
    try {
      final data = await _api.get('/booking/bill-payment/$bookingId');
      details = Map<String, dynamic>.from(data as Map);
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      return;
    }

    final bookingData = details['booking'] ?? {};
    final bookedRooms = bookingData['booked_rooms'] ?? bookingData['bookedRooms'] ?? bookingData['booked_rooms'] ?? [];
    final receivedPayments = details['receivedPayments'] ?? [];
    final returnedPayments = details['returnedPayments'] ?? [];
    final total = double.tryParse(bookingData['total_amount']?.toString() ?? '0') ?? 0;
    final paid = double.tryParse(bookingData['paid_amount']?.toString() ?? '0') ?? 0;
    final due = total - paid;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (context) {
        Future<void> addPayment() async {
          final amountCtrl = TextEditingController(text: (due.abs()).toStringAsFixed(2));
          final ok = await showDialog<bool>(
            context: context,
            builder: (c) => AlertDialog(
              title: Text(due >= 0 ? 'Receive Payment' : 'Refund'),
              content: TextField(
                controller: amountCtrl,
                keyboardType: TextInputType.number,
                decoration: const InputDecoration(labelText: 'Amount'),
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Submit')),
              ],
            ),
          );
          if (ok != true) return;
          final amount = double.tryParse(amountCtrl.text.trim());
          if (amount == null || amount <= 0) {
            if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Invalid amount')));
            return;
          }
          try {
            final outcome = await OfflineOutboxService().postOrEnqueue(
              type: 'billing',
              endpoint: '/booking/bill-payment/$bookingId',
              payload: {'amount': amount},
            );
            if (mounted) {
              ScaffoldMessenger.of(context).showSnackBar(SnackBar(
                content: Text(outcome.queued ? 'No internet - payment queued, will sync when back online' : 'Payment saved'),
              ));
            }
            if (mounted) Navigator.pop(context);
            await _fetchBookings();
          } catch (e) {
            if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
          }
        }

        Future<void> checkOut() async {
          final ok = await showDialog<bool>(
            context: context,
            builder: (c) => AlertDialog(
              title: const Text('Check Out'),
              content: const Text('Confirm checkout for this booking?'),
              actions: [
                TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Confirm')),
              ],
            ),
          );
          if (ok != true) return;
          try {
            final outcome = await OfflineOutboxService().postOrEnqueue(
              type: 'check_out',
              endpoint: '/booking/booking-checkout/$bookingId',
              payload: {},
            );
            if (mounted) {
              ScaffoldMessenger.of(context).showSnackBar(SnackBar(
                content: Text(outcome.queued ? 'No internet - check-out queued, will sync when back online' : 'Checked out successfully'),
              ));
            }
            if (mounted) Navigator.pop(context);
            await _fetchBookings();
          } catch (e) {
            if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
          }
        }

        return Container(
          padding: const EdgeInsets.all(24),
          height: MediaQuery.of(context).size.height * 0.8,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Expanded(
                    child: Text(
                      'Booking ${bookingData['booking_number'] ?? booking['booking_number']}',
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                    ),
                  ),
                  IconButton(
                    icon: const Icon(Icons.more_vert),
                    tooltip: 'Booking Options',
                    onPressed: () {
                      _showBookingOptions(context, bookingData, due);
                    },
                  ),
                  IconButton(
                    icon: const Icon(Icons.close),
                    onPressed: () => Navigator.pop(context),
                  ),
                ],
              ),
              const Divider(),
              Expanded(
                child: ListView(
                  children: [
                    _buildDetailRow('Guest Name', bookingData['guest']?['name'] ?? (bookingData['user']?['firstname'] ?? 'Walk-in')),
                    _buildDetailRow('Guest Type', bookingData['user_id'] != null ? 'Registered Guest' : 'Walk In Guest'),
                    if ((bookingData['guest']?['email'] ?? bookingData['user']?['email']) != null)
                      _buildDetailRow('Email', bookingData['guest']?['email'] ?? bookingData['user']?['email'] ?? ''),
                    if ((bookingData['guest']?['mobile'] ?? bookingData['user']?['mobile']) != null)
                      _buildDetailRow('Mobile', bookingData['guest']?['mobile'] ?? bookingData['user']?['mobile'] ?? ''),
                    if ((bookingData['guest']?['address'] ?? bookingData['user']?['address']) != null)
                      _buildDetailRow('Address', bookingData['guest']?['address'] ?? bookingData['user']?['address'] ?? ''),
                    if (bookingData['guest']?['id_proof_type'] != null || bookingData['guest']?['id_proof_number'] != null) ...[
                      const SizedBox(height: 8),
                      const Text('ID Proof', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                      if (bookingData['guest']?['id_proof_type'] != null)
                        _buildDetailRow('ID Type', bookingData['guest']['id_proof_type'].toString()),
                      if (bookingData['guest']?['id_proof_number'] != null)
                        _buildDetailRow('ID Number', bookingData['guest']['id_proof_number'].toString()),
                    ],
                    const SizedBox(height: 8),
                    _buildDetailRow('Booking No.', '#${bookingData['booking_number'] ?? booking['booking_number']}'),
                    if ((bookingData['reservation_notes'] ?? booking['reservation_notes']) != null &&
                        (bookingData['reservation_notes'] ?? booking['reservation_notes']).toString().isNotEmpty)
                      Container(
                        width: double.infinity,
                        margin: const EdgeInsets.symmetric(vertical: 8),
                        padding: const EdgeInsets.all(12),
                        decoration: BoxDecoration(
                          color: MistralColors.yellow.withOpacity(0.15),
                          border: Border.all(color: MistralColors.yellow),
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Row(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Icon(Icons.note_alt, color: MistralColors.yellow),
                            const SizedBox(width: 8),
                            Expanded(
                              child: Text(
                                'Reservation notes: ${(bookingData['reservation_notes'] ?? booking['reservation_notes']).toString()}',
                                style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 15),
                              ),
                            ),
                          ],
                        ),
                      ),
                    _buildDetailRow('Total Rooms', '${(bookedRooms is List ? bookedRooms.length : 0)}'),
                    if (bookingData['booking_type'] != null)
                      _buildDetailRow('Booking Type', bookingData['booking_type'].toString().substring(0, 1).toUpperCase() + bookingData['booking_type'].toString().substring(1)),
                    _buildDetailRow('Check In', bookingData['check_in']?.toString() ?? ''),
                    _buildDetailRow('Check Out', bookingData['check_out']?.toString() ?? ''),
                    if (bookingData['checked_in_at'] != null)
                      _buildDetailRow('Checked In At', bookingData['checked_in_at'].toString()),
                    if (bookingData['checked_out_at'] != null)
                      _buildDetailRow('Checked Out At', bookingData['checked_out_at'].toString()),
                    _buildDetailRow('Booked At', bookingData['created_at']?.toString() ?? ''),
                    const SizedBox(height: 8),
                    _buildDetailRow('Total Amount', '₹${bookingData['total_amount']}'),
                    _buildDetailRow('Paid Amount', '₹${bookingData['paid_amount'] ?? 0}'),
                    _buildDetailRow('Due Amount', '₹${due.toStringAsFixed(2)}'),
                    const SizedBox(height: 16),
                    const Text('Rooms', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 8),
                    ...(bookedRooms as List? ?? []).map((br) {
                      final isCanceled = br['status'] == 3;
                      return ListTile(
                        leading: Icon(isCanceled ? Icons.cancel : Icons.hotel, color: isCanceled ? MistralColors.red : null),
                        title: Row(
                          children: [
                            Expanded(child: Text('Room ${br['room']?['room_number'] ?? br['room_number'] ?? '-'}')),
                            if (isCanceled)
                              Container(
                                padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                                decoration: BoxDecoration(color: MistralColors.red.withOpacity(0.1), borderRadius: BorderRadius.circular(4)),
                                child: const Text('Canceled', style: TextStyle(color: MistralColors.red, fontSize: 11, fontWeight: FontWeight.bold)),
                              ),
                          ],
                        ),
                        subtitle: Text('${br['room_type']?['name'] ?? br['roomType']?['name'] ?? '-'} | ${br['booked_for'] ?? ''} | Fare: ₹${br['fare'] ?? br['daily_price'] ?? 0}'),
                      );
                    }),
                    const SizedBox(height: 16),
                    if ((receivedPayments as List).isNotEmpty || (returnedPayments as List).isNotEmpty) ...[
                      const Text('Payments', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                      const SizedBox(height: 8),
                      ...(receivedPayments as List).map((p) => ListTile(
                            leading: const Icon(Icons.add_circle, color: MistralColors.green),
                            title: Text('Received: ${p['amount'] ?? ''}'),
                            subtitle: Text(p['created_at']?.toString() ?? ''),
                          )),
                      ...(returnedPayments as List).map((p) => ListTile(
                            leading: const Icon(Icons.remove_circle, color: MistralColors.red),
                            title: Text('Returned: ${p['amount'] ?? ''}'),
                            subtitle: Text(p['created_at']?.toString() ?? ''),
                          )),
                    ],
                  ],
                ),
              ),
              Row(
                children: [
                  Expanded(
                    child: OutlinedButton.icon(
                      icon: const Icon(Icons.payment),
                      label: Text(due >= 0 ? 'Receive Payment' : 'Refund'),
                      onPressed: due == 0 ? null : addPayment,
                    ),
                  ),
                  const SizedBox(width: 16),
                  if ((bookingData['status'] ?? booking['status']) == 1)
                    Expanded(
                      child: ElevatedButton.icon(
                        style: ElevatedButton.styleFrom(backgroundColor: MistralColors.blue, foregroundColor: Colors.white),
                        icon: const Icon(Icons.output),
                        label: const Text('Check Out'),
                        onPressed: checkOut,
                      ),
                    ),
                ],
              )
            ],
          ),
        );
      },
    );
  }

  Widget _buildDetailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: const TextStyle(color: MistralColors.muted, fontSize: 16)),
          Text(value, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        title: Text('${widget.status.toUpperCase()} Bookings'),
        actions: [
          const OfflineSyncBadge(),
          IconButton(icon: const Icon(Icons.refresh), onPressed: _refresh),
        ],
      ),
      body: RefreshIndicator(
        onRefresh: _refresh,
        child: ListView.builder(
          padding: const EdgeInsets.all(16),
          itemCount: (_bookings.isEmpty ? 1 : _bookings.length + (_hasMore ? 2 : 1)),
          itemBuilder: (context, index) {
            if (index == 0) {
              return Column(
                children: [
                  TextField(
                    controller: _searchCtrl,
                    decoration: InputDecoration(
                      hintText: 'Search booking number / guest...',
                      prefixIcon: const Icon(Icons.search),
                      suffixIcon: IconButton(
                        icon: const Icon(Icons.clear),
                        onPressed: () {
                          _searchCtrl.clear();
                          _refresh();
                        },
                      ),
                    ),
                    onSubmitted: (_) => _refresh(),
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      Expanded(
                        child: OutlinedButton.icon(
                          icon: const Icon(Icons.date_range),
                          label: Text(_dateRange == null ? 'Filter dates' : '${_ymd(_dateRange!.start)} → ${_ymd(_dateRange!.end)}'),
                          onPressed: () async {
                            final picked = await showDateRangePicker(
                              context: context,
                              firstDate: DateTime.now().subtract(const Duration(days: 365)),
                              lastDate: DateTime.now().add(const Duration(days: 365)),
                              initialDateRange: _dateRange,
                            );
                            if (picked == null) return;
                            setState(() => _dateRange = picked);
                            _refresh();
                          },
                        ),
                      ),
                      const SizedBox(width: 12),
                      IconButton(
                        icon: const Icon(Icons.filter_alt_off),
                        onPressed: () {
                          setState(() {
                            _dateRange = null;
                            _lateCheckout = null;
                            _waiverApplied = null;
                          });
                          _refresh();
                        },
                      )
                    ],
                  ),
                  const SizedBox(height: 8),
                  Row(
                    children: [
                      Expanded(
                        child: DropdownButtonFormField<String?>(
                          value: _lateCheckout,
                          decoration: const InputDecoration(labelText: 'Late checkout'),
                          items: const [
                            DropdownMenuItem<String?>(value: null, child: Text('All')),
                            DropdownMenuItem<String?>(value: 'yes', child: Text('Yes')),
                            DropdownMenuItem<String?>(value: 'no', child: Text('No')),
                          ],
                          onChanged: (v) {
                            setState(() => _lateCheckout = v);
                            _refresh();
                          },
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: DropdownButtonFormField<String?>(
                          value: _waiverApplied,
                          decoration: const InputDecoration(labelText: 'Waiver'),
                          items: const [
                            DropdownMenuItem<String?>(value: null, child: Text('All')),
                            DropdownMenuItem<String?>(value: 'yes', child: Text('Applied')),
                            DropdownMenuItem<String?>(value: 'no', child: Text('Not applied')),
                          ],
                          onChanged: (v) {
                            setState(() => _waiverApplied = v);
                            _refresh();
                          },
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 16),
                ],
              );
            }

            if (_bookings.isEmpty) {
              return const Padding(
                padding: EdgeInsets.only(top: 60),
                child: Center(child: Text('No bookings found.')),
              );
            }

            final listIndex = index - 1;
            if (listIndex >= _bookings.length) {
              if (!_hasMore) return const SizedBox(height: 24);
              return Padding(
                padding: const EdgeInsets.symmetric(vertical: 12),
                child: Center(
                  child: _paging ? const CircularProgressIndicator() : OutlinedButton(onPressed: _loadMore, child: const Text('Load more')),
                ),
              );
            }

            final b = _bookings[listIndex];
            final guestName = b['guest'] != null ? '${b['guest']['name']}' : (b['user'] != null ? '${b['user']['firstname']} ${b['user']['lastname']}' : 'Walk-in');
            final guestEmail = b['guest']?['email'] ?? b['user']?['email'] ?? '';
            final guestMobile = b['guest']?['mobile'] ?? b['user']?['mobile'] ?? '';
            final keyStatus = (b['key_status'] ?? false) == true || (b['key_status']?.toString() == '1');
            final lateCheckoutType = b['late_checkout_type'];
            final waivedOff = double.tryParse(b['waived_off_amount']?.toString() ?? '0') ?? 0;
            final graceMinutes = int.tryParse(b['grace_period_minutes']?.toString() ?? '') ?? 0;
            final bookingType = b['booking_type'];

            return Card(
              margin: const EdgeInsets.only(bottom: 16),
              child: InkWell(
                onTap: () => _openBookingDetails(b),
                child: Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Row(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              if (keyStatus)
                                const Padding(
                                  padding: EdgeInsets.only(right: 6),
                                  child: Icon(Icons.key, color: MistralColors.yellow, size: 18),
                                ),
                              Text(b['booking_number'] ?? '#---', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                            ],
                          ),
                          Row(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              if (lateCheckoutType != null && lateCheckoutType.toString().isNotEmpty)
                                Container(
                                  margin: const EdgeInsets.only(right: 4),
                                  padding: const EdgeInsets.symmetric(horizontal: 5, vertical: 2),
                                  decoration: BoxDecoration(
                                    color: MistralColors.orange.withOpacity(0.15),
                                    borderRadius: BorderRadius.circular(4),
                                  ),
                                  child: const Text('LC', style: TextStyle(color: MistralColors.orange, fontWeight: FontWeight.bold, fontSize: 10)),
                                ),
                              if (waivedOff > 0)
                                Container(
                                  margin: const EdgeInsets.only(right: 4),
                                  padding: const EdgeInsets.symmetric(horizontal: 5, vertical: 2),
                                  decoration: BoxDecoration(
                                    color: MistralColors.green.withOpacity(0.15),
                                    borderRadius: BorderRadius.circular(4),
                                  ),
                                  child: const Text('W', style: TextStyle(color: MistralColors.green, fontWeight: FontWeight.bold, fontSize: 10)),
                                ),
                              if (graceMinutes > 0)
                                Container(
                                  margin: const EdgeInsets.only(right: 4),
                                  padding: const EdgeInsets.symmetric(horizontal: 5, vertical: 2),
                                  decoration: BoxDecoration(
                                    color: MistralColors.blue.withOpacity(0.15),
                                    borderRadius: BorderRadius.circular(4),
                                  ),
                                  child: const Text('GP', style: TextStyle(color: MistralColors.blue, fontWeight: FontWeight.bold, fontSize: 10)),
                                ),
                              Container(
                                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                decoration: BoxDecoration(
                                  color: _getStatusColor(b['status'] ?? 0).withOpacity(0.1),
                                  borderRadius: BorderRadius.circular(12),
                                  border: Border.all(color: _getStatusColor(b['status'] ?? 0)),
                                ),
                                child: Text(
                                  _formatStatus(b['status'] ?? 0),
                                  style: TextStyle(color: _getStatusColor(b['status'] ?? 0), fontWeight: FontWeight.bold, fontSize: 12),
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),
                      if (bookingType != null && bookingType.toString().isNotEmpty)
                        Padding(
                          padding: const EdgeInsets.only(top: 6),
                          child: _buildBookingTypeBadge(bookingType.toString(), b['duration_hours'], b['duration_months']),
                        ),
                      const Divider(),
                      ListTile(
                        contentPadding: EdgeInsets.zero,
                        leading: const CircleAvatar(child: Icon(Icons.person)),
                        title: Text(guestName),
                        subtitle: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text('${b['check_in']} to ${b['check_out']}'),
                            if (guestEmail.isNotEmpty)
                              Text(guestEmail, style: const TextStyle(fontSize: 12, color: MistralColors.muted)),
                          ],
                        ),
                        trailing: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          crossAxisAlignment: CrossAxisAlignment.end,
                          children: [
                            Text('₹${b['total_amount']}', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                            Text('Paid: ₹${b['paid_amount'] ?? 0}', style: const TextStyle(color: MistralColors.muted, fontSize: 12)),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            );
          },
        ),
      ),
    );
  }
  void _showBookingOptions(BuildContext parentContext, dynamic booking, double due) {
    final bookingId = booking['id'];
    if (bookingId == null) return;

    showModalBottomSheet(
      context: parentContext,
      backgroundColor: MistralColors.surface,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (context) {
        return SafeArea(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Container(
                width: 40,
                height: 4,
                margin: const EdgeInsets.only(top: 8, bottom: 8),
                decoration: BoxDecoration(color: MistralColors.line, borderRadius: BorderRadius.circular(2)),
              ),
              const Padding(
                padding: EdgeInsets.symmetric(vertical: 8.0),
                child: Text('Booking Actions', style: TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold)),
              ),
              const Divider(color: MistralColors.line),
              Expanded(
                child: ListView(
                  children: [
                    if (booking['key_status'] == 0 || booking['key_status'] == null)
                      ListTile(
                        leading: const Icon(Icons.key, color: MistralColors.green),
                        title: const Text('Handover Key', style: TextStyle(color: MistralColors.muted)),
                        onTap: () {
                          Navigator.pop(context);
                          _handoverKey(bookingId, booking);
                        },
                      ),
                    ListTile(
                      leading: const Icon(Icons.add_circle_outline, color: MistralColors.blue),
                      title: const Text('Add Extra Charge', style: TextStyle(color: MistralColors.muted)),
                      onTap: () {
                        Navigator.pop(context);
                        _addExtraCharge(bookingId);
                      },
                    ),
                    ListTile(
                      leading: const Icon(Icons.remove_circle_outline, color: MistralColors.orange),
                      title: const Text('Subtract Extra Charge', style: TextStyle(color: MistralColors.muted)),
                      onTap: () {
                        Navigator.pop(context);
                        _subtractExtraCharge(bookingId);
                      },
                    ),
                    if (due > 0)
                      ListTile(
                        leading: const Icon(Icons.money_off_csred_rounded, color: MistralColors.green),
                        title: const Text('Apply Waiver', style: TextStyle(color: MistralColors.muted)),
                        onTap: () {
                          Navigator.pop(context);
                          _applyWaiver(bookingId, due);
                        },
                      ),
                    ListTile(
                      leading: const Icon(Icons.more_time, color: MistralColors.blue),
                      title: const Text('Extend Booking', style: TextStyle(color: MistralColors.muted)),
                      onTap: () {
                        Navigator.pop(context);
                        _extendBooking(bookingId, booking['check_out']?.toString() ?? '');
                      },
                    ),
                    ListTile(
                      leading: const Icon(Icons.cancel_outlined, color: MistralColors.red),
                      title: const Text('Cancel Booking Options', style: TextStyle(color: MistralColors.muted)),
                      onTap: () {
                        Navigator.pop(context);
                        _cancelBookingMenu(bookingId, booking);
                      },
                    ),
                    ListTile(
                      leading: const Icon(Icons.merge_type_rounded, color: Colors.pinkAccent),
                      title: const Text('Merge Bookings', style: TextStyle(color: MistralColors.muted)),
                      onTap: () {
                        Navigator.pop(context);
                        _mergeBookings(bookingId, booking['booking_number']?.toString() ?? '');
                      },
                    ),
                    ListTile(
                      leading: const Icon(Icons.hourglass_bottom, color: Colors.yellowAccent),
                      title: const Text('Late Checkout / Grace Period', style: TextStyle(color: MistralColors.muted)),
                      onTap: () {
                        Navigator.pop(context);
                        _manageLateCheckout(bookingId);
                      },
                    ),
                    ListTile(
                      leading: const Icon(Icons.note_alt_outlined, color: Colors.cyanAccent),
                      title: const Text('Update Loyalty Notes', style: TextStyle(color: MistralColors.muted)),
                      onTap: () {
                        Navigator.pop(context);
                        _updateLoyaltyNotes(bookingId, booking['loyalty_notes']);
                      },
                    ),
                    ListTile(
                      leading: const Icon(Icons.meeting_room, color: MistralColors.green),
                      title: const Text('View Booked Rooms', style: TextStyle(color: MistralColors.muted)),
                      onTap: () {
                        Navigator.pop(context);
                        Navigator.of(context).push(MaterialPageRoute(builder: (_) => BookedRoomsScreen(bookingId: bookingId)));
                      },
                    ),
                    ListTile(
                      leading: const Icon(Icons.room_service_outlined, color: MistralColors.orangeDeep),
                      title: const Text('View Premium Services Details', style: TextStyle(color: MistralColors.muted)),
                      onTap: () {
                        Navigator.pop(context);
                        Navigator.of(context).push(MaterialPageRoute(builder: (_) => ExtraServicesScreen(bookingId: bookingId)));
                      },
                    ),
                    ListTile(
                      leading: const Icon(Icons.print, color: MistralColors.muted),
                      title: const Text('Download Invoice PDF', style: TextStyle(color: MistralColors.muted)),
                      onTap: () {
                        Navigator.pop(context);
                        _downloadInvoice(bookingId, booking['booking_number']?.toString() ?? '');
                      },
                    ),
                  ],
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  Future<void> _handoverKey(int bookingId, dynamic bookingData) async {
    final bookedRooms = (bookingData['booked_rooms'] ?? bookingData['bookedRooms'] ?? []) as List? ?? [];
    final activeRooms = bookedRooms.where((br) {
      final status = br['status'];
      return status != 3 && status != '3'; // not canceled
    }).toList();

    if (activeRooms.isEmpty) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('No active rooms to handover keys'), backgroundColor: MistralColors.orange),
        );
      }
      return;
    }

    // If only one room, handover directly
    if (activeRooms.length == 1) {
      try {
        final message = await _handoverKeyOnce(bookingId);
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text(message), backgroundColor: MistralColors.green),
          );
          Navigator.pop(context);
          _refresh();
        }
      } catch (e) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text(e.toString()), backgroundColor: MistralColors.red),
          );
        }
      }
      return;
    }

    // Show room selection for multiple rooms
    final selected = await showModalBottomSheet<bool>(
      context: context,
      backgroundColor: MistralColors.surface,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) {
        return SafeArea(
          child: Padding(
            padding: const EdgeInsets.all(20),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text('Handover Keys', style: TextStyle(color: MistralColors.ink, fontSize: 20, fontWeight: FontWeight.bold)),
                const SizedBox(height: 8),
                const Text('The following rooms will receive keys:', style: TextStyle(color: MistralColors.muted)),
                const SizedBox(height: 16),
                ...activeRooms.map((br) {
                  final roomNum = br['room']?['room_number'] ?? br['room_number'] ?? '-';
                  return Padding(
                    padding: const EdgeInsets.symmetric(vertical: 4),
                    child: Row(
                      children: [
                        const Icon(Icons.meeting_room, color: MistralColors.green, size: 20),
                        const SizedBox(width: 8),
                        Text('Room $roomNum', style: const TextStyle(color: MistralColors.ink, fontSize: 16)),
                      ],
                    ),
                  );
                }),
                const SizedBox(height: 20),
                SizedBox(
                  width: double.infinity,
                  height: 48,
                  child: ElevatedButton(
                    onPressed: () => Navigator.pop(ctx, true),
                    child: const Text('Confirm Handover'),
                  ),
                ),
                const SizedBox(height: 12),
                SizedBox(
                  width: double.infinity,
                  child: TextButton(
                    onPressed: () => Navigator.pop(ctx, false),
                    child: const Text('Cancel', style: TextStyle(color: MistralColors.muted)),
                  ),
                ),
              ],
            ),
          ),
        );
      },
    );

    if (selected != true) return;

    try {
      final message = await _handoverKeyOnce(bookingId);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(message), backgroundColor: MistralColors.green),
        );
        Navigator.pop(context);
        _refresh();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString()), backgroundColor: MistralColors.red),
        );
      }
    }
  }

  /// C1: check-in goes through the offline outbox. Online it posts
  /// normally; offline it queues with an idempotency key and syncs later.
  Future<String> _handoverKeyOnce(int bookingId) async {
    final outcome = await OfflineOutboxService().postOrEnqueue(
      type: 'check_in',
      endpoint: '/booking/key/handover/$bookingId',
      payload: {},
    );
    if (outcome.queued) {
      return 'No internet - check-in queued, will sync when back online';
    }
    final res = outcome.result;
    if (res is Map && res['message'] is List && (res['message'] as List).isNotEmpty) {
      return (res['message'] as List).first.toString();
    }
    return 'Key handover successful';
  }

  Future<void> _addExtraCharge(int bookingId) async {
    final amountCtrl = TextEditingController();
    final reasonCtrl = TextEditingController();

    final ok = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        backgroundColor: MistralColors.surface,
        title: const Text('Add Extra Charge', style: TextStyle(color: MistralColors.ink)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(
              controller: amountCtrl,
              keyboardType: TextInputType.number,
              style: const TextStyle(color: MistralColors.ink),
              decoration: const InputDecoration(labelText: 'Amount', labelStyle: TextStyle(color: MistralColors.muted)),
            ),
            const SizedBox(height: 12),
            TextField(
              controller: reasonCtrl,
              style: const TextStyle(color: MistralColors.ink),
              decoration: const InputDecoration(labelText: 'Reason', labelStyle: TextStyle(color: MistralColors.muted)),
            ),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel', style: TextStyle(color: MistralColors.muted))),
          ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Add')),
        ],
      ),
    );

    if (ok != true) return;
    final amount = double.tryParse(amountCtrl.text.trim());
    final reason = reasonCtrl.text.trim();

    if (amount == null || amount <= 0 || reason.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Invalid input fields')));
      return;
    }

    try {
      final res = await _api.post('/booking/add-charge/$bookingId', {
        'amount': amount,
        'reason': reason,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(res['message']?.first ?? 'Extra charge added successfully'), backgroundColor: MistralColors.green),
        );
        Navigator.pop(context);
        _refresh();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString()), backgroundColor: MistralColors.red));
      }
    }
  }

  Future<void> _subtractExtraCharge(int bookingId) async {
    final amountCtrl = TextEditingController();
    final reasonCtrl = TextEditingController();

    final ok = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        backgroundColor: MistralColors.surface,
        title: const Text('Subtract Extra Charge', style: TextStyle(color: MistralColors.ink)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            TextField(
              controller: amountCtrl,
              keyboardType: TextInputType.number,
              style: const TextStyle(color: MistralColors.ink),
              decoration: const InputDecoration(labelText: 'Amount', labelStyle: TextStyle(color: MistralColors.muted)),
            ),
            const SizedBox(height: 12),
            TextField(
              controller: reasonCtrl,
              style: const TextStyle(color: MistralColors.ink),
              decoration: const InputDecoration(labelText: 'Reason', labelStyle: TextStyle(color: MistralColors.muted)),
            ),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel', style: TextStyle(color: MistralColors.muted))),
          ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Subtract')),
        ],
      ),
    );

    if (ok != true) return;
    final amount = double.tryParse(amountCtrl.text.trim());
    final reason = reasonCtrl.text.trim();

    if (amount == null || amount <= 0 || reason.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Invalid input fields')));
      return;
    }

    try {
      final res = await _api.post('/booking/subtract-charge/$bookingId', {
        'amount': amount,
        'reason': reason,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(res['message']?.first ?? 'Extra charge subtracted successfully'), backgroundColor: MistralColors.green),
        );
        Navigator.pop(context);
        _refresh();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString()), backgroundColor: MistralColors.red));
      }
    }
  }

  Future<void> _applyWaiver(int bookingId, double maxWaiver) async {
    final amountCtrl = TextEditingController();
    final reasonCtrl = TextEditingController();

    final ok = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        backgroundColor: MistralColors.surface,
        title: const Text('Apply Waiver', style: TextStyle(color: MistralColors.ink)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Text('Max Waiver: ₹${maxWaiver.toStringAsFixed(2)}', style: const TextStyle(color: MistralColors.muted)),
            TextField(
              controller: amountCtrl,
              keyboardType: TextInputType.number,
              style: const TextStyle(color: MistralColors.ink),
              decoration: const InputDecoration(labelText: 'Waiver Amount', labelStyle: TextStyle(color: MistralColors.muted)),
            ),
            const SizedBox(height: 12),
            TextField(
              controller: reasonCtrl,
              style: const TextStyle(color: MistralColors.ink),
              decoration: const InputDecoration(labelText: 'Reason', labelStyle: TextStyle(color: MistralColors.muted)),
            ),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel', style: TextStyle(color: MistralColors.muted))),
          ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Apply')),
        ],
      ),
    );

    if (ok != true) return;
    final amount = double.tryParse(amountCtrl.text.trim());
    final reason = reasonCtrl.text.trim();

    if (amount == null || amount <= 0 || amount > maxWaiver) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Invalid waiver amount')));
      return;
    }

    try {
      final res = await _api.post('/booking/waiver/apply/$bookingId', {
        'waiver_amount': amount,
        'waiver_reason': reason,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(res['message']?.first ?? 'Waiver applied successfully'), backgroundColor: MistralColors.green),
        );
        Navigator.pop(context);
        _refresh();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString()), backgroundColor: MistralColors.red));
      }
    }
  }

  Future<void> _extendBooking(int bookingId, String currentCheckOut) async {
    String extType = 'daily';
    final hoursCtrl = TextEditingController();
    final monthsCtrl = TextEditingController();
    final dateCtrl = TextEditingController();
    final timeCtrl = TextEditingController();
    final notesCtrl = TextEditingController();

    final success = await showModalBottomSheet<bool>(
      context: context,
      isScrollControlled: true,
      backgroundColor: MistralColors.surface,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) {
        return StatefulBuilder(
          builder: (context, setModalState) {
            return Padding(
              padding: EdgeInsets.only(
                bottom: MediaQuery.of(context).viewInsets.bottom,
                top: 24,
                left: 24,
                right: 24,
              ),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('Extend Booking', style: TextStyle(color: MistralColors.ink, fontSize: 20, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 8),
                  Text('Current Checkout: $currentCheckOut', style: const TextStyle(color: MistralColors.muted, fontSize: 14)),
                  const SizedBox(height: 16),
                  
                  Row(
                    children: [
                      ChoiceChip(
                        label: const Text('Hourly'),
                        selected: extType == 'hourly',
                        selectedColor: MistralColors.steel950,
                        onSelected: (val) {
                          if (val) setModalState(() => extType = 'hourly');
                        },
                      ),
                      const SizedBox(width: 8),
                      ChoiceChip(
                        label: const Text('Daily'),
                        selected: extType == 'daily',
                        selectedColor: MistralColors.steel950,
                        onSelected: (val) {
                          if (val) setModalState(() => extType = 'daily');
                        },
                      ),
                      const SizedBox(width: 8),
                      ChoiceChip(
                        label: const Text('Monthly'),
                        selected: extType == 'monthly',
                        selectedColor: MistralColors.steel950,
                        onSelected: (val) {
                          if (val) setModalState(() => extType = 'monthly');
                        },
                      ),
                    ],
                  ),
                  const SizedBox(height: 16),

                  if (extType == 'hourly') ...[
                    TextField(
                      controller: hoursCtrl,
                      keyboardType: TextInputType.number,
                      style: const TextStyle(color: MistralColors.ink),
                      decoration: const InputDecoration(
                        labelText: 'Hours to Extend',
                        labelStyle: TextStyle(color: MistralColors.muted),
                      ),
                    ),
                    const SizedBox(height: 12),
                    TextField(
                      controller: dateCtrl,
                      readOnly: true,
                      style: const TextStyle(color: MistralColors.ink),
                      decoration: const InputDecoration(
                        labelText: 'New Checkout Date & Time',
                        labelStyle: TextStyle(color: MistralColors.muted),
                        suffixIcon: Icon(Icons.calendar_today, color: MistralColors.muted),
                      ),
                      onTap: () async {
                        final d = await showDatePicker(
                          context: context,
                          initialDate: DateTime.now(),
                          firstDate: DateTime.now(),
                          lastDate: DateTime.now().add(const Duration(days: 30)),
                        );
                        if (d == null) return;
                        final t = await showTimePicker(
                          context: context,
                          initialTime: TimeOfDay.now(),
                        );
                        if (t == null) return;
                        final mm = d.month.toString().padLeft(2, '0');
                        final dd = d.day.toString().padLeft(2, '0');
                        final hh = t.hour.toString().padLeft(2, '0');
                        final min = t.minute.toString().padLeft(2, '0');
                        setModalState(() {
                          dateCtrl.text = '${d.year}-$mm-$dd $hh:$min:00';
                        });
                      },
                    ),
                  ],

                  if (extType == 'monthly') ...[
                    TextField(
                      controller: monthsCtrl,
                      keyboardType: TextInputType.number,
                      style: const TextStyle(color: MistralColors.ink),
                      decoration: const InputDecoration(
                        labelText: 'Months to Extend',
                        labelStyle: TextStyle(color: MistralColors.muted),
                      ),
                    ),
                    const SizedBox(height: 12),
                    TextField(
                      controller: dateCtrl,
                      readOnly: true,
                      style: const TextStyle(color: MistralColors.ink),
                      decoration: const InputDecoration(
                        labelText: 'New Checkout Monthly Date',
                        labelStyle: TextStyle(color: MistralColors.muted),
                        suffixIcon: Icon(Icons.calendar_today, color: MistralColors.muted),
                      ),
                      onTap: () async {
                        final d = await showDatePicker(
                          context: context,
                          initialDate: DateTime.now(),
                          firstDate: DateTime.now(),
                          lastDate: DateTime.now().add(const Duration(days: 365)),
                        );
                        if (d == null) return;
                        final mm = d.month.toString().padLeft(2, '0');
                        final dd = d.day.toString().padLeft(2, '0');
                        setModalState(() {
                          dateCtrl.text = '${d.year}-$mm-$dd';
                        });
                      },
                    ),
                  ],

                  if (extType == 'daily') ...[
                    TextField(
                      controller: dateCtrl,
                      readOnly: true,
                      style: const TextStyle(color: MistralColors.ink),
                      decoration: const InputDecoration(
                        labelText: 'New Checkout Date',
                        labelStyle: TextStyle(color: MistralColors.muted),
                        suffixIcon: Icon(Icons.calendar_today, color: MistralColors.muted),
                      ),
                      onTap: () async {
                        final d = await showDatePicker(
                          context: context,
                          initialDate: DateTime.now(),
                          firstDate: DateTime.now(),
                          lastDate: DateTime.now().add(const Duration(days: 365)),
                        );
                        if (d == null) return;
                        final mm = d.month.toString().padLeft(2, '0');
                        final dd = d.day.toString().padLeft(2, '0');
                        setModalState(() {
                          dateCtrl.text = '${d.year}-$mm-$dd';
                        });
                      },
                    ),
                    const SizedBox(height: 12),
                    TextField(
                      controller: timeCtrl,
                      readOnly: true,
                      style: const TextStyle(color: MistralColors.ink),
                      decoration: const InputDecoration(
                        labelText: 'New Checkout Time (Optional)',
                        labelStyle: TextStyle(color: MistralColors.muted),
                        suffixIcon: Icon(Icons.access_time, color: MistralColors.muted),
                      ),
                      onTap: () async {
                        final t = await showTimePicker(
                          context: context,
                          initialTime: const TimeOfDay(hour: 12, minute: 0),
                        );
                        if (t == null) return;
                        final hh = t.hour.toString().padLeft(2, '0');
                        final min = t.minute.toString().padLeft(2, '0');
                        setModalState(() {
                          timeCtrl.text = '$hh:$min';
                        });
                      },
                    ),
                  ],

                  const SizedBox(height: 12),
                  TextField(
                    controller: notesCtrl,
                    style: const TextStyle(color: MistralColors.ink),
                    decoration: const InputDecoration(
                      labelText: 'Notes',
                      labelStyle: TextStyle(color: MistralColors.muted),
                    ),
                  ),
                  const SizedBox(height: 24),
                  
                  Row(
                    mainAxisAlignment: MainAxisAlignment.end,
                    children: [
                      TextButton(
                        onPressed: () => Navigator.pop(ctx, false),
                        child: const Text('Cancel', style: TextStyle(color: MistralColors.muted)),
                      ),
                      const SizedBox(width: 12),
                      ElevatedButton(
                        onPressed: () => Navigator.pop(ctx, true),
                        child: const Text('Extend'),
                      ),
                    ],
                  ),
                  const SizedBox(height: 24),
                ],
              ),
            );
          },
        );
      },
    );

    if (success != true) return;

    final Map<String, dynamic> payload = {
      'extension_type': extType,
      'notes': notesCtrl.text.trim(),
    };

    if (extType == 'hourly') {
      final hours = int.tryParse(hoursCtrl.text.trim());
      if (hours == null || hours < 1 || dateCtrl.text.isEmpty) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Invalid hours or checkout datetime')));
        return;
      }
      payload['extension_hours'] = hours;
      payload['new_check_out_datetime'] = dateCtrl.text;
    } else if (extType == 'monthly') {
      final months = int.tryParse(monthsCtrl.text.trim());
      if (months == null || months < 1 || dateCtrl.text.isEmpty) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Invalid months or checkout date')));
        return;
      }
      payload['extension_months'] = months;
      payload['new_check_out_monthly'] = dateCtrl.text;
    } else {
      if (dateCtrl.text.isEmpty) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Checkout date is required')));
        return;
      }
      payload['new_check_out'] = dateCtrl.text;
      if (timeCtrl.text.isNotEmpty) {
        payload['new_check_out_time'] = timeCtrl.text;
      }
    }

    try {
      final res = await _api.post('/booking/extend/$bookingId', payload);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(res['message']?.first ?? 'Booking extended successfully'), backgroundColor: MistralColors.green),
        );
        Navigator.pop(context);
        _refresh();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString()), backgroundColor: MistralColors.red));
      }
    }
  }

  void _cancelBookingMenu(int bookingId, dynamic bookingData) {
    showModalBottomSheet(
      context: context,
      backgroundColor: MistralColors.surface,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) {
        return SafeArea(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Padding(
                padding: EdgeInsets.symmetric(vertical: 16.0),
                child: Text('Cancel Booking Options', style: TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold)),
              ),
              const Divider(color: MistralColors.line),
              ListTile(
                leading: const Icon(Icons.cancel, color: MistralColors.red),
                title: const Text('Cancel Full Booking', style: TextStyle(color: MistralColors.muted)),
                onTap: () async {
                  Navigator.pop(ctx);
                  final ok = await showDialog<bool>(
                    context: context,
                    builder: (c) => AlertDialog(
                      backgroundColor: MistralColors.surface,
                      title: const Text('Cancel Full Booking', style: TextStyle(color: MistralColors.ink)),
                      content: const Text('Are you sure you want to cancel the entire booking?', style: TextStyle(color: MistralColors.muted)),
                      actions: [
                        TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('No', style: TextStyle(color: MistralColors.muted))),
                        ElevatedButton(
                          style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red),
                          onPressed: () => Navigator.pop(c, true),
                          child: const Text('Yes, Cancel Full'),
                        ),
                      ],
                    ),
                  );
                  if (ok == true) {
                    _cancelFullBooking(bookingId);
                  }
                },
              ),
              ListTile(
                leading: const Icon(Icons.date_range, color: MistralColors.orange),
                title: const Text('Cancel by Specific Date', style: TextStyle(color: MistralColors.muted)),
                onTap: () async {
                  Navigator.pop(ctx);
                  final d = await showDatePicker(
                    context: context,
                    initialDate: DateTime.now(),
                    firstDate: DateTime.now().subtract(const Duration(days: 30)),
                    lastDate: DateTime.now().add(const Duration(days: 365)),
                  );
                  if (d == null) return;
                  final mm = d.month.toString().padLeft(2, '0');
                  final dd = d.day.toString().padLeft(2, '0');
                  final formattedDate = '${d.year}-$mm-$dd';
                  _cancelBookingByDate(bookingId, formattedDate);
                },
              ),
              ListTile(
                leading: const Icon(Icons.meeting_room, color: Colors.cyanAccent),
                title: const Text('Cancel Single Booked Room', style: TextStyle(color: MistralColors.muted)),
                onTap: () {
                  Navigator.pop(ctx);
                  _cancelSingleRoomMenu(bookingId, bookingData);
                },
              ),
            ],
          ),
        );
      },
    );
  }

  Future<void> _cancelFullBooking(int bookingId) async {
    try {
      final res = await _api.post('/booking/cancel-full/$bookingId', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(res['message']?.first ?? 'Booking canceled successfully'), backgroundColor: MistralColors.green),
        );
        Navigator.pop(context);
        _refresh();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString()), backgroundColor: MistralColors.red));
      }
    }
  }

  Future<void> _cancelBookingByDate(int bookingId, String date) async {
    try {
      final res = await _api.post('/booking/cancel-booking/$bookingId', {'booked_for': date});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(res['message']?.first ?? 'Booking canceled for date $date successfully'), backgroundColor: MistralColors.green),
        );
        Navigator.pop(context);
        _refresh();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString()), backgroundColor: MistralColors.red));
      }
    }
  }

  void _cancelSingleRoomMenu(int bookingId, dynamic bookingData) {
    final bookedRooms = bookingData['booked_rooms'] ?? bookingData['bookedRooms'] ?? [];
    if (bookedRooms.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('No rooms found for this booking')));
      return;
    }

    showModalBottomSheet(
      context: context,
      backgroundColor: MistralColors.surface,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) {
        return SafeArea(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Padding(
                padding: EdgeInsets.symmetric(vertical: 16.0),
                child: Text('Select Room to Cancel', style: TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold)),
              ),
              const Divider(color: MistralColors.line),
              Expanded(
                child: ListView.builder(
                  itemCount: bookedRooms.length,
                  itemBuilder: (context, idx) {
                    final br = bookedRooms[idx];
                    final brId = br['id'];
                    final roomNum = br['room']?['room_number'] ?? br['room_number'] ?? '-';
                    final roomType = br['room_type']?['name'] ?? br['roomType']?['name'] ?? '-';
                    final date = br['booked_for'] ?? '';
                    final isActive = br['status'] == 1;

                    return ListTile(
                      leading: Icon(Icons.meeting_room, color: isActive ? MistralColors.green : MistralColors.red),
                      title: Text('Room $roomNum ($roomType)', style: const TextStyle(color: MistralColors.ink)),
                      subtitle: Text('Booked For: $date', style: const TextStyle(color: MistralColors.muted)),
                      trailing: isActive
                          ? ElevatedButton(
                              style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red),
                              onPressed: () async {
                                Navigator.pop(ctx);
                                final ok = await showDialog<bool>(
                                  context: context,
                                  builder: (c) => AlertDialog(
                                    backgroundColor: MistralColors.surface,
                                    title: const Text('Cancel Room', style: TextStyle(color: MistralColors.ink)),
                                    content: Text('Are you sure you want to cancel Room $roomNum booked for $date?', style: const TextStyle(color: MistralColors.muted)),
                                    actions: [
                                      TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('No', style: TextStyle(color: MistralColors.muted))),
                                      ElevatedButton(
                                        style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red),
                                        onPressed: () => Navigator.pop(c, true),
                                        child: const Text('Yes, Cancel'),
                                      ),
                                    ],
                                  ),
                                );
                                if (ok == true) {
                                  _cancelSingleRoom(brId);
                                }
                              },
                              child: const Text('Cancel'),
                            )
                          : const Text('Canceled', style: TextStyle(color: MistralColors.muted)),
                    );
                  },
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  Future<void> _cancelSingleRoom(int bookedRoomId) async {
    try {
      final res = await _api.post('/booking/booked-room/cancel/$bookedRoomId', {'id': bookedRoomId});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(res['message']?.first ?? 'Room canceled successfully'), backgroundColor: MistralColors.green),
        );
        Navigator.pop(context);
        _refresh();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString()), backgroundColor: MistralColors.red));
      }
    }
  }

  Future<void> _mergeBookings(int bookingId, String bookingNumber) async {
    final listCtrl = TextEditingController();
    final ok = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        backgroundColor: MistralColors.surface,
        title: const Text('Merge Bookings', style: TextStyle(color: MistralColors.ink)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('Merge with Booking: $bookingNumber', style: const TextStyle(color: MistralColors.muted)),
            const SizedBox(height: 12),
            TextField(
              controller: listCtrl,
              style: const TextStyle(color: MistralColors.ink),
              decoration: const InputDecoration(
                hintText: 'Enter booking numbers (comma separated)',
                hintStyle: TextStyle(color: MistralColors.line),
              ),
            ),
          ],
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel', style: TextStyle(color: MistralColors.muted))),
          ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Merge')),
        ],
      ),
    );

    if (ok != true) return;
    final numsStr = listCtrl.text.trim();
    if (numsStr.isEmpty) return;

    final nums = numsStr.split(',').map((e) => e.trim()).where((e) => e.isNotEmpty).toList();

    try {
      final res = await _api.post('/booking/booking-merge/$bookingId', {
        'booking_numbers': nums,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(res['message']?.first ?? 'Bookings merged successfully'), backgroundColor: MistralColors.green),
        );
        Navigator.pop(context);
        _refresh();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString()), backgroundColor: MistralColors.red));
      }
    }
  }

  Future<void> _manageLateCheckout(int bookingId) async {
    setState(() => _isLoading = true);
    try {
      final data = await _api.get('/booking/check-grace-period/$bookingId');
      setState(() => _isLoading = false);

      final isWithinGrace = data['is_within_grace'] == true;
      final gracePeriod = data['grace_period_minutes'] ?? 0;
      final lateMinutes = data['late_checkout_minutes'] ?? 0;
      final charge = double.tryParse(data['late_checkout_charge']?.toString() ?? '0') ?? 0;

      if (mounted) {
        showDialog(
          context: context,
          builder: (c) => AlertDialog(
            backgroundColor: MistralColors.surface,
            title: const Text('Late Checkout / Grace Period', style: TextStyle(color: MistralColors.ink)),
            content: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Within Grace Period: ${isWithinGrace ? "Yes" : "No"}', style: const TextStyle(color: MistralColors.muted)),
                Text('Grace Period Limit: $gracePeriod minutes', style: const TextStyle(color: MistralColors.muted)),
                Text('Exceeded Checkout: $lateMinutes minutes', style: const TextStyle(color: MistralColors.muted)),
                Text('Applicable Late Charge: ₹${charge.toStringAsFixed(2)}', style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold)),
              ],
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(c), child: const Text('Close', style: TextStyle(color: MistralColors.muted))),
              if (!isWithinGrace && charge > 0)
                ElevatedButton(
                  onPressed: () async {
                    Navigator.pop(c);
                    _processLateCheckout(bookingId);
                  },
                  child: const Text('Apply Late Charge'),
                ),
            ],
          ),
        );
      }
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e'), backgroundColor: MistralColors.red));
      }
    }
  }

  Future<void> _processLateCheckout(int bookingId) async {
    try {
      final res = await _api.post('/booking/process-late-checkout/$bookingId', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(res['message']?.first ?? 'Late checkout charge applied successfully'), backgroundColor: MistralColors.green),
        );
        Navigator.pop(context);
        _refresh();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString()), backgroundColor: MistralColors.red));
      }
    }
  }

  Future<void> _updateLoyaltyNotes(int bookingId, String? currentNotes) async {
    final notesCtrl = TextEditingController(text: currentNotes);
    final ok = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        backgroundColor: MistralColors.surface,
        title: const Text('Loyalty Notes', style: TextStyle(color: MistralColors.ink)),
        content: TextField(
          controller: notesCtrl,
          maxLines: 4,
          style: const TextStyle(color: MistralColors.ink),
          decoration: const InputDecoration(
            hintText: 'Enter loyalty notes for guest...',
            hintStyle: TextStyle(color: MistralColors.line),
          ),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel', style: TextStyle(color: MistralColors.muted))),
          ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Save')),
        ],
      ),
    );

    if (ok != true) return;

    try {
      final res = await _api.post('/booking/loyalty-note/$bookingId', {
        'loyalty_notes': notesCtrl.text.trim(),
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(res['message']?.first ?? 'Loyalty notes updated'), backgroundColor: MistralColors.green),
        );
        Navigator.pop(context);
        _refresh();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString()), backgroundColor: MistralColors.red));
      }
    }
  }

  Future<void> _viewPremiumServices(int bookingId) async {
    setState(() => _isLoading = true);
    try {
      final data = await _api.get('/booking/premium-service/details/$bookingId');
      setState(() => _isLoading = false);

      final services = data['services']?['data'] as List? ?? [];

      if (mounted) {
        showModalBottomSheet(
          context: context,
          backgroundColor: MistralColors.surface,
          shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
          builder: (ctx) {
            return SafeArea(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  const Padding(
                    padding: EdgeInsets.symmetric(vertical: 16.0),
                    child: Text('Premium Services Used', style: TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold)),
                  ),
                  const Divider(color: MistralColors.line),
                  Expanded(
                    child: services.isEmpty
                        ? const Center(child: Text('No premium services logged for this booking', style: TextStyle(color: MistralColors.muted)))
                        : ListView.builder(
                            itemCount: services.length,
                            itemBuilder: (context, idx) {
                              final item = services[idx];
                              final sName = item['extra_service']?['name'] ?? '-';
                              final total = item['total_amount'] ?? '0';
                              final qty = item['qty'] ?? '0';
                              final date = item['created_at']?.toString() ?? '';

                              return ListTile(
                                leading: const Icon(Icons.room_service_outlined, color: MistralColors.steel950),
                                title: Text(sName, style: const TextStyle(color: MistralColors.ink)),
                                subtitle: Text('Qty: $qty | Total: ₹$total', style: const TextStyle(color: MistralColors.muted)),
                                trailing: Text(
                                  date.length > 10 ? date.substring(0, 10) : date,
                                  style: const TextStyle(color: MistralColors.muted, fontSize: 12),
                                ),
                              );
                            },
                          ),
                  ),
                ],
              ),
            );
          },
        );
      }
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e'), backgroundColor: MistralColors.red));
      }
    }
  }

  Future<void> _downloadInvoice(int bookingId, String bookingNumber) async {
    final url = '${ApiClient.baseDomain}/booking/booking-invoice/$bookingId';
    try {
      final uri = Uri.parse(url);
      if (await canLaunchUrl(uri)) {
        await launchUrl(uri, mode: LaunchMode.externalApplication);
      } else {
        await Clipboard.setData(ClipboardData(text: url));
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('Invoice link copied: $url'),
              action: SnackBarAction(
                label: 'Retry',
                textColor: MistralColors.steel950,
                onPressed: () => _downloadInvoice(bookingId, bookingNumber),
              ),
            ),
          );
        }
      }
    } catch (_) {
      await Clipboard.setData(ClipboardData(text: url));
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Invoice link copied to clipboard')),
        );
      }
    }
  }
}
