import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import '../../providers/discovery_provider.dart';
import '../../discovery/vendor_display_name.dart';
import 'outlet_detail_screen.dart';

class VendorDetailScreen extends StatefulWidget {
  final String slug;

  const VendorDetailScreen({super.key, required this.slug});

  @override
  State<VendorDetailScreen> createState() => _VendorDetailScreenState();
}

class _VendorDetailScreenState extends State<VendorDetailScreen>
    with SingleTickerProviderStateMixin {
  late TabController _tabController;
  List<String> _tabLabels = [];
  List<String> _tabCodes = [];
  String? _tabsForSlug;

  @override
  void didUpdateWidget(VendorDetailScreen oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.slug != widget.slug) {
      // S4-34: a new slug starts from a clean slate — the provider
      // clears _selectedVendor too, so the old vendor never shows.
      _tabLabels = [];
      _tabCodes = [];
      _tabsForSlug = null;
      WidgetsBinding.instance.addPostFrameCallback((_) {
        context.read<DiscoveryProvider>().fetchVendorDetail(widget.slug);
      });
    }
  }

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 1, vsync: this);
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<DiscoveryProvider>().fetchVendorDetail(widget.slug);
    });
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  void _rebuildTabs(Map<String, dynamic> vendor) {
    final modules = vendor['modules'] as List<dynamic>? ?? [];
    final labels = <String>['Overview'];
    final codes = <String>['overview'];

    for (final mod in modules) {
      if (mod is Map) {
        final code = mod['code']?.toString() ?? mod['slug']?.toString() ?? '';
        final name = mod['name']?.toString() ?? code.capitalize();
        final outlets = mod['outlets'] as List<dynamic>? ?? [];
        if (outlets.isNotEmpty) {
          labels.add(name);
          codes.add(code);
        }
      }
    }

    _tabLabels = labels;
    _tabCodes = codes;
    _tabController.dispose();
    _tabController = TabController(length: labels.length, vsync: this);
    setState(() {});
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<DiscoveryProvider>();
    final theme = Theme.of(context);

    if (provider.isLoading && provider.selectedVendor == null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Vendor Details')),
        body: const Center(child: CircularProgressIndicator()),
      );
    }

    if (provider.error != null && provider.selectedVendor == null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Vendor Details')),
        body: Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, size: 48, color: MistralColors.red),
              const SizedBox(height: 12),
              Text(provider.error!, textAlign: TextAlign.center),
              const SizedBox(height: 12),
              ElevatedButton(
                onPressed: () => provider.fetchVendorDetail(widget.slug),
                child: const Text('Retry'),
              ),
            ],
          ),
        ),
      );
    }

    final vendor = provider.selectedVendor;
    if (vendor == null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Vendor Details')),
        body: const Center(child: Text('No vendor data')),
      );
    }

    // S4-34: tabs are rebuilt once per loaded slug, scheduled after
    // the build — never setState/dispose a controller inside build.
    if (_tabsForSlug != widget.slug) {
      _tabsForSlug = widget.slug;
      WidgetsBinding.instance.addPostFrameCallback((_) {
        if (mounted) _rebuildTabs(vendor);
      });
    }

    final name = vendorDisplayName(vendor);
    final cover = vendor['cover']?.toString() ??
        vendor['banner']?.toString() ??
        vendor['image']?.toString();

    return Scaffold(
      body: NestedScrollView(
        // NOTE: do NOT key the title/tab colours off innerBoxIsScrolled.
        // It never flips on this screen (verified by screenshot: title
        // stayed white after 8000px of scroll), which left white text
        // on the light surface when collapsed. Instead the bar itself
        // is dark (steel950) in every state, so white title/tabs are
        // readable expanded (over the photo + bottom scrim), mid-scroll
        // (over the photo), and collapsed (over steel950).
        headerSliverBuilder: (context, _) => [
          SliverAppBar(
            expandedHeight: 200,
            pinned: true,
            backgroundColor: MistralColors.steel950,
            title: Text(
              name,
              style: const TextStyle(color: MistralColors.ink),
            ),
            flexibleSpace: FlexibleSpaceBar(
              background: Stack(
                fit: StackFit.expand,
                children: [
                  if (cover != null && cover.isNotEmpty)
                    Image.network(cover, fit: BoxFit.cover,
                        errorBuilder: (_, _, _) =>
                            const SizedBox.shrink()),
                  const DecoratedBox(
                    decoration: BoxDecoration(
                      gradient: LinearGradient(
                        begin: Alignment.topCenter,
                        end: Alignment.bottomCenter,
                        colors: [Colors.transparent, MistralColors.muted],
                      ),
                    ),
                  ),
                ],
              ),
            ),
            bottom: _tabLabels.length > 1
                ? TabBar(
                    controller: _tabController,
                    isScrollable: true,
                    tabs: _tabLabels.map((label) => Tab(text: label)).toList(),
                    // White on the dark bar in every state (see the note
                    // on headerSliverBuilder above): over the header
                    // photo + bottom scrim when expanded, over steel950
                    // when collapsed. The old dark onSurface labels sat
                    // on the dark photo: unreadable.
                    labelColor: Colors.white,
                    unselectedLabelColor: MistralColors.muted,
                    indicatorColor: Colors.white,
                  )
                : null,
          ),
        ],
        body: _tabLabels.length > 1
            ? TabBarView(
                controller: _tabController,
                children: _tabCodes.map((code) {
                  if (code == 'overview') return _buildOverviewTab(vendor, theme);
                  return _buildModuleTab(code, provider, theme);
                }).toList(),
              )
            : _buildOverviewTab(vendor, theme),
      ),
    );
  }

  Widget _buildOverviewTab(Map<String, dynamic> vendor, ThemeData theme) {
    final cover = vendor['cover']?.toString() ?? vendor['banner']?.toString() ?? vendor['image']?.toString();
    final description = vendor['description']?.toString() ?? '';
    final address = vendor['address']?.toString() ?? '';
    final phone = vendor['phone']?.toString() ?? vendor['mobile']?.toString() ?? '';
    final email = vendor['email']?.toString() ?? '';
    final features = vendor['features'] as List<dynamic>? ?? [];
    final testimonials = vendor['testimonials'] as List<dynamic>? ?? [];
    final faqs = vendor['faqs'] as List<dynamic>? ?? [];

    return ListView(
      padding: const EdgeInsets.all(20),
      children: [
        if (cover != null && cover.isNotEmpty) ...[
          ClipRRect(
            borderRadius: BorderRadius.circular(14),
            child: Image.network(
              cover,
              height: 180,
              width: double.infinity,
              fit: BoxFit.cover,
              errorBuilder: (_, __, ___) => const SizedBox.shrink(),
            ),
          ),
          const SizedBox(height: 16),
        ],
        if (address.isNotEmpty)
          _infoRow(Icons.location_on, address, theme),
        if (phone.isNotEmpty)
          _infoRow(Icons.phone, phone, theme),
        if (email.isNotEmpty)
          _infoRow(Icons.email, email, theme),
        if (address.isNotEmpty || phone.isNotEmpty || email.isNotEmpty)
          const Divider(height: 24),
        if (description.isNotEmpty) ...[
          const SizedBox(height: 8),
          Text('About', style: theme.textTheme.titleLarge?.copyWith(fontWeight: FontWeight.bold)),
          const SizedBox(height: 8),
          Text(description, style: theme.textTheme.bodyLarge),
          const Divider(height: 24),
        ],
        if (features.isNotEmpty) ...[
          Text('Features', style: theme.textTheme.titleLarge?.copyWith(fontWeight: FontWeight.bold)),
          const SizedBox(height: 12),
          Wrap(
            spacing: 8,
            runSpacing: 8,
            children: features.map((f) {
              final text = f is Map ? (f['name']?.toString() ?? f.toString()) : f.toString();
              return Chip(
                avatar: Icon(Icons.check_circle, size: 18, color: theme.colorScheme.primary),
                label: Text(text),
                backgroundColor: theme.colorScheme.primaryContainer.withOpacity(0.4),
                side: BorderSide.none,
              );
            }).toList(),
          ),
          const Divider(height: 24),
        ],
        if (testimonials.isNotEmpty) ...[
          Text('Testimonials', style: theme.textTheme.titleLarge?.copyWith(fontWeight: FontWeight.bold)),
          const SizedBox(height: 12),
          ...testimonials.take(5).map((t) {
            if (t is! Map) return const SizedBox.shrink();
            // S4-27: an unnamed testimonial shows no author, not 'Guest'.
            final name = (t['name']?.toString() ?? '').trim();
            final text = t['text']?.toString() ?? t['comment']?.toString() ?? '';
            final rating = (t['rating'] is int ? t['rating'] as int : int.tryParse(t['rating']?.toString() ?? '0')) ?? 0;
            return Card(
              margin: const EdgeInsets.only(bottom: 10),
              child: Padding(
                padding: const EdgeInsets.all(14),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        ...List.generate(5, (i) => Icon(
                          i < rating ? Icons.star : Icons.star_border,
                          size: 18,
                          color: MistralColors.yellow,
                        )),
                        if (name.isNotEmpty) ...[
                          const SizedBox(width: 8),
                          Text(name, style: const TextStyle(fontWeight: FontWeight.w600)),
                        ],
                      ],
                    ),
                    if (text.isNotEmpty) ...[
                      const SizedBox(height: 6),
                      Text(text, style: theme.textTheme.bodyMedium),
                    ],
                  ],
                ),
              ),
            );
          }),
          const Divider(height: 24),
        ],
        if (faqs.isNotEmpty) ...[
          Text('FAQs', style: theme.textTheme.titleLarge?.copyWith(fontWeight: FontWeight.bold)),
          const SizedBox(height: 12),
          ...faqs.map((faq) {
            if (faq is! Map) return const SizedBox.shrink();
            final q = faq['question']?.toString() ?? '';
            final a = faq['answer']?.toString() ?? '';
            if (q.isEmpty) return const SizedBox.shrink();
            return Card(
              margin: const EdgeInsets.only(bottom: 8),
              child: ExpansionTile(
                title: Text(q, style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 14)),
                children: [
                  Padding(
                    padding: const EdgeInsets.fromLTRB(16, 0, 16, 14),
                    child: Text(a, style: theme.textTheme.bodyMedium),
                  ),
                ],
              ),
            );
          }),
          const SizedBox(height: 16),
        ],
      ],
    );
  }

  Widget _infoRow(IconData icon, String text, ThemeData theme) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 8),
      child: Row(
        children: [
          Icon(icon, size: 18, color: theme.colorScheme.primary),
          const SizedBox(width: 10),
          Expanded(
            child: Text(text, style: theme.textTheme.bodyMedium),
          ),
        ],
      ),
    );
  }

  Widget _buildModuleTab(String code, DiscoveryProvider provider, ThemeData theme) {
    final outlets = provider.getOutletsByModule(code);
    if (outlets.isEmpty) {
      return Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.store, size: 48, color: theme.colorScheme.onSurfaceVariant),
            const SizedBox(height: 12),
            Text('No outlets available',
                style: TextStyle(color: theme.colorScheme.onSurfaceVariant)),
          ],
        ),
      );
    }
    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: outlets.length,
      itemBuilder: (context, index) {
        final outlet = outlets[index];
        final name = outlet['name']?.toString() ?? 'Outlet';
        final address = outlet['address']?.toString() ?? '';
        final image = outlet['image']?.toString() ?? outlet['photo']?.toString();
        final id = outlet['id'];
        final moduleName = outlet['module']?.toString() ?? code.capitalize();

        return Card(
          elevation: 0,
          margin: const EdgeInsets.only(bottom: 16),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(14),
            side: BorderSide(color: theme.colorScheme.outlineVariant),
          ),
          clipBehavior: Clip.antiAlias,
          child: InkWell(
            onTap: () {
              if (id != null) {
                Navigator.of(context).push(
                  MaterialPageRoute(
                    builder: (_) => OutletDetailScreen(outletId: id is int ? id : int.tryParse(id.toString()) ?? 0),
                  ),
                );
              }
            },
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                if (image != null && image.isNotEmpty)
                  Image.network(
                    image,
                    height: 140,
                    width: double.infinity,
                    fit: BoxFit.cover,
                    errorBuilder: (_, __, ___) => _outletPlaceholder(code, theme),
                  )
                else
                  _outletPlaceholder(code, theme),
                Padding(
                  padding: const EdgeInsets.all(14),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Expanded(
                            child: Text(name, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
                          ),
                          if (moduleName.isNotEmpty)
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                              decoration: BoxDecoration(
                                color: theme.colorScheme.primaryContainer.withOpacity(0.6),
                                borderRadius: BorderRadius.circular(6),
                              ),
                              child: Text(moduleName, style: TextStyle(fontSize: 11, fontWeight: FontWeight.w600, color: theme.colorScheme.primary)),
                            ),
                        ],
                      ),
                      if (address.isNotEmpty) ...[
                        const SizedBox(height: 6),
                        Row(
                          children: [
                            Icon(Icons.location_on, size: 14, color: theme.colorScheme.onSurfaceVariant),
                            const SizedBox(width: 4),
                            Expanded(
                              child: Text(address, maxLines: 1, overflow: TextOverflow.ellipsis,
                                  style: TextStyle(fontSize: 12, color: theme.colorScheme.onSurfaceVariant)),
                            ),
                          ],
                        ),
                      ],
                      const SizedBox(height: 12),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.end,
                        children: [
                          Text('View Property & Book',
                              style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600, color: theme.colorScheme.primary)),
                          const SizedBox(width: 4),
                          Icon(Icons.arrow_forward, size: 14, color: theme.colorScheme.primary),
                        ],
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),
        );
      },
    );
  }

  Widget _outletPlaceholder(String module, ThemeData theme) {
    IconData icon = Icons.store;
    Color color = theme.colorScheme.primary;
    if (module == 'hotel') { icon = Icons.hotel; color = const Color(0xFF1E3A8A); }
    if (module == 'restaurant') { icon = Icons.restaurant; color = MistralColors.orangeDeep; }
    if (module == 'bar') { icon = Icons.local_bar; color = const Color(0xFF7C3AED); }
    if (module == 'banquet') { icon = Icons.celebration; color = const Color(0xFFDB2777); }
    if (module == 'resort') { icon = Icons.pool; color = const Color(0xFF0D9488); }
    return Container(
      height: 140,
      width: double.infinity,
      decoration: BoxDecoration(
        gradient: LinearGradient(
          colors: [color.withOpacity(0.85), color.withOpacity(0.55)],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
      ),
      child: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(icon, size: 40, color: Colors.white),
            const SizedBox(height: 6),
            Text(
              module.toUpperCase(),
              style: const TextStyle(
                color: Colors.white,
                fontWeight: FontWeight.bold,
                letterSpacing: 1.2,
                fontSize: 12,
              ),
            ),
          ],
        ),
      ),
    );
  }
}

extension StringCapitalize on String {
  String capitalize() {
    if (isEmpty) return this;
    return '${this[0].toUpperCase()}${substring(1)}';
  }
}
