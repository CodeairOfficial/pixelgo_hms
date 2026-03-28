import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../../core/api/api_client.dart';

class AdminGatewaysScreen extends StatefulWidget {
  final String type; // 'automatic', 'manual'
  const AdminGatewaysScreen({super.key, required this.type});

  @override
  State<AdminGatewaysScreen> createState() => _AdminGatewaysScreenState();
}

class _AdminGatewaysScreenState extends State<AdminGatewaysScreen> {
  bool _isLoading = true;
  List<dynamic> _gateways = [];

  @override
  void initState() {
    super.initState();
    _fetchGateways();
  }

  @override
  void didUpdateWidget(covariant AdminGatewaysScreen oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.type != widget.type) {
      _fetchGateways();
    }
  }

  Future<void> _fetchGateways() async {
    setState(() => _isLoading = true);
    try {
      final api = context.read<ApiClient>();
      final res = await api.get('/gateway/${widget.type}');
      setState(() {
        _gateways = res['data']?['gateways'] ?? [];
        _isLoading = false;
      });
    } catch (e) {
      setState(() => _isLoading = false);
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _toggleStatus(int id) async {
    try {
      final api = context.read<ApiClient>();
      await api.post('/gateway/${widget.type}/status/$id', {});
      _fetchGateways();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  void _navigateToEdit(String alias) {
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Navigate to edit $alias (Requires deep form)')));
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Scaffold(
      appBar: AppBar(
        title: Text('${widget.type == 'automatic' ? 'Automatic' : 'Manual'} Gateways'),
        actions: [
          if (widget.type == 'manual')
            IconButton(
              icon: const Icon(Icons.add),
              onPressed: () {
                ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Navigate to Create Manual Gateway Form')));
              },
            ),
          IconButton(icon: const Icon(Icons.refresh), onPressed: _fetchGateways),
        ],
      ),
      body: _gateways.isEmpty
          ? const Center(child: Text('No gateways found'))
          : ListView.builder(
              itemCount: _gateways.length,
              itemBuilder: (context, index) {
                final gateway = _gateways[index];
                // Depending on manual or automatic, the status logic and keys might slightly differ, 
                // but generally they follow a similar pattern
                final isActive = gateway['status'] == 1 || gateway['status'] == '1';

                return Card(
                  margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  child: ListTile(
                    leading: CircleAvatar(
                      child: Text(gateway['name']?[0] ?? 'G'),
                    ),
                    title: Text(gateway['name'] ?? ''),
                    subtitle: Text('Alias: ${gateway['alias']}'),
                    trailing: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        IconButton(
                          icon: const Icon(Icons.edit, color: Colors.blue),
                          onPressed: () => _navigateToEdit(gateway['alias']),
                        ),
                        Switch(
                          value: isActive,
                          onChanged: (val) => _toggleStatus(gateway['id']),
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