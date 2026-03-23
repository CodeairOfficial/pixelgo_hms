import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantPosScreen extends StatefulWidget {
  const RestaurantPosScreen({super.key});

  @override
  State<RestaurantPosScreen> createState() => _RestaurantPosScreenState();
}

class _RestaurantPosScreenState extends State<RestaurantPosScreen> {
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
      final response = await _api.get('/restaurant/pos');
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
                            const Icon(Icons.fastfood, size: 48, color: Colors.orange),
                            const SizedBox(height: 8),
                            Text(item['name'], textAlign: TextAlign.center, style: const TextStyle(fontWeight: FontWeight.bold)),
                            Text('\$${item['price']}'),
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
                child: Text('Current Order', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
              ),
              const Divider(height: 1),
              Expanded(
                child: ListView.builder(
                  itemCount: _cart.length,
                  itemBuilder: (context, index) {
                    final itemId = _cart.keys.elementAt(index);
                    final qty = _cart[itemId]!;
                    final item = _items.firstWhere((i) => i['id'] == itemId);
                    return ListTile(
                      title: Text(item['name']),
                      subtitle: Text('\$${item['price']} x $qty'),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(
                            icon: const Icon(Icons.remove_circle_outline),
                            onPressed: () {
                              setState(() {
                                if (qty > 1) _cart[itemId] = qty - 1;
                                else _cart.remove(itemId);
                              });
                            },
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
                child: ElevatedButton(
                  style: ElevatedButton.styleFrom(
                    minimumSize: const Size(double.infinity, 50),
                    padding: const EdgeInsets.all(20),
                    backgroundColor: Colors.green,
                    foregroundColor: Colors.white,
                  ),
                  onPressed: _cart.isEmpty ? null : () {
                    // Show checkout modal
                  },
                  child: const Text('Checkout', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                ),
              )
            ],
          ),
        ),
      ],
    );
  }
}