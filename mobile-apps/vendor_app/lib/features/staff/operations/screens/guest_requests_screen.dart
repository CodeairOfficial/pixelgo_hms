import 'package:flutter/material.dart';

class GuestRequestsScreen extends StatefulWidget {
  const GuestRequestsScreen({Key? key}) : super(key: key);

  @override
  State<GuestRequestsScreen> createState() => _GuestRequestsScreenState();
}

class _GuestRequestsScreenState extends State<GuestRequestsScreen> {
  final List<Map<String, dynamic>> _guestRequests = [
    {
      'id': 'REQ-1092',
      'guest_name': 'Vikram Mehta',
      'room_no': 'Room 304',
      'request_type': 'Extra Towels & Dental Kit',
      'time': '10 mins ago',
      'status': 0, // 0: Submitted, 1: Accepted, 2: In-Progress, 3: Completed
      'assigned_to': 'Unassigned',
    },
    {
      'id': 'REQ-1093',
      'guest_name': 'Anita Roy',
      'room_no': 'Room 201',
      'request_type': 'AC Temperature Issue / Maintenance',
      'time': '22 mins ago',
      'status': 1, // Accepted
      'assigned_to': 'Amit Engineer',
    },
    {
      'id': 'REQ-1094',
      'guest_name': 'David Miller',
      'room_no': 'Room 502',
      'request_type': 'Luggage Pickup Assistance',
      'time': '35 mins ago',
      'status': 2, // In-Progress
      'assigned_to': 'Ramesh Concierge',
    },
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Guest Operations & Requests Queue'),
        backgroundColor: Colors.blueGrey.shade900,
      ),
      body: ListView.builder(
        padding: const EdgeInsets.all(12),
        itemCount: _guestRequests.length,
        itemBuilder: (context, idx) {
          final req = _guestRequests[idx];
          final status = req['status'] as int;

          Color statusColor = status == 0
              ? Colors.red
              : status == 1
                  ? Colors.orange
                  : status == 2
                      ? Colors.blue
                      : Colors.green;

          String statusText = status == 0
              ? 'SUBMITTED (PENDING)'
              : status == 1
                  ? 'ACCEPTED'
                  : status == 2
                      ? 'IN-PROGRESS'
                      : 'COMPLETED ✅';

          return Card(
            margin: const EdgeInsets.only(bottom: 12),
            elevation: 2,
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            child: Padding(
              padding: const EdgeInsets.all(14.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                        '${req['id']} • ${req['room_no']}',
                        style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                        decoration: BoxDecoration(
                          color: statusColor.withOpacity(0.12),
                          borderRadius: BorderRadius.circular(8),
                          border: Border.all(color: statusColor),
                        ),
                        child: Text(
                          statusText,
                          style: TextStyle(color: statusColor, fontSize: 10, fontWeight: FontWeight.bold),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 6),
                  Text('Guest: ${req['guest_name']} (${req['time']})', style: const TextStyle(color: Colors.grey, fontSize: 12)),
                  const SizedBox(height: 8),
                  Container(
                    padding: const EdgeInsets.all(10),
                    decoration: BoxDecoration(
                      color: Colors.grey.shade100,
                      borderRadius: BorderRadius.circular(8),
                    ),
                    child: Row(
                      children: [
                        const Icon(Icons.room_service_rounded, color: Colors.blueGrey, size: 20),
                        const SizedBox(width: 8),
                        Expanded(
                          child: Text(
                            req['request_type'],
                            style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 13),
                          ),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      Expanded(
                        child: OutlinedButton(
                          onPressed: status == 3
                              ? null
                              : () {
                                  setState(() {
                                    if (req['status'] < 3) {
                                      req['status'] = req['status'] + 1;
                                    }
                                  });
                                  ScaffoldMessenger.of(context).showSnackBar(
                                    SnackBar(content: Text('Request ${req['id']} updated! Real-time status broadcasted.')),
                                  );
                                },
                          child: Text(
                            status == 0
                                ? 'ACCEPT REQUEST'
                                : status == 1
                                    ? 'START PROCESSING'
                                    : status == 2
                                        ? 'MARK COMPLETED ✅'
                                        : 'CLOSED',
                            style: const TextStyle(fontWeight: FontWeight.bold),
                          ),
                        ),
                      ),
                    ],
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
