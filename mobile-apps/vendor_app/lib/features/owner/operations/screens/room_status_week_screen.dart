import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/offline_outbox_service.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import '../../../../core/widgets/offline_sync_badge.dart';

/// C7 — 7-day room status view + calendar view for the staff app.
/// Data comes from GET /room-status/week. One row per room (room number
/// first, never just a room-type name), one column per day: vacant /
/// occupied / checkout. The calendar toggle shows the month; tapping a
/// day loads the week starting that day.
class RoomStatusWeekScreen extends StatefulWidget {
  const RoomStatusWeekScreen({super.key});

  @override
  State<RoomStatusWeekScreen> createState() => _RoomStatusWeekScreenState();
}

class _RoomStatusWeekScreenState extends State<RoomStatusWeekScreen> {
  final ApiClient _api = ApiClient();
  bool _loading = true;
  bool _calendarMode = false;
  DateTime _weekStart = DateTime.now();
  DateTime _month = DateTime(DateTime.now().year, DateTime.now().month);
  List<String> _days = [];
  List<dynamic> _rooms = [];
  String? _error;

  @override
  void initState() {
    super.initState();
    _load();
  }

  String _ymd(DateTime d) =>
      '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final data = await _api.get('/room-status/week?start=${_ymd(_weekStart)}');
      final map = Map<String, dynamic>.from(data as Map);
      setState(() {
        _days = (map['days'] as List? ?? []).map((e) => e.toString()).toList();
        _rooms = (map['rooms'] as List? ?? []).toList();
        _error = null;
      });
    } catch (e) {
      setState(() => _error = e.toString());
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  // Phase 2: new screens ship in Mistral tokens from day one (one accent
  // orange #ff8204, ink #18181B, 6px radius, no gradients).
  Color _cellColor(String status) {
    switch (status) {
      case 'occupied':
        return MistralColors.red.withValues(alpha: 0.75);
      case 'checkout':
        return MistralColors.orange;
      case 'vacant':
        return MistralColors.mint;
      default:
        return MistralColors.bgTert;
    }
  }

  // Phase 10 G5 (C1): the room-status flow's enqueue call site. Tapping
  // a room number changes its cleanliness status through postOrEnqueue,
  // so it works offline — queued, replayed once on reconnect.
  Future<void> _changeStatus(Map<String, dynamic> room) async {
    final roomId = room['room_id'];
    final roomNumber = room['room_number']?.toString() ?? '-';
    final chosen = await showModalBottomSheet<String>(
      context: context,
      builder: (ctx) => SafeArea(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            ListTile(title: Text('Room $roomNumber', style: const TextStyle(fontWeight: FontWeight.bold))),
            ListTile(title: const Text('Mark Clean'), onTap: () => Navigator.pop(ctx, 'clean')),
            ListTile(title: const Text('Mark Dirty'), onTap: () => Navigator.pop(ctx, 'dirty')),
            ListTile(title: const Text('Mark Cleaning'), onTap: () => Navigator.pop(ctx, 'cleaning')),
          ],
        ),
      ),
    );
    if (chosen == null || !mounted) return;
    try {
      final outcome = await OfflineOutboxService().postOrEnqueue(
        type: 'room_status',
        endpoint: '/room-status/$roomId',
        payload: {'cleanliness_status': chosen},
      );
      if (outcome.queued && mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(
            content: Text('No internet - status queued, will sync when back online')));
      }
      await _load();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Status update failed: $e')));
      }
    }
  }

  Widget _weekView() {
    if (_rooms.isEmpty) {
      return const Center(child: Text('No rooms found for this property.'));
    }
    return SingleChildScrollView(
      scrollDirection: Axis.horizontal,
      child: SingleChildScrollView(
        child: DataTable(
          columns: [
            const DataColumn(label: Text('Room', style: TextStyle(fontWeight: FontWeight.bold))),
            ..._days.map((d) => DataColumn(
                  label: Text(d.substring(5), style: const TextStyle(fontWeight: FontWeight.bold)),
                )),
          ],
          rows: _rooms.map((r) {
            final room = Map<String, dynamic>.from(r as Map);
            final cells = Map<String, dynamic>.from(room['days'] as Map? ?? {});
            return DataRow(cells: [
              DataCell(
                Text(
                  'Room ${room['room_number'] ?? '-'}',
                  style: const TextStyle(fontWeight: FontWeight.bold),
                ),
                onTap: () => _changeStatus(room),
              ),
              ..._days.map((d) {
                final cell = Map<String, dynamic>.from(cells[d] as Map? ?? {});
                final status = cell['status']?.toString() ?? 'vacant';
                final booking = cell['booking_number']?.toString() ?? '';
                return DataCell(
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 4),
                    decoration: BoxDecoration(
                      color: _cellColor(status),
                      borderRadius: BorderRadius.circular(6),
                    ),
                    child: Text(
                      booking.isEmpty ? status : '$status\n$booking',
                      style: const TextStyle(fontSize: 11),
                    ),
                  ),
                );
              }),
            ]);
          }).toList(),
        ),
      ),
    );
  }

  Widget _calendarView() {
    final first = DateTime(_month.year, _month.month, 1);
    final daysInMonth = DateTime(_month.year, _month.month + 1, 0).day;
    final leading = (first.weekday - 1) % 7;
    final dayStatus = <String, String>{};
    for (final r in _rooms) {
      final cells = Map<String, dynamic>.from((r as Map)['days'] as Map? ?? {});
      cells.forEach((day, cell) {
        final status = (cell as Map?)?['status']?.toString() ?? 'vacant';
        if (status != 'vacant') dayStatus[day] = status;
      });
    }
    return Column(
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            IconButton(
              icon: const Icon(Icons.chevron_left),
              onPressed: () => setState(() => _month = DateTime(_month.year, _month.month - 1)),
            ),
            Text('${_month.year}-${_month.month.toString().padLeft(2, '0')}',
                style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            IconButton(
              icon: const Icon(Icons.chevron_right),
              onPressed: () => setState(() => _month = DateTime(_month.year, _month.month + 1)),
            ),
          ],
        ),
        GridView.builder(
          shrinkWrap: true,
          physics: const NeverScrollableScrollPhysics(),
          gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(crossAxisCount: 7),
          itemCount: leading + daysInMonth,
          itemBuilder: (context, i) {
            if (i < leading) return const SizedBox.shrink();
            final day = i - leading + 1;
            final date = DateTime(_month.year, _month.month, day);
            final key = _ymd(date);
            final status = dayStatus[key];
            return GestureDetector(
              onTap: () {
                setState(() {
                  _weekStart = date;
                  _calendarMode = false;
                });
                _load();
              },
              child: Container(
                margin: const EdgeInsets.all(2),
                decoration: BoxDecoration(
                  color: status == null ? MistralColors.bgSoft : _cellColor(status),
                  borderRadius: BorderRadius.circular(6),
                  border: Border.all(color: MistralColors.line),
                ),
                alignment: Alignment.center,
                child: Text('$day', style: const TextStyle(fontSize: 13)),
              ),
            );
          },
        ),
        const SizedBox(height: 8),
        const Text('Tap a day to open its 7-day view. Red = occupied, orange = checkout, green = vacant.'),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Room Status — 7 Day', style: MistralType.screen),
        actions: [
          const OfflineSyncBadge(),
          IconButton(
            icon: Icon(_calendarMode ? Icons.view_week : Icons.calendar_month),
            tooltip: _calendarMode ? 'Week view' : 'Calendar view',
            onPressed: () => setState(() => _calendarMode = !_calendarMode),
          ),
          IconButton(
            icon: const Icon(Icons.chevron_left),
            onPressed: () {
              setState(() => _weekStart = _weekStart.subtract(const Duration(days: 7)));
              _load();
            },
          ),
          IconButton(
            icon: const Icon(Icons.chevron_right),
            onPressed: () {
              setState(() => _weekStart = _weekStart.add(const Duration(days: 7)));
              _load();
            },
          ),
        ],
      ),
      body: RefreshIndicator(
        onRefresh: _load,
        child: _loading
            ? const Center(child: CircularProgressIndicator())
            : _error != null
                ? Center(child: Text(_error!))
                : SingleChildScrollView(
                    padding: const EdgeInsets.all(12),
                    child: _calendarMode ? _calendarView() : _weekView(),
                  ),
      ),
    );
  }
}
