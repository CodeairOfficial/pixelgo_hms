import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/features/restaurant/presentation/providers/restaurant_provider.dart';

import 'package:hotel_app/core/utils/error_message_utils.dart';
import 'package:hotel_app/core/widgets/loading_shimmer.dart';

class RestaurantOrderListScreen extends ConsumerWidget {
  const RestaurantOrderListScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final ordersAsync = ref.watch(ordersProvider(null));

    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => context.push('/restaurant/orders/create'),
        child: const Icon(Icons.add),
      ),
      body: ordersAsync.when(
        data: (orders) {
          if (orders.isEmpty) return const Center(child: Text('No orders'));
          return ListView.builder(
            padding: EdgeInsets.all(16.w),
            itemCount: orders.length,
            itemBuilder: (context, index) {
              final order = orders[index];
              return Card(
                child: ListTile(
                  title: Text('Order #${order['order_number']}'),
                  subtitle: Text('Table: ${order['table']?['name'] ?? 'Unknown'}'),
                  trailing: _buildStatusChip(order['status']),
                  onTap: () => _showOrderActions(context, ref, order),
                ),
              );
            },
          );
        },
        loading: () => const ListViewShimmer(),
        error: (e, _) => Center(child: Text(ErrorMessageUtils.generate(e))),
      ),
    );
  }

  Widget _buildStatusChip(int status) {
    String label;
    Color color;
    switch (status) {
      case 0: label = 'Pending'; color = Colors.orange; break;
      case 1: label = 'Cooking'; color = Colors.blue; break;
      case 2: label = 'Ready'; color = Colors.green; break;
      case 3: label = 'Served'; color = Colors.teal; break;
      case 9: label = 'Cancelled'; color = Colors.red; break;
      default: label = 'Unknown'; color = Colors.grey;
    }
    return Chip(label: Text(label, style: const TextStyle(color: Colors.white)), backgroundColor: color);
  }

  void _showOrderActions(BuildContext context, WidgetRef ref, Map<String, dynamic> order) {
    showModalBottomSheet(
      context: context,
      builder: (ctx) => Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          if (order['status'] == 0)
            ListTile(
              leading: const Icon(Icons.outdoor_grill),
              title: const Text('Start Cooking'),
              onTap: () => _updateStatus(context, ref, order['id'], 1),
            ),
          if (order['status'] == 1)
            ListTile(
              leading: const Icon(Icons.check_circle),
              title: const Text('Mark Ready'),
              onTap: () => _updateStatus(context, ref, order['id'], 2),
            ),
          if (order['status'] == 2)
            ListTile(
              leading: const Icon(Icons.room_service),
              title: const Text('Mark Served'),
              onTap: () => _updateStatus(context, ref, order['id'], 3),
            ),
        ],
      ),
    );
  }

  Future<void> _updateStatus(BuildContext context, WidgetRef ref, int id, int status) async {
    Navigator.pop(context);
    try {
      final ds = ref.read(restaurantDataSourceProvider);
      await ds.updateOrderStatus(id, status);
      ref.invalidate(ordersProvider);
    } catch (e) {
      if (context.mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(ErrorMessageUtils.generate(e))));
      }
    }
  }
}
