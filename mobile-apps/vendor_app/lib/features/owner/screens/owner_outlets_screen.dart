import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:provider/provider.dart';
import '../providers/outlet_provider.dart';

class OwnerOutletsScreen extends StatefulWidget {
  const OwnerOutletsScreen({super.key});

  @override
  State<OwnerOutletsScreen> createState() => _OwnerOutletsScreenState();
}

class _OwnerOutletsScreenState extends State<OwnerOutletsScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<OutletProvider>().refreshOutlets();
    });
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<OutletProvider>();

    return Scaffold(
      appBar: AppBar(
        title: const Text('Manage Outlets'),
      ),
      body: provider.loading
          ? const Center(child: CircularProgressIndicator())
          : provider.error != null
              ? Center(
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
                      const SizedBox(height: 12),
                      Text(provider.error!, textAlign: TextAlign.center),
                      const SizedBox(height: 12),
                      ElevatedButton(
                        onPressed: () => provider.refreshOutlets(),
                        child: const Text('Retry'),
                      ),
                    ],
                  ),
                )
              : RefreshIndicator(
                  onRefresh: provider.refreshOutlets,
                  child: provider.outlets.isEmpty
                      ? ListView(
                          children: const [
                            SizedBox(height: 120),
                            Center(child: Text('No outlets yet. Create your first outlet.')),
                          ],
                        )
                      : ListView.separated(
                          padding: const EdgeInsets.all(16),
                          itemCount: provider.outlets.length,
                          separatorBuilder: (_, __) => const SizedBox(height: 8),
                          itemBuilder: (context, i) {
                            final o = provider.outlets[i];
                            final isCurrent = provider.currentOutlet?['id'] == o['id'];
                            return Card(
                              child: ListTile(
                                leading: Icon(_iconForModule(o['module']?.toString() ?? '')),
                                title: Row(
                                  children: [
                                    Expanded(child: Text(o['name']?.toString() ?? 'Unnamed')),
                                    if (o['is_default'] == true || o['is_default'] == 1)
                                      const Padding(
                                        padding: EdgeInsets.only(left: 8),
                                        child: Chip(
                                          label: Text('Default', style: TextStyle(fontSize: 10)),
                                          padding: EdgeInsets.zero,
                                          materialTapTargetSize: MaterialTapTargetSize.shrinkWrap,
                                        ),
                                      ),
                                  ],
                                ),
                                subtitle: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text('${o['module']?.toString() ?? ''} • ${o['city']?.toString() ?? ''}'),
                                    if (o['business_name'] != null && o['business_name'].toString().isNotEmpty)
                                      Text(o['business_name'].toString(), style: const TextStyle(fontSize: 12)),
                                  ],
                                ),
                                trailing: Row(
                                  mainAxisSize: MainAxisSize.min,
                                  children: [
                                    if (!isCurrent)
                                      IconButton(
                                        icon: const Icon(Icons.check_circle_outline),
                                        tooltip: 'Set as active',
                                        onPressed: () => provider.setCurrentOutlet(o),
                                      ),
                                    if (isCurrent)
                                      const Icon(Icons.check_circle, color: MistralColors.green),
                                    IconButton(
                                      icon: const Icon(Icons.edit),
                                      onPressed: () => _showForm(context, outlet: o),
                                    ),
                                    IconButton(
                                      icon: Icon(
                                        (o['is_active'] == true || o['is_active'] == 1)
                                            ? Icons.toggle_on
                                            : Icons.toggle_off,
                                      ),
                                      onPressed: () => provider.toggleOutletStatus(
                                        int.tryParse(o['id'].toString()) ?? 0,
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                            );
                          },
                        ),
                ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => _showForm(context),
        icon: const Icon(Icons.add),
        label: const Text('New Outlet'),
      ),
    );
  }

  IconData _iconForModule(String module) {
    switch (module) {
      case 'hotel':
        return Icons.hotel;
      case 'restaurant':
        return Icons.restaurant;
      case 'bar':
        return Icons.local_bar;
      case 'banquet':
        return Icons.celebration;
      case 'resort':
        return Icons.beach_access;
      default:
        return Icons.business;
    }
  }

  void _showForm(BuildContext context, {Map<String, dynamic>? outlet}) {
    showModalBottomSheet<void>(
      context: context,
      isScrollControlled: true,
      builder: (sheetCtx) => Padding(
        padding: EdgeInsets.only(
          bottom: MediaQuery.of(sheetCtx).viewInsets.bottom,
        ),
        child: _OutletForm(
          existing: outlet,
          onSubmit: (data) async {
            final provider = context.read<OutletProvider>();
            try {
              if (outlet == null) {
                await provider.createOutlet(data);
              } else {
                await provider.updateOutlet(
                  int.tryParse(outlet['id'].toString()) ?? 0,
                  data,
                );
              }
              if (sheetCtx.mounted) Navigator.of(sheetCtx).pop();
            } catch (e) {
              if (sheetCtx.mounted) {
                ScaffoldMessenger.of(sheetCtx).showSnackBar(
                  SnackBar(content: Text(e.toString().replaceFirst('Exception: ', ''))),
                );
              }
            }
          },
        ),
      ),
    );
  }
}

class _OutletForm extends StatefulWidget {
  final Map<String, dynamic>? existing;
  final Future<void> Function(Map<String, dynamic>) onSubmit;

