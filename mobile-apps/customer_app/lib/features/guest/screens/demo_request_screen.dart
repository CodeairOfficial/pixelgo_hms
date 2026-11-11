import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';

/// "List your property" — posts to the real backend demo-request API
/// (POST /api/demo-request, mirrors the web POST /demo-request). The
/// request lands in the demo_requests table (status Unread) and the
/// admin inbox. Public: no login needed, a property owner may not
/// have an account yet. Same fields/validation as the web form.
class DemoRequestScreen extends StatefulWidget {
  const DemoRequestScreen({super.key});

  @override
  State<DemoRequestScreen> createState() => _DemoRequestScreenState();
}

class _DemoRequestScreenState extends State<DemoRequestScreen> {
  final _formKey = GlobalKey<FormState>();
  final _nameCtrl = TextEditingController();
  final _phoneCtrl = TextEditingController();
  final _propertyCtrl = TextEditingController();
  final _cityCtrl = TextEditingController();
  final _painCtrl = TextEditingController();
  String? _propertyType;
  bool _submitting = false;
  String? _error;

  static const _propertyTypes = [
    'Hotel',
    'Resort',
    'Restaurant',
    'Banquet Hall',
    'Bar',
    'Other',
  ];

  @override
  void dispose() {
    _nameCtrl.dispose();
    _phoneCtrl.dispose();
    _propertyCtrl.dispose();
    _cityCtrl.dispose();
    _painCtrl.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    setState(() {
      _submitting = true;
      _error = null;
    });
    try {
      await ApiClient().postPublic('/api/demo-request', {
        'name': _nameCtrl.text.trim(),
        'phone': _phoneCtrl.text.trim(),
        'property_name': _propertyCtrl.text.trim().isEmpty ? null : _propertyCtrl.text.trim(),
        'property_type': _propertyType == null
            ? null
            : _propertyType!.toLowerCase().replaceAll(' hall', ''),
        'city': _cityCtrl.text.trim().isEmpty ? null : _cityCtrl.text.trim(),
        'biggest_pain': _painCtrl.text.trim().isEmpty ? null : _painCtrl.text.trim(),
      });
      if (!mounted) return;
      showDialog(
        context: context,
        builder: (ctx) => AlertDialog(
          icon: const Icon(Icons.check_circle, color: MistralColors.greenDeep, size: 48),
          title: const Text('Request received'),
          content: const Text(
            'Thank you! Our team will call you shortly to set up your demo.',
          ),
          actions: [
            TextButton(
              onPressed: () {
                Navigator.pop(ctx);
                Navigator.pop(context);
              },
              child: const Text('DONE'),
            ),
          ],
        ),
      );
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString().replaceFirst('Exception: ', '');
      });
    } finally {
      if (mounted) setState(() => _submitting = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(title: const Text('List your property')),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                'Get PixelGo for your business',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.w700, color: MistralColors.ink),
              ),
              const SizedBox(height: 6),
              const Text(
                'Tell us about your property and we will call you to set up a demo of the hotel operations platform.',
                style: TextStyle(color: MistralColors.ink2),
              ),
              const SizedBox(height: 24),
              TextFormField(
                controller: _nameCtrl,
                textInputAction: TextInputAction.next,
                decoration: const InputDecoration(labelText: 'Your name *'),
                validator: (v) => (v == null || v.trim().isEmpty) ? 'Please enter your name' : null,
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: _phoneCtrl,
                keyboardType: TextInputType.phone,
                textInputAction: TextInputAction.next,
                decoration: const InputDecoration(labelText: 'Phone / WhatsApp *'),
                validator: (v) => (v == null || v.trim().isEmpty) ? 'Please enter your phone number' : null,
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: _propertyCtrl,
                textInputAction: TextInputAction.next,
                decoration: const InputDecoration(labelText: 'Property name'),
              ),
              const SizedBox(height: 16),
              DropdownButtonFormField<String>(
                value: _propertyType,
                decoration: const InputDecoration(labelText: 'Property type'),
                items: _propertyTypes
                    .map((t) => DropdownMenuItem(value: t, child: Text(t)))
                    .toList(),
                onChanged: (v) => setState(() => _propertyType = v),
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: _cityCtrl,
                textInputAction: TextInputAction.next,
                decoration: const InputDecoration(labelText: 'City'),
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: _painCtrl,
                maxLines: 3,
                decoration: const InputDecoration(
                  labelText: 'Biggest pain in running your property',
                  alignLabelWithHint: true,
                ),
              ),
              if (_error != null) ...[
                const SizedBox(height: 16),
                Container(
                  width: double.infinity,
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    color: MistralColors.red.withValues(alpha: 0.08),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Text(_error!, style: const TextStyle(color: MistralColors.red)),
                ),
              ],
              const SizedBox(height: 24),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: _submitting ? null : _submit,
                  child: _submitting
                      ? const SizedBox(
                          height: 20,
                          width: 20,
                          child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
                        )
                      : const Text('REQUEST A DEMO'),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
