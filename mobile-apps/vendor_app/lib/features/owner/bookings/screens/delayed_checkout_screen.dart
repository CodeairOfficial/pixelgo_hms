import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';

class DelayedCheckoutScreen extends StatefulWidget {
  const DelayedCheckoutScreen({super.key});

  @override
  State<DelayedCheckoutScreen> createState() => _DelayedCheckoutScreenState();
}

class _DelayedCheckoutScreenState extends State<DelayedCheckoutScreen> {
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
      final data = await _api.get('/booking/checkout/delayed?page=$_page');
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

  Future<void> _checkGrace(int id) async {
    try {
      final data = await _api.get('/booking/check-grace-period/$id');
      final within = data['is_within_grace'] == true;
      final grace = data['grace_period_minutes']?.toString() ?? '';
      final late = data['late_checkout_minutes']?.toString() ?? '';
      final charge = data['late_checkout_charge']?.toString() ?? '';
      if (!mounted) return;
      showDialog(
        context: context,
        builder: (c) => AlertDialog(
          title: const Text('Grace Period'),
          content: Text('Within grace: $within\nGrace minutes: $grace\nLate minutes: $late\nLate charge: $charge'),
          actions: [TextButton(onPressed: () => Navigator.pop(c), child: const Text('Close'))],
        ),
      );
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _processLate(int id) async {
    try {
      await _api.post('/booking/process-late-checkout/$id', {});
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Late checkout processed')));
      await _refresh();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Delayed Checkouts')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _refresh,
              child: _items.isEmpty
                  ? ListView(children: const [SizedBox(height: 200), Center(child: Text('No delayed checkouts'))])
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
                        final guestName = b['guest']?['name'] ??
                            (b['user'] != null ? '${b['user']['firstname']} ${b['user']['lastname']}' : 'Walk-in');
                        return ListTile(
                          leading: const Icon(Icons.timer),
                          title: Text(b['booking_number']?.toString() ?? ''),
                          subtitle: Text('$guestName • Checkout: ${b['check_out'] ?? ''}'),
                          trailing: Text('₹${b['total_amount'] ?? ''}'),
                          onTap: () async {
                            final id = b['id'];
                            if (id == null) return;
                            final action = await showModalBottomSheet<String>(
                              context: context,
                              builder: (c) => SafeArea(
                                child: Wrap(
                                  children: [
                                    ListTile(
                                      leading: const Icon(Icons.schedule),
                                      title: const Text('Check grace period'),
                                      onTap: () => Navigator.pop(c, 'grace'),
                                    ),
                                    ListTile(
                                      leading: const Icon(Icons.receipt_long),
                                      title: const Text('Process late checkout'),
                                      onTap: () => Navigator.pop(c, 'process'),
                                    ),
                                  ],
                                ),
                              ),
                            );
                            if (action == 'grace') {
                              await _checkGrace(id);
                            } else if (action == 'process') {
                              await _processLate(id);
                            }
                          },
                        );
                      },
                    ),
            ),
    );
  }
}
