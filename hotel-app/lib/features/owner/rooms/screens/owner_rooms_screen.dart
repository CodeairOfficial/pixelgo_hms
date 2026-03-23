import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class OwnerRoomsScreen extends StatefulWidget {
  const OwnerRoomsScreen({super.key});

  @override
  State<OwnerRoomsScreen> createState() => _OwnerRoomsScreenState();
}

class _OwnerRoomsScreenState extends State<OwnerRoomsScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _rooms = [];

  @override
  void initState() {
    super.initState();
    _fetchRooms();
  }

  Future<void> _fetchRooms() async {
    try {
      final response = await _api.get('/hotel/room');
      if (mounted) {
        setState(() {
          _rooms = response['rooms']['data'] ?? [];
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

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }

    return Scaffold(
      appBar: AppBar(
        title: const Text('Manage Rooms'),
        actions: [
          IconButton(icon: const Icon(Icons.add), onPressed: () {}),
        ],
      ),
      body: ListView.builder(
        padding: const EdgeInsets.all(16),
        itemCount: _rooms.length,
        itemBuilder: (context, index) {
          final room = _rooms[index];
          return Card(
            margin: const EdgeInsets.only(bottom: 12),
            child: ListTile(
              leading: CircleAvatar(
                backgroundColor: Colors.blue.shade100,
                child: const Icon(Icons.hotel, color: Colors.blue),
              ),
              title: Text('Room ${room['room_number']} - ${room['room_type']?['name'] ?? 'Standard'}'),
              subtitle: Text('Status: ${room['status'] == 1 ? 'Active' : 'Inactive'}'),
              trailing: PopupMenuButton(
                itemBuilder: (context) => [
                  const PopupMenuItem(value: 'edit', child: Text('Edit Room')),
                  const PopupMenuItem(value: 'status', child: Text('Toggle Status')),
                ],
                onSelected: (value) {
                  // handle actions
                },
              ),
            ),
          );
        },
      ),
    );
  }
}