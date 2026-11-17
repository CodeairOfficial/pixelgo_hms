import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class AddServiceScreen extends StatefulWidget {
  const AddServiceScreen({super.key});

  @override
  State<AddServiceScreen> createState() => _AddServiceScreenState();
}

class _AddServiceScreenState extends State<AddServiceScreen> {
  final ApiClient _api = ApiClient();
  final _formKey = GlobalKey<FormState>();
  bool _isLoading = true;
  bool _isSaving = false;
  List<dynamic> _extraServices = [];
  final Map<int, int> _selectedServices = {}; // serviceId -> qty

  final _roomNumberCtrl = TextEditingController();
  DateTime _serviceDate = DateTime.now();

  @override
  void initState() {
    super.initState();
    _fetchServices();
  }

  @override
  void dispose() {
    _roomNumberCtrl.dispose();
    super.dispose();
  }

  Future<void> _fetchServices() async {
    try {
      final response = await _api.get('/premium-service/add-new');
      if (mounted) {
        setState(() {
          _extraServices = response['extraServices'] ?? [];
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
        setState(() => _isLoading = false);
      }
    }
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    if (_selectedServices.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Please select at least one service')),
      );
      return;
    }

    final services = <int>[];
    final qtys = <int>[];
    _selectedServices.forEach((serviceId, qty) {
      if (qty > 0) {
        services.add(serviceId);
        qtys.add(qty);
      }
    });

    if (services.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Please add quantity for services')),
      );
      return;
    }

    setState(() => _isSaving = true);
    try {
      final mm = _serviceDate.month.toString().padLeft(2, '0');
      final dd = _serviceDate.day.toString().padLeft(2, '0');
      await _api.post('/premium-service/add', {
        'room_number': _roomNumberCtrl.text.trim(),
        'service_date': '${_serviceDate.year}-$mm-$dd',
        'services': services,
        'qty': qtys,
      });
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Premium service added successfully'), backgroundColor: MistralColors.green),
        );
        Navigator.of(context).pop(true);
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: $e'), backgroundColor: MistralColors.red),
        );
      }
    } finally {
      if (mounted) setState(() => _isSaving = false);
    }
  }

  String _ymd(DateTime d) {
    final mm = d.month.toString().padLeft(2, '0');
    final dd = d.day.toString().padLeft(2, '0');
    return '${d.year}-$mm-$dd';
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Scaffold(body: Center(child: CircularProgressIndicator()));

    return Scaffold(
      appBar: AppBar(title: const Text('Add Premium Service')),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            TextFormField(
              controller: _roomNumberCtrl,
              decoration: const InputDecoration(
                labelText: 'Room Number *',
                hintText: 'Enter room number',
                border: OutlineInputBorder(),
              ),
              validator: (v) => (v == null || v.trim().isEmpty) ? 'Room number is required' : null,
            ),
            const SizedBox(height: 16),
            ListTile(
              title: const Text('Service Date'),
              subtitle: Text(_ymd(_serviceDate)),
              trailing: const Icon(Icons.calendar_today),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
              tileColor: Theme.of(context).colorScheme.surfaceVariant.withOpacity(0.3),
              onTap: () async {
                final picked = await showDatePicker(
                  context: context,
                  initialDate: _serviceDate,
                  firstDate: DateTime.now().subtract(const Duration(days: 30)),
                  lastDate: DateTime.now(),
                );
                if (picked != null) setState(() => _serviceDate = picked);
              },
            ),
            const SizedBox(height: 20),
            Text('Services', style: Theme.of(context).textTheme.titleMedium?.copyWith(fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            if (_extraServices.isEmpty)
              const Card(child: Padding(padding: EdgeInsets.all(24), child: Center(child: Text('No extra services available'))))
            else
              ..._extraServices.map((service) {
                final id = service['id'] as int;
                final name = service['name'] ?? 'Service #$id';
                final cost = double.tryParse(service['cost']?.toString() ?? '0') ?? 0;
                final currentQty = _selectedServices[id] ?? 0;

                return Card(
                  margin: const EdgeInsets.only(bottom: 8),
                  child: Padding(
                    padding: const EdgeInsets.all(12),
                    child: Row(
                      children: [
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(name, style: const TextStyle(fontWeight: FontWeight.w600)),
                              Text('₹${cost.toStringAsFixed(2)} per unit', style: const TextStyle(color: MistralColors.muted, fontSize: 13)),
                            ],
                          ),
                        ),
                        if (currentQty > 0)
                          IconButton(
                            icon: const Icon(Icons.remove_circle_outline, color: MistralColors.red),
                            onPressed: () => setState(() {
                              if (currentQty <= 1) {
                                _selectedServices.remove(id);
                              } else {
                                _selectedServices[id] = currentQty - 1;
                              }
                            }),
                          ),
                        Text(currentQty > 0 ? '$currentQty' : '0', style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                        IconButton(
                          icon: const Icon(Icons.add_circle_outline, color: MistralColors.green),
                          onPressed: () => setState(() => _selectedServices[id] = currentQty + 1),
                        ),
                      ],
                    ),
                  ),
                );
              }),
            const SizedBox(height: 24),
            SizedBox(
              height: 48,
              child: ElevatedButton.icon(
                icon: _isSaving
                    ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                    : const Icon(Icons.add),
                label: Text(_isSaving ? 'Adding...' : 'Add Services'),
                onPressed: _isSaving ? null : _submit,
              ),
            ),
          ],
        ),
      ),
    );
  }
}
