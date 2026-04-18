import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class ResortBookingsScreen extends StatefulWidget {
  final String filter;
  const ResortBookingsScreen({super.key, this.filter = ''});

  @override
  State<ResortBookingsScreen> createState() => _ResortBookingsScreenState();
}

class _ResortBookingsScreenState extends State<ResortBookingsScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _bookings = [];
  String _activeFilter = '';

  @override
  void initState() {
    super.initState();
    _activeFilter = widget.filter;
    _fetchBookings();
  }

  Future<void> _fetchBookings() async {
    setState(() => _isLoading = true);
    try {
      final endpoint = _activeFilter.isNotEmpty
          ? '/features/resort/bookings?filter=$_activeFilter'
          : '/features/resort/bookings';
      final response = await _api.get(endpoint);
      if (mounted) {
        setState(() {
          _bookings = response['bookings'] ?? [];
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

  Color _getStatusColor(int? status) {
    switch (status) {
      case 0: return Colors.orange;      // Pending
      case 1: return Colors.blue;        // Confirmed
      case 2: return Colors.teal;        // Checked In
      case 3: return Colors.green;       // Completed
      case 4: return Colors.red;         // Cancelled
      case 5: return Colors.purple;      // No Show
      case 6: return Colors.deepPurple;  // Refunded
      default: return Colors.grey;
    }
  }

  IconData _getStatusIcon(int? status) {
    switch (status) {
      case 0: return Icons.hourglass_empty;
      case 1: return Icons.check_circle_outline;
      case 2: return Icons.login;
      case 3: return Icons.check_circle;
      case 4: return Icons.cancel;
      case 5: return Icons.visibility_off;
      case 6: return Icons.undo;
      default: return Icons.help_outline;
    }
  }

  String? _getNextAction(int? status) {
    switch (status) {
      case 0: return 'Confirm';
      case 1: return 'Arrive';
      case 2: return 'Complete';
      default: return null;
    }
  }

  String _getActionEndpoint(int? status) {
    switch (status) {
      case 0: return 'confirm';
      case 1: return 'arrive';
      case 2: return 'complete';
      default: return '';
    }
  }

  Future<void> _performAction(int bookingId, int status) async {
    final action = _getActionEndpoint(status);
    if (action.isEmpty) return;

    try {
      await _api.post('/features/resort/bookings/$action/$bookingId', {});
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Booking ${action}ed successfully'), backgroundColor: Colors.green),
        );
        _fetchBookings();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _showBookingDetail(dynamic booking) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (context) => _BookingDetailSheet(
        booking: booking,
        onAction: () {
          Navigator.pop(context);
          _performAction(booking['id'], booking['status']);
        },
        onCancel: () {
          Navigator.pop(context);
          _showCancelDialog(booking['id']);
        },
        onRecordPayment: () {
          Navigator.pop(context);
          _showPaymentDialog(booking['id'], booking['total_due'] ?? 0);
        },
      ),
    );
  }

  void _showCancelDialog(int bookingId) {
    final controller = TextEditingController();
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Cancel Booking'),
        content: TextField(
          controller: controller,
          decoration: const InputDecoration(
            labelText: 'Reason for cancellation',
            border: OutlineInputBorder(),
          ),
          maxLines: 3,
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context), child: const Text('Close')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: Colors.red, foregroundColor: Colors.white),
            onPressed: () async {
              if (controller.text.isEmpty) return;
              try {
                await _api.post('/features/resort/bookings/cancel/$bookingId', {
                  'cancellation_reason': controller.text,
                });
                if (context.mounted) {
                  Navigator.pop(context);
                  _fetchBookings();
                  ScaffoldMessenger.of(this.context).showSnackBar(
                    const SnackBar(content: Text('Booking cancelled'), backgroundColor: Colors.red),
                  );
                }
              } catch (e) {
                if (context.mounted) {
                  ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                }
              }
            },
            child: const Text('Cancel Booking'),
          ),
        ],
      ),
    );
  }

  void _showPaymentDialog(int bookingId, dynamic dueAmount) {
    final controller = TextEditingController(text: dueAmount.toString());
    String method = 'cash';
    showDialog(
      context: context,
      builder: (context) => StatefulBuilder(
        builder: (context, setDialogState) => AlertDialog(
          title: const Text('Record Payment'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              TextField(
                controller: controller,
                decoration: const InputDecoration(labelText: 'Amount', border: OutlineInputBorder()),
                keyboardType: TextInputType.number,
              ),
              const SizedBox(height: 12),
              DropdownButtonFormField<String>(
                value: method,
                decoration: const InputDecoration(labelText: 'Method', border: OutlineInputBorder()),
                items: const [
                  DropdownMenuItem(value: 'cash', child: Text('Cash')),
                  DropdownMenuItem(value: 'bank_transfer', child: Text('Bank Transfer')),
                ],
                onChanged: (v) => setDialogState(() => method = v!),
              ),
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(context), child: const Text('Close')),
            ElevatedButton(
              onPressed: () async {
                try {
                  await _api.post('/features/resort/bookings/payment/$bookingId', {
                    'amount': double.tryParse(controller.text) ?? 0,
                    'payment_method': method,
                  });
                  if (context.mounted) {
                    Navigator.pop(context);
                    _fetchBookings();
                    ScaffoldMessenger.of(this.context).showSnackBar(
                      const SnackBar(content: Text('Payment recorded'), backgroundColor: Colors.green),
                    );
                  }
                } catch (e) {
                  if (context.mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                  }
                }
              },
              child: const Text('Record'),
            ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final filterTitle = _activeFilter.isNotEmpty
        ? '${_activeFilter[0].toUpperCase()}${_activeFilter.substring(1)} Resort Bookings'
        : 'All Resort Bookings';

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
                Text(filterTitle, style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                IconButton(icon: const Icon(Icons.refresh), onPressed: _fetchBookings),
              ],
            ),
            // Filter chips
            if (_activeFilter.isEmpty)
              Padding(
                padding: const EdgeInsets.symmetric(vertical: 8.0),
                child: Wrap(
                  spacing: 8,
                  children: ['', 'active', 'pending', 'today', 'completed', 'cancelled'].map((f) {
                    return ChoiceChip(
                      label: Text(f.isEmpty ? 'All' : f[0].toUpperCase() + f.substring(1)),
                      selected: _activeFilter == f,
                      onSelected: (selected) {
                        setState(() => _activeFilter = f);
                        _fetchBookings();
                      },
                    );
                  }).toList(),
                ),
              ),
            const SizedBox(height: 8),
            Expanded(
              child: Card(
                child: _bookings.isEmpty
                    ? const Center(child: Text('No bookings found.'))
                    : ListView.separated(
                        itemCount: _bookings.length,
                        separatorBuilder: (_, __) => const Divider(height: 1),
                        itemBuilder: (context, index) {
                          final b = _bookings[index];
                          final status = b['status'] as int? ?? 0;
                          final statusLabel = b['status_label'] ?? 'Unknown';
                          final nextAction = _getNextAction(status);

                          return ListTile(
                            leading: CircleAvatar(
                              backgroundColor: _getStatusColor(status).withOpacity(0.15),
                              child: Icon(_getStatusIcon(status), color: _getStatusColor(status)),
                            ),
                            title: Text('${b['booking_number']} — ${b['guest_name'] ?? 'Guest'}'),
                            subtitle: Text(
                              '${b['package_name'] ?? ''} • ${b['date'] ?? ''} • ₹${b['total_amount'] ?? 0}',
                            ),
                            trailing: Row(
                              mainAxisSize: MainAxisSize.min,
                              children: [
                                Chip(
                                  label: Text(statusLabel, style: const TextStyle(color: Colors.white, fontSize: 10)),
                                  backgroundColor: _getStatusColor(status),
                                  padding: EdgeInsets.zero,
                                  materialTapTargetSize: MaterialTapTargetSize.shrinkWrap,
                                ),
                                if (nextAction != null) ...[
                                  const SizedBox(width: 4),
                                  IconButton(
                                    icon: const Icon(Icons.check, color: Colors.green, size: 20),
                                    tooltip: nextAction,
                                    onPressed: () => _performAction(b['id'], status),
                                  ),
                                ],
                              ],
                            ),
                            onTap: () => _showBookingDetail(b),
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

class _BookingDetailSheet extends StatelessWidget {
  final dynamic booking;
  final VoidCallback onAction;
  final VoidCallback onCancel;
  final VoidCallback onRecordPayment;

  const _BookingDetailSheet({
    required this.booking,
    required this.onAction,
    required this.onCancel,
    required this.onRecordPayment,
  });

  @override
  Widget build(BuildContext context) {
    final status = booking['status'] as int? ?? 0;
    final isOvernight = booking['package_type'] == 'overnight';

    String? nextActionLabel;
    switch (status) {
      case 0: nextActionLabel = 'Confirm Booking'; break;
      case 1: nextActionLabel = isOvernight ? 'Check In Guest' : 'Mark Guest Arrived'; break;
      case 2: nextActionLabel = isOvernight ? 'Check Out Guest' : 'Complete Experience'; break;
    }

    return Container(
      padding: const EdgeInsets.all(24),
      height: MediaQuery.of(context).size.height * 0.8,
      child: SingleChildScrollView(
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text('#${booking['booking_number']}', style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold)),
                IconButton(icon: const Icon(Icons.close), onPressed: () => Navigator.pop(context)),
              ],
            ),
            const Divider(),
            _infoRow('Guest', booking['guest_name'] ?? 'Guest'),
            if (booking['guest_phone'] != null) _infoRow('Phone', booking['guest_phone']),
            _infoRow('Package', '${booking['package_name'] ?? 'N/A'} (${booking['package_type'] ?? ''})'),
            _infoRow('Date', '${booking['date'] ?? ''} ${booking['checkout_date'] != null ? '→ ${booking['checkout_date']}' : ''}'),
            _infoRow('Guests', '${booking['total_adults'] ?? 0} Adults, ${booking['total_kids'] ?? 0} Kids'),
            const Divider(),
            _infoRow('Total', '₹${booking['total_amount'] ?? 0}'),
            _infoRow('Paid', '₹${booking['paid_amount'] ?? 0}', valueColor: Colors.green),
            _infoRow('Due', '₹${booking['total_due'] ?? 0}', valueColor: Colors.red),
            _infoRow('Method', (booking['payment_method'] ?? 'N/A').toString().toUpperCase()),
            _infoRow('Payment', (booking['payment_status'] ?? 'unpaid').toString().toUpperCase()),
            const Divider(),
            _infoRow('Status', booking['status_label'] ?? 'Unknown'),
            if (booking['arrived_at'] != null) _infoRow(isOvernight ? 'Checked In' : 'Arrived', booking['arrived_at']),
            if (booking['completed_at'] != null) _infoRow(isOvernight ? 'Checked Out' : 'Completed', booking['completed_at']),
            if (booking['notes'] != null) _infoRow('Notes', booking['notes']),
            if (booking['cancellation_reason'] != null)
              _infoRow('Cancel Reason', booking['cancellation_reason'], valueColor: Colors.red),
            const SizedBox(height: 20),
            // Action Buttons
            if (nextActionLabel != null)
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.blue,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.all(16),
                  ),
                  icon: const Icon(Icons.check_circle),
                  label: Text(nextActionLabel),
                  onPressed: onAction,
                ),
              ),
            if ((booking['total_due'] ?? 0) > 0 && status != 4) ...[
              const SizedBox(height: 8),
              SizedBox(
                width: double.infinity,
                child: OutlinedButton.icon(
                  icon: const Icon(Icons.payment),
                  label: const Text('Record Payment'),
                  onPressed: onRecordPayment,
                ),
              ),
            ],
            if (status == 0 || status == 1) ...[
              const SizedBox(height: 8),
              SizedBox(
                width: double.infinity,
                child: OutlinedButton.icon(
                  style: OutlinedButton.styleFrom(foregroundColor: Colors.red),
                  icon: const Icon(Icons.cancel),
                  label: const Text('Cancel Booking'),
                  onPressed: onCancel,
                ),
              ),
            ],
          ],
        ),
      ),
    );
  }

  Widget _infoRow(String label, String value, {Color? valueColor}) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label, style: const TextStyle(color: Colors.grey)),
          Flexible(child: Text(value, style: TextStyle(fontWeight: FontWeight.w600, color: valueColor), textAlign: TextAlign.right)),
        ],
      ),
    );
  }
}
