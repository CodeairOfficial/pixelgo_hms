import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class ExtraServicesScreen extends StatefulWidget {
  final int bookingId;
  const ExtraServicesScreen({super.key, required this.bookingId});

  @override
  State<ExtraServicesScreen> createState() => _ExtraServicesScreenState();
}

class _ExtraServicesScreenState extends State<ExtraServicesScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _services = [];
  double _totalCost = 0;

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final response = await _api.get('/premium-service/all');
      final services = response['services'] ?? {};
      final allServices = (services['data'] as List?) ?? [];

      // Filter services for this booking
      final filtered = allServices.where((s) {
        final bookingId = s['booking_id'];
        return bookingId?.toString() == widget.bookingId.toString();
      }).toList();

      double total = 0;
      for (final s in filtered) {
        total += double.tryParse(s['total_amount']?.toString() ?? '0') ?? 0;
      }

      if (mounted) {
        setState(() {
          _services = filtered;
          _totalCost = total;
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

  Future<void> _deleteService(int id) async {
    final ok = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        title: const Text('Delete Service'),
        content: const Text('Are you sure you want to delete this service entry?'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red),
            onPressed: () => Navigator.pop(c, true),
            child: const Text('Delete'),
          ),
        ],
      ),
    );
    if (ok != true) return;

    try {
      await _api.post('/premium-service/delete/$id', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Service deleted'), backgroundColor: MistralColors.green),
        );
        _fetch();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: $e'), backgroundColor: MistralColors.red),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Scaffold(body: Center(child: CircularProgressIndicator()));

    // Group by service_date
    final grouped = <String, List<dynamic>>{};
    for (final s in _services) {
      final date = s['service_date']?.toString() ?? 'Unknown';
      grouped.putIfAbsent(date, () => []);
      grouped[date]!.add(s);
    }
    final dates = grouped.keys.toList()..sort();

    return Scaffold(
      appBar: AppBar(title: const Text('Extra Services')),
      body: _services.isEmpty
          ? const Center(child: Text('No extra services used for this booking'))
          : ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: dates.length,
              itemBuilder: (context, dateIdx) {
                final date = dates[dateIdx];
                final dayServices = grouped[date]!;
                return Card(
                  margin: const EdgeInsets.only(bottom: 16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Container(
                        width: double.infinity,
                        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
                        decoration: BoxDecoration(
                          color: Theme.of(context).colorScheme.primaryContainer.withOpacity(0.3),
                          borderRadius: const BorderRadius.vertical(top: Radius.circular(12)),
                        ),
                        child: Text(date, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 15)),
                      ),
                      ...dayServices.map((s) {
                        final roomNumber = s['room']?['room_number'] ?? '-';
                        final serviceName = s['extra_service']?['name'] ?? 'Service';
                        final unitPrice = double.tryParse(s['unit_price']?.toString() ?? '0') ?? 0;
                        final qty = int.tryParse(s['qty']?.toString() ?? '0') ?? 0;
                        final total = double.tryParse(s['total_amount']?.toString() ?? '0') ?? 0;

                        return ListTile(
                          title: Text(serviceName, style: const TextStyle(fontWeight: FontWeight.w600)),
                          subtitle: Text('Room $roomNumber  |  ₹${unitPrice.toStringAsFixed(2)} x $qty'),
                          trailing: Row(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              Text('₹${total.toStringAsFixed(2)}',
                                  style: const TextStyle(fontWeight: FontWeight.bold)),
                              IconButton(
                                icon: const Icon(Icons.delete_outline, color: MistralColors.red, size: 20),
                                onPressed: () => _deleteService(s['id']),
                              ),
                            ],
                          ),
                        );
                      }),
                    ],
                  ),
                );
              },
            ),
    );
  }
}
