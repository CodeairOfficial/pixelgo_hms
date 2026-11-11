import 'package:flutter/material.dart';

class PosKotScreen extends StatefulWidget {
  const PosKotScreen({Key? key}) : super(key: key);

  @override
  State<PosKotScreen> createState() => _PosKotScreenState();
}

class _PosKotScreenState extends State<PosKotScreen> {
  int? _selectedTableId;
  final List<Map<String, dynamic>> _cartItems = [];

  final List<Map<String, dynamic>> _tables = [
    {'id': 1, 'name': 'Table T-01', 'seats': 4, 'status': 'occupied', 'order_val': 1250},
    {'id': 2, 'name': 'Table T-02', 'seats': 2, 'status': 'vacant', 'order_val': 0},
    {'id': 3, 'name': 'Table T-03', 'seats': 6, 'status': 'vacant', 'order_val': 0},
    {'id': 4, 'name': 'Table T-04', 'seats': 4, 'status': 'occupied', 'order_val': 3400},
    {'id': 5, 'name': 'VIP Lounge L-1', 'seats': 8, 'status': 'reserved', 'order_val': 0},
    {'id': 6, 'name': 'Poolside P-02', 'seats': 2, 'status': 'vacant', 'order_val': 0},
  ];

  final List<Map<String, dynamic>> _menuItems = [
    {'id': 501, 'name': 'Paneer Butter Masala', 'price': 340, 'category': 'Main Course'},
    {'id': 502, 'name': 'Butter Naan', 'price': 60, 'category': 'Breads'},
    {'id': 503, 'name': 'Dal Makhani', 'price': 290, 'category': 'Main Course'},
    {'id': 504, 'name': 'Chicken Tikka Biryani', 'price': 420, 'category': 'Biryani'},
    {'id': 505, 'name': 'Virgin Mojito', 'price': 180, 'category': 'Beverages'},
    {'id': 506, 'name': 'Gulab Jamun with Ice Cream', 'price': 150, 'category': 'Desserts'},
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFF0B0F17),
      appBar: AppBar(
        title: const Text('POS & KOT Table Operations'),
        backgroundColor: const Color(0xFF0B0F17),
        elevation: 0,
        actions: [
          IconButton(
            icon: const Icon(Icons.print_rounded, color: Color(0xFFD4AF37)),
            tooltip: 'ESC/POS Bluetooth Printer Settings',
            onPressed: () {
              ScaffoldMessenger.of(context).showSnackBar(
                const SnackBar(content: Text('ESC/POS Bluetooth Thermal Printer Connected: 58mm')),
              );
            },
          ),
        ],
      ),
      body: Row(
        children: [
          // Left: Table Selector & Menu Grid
          Expanded(
            flex: 6,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Padding(
                  padding: EdgeInsets.symmetric(horizontal: 14.0, vertical: 8.0),
                  child: Text('SELECT DINING TABLE:', style: TextStyle(color: Color(0xFFD4AF37), fontWeight: FontWeight.bold, fontSize: 11, letterSpacing: 1.0)),
                ),
                SizedBox(
                  height: 90,
                  child: ListView.builder(
                    scrollDirection: Axis.horizontal,
                    padding: const EdgeInsets.symmetric(horizontal: 12),
                    itemCount: _tables.length,
                    itemBuilder: (context, index) {
                      final table = _tables[index];
                      final isSelected = _selectedTableId == table['id'];
                      final isOccupied = table['status'] == 'occupied';
                      final isReserved = table['status'] == 'reserved';

                      Color borderColor = isSelected
                          ? const Color(0xFFD4AF37)
                          : isOccupied
                              ? Colors.redAccent
                              : isReserved
                                  ? Colors.amber
                                  : const Color(0xFF0A6C3A); // Mistral green (was Colors.emeraldGreen, which does not exist)

                      return GestureDetector(
                        onTap: () => setState(() => _selectedTableId = table['id']),
                        child: Container(
                          width: 110,
                          margin: const EdgeInsets.only(right: 10),
                          padding: const EdgeInsets.all(10),
                          decoration: BoxDecoration(
                            color: isSelected ? const Color(0xFF1E293B) : const Color(0xFF151D2A),
                            border: Border.all(color: borderColor, width: isSelected ? 2.0 : 1.0),
                            borderRadius: BorderRadius.circular(14),
                          ),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Text(table['name'], style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 12), maxLines: 1),
                              const SizedBox(height: 4),
                              Row(
                                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                children: [
                                  Text('${table['seats']} Seats', style: const TextStyle(color: Colors.white54, fontSize: 10)),
                                  Container(
                                    padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                                    decoration: BoxDecoration(
                                      color: borderColor.withOpacity(0.2),
                                      borderRadius: BorderRadius.circular(6),
                                    ),
                                    child: Text(table['status'].toString().substring(0, 3).toUpperCase(), style: TextStyle(color: borderColor, fontSize: 9, fontWeight: FontWeight.bold)),
                                  ),
                                ],
                              ),
                            ],
                          ),
                        ),
                      );
                    },
                  ),
                ),
                const Divider(color: Colors.white12),
                const Padding(
                  padding: EdgeInsets.symmetric(horizontal: 14.0, vertical: 4.0),
                  child: Text('RESTAURANT MENU:', style: TextStyle(color: Color(0xFFD4AF37), fontWeight: FontWeight.bold, fontSize: 11, letterSpacing: 1.0)),
                ),
                Expanded(
                  child: GridView.builder(
                    padding: const EdgeInsets.all(12),
                    gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                      crossAxisCount: 2,
                      childAspectRatio: 2.2,
                      crossAxisSpacing: 10,
                      mainAxisSpacing: 10,
                    ),
                    itemCount: _menuItems.length,
                    itemBuilder: (context, index) {
                      final item = _menuItems[index];
                      return InkWell(
                        onTap: () {
                          if (_selectedTableId == null) {
                            ScaffoldMessenger.of(context).showSnackBar(
                              const SnackBar(content: Text('Please select a dining table first!')),
                            );
                            return;
                          }
                          setState(() => _cartItems.add(item));
                        },
                        child: Container(
                          padding: const EdgeInsets.all(10),
                          decoration: BoxDecoration(
                            color: const Color(0xFF1E293B),
                            border: Border.all(color: Colors.white.withOpacity(0.1)),
                            borderRadius: BorderRadius.circular(14),
                          ),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Text(item['name'], style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 12), maxLines: 1),
                              const SizedBox(height: 4),
                              Row(
                                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                children: [
                                  Text('₹${item['price']}', style: const TextStyle(color: Color(0xFFD4AF37), fontWeight: FontWeight.bold, fontSize: 13)),
                                  const Icon(Icons.add_circle_rounded, size: 22, color: Color(0xFFD4AF37)),
                                ],
                              ),
                            ],
                          ),
                        ),
                      );
                    },
                  ),
                ),
              ],
            ),
          ),

          // Right: Active KOT Sidebar
          Expanded(
            flex: 4,
            child: Container(
              color: const Color(0xFF151D2A),
              padding: const EdgeInsets.all(14),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    'Active KOT Cart (${_selectedTableId != null ? 'Table T-0$_selectedTableId' : 'No Table Selected'})',
                    style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 14),
                  ),
                  const Divider(color: Colors.white12),
                  Expanded(
                    child: _cartItems.isEmpty
                        ? const Center(child: Text('No items in KOT cart.', style: TextStyle(color: Colors.white38)))
                        : ListView.builder(
                            itemCount: _cartItems.length,
                            itemBuilder: (context, idx) {
                              final item = _cartItems[idx];
                              return ListTile(
                                dense: true,
                                title: Text(item['name'], style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w600)),
                                subtitle: Text('₹${item['price']}', style: const TextStyle(color: Color(0xFFD4AF37))),
                                trailing: IconButton(
                                  icon: const Icon(Icons.delete_outline_rounded, color: Colors.redAccent, size: 18),
                                  onPressed: () => setState(() => _cartItems.removeAt(idx)),
                                ),
                              );
                            },
                          ),
                  ),
                  const Divider(color: Colors.white12),
                  ElevatedButton.icon(
                    style: ElevatedButton.styleFrom(
                      backgroundColor: const Color(0xFFD4AF37),
                      minimumSize: const Size(double.infinity, 48),
                    ),
                    icon: const Icon(Icons.local_fire_department_rounded, color: Colors.black),
                    label: const Text('FIRE KOT TO KITCHEN KDS 🔔', style: TextStyle(color: Colors.black, fontWeight: FontWeight.bold, fontSize: 12)),
                    onPressed: _cartItems.isEmpty
                        ? null
                        : () {
                            ScaffoldMessenger.of(context).showSnackBar(
                              const SnackBar(
                                content: Text('KOT Fired to Kitchen Display System (KDS)! Status: Kitchen Received 🔔'),
                                backgroundColor: Colors.green,
                              ),
                            );
                            setState(() => _cartItems.clear());
                          },
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}
