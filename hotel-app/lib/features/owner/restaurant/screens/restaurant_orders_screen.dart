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

  @override
  void initState() {
    super.initState();
    _fetchOrders();
  }

  Future<void> _fetchOrders() async {
    try {
      final endpoint = widget.isLive ? '/restaurant/order/live/data' : '/restaurant/order';
      final response = await _api.get(endpoint);
      if (mounted) {
        setState(() {
          if (widget.isLive) {
            _orders = response is List ? response : (response['data'] ?? []);
          } else {
            _orders = response['orders']['data'] ?? response['orders'] ?? [];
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

  void _showOrderDetails(dynamic order) async {
    // Optionally fetch full order details if needed
    // For now, show summary based on available data
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (context) {
        return Container(
          padding: const EdgeInsets.all(24),
          height: MediaQuery.of(context).size.height * 0.7,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text('Order #${order['id']}', style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                  IconButton(icon: const Icon(Icons.close), onPressed: () => Navigator.pop(context)),
                ],
              ),
              const Divider(),
              ListTile(
                title: const Text('Status'),
                trailing: Chip(
                  label: Text(order['status']?.toString().toUpperCase() ?? 'UNKNOWN', style: const TextStyle(color: Colors.white)),
                  backgroundColor: _getStatusColor(order['status']),
                ),
              ),
              ListTile(
                title: const Text('Guest Name'),
                trailing: Text(order['guest'] ?? order['guest_name_snapshot'] ?? 'Walk-in', style: const TextStyle(fontWeight: FontWeight.bold)),
              ),
              ListTile(
                title: const Text('Table / Area'),
                trailing: Text(order['table'] ?? order['table_name'] ?? 'N/A', style: const TextStyle(fontWeight: FontWeight.bold)),
              ),
              ListTile(
                title: const Text('Grand Total'),
                trailing: Text('\$${order['grand_total'] ?? order['total_amount'] ?? '0.00'}', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 18)),
              ),
              const Spacer(),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceEvenly,
                children: [
                  if (order['status'] != 'paid')
                    ElevatedButton.icon(
                      icon: const Icon(Icons.payment),
                      label: const Text('Mark Paid'),
                      style: ElevatedButton.styleFrom(backgroundColor: Colors.green, foregroundColor: Colors.white),
                      onPressed: () {
                        // Handle payment
                        Navigator.pop(context);
                        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Payment flow not implemented yet')));
                      },
                    ),
                  ElevatedButton.icon(
                    icon: const Icon(Icons.print),
                    label: const Text('Print Bill'),
                    onPressed: () {
                      Navigator.pop(context);
                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Print flow initiated')));
                    },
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
      body: Padding(
        padding: const EdgeInsets.all(24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(widget.isLive ? 'Live Orders' : 'All Orders', style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                IconButton(icon: const Icon(Icons.refresh), onPressed: () {
                  setState(() => _isLoading = true);
                  _fetchOrders();
                })
              ],
            ),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: _orders.isEmpty
                    ? const Center(child: Text('No orders found.'))
                    : ListView.separated(
                        itemCount: _orders.length,
                        separatorBuilder: (context, index) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          final order = _orders[index];
                          final status = order['status']?.toString() ?? 'unknown';
                          return ListTile(
                            leading: CircleAvatar(
                              backgroundColor: _getStatusColor(status).withOpacity(0.2),
                              child: Icon(Icons.receipt_long, color: _getStatusColor(status)),
                            ),
                            title: Text('Order #${order['id']} - \$${order['grand_total'] ?? order['total_amount'] ?? '0.00'}'),
                            subtitle: Text('${order['guest'] ?? order['guest_name_snapshot'] ?? 'Walk-in'} • ${order['table'] ?? 'No Table'}'),
                            trailing: Chip(
                              label: Text(status.toUpperCase(), style: const TextStyle(color: Colors.white, fontSize: 10)),
                              backgroundColor: _getStatusColor(status),
                            ),
                            onTap: () => _showOrderDetails(order),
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
