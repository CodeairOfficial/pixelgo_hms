import 'package:flutter/material.dart';

class KdsScreen extends StatefulWidget {
  const KdsScreen({Key? key}) : super(key: key);

  @override
  State<KdsScreen> createState() => _KdsScreenState();
}

class _KdsScreenState extends State<KdsScreen> {
  final List<Map<String, dynamic>> _kotTickets = [
    {
      'id': 'KOT-8801',
      'table': 'Table T-01',
      'waiter': 'Ramesh Waiter',
      'timer': '04:12 mins ago',
      'status': 1, // 1: Received, 2: Prepping, 3: Ready
      'items': [
        {'name': '2x Paneer Butter Masala', 'notes': 'Extra spicy'},
        {'name': '4x Butter Naan', 'notes': 'Crispy'},
      ],
    },
    {
      'id': 'KOT-8802',
      'table': 'Room 304 (In-Room Dining)',
      'waiter': 'Guest App',
      'timer': '11:45 mins ago',
      'status': 2, // Prepping
      'items': [
        {'name': '1x Chicken Biryani', 'notes': 'Less oil'},
        {'name': '1x Virgin Mojito', 'notes': 'Chilled'},
      ],
    },
    {
      'id': 'KOT-8803',
      'table': 'Table T-04',
      'waiter': 'Priya Waiter',
      'timer': '18:30 mins ago',
      'status': 3, // Ready
      'items': [
        {'name': '1x Dal Makhani', 'notes': ''},
        {'name': '2x Jeera Rice', 'notes': ''},
      ],
    },
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFF0B0F17),
      appBar: AppBar(
        title: const Text('Kitchen Display System (KDS)'),
        backgroundColor: const Color(0xFF0B0F17),
        elevation: 0,
        actions: [
          IconButton(
            icon: const Icon(Icons.volume_up_rounded, color: Color(0xFFD4AF37)),
            onPressed: () {
              ScaffoldMessenger.of(context).showSnackBar(
                const SnackBar(content: Text('KDS Audio Chime Alert: Active 🔔')),
              );
            },
          ),
        ],
      ),
      body: Container(
        padding: const EdgeInsets.all(12),
        child: GridView.builder(
          gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
            crossAxisCount: 2,
            childAspectRatio: 0.85,
            crossAxisSpacing: 12,
            mainAxisSpacing: 12,
          ),
          itemCount: _kotTickets.length,
          itemBuilder: (context, idx) {
            final ticket = _kotTickets[idx];
            final status = ticket['status'] as int;

            Color headerColor = status == 1
                ? Colors.redAccent
                : status == 2
                    ? const Color(0xFFD4AF37)
                    : Colors.green;

            String statusLabel = status == 1
                ? 'RECEIVED 🔔'
                : status == 2
                    ? 'PREPPING...'
                    : 'READY FOR PICKUP ✅';

            return Container(
              decoration: BoxDecoration(
                color: const Color(0xFF1E293B),
                borderRadius: BorderRadius.circular(16),
                border: Border.all(color: headerColor.withOpacity(0.4), width: 1.5),
                boxShadow: [
                  BoxShadow(color: Colors.black.withOpacity(0.3), blurRadius: 10, offset: const Offset(0, 4)),
                ],
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Container(
                    padding: const EdgeInsets.all(10),
                    decoration: BoxDecoration(
                      color: headerColor.withOpacity(0.2),
                      borderRadius: const BorderRadius.vertical(top: Radius.circular(16)),
                      border: Border(bottom: BorderSide(color: headerColor)),
                    ),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text(
                          '${ticket['id']} • ${ticket['table']}',
                          style: TextStyle(color: headerColor, fontWeight: FontWeight.bold, fontSize: 12),
                        ),
                        Text(
                          ticket['timer'],
                          style: const TextStyle(color: Colors.white70, fontSize: 10),
                        ),
                      ],
                    ),
                  ),
                  Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                    child: Text('Order By: ${ticket['waiter']}', style: const TextStyle(color: Colors.white54, fontSize: 11)),
                  ),
                  const Divider(color: Colors.white12),
                  Expanded(
                    child: ListView.builder(
                      padding: const EdgeInsets.symmetric(horizontal: 10),
                      itemCount: (ticket['items'] as List).length,
                      itemBuilder: (c, i) {
                        final item = ticket['items'][i];
                        return Padding(
                          padding: const EdgeInsets.symmetric(vertical: 4),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(item['name'], style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 13)),
                              if (item['notes'].isNotEmpty)
                                Text('Note: ${item['notes']}', style: const TextStyle(color: Color(0xFFD4AF37), fontSize: 10, fontStyle: FontStyle.italic)),
                            ],
                          ),
                        );
                      },
                    ),
                  ),
                  Container(
                    padding: const EdgeInsets.all(8),
                    child: ElevatedButton(
                      style: ElevatedButton.styleFrom(
                        backgroundColor: headerColor,
                        minimumSize: const Size(double.infinity, 38),
                      ),
                      onPressed: () {
                        setState(() {
                          if (ticket['status'] < 3) {
                            ticket['status'] = ticket['status'] + 1;
                          } else {
                            _kotTickets.removeAt(idx);
                          }
                        });
                      },
                      child: Text(
                        status == 1
                            ? 'START PREPARATION 🍳'
                            : status == 2
                                ? 'MARK AS READY ✅'
                                : 'DISPATCH / SERVE 🚀',
                        style: TextStyle(color: status == 2 ? Colors.black : Colors.white, fontWeight: FontWeight.bold, fontSize: 11),
                      ),
                    ),
                  ),
                ],
              ),
            );
          },
        ),
      ),
    );
  }
}
