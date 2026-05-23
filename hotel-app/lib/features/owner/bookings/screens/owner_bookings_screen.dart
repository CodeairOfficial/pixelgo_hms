import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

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
    if (status == 1) return Colors.green;
    if (status == 3) return Colors.red;
    if (status == 9) return Colors.grey;
    return Colors.orange;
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
            await _api.post('/booking/bill-payment/$bookingId', {'amount': amount});
            if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Payment saved')));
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
            await _api.post('/booking/booking-checkout/$bookingId', {});
            if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Checked out successfully')));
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
                  Text('Booking ${bookingData['booking_number'] ?? booking['booking_number']}', style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                  IconButton(icon: const Icon(Icons.close), onPressed: () => Navigator.pop(context)),
                ],
              ),
              const Divider(),
              Expanded(
                child: ListView(
                  children: [
                    _buildDetailRow('Guest Name', bookingData['guest']?['name'] ?? (bookingData['user']?['firstname'] ?? 'Walk-in')),
                    _buildDetailRow('Check In', bookingData['check_in']?.toString() ?? ''),
                    _buildDetailRow('Check Out', bookingData['check_out']?.toString() ?? ''),
                    _buildDetailRow('Total Amount', '\$${bookingData['total_amount']}'),
                    _buildDetailRow('Paid Amount', '\$${bookingData['paid_amount'] ?? 0}'),
                    _buildDetailRow(
                      'Due Amount',
                      '\$${due.toStringAsFixed(2)}',
                    ),
                    const SizedBox(height: 16),
                    const Text('Rooms', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 8),
                    ...(bookedRooms as List? ?? []).map((br) {
                      return ListTile(
                        leading: const Icon(Icons.hotel),
                        title: Text('Room ${br['room']?['room_number'] ?? br['room_number'] ?? '-'}'),
                        subtitle: Text('${br['room_type']?['name'] ?? br['roomType']?['name'] ?? '-'} | Fare: \$${br['fare'] ?? br['daily_price'] ?? 0}'),
                      );
                    }),
                    const SizedBox(height: 16),
                    if ((receivedPayments as List).isNotEmpty || (returnedPayments as List).isNotEmpty) ...[
                      const Text('Payments', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                      const SizedBox(height: 8),
                      ...(receivedPayments as List).map((p) => ListTile(
                            leading: const Icon(Icons.add_circle, color: Colors.green),
                            title: Text('Received: ${p['amount'] ?? ''}'),
                            subtitle: Text(p['created_at']?.toString() ?? ''),
                          )),
                      ...(returnedPayments as List).map((p) => ListTile(
                            leading: const Icon(Icons.remove_circle, color: Colors.red),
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
                        style: ElevatedButton.styleFrom(backgroundColor: Colors.blue, foregroundColor: Colors.white),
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
          Text(label, style: const TextStyle(color: Colors.grey, fontSize: 16)),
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
                          Text(b['booking_number'] ?? '#---', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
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
                          )
                        ],
                      ),
                      const Divider(),
                      ListTile(
                        contentPadding: EdgeInsets.zero,
                        leading: const CircleAvatar(child: Icon(Icons.person)),
                        title: Text(guestName),
                        subtitle: Text('${b['check_in']} to ${b['check_out']}'),
                        trailing: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          crossAxisAlignment: CrossAxisAlignment.end,
                          children: [
                            Text('\$${b['total_amount']}', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                            Text('Paid: \$${b['paid_amount'] ?? 0}', style: const TextStyle(color: Colors.grey, fontSize: 12)),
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
}
