import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../providers/cart_provider.dart';
import '../../../shared/widgets/persistent_cart_bar.dart';

class BarMenuScreen extends StatefulWidget {
  const BarMenuScreen({super.key});

  @override
  State<BarMenuScreen> createState() => _BarMenuScreenState();
}

class _BarMenuScreenState extends State<BarMenuScreen> {
  final List<Map<String, dynamic>> _drinkCategories = [
    {
      'id': 'cocktails',
      'name': 'Signature Cocktails',
      'items': [
        {
          'id': 'c1',
          'name': 'Mojito',
          'description': 'Fresh mint, lime, rum, soda water',
          'price': 12.99,
          'image': 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b',
          'category': 'bar',
          'alcohol_content': 'Medium',
        },
        {
          'id': 'c2',
          'name': 'Margarita',
          'description': 'Tequila, triple sec, lime juice, salt rim',
          'price': 14.50,
          'image': 'https://images.unsplash.com/photo-1470337458703-46ad1756a187',
          'category': 'bar',
          'alcohol_content': 'Medium',
        },
        {
          'id': 'c3',
          'name': 'Old Fashioned',
          'description': 'Bourbon, sugar, bitters, orange peel',
          'price': 16.99,
          'image': 'https://images.unsplash.com/photo-1514361892635-6b07e31e75f9',
          'category': 'bar',
          'alcohol_content': 'Strong',
        },
      ],
    },
    {
      'id': 'wines',
      'name': 'Wines',
      'items': [
        {
          'id': 'w1',
          'name': 'Chardonnay',
          'description': 'California, buttery oak flavor',
          'price': 9.99,
          'image': 'https://images.unsplash.com/photo-1510812431401-41d2bd2722f3',
          'category': 'bar',
          'alcohol_content': 'Light',
        },
        {
          'id': 'w2',
          'name': 'Cabernet Sauvignon',
          'description': 'Full-bodied red wine, black currant notes',
          'price': 11.50,
          'image': 'https://images.unsplash.com/photo-1553361371-9b22f78e8b1d',
          'category': 'bar',
          'alcohol_content': 'Medium',
        },
        {
          'id': 'w3',
          'name': 'Rosé',
          'description': 'French rosé, crisp and refreshing',
          'price': 8.99,
          'image': 'https://images.unsplash.com/photo-1567306226416-28f0efdc88ce',
          'category': 'bar',
          'alcohol_content': 'Light',
        },
      ],
    },
    {
      'id': 'beers',
      'name': 'Beers & Ciders',
      'items': [
        {
          'id': 'b1',
          'name': 'Craft IPA',
          'description': 'Local craft beer, hoppy and aromatic',
          'price': 7.99,
          'image': 'https://images.unsplash.com/photo-1608270586620-248524c67de9',
          'category': 'bar',
          'alcohol_content': 'Medium',
        },
        {
          'id': 'b2',
          'name': 'Apple Cider',
          'description': 'Crisp apple cider, lightly sparkling',
          'price': 6.50,
          'image': 'https://images.unsplash.com/photo-1566633808645-70280c0a28f3',
          'category': 'bar',
          'alcohol_content': 'Light',
        },
        {
          'id': 'b3',
          'name': 'Stout',
          'description': 'Dark roasted beer, creamy texture',
          'price': 8.50,
          'image': 'https://images.unsplash.com/photo-1586993453037-b5d0c6b14f5c',
          'category': 'bar',
          'alcohol_content': 'Medium',
        },
      ],
    },
    {
      'id': 'non_alcoholic',
      'name': 'Non-Alcoholic',
      'items': [
        {
          'id': 'na1',
          'name': 'Virgin Mojito',
          'description': 'Mint, lime, soda water, no alcohol',
          'price': 6.99,
          'image': 'https://images.unsplash.com/photo-1556679343-c7306c1976bc',
          'category': 'bar',
          'alcohol_content': 'None',
        },
        {
          'id': 'na2',
          'name': 'Fresh Lemonade',
          'description': 'Homemade lemonade with mint',
          'price': 5.50,
          'image': 'https://images.unsplash.com/photo-1621506289937-a8e4df240d0b',
          'category': 'bar',
          'alcohol_content': 'None',
        },
        {
          'id': 'na3',
          'name': 'Iced Tea',
          'description': 'Sweetened iced tea with lemon',
          'price': 4.99,
          'image': 'https://images.unsplash.com/photo-1561047029-3000c68339ca',
          'category': 'bar',
          'alcohol_content': 'None',
        },
      ],
    },
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Bar Menu'),
        actions: [
          IconButton(
            icon: const Icon(Icons.filter_list),
            onPressed: () {
              _showFilterOptions(context);
            },
          ),
        ],
      ),
      body: Stack(
        children: [
          // Menu Content
          ListView(
            padding: const EdgeInsets.only(bottom: 100), // Space for cart bar
            children: [
              // Order Again Section
              _buildOrderAgainSection(),
              
              ..._drinkCategories.map((category) {
                return _buildCategorySection(category);
              }).toList(),
            ],
          ),

          // Persistent Cart Bar (floating at bottom)
          Positioned(
            bottom: 0,
            left: 0,
            right: 0,
            child: PersistentCartBar(
              categoryFilter: 'bar',
              onTap: () {
                // Navigate to cart/checkout
                _showBarCheckout(context);
              },
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildOrderAgainSection() {
    // Simulate a previous order
    final lastOrder = [
      _drinkCategories[0]['items'][0], // Mojito
      _drinkCategories[2]['items'][0], // Craft IPA
    ];

    return Container(
      margin: const EdgeInsets.fromLTRB(16, 16, 16, 0),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.blue.shade50,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: Colors.blue.shade200),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Row(
                children: [
                  Icon(Icons.history, color: Colors.blue),
                  SizedBox(width: 8),
                  Text(
                    'Last Order',
                    style: TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                      color: Colors.blue,
                    ),
                  ),
                ],
              ),
              ElevatedButton.icon(
                onPressed: () {
                  final cart = Provider.of<CartProvider>(context, listen: false);
                  for (var item in lastOrder) {
                    cart.addItem(CartItem(
                      id: item['id'],
                      name: item['name'],
                      description: item['description'],
                      price: item['price'],
                      image: item['image'],
                      category: item['category'],
                    ));
                  }
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(content: Text('Items added to cart')),
                  );
                },
                icon: const Icon(Icons.refresh, size: 16),
                label: const Text('Order Again'),
                style: ElevatedButton.styleFrom(
                  backgroundColor: Colors.blue,
                  foregroundColor: Colors.white,
                ),
              ),
            ],
          ),
          const SizedBox(height: 12),
          Text(
            lastOrder.map((item) => item['name']).join(', '),
            style: TextStyle(
              color: Colors.grey.shade700,
              fontSize: 14,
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
        Container(
          padding: const EdgeInsets.fromLTRB(16, 24, 16, 12),
          decoration: BoxDecoration(
            color: Colors.blue.shade50,
            border: Border(
              bottom: BorderSide(color: Colors.blue.shade100),
            ),
          ),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(
                category['name'],
                style: const TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.bold,
                  color: Colors.blue,
                ),
              ),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                decoration: BoxDecoration(
                  color: Colors.blue.shade100,
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Text(
                  '${category['items'].length} items',
                  style: const TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.bold,
                    color: Colors.blue,
                  ),
                ),
              ),
            ],
          ),
        ),

        // Category Items
        ...(category['items'] as List).map((item) {
          return _buildDrinkItem(item);
        }).toList(),
      ],
    );
  }

  Widget _buildDrinkItem(Map<String, dynamic> item) {
    return Card(
      margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
      elevation: 2,
      child: Padding(
        padding: const EdgeInsets.all(12),
        child: Row(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Drink Image with Alcohol Badge
            Stack(
              children: [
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
                Positioned(
                  top: 4,
                  right: 4,
                  child: Container(
                    padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                    decoration: BoxDecoration(
                      color: _getAlcoholColor(item['alcohol_content']),
                      borderRadius: BorderRadius.circular(4),
                    ),
                    child: Text(
                      item['alcohol_content'][0],
                      style: const TextStyle(
                        color: Colors.white,
                        fontSize: 10,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                  ),
                ),
              ],
            ),
            const SizedBox(width: 16),

            // Drink Details
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                        item['name'],
                        style: const TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                        decoration: BoxDecoration(
                          color: _getAlcoholColor(item['alcohol_content']).withOpacity(0.1),
                          borderRadius: BorderRadius.circular(4),
                          border: Border.all(
                            color: _getAlcoholColor(item['alcohol_content']).withOpacity(0.3),
                          ),
                        ),
                        child: Text(
                          item['alcohol_content'],
                          style: TextStyle(
                            fontSize: 10,
                            fontWeight: FontWeight.bold,
                            color: _getAlcoholColor(item['alcohol_content']),
                          ),
                        ),
                      ),
                    ],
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
                                Container(
                                  width: 30,
                                  alignment: Alignment.center,
                                  child: Text(
                                    '${cartItem.quantity}',
                                    style: const TextStyle(fontWeight: FontWeight.bold),
                                  ),
                                ),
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

                          return ElevatedButton.icon(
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
                            icon: const Icon(Icons.add_shopping_cart, size: 16),
                            label: const Text('Add'),
                            style: ElevatedButton.styleFrom(
                              padding: const EdgeInsets.symmetric(
                                  horizontal: 16, vertical: 8),
                              backgroundColor: Colors.blue,
                            ),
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

  Color _getAlcoholColor(String alcoholContent) {
    switch (alcoholContent.toLowerCase()) {
      case 'none':
        return Colors.green;
      case 'light':
        return Colors.blue;
      case 'medium':
        return Colors.orange;
      case 'strong':
        return Colors.red;
      default:
        return Colors.grey;
    }
  }

  void _showFilterOptions(BuildContext context) {
    showModalBottomSheet(
      context: context,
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
                'Filter Drinks',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 16),
              const Text(
                'Filter by alcohol content:',
                style: TextStyle(fontSize: 16),
              ),
              const SizedBox(height: 12),
              Wrap(
                spacing: 8,
                runSpacing: 8,
                children: [
                  FilterChip(
                    label: const Text('All'),
                    selected: true,
                    onSelected: (selected) {},
                  ),
                  FilterChip(
                    label: const Text('Non-Alcoholic'),
                    selected: false,
                    onSelected: (selected) {},
                  ),
                  FilterChip(
                    label: const Text('Light'),
                    selected: false,
                    onSelected: (selected) {},
                  ),
                  FilterChip(
                    label: const Text('Medium'),
                    selected: false,
                    onSelected: (selected) {},
                  ),
                  FilterChip(
                    label: const Text('Strong'),
                    selected: false,
                    onSelected: (selected) {},
                  ),
                ],
              ),
              const SizedBox(height: 20),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: () => Navigator.pop(context),
                  child: const Text('Apply Filters'),
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  void _showBarCheckout(BuildContext context) {
    final cart = Provider.of<CartProvider>(context, listen: false);
    final barItems = cart.getItemsByCategory('bar');

    if (barItems.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('Your bar cart is empty'),
        ),
      );
      return;
    }

    // Check age verification for alcoholic drinks
    final hasAlcoholicDrinks = barItems.any((item) {
      final drink = _drinkCategories
          .expand((cat) => cat['items'] as List)
          .firstWhere((d) => d['id'] == item.id, orElse: () => {});
      return drink.isNotEmpty && drink['alcohol_content'] != 'None';
    });

    if (hasAlcoholicDrinks) {
      _showAgeVerification(context, barItems);
    } else {
      _processBarOrder(context, barItems);
    }
  }

  void _showAgeVerification(BuildContext context, List<CartItem> barItems) {
    showDialog(
      context: context,
      builder: (context) {
        return AlertDialog(
          title: const Text('Age Verification'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(Icons.warning, size: 48, color: Colors.orange),
              const SizedBox(height: 16),
              const Text(
                'Your order contains alcoholic beverages.',
                style: TextStyle(fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 8),
              const Text(
                'You must be 21 years or older to purchase alcoholic drinks.',
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 16),
              TextFormField(
                decoration: const InputDecoration(
                  labelText: 'Date of Birth',
                  hintText: 'MM/DD/YYYY',
                  border: OutlineInputBorder(),
                ),
              ),
            ],
          ),
          actions: [
            TextButton(
              onPressed: () => Navigator.pop(context),
              child: const Text('Cancel'),
            ),
            ElevatedButton(
              onPressed: () {
                Navigator.pop(context);
                _processBarOrder(context, barItems);
              },
              child: const Text('Verify & Continue'),
            ),
          ],
        );
      },
    );
  }

  void _processBarOrder(BuildContext context, List<CartItem> barItems) {
    final cart = Provider.of<CartProvider>(context, listen: false);
    final totalAmount = cart.getCategoryTotal('bar');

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
              const Icon(Icons.local_bar, size: 64, color: Colors.blue),
              const SizedBox(height: 16),
              const Text(
                'Bar Order Summary',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 16),
              ListView.builder(
                shrinkWrap: true,
                itemCount: barItems.length,
                itemBuilder: (context, index) {
                  final item = barItems[index];
                  return ListTile(
                    leading: const Icon(Icons.local_drink),
                    title: Text(item.name),
                    subtitle: Text('Quantity: ${item.quantity}'),
                    trailing: Text('\$${item.total.toStringAsFixed(2)}'),
                  );
                },
              ),
              const Divider(),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text(
                    'Total',
                    style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                  Text(
                    '\$${totalAmount.toStringAsFixed(2)}',
                    style: const TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.bold,
                      color: Colors.blue,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 24),
              const Text(
                'Where would you like to enjoy your drinks?',
                style: TextStyle(fontSize: 16),
              ),
              const SizedBox(height: 16),
              Row(
                children: [
                  Expanded(
                    child: OutlinedButton.icon(
                      onPressed: () {
                        _completeOrder(context, 'bar_area', barItems);
                      },
                      icon: const Icon(Icons.chair),
                      label: const Text('Bar Area'),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: OutlinedButton.icon(
                      onPressed: () {
                        _completeOrder(context, 'room_service', barItems);
                      },
                      icon: const Icon(Icons.hotel),
                      label: const Text('Room'),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),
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

  void _completeOrder(BuildContext context, String location, List<CartItem> barItems) {
    final cart = Provider.of<CartProvider>(context, listen: false);
    
    showDialog(
      context: context,
      builder: (context) {
        return AlertDialog(
          title: const Text('Order Placed!'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(Icons.check_circle, size: 64, color: Colors.green),
              const SizedBox(height: 16),
              Text(
                'Your drinks will be served at the ${location.replaceAll('_', ' ')}.',
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 8),
              const Text(
                'Estimated preparation time: 10-15 minutes',
                style: TextStyle(fontStyle: FontStyle.italic),
              ),
            ],
          ),
          actions: [
            TextButton(
              onPressed: () {
                Navigator.pop(context); // Close success dialog
                Navigator.pop(context); // Close order summary
                // Clear bar items from cart
                for (final item in barItems) {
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