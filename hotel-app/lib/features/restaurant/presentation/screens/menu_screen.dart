import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_screenutil/flutter_screenutil.dart';
import 'package:go_router/go_router.dart';
import 'package:hotel_app/core/theme/app_theme.dart';
import 'package:hotel_app/features/restaurant/presentation/providers/restaurant_provider.dart';

class MenuScreen extends ConsumerWidget {
  const MenuScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    return DefaultTabController(
      length: 2,
      child: Scaffold(
        appBar: AppBar(
          title: const Text('Menu Management'),
          bottom: const TabBar(
            tabs: [
              Tab(text: 'Categories'),
              Tab(text: 'Items'),
            ],
          ),
        ),
        body: const TabBarView(
          children: [
            CategoriesTab(),
            ItemsTab(),
          ],
        ),
      ),
    );
  }
}

class CategoriesTab extends ConsumerWidget {
  const CategoriesTab({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final categoriesAsync = ref.watch(categoriesProvider);

    return categoriesAsync.when(
      data: (categories) {
        if (categories.isEmpty) {
          return Center(child: Text('No categories found.'));
        }
        return ListView.builder(
          padding: EdgeInsets.all(16.w),
          itemCount: categories.length,
          itemBuilder: (context, index) {
            final category = categories[index];
            return Card(
              child: ListTile(
                title: Text(category['name'] ?? ''),
                trailing: const Icon(Icons.chevron_right),
                onTap: () {
                   context.push('/restaurant/categories/${category['id']}', extra: category);
                },
              ),
            );
          },
        );
      },
      loading: () => const Center(child: CircularProgressIndicator()),
      error: (e, _) => Center(child: Text('Error: $e')),
    );
  }
}

class ItemsTab extends ConsumerWidget {
  const ItemsTab({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final itemsAsync = ref.watch(itemsProvider);

    return itemsAsync.when(
      data: (items) {
        if (items.isEmpty) {
          return Center(child: Text('No items found.'));
        }
        return ListView.builder(
          padding: EdgeInsets.all(16.w),
          itemCount: items.length,
          itemBuilder: (context, index) {
            final item = items[index];
            return Card(
              child: ListTile(
                title: Text(item['name'] ?? ''),
                subtitle: Text('${item['price']}'),
                trailing: const Icon(Icons.chevron_right),
                onTap: () {
                   context.push('/restaurant/items/${item['id']}', extra: item);
                },
              ),
            );
          },
        );
      },
      loading: () => const Center(child: CircularProgressIndicator()),
      error: (e, _) => Center(child: Text('Error: $e')),
    );
  }
}
