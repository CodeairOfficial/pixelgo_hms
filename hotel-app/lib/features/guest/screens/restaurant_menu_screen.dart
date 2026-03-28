import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../providers/cart_provider.dart';
import '../../../shared/widgets/persistent_cart_bar.dart';

class RestaurantMenuScreen extends StatefulWidget {
  const RestaurantMenuScreen({super.key});

  @override
  State<RestaurantMenuScreen> createState() => _RestaurantMenuScreenState();
}

class _RestaurantMenuScreenState extends State<RestaurantMenuScreen> {
  final List<Map<String, dynamic>> _menuCategories = [
    {
      'id': 'starters',
      'name': 'Starters',
      'items': [
        {
          'id': 's1',
          'name': 'Spring Rolls',
          'description': 'Crispy vegetable spring rolls with sweet chili sauce',
          'price': 8.99,
          'image': 'https://images.unsplash.com/photo-1563245372-f21724e3856d',
          'category': 'restaurant',
        },
        {
          'id': 's2',
          'name': 'Garlic Bread',
          'description': 'Freshly baked bread with garlic butter and herbs',
          'price': 6.50,
          'image': 'https://images.unsplash.com/photo-1573140247632-f8fd74997d5c',
          'category': 'restaurant',
        },
        {
          'id': 's3',
          'name': 'Chicken Wings',
          'description': 'Crispy chicken wings with BBQ or Buffalo sauce',
          'price': 12.99,
          'image': 'https://images.unsplash.com/photo-1567620832903-9fc6debc209f',
          'category': 'restaurant',
        },
      ],
    },
    {
      'id': 'main_course',
      'name': 'Main Course',
      'items': [
        {
          'id': 'm1',
          'name': 'Grilled Salmon',
          'description': 'Atlantic salmon with lemon butter sauce and vegetables',
          'price': 24.99,
          'image': 'https://images.unsplash.com/photo-1467003909585-2f8a72700288',
          'category': 'restaurant',
        },
        {
          'id': 'm2',
          'name': 'Beef Steak',
          'description': '8oz ribeye steak with mashed potatoes and gravy',
          'price': 28.50,
          'image': 'https://images.unsplash.com/photo-1600891964092-4316c288032e',
          'category': 'restaurant',
        },
        {
          'id': 'm3',
          'name': 'Vegetable Pasta',
          'description': 'Penne pasta with seasonal vegetables in tomato sauce',
          'price': 16.99,
          'image': 'https://images.unsplash.com/photo-1551183053-bf91a1d81141',
          'category': 'restaurant',
        },
      ],
    },
    {
      'id': 'desserts',
      'name': 'Desserts',
      'items': [
        {
          'id': 'd1',
          'name': 'Chocolate Lava Cake',
          'description': 'Warm chocolate cake with molten center and vanilla ice cream',
          'price': 9.99,
          'image': 'https://images.unsplash.com/photo-1624353365286-3f8d62dadadf',
          'category': 'restaurant',
        },
        {
          'id': 'd2',
          'name': 'Cheesecake',
          'description': 'New York style cheesecake with berry compote',
          'price': 8.50,
          'image': 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e',
          'category': 'restaurant',
        },
      ],
    },
    {
      'id': 'beverages',
      'name': 'Beverages',
      'items': [
        {
          'id': 'b1',
          'name': 'Fresh Orange Juice',
          'description': 'Freshly squeezed orange juice',
          'price': 5.99,
          'image': 'https://images.unsplash.com/photo-1621506289937-a8e4df240d0b',
          'category': 'restaurant',
        },
        {
          'id': 'b2',
          'name': 'Iced Coffee',
          'description': 'Cold brew coffee with milk and ice',
          'price': 6.50,
          'image': 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735',
          'category': 'restaurant',
        },
      ],
    },
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Restaurant Menu'),
        actions: [
          IconButton(
            icon: const Icon(Icons.search),
            onPressed: () {
              // Search functionality
            },
          ),
        ],
      ),
      body: Stack(
        children: [
          // Menu Content
          ListView.builder(
            padding: const EdgeInsets.only(bottom: 100), // Space for cart bar
            itemCount: _menuCategories.length,
            itemBuilder: (context, categoryIndex) {
              final category = _menuCategories[categoryIndex];
              return _buildCategorySection(category);
            },
          ),

          // Persistent Cart Bar (floating at bottom)
          Positioned(
            bottom: 0,
            left: 0,
            right: 0,
            child: PersistentCartBar(
              categoryFilter: 'restaurant',
              onTap: () {
                // Navigate to cart/checkout
                _showCheckoutOptions(context);
              },
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildCategorySection(Map<String, dynamic> category) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        // Category Header
        Padding(
          padding: const EdgeInsets.fromLTRB(16, 24, 16, 12),
          child: Text(
            category['name'],
            style: const TextStyle(
              fontSize: 22,
              fontWeight: FontWeight.bold,
            ),
          ),
        ),

        // Category Items
        ...(category['items'] as List).map((item) {
          return _buildMenuItem(item);
        }).toList(),
      ],
    );
  }

  Widget _buildMenuItem(Map<String, dynamic> item) {
    return Card(
      margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
      child: Padding(
        padding: const EdgeInsets.all(12),
        child: Row(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Item Image
            Container(
              width: 80,
              height: 80,
              decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(8),
                image: DecorationImage(
                  image: NetworkImage(item['image']),
                  fit: BoxFit.cover,
                ),
              ),
            ),
            const SizedBox(width: 16),

            // Item Details
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    item['name'],
                    style: const TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    item['description'],
                    style: TextStyle(
                      fontSize: 14,
                      color: Colors.grey.shade600,
                    ),
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
                  ),
                  const SizedBox(height: 8),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                        '\$${item['price'].toStringAsFixed(2)}',
                        style: const TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                          color: Colors.blue,
                        ),
                      ),
                      Consumer<CartProvider>(
                        builder: (context, cart, child) {
                          final cartItem = cart.items
                              .firstWhere((i) => i.id == item['id'], orElse: () => CartItem(
                                    id: '',
                                    name: '',
                                    description: '',
                                    price: 0,
                                    category: '',
                                  ));
                          final isInCart = cartItem.id.isNotEmpty;

                          if (isInCart) {
                            return Row(
                              children: [
                                IconButton(
                                  icon: const Icon(Icons.remove, size: 20),
                                  onPressed: () {
                                    cart.decrementQuantity(item['id']);
                                  },
                                ),
                                Text('${cartItem.quantity}'),
                                IconButton(
                                  icon: const Icon(Icons.add, size: 20),
                                  onPressed: () {
                                    cart.addItem(CartItem(
                                      id: item['id'],
                                      name: item['name'],
                                      description: item['description'],
                                      price: item['price'].toDouble(),
                                      image: item['image'],
                                      category: item['category'],
                                    ));
                                  },
                                ),
                              ],
                            );
                          }

                          return ElevatedButton(
                            onPressed: () {
                              cart.addItem(CartItem(
                                id: item['id'],
                                name: item['name'],
                                description: item['description'],
                                price: item['price'].toDouble(),
                                image: item['image'],
                                category: item['category'],
                              ));
                            },
                            style: ElevatedButton.styleFrom(
                              padding: const EdgeInsets.symmetric(
                                  horizontal: 16, vertical: 8),
                              backgroundColor: Colors.blue,
                            ),
                            child: const Text('Add to Cart'),
                          );
                        },
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  void _showCheckoutOptions(BuildContext context) {
    final cart = Provider.of<CartProvider>(context, listen: false);
    final restaurantItems = cart.getItemsByCategory('restaurant');

    if (restaurantItems.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Your restaurant cart is empty'),
        ),
      );
      return;
    }

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) {
        return Container(
          padding: const EdgeInsets.all(20),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Text(
                'Checkout Options',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 16),
              const Text(
                'How would you like to receive your order?',
                style: TextStyle(fontSize: 16),
              ),
              const SizedBox(height: 24),
              ListTile(
                leading: const Icon(Icons.restaurant, color: Colors.blue),
                title: const Text('Dine In'),
                subtitle: const Text('Enjoy your meal in our restaurant'),
                trailing: const Icon(Icons.chevron_right),
                onTap: () {
                  Navigator.pop(context);
                  _processOrder(context, 'dine_in');
                },
              ),
              const Divider(),
              ListTile(
                leading: const Icon(Icons.delivery_dining, color: Colors.green),
                title: const Text('Room Service'),
                subtitle: const Text('Delivered to your room'),
                trailing: const Icon(Icons.chevron_right),
                onTap: () {
                  Navigator.pop(context);
                  _processOrder(context, 'room_service');
                },
              ),
              const Divider(),
              ListTile(
                leading: const Icon(Icons.takeout_dining, color: Colors.orange),
                title: const Text('Takeaway'),
                subtitle: const Text('Pick up at the counter'),
                trailing: const Icon(Icons.chevron_right),
                onTap: () {
                  Navigator.pop(context);
                  _processOrder(context, 'takeaway');
                },
              ),
              const SizedBox(height: 20),
              SizedBox(
                width: double.infinity,
                child: OutlinedButton(
                  onPressed: () => Navigator.pop(context),
                  child: const Text('Continue Shopping'),
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  void _processOrder(BuildContext context, String orderType) {
    final cart = Provider.of<CartProvider>(context, listen: false);
    final restaurantItems = cart.getItemsByCategory('restaurant');
    final totalAmount = cart.getCategoryTotal('restaurant');

    // Show order confirmation
    showDialog(
      context: context,
      builder: (context) {
        return AlertDialog(
          title: const Text('Order Confirmation'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text('Order Type: ${orderType.replaceAll('_', ' ').toUpperCase()}'),
              const SizedBox(height: 12),
              Text('Items: ${restaurantItems.length}'),
              Text('Total: \$${totalAmount.toStringAsFixed(2)}'),
              const SizedBox(height: 16),
              const Text(
                'Your order has been placed successfully!',
                style: TextStyle(fontWeight: FontWeight.bold),
              ),
            ],
          ),
          actions: [
            TextButton(
              onPressed: () {
                Navigator.pop(context);
                // Clear only restaurant items from cart
                for (final item in restaurantItems) {
                  cart.removeItem(item.id);
                }
              },
              child: const Text('OK'),
            ),
          ],
        );
      },
    );
  }
}