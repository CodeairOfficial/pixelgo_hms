import 'package:flutter_test/flutter_test.dart';
import 'package:guest/features/guest/discovery/vendor_display_name.dart';

/// The public vendor API carries the display name as `title`, not `name`.
/// The detail screen used to read `name` / `company_name` only, so the
/// AppBar fell through to the generic "Vendor" for every real vendor.
/// Name resolution is pure data shaping, so it is tested here; the screen
/// renders whatever this returns.
void main() {
  test('title wins when present (live API shape)', () {
    expect(
      vendorDisplayName({'title': 'The Grand Indian Hospitality'}),
      'The Grand Indian Hospitality',
    );
  });

  test('title beats name when both present', () {
    expect(
      vendorDisplayName({
        'title': 'The Grand Indian Hospitality',
        'name': 'Some Other Name',
      }),
      'The Grand Indian Hospitality',
    );
  });

  test('falls back to name, then company_name', () {
    expect(vendorDisplayName({'name': 'Alpha Stay'}), 'Alpha Stay');
    expect(
      vendorDisplayName({'company_name': 'Alpha Hotels Pvt Ltd'}),
      'Alpha Hotels Pvt Ltd',
    );
  });

  test('falls back to capitalized slug then Hotel & Resort', () {
    expect(vendorDisplayName({'slug': 'grandindian'}), 'Grandindian Hotel');
    expect(vendorDisplayName({}), 'Hotel & Resort');
  });
}
