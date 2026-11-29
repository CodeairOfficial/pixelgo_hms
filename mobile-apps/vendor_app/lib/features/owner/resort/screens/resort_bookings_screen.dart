import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/razorpay_service.dart';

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
  List<dynamic> _packages = [];
  String _activeFilter = '';

  @override
  void initState() {
    super.initState();
    _activeFilter = widget.filter;
    _fetchBookings();
    _fetchPackages();
  }

  Future<void> _fetchPackages() async {
    try {
      final response = await _api.get('/features/resort/packages');
      if (mounted) {
        setState(() {
          _packages = (response['packages'] as List?)
                  ?.where((p) => p['status'] == 1)
                  .toList() ??
              [];
        });
      }
    } catch (_) {
      // non-fatal — booking list still works without packages
    }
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
      case 0: return MistralColors.orange;      // Pending
      case 1: return MistralColors.blue;        // Confirmed
      case 2: return MistralColors.green;        // Checked In
      case 3: return MistralColors.green;       // Completed
      case 4: return MistralColors.red;         // Cancelled
      case 5: return MistralColors.blue;      // No Show
      case 6: return MistralColors.blue;  // Refunded
      default: return MistralColors.muted;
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
          SnackBar(content: Text('Booking ${action}ed successfully'), backgroundColor: MistralColors.green),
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
            style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red, foregroundColor: Colors.white),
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
                    const SnackBar(content: Text('Booking cancelled'), backgroundColor: MistralColors.red),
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
                  DropdownMenuItem(value: 'razorpay', child: Text('Razorpay (online)')),
                  DropdownMenuItem(value: 'cash', child: Text('Cash')),
                  DropdownMenuItem(value: 'bank_transfer', child: Text('Bank Transfer')),
                ],
                onChanged: (v) => setDialogState(() => method = v!),
              ),
              if (method == 'razorpay') ...[
                const SizedBox(height: 8),
                const Text(
                  'Razorpay will create an online order routed through the platform with commission split to your linked account.',
                  style: TextStyle(fontSize: 12, color: MistralColors.muted),
                ),
              ],
            ],
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(context), child: const Text('Close')),
            ElevatedButton(
              onPressed: () async {
                final amount = double.tryParse(controller.text) ?? 0;
                if (method == 'razorpay') {
                  Navigator.pop(context);
                  await _initiateRazorpay(bookingId);
                  return;
                }
                try {
                  await _api.post('/features/resort/bookings/payment/$bookingId', {
                    'amount': amount,
                    'payment_method': method,
                  });
                  if (context.mounted) {
                    Navigator.pop(context);
                    _fetchBookings();
                    ScaffoldMessenger.of(this.context).showSnackBar(
                      const SnackBar(content: Text('Payment recorded'), backgroundColor: MistralColors.green),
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

  Future<void> _initiateRazorpay(int bookingId) async {
    Map<String, dynamic>? rp;
    try {
      final response = await _api.post('/features/resort/bookings/razorpay/initiate/$bookingId', {});
      rp = response['razorpay'] != null
          ? Map<String, dynamic>.from(response['razorpay'])
          : null;
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Razorpay error: $e')));
      }
      return;
    }
    if (rp == null) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Razorpay initiation failed: missing payload')),
        );
      }
      return;
    }
    await _launchRazorpayCheckout(bookingId, rp);
  }

  /// Open native Razorpay checkout, then POST signature back for verification.
  Future<void> _launchRazorpayCheckout(int bookingId, Map<String, dynamic> rp) async {
    if (rp['vendor_linked'] == false) {
      final proceed = await showDialog<bool>(
        context: context,
        builder: (ctx) => AlertDialog(
          title: const Text('Razorpay KYC pending'),
          content: const Text(
            'You haven\'t linked a Razorpay account yet, so this payment will '
            'land in the platform account until your KYC is complete. '
            'Continue anyway?',
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
            ElevatedButton(onPressed: () => Navigator.pop(ctx, true), child: const Text('Continue')),
          ],
        ),
      );
      if (proceed != true || !mounted) return;
    }

    final result = await RazorpayService.launchOnce(
      key: rp['key']?.toString() ?? '',
      orderId: rp['order_id']?.toString() ?? '',
      amountInPaise: (rp['amount_paise'] is int)
          ? rp['amount_paise'] as int
          : int.tryParse(rp['amount_paise']?.toString() ?? '') ??
              (((rp['amount'] as num?) ?? 0) * 100).toInt(),
      currency: rp['currency']?.toString() ?? 'INR',
      name: 'Resort Booking',
      description: rp['description']?.toString() ?? 'Resort booking payment',
      notes: {
        'resort_booking_id': bookingId,
      },
    );

    if (!mounted) return;

    switch (result.status) {
      case RazorpayResultStatus.success:
        try {
          await _api.post('/features/resort/bookings/razorpay/verify/$bookingId', {
            'razorpay_order_id': result.orderId,
            'razorpay_payment_id': result.paymentId,
            'razorpay_signature': result.signature,
          });
          if (!mounted) return;
          _fetchBookings();
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text('Payment verified — booking confirmed'),
              backgroundColor: MistralColors.green,
            ),
          );
        } catch (e) {
          if (!mounted) return;
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text('Verification failed: $e')),
          );
        }
        break;
      case RazorpayResultStatus.failure:
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Payment failed: ${result.errorMessage ?? "cancelled"}'),
            backgroundColor: MistralColors.red,
          ),
        );
        break;
      case RazorpayResultStatus.externalWallet:
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('External wallet selected: ${result.walletName ?? ""}')),
        );
        break;
    }
  }

  void _showCreateBookingForm() {
    if (_packages.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Add an active resort package first.')),
      );
      return;
    }
    final guestNameCtrl = TextEditingController();
    final guestPhoneCtrl = TextEditingController();
    final guestEmailCtrl = TextEditingController();
    final notesCtrl = TextEditingController();
    final adultsCtrl = TextEditingController(text: '1');
    final kidsCtrl = TextEditingController(text: '0');
    final paidCtrl = TextEditingController(text: '0');
    DateTime date = DateTime.now();
    DateTime? checkoutDate;
    int packageId = _packages.first['id'];
    String paymentMethod = 'cash';

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) => StatefulBuilder(
        builder: (context, setSheetState) {
          final selectedPkg = _packages.firstWhere(
            (p) => p['id'] == packageId,
            orElse: () => _packages.first,
          );
          final isOvernight = selectedPkg['type'] == 'overnight';
          return Padding(
            padding: EdgeInsets.only(
              left: 16,
              right: 16,
              top: 16,
              bottom: 16 + MediaQuery.of(context).viewInsets.bottom,
            ),
            child: SingleChildScrollView(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('New Resort Booking',
                      style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 12),
                  DropdownButtonFormField<int>(
                    value: packageId,
                    decoration: const InputDecoration(
                      labelText: 'Package',
                      border: OutlineInputBorder(),
                    ),
                    items: _packages
                        .map<DropdownMenuItem<int>>((p) => DropdownMenuItem<int>(
                              value: p['id'] as int,
                              child: Text(
                                '${p['name']} • ${p['type'] == 'overnight' ? 'Overnight' : 'Day'} • ₹${p['price']}',
                                overflow: TextOverflow.ellipsis,
                              ),
                            ))
                        .toList(),
                    onChanged: (v) => setSheetState(() => packageId = v!),
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      Expanded(
                        child: InkWell(
                          onTap: () async {
                            final picked = await showDatePicker(
                              context: context,
                              initialDate: date,
                              firstDate: DateTime.now().subtract(const Duration(days: 1)),
                              lastDate: DateTime.now().add(const Duration(days: 365)),
                            );
                            if (picked != null) setSheetState(() => date = picked);
                          },
                          child: InputDecorator(
                            decoration: const InputDecoration(
                              labelText: 'Date',
                              border: OutlineInputBorder(),
                            ),
                            child: Text(
                              '${date.year}-${date.month.toString().padLeft(2, '0')}-${date.day.toString().padLeft(2, '0')}',
                            ),
                          ),
                        ),
                      ),
                      if (isOvernight) ...[
                        const SizedBox(width: 8),
                        Expanded(
                          child: InkWell(
                            onTap: () async {
                              final picked = await showDatePicker(
                                context: context,
                                initialDate: checkoutDate ?? date.add(const Duration(days: 1)),
                                firstDate: date,
                                lastDate: date.add(const Duration(days: 30)),
                              );
                              if (picked != null) setSheetState(() => checkoutDate = picked);
                            },
                            child: InputDecorator(
                              decoration: const InputDecoration(
                                labelText: 'Checkout',
                                border: OutlineInputBorder(),
                              ),
                              child: Text(
                                checkoutDate == null
                                    ? 'Pick'
                                    : '${checkoutDate!.year}-${checkoutDate!.month.toString().padLeft(2, '0')}-${checkoutDate!.day.toString().padLeft(2, '0')}',
                              ),
                            ),
                          ),
                        ),
                      ],
                    ],
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      Expanded(
                        child: TextField(
                          controller: adultsCtrl,
                          keyboardType: TextInputType.number,
                          decoration: const InputDecoration(
                            labelText: 'Adults',
                            border: OutlineInputBorder(),
                          ),
                        ),
                      ),
                      const SizedBox(width: 8),
                      Expanded(
                        child: TextField(
                          controller: kidsCtrl,
                          keyboardType: TextInputType.number,
                          decoration: const InputDecoration(
                            labelText: 'Kids',
                            border: OutlineInputBorder(),
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  TextField(
                    controller: guestNameCtrl,
                    decoration: const InputDecoration(
                      labelText: 'Guest name',
                      border: OutlineInputBorder(),
                    ),
                  ),
                  const SizedBox(height: 8),
                  TextField(
                    controller: guestPhoneCtrl,
                    keyboardType: TextInputType.phone,
                    decoration: const InputDecoration(
                      labelText: 'Guest phone',
                      border: OutlineInputBorder(),
                    ),
                  ),
                  const SizedBox(height: 8),
                  TextField(
                    controller: guestEmailCtrl,
                    keyboardType: TextInputType.emailAddress,
                    decoration: const InputDecoration(
                      labelText: 'Guest email',
                      border: OutlineInputBorder(),
                    ),
                  ),
                  const SizedBox(height: 12),
                  DropdownButtonFormField<String>(
                    value: paymentMethod,
                    decoration: const InputDecoration(
                      labelText: 'Payment method',
                      border: OutlineInputBorder(),
                    ),
                    items: const [
                      DropdownMenuItem(value: 'razorpay', child: Text('Razorpay (online split)')),
                      DropdownMenuItem(value: 'cash', child: Text('Cash')),
                      DropdownMenuItem(value: 'bank_transfer', child: Text('Bank Transfer')),
                    ],
                    onChanged: (v) => setSheetState(() => paymentMethod = v!),
                  ),
                  const SizedBox(height: 12),
                  TextField(
                    controller: paidCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(
                      labelText: 'Paid amount upfront (0 for unpaid)',
                      border: OutlineInputBorder(),
                    ),
                  ),
                  const SizedBox(height: 12),
                  TextField(
                    controller: notesCtrl,
                    maxLines: 2,
                    decoration: const InputDecoration(
                      labelText: 'Notes',
                      border: OutlineInputBorder(),
                    ),
                  ),
                  const SizedBox(height: 16),
                  Row(
                    children: [
                      Expanded(
                        child: TextButton(
                          onPressed: () => Navigator.pop(context),
                          child: const Text('Cancel'),
                        ),
                      ),
                      const SizedBox(width: 8),
                      Expanded(
                        child: ElevatedButton(
                          onPressed: () async {
                            final adults = int.tryParse(adultsCtrl.text) ?? 0;
                            if (adults < 1) {
                              ScaffoldMessenger.of(context).showSnackBar(
                                const SnackBar(content: Text('At least 1 adult required.')),
                              );
                              return;
                            }
                            if (isOvernight && checkoutDate == null) {
                              ScaffoldMessenger.of(context).showSnackBar(
                                const SnackBar(content: Text('Pick a checkout date for overnight stay.')),
                              );
                              return;
                            }
                            try {
                              final body = <String, dynamic>{
                                'resort_package_id': packageId,
                                'date':
                                    '${date.year}-${date.month.toString().padLeft(2, '0')}-${date.day.toString().padLeft(2, '0')}',
                                'total_adults': adults,
                                'total_kids': int.tryParse(kidsCtrl.text) ?? 0,
                                'payment_method': paymentMethod,
                                'guest_name': guestNameCtrl.text,
                                'guest_phone': guestPhoneCtrl.text,
                                'guest_email': guestEmailCtrl.text,
                                'notes': notesCtrl.text,
                                'paid_amount': double.tryParse(paidCtrl.text) ?? 0,
                              };
                              if (isOvernight && checkoutDate != null) {
                                body['checkout_date'] =
                                    '${checkoutDate!.year}-${checkoutDate!.month.toString().padLeft(2, '0')}-${checkoutDate!.day.toString().padLeft(2, '0')}';
                              }
                              final res = await _api.post('/features/resort/bookings/store', body);
                              if (!context.mounted) return;
                              Navigator.pop(context);
                              _fetchBookings();
                              ScaffoldMessenger.of(this.context).showSnackBar(
                                SnackBar(
                                  content: Text('Booking created: ${res['booking_number'] ?? ''}'),
                                  backgroundColor: MistralColors.green,
                                ),
                              );
                              if (paymentMethod == 'razorpay' && res['razorpay'] != null) {
                                final bookingId = res['booking_id'] is int
                                    ? res['booking_id'] as int
                                    : int.tryParse(res['booking_id'].toString()) ?? 0;
                                await _launchRazorpayCheckout(
                                  bookingId,
                                  Map<String, dynamic>.from(res['razorpay']),
                                );
                              } else if (paymentMethod == 'razorpay' &&
                                  res['razorpay_error'] != null) {
                                ScaffoldMessenger.of(this.context).showSnackBar(
                                  SnackBar(
                                    content: Text('Razorpay: ${res['razorpay_error']}'),
                                    backgroundColor: MistralColors.orange,
                                  ),
                                );
                              }
                            } catch (e) {
                              if (context.mounted) {
                                ScaffoldMessenger.of(context).showSnackBar(
                                  SnackBar(content: Text('Error: $e')),
                                );
                              }
                            }
                          },
                          child: const Text('Create'),
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final filterTitle = _activeFilter.isNotEmpty
        ? '${_activeFilter[0].toUpperCase()}${_activeFilter.substring(1)} Resort Bookings'
        : 'All Resort Bookings';

    if (_isLoading) return const Center(child: CircularProgressIndicator());

    final isNarrow = MediaQuery.of(context).size.width < 480;

    return Scaffold(
      floatingActionButton: FloatingActionButton.extended(
        onPressed: _showCreateBookingForm,
        icon: const Icon(Icons.add),
        label: const Text('New Booking'),
      ),
      body: Padding(
        padding: EdgeInsets.all(isNarrow ? 12.0 : 24.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Expanded(
                  child: Text(
                    filterTitle,
                    style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold),
                    overflow: TextOverflow.ellipsis,
                  ),
                ),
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
                                  label: Text(statusLabel, style: const TextStyle(color: MistralColors.ink, fontSize: 10)),
                                  backgroundColor: _getStatusColor(status),
                                  padding: EdgeInsets.zero,
                                  materialTapTargetSize: MaterialTapTargetSize.shrinkWrap,
                                ),
                                if (nextAction != null) ...[
                                  const SizedBox(width: 4),
                                  IconButton(
                                    icon: const Icon(Icons.check, color: MistralColors.green, size: 20),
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
            _infoRow('Paid', '₹${booking['paid_amount'] ?? 0}', valueColor: MistralColors.green),
            _infoRow('Due', '₹${booking['total_due'] ?? 0}', valueColor: MistralColors.red),
            _infoRow('Method', (booking['payment_method'] ?? 'N/A').toString().toUpperCase()),
            _infoRow('Payment', (booking['payment_status'] ?? 'unpaid').toString().toUpperCase()),
            const Divider(),
            _infoRow('Status', booking['status_label'] ?? 'Unknown'),
            if (booking['arrived_at'] != null) _infoRow(isOvernight ? 'Checked In' : 'Arrived', booking['arrived_at']),
            if (booking['completed_at'] != null) _infoRow(isOvernight ? 'Checked Out' : 'Completed', booking['completed_at']),
            if (booking['notes'] != null) _infoRow('Notes', booking['notes']),
            if (booking['cancellation_reason'] != null)
              _infoRow('Cancel Reason', booking['cancellation_reason'], valueColor: MistralColors.red),
            const SizedBox(height: 20),
            // Action Buttons
            if (nextActionLabel != null)
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  style: ElevatedButton.styleFrom(
                    backgroundColor: MistralColors.blue,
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
                  style: OutlinedButton.styleFrom(foregroundColor: MistralColors.red),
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
          Text(label, style: const TextStyle(color: MistralColors.muted)),
          Flexible(child: Text(value, style: TextStyle(fontWeight: FontWeight.w600, color: valueColor), textAlign: TextAlign.right)),
        ],
      ),
    );
  }
}
