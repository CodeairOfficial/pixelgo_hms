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
  List<dynamic> _roomTypes = [];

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
          _roomTypes = response['roomTypes'] ?? [];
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

  Future<void> _toggleStatus(int id) async {
    try {
      await _api.post('/hotel/room/update/status/$id', {});
      await _fetchRooms();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Status updated')));
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
    }
  }

  List<String> _parseRoomNumbers(String input) {
    return input
        .split(',')
        .map((e) => e.trim())
        .where((e) => e.isNotEmpty)
        .toList();
  }

  Future<void> _openForm({Map<String, dynamic>? room}) async {
    final isEdit = room != null;
    int? selectedRoomTypeId;
    if (isEdit) {
      selectedRoomTypeId = room['room_type_id'] ?? room['roomType']?['id'] ?? room['room_type']?['id'];
    } else if (_roomTypes.isNotEmpty) {
      selectedRoomTypeId = _roomTypes.first['id'];
    }

    final roomNumberCtrl = TextEditingController(
      text: isEdit ? (room?['room_number']?.toString() ?? '') : '',
    );

    await showDialog(
      context: context,
      builder: (c) => StatefulBuilder(
        builder: (c, setModalState) => AlertDialog(
          title: Text(isEdit ? 'Edit Room' : 'Add Rooms'),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                DropdownButtonFormField<int>(
                  value: selectedRoomTypeId,
                  decoration: const InputDecoration(labelText: 'Room Type'),
                  items: _roomTypes
                      .map<DropdownMenuItem<int>>(
                        (rt) => DropdownMenuItem<int>(
                          value: rt['id'],
                          child: Text(rt['name']?.toString() ?? 'Room Type'),
                        ),
                      )
                      .toList(),
                  onChanged: (v) => setModalState(() => selectedRoomTypeId = v),
                ),
                TextField(
                  controller: roomNumberCtrl,
                  decoration: InputDecoration(
                    labelText: isEdit ? 'Room Number' : 'Room Numbers (comma separated)',
                  ),
                ),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
            ElevatedButton(
              onPressed: () async {
                if (selectedRoomTypeId == null) {
                  ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Room type is required')));
                  return;
                }
                if (roomNumberCtrl.text.trim().isEmpty) {
                  ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Room number is required')));
                  return;
                }
                try {
                  if (isEdit) {
                    await _api.post('/hotel/room/update/${room!['id']}', {
                      'room_type_id': selectedRoomTypeId,
                      'room_number': roomNumberCtrl.text.trim(),
                    });
                  } else {
                    final numbers = _parseRoomNumbers(roomNumberCtrl.text);
                    if (numbers.isEmpty) {
                      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Room numbers are required')));
                      return;
                    }
                    await _api.post('/hotel/room/add', {
                      'room_type_id': selectedRoomTypeId,
                      'room_numbers': numbers,
                    });
                  }
                  if (mounted) Navigator.pop(c);
                  await _fetchRooms();
                } catch (e) {
                  if (mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
                  }
                }
              },
              child: Text(isEdit ? 'Save' : 'Add'),
            ),
          ],
        ),
      ),
    );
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
          IconButton(icon: const Icon(Icons.add), onPressed: () => _openForm()),
        ],
      ),
      body: ListView.builder(
        padding: const EdgeInsets.all(16),
        itemCount: _rooms.length,
        itemBuilder: (context, index) {
          final room = _rooms[index];
          final rt = room['roomType'] ?? room['room_type'];
          final roomTypeName = rt?['name']?.toString() ?? 'Standard';
          return Card(
            margin: const EdgeInsets.only(bottom: 12),
            child: ListTile(
              leading: CircleAvatar(
                backgroundColor: Colors.blue.shade100,
                child: const Icon(Icons.hotel, color: Colors.blue),
              ),
              title: Text('Room ${room['room_number']} - $roomTypeName'),
              subtitle: Text('Status: ${room['status'] == 1 ? 'Active' : 'Inactive'}'),
              trailing: PopupMenuButton(
                itemBuilder: (context) => [
                  const PopupMenuItem(value: 'edit', child: Text('Edit Room')),
                  const PopupMenuItem(value: 'status', child: Text('Toggle Status')),
                ],
                onSelected: (value) {
                  if (value == 'edit') {
                    _openForm(room: room);
                  } else if (value == 'status') {
                    _toggleStatus(room['id']);
                  }
                },
              ),
            ),
          );
        },
      ),
    );
  }
}
