import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../providers/discovery_provider.dart';
import 'location_picker_screen.dart';
import 'vendor_detail_screen.dart';
import 'outlet_detail_screen.dart';

class HomeFeedScreen extends StatefulWidget {
  const HomeFeedScreen({super.key});

  @override
  State<HomeFeedScreen> createState() => _HomeFeedScreenState();
}

class _HomeFeedScreenState extends State<HomeFeedScreen> {
  final List<String> _modules = ['', 'hotel', 'restaurant', 'bar', 'banquet', 'resort'];
  final List<Map<String, String>> _moduleMeta = const [
    {'label': 'All', 'icon': 'grid_view'},
    {'label': 'Hotels', 'icon': 'hotel'},
    {'label': 'Restaurant', 'icon': 'restaurant'},
    {'label': 'Bar', 'icon': 'local_bar'},
    {'label': 'Banquet', 'icon': 'celebration'},
    {'label': 'Resort', 'icon': 'pool'},
  ];
  int _selectedModule = 0;

  @override
  void initState() {
    super.initState();
    final provider = context.read<DiscoveryProvider>();
    if (provider.selectedCity.isEmpty) {
      WidgetsBinding.instance.addPostFrameCallback((_) {
        Navigator.of(context).pushReplacement(
          MaterialPageRoute(builder: (_) => const LocationPickerScreen()),
        );
      });
    }
  }

  IconData _moduleIcon(String label) {
    switch (label) {
      case 'Hotels':
        return Icons.hotel;
      case 'Restaurant':
        return Icons.restaurant;
      case 'Bar':
        return Icons.local_bar;
      case 'Banquet':
        return Icons.celebration;
      case 'Resort':
        return Icons.pool;
      default:
        return Icons.grid_view;
    }
  }

  void _changeLocation() async {
    final city = await Navigator.of(context).push<String>(
      MaterialPageRoute(builder: (_) => const LocationPickerScreen()),
    );
    if (city != null && mounted) {
      context.read<DiscoveryProvider>().setCity(city);
    }
  }

  int _outletCountFor(Map<String, dynamic> vendor, String module) {
    final modules = vendor['modules'] as List<dynamic>? ?? [];
    for (final mod in modules) {
      if (mod is Map &&
          (mod['code'] == module || mod['slug'] == module)) {
        final outlets = mod['outlets'] as List<dynamic>? ?? [];
        return outlets.length;
      }
    }
    return 0;
  }

  List<Map<String, dynamic>> _flattenOutlets(List<Map<String, dynamic>> vendors) {
    final outlets = <Map<String, dynamic>>[];
    for (final vendor in vendors) {
      final modules = vendor['modules'] as List<dynamic>? ?? [];
      for (final mod in modules) {
        if (mod is Map) {
          final moduleOutlets = mod['outlets'] as List<dynamic>? ?? [];
          for (final outlet in moduleOutlets) {
            if (outlet is Map) {
              outlets.add({
                ...outlet,
                'vendor_name': vendor['name'] ?? vendor['company_name'] ?? '',
                'vendor_slug': vendor['slug'] ?? '',
                'module': mod['code'] ?? mod['slug'] ?? '',
              });
            }
          }
        }
      }
    }
    return outlets;
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<DiscoveryProvider>();
    final theme = Theme.of(context);

    if (provider.selectedCity.isEmpty) {
      return const Scaffold(
        body: Center(child: CircularProgressIndicator()),
      );
    }

    return Scaffold(
      body: SafeArea(
        child: CustomScrollView(
          slivers: [
            SliverToBoxAdapter(
              child: _buildHeader(provider, theme),
            ),
            if (provider.hasExistingState && provider.lastViewedVendorSlug != null)
              SliverToBoxAdapter(child: _buildContinueExploring(provider, theme)),
            SliverToBoxAdapter(
              child: _buildModuleFilter(theme),
            ),
            if (provider.isLoading)
              const SliverFillRemaining(
                child: Center(child: CircularProgressIndicator()),
              )
            else if (provider.error != null)
              SliverFillRemaining(
                child: _buildError(provider),
              )
            else ...[
              SliverToBoxAdapter(
                child: _buildFeaturedVendors(provider, theme),
              ),
              SliverToBoxAdapter(
                child: _buildPopularOutlets(provider, theme),
              ),
              const SliverToBoxAdapter(child: SizedBox(height: 24)),
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildHeader(DiscoveryProvider provider, ThemeData theme) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(20, 16, 20, 8),
      child: Row(
        children: [
          GestureDetector(
            onTap: _changeLocation,
            child: Chip(
              avatar: Icon(
                Icons.location_on,
                size: 18,
                color: theme.colorScheme.primary,
              ),
              label: Text(
                provider.selectedCity,
                style: TextStyle(
                  color: theme.colorScheme.primary,
                  fontWeight: FontWeight.w600,
                ),
              ),
              backgroundColor: theme.colorScheme.primaryContainer,
              deleteIcon: Icon(
                Icons.keyboard_arrow_down,
                size: 18,
                color: theme.colorScheme.primary,
              ),
              onDeleted: _changeLocation,
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(24),
              ),
            ),
          ),
          const Spacer(),
          IconButton(
            icon: const Icon(Icons.search),
            onPressed: _changeLocation,
          ),
        ],
      ),
    );
  }

  Widget _buildContinueExploring(DiscoveryProvider provider, ThemeData theme) {
    final name = provider.lastViewedVendorName ?? '';
    final slug = provider.lastViewedVendorSlug ?? '';
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 4),
      child: Material(
        color: Colors.blue.shade50,
        borderRadius: BorderRadius.circular(12),
        child: InkWell(
          borderRadius: BorderRadius.circular(12),
          onTap: () {
            Navigator.of(context).push(
              MaterialPageRoute(builder: (_) => VendorDetailScreen(slug: slug)),
            );
          },
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
            child: Row(
              children: [
                Icon(Icons.history, size: 20, color: Colors.blue.shade700),
                const SizedBox(width: 10),
                Expanded(
                  child: Text('Continue exploring $name',
                    style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: Colors.blue.shade800)),
                ),
                const Icon(Icons.chevron_right, size: 20, color: Colors.blue),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildModuleFilter(ThemeData theme) {
    return SizedBox(
      height: 52,
      child: ListView.builder(
        scrollDirection: Axis.horizontal,
        padding: const EdgeInsets.symmetric(horizontal: 16),
        itemCount: _moduleMeta.length,
        itemBuilder: (context, index) {
          final meta = _moduleMeta[index];
          final selected = index == _selectedModule;
          return Padding(
            padding: const EdgeInsets.symmetric(horizontal: 4),
            child: FilterChip(
              selected: selected,
              label: Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Icon(
                    _moduleIcon(meta['label']!),
                    size: 18,
                    color: selected
                        ? theme.colorScheme.onPrimaryContainer
                        : theme.colorScheme.onSurfaceVariant,
                  ),
                  const SizedBox(width: 6),
                  Text(meta['label']!),
                ],
              ),
              onSelected: (val) {
                if (val) {
                  setState(() => _selectedModule = index);
                  final module = _modules[index];
                  context.read<DiscoveryProvider>().setModuleFilter(module);
                }
              },
              selectedColor: theme.colorScheme.primaryContainer,
              checkmarkColor: theme.colorScheme.onPrimaryContainer,
              side: BorderSide.none,
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(24),
              ),
            ),
          );
        },
      ),
    );
  }

  Widget _buildFeaturedVendors(DiscoveryProvider provider, ThemeData theme) {
    final vendors = provider.vendors;
    if (vendors.isEmpty) {
      return const SizedBox.shrink();
    }
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Padding(
          padding: const EdgeInsets.fromLTRB(20, 24, 20, 12),
          child: Text(
            'Featured Vendors',
            style: theme.textTheme.titleLarge?.copyWith(
              fontWeight: FontWeight.bold,
            ),
          ),
        ),
        SizedBox(
          height: 220,
          child: ListView.builder(
            scrollDirection: Axis.horizontal,
            padding: const EdgeInsets.symmetric(horizontal: 16),
            itemCount: vendors.length,
            itemBuilder: (context, index) {
              final vendor = vendors[index];
              return _buildVendorCard(vendor, theme);
            },
          ),
        ),
      ],
    );
  }

  Widget _buildVendorCard(Map<String, dynamic> vendor, ThemeData theme) {
    final name = vendor['name']?.toString() ??
        vendor['company_name']?.toString() ??
        'Vendor';
    final slug = vendor['slug']?.toString() ?? '';
    final logo = vendor['logo']?.toString();
    final allModules = [
      {'code': 'hotel', 'label': 'Hotels'},
      {'code': 'restaurant', 'label': 'Restaurants'},
      {'code': 'bar', 'label': 'Bars'},
      {'code': 'banquet', 'label': 'Banquets'},
      {'code': 'resort', 'label': 'Resorts'},
    ];
    final activeModules = allModules.where((m) {
      final count = _outletCountFor(vendor, m['code']!);
      return count > 0;
    }).toList();

    return GestureDetector(
      onTap: () {
        if (slug.isNotEmpty) {
          Navigator.of(context).push(
            MaterialPageRoute(
              builder: (_) => VendorDetailScreen(slug: slug),
            ),
          );
        }
      },
      child: Container(
        width: 180,
        margin: const EdgeInsets.only(right: 12),
        decoration: BoxDecoration(
          color: theme.colorScheme.surface,
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: theme.colorScheme.outlineVariant),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            ClipRRect(
              borderRadius:
                  const BorderRadius.vertical(top: Radius.circular(16)),
              child: logo != null && logo.isNotEmpty
                  ? Image.network(
                      logo,
                      height: 100,
                      width: double.infinity,
                      fit: BoxFit.cover,
                      errorBuilder: (_, __, ___) => _vendorLogoPlaceholder(
                          theme, name[0].toUpperCase()),
                    )
                  : _vendorLogoPlaceholder(theme, name[0].toUpperCase()),
            ),
            Padding(
              padding: const EdgeInsets.all(12),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    name,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 15,
                    ),
                  ),
                  const SizedBox(height: 6),
                  if (activeModules.isNotEmpty)
                    Wrap(
                      spacing: 4,
                      runSpacing: 4,
                      children: activeModules.map((m) {
                        return Container(
                          padding: const EdgeInsets.symmetric(
                            horizontal: 8,
                            vertical: 3,
                          ),
                          decoration: BoxDecoration(
                            color:
                                theme.colorScheme.primaryContainer.withOpacity(0.6),
                            borderRadius: BorderRadius.circular(8),
                          ),
                          child: Text(
                            '${m['label']}',
                            style: TextStyle(
                              fontSize: 10,
                              color: theme.colorScheme.onPrimaryContainer,
                              fontWeight: FontWeight.w500,
                            ),
                          ),
                        );
                      }).toList(),
                    ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _vendorLogoPlaceholder(ThemeData theme, String letter) {
    return Container(
      height: 100,
      width: double.infinity,
      color: theme.colorScheme.primaryContainer,
      child: Center(
        child: Text(
          letter,
          style: TextStyle(
            fontSize: 32,
            fontWeight: FontWeight.bold,
            color: theme.colorScheme.primary,
          ),
        ),
      ),
    );
  }

  Widget _buildPopularOutlets(DiscoveryProvider provider, ThemeData theme) {
    final outlets = _flattenOutlets(provider.vendors);
    if (outlets.isEmpty) {
      return const SizedBox.shrink();
    }
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Padding(
          padding: const EdgeInsets.fromLTRB(20, 24, 20, 12),
          child: Text(
            'Popular Outlets',
            style: theme.textTheme.titleLarge?.copyWith(
              fontWeight: FontWeight.bold,
            ),
          ),
        ),
        ...outlets.take(10).map((outlet) => _buildOutletCard(outlet, theme)),
      ],
    );
  }

  Widget _buildOutletCard(Map<String, dynamic> outlet, ThemeData theme) {
    final name = outlet['name']?.toString() ?? 'Outlet';
    final vendorName = outlet['vendor_name']?.toString() ?? '';
    final address = outlet['address']?.toString() ?? '';
    final module = outlet['module']?.toString() ?? '';
    final id = outlet['id'];
    final image = outlet['image']?.toString() ?? outlet['photo']?.toString();

    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 5),
      child: Card(
        elevation: 0,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(14),
          side: BorderSide(color: theme.colorScheme.outlineVariant),
        ),
        child: InkWell(
          borderRadius: BorderRadius.circular(14),
          onTap: () {
            if (id != null) {
              final outletIdInt = id is int ? id : int.tryParse(id.toString()) ?? 0;
              Navigator.of(context).push(
                MaterialPageRoute(
                  builder: (_) => OutletDetailScreen(outletId: outletIdInt),
                ),
              );
            }
          },
          child: Padding(
            padding: const EdgeInsets.all(14),
            child: Row(
              children: [
                ClipRRect(
                  borderRadius: BorderRadius.circular(10),
                  child: image != null && image.isNotEmpty
                      ? Image.network(
                          image,
                          width: 64,
                          height: 64,
                          fit: BoxFit.cover,
                          errorBuilder: (_, __, ___) =>
                              _outletPlaceholder(theme, module),
                        )
                      : _outletPlaceholder(theme, module),
                ),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        name,
                        style: const TextStyle(
                          fontWeight: FontWeight.bold,
                          fontSize: 15,
                        ),
                      ),
                      if (vendorName.isNotEmpty) ...[
                        const SizedBox(height: 3),
                        Text(
                          vendorName,
                          style: TextStyle(
                            color: theme.colorScheme.onSurfaceVariant,
                            fontSize: 13,
                          ),
                        ),
                      ],
                      if (address.isNotEmpty) ...[
                        const SizedBox(height: 3),
                        Row(
                          children: [
                            Icon(
                              Icons.location_on,
                              size: 14,
                              color: theme.colorScheme.onSurfaceVariant,
                            ),
                            const SizedBox(width: 4),
                            Expanded(
                              child: Text(
                                address,
                                maxLines: 1,
                                overflow: TextOverflow.ellipsis,
                                style: TextStyle(
                                  fontSize: 12,
                                  color: theme.colorScheme.onSurfaceVariant,
                                ),
                              ),
                            ),
                          ],
                        ),
                      ],
                    ],
                  ),
                ),
                Icon(
                  Icons.chevron_right,
                  color: theme.colorScheme.onSurfaceVariant,
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _outletPlaceholder(ThemeData theme, String module) {
    IconData icon = Icons.store;
    if (module == 'hotel') icon = Icons.hotel;
    if (module == 'restaurant') icon = Icons.restaurant;
    if (module == 'bar') icon = Icons.local_bar;
    if (module == 'banquet') icon = Icons.celebration;
    if (module == 'resort') icon = Icons.pool;
    return Container(
      width: 64,
      height: 64,
      decoration: BoxDecoration(
        color: theme.colorScheme.primaryContainer,
        borderRadius: BorderRadius.circular(10),
      ),
      child: Icon(icon, color: theme.colorScheme.primary),
    );
  }

  Widget _buildError(DiscoveryProvider provider) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(32),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.error_outline, size: 48, color: Colors.red),
            const SizedBox(height: 12),
            Text(provider.error ?? 'Something went wrong',
                textAlign: TextAlign.center),
            const SizedBox(height: 16),
            ElevatedButton(
              onPressed: provider.fetchLocations,
              child: const Text('Retry'),
            ),
          ],
        ),
      ),
    );
  }
}
