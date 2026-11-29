import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';

class BookedRoomsScreen extends StatefulWidget {
  /// The booking to view room assignments for. When null (e.g. navigated
  /// from the sidebar without context), the screen shows a booking
  /// picker instead of a placeholder.
  final int? bookingId;

  const BookedRoomsScreen({super.key, this.bookingId});

  @override
  State<BookedRoomsScreen> createState() => _BookedRoomsScreenState();
}

class _BookedRoomsScreenState extends State<BookedRoomsScreen> {
  final ApiClient _api = ApiClient();

  bool _loading = true;
  String? _error;

  // S3 audit fix: the sidebar opens this screen with no booking id, so
  // it always rendered a dead-end placeholder. When no booking is
  // selected, load a picker list from the real bookings endpoint
  // (same one the All Bookings screen uses) and let the vendor pick one.
  List<dynamic> _bookings = [];
  int? _selectedBookingId;

  Map<String, dynamic>? _booking;
  /// Date-groups of room entries: { 'YYYY-MM-DD': [rooms] }
  Map<String, List<Map<String, dynamic>>> _groupedRooms = {};
  double _totalFare = 0;

  @override
  void initState() {
    super.initState();
    _selectedBookingId = widget.bookingId;
    if (_selectedBookingId != null) {
      _fetch();
    } else {
      _fetchBookings();
    }
  }

  @override
  void didUpdateWidget(covariant BookedRoomsScreen oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (widget.bookingId != oldWidget.bookingId && widget.bookingId != null) {
      _selectedBookingId = widget.bookingId;
      _fetch();
    }
  }