  const _OutletForm({this.existing, required this.onSubmit});

  @override
  State<_OutletForm> createState() => _OutletFormState();
}

class _OutletFormState extends State<_OutletForm> {
  final _formKey = GlobalKey<FormState>();
  late final TextEditingController _name;
  late final TextEditingController _businessName;
  late final TextEditingController _email;
  late final TextEditingController _phone;
  late final TextEditingController _gst;
  late final TextEditingController _city;
  late final TextEditingController _address;
  String _module = 'hotel';
  bool _isDefault = false;
  bool _isActive = true;
  bool _submitting = false;

  @override
  void initState() {
    super.initState();
    final e = widget.existing;
    _name = TextEditingController(text: e?['name']?.toString() ?? '');
    _businessName = TextEditingController(text: e?['business_name']?.toString() ?? '');
    _email = TextEditingController(text: e?['email']?.toString() ?? '');
    _phone = TextEditingController(text: e?['phone']?.toString() ?? '');
    _gst = TextEditingController(text: e?['gst_number']?.toString() ?? '');
    _city = TextEditingController(text: e?['city']?.toString() ?? '');
    _address = TextEditingController(text: e?['address']?.toString() ?? '');
    _module = e?['module']?.toString() ?? 'hotel';
    _isDefault = e?['is_default'] == true || e?['is_default'] == 1;
    _isActive = (e == null) ? true : (e['is_active'] == true || e['is_active'] == 1);
  }

  @override
  void dispose() {
    _name.dispose();
    _businessName.dispose();
    _email.dispose();
    _phone.dispose();
    _gst.dispose();
    _city.dispose();
    _address.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.all(16),
      child: Form(
        key: _formKey,
        child: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              Text(
                widget.existing == null ? 'New Outlet' : 'Edit Outlet',
                style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 12),
              TextFormField(
                controller: _name,
                decoration: const InputDecoration(labelText: 'Outlet Name *'),
                validator: (v) => (v == null || v.trim().isEmpty) ? 'Required' : null,
              ),
              const SizedBox(height: 8),
              DropdownButtonFormField<String>(
                value: _module,
                decoration: const InputDecoration(labelText: 'Module *'),
                items: const [
                  DropdownMenuItem(value: 'hotel', child: Text('Hotel')),
                  DropdownMenuItem(value: 'restaurant', child: Text('Restaurant')),
                  DropdownMenuItem(value: 'bar', child: Text('Bar')),
                  DropdownMenuItem(value: 'banquet', child: Text('Banquet')),
                  DropdownMenuItem(value: 'resort', child: Text('Resort')),
                ],
                onChanged: widget.existing == null
                    ? (v) => setState(() => _module = v ?? 'hotel')
                    : null,
              ),
              const SizedBox(height: 8),
              TextFormField(
                controller: _businessName,
                decoration: const InputDecoration(labelText: 'Business Name'),
              ),
              const SizedBox(height: 8),
              TextFormField(
                controller: _email,
                decoration: const InputDecoration(labelText: 'Email'),
                keyboardType: TextInputType.emailAddress,
              ),
              const SizedBox(height: 8),
              TextFormField(
                controller: _phone,
                decoration: const InputDecoration(labelText: 'Phone'),
                keyboardType: TextInputType.phone,
              ),
              const SizedBox(height: 8),
              TextFormField(
                controller: _gst,
                decoration: const InputDecoration(labelText: 'GST Number'),
              ),
              const SizedBox(height: 8),
              TextFormField(
                controller: _city,
                decoration: const InputDecoration(labelText: 'City'),
              ),
              const SizedBox(height: 8),
              TextFormField(
                controller: _address,
                decoration: const InputDecoration(labelText: 'Address'),
                maxLines: 2,
              ),
              const SizedBox(height: 8),
              SwitchListTile(
                title: const Text('Active'),
                value: _isActive,
                onChanged: (v) => setState(() => _isActive = v),
              ),
              SwitchListTile(
                title: const Text('Set as Default'),
                value: _isDefault,
                onChanged: (v) => setState(() => _isDefault = v),
              ),
              const SizedBox(height: 12),
              ElevatedButton(
                onPressed: _submitting ? null : _submit,
                child: _submitting
                    ? const SizedBox(
                        height: 16, width: 16,
                        child: CircularProgressIndicator(strokeWidth: 2))
                    : Text(widget.existing == null ? 'Create' : 'Update'),
              ),
              const SizedBox(height: 12),
            ],
          ),
        ),
      ),
    );
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    setState(() => _submitting = true);
    final data = <String, dynamic>{
      'name': _name.text.trim(),
      'module': _module,
      if (_businessName.text.trim().isNotEmpty) 'business_name': _businessName.text.trim(),
      if (_email.text.trim().isNotEmpty) 'email': _email.text.trim(),
      if (_phone.text.trim().isNotEmpty) 'phone': _phone.text.trim(),
      if (_gst.text.trim().isNotEmpty) 'gst_number': _gst.text.trim(),
      if (_city.text.trim().isNotEmpty) 'city': _city.text.trim(),
      if (_address.text.trim().isNotEmpty) 'address': _address.text.trim(),
      'is_active': _isActive ? 1 : 0,
      'is_default': _isDefault ? 1 : 0,
    };
    await widget.onSubmit(data);
    if (mounted) setState(() => _submitting = false);
  }
}
