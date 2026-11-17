import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/config/app_config.dart';
import 'package:url_launcher/url_launcher.dart';

class RestaurantOrdersScreen extends StatefulWidget {
  final bool isLive;
  const RestaurantOrdersScreen({super.key, this.isLive = false});

  @override
  State<RestaurantOrdersScreen> createState() => _RestaurantOrdersScreenState();
}

class _RestaurantOrdersScreenState extends State<RestaurantOrdersScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _loadError;
  List<Map<String, dynamic>> _orders = [];
  int _page = 1;
  // Sprint 5.2 — channel filter. Null = "all"; backend matches by
  // restaurant_orders.source_channel when present.
  String? _channelFilter;
  static const _channels = ['direct', 'zomato', 'swiggy', 'dotpe', 'dunzo', 'shadowfax'];
  bool _hasMore = true;
  bool _paging = false;

  @override
  void initState() {
    super.initState();
    _fetchOrders();
  }

  /// Normalize an unknown payload into a list of order maps.
  /// Accepts: List, paginator-shaped Map (`{data: [...]}`), or
  /// numerically-indexed Map (`{"0": {...}, "1": {...}}`).
  List<Map<String, dynamic>> _asOrderList(dynamic raw) {
    if (raw == null) return <Map<String, dynamic>>[];
    if (raw is List) {
      return raw.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList();
    }
    if (raw is Map) {
      // Laravel paginator shape — `data` holds the actual rows.
      final data = raw['data'];
      if (data is List) {
        return data.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList();
      }
      // PHP associative arrays with non-sequential int keys may serialize as
      // objects keyed by stringified ints — flatten the values.
      return raw.values.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList();
    }
    return <Map<String, dynamic>>[];
  }

  Future<void> _fetchOrders() async {
    try {
      final channelParam = _channelFilter != null ? '&source_channel=$_channelFilter' : '';
      final endpoint = widget.isLive
          ? '/restaurant/order/live/data'
          : '/restaurant/order?page=$_page$channelParam';
      final response = await _api.get(endpoint);

      List<Map<String, dynamic>> rows = <Map<String, dynamic>>[];
      int currentPage = _page;
      int lastPage = _page;

      if (widget.isLive) {
        if (response is Map) {
          rows = _asOrderList(response['orders']);
        } else if (response is List) {
          rows = _asOrderList(response);
        }
      } else {
        dynamic ordersField;
        if (response is Map) {
          ordersField = response['orders'];
        } else if (response is List) {
          ordersField = response;
        }
        rows = _asOrderList(ordersField);
        if (ordersField is Map) {
          currentPage = int.tryParse(ordersField['current_page']?.toString() ?? '') ?? _page;
          lastPage = int.tryParse(ordersField['last_page']?.toString() ?? '') ?? currentPage;
        }
      }

      if (!mounted) return;
      setState(() {
        if (widget.isLive) {
          _orders = rows;
        } else {
          if (_page == 1) {
            _orders = rows;
          } else {
            _orders = [..._orders, ...rows];
          }
          _hasMore = currentPage < lastPage;
          _paging = false;
        }
        _isLoading = false;
        _loadError = null;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _isLoading = false;
        _paging = false;
        _loadError = e.toString();
      });
    }
  }

  Future<void> _refresh() async {
    if (widget.isLive) {
      setState(() => _isLoading = true);
      await _fetchOrders();
      return;
    }
    setState(() {
      _isLoading = true;
      _page = 1;
      _hasMore = true;
    });
    await _fetchOrders();
  }

  Future<void> _loadMore() async {
    if (widget.isLive || _paging || !_hasMore) return;
    setState(() {
      _paging = true;
      _page += 1;
    });
    await _fetchOrders();
  }

  Color _getStatusColor(String? status) {
    switch (status?.toLowerCase()) {
      case 'open': return MistralColors.blue;
      case 'in_kitchen': return MistralColors.orange;
      case 'served': return MistralColors.blue;
      case 'billed': return MistralColors.green;
      case 'paid': return MistralColors.green;
      case 'cancelled': return MistralColors.red;
      default: return MistralColors.muted;
    }
  }

  Future<void> _showOrderDetails(Map<String, dynamic> order) async {
    final orderId = order['id'];
    if (orderId == null) return;

    Map<String, dynamic>? billData;
    try {
      final res = await _api.get('/restaurant/order/bill/$orderId');
      if (res is Map) {
        billData = Map<String, dynamic>.from(res);
      }
    } catch (_) {}

    final orderRaw = billData?['order'];
    final o = (orderRaw is Map) ? Map<String, dynamic>.from(orderRaw) : order;
    final itemsRaw = o['items'];
    final items = (itemsRaw is List)
        ? itemsRaw.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList()
        : <Map<String, dynamic>>[];
    final grandTotal = double.tryParse(o['grand_total']?.toString() ?? o['total_amount']?.toString() ?? '0') ?? 0;
    final paidAmount = double.tryParse(o['paid_amount']?.toString() ?? '0') ?? 0;
    final due = (grandTotal - paidAmount) > 0 ? (grandTotal - paidAmount) : 0;
    final canRoomCharge = o['booking_id'] != null;

    Future<void> updateStatus(String status, {String? reason}) async {
      try {
        await _api.post('/restaurant/order/status/$orderId', {'status': status, if (reason != null) 'reason': reason});
        if (!mounted) return;
        Navigator.pop(context);
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Status updated')));
        setState(() => _isLoading = true);
        await _fetchOrders();
      } catch (e) {
        if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }

    Future<void> addPayment() async {
      final amountCtrl = TextEditingController(text: due.toStringAsFixed(2));
      String method = canRoomCharge ? 'room' : 'cash';
      final referenceCtrl = TextEditingController();

      final ok = await showDialog<bool>(
        context: context,
        builder: (c) => StatefulBuilder(
          builder: (c, setModalState) => AlertDialog(
            title: const Text('Add Payment'),
            content: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                DropdownButtonFormField<String>(
                  value: method,
                  decoration: const InputDecoration(labelText: 'Method'),
                  items: [
                    const DropdownMenuItem(value: 'cash', child: Text('Cash')),
                    const DropdownMenuItem(value: 'upi', child: Text('UPI')),
                    const DropdownMenuItem(value: 'card', child: Text('Card')),
                    if (canRoomCharge) const DropdownMenuItem(value: 'room', child: Text('Room Charge')),
                  ],
                  onChanged: (v) => setModalState(() => method = v ?? method),
                ),
                TextField(
                  controller: amountCtrl,
                  keyboardType: TextInputType.number,
                  decoration: const InputDecoration(labelText: 'Amount'),
                ),
                TextField(
                  controller: referenceCtrl,
                  decoration: const InputDecoration(labelText: 'Reference (optional)'),
                ),
              ],
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
              ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Save')),
            ],
          ),
        ),
      );
      if (ok != true) return;

      final amount = double.tryParse(amountCtrl.text.trim());
      if (amount == null || amount <= 0) {
        if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Invalid amount')));
        return;
      }

      try {
        await _api.post('/restaurant/order/$orderId/payments', {
          'method': method,
          'amount': amount,
          'reference': referenceCtrl.text.trim().isEmpty ? null : referenceCtrl.text.trim(),
        });
        if (!mounted) return;
        Navigator.pop(context);
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Payment saved')));
        setState(() => _isLoading = true);
        await _fetchOrders();
      } catch (e) {
        if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }

    Future<void> printReceipt() async {
      if (canRoomCharge) {
        if (!mounted) return;
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('This order is part of Booking #${o['booking_id']}. Print the main booking invoice.')),
        );
        return;
      }
      final url = Uri.parse('${AppConfig.baseDomain}/vendor/print/kot/$orderId');
      try {
        await launchUrl(url, mode: LaunchMode.externalApplication);
      } catch (e) {
        if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Unable to open print: $e')));
      }
    }

    Future<void> markBilled() async {
      try {
        await _api.post('/restaurant/order/convert/$orderId', {});
        if (!mounted) return;
        Navigator.pop(context);
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Marked as billed')));
        setState(() => _isLoading = true);
        await _fetchOrders();
      } catch (e) {
        if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(12))),
      builder: (context) {
        return Container(
          padding: const EdgeInsets.all(24),
          height: MediaQuery.of(context).size.height * 0.75,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text('Order #$orderId', style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                  IconButton(icon: const Icon(Icons.close), onPressed: () => Navigator.pop(context)),
                ],
              ),
              const Divider(),
              ListTile(
                title: const Text('Status'),
                trailing: DropdownButton<String>(
                  value: (o['status']?.toString() ?? 'open'),
                  items: const [
                    DropdownMenuItem(value: 'open', child: Text('OPEN')),
                    DropdownMenuItem(value: 'in_kitchen', child: Text('IN_KITCHEN')),
                    DropdownMenuItem(value: 'served', child: Text('SERVED')),
                    DropdownMenuItem(value: 'billed', child: Text('BILLED')),
                    DropdownMenuItem(value: 'paid', child: Text('PAID')),
                    DropdownMenuItem(value: 'hold', child: Text('HOLD')),
                    DropdownMenuItem(value: 'void', child: Text('VOID')),
                  ],
                  onChanged: (v) async {
                    if (v == null) return;
                    if (v == 'void') {
                      final reasonCtrl = TextEditingController();
                      final ok = await showDialog<bool>(
                        context: context,
                        builder: (c) => AlertDialog(
                          title: const Text('Void Order'),
                          content: TextField(controller: reasonCtrl, decoration: const InputDecoration(labelText: 'Reason (optional)')),
                          actions: [
                            TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
                            ElevatedButton(onPressed: () => Navigator.pop(c, true), child: const Text('Void')),
                          ],
                        ),
                      );
                      if (ok == true) {
                        await updateStatus('void', reason: reasonCtrl.text.trim().isEmpty ? null : reasonCtrl.text.trim());
                      }
                      return;
                    }
                    await updateStatus(v);
                  },
                ),
              ),
              ListTile(
                title: const Text('Guest'),
                trailing: Text(
                  (o['guest'] ?? o['guest_name_snapshot'] ?? 'Walk-in').toString(),
                  style: const TextStyle(fontWeight: FontWeight.bold),
                ),
              ),
              ListTile(
                title: const Text('Table'),
                trailing: Text(
                  _tableLabel(o),
                  style: const TextStyle(fontWeight: FontWeight.bold),
                ),
              ),
              ListTile(
                title: const Text('Total'),
                trailing: Text('₹${grandTotal.toStringAsFixed(2)}', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 18)),
              ),
              if (paidAmount > 0 || due > 0)
                ListTile(
                  title: const Text('Paid / Due'),
                  trailing: Text('₹${paidAmount.toStringAsFixed(2)} / ₹${due.toStringAsFixed(2)}', style: const TextStyle(fontWeight: FontWeight.bold)),
                ),
              const SizedBox(height: 8),
              if (items.isNotEmpty)
                Expanded(
                  child: ListView.builder(
                    itemCount: items.length,
                    itemBuilder: (context, i) {
                      final line = items[i];
                      final item = line['item'];
                      final variant = line['variant'];
                      final name = (item is Map ? item['name']?.toString() : null) ?? '';
                      final variantName = (variant is Map ? variant['name']?.toString() : null);
                      final qty = line['qty']?.toString() ?? '1';
                      final total = line['total']?.toString() ?? '0';
                      return ListTile(
                        dense: true,
                        title: Text(variantName != null ? '$name - $variantName' : name),
                        subtitle: Text('Qty: $qty'),
                        trailing: Text('₹$total'),
                      );
                    },
                  ),
                )
              else
                const Spacer(),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                children: [
                  if (o['status'] != 'paid')
                    ElevatedButton.icon(
                      icon: const Icon(Icons.payment),
                      label: const Text('Add Payment'),
                      style: ElevatedButton.styleFrom(backgroundColor: MistralColors.green, foregroundColor: Colors.white),
                      onPressed: due > 0 ? addPayment : null,
                    ),
                  if (o['status'] != 'billed' && o['status'] != 'paid')
                    ElevatedButton.icon(
                      icon: const Icon(Icons.receipt),
                      label: const Text('Mark Billed'),
                      onPressed: markBilled,
                    ),
                  ElevatedButton.icon(
                    icon: const Icon(Icons.print),
                    label: Text(canRoomCharge ? 'Bound to Booking' : 'Print Receipt'),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: canRoomCharge ? MistralColors.muted : MistralColors.steel950,
                      foregroundColor: Colors.white,
                    ),
                    onPressed: printReceipt,
                  ),
                ],
              )
            ],
          ),
        );
      },
    );
  }

  String _tableLabel(Map<String, dynamic> order) {
    final t = order['table'];
    if (t is Map) return t['name']?.toString() ?? 'N/A';
    if (t != null && t.toString().isNotEmpty) return t.toString();
    return order['table_name']?.toString() ?? 'N/A';
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        title: Text(widget.isLive ? 'Live Orders' : 'Orders'),
        actions: [IconButton(onPressed: _refresh, icon: const Icon(Icons.refresh))],
      ),
      body: Column(
        children: [
          // Sprint 5.2 — channel filter chips. Tapping refetches with
          // ?source_channel filter; tapping "All" clears the filter.
          if (!widget.isLive)
            Padding(
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
              child: SingleChildScrollView(
                scrollDirection: Axis.horizontal,
                child: Row(
                  children: [
                    Padding(
                      padding: const EdgeInsets.only(right: 6),
                      child: ChoiceChip(
                        label: const Text('All'),
                        selected: _channelFilter == null,
                        onSelected: (_) {
                          setState(() => _channelFilter = null);
                          _refresh();
                        },
                      ),
                    ),
                    for (final ch in _channels)
                      Padding(
                        padding: const EdgeInsets.only(right: 6),
                        child: ChoiceChip(
                          label: Text(ch.toUpperCase()),
                          selected: _channelFilter == ch,
                          onSelected: (_) {
                            setState(() => _channelFilter = ch);
                            _refresh();
                          },
                        ),
                      ),
                  ],
                ),
              ),
            ),
          Expanded(
            child: _loadError != null
                ? _buildErrorView()
                : _orders.isEmpty
                    ? _buildEmptyView()
                    : RefreshIndicator(
                        onRefresh: _refresh,
                        child: ListView.separated(
                          itemCount: _orders.length + (!widget.isLive && _hasMore ? 1 : 0),
                    separatorBuilder: (_, __) => Divider(height: 1, color: MistralColors.line),
                    itemBuilder: (context, index) {
                      if (!widget.isLive && index >= _orders.length) {
                        return Padding(
                          padding: const EdgeInsets.all(16),
                          child: Center(
                            child: _paging
                                ? const CircularProgressIndicator()
                                : OutlinedButton(onPressed: _loadMore, child: const Text('Load more')),
                          ),
                        );
                      }

                      final order = _orders[index];
                      final status = order['status']?.toString() ?? '';
                      final guest = (order['guest'] ?? order['guest_name_snapshot'] ?? 'Walk-in').toString();
                      final table = _tableLabel(order);
                      final total = order['grand_total'] ?? order['total_amount'] ?? 0;

                      // Sprint 5.2 — surface the channel + commission in
                      // each row so vendors notice aggregator deductions.
                      final channel = order['source_channel']?.toString() ?? 'direct';
                      final commission = order['channel_commission'];
                      final isAggregator = channel != 'direct' && channel.isNotEmpty;
                      return ListTile(
                        leading: CircleAvatar(
                          backgroundColor: _getStatusColor(status).withOpacity(0.2),
                          child: Text('${order['id'] ?? ''}', style: const TextStyle(color: MistralColors.ink)),
                        ),
                        title: Row(children: [
                          Expanded(
                            child: Text('Table: $table • $guest',
                                style: const TextStyle(color: MistralColors.ink),
                                overflow: TextOverflow.ellipsis),
                          ),
                          if (isAggregator) ...[
                            const SizedBox(width: 6),
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                              decoration: BoxDecoration(
                                color: MistralColors.orange.withValues(alpha: 0.18),
                                borderRadius: BorderRadius.circular(8),
                              ),
                              child: Text(
                                channel.toUpperCase(),
                                style: const TextStyle(
                                    color: MistralColors.orange,
                                    fontSize: 10,
                                    fontWeight: FontWeight.bold),
                              ),
                            ),
                          ],
                        ]),
                        subtitle: Text(
                          'Status: $status'
                          '${isAggregator && commission != null ? '  •  Commission ₹$commission' : ''}',
                          style: const TextStyle(color: MistralColors.muted),
                        ),
                        trailing: Text('₹$total', style: const TextStyle(color: MistralColors.ink)),
                        onTap: () => _showOrderDetails(order),
                      );
                    },
                  ),
                ),
          ),
        ],
      ),
    );
  }

  Widget _buildErrorView() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
            const SizedBox(height: 12),
            const Text(
              'Could not load orders',
              style: TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            Text(
              _loadError ?? '',
              textAlign: TextAlign.center,
              style: const TextStyle(color: MistralColors.muted, fontSize: 12),
            ),
            const SizedBox(height: 16),
            ElevatedButton.icon(
              onPressed: _refresh,
              icon: const Icon(Icons.refresh),
              label: const Text('Retry'),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildEmptyView() {
    return RefreshIndicator(
      onRefresh: _refresh,
      child: ListView(
        children: [
          SizedBox(height: MediaQuery.of(context).size.height * 0.25),
          Center(
            child: Padding(
              padding: const EdgeInsets.all(24),
              child: Text(
                widget.isLive
                    ? 'No active orders right now.₹nPull down to refresh.'
                    : 'No orders yet.',
                textAlign: TextAlign.center,
                style: const TextStyle(color: MistralColors.muted),
              ),
            ),
          ),
        ],
      ),
    );
  }
}
