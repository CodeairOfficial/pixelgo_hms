import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import '../../widgets/admin_primitives.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/utils/api_list.dart';

class RestaurantSuppliersScreen extends StatefulWidget {
  const RestaurantSuppliersScreen({super.key});

  @override
  State<RestaurantSuppliersScreen> createState() => _RestaurantSuppliersScreenState();
}

class _RestaurantSuppliersScreenState extends State<RestaurantSuppliersScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  String? _loadError;
  List<Map<String, dynamic>> _suppliers = [];

  @override
  void initState() {
    super.initState();
    _fetch();
  }

  Future<void> _fetch() async {
    setState(() {
      _loading = true;
      _loadError = null;
    });
    try {
      final res = await _api.get('/restaurant/supplier');
      if (!mounted) return;
      setState(() {
        _suppliers = asMapList(res is Map ? res['suppliers'] : null);
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _loadError = e.toString();
      });
    }
  }


  Future<void> _openForm({Map<String, dynamic>? supplier}) async {
    final nameCtrl = TextEditingController(text: supplier?['name']?.toString() ?? '');
    final contactCtrl = TextEditingController(text: supplier?['contact_name']?.toString() ?? '');
    final phoneCtrl = TextEditingController(text: supplier?['phone']?.toString() ?? '');
    final emailCtrl = TextEditingController(text: supplier?['email']?.toString() ?? '');
    final addrCtrl = TextEditingController(text: supplier?['address']?.toString() ?? '');

    await showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: MistralColors.surface,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(12))),
      builder: (c) => Padding(
        padding: EdgeInsets.only(
          left: 20,
          right: 20,
          top: 20,
          bottom: MediaQuery.of(c).viewInsets.bottom + 24,
        ),
        child: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text(
                    supplier == null ? 'Add Supplier' : 'Edit Supplier',
                    style: const TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                  IconButton(icon: const Icon(Icons.close, color: MistralColors.muted), onPressed: () => Navigator.pop(c)),
                ],
              ),
              const SizedBox(height: 12),
              TextField(controller: nameCtrl, style: const TextStyle(color: MistralColors.ink), decoration: adminInput('Name *')),
              const SizedBox(height: 10),
              TextField(controller: contactCtrl, style: const TextStyle(color: MistralColors.ink), decoration: adminInput('Contact person')),
              const SizedBox(height: 10),
              TextField(controller: phoneCtrl, style: const TextStyle(color: MistralColors.ink), keyboardType: TextInputType.phone, decoration: adminInput('Phone')),
              const SizedBox(height: 10),
              TextField(controller: emailCtrl, style: const TextStyle(color: MistralColors.ink), keyboardType: TextInputType.emailAddress, decoration: adminInput('Email')),
              const SizedBox(height: 10),
              TextField(controller: addrCtrl, style: const TextStyle(color: MistralColors.ink), maxLines: 2, decoration: adminInput('Address')),
              const SizedBox(height: 18),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  icon: const Icon(Icons.save),
                  label: Text(supplier == null ? 'Add Supplier' : 'Save Changes'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: MistralColors.steel950,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 14),
                  ),
                  onPressed: () async {
                    if (nameCtrl.text.trim().isEmpty) {
                      ScaffoldMessenger.of(c).showSnackBar(const SnackBar(content: Text('Name is required')));
                      return;
                    }
                    final payload = {
                      'name': nameCtrl.text.trim(),
                      'contact_name': contactCtrl.text.trim(),
                      'phone': phoneCtrl.text.trim(),
                      'email': emailCtrl.text.trim(),
                      'address': addrCtrl.text.trim(),
                    };
                    try {
                      if (supplier == null) {
                        await _api.post('/restaurant/supplier/save', payload);
                      } else {
                        await _api.post('/restaurant/supplier/save/${supplier['id']}', payload);
                      }
                      if (!mounted) return;
                      Navigator.pop(c);
                      await _fetch();
                      ScaffoldMessenger.of(context).showSnackBar(
                        SnackBar(content: Text(supplier == null ? 'Supplier added' : 'Supplier updated')),
                      );
                    } catch (e) {
                      if (mounted) ScaffoldMessenger.of(c).showSnackBar(SnackBar(content: Text(e.toString())));
                    }
                  },
                ),
              ),
            ],
          ),
        ),
      ),
    );

    nameCtrl.dispose();
    contactCtrl.dispose();
    phoneCtrl.dispose();
    emailCtrl.dispose();
    addrCtrl.dispose();
  }

  Future<void> _delete(dynamic id) async {
    if (id == null) return;
    final ok = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        backgroundColor: MistralColors.surface,
        title: const Text('Delete Supplier', style: TextStyle(color: MistralColors.ink)),
        content: const Text('Are you sure you want to delete this supplier?', style: TextStyle(color: MistralColors.muted)),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Cancel')),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: MistralColors.red, foregroundColor: Colors.white),
            onPressed: () => Navigator.pop(c, true),
            child: const Text('Delete'),
          ),
        ],
      ),
    );
    if (ok != true) return;
    try {
      await _api.post('/restaurant/supplier/delete/$id', {});
      await _fetch();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      floatingActionButton: FloatingActionButton.extended(
        backgroundColor: MistralColors.steel950,
        foregroundColor: Colors.white,
        icon: const Icon(Icons.add),
        label: const Text('Add Supplier'),
        onPressed: () => _openForm(),
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : _loadError != null
              ? _ErrorView(message: _loadError!, onRetry: _fetch)
              : _suppliers.isEmpty
                  ? _buildEmptyState()
                  : RefreshIndicator(
                      onRefresh: _fetch,
                      child: ListView.separated(
                        padding: const EdgeInsets.fromLTRB(12, 12, 12, 80),
                        itemCount: _suppliers.length,
                        separatorBuilder: (_, __) => const SizedBox(height: 8),
                        itemBuilder: (ctx, i) => _buildSupplierTile(_suppliers[i]),
                      ),
                    ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.local_shipping_outlined, color: MistralColors.line, size: 64),
            const SizedBox(height: 12),
            const Text('No suppliers yet',
                style: TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold)),
            const SizedBox(height: 6),
            const Text(
              'Add suppliers you buy inventory from so you can₹nlink them to Purchase Receipts later.',
              textAlign: TextAlign.center,
              style: TextStyle(color: MistralColors.muted, fontSize: 13),
            ),
            const SizedBox(height: 16),
            ElevatedButton.icon(
              onPressed: () => _openForm(),
              icon: const Icon(Icons.add),
              label: const Text('Add first supplier'),
              style: ElevatedButton.styleFrom(
                backgroundColor: MistralColors.steel950,
                foregroundColor: Colors.white,
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildSupplierTile(Map<String, dynamic> s) {
    final contact = [
      s['phone'],
      s['email'],
    ].where((x) => x != null && x.toString().isNotEmpty).join(' • ');
    final contactName = s['contact_name']?.toString() ?? '';
    return Card(
      color: MistralColors.bgSoft,
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(10),
        side: BorderSide(color: MistralColors.line),
      ),
      child: ListTile(
        leading: CircleAvatar(
          backgroundColor: MistralColors.bgSoft,
          child: const Icon(Icons.local_shipping, color: MistralColors.orange),
        ),
        title: Text(
          s['name']?.toString() ?? '',
          style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.w600),
        ),
        subtitle: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            if (contactName.isNotEmpty)
              Text(contactName, style: const TextStyle(color: MistralColors.muted, fontSize: 12)),
            if (contact.isNotEmpty)
              Text(contact, style: const TextStyle(color: MistralColors.muted, fontSize: 11)),
            if (s['address']?.toString().isNotEmpty == true)
              Text(s['address'].toString(),
                  style: const TextStyle(color: MistralColors.muted, fontSize: 11),
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis),
          ],
        ),
        trailing: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            IconButton(
              tooltip: 'Edit',
              icon: const Icon(Icons.edit, color: MistralColors.orange),
              onPressed: () => _openForm(supplier: s),
            ),
            IconButton(
              tooltip: 'Delete',
              icon: const Icon(Icons.delete_outline, color: MistralColors.red),
              onPressed: () => _delete(s['id']),
            )
          ],
        ),
      ),
    );
  }
}

class _ErrorView extends StatelessWidget {
  final String message;
  final VoidCallback onRetry;
  const _ErrorView({required this.message, required this.onRetry});

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
            const SizedBox(height: 12),
            const Text('Could not load suppliers',
                style: TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            Text(message, textAlign: TextAlign.center, style: const TextStyle(color: MistralColors.muted, fontSize: 12)),
            const SizedBox(height: 16),
            ElevatedButton.icon(onPressed: onRetry, icon: const Icon(Icons.refresh), label: const Text('Retry')),
          ],
        ),
      ),
    );
  }
}