  Future<void> _fetchBookings() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final response = await _api.get('/booking/all-bookings?page=1');
      final list = response is Map ? response['bookings'] : null;
      final rows = list is Map && list['data'] is List ? List<dynamic>.from(list['data']) : <dynamic>[];
      if (!mounted) return;
      setState(() {
        _bookings = rows;
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString().replaceFirst('Exception: ', '');
        _loading = false;
      });
    }
  }

  Future<void> _fetch() async {
    final id = _selectedBookingId ?? widget.bookingId;
    if (id == null) return;

    setState(() {
      _loading = true;
      _error = null;
    });

    try {
      final response = await _api.get('/booking/booked-rooms/$id');

      final booking = (response is Map && response['booking'] is Map)
          ? Map<String, dynamic>.from(response['booking'])
          : <String, dynamic>{};

      final raw = response is Map ? response['bookedRooms'] : null;
      final Map<String, List<Map<String, dynamic>>> grouped = {};
      double total = 0;

      if (raw is Map) {
        for (final entry in raw.entries) {
          final dateKey = entry.key.toString();
          final list = entry.value is List ? entry.value as List : [];
          if (list.isEmpty) continue;

          final rooms = list.map((item) {
            final roomMap = Map<String, dynamic>.from(item is Map ? item : {});
            final fareNum = _parseNum(roomMap['fare']) ?? _parseNum(roomMap['daily_price']) ?? 0;
            if (roomMap['status'] == 1) total += fareNum; // only active rooms count toward total
            return roomMap;
          }).toList();

          grouped[dateKey] = rooms;
        }
      }

      if (!mounted) return;
      setState(() {
        _booking = booking;
        _groupedRooms = grouped;
        _totalFare = total;
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _error = e.toString().replaceFirst('Exception: ', '');
        _loading = false;
      });
    }
  }

  double? _parseNum(dynamic value) {
    if (value == null) return null;
    if (value is num) return value.toDouble();
    return double.tryParse(value.toString());
  }

  String _formatDate(String raw) {
    try {
      final parts = raw.split('-');
      if (parts.length != 3) return raw;
      final y = int.parse(parts[0]);
      final m = int.parse(parts[1]);
      final d = int.parse(parts[2]);
      const months = [
        'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
        'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
      ];
      return '$d ${months[m - 1]}, $y';
    } catch (_) {
      return raw;
    }
  }

  String _statusLabel(dynamic status) {
    // 1 = active/booked, 0 = canceled, 9 = checked-out (Laravel Status::ROOM_CHECKOUT)
    if (status == 0) return 'Canceled';
    if (status == 9) return 'Checked Out';
    return 'Active';
  }

  Color _statusColor(dynamic status) {
    if (status == 0) return MistralColors.red;
    if (status == 9) return MistralColors.muted;
    return MistralColors.green;
  }

  double _fareFor(Map<String, dynamic> room) {
    return _parseNum(room['fare']) ?? _parseNum(room['daily_price']) ?? 0;
  }

  // ------- Build helpers -------

  Widget _sectionHeader(String dateKey, List<Map<String, dynamic>> rooms) {
    double dateTotal = 0;
    int activeCount = 0;
    final totalCount = rooms.length;
    for (final r in rooms) {
      if (r['status'] == 1) {
        dateTotal += _fareFor(r);
        activeCount++;
      }
    }

    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
            decoration: BoxDecoration(
              color: MistralColors.steel950.withOpacity(0.15),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Text(
              _formatDate(dateKey),
              style: const TextStyle(
                fontWeight: FontWeight.w700,
                fontSize: 15,
                color: MistralColors.ink2,
              ),
            ),
          ),
          const SizedBox(width: 12),
          Text(
            '$activeCount / $totalCount active',
            style: TextStyle(color: MistralColors.ink.withOpacity(0.5), fontSize: 13),
          ),
          const Spacer(),
          Text(
            dateTotal.toStringAsFixed(2),
            style: const TextStyle(
              fontWeight: FontWeight.w700,
              fontSize: 16,
              color: MistralColors.ink,
            ),
          ),
        ],
      ),
    );
  }

  Widget _roomCard(Map<String, dynamic> room) {
    final roomData = room['room'] is Map
        ? Map<String, dynamic>.from(room['room'])
        : <String, dynamic>{};
    final roomType = roomData['roomType'] is Map
        ? Map<String, dynamic>.from(roomData['roomType'])
        : <String, dynamic>{};
    final roomNumber = (roomData['room_number'] ?? 'N/A').toString();
    final roomTypeName = (roomType['name'] ?? '—').toString();
    final fare = _fareFor(room);
    final status = room['status'];
    final statusLabel = _statusLabel(status);
    final statusColor = _statusColor(status);

    return Card(
      color: MistralColors.surface,
      margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
        child: Row(
          children: [
            // Room number badge
            Container(
              width: 48,
              height: 48,
              decoration: BoxDecoration(
                color: MistralColors.steel950,
                borderRadius: BorderRadius.circular(8),
              ),
              alignment: Alignment.center,
              child: Text(
                roomNumber,
                style: const TextStyle(
                  fontWeight: FontWeight.w800,
                  fontSize: 16,
                  color: Colors.white,
                ),
              ),
            ),
            const SizedBox(width: 12),
            // Room type + room number
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    roomTypeName,
                    style: const TextStyle(
                      fontWeight: FontWeight.w600,
                      fontSize: 14,
                      color: MistralColors.ink,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    'Room $roomNumber',
                    style: TextStyle(
                      color: MistralColors.muted,
                      fontSize: 12,
                    ),
                  ),
                ],
              ),
            ),
            // Fare / Night
            Text(
              fare.toStringAsFixed(2),
              style: const TextStyle(
                fontWeight: FontWeight.w600,
                fontSize: 16,
                color: MistralColors.ink,
              ),
            ),
            const SizedBox(width: 16),
            // Status badge
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
              decoration: BoxDecoration(
                color: statusColor.withOpacity(0.15),
                borderRadius: BorderRadius.circular(6),
                border: Border.all(color: statusColor.withOpacity(0.4)),
              ),
              child: Text(
                statusLabel,
                style: TextStyle(
                  color: statusColor,
                  fontWeight: FontWeight.w600,
                  fontSize: 12,
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildError() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
            const SizedBox(height: 12),
            Text(
              _error!,
              textAlign: TextAlign.center,
              style: const TextStyle(color: MistralColors.red, fontSize: 15),
            ),
            const SizedBox(height: 16),
            ElevatedButton.icon(
              onPressed: _fetch,
              icon: const Icon(Icons.refresh),
              label: const Text('Retry'),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildEmpty() {
    return const Center(
      child: Padding(
        padding: EdgeInsets.all(24),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(Icons.meeting_room_outlined, color: MistralColors.muted, size: 56),
            SizedBox(height: 12),
            Text(
              'No room assignments found for this booking.',
              style: TextStyle(color: MistralColors.muted, fontSize: 15),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildBookingPicker() {
    if (_bookings.isEmpty) {
      return const Center(
        child: Padding(
          padding: EdgeInsets.all(24),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Icon(Icons.meeting_room_outlined, color: MistralColors.muted, size: 56),
              SizedBox(height: 12),
              Text(
                'No bookings found.',
                style: TextStyle(color: MistralColors.muted, fontSize: 15),
              ),
            ],
          ),
        ),
      );
    }
    return RefreshIndicator(
      onRefresh: _fetchBookings,
      child: ListView.separated(
        padding: const EdgeInsets.only(bottom: 32),
        itemCount: _bookings.length,
        separatorBuilder: (_, _) => const Divider(height: 1),
        itemBuilder: (context, i) {
          final b = _bookings[i] is Map ? Map<String, dynamic>.from(_bookings[i] as Map) : <String, dynamic>{};
          final id = b['id'] is int ? b['id'] as int : int.tryParse(b['id']?.toString() ?? '');
          final guest = (b['guest'] is Map ? b['guest']['name'] : null) ?? b['guest_name'] ?? b['user']?['name'] ?? '';
          return ListTile(
            leading: const CircleAvatar(child: Icon(Icons.confirmation_number_outlined, size: 18)),
            title: Text('Booking #${b['booking_number'] ?? b['id'] ?? '—'}'),
            subtitle: Text(
              '${guest.toString().isNotEmpty ? '$guest • ' : ''}${b['check_in'] ?? ''} → ${b['check_out'] ?? ''}',
            ),
            trailing: const Icon(Icons.chevron_right),
            onTap: id == null
                ? null
                : () {
                    setState(() => _selectedBookingId = id);
                    _fetch();
                  },
          );
        },
      ),
    );
  }

  Widget _buildContent() {
    if ((_selectedBookingId ?? widget.bookingId) == null) return _buildBookingPicker();
    if (_groupedRooms.isEmpty) return _buildEmpty();

    final dateKeys = _groupedRooms.keys.toList()..sort();

    return RefreshIndicator(
      onRefresh: _fetch,
      child: ListView(
        padding: const EdgeInsets.only(bottom: 32),
        children: [
          // ---- Booking header ----
          if (widget.bookingId == null)
            Padding(
              padding: const EdgeInsets.fromLTRB(16, 16, 16, 0),
              child: Row(
                children: [
                  const Icon(Icons.confirmation_number_outlined, color: MistralColors.blue, size: 20),
                  const SizedBox(width: 8),
                  Expanded(
                    child: Text(
                      'Booking #${_booking?['booking_number'] ?? _selectedBookingId}',
                      style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 18, color: MistralColors.ink),
                    ),
                  ),
                  TextButton(
                    onPressed: () {
                      setState(() {
                        _selectedBookingId = null;
                        _groupedRooms = {};
                        _booking = null;
                      });
                      _fetchBookings();
                    },
                    child: const Text('Change'),
                  ),
                ],
              ),
            )
          else if (_booking != null && _booking!['booking_number'] != null)
            Padding(
              padding: const EdgeInsets.fromLTRB(16, 16, 16, 8),
              child: Row(
                children: [
                  const Icon(Icons.confirmation_number_outlined,
                      color: MistralColors.blue, size: 20),
                  const SizedBox(width: 8),
                  Text(
                    'Booking #${_booking!['booking_number']}',
                    style: const TextStyle(
                      fontWeight: FontWeight.w700,
                      fontSize: 18,
                      color: MistralColors.ink,
                    ),
                  ),
                ],
              ),
            ),

          // ---- Date groups ----
          for (final dateKey in dateKeys) ...[
            _sectionHeader(dateKey, _groupedRooms[dateKey]!),
            ..._groupedRooms[dateKey]!.map((room) => _roomCard(room)),
          ],

          // ---- Total fare ----
          if (_totalFare > 0)
            Container(
              margin: const EdgeInsets.fromLTRB(16, 20, 16, 8),
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
              decoration: BoxDecoration(
                color: MistralColors.steel950.withOpacity(0.08),
                borderRadius: BorderRadius.circular(10),
                border: Border.all(
                  color: MistralColors.steel950.withOpacity(0.25),
                ),
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text(
                    'Total Fare (Active Rooms)',
                    style: TextStyle(
                      fontWeight: FontWeight.w600,
                      fontSize: 15,
                      color: MistralColors.blue,
                    ),
                  ),
                  Text(
                    _totalFare.toStringAsFixed(2),
                    style: const TextStyle(
                      fontWeight: FontWeight.w800,
                      fontSize: 18,
                      color: MistralColors.ink,
                    ),
                  ),
                ],
              ),
            ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return const Center(child: CircularProgressIndicator());
    }
    if (_error != null) return _buildError();
    return _buildContent();
  }
}
