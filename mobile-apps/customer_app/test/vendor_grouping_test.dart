import 'package:flutter_test/flutter_test.dart';
import 'package:guest/features/guest/search/vendor_grouping.dart';

/// Search must show one row per vendor, never one row per outlet:
/// Mumbai has a single vendor with 10 outlets, so the old outlet list
/// rendered 10 near-identical rows. Grouping is pure data shaping, so it
/// is tested here; the screen renders whatever this returns.
void main() {
  Map<String, dynamic> outlet({
    required int id,
    required String vendorSlug,
    required String vendorName,
    required String module,
    String city = 'Mumbai',
  }) {
    return {
      'id': id,
      'name': 'The Grand Indian Hospitality Pvt Ltd',
      'module': module,
      'city': city,
      'address': 'Some Road, Mumbai',
      '_vendor_slug': vendorSlug,
      '_vendor_name': vendorName,
    };
  }

  test('ten outlets of one vendor collapse to one group', () {
    final outlets = [
      outlet(id: 81, vendorSlug: 'grandindian', vendorName: 'The Grand Indian Hospitality', module: 'hotel'),
      outlet(id: 82, vendorSlug: 'grandindian', vendorName: 'The Grand Indian Hospitality', module: 'hotel'),
      outlet(id: 83, vendorSlug: 'grandindian', vendorName: 'The Grand Indian Hospitality', module: 'restaurant'),
      outlet(id: 84, vendorSlug: 'grandindian', vendorName: 'The Grand Indian Hospitality', module: 'restaurant'),
      outlet(id: 85, vendorSlug: 'grandindian', vendorName: 'The Grand Indian Hospitality', module: 'bar'),
      outlet(id: 86, vendorSlug: 'grandindian', vendorName: 'The Grand Indian Hospitality', module: 'bar'),
      outlet(id: 87, vendorSlug: 'grandindian', vendorName: 'The Grand Indian Hospitality', module: 'banquet'),
      outlet(id: 88, vendorSlug: 'grandindian', vendorName: 'The Grand Indian Hospitality', module: 'banquet'),
      outlet(id: 89, vendorSlug: 'grandindian', vendorName: 'The Grand Indian Hospitality', module: 'resort'),
      outlet(id: 90, vendorSlug: 'grandindian', vendorName: 'The Grand Indian Hospitality', module: 'resort'),
    ];

    final groups = groupOutletsByVendor(outlets);

    expect(groups, hasLength(1));
    expect(groups.first.slug, 'grandindian');
    expect(groups.first.name, 'The Grand Indian Hospitality');
    expect(groups.first.outletCount, 10);
    expect(groups.first.moduleCounts,
        {'hotel': 2, 'restaurant': 2, 'bar': 2, 'banquet': 2, 'resort': 2});
    expect(groups.first.city, 'Mumbai');
  });

  test('two vendors stay two groups in first-seen order', () {
    final outlets = [
      outlet(id: 1, vendorSlug: 'alpha', vendorName: 'Alpha Stay', module: 'hotel'),
      outlet(id: 2, vendorSlug: 'beta', vendorName: 'Beta Eats', module: 'restaurant'),
      outlet(id: 3, vendorSlug: 'alpha', vendorName: 'Alpha Stay', module: 'restaurant'),
    ];

    final groups = groupOutletsByVendor(outlets);

    expect(groups, hasLength(2));
    expect(groups[0].slug, 'alpha');
    expect(groups[0].outletCount, 2);
    expect(groups[1].slug, 'beta');
    expect(groups[1].outletCount, 1);
  });

  test('outlets without a vendor slug are skipped, empty in is empty out', () {
    final outlets = [
      {'id': 1, 'name': 'Orphan', 'module': 'hotel'},
      outlet(id: 2, vendorSlug: '', vendorName: '', module: 'hotel'),
    ];

    expect(groupOutletsByVendor(outlets), isEmpty);
    expect(groupOutletsByVendor([]), isEmpty);
  });
}
