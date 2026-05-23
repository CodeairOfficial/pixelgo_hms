import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantOrdersScreen extends StatefulWidget {
  final bool isLive;
  const RestaurantOrdersScreen({super.key, this.isLive = false});

  @override
  State<RestaurantOrdersScreen> createState() => _RestaurantOrdersScreenState();
}

class _RestaurantOrdersScreenState extends State<RestaurantOrdersScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _orders = [];
  int _page = 1;
  bool _hasMore = true;
  bool _paging = false;

  @override
  void initState() {
    super.initState();
    _fetchOrders();
  }

  Future<void> _fetchOrders() async {
    try {
      final endpoint = widget.isLive ? '/restaurant/order/live/data' : '/restaurant/order?page=$_page';
      final response = await _api.get(endpoint);
      if (mounted) {
        setState(() {
          if (widget.isLive) {
            _orders = response is List ? response : [];
          } else {
            final list = response['orders'] ?? {};
            final rows = list['data'] ?? list ?? [];
            final currentPage = int.tryParse(list['current_page']?.toString() ?? '') ?? _page;
            final lastPage = int.tryParse(list['last_page']?.toString() ?? '') ?? currentPage;
            if (_page == 1) {
              _orders = rows;
            } else {
              _orders = [..._orders, ...rows];
            }
            _hasMore = currentPage < lastPage;
            _paging = false;
          }
          _isLoading = false;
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
      case 'open': return Colors.blue;
      case 'in_kitchen': return Colors.orange;
      case 'served': return Colors.purple;
      case 'billed': return Colors.teal;
      case 'paid': return Colors.green;
      case 'cancelled': return Colors.red;
      default: return Colors.grey;
    }
  }

  Future<void> _showOrderDetails(dynamic order) async {
    final orderId = order['id'];
    if (orderId == null) return;

    Map<String, dynamic>? billData;
    try {
      final res = await _api.get('/restaurant/order/bill/$orderId');
      billData = Map<String, dynamic>.from(res as Map);
    } catch (_) {}

    final o = billData?['order'] ?? order;
    final items = (o['items'] as List?) ?? [];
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
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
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
                trailing: Text(o['guest'] ?? o['guest_name_snapshot'] ?? 'Walk-in', style: const TextStyle(fontWeight: FontWeight.bold)),
              ),
              ListTile(
                title: const Text('Table'),
                trailing: Text(o['table'] ?? o['table_name'] ?? 'N/A', style: const TextStyle(fontWeight: FontWeight.bold)),
              ),
              ListTile(
                title: const Text('Total'),
                trailing: Text('\$${grandTotal.toStringAsFixed(2)}', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 18)),
              ),
              if (paidAmount > 0 || due > 0)
                ListTile(
                  title: const Text('Paid / Due'),
                  trailing: Text('\$${paidAmount.toStringAsFixed(2)} / \$${due.toStringAsFixed(2)}', style: const TextStyle(fontWeight: FontWeight.bold)),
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
                      final name = item?['name']?.toString() ?? '';
                      final variantName = variant?['name']?.toString();
                      final qty = line['qty']?.toString() ?? '1';
                      final total = line['total']?.toString() ?? '0';
                      return ListTile(
                        dense: true,
                        title: Text(variantName != null ? '$name - $variantName' : name),
                        subtitle: Text('Qty: $qty'),
                        trailing: Text('\$$total'),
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
                      style: ElevatedButton.styleFrom(backgroundColor: Colors.green, foregroundColor: Colors.white),
                      onPressed: due > 0 ? addPayment : null,
                    ),
                  if (o['status'] != 'billed' && o['status'] != 'paid')
                    ElevatedButton.icon(
                      icon: const Icon(Icons.receipt),
                      label: const Text('Mark Billed'),
                      onPressed: markBilled,
                    ),
                ],
              )
            ],
          ),
        );
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        title: Text(widget.isLive ? 'Live Orders' : 'Orders'),
        actions: [IconButton(onPressed: _refresh, icon: const Icon(Icons.refresh))],
      ),
      body: RefreshIndicator(
        onRefresh: _refresh,
        child: ListView.separated(
          itemCount: _orders.length + (!widget.isLive && _hasMore ? 1 : 0),
          separatorBuilder: (_, __) => const Divider(height: 1),
          itemBuilder: (context, index) {
            if (!widget.isLive && index >= _orders.length) {
              return Padding(
                padding: const EdgeInsets.all(16),
                child: Center(
                  child: _paging ? const CircularProgressIndicator() : OutlinedButton(onPressed: _loadMore, child: const Text('Load more')),
                ),
              );
            }

            final order = _orders[index];
            final status = order['status']?.toString() ?? '';
            final guest = order['guest'] ?? order['guest_name_snapshot'] ?? 'Walk-in';
            final table = order['table']?['name'] ?? order['table_name'] ?? 'N/A';
            final total = order['grand_total'] ?? order['total_amount'] ?? 0;

            return ListTile(
              leading: CircleAvatar(
                backgroundColor: _getStatusColor(status).withOpacity(0.2),
                child: Text('${order['id'] ?? ''}'),
              ),
              title: Text('Table: $table • $guest'),
              subtitle: Text('Status: $status'),
              trailing: Text('\$$total'),
              onTap: () => _showOrderDetails(order),
            );
          },
        ),
      ),
    );
  }
}
