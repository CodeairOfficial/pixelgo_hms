import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class EventBookingsScreen extends StatefulWidget {
  const EventBookingsScreen({super.key});

  @override
  State<EventBookingsScreen> createState() => _EventBookingsScreenState();
}

class _EventBookingsScreenState extends State<EventBookingsScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _bookings = [];
  List<dynamic> _venues = [];
  List<dynamic> _packages = [];

  @override
  void initState() {
    super.initState();
    _fetchBookings();
  }

  Future<void> _fetchBookings() async {
    try {
      final response = await _api.get('/features/events/bookings');
      if (mounted) {
        setState(() {
          _bookings = response['bookings']['data'] ?? response['bookings'] ?? [];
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

  void _showBookingDetails(dynamic booking) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (context) {
        return Container(
          padding: const EdgeInsets.all(24),
          height: MediaQuery.of(context).size.height * 0.8,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text('Event Booking #${booking['id']}', style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                  IconButton(icon: const Icon(Icons.close), onPressed: () => Navigator.pop(context)),
                ],
              ),
              const Divider(),
              Expanded(
                child: ListView(
                  children: [
                    _buildDetailRow('Client Name', booking['client_name'] ?? 'N/A'),
                    _buildDetailRow('Event Date', booking['event_date'] ?? 'N/A'),
                    _buildDetailRow('Venue', booking['venue']?['name'] ?? 'N/A'),
                    _buildDetailRow('Package', booking['package']?['name'] ?? 'N/A'),
                    _buildDetailRow('Total Amount', '\$${booking['total_amount'] ?? '0.00'}'),
                    _buildDetailRow('Paid Amount', '\$${booking['paid_amount'] ?? '0.00'}'),
                    const SizedBox(height: 16),
                    const Text('Additional Notes', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 8),
                    Text(booking['notes'] ?? 'No notes provided.'),
                  ],
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  Widget _buildDetailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: const TextStyle(fontWeight: FontWeight.bold, color: Colors.black54)),
          Text(value, style: const TextStyle(fontWeight: FontWeight.bold)),
        ],
      ),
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
            const Text('Event Bookings', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
            const SizedBox(height: 16),
            Expanded(
              child: Card(
                child: ListView.separated(
                  itemCount: _bookings.length,
                  separatorBuilder: (context, index) => const Divider(height: 1),
                  itemBuilder: (context, index) {
                    final booking = _bookings[index];
                    return ListTile(
                      leading: const CircleAvatar(
                        backgroundColor: Colors.blue,
                        child: Icon(Icons.event, color: Colors.white),
                      ),
                      title: Text(booking['client_name'] ?? 'Unknown Client'),
                      subtitle: Text('${booking['event_date'] ?? 'No Date'} • Venue: ${booking['venue']?['name'] ?? 'N/A'}'),
                      trailing: const Icon(Icons.chevron_right),
                      onTap: () => _showBookingDetails(booking),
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
