import 'package:flutter/material.dart';

class HousekeepingScreen extends StatefulWidget {
  const HousekeepingScreen({Key? key}) : super(key: key);

  @override
  State<HousekeepingScreen> createState() => _HousekeepingScreenState();
}

class _HousekeepingScreenState extends State<HousekeepingScreen> {
  final List<Map<String, dynamic>> _rooms = [
    {
      'room_no': 'Room 101',
      'type': 'Deluxe King',
      'status': 'dirty', // dirty, cleaning, clean, inspected
      'assigned_to': 'Sunita Housekeeper',
      'checklist': [
        {'item': 'Replace Bed Sheets & Linen', 'done': true},
        {'item': 'Clean & Sanitize Bathroom', 'done': true},
        {'item': 'Restock Toiletries & Towels', 'done': false},
        {'item': 'Vacuum & Mop Floor', 'done': false},
      ]
    },
    {
      'room_no': 'Room 102',
      'type': 'Deluxe Twin',
      'status': 'clean',
      'assigned_to': 'Ramesh Cleaner',
      'checklist': [
        {'item': 'Replace Bed Sheets & Linen', 'done': true},
        {'item': 'Clean & Sanitize Bathroom', 'done': true},
        {'item': 'Restock Toiletries & Towels', 'done': true},
        {'item': 'Vacuum & Mop Floor', 'done': true},
      ]
    },
    {
      'room_no': 'Room 205',
      'type': 'Executive Suite',
      'status': 'dirty',
      'assigned_to': 'Sunita Housekeeper',
      'checklist': [
        {'item': 'Replace Bed Sheets & Linen', 'done': false},
        {'item': 'Clean & Sanitize Bathroom', 'done': false},
        {'item': 'Restock Toiletries & Towels', 'done': false},
        {'item': 'Vacuum & Mop Floor', 'done': false},
      ]
    },
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Housekeeping & Room Cleaning'),
        backgroundColor: Colors.teal.shade900,
      ),
      body: ListView.builder(
        padding: const EdgeInsets.all(12),
        itemCount: _rooms.length,
        itemBuilder: (context, idx) {
          final room = _rooms[idx];
          final status = room['status'] as String;

          Color statusColor = status == 'dirty'
              ? Colors.red
              : status == 'cleaning'
                  ? Colors.amber.shade800
                  : Colors.green;

          return Card(
            elevation: 2,
            margin: const EdgeInsets.only(bottom: 12),
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            child: ExpansionTile(
              leading: CircleAvatar(
                backgroundColor: statusColor.withOpacity(0.15),
                child: Icon(
                  status == 'clean' ? Icons.cleaning_services_rounded : Icons.bed_rounded,
                  color: statusColor,
                ),
              ),
              title: Row(
                children: [
                  Text(room['room_no'], style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                  const SizedBox(width: 8),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                    decoration: BoxDecoration(
                      color: statusColor.withOpacity(0.1),
                      borderRadius: BorderRadius.circular(8),
                      border: Border.all(color: statusColor, width: 1),
                    ),
                    child: Text(
                      status.toUpperCase(),
                      style: TextStyle(color: statusColor, fontSize: 10, fontWeight: FontWeight.bold),
                    ),
                  ),
                ],
              ),
              subtitle: Text('${room['type']} • Assigned: ${room['assigned_to']}', style: const TextStyle(fontSize: 12)),
              children: [
                const Divider(),
                const Padding(
                  padding: EdgeInsets.symmetric(horizontal: 16.0, vertical: 4.0),
                  child: Align(
                    alignment: Alignment.centerLeft,
                    child: Text('Room Cleaning Checklist:', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 13)),
                  ),
                ),
                ...(room['checklist'] as List).map((chk) {
                  return CheckboxListTile(
                    dense: true,
                    title: Text(chk['item'], style: const TextStyle(fontSize: 13)),
                    value: chk['done'],
                    activeColor: Colors.teal.shade800,
                    onChanged: (val) {
                      setState(() {
                        chk['done'] = val;
                      });
                    },
                  );
                }).toList(),
                Padding(
                  padding: const EdgeInsets.all(12.0),
                  child: ElevatedButton.icon(
                    style: ElevatedButton.styleFrom(
                      backgroundColor: status == 'clean' ? Colors.green : Colors.teal.shade800,
                      minimumSize: const Size(double.infinity, 42),
                    ),
                    icon: const Icon(Icons.check_circle_outline_rounded, color: Colors.white),
                    label: Text(
                      status == 'dirty'
                          ? 'START CLEANING 🧹'
                          : status == 'cleaning'
                              ? 'MARK ROOM AS CLEAN & READY ✨'
                              : 'INSPECTED & APPROVED 👍',
                      style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold),
                    ),
                    onPressed: () {
                      setState(() {
                        if (status == 'dirty') {
                          room['status'] = 'cleaning';
                        } else if (status == 'cleaning') {
                          room['status'] = 'clean';
                        } else {
                          room['status'] = 'inspected';
                        }
                      });
                      ScaffoldMessenger.of(context).showSnackBar(
                        SnackBar(content: Text('${room['room_no']} status updated to ${room['status'].toUpperCase()}!')),
                      );
                    },
                  ),
                ),
              ],
            ),
          );
        },
      ),
    );
  }
}
