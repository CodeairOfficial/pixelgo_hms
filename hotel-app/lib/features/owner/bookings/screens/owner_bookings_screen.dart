import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class OwnerBookingsScreen extends StatefulWidget {
  final String status;
  const OwnerBookingsScreen({super.key, this.status = 'active'});

  @override
  State<OwnerBookingsScreen> createState() => _OwnerBookingsScreenState();
}

class _OwnerBookingsScreenState extends State<OwnerBookingsScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _bookings = [];

  @override
  void initState() {
    super.initState();
    _fetchBookings();
  }

  Future<void> _fetchBookings() async {
    try {
      String endpoint = '/manage/bookings/active';
      if (widget.status == 'all') endpoint = '/manage/bookings/all';
      if (widget.status == 'canceled') endpoint = '/manage/bookings/canceled';
      if (widget.status == 'checkout') endpoint = '/manage/bookings/checkout';

      final response = await _api.get(endpoint);
      if (mounted) {
        setState(() {
          _bookings = response['bookings']['data'] ?? [];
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

  String _formatStatus(int status) {
    if (status == 1) return 'Active';
    if (status == 3) return 'Canceled';
    if (status == 9) return 'Checked Out';
    return 'Pending';
  }

  Color _getStatusColor(int status) {
    if (status == 1) return Colors.green;
    if (status == 3) return Colors.red;
    if (status == 9) return Colors.grey;
    return Colors.orange;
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
                  Text('Booking ${booking['booking_number']}', style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                  IconButton(icon: const Icon(Icons.close), onPressed: () => Navigator.pop(context)),
                ],
              ),
              const Divider(),
              Expanded(
                child: ListView(
                  children: [
                    _buildDetailRow('Guest Name', booking['guest']?['name'] ?? (booking['user']?['firstname'] ?? 'Walk-in')),
                    _buildDetailRow('Check In', booking['check_in']),
                    _buildDetailRow('Check Out', booking['check_out']),
                    _buildDetailRow('Total Amount', '\$${booking['total_amount']}'),
                    _buildDetailRow('Paid Amount', '\$${booking['paid_amount'] ?? 0}'),
                    _buildDetailRow('Due Amount', '\$${(double.parse(booking['total_amount'].toString()) - double.parse(booking['paid_amount']?.toString() ?? '0')).toStringAsFixed(2)}'),
                    const SizedBox(height: 16),
                    const Text('Rooms', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                    const SizedBox(height: 8),
                    ...(booking['booked_rooms'] as List? ?? []).map((br) {
                      return ListTile(
                        leading: const Icon(Icons.hotel),
                        title: Text('Room ${br['room']?['room_number'] ?? '-'}'),
                        subtitle: Text('${br['room_type']?['name'] ?? '-'} | Fare: \$${br['fare']}'),
                      );
                    }),
                  ],
                ),
              ),
              Row(
                children: [
                  Expanded(
                    child: OutlinedButton.icon(
                      icon: const Icon(Icons.payment),
                      label: const Text('Add Payment'),
                      onPressed: () {},
                    ),
                  ),
                  const SizedBox(width: 16),
                  if (booking['status'] == 1)
                    Expanded(
                      child: ElevatedButton.icon(
                        style: ElevatedButton.styleFrom(backgroundColor: Colors.blue, foregroundColor: Colors.white),
                        icon: const Icon(Icons.output),
                        label: const Text('Check Out'),
                        onPressed: () {},
                      ),
                    ),
                ],
              )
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
          Text(label, style: const TextStyle(color: Colors.grey, fontSize: 16)),
          Text(value, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        title: Text('${widget.status.toUpperCase()} Bookings'),
        actions: [
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetchBookings),
        ],
      ),
      body: _bookings.isEmpty
          ? const Center(child: Text('No bookings found.'))
          : ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: _bookings.length,
              itemBuilder: (context, index) {
                final b = _bookings[index];
                final guestName = b['guest'] != null ? '${b['guest']['name']}' : (b['user'] != null ? '${b['user']['firstname']} ${b['user']['lastname']}' : 'Walk-in');
                
                return Card(
                  margin: const EdgeInsets.only(bottom: 16),
                  child: InkWell(
                    onTap: () => _showBookingDetails(b),
                    child: Padding(
                      padding: const EdgeInsets.all(16.0),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Text(b['booking_number'] ?? '#---', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                              Container(
                                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                decoration: BoxDecoration(
                                  color: _getStatusColor(b['status'] ?? 0).withOpacity(0.1),
                                  borderRadius: BorderRadius.circular(12),
                                  border: Border.all(color: _getStatusColor(b['status'] ?? 0)),
                                ),
                                child: Text(
                                  _formatStatus(b['status'] ?? 0),
                                  style: TextStyle(color: _getStatusColor(b['status'] ?? 0), fontWeight: FontWeight.bold, fontSize: 12),
                                ),
                              )
                            ],
                          ),
                          const Divider(),
                          ListTile(
                            contentPadding: EdgeInsets.zero,
                            leading: const CircleAvatar(child: Icon(Icons.person)),
                            title: Text(guestName),
                            subtitle: Text('${b['check_in']} to ${b['check_out']}'),
                            trailing: Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              crossAxisAlignment: CrossAxisAlignment.end,
                              children: [
                                Text('\$${b['total_amount']}', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                                Text('Paid: \$${b['paid_amount'] ?? 0}', style: const TextStyle(color: Colors.grey, fontSize: 12)),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                );
              },
            ),
    );
  }
}