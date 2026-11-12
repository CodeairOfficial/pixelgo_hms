import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class RefundableBookingsScreen extends StatefulWidget {
  const RefundableBookingsScreen({super.key});

  @override
  State<RefundableBookingsScreen> createState() => _RefundableBookingsScreenState();
}

class _RefundableBookingsScreenState extends State<RefundableBookingsScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _items = [];
  int _page = 1;
  bool _hasMore = true;
  bool _paging = false;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final data = await _api.get('/booking/refundable?page=$_page');
      final list = data['bookings'] ?? {};
      final rows = list['data'] ?? [];
      final currentPage = int.tryParse(list['current_page']?.toString() ?? '') ?? _page;
      final lastPage = int.tryParse(list['last_page']?.toString() ?? '') ?? currentPage;
      if (mounted) {
        setState(() {
          if (_page == 1) {
            _items = rows;
          } else {
            _items = [..._items, ...rows];
          }
          _hasMore = currentPage < lastPage;
          _loading = false;
          _paging = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }

  Future<void> _refresh() async {
    setState(() {
      _loading = true;
      _page = 1;
      _hasMore = true;
    });
    await _fetch();
  }

  Future<void> _loadMore() async {
    if (_paging || !_hasMore) return;
    setState(() {
      _paging = true;
      _page += 1;
    });
    await _fetch();
  }

  Future<void> _openDetails(dynamic booking) async {
    final id = booking['id'];
    if (id == null) return;
    Map<String, dynamic>? details;
    try {
      final data = await _api.get('/booking/bill-payment/$id');
      details = Map<String, dynamic>.from(data as Map);
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      return;
    }

    final bookingData = details['booking'] ?? {};
    final total = double.tryParse(bookingData['total_amount']?.toString() ?? '0') ?? 0;
    final paid = double.tryParse(bookingData['paid_amount']?.toString() ?? '0') ?? 0;
    final due = total - paid;

    if (!mounted) return;
    showDialog(
      context: context,
      builder: (c) => AlertDialog(
        title: Text('Booking ${bookingData['booking_number'] ?? ''}'),
        content: Text('Total: $total\nPaid: $paid\nDue: $due'),
        actions: [TextButton(onPressed: () => Navigator.pop(c), child: const Text('Close'))],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Refundable Bookings')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _refresh,
              child: _items.isEmpty
                  ? ListView(children: const [SizedBox(height: 200), Center(child: Text('No refundable bookings'))])
                  : ListView.separated(
                      itemCount: _items.length + (_hasMore ? 1 : 0),
                      separatorBuilder: (_, __) => const Divider(height: 1),
                      itemBuilder: (context, index) {
                        if (index >= _items.length) {
                          return Padding(
                            padding: const EdgeInsets.all(16),
                            child: Center(
                              child: _paging
                                  ? const CircularProgressIndicator()
                                  : OutlinedButton(onPressed: _loadMore, child: const Text('Load more')),
                            ),
                          );
                        }
                        final b = _items[index];
                        final guestName = b['guest'] != null
                            ? '${b['guest']['name']}'
                            : (b['user'] != null ? '${b['user']['firstname']} ${b['user']['lastname']}' : 'Walk-in');
                        return ListTile(
                          leading: const Icon(Icons.currency_exchange),
                          title: Text(b['booking_number']?.toString() ?? ''),
                          subtitle: Text('$guestName • ${b['check_in'] ?? ''} → ${b['check_out'] ?? ''}'),
                          trailing: Text('₹${b['total_amount'] ?? ''}'),
                          onTap: () => _openDetails(b),
                        );
                      },
                    ),
            ),
    );
  }
}
