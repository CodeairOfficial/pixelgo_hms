import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import '../../auth/providers/auth_provider.dart';
import '../providers/discovery_provider.dart';

/// Phase 4: Saved / Wishlist screen wired to live GET /api/v1/user/wishlist.
/// Displays guest's saved properties, allows 1-tap removal, and directs to outlet detail.
class SavedScreen extends StatefulWidget {
  const SavedScreen({super.key});

  @override
  State<SavedScreen> createState() => _SavedScreenState();
}

class _SavedScreenState extends State<SavedScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      final auth = context.read<AuthProvider>();
      if (auth.isAuthenticated) {
        context.read<DiscoveryProvider>().fetchWishlist();
      }
    });
  }

  void _openProperty(Map<String, dynamic> item) {
    final outletId = (item['outlet_id'] as num?)?.toInt();
    if (outletId != null && outletId > 0) {
      context.push('/discover/outlet/$outletId');
    }
  }

  Future<void> _removeItem(Map<String, dynamic> item) async {
    final outletId = (item['outlet_id'] as num?)?.toInt();
    final hotelId = (item['hotel_id'] as num?)?.toInt();
    try {
      await context.read<DiscoveryProvider>().toggleWishlist(
        outletId: outletId,
        hotelId: hotelId,
      );
    } catch (_) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Could not remove — try again')),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthProvider>();
    final provider = context.watch<DiscoveryProvider>();

    if (!auth.isAuthenticated) {
      return Scaffold(
        backgroundColor: MistralColors.bg,
        appBar: AppBar(title: const Text('Saved')),
        body: Center(
          child: Padding(
            padding: const EdgeInsets.all(32),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                const Icon(Icons.bookmark_outline, size: 48, color: MistralColors.muted),
                const SizedBox(height: 16),
                const Text(
                  'Sign in to view your saved places',
                  textAlign: TextAlign.center,
                  style: TextStyle(fontSize: 17, fontWeight: FontWeight.bold, color: MistralColors.ink),
                ),
                const SizedBox(height: 8),
                const Text(
                  'Save properties and dining venues across devices.',
                  textAlign: TextAlign.center,
                  style: TextStyle(color: MistralColors.muted, fontSize: 13),
                ),
                const SizedBox(height: 20),
                ElevatedButton(
                  onPressed: () => context.push('/login'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: MistralColors.steel950,
                    foregroundColor: Colors.white,
                  ),
                  child: const Text('SIGN IN'),
                ),
              ],
            ),
          ),
        ),
      );
    }

    final items = provider.wishlist;

    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        title: Text('Saved (${items.length})'),
      ),
      body: provider.loadingWishlist
          ? const Center(child: CircularProgressIndicator(color: MistralColors.steel950))
          : items.isEmpty
              ? _buildEmptyState()
              : RefreshIndicator(
                  onRefresh: () => provider.fetchWishlist(),
                  child: ListView.builder(
                    padding: const EdgeInsets.all(16),
                    itemCount: items.length,
                    itemBuilder: (context, index) {
                      final item = items[index];
                      final name = item['name']?.toString() ?? 'Saved Property';
                      final city = item['city']?.toString() ?? '';
                      final address = item['address']?.toString() ?? '';
                      final startingPrice = item['starting_price'] ?? 0;
                      final rating = item['rating'];
                      final reviewsCount = (item['reviews_count'] as num?)?.toInt() ?? 0;
                      final module = (item['module']?.toString() ?? 'hotel').toUpperCase();

                      return Card(
                        margin: const EdgeInsets.only(bottom: 12),
                        elevation: 1,
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12),
                          side: const BorderSide(color: MistralColors.line),
                        ),
                        child: InkWell(
                          borderRadius: BorderRadius.circular(12),
                          onTap: () => _openProperty(item),
                          child: Padding(
                            padding: const EdgeInsets.all(14),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Row(
                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                  children: [
                                    Container(
                                      padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                                      decoration: BoxDecoration(
                                        color: MistralColors.bgSoft,
                                        borderRadius: BorderRadius.circular(4),
                                      ),
                                      child: Text(
                                        module,
                                        style: const TextStyle(fontSize: 10, fontWeight: FontWeight.bold, color: MistralColors.ink2),
                                      ),
                                    ),
                                    IconButton(
                                      icon: const Icon(Icons.bookmark, color: MistralColors.orange, size: 22),
                                      tooltip: 'Remove from saved',
                                      onPressed: () => _removeItem(item),
                                    ),
                                  ],
                                ),
                                Text(
                                  name,
                                  style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                                  maxLines: 1,
                                  overflow: TextOverflow.ellipsis,
                                ),
                                if (address.isNotEmpty || city.isNotEmpty) ...[
                                  const SizedBox(height: 4),
                                  Text(
                                    [address, city].where((s) => s.isNotEmpty).join(', '),
                                    style: TextStyle(fontSize: 12, color: MistralColors.muted),
                                    maxLines: 1,
                                    overflow: TextOverflow.ellipsis,
                                  ),
                                ],
                                const Divider(height: 20),
                                Row(
                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                  children: [
                                    Column(
                                      crossAxisAlignment: CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          startingPrice > 0 ? '₹$startingPrice' : 'View options',
                                          style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                                        ),
                                        if (startingPrice > 0)
                                          Text('per night', style: TextStyle(fontSize: 11, color: MistralColors.muted)),
                                      ],
                                    ),
                                    if (reviewsCount > 0)
                                      Container(
                                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                                        decoration: BoxDecoration(
                                          color: MistralColors.greenDeep,
                                          borderRadius: BorderRadius.circular(6),
                                        ),
                                        child: Row(
                                          mainAxisSize: MainAxisSize.min,
                                          children: [
                                            const Icon(Icons.star, size: 12, color: Colors.white),
                                            const SizedBox(width: 3),
                                            Text(
                                              '$rating ($reviewsCount)',
                                              style: const TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.bold),
                                            ),
                                          ],
                                        ),
                                      ),
                                  ],
                                ),
                              ],
                            ),
                          ),
                        ),
                      );
                    },
                  ),
                ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(32),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.bookmark_outline, size: 48, color: MistralColors.muted),
            const SizedBox(height: 12),
            const Text('Nothing saved yet',
                style: TextStyle(fontSize: 17, fontWeight: FontWeight.w700, color: MistralColors.ink)),
            const SizedBox(height: 6),
            const Text(
              'Tap the bookmark icon on any property to save it here for later.',
              textAlign: TextAlign.center,
              style: TextStyle(color: MistralColors.muted, fontSize: 13),
            ),
            const SizedBox(height: 20),
            ElevatedButton(
              onPressed: () => context.go('/guest/dashboard'),
              style: ElevatedButton.styleFrom(
                backgroundColor: MistralColors.steel950,
                foregroundColor: Colors.white,
              ),
              child: const Text('DISCOVER PLACES'),
            ),
          ],
        ),
      ),
    );
  }
}
