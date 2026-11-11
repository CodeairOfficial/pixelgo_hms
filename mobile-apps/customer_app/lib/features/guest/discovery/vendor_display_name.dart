/// Pure data shaping for the vendor detail screen: the vendor's display
/// name.
///
/// The public vendor API (`GET /api/public/vendors/:slug`) carries the
/// name as `title` ("The Grand Indian Hospitality"); there is no `name`
/// or `company_name` key at vendor level, so reading those first made
/// the AppBar fall through to the generic "Vendor". `title` is the
/// canonical field; `name` / `company_name` stay as fallbacks for any
/// other payload shape.
String vendorDisplayName(Map<String, dynamic> vendor) =>
    vendor['title']?.toString() ??
    vendor['name']?.toString() ??
    vendor['company_name']?.toString() ??
    'Vendor';
