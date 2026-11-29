import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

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
  int _page = 1;
  bool _hasMore = true;
  bool _paging = false;
  int? _roomTypeFilterId;
  String? _statusFilter;
  final _searchCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetchRooms();
  }

  @override
  void dispose() {
    _searchCtrl.dispose();
    super.dispose();
  }

  Future<void> _fetchRooms() async {
    try {
      final params = <String, String>{'page': _page.toString()};
      if (_roomTypeFilterId != null) params['room_type_id'] = _roomTypeFilterId.toString();
      if (_statusFilter != null && _statusFilter!.isNotEmpty) params['status'] = _statusFilter!;
      if (_searchCtrl.text.trim().isNotEmpty) params['search'] = _searchCtrl.text.trim();
      final qs = params.entries.map((e) => '${e.key}=${Uri.encodeComponent(e.value)}').join('&');
      final response = await _api.get('/hotel/room?$qs');
      final rooms = response['rooms'] ?? {};
      final rows = rooms['data'] ?? [];
      final currentPage = int.tryParse(rooms['current_page']?.toString() ?? '') ?? _page;
      final lastPage = int.tryParse(rooms['last_page']?.toString() ?? '') ?? currentPage;
      if (mounted) {
        setState(() {
          if (_page == 1) {
            _rooms = rows;
          } else {
            _rooms = [..._rooms, ...rows];
          }
          _roomTypes = response['roomTypes'] ?? _roomTypes;
          _hasMore = currentPage < lastPage;
          _isLoading = false;
          _paging = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => _isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  Future<void> _refresh() async {
    setState(() {
      _isLoading = true;
      _page = 1;
      _hasMore = true;
    });
    await _fetchRooms();
  }

  Future<void> _loadMore() async {
    if (_paging || !_hasMore) return;
    setState(() {
      _paging = true;
      _page += 1;
    });
    await _fetchRooms();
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

  /// Parses a flexible room-number expression into an explicit list.
  /// Supports:
  ///   - comma-separated literals:  "101, 102, 105"
  ///   - inclusive ranges:          "101-110"
  ///   - mixed:                     "101-105, 201, 305-307"
  ///   - alpha-prefixed ranges:     "A1-A5" → A1..A5 (when prefix is consistent)
  /// Duplicates collapse; original order is preserved.
  List<String> _parseRoomNumbers(String input) {
    final seen = <String>{};
    final out = <String>[];
    for (final raw in input.split(',')) {
      final token = raw.trim();
      if (token.isEmpty) continue;
      // Range form: <left>-<right>
      final dash = token.indexOf('-');
      if (dash > 0 && dash < token.length - 1) {
        final left = token.substring(0, dash).trim();
        final right = token.substring(dash + 1).trim();
        final expanded = _expandRange(left, right);
        if (expanded.isNotEmpty) {
          for (final n in expanded) {
            if (seen.add(n)) out.add(n);
          }
          continue;
        }
      }
      if (seen.add(token)) out.add(token);
    }
    return out;
  }

  /// Returns the inclusive range left..right or empty if shapes don't match.
  /// Matches a common alpha prefix and pads the numeric tail so "101"-"110"
  /// yields ["101","102",..."110"], and "P1"-"P3" yields ["P1","P2","P3"].
  List<String> _expandRange(String left, String right) {
    final r = RegExp(r'^([A-Za-z]*)(\d+)$');
    final mL = r.firstMatch(left);
    final mR = r.firstMatch(right);
    if (mL == null || mR == null) return const [];
    if (mL.group(1) != mR.group(1)) return const [];
    final prefix = mL.group(1)!;
    final start = int.parse(mL.group(2)!);
    final end = int.parse(mR.group(2)!);
    if (end < start || (end - start) > 500) return const []; // guard runaway
    final pad = mL.group(2)!.length;
    return [
      for (int i = start; i <= end; i++)
        '$prefix${i.toString().padLeft(pad, '0')}',
    ];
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
                    labelText: isEdit ? 'Room Number' : 'Room Numbers',
                    helperText: isEdit
                        ? null
                        : 'Examples: "101, 102, 105"  or  "101-110"  or  "A1-A5, B2"',
                  ),
                ),
                if (!isEdit) ...[
                  const SizedBox(height: 8),
                  StatefulBuilder(
                    builder: (ctx, _) {
                      final preview = _parseRoomNumbers(roomNumberCtrl.text);
                      if (preview.isEmpty) return const SizedBox.shrink();
                      final more = preview.length > 12 ? ' • +${preview.length - 12} more' : '';
                      return Padding(
                        padding: const EdgeInsets.only(top: 4),
                        child: Text(
                          '${preview.length} room(s): ${preview.take(12).join(", ")}$more',
                          style: const TextStyle(fontSize: 12, color: MistralColors.steel950),
                        ),
                      );
                    },
                  ),
                ],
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
      body: RefreshIndicator(
        onRefresh: _refresh,
        child: ListView.builder(
          padding: const EdgeInsets.all(16),
          itemCount: _rooms.length + (_hasMore ? 2 : 1),
          itemBuilder: (context, index) {
            if (index == 0) {
              return Column(
                children: [
                  TextField(
                    controller: _searchCtrl,
                    decoration: InputDecoration(
                      hintText: 'Search room number...',
                      prefixIcon: const Icon(Icons.search),
                      suffixIcon: IconButton(
                        icon: const Icon(Icons.clear),
                        onPressed: () {
                          _searchCtrl.clear();
                          _refresh();
                        },
                      ),
                    ),
                    onSubmitted: (_) => _refresh(),
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      Expanded(
                        child: DropdownButtonFormField<int?>(
                          value: _roomTypeFilterId,
                          decoration: const InputDecoration(labelText: 'Room Type'),
                          items: [
                            const DropdownMenuItem<int?>(value: null, child: Text('All')),
                            ..._roomTypes.map<DropdownMenuItem<int?>>(
                              (rt) => DropdownMenuItem<int?>(
                                value: rt['id'],
                                child: Text(rt['name']?.toString() ?? 'Room Type'),
                              ),
                            ),
                          ],
                          onChanged: (v) {
                            setState(() => _roomTypeFilterId = v);
                            _refresh();
                          },
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: DropdownButtonFormField<String?>(
                          value: _statusFilter,
                          decoration: const InputDecoration(labelText: 'Status'),
                          items: const [
                            DropdownMenuItem<String?>(value: null, child: Text('All')),
                            DropdownMenuItem<String?>(value: '1', child: Text('Active')),
                            DropdownMenuItem<String?>(value: '0', child: Text('Inactive')),
                          ],
                          onChanged: (v) {
                            setState(() => _statusFilter = v);
                            _refresh();
                          },
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                ],
              );
            }

            final listIndex = index - 1;
            if (listIndex >= _rooms.length) {
              if (!_hasMore) return const SizedBox(height: 24);
              return Padding(
                padding: const EdgeInsets.symmetric(vertical: 12),
                child: Center(
                  child: _paging
                      ? const CircularProgressIndicator()
                      : OutlinedButton(onPressed: _loadMore, child: const Text('Load more')),
                ),
              );
            }

            final room = _rooms[listIndex];
            final rt = room['roomType'] ?? room['room_type'];
            final roomTypeName = rt?['name']?.toString() ?? 'Standard';
            return Card(
              margin: const EdgeInsets.only(bottom: 12),
              child: ListTile(
                leading: CircleAvatar(
                  backgroundColor: MistralColors.sky,
                  child: const Icon(Icons.hotel, color: MistralColors.blue),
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
      ),
    );
  }
}
