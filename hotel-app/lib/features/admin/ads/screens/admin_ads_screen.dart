import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminAdsScreen extends StatefulWidget {
  const AdminAdsScreen({super.key});

  @override
  State<AdminAdsScreen> createState() => _AdminAdsScreenState();
}

class _AdminAdsScreenState extends State<AdminAdsScreen> {
  bool _isLoading = true;
  List<dynamic> _ads = [];
  List<dynamic> _owners = [];

  @override
  void initState() {
    super.initState();
    _fetchAds();
  }

  Future<void> _fetchAds() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/ads/all');
      setState(() {
        _ads = res['data']?['ads']?['data'] ?? [];
        _owners = res['data']?['owners'] ?? [];
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _deleteAd(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/ads/delete/$id', {});
      _fetchAds();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error deleting ad: $e')));
      }
    }
  }

  void _showAdDialog([Map<String, dynamic>? ad]) {
    final isEditing = ad != null;
    String? selectedOwnerId = ad != null ? ad['owner_id'].toString() : null;
    final urlCtrl = TextEditingController(text: ad?['url'] ?? '');
    final startCtrl = TextEditingController(text: ad?['start_date'] ?? '');
    final endCtrl = TextEditingController(text: ad?['end_date'] ?? '');

    showDialog(
      context: context,
      builder: (context) {
        return StatefulBuilder(builder: (context, setDialogState) {
          return AlertDialog(
            title: Text(isEditing ? 'Edit Ad' : 'Add New Ad'),
            content: SingleChildScrollView(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  DropdownButtonFormField<String>(
                    decoration: const InputDecoration(labelText: 'Owner / Vendor'),
                    value: selectedOwnerId,
                    items: _owners.map<DropdownMenuItem<String>>((o) {
                      return DropdownMenuItem<String>(
                        value: o['id'].toString(),
                        child: Text('${o['firstname']} ${o['lastname']}'),
                      );
                    }).toList(),
                    onChanged: (val) => setDialogState(() => selectedOwnerId = val),
                  ),
                  const SizedBox(height: 16),
                  TextField(
                    controller: urlCtrl,
                    decoration: const InputDecoration(labelText: 'URL (Target Link)'),
                  ),
                  const SizedBox(height: 16),
                  TextField(
                    controller: startCtrl,
                    decoration: const InputDecoration(labelText: 'Start Date (YYYY-MM-DD)'),
                  ),
                  const SizedBox(height: 16),
                  TextField(
                    controller: endCtrl,
                    decoration: const InputDecoration(labelText: 'End Date (YYYY-MM-DD)'),
                  ),
                  const SizedBox(height: 16),
                  const Text('Note: Image upload requires selecting a file. (Placeholder text)'),
                ],
              ),
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(context), child: const Text('Cancel')),
              ElevatedButton(
                onPressed: () async {
                  if (selectedOwnerId == null) return;
                  try {
                    final api = context.read<ApiClient>();
                    final endpoint = isEditing ? '/ads/add/${ad['id']}' : '/ads/add';
                    await api.post(endpoint, {
                      'owner_id': selectedOwnerId,
                      'url': urlCtrl.text,
                      'start_date': startCtrl.text,
                      'end_date': endCtrl.text,
                      // For proper file upload we would need multipart/form-data here
                    });
                    if (mounted) {
                      Navigator.pop(context);
                      _fetchAds();
                    }
                  } catch (e) {
                    if (mounted) {
                      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                    }
                  }
                },
                child: const Text('Save'),
              ),
            ],
          );
        });
      },
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        title: const Text('Manage Ads'),
        actions: [
          IconButton(icon: const Icon(Icons.add), onPressed: _showAdDialog),
        ],
      ),
      body: _ads.isEmpty
          ? const Center(child: Text('No ads found'))
          : ListView.builder(
              itemCount: _ads.length,
              itemBuilder: (context, index) {
                final ad = _ads[index];
                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    leading: const Icon(Icons.ad_units),
                    title: Text(ad['url'] ?? 'Ad Link'),
                    subtitle: Text('Owner: ${ad['owner']?['firstname'] ?? ''}\nFrom: ${ad['start_date']} To: ${ad['end_date']}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.edit, color: Colors.blue),
                          onPressed: () => _showAdDialog(ad),
                        ),
                        IconButton(
                          icon: const Icon(Icons.delete, color: Colors.red),
                          onPressed: () => _deleteAd(ad['id']),
                        ),
                      ],
                    ),
                  ),
                );
              },
            ),
    );
  }
}
