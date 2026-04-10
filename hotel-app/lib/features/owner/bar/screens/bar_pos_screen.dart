import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class BarPosScreen extends StatefulWidget {
  const BarPosScreen({super.key});

  @override
  State<BarPosScreen> createState() => _BarPosScreenState();
}

class _BarPosScreenState extends State<BarPosScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _items = [];
  List<dynamic> _tables = [];
  String? _selectedTable;
  Map<int, int> _cart = {}; // itemId -> quantity

  @override
  void initState() {
    super.initState();
    _fetchPosData();
  }

  Future<void> _fetchPosData() async {
    try {
      final response = await _api.get('/bar/pos');
      if (mounted) {
        setState(() {
          _items = response['items'] ?? [];
          _tables = response['tables'] ?? [];
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  void _addToCart(int itemId) {
    setState(() {
      _cart[itemId] = (_cart[itemId] ?? 0) + 1;
    });
  }

  void _removeFromCart(int itemId) {
    setState(() {
      final qty = _cart[itemId] ?? 0;
      if (qty > 1) {
        _cart[itemId] = qty - 1;
      } else {
        _cart.remove(itemId);
      }
    });
  }

  Future<void> _checkout() async {
    if (_selectedTable == null && _cart.isEmpty) return;

    // Show Payment Dialog
    final result = await showDialog<Map<String, dynamic>>(
      context: context,
      builder: (ctx) {
        String paymentMethod = 'cash';
        String roomNumber = '';
        return StatefulBuilder(
          builder: (context, setStateSB) {
            return AlertDialog(
              title: const Text('Complete Order'),
              content: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text('Total Amount: \$$_totalAmount', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 16),
                  DropdownButtonFormField<String>(
                    value: paymentMethod,
                    items: const [
                      DropdownMenuItem(value: 'cash', child: Text('Cash')),
                      DropdownMenuItem(value: 'card', child: Text('Card')),
                      DropdownMenuItem(value: 'room', child: Text('Charge to Room')),
                    ],
                    onChanged: (val) => setStateSB(() => paymentMethod = val!),
                    decoration: const InputDecoration(labelText: 'Payment Method'),
                  ),
                  if (paymentMethod == 'room') ...[
                    const SizedBox(height: 16),
                    TextField(
                      onChanged: (val) => roomNumber = val,
                      decoration: const InputDecoration(labelText: 'Room Number', border: OutlineInputBorder()),
                    ),
                  ]
                ],
              ),
              actions: [
                TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
                ElevatedButton(
                  onPressed: () {
                    if (paymentMethod == 'room' && roomNumber.isEmpty) return;
                    Navigator.pop(ctx, {'method': paymentMethod, 'room': roomNumber});
                  },
                  child: const Text('Confirm'),
                ),
              ],
            );
          }
        );
      }
    );

    if (result == null) return;

    try {
      final orderData = {
        'table': _selectedTable,
        'payment_method': result['method'],
        'room_number': result['room'],
        'items': _cart.entries.map((e) => {
          'item_id': e.key,
          'quantity': e.value,
        }).toList(),
      };

      await _api.post('/bar/orders/store', orderData);
      
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Order placed successfully!')),
        );
        setState(() {
          _cart.clear();
          _selectedTable = null;
        });
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: $e')),
        );
      }
    }
  }

  double get _totalAmount {
    double total = 0;
    for (final entry in _cart.entries) {
      final item = _items.firstWhere((i) => i['id'] == entry.key, orElse: () => {'price': 0});
      total += (item['price'] ?? 0) * entry.value;
    }
    return total;
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Row(
      children: [
        // Left side: Items Grid
        Expanded(
          flex: 2,
          child: Column(
            children: [
              Padding(
                padding: const EdgeInsets.all(16.0),
                child: DropdownButtonFormField<String>(
                  value: _selectedTable,
                  hint: const Text('Select Table / Walk-in'),
                  items: _tables.map((t) => DropdownMenuItem(
                    value: t['name'].toString(),
                    child: Text('${t['name']} ${t['is_occupied'] == 1 ? "(Occupied)" : ""}'),
                  )).toList(),
                  onChanged: (val) => setState(() => _selectedTable = val),
                ),
              ),
              Expanded(
                child: GridView.builder(
                  padding: const EdgeInsets.all(16),
                  gridDelegate: const SliverGridDelegateWithMaxCrossAxisExtent(
                    maxCrossAxisExtent: 200,
                    childAspectRatio: 0.8,
                    crossAxisSpacing: 16,
                    mainAxisSpacing: 16,
                  ),
                  itemCount: _items.length,
                  itemBuilder: (context, index) {
                    final item = _items[index];
                    return Card(
                      child: InkWell(
                        onTap: () => _addToCart(item['id']),
                        child: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            const Icon(Icons.local_bar, size: 48, color: Colors.blue),
                            const SizedBox(height: 8),
                            Text(item['name'], textAlign: TextAlign.center, style: const TextStyle(fontWeight: FontWeight.bold)),
                            Text('\$${item['price']}'),
                            if (item['stock'] != null && item['stock'] > 0)
                              Text('Stock: ${item['stock']}', style: const TextStyle(fontSize: 12, color: Colors.grey)),
                          ],
                        ),
                      ),
                    );
                  },
                ),
              ),
            ],
          ),
        ),
        // Right side: Cart
        Container(
          width: 350,
          color: Colors.grey.shade50,
          child: Column(
            children: [
              const Padding(
                padding: EdgeInsets.all(16.0),
                child: Text('Bar Order', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
              ),
              const Divider(height: 1),
              Expanded(
                child: ListView.builder(
                  itemCount: _cart.length,
                  itemBuilder: (context, index) {
                    final itemId = _cart.keys.elementAt(index);
                    final qty = _cart[itemId]!;
                    final item = _items.firstWhere((i) => i['id'] == itemId, orElse: () => {'name': 'Unknown', 'price': 0});
                    return ListTile(
                      title: Text(item['name']),
                      subtitle: Text('\$${item['price']} x $qty'),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(
                            icon: const Icon(Icons.remove_circle_outline),
                            onPressed: () => _removeFromCart(itemId),
                          ),
                          Text(qty.toString()),
                          IconButton(
                            icon: const Icon(Icons.add_circle_outline),
                            onPressed: () => _addToCart(itemId),
                          ),
                        ],
                      ),
                    );
                  },
                ),
              ),
              Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Text('Total:', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                        Text('\$${_totalAmount.toStringAsFixed(2)}', style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: Colors.green)),
                      ],
                    ),
                    const SizedBox(height: 16),
                    ElevatedButton(
                      style: ElevatedButton.styleFrom(
                        minimumSize: const Size(double.infinity, 50),
                        padding: const EdgeInsets.all(20),
                        backgroundColor: _cart.isEmpty ? Colors.grey : Colors.green,
                        foregroundColor: Colors.white,
                      ),
                      onPressed: _cart.isEmpty ? null : _checkout,
                      child: const Text('Place Order', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                    ),
                    if (_selectedTable == null && _cart.isNotEmpty)
                      const Padding(
                        padding: EdgeInsets.only(top: 8.0),
                        child: Text('Note: No table selected - will be marked as walk-in', style: TextStyle(fontSize: 12, color: Colors.orange)),
                      ),
                  ],
                ),
              )
            ],
          ),
        ),
      ],
    );
  }
}