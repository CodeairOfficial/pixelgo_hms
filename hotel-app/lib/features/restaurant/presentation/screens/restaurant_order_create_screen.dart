import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/features/restaurant/presentation/providers/restaurant_provider.dart';

class RestaurantOrderCreateScreen extends ConsumerStatefulWidget {
  const RestaurantOrderCreateScreen({super.key});

  @override
  ConsumerState<RestaurantOrderCreateScreen> createState() => _RestaurantOrderCreateScreenState();
}

class _RestaurantOrderCreateScreenState extends ConsumerState<RestaurantOrderCreateScreen> {
  int? _selectedTableId;
  final Map<int, int> _selectedItems = {}; // item_id -> quantity

  @override
  Widget build(BuildContext context) {
    final tablesAsync = ref.watch(tablesProvider);
    final itemsAsync = ref.watch(itemsProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('New Order')),
      body: Column(
        children: [
          Padding(
            padding: EdgeInsets.all(16.w),
            child: tablesAsync.when(
              data: (tables) => DropdownButtonFormField<int>(
                value: _selectedTableId,
                decoration: const InputDecoration(labelText: 'Select Table'),
                items: tables.map<DropdownMenuItem<int>>((table) {
                  return DropdownMenuItem(value: table['id'], child: Text(table['name']));
                }).toList(),
                onChanged: (val) => setState(() => _selectedTableId = val),
              ),
              loading: () => const LinearProgressIndicator(),
              error: (e, _) => Text('Error loading tables: $e'),
            ),
          ),
          Expanded(
            child: itemsAsync.when(
              data: (items) => ListView.builder(
                itemCount: items.length,
                itemBuilder: (context, index) {
                  final item = items[index];
                  final itemId = item['id'] as int;
                  final quantity = _selectedItems[itemId] ?? 0;
                  return ListTile(
                    title: Text(item['name']),
                    subtitle: Text('${item['price']}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.remove),
                          onPressed: quantity > 0 ? () => setState(() => _selectedItems[itemId] = quantity - 1) : null,
                        ),
                        Text('$quantity'),
                        IconButton(
                          icon: const Icon(Icons.add),
                          onPressed: () => setState(() => _selectedItems[itemId] = quantity + 1),
                        ),
                      ],
                    ),
                  );
                },
              ),
              loading: () => const Center(child: CircularProgressIndicator()),
              error: (e, _) => Center(child: Text('Error: $e')),
            ),
          ),
          Padding(
            padding: EdgeInsets.all(16.w),
            child: ElevatedButton(
              onPressed: _submitOrder,
              style: ElevatedButton.styleFrom(minimumSize: Size(double.infinity, 48.h)),
              child: const Text('Place Order'),
            ),
          ),
        ],
      ),
    );
  }

  Future<void> _submitOrder() async {
    if (_selectedTableId == null) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please select a table')));
      return;
    }
    
    final items = _selectedItems.entries
        .where((e) => e.value > 0)
        .map((e) => {'item_id': e.key, 'quantity': e.value})
        .toList();

    if (items.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Please select at least one item')));
      return;
    }

    try {
      final ds = ref.read(restaurantDataSourceProvider);
      await ds.createOrder({
        'table_id': _selectedTableId,
        'items': items,
      });
      ref.invalidate(ordersProvider);
      if (mounted) context.pop();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
    }
  }
}
