/// Pure data shaping for search results: one row per vendor.
///
/// The search screen flattens every vendor's outlets into one list, so a
/// city with a single vendor (Mumbai: 1 vendor, 10 outlets) rendered 10
/// near-identical rows. Grouping by `_vendor_slug` keeps the screen honest:
/// distinct vendors, each with its outlet count and per-module counts.
/// Outlets without a vendor slug are not a vendor and are dropped.
/// Group order is first-seen order.
class VendorSearchGroup {
  const VendorSearchGroup({
    required this.slug,
    required this.name,
    required this.city,
    required this.outletCount,
    required this.moduleCounts,
  });

  final String slug;
  final String name;
  final String city;
  final int outletCount;

  /// module code -> outlet count, e.g. {'hotel': 2, 'restaurant': 2}.
  final Map<String, int> moduleCounts;
}

List<VendorSearchGroup> groupOutletsByVendor(
    List<Map<String, dynamic>> outlets) {
  final order = <String>[];
  final bySlug = <String, _Accumulator>{};

  for (final outlet in outlets) {
    final slug = outlet['_vendor_slug']?.toString() ?? '';
    if (slug.isEmpty) continue;
    final acc = bySlug.putIfAbsent(slug, () {
      order.add(slug);
      return _Accumulator(
        name: outlet['_vendor_name']?.toString() ?? '',
        city: outlet['city']?.toString() ?? '',
      );
    });
    acc.outletCount++;
    final module = outlet['module']?.toString() ?? '';
    if (module.isNotEmpty) {
      acc.moduleCounts[module] = (acc.moduleCounts[module] ?? 0) + 1;
    }
  }

  return [
    for (final slug in order)
      VendorSearchGroup(
        slug: slug,
        name: bySlug[slug]!.name,
        city: bySlug[slug]!.city,
        outletCount: bySlug[slug]!.outletCount,
        moduleCounts: Map.unmodifiable(bySlug[slug]!.moduleCounts),
      ),
  ];
}

class _Accumulator {
  _Accumulator({required this.name, required this.city});

  final String name;
  final String city;
  var outletCount = 0;
  final moduleCounts = <String, int>{};
}
