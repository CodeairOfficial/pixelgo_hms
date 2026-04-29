import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class DelayedCheckoutScreen extends StatefulWidget {
  const DelayedCheckoutScreen({super.key});

  @override
  State<DelayedCheckoutScreen> createState() => _DelayedCheckoutScreenState();
}

class _DelayedCheckoutScreenState extends State<DelayedCheckoutScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  List<dynamic> _items = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final data = await _api.get('/booking/checkout/delayed');
      if (mounted) {
        setState(() {
          _items = data['bookings']?['data'] ?? [];
          _loading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _loading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Delayed Checkouts')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : RefreshIndicator(
              onRefresh: _fetch,
              child: _items.isEmpty
                  ? const ListView(children: [SizedBox(height: 200), Center(child: Text('No delayed checkouts'))])
                  : ListView.separated(
                      itemCount: _items.length,
                      separatorBuilder: (_, __) => const Divider(height: 1),
                      itemBuilder: (context, index) {
                        final b = _items[index];
                        final guestName = b['guest']?['name'] ??
                            (b['user'] != null ? '${b['user']['firstname']} ${b['user']['lastname']}' : 'Walk-in');
                        return ListTile(
                          leading: const Icon(Icons.timer),
                          title: Text(b['booking_number']?.toString() ?? ''),
                          subtitle: Text('$guestName • Checkout: ${b['check_out'] ?? ''}'),
                          trailing: Text('\$${b['total_amount'] ?? ''}'),
                        );
                      },
                    ),
            ),
    );
  }
}
