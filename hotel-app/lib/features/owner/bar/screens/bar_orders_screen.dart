import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class BarOrdersScreen extends StatefulWidget {
  const BarOrdersScreen({super.key});

  @override
  State<BarOrdersScreen> createState() => _BarOrdersScreenState();
}

class _BarOrdersScreenState extends State<BarOrdersScreen> {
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
      final response = await _api.get('/features/bar/orders');
      if (mounted) {
        setState(() {
          _orders = response['orders']['data'] ?? response['orders'] ?? [];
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
      case 'pending': return Colors.orange;
      case 'served': return Colors.blue;
      case 'paid': return Colors.green;
      case 'cancelled': return Colors.red;
      default: return Colors.grey;
    }
  }

  void _showOrderDetails(dynamic order) {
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
                  Text('Bar Order #${order['id']}', style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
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
                title: const Text('Guest / Table'),
                trailing: Text(order['table'] ?? order['guest_name'] ?? 'Walk-in', style: const TextStyle(fontWeight: FontWeight.bold)),
              ),
              ListTile(
                title: const Text('Total Amount'),
                trailing: Text('\$${order['total_amount'] ?? '0.00'}', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 18)),
              ),
              const SizedBox(height: 16),
              const Text('Items', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 18)),
              Expanded(
                child: ListView.builder(
                  itemCount: (order['items'] as List?)?.length ?? 0,
                  itemBuilder: (context, index) {
                    final item = order['items'][index];
                    return ListTile(
                      title: Text(item['item_name'] ?? 'Item'),
                      subtitle: Text('Qty: ${item['quantity']}'),
                      trailing: Text('\$${item['subtotal'] ?? 0}'),
                    );
                  },
                ),
              ),
              if (order['status'] != 'paid')
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    style: ElevatedButton.styleFrom(backgroundColor: Colors.green, foregroundColor: Colors.white, padding: const EdgeInsets.all(16)),
                    onPressed: () async {
                      try {
                        await _api.post('/features/bar/orders/status/${order['id']}', {'status': 'paid'});
                        if (context.mounted) {
                          Navigator.pop(context);
                          _fetchOrders();
                        }
                      } catch (e) {
                        if (context.mounted) {
                          ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                        }
                      }
                    },
                    child: const Text('Mark as Paid'),
                  ),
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
                const Text('Bar Orders', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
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
                              child: Icon(Icons.liquor, color: _getStatusColor(status)),
                            ),
                            title: Text('Order #${order['id']} - \$${order['total_amount'] ?? '0.00'}'),
                            subtitle: Text('${order['guest_name'] ?? 'Walk-in'} • Table: ${order['table'] ?? 'None'}'),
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
