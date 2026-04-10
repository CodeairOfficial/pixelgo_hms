import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class PaymentGatewayScreen extends StatefulWidget {
  const PaymentGatewayScreen({super.key});

  @override
  State<PaymentGatewayScreen> createState() => _PaymentGatewayScreenState();
}

class _PaymentGatewayScreenState extends State<PaymentGatewayScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  Map<String, dynamic> _gateways = {};

  final List<Map<String, dynamic>> _availableGateways = [
    {'key': 'payu', 'title': 'PayU', 'fields': ['merchant_key', 'merchant_salt']},
    {'key': 'cashfree', 'title': 'Cashfree', 'fields': ['app_id', 'secret_key']},
    {'key': 'phonepe', 'title': 'PhonePe', 'fields': ['merchant_id', 'salt_key', 'salt_index']},
    {'key': 'paytm', 'title': 'Paytm', 'fields': ['merchant_id', 'merchant_key', 'website', 'industry_type']},
    {'key': 'ccavenue', 'title': 'CCAvenue', 'fields': ['merchant_id', 'access_code', 'working_key']},
    {'key': 'gokwik', 'title': 'GoKwik', 'fields': ['app_id', 'app_secret']},
    {'key': 'upi', 'title': 'UPI (Intent & QR)', 'fields': ['upi_id', 'merchant_name']},
    {'key': 'bank_transfer', 'title': 'Direct Bank Transfer', 'fields': ['account_name', 'account_number', 'ifsc_code', 'bank_name', 'branch_name']},
  ];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    try {
      final res = await _api.get('/payment-gateways');
      setState(() {
        _gateways = res['gateways'] ?? {};
        _loading = false;
      });
    } catch (e) {
      setState(() => _loading = false);
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  Future<void> _update(String gatewayKey, Map<String, String> credentials, bool isActive) async {
    setState(() => _loading = true);
    try {
      await _api.post('/payment-gateways/update', {
        'gateway_name': gatewayKey,
        'credentials': credentials,
        'is_active': isActive,
      });
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Updated successfully')));
      _fetch();
    } catch (e) {
      setState(() => _loading = false);
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Payment Gateways')),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: _availableGateways.length,
              itemBuilder: (context, index) {
                final gw = _availableGateways[index];
                final gwData = _gateways[gw['key']] ?? {};
                final credentials = gwData['credentials'] ?? {};
                final isActive = gwData['is_active'] == 1;

                return Card(
                  margin: const EdgeInsets.only(bottom: 16),
                  child: ExpansionTile(
                    title: Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text(gw['title'], style: const TextStyle(fontWeight: FontWeight.bold)),
                        Chip(
                          label: Text(isActive ? 'Active' : 'Inactive'),
                          backgroundColor: isActive ? Colors.green.shade100 : Colors.grey.shade200,
                        )
                      ],
                    ),
                    children: [
                      Padding(
                        padding: const EdgeInsets.all(16.0),
                        child: _GatewayForm(
                          gateway: gw,
                          initialCredentials: Map<String, String>.from(credentials),
                          initialActive: isActive,
                          onSave: (creds, active) => _update(gw['key'], creds, active),
                        ),
                      )
                    ],
                  ),
                );
              },
            ),
    );
  }
}

class _GatewayForm extends StatefulWidget {
  final Map<String, dynamic> gateway;
  final Map<String, String> initialCredentials;
  final bool initialActive;
  final Function(Map<String, String>, bool) onSave;

  const _GatewayForm({
    required this.gateway,
    required this.initialCredentials,
    required this.initialActive,
    required this.onSave,
  });

  @override
  State<_GatewayForm> createState() => _GatewayFormState();
}

class _GatewayFormState extends State<_GatewayForm> {
  late Map<String, TextEditingController> _controllers;
  late bool _isActive;

  @override
  void initState() {
    super.initState();
    _isActive = widget.initialActive;
    _controllers = {};
    for (String field in widget.gateway['fields']) {
      _controllers[field] = TextEditingController(text: widget.initialCredentials[field] ?? '');
    }
  }

  @override
  void dispose() {
    for (var c in _controllers.values) {
      c.dispose();
    }
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        ...widget.gateway['fields'].map<Widget>((field) {
          return Padding(
            padding: const EdgeInsets.only(bottom: 12.0),
            child: TextField(
              controller: _controllers[field],
              decoration: InputDecoration(
                labelText: field.replaceAll('_', ' ').toUpperCase(),
                border: const OutlineInputBorder(),
              ),
            ),
          );
        }).toList(),
        SwitchListTile(
          title: const Text('Enable Gateway'),
          value: _isActive,
          onChanged: (val) => setState(() => _isActive = val),
        ),
        const SizedBox(height: 16),
        SizedBox(
          width: double.infinity,
          child: ElevatedButton(
            onPressed: () {
              Map<String, String> creds = {};
              _controllers.forEach((k, v) => creds[k] = v.text);
              widget.onSave(creds, _isActive);
            },
            child: const Text('Save Configuration'),
          ),
        )
      ],
    );
  }
}
