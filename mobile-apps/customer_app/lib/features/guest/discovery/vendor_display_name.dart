/// Pure data shaping for the vendor detail screen: the vendor's display name.
/// Guests search and recognize hospitality properties by Hotel/Resort/Outlet name,
/// NEVER by the owner's personal name.
String vendorDisplayName(Map<String, dynamic> vendor) {
  final ownerName = vendor['owner_name']?.toString().trim();

  // 1. Hotel / Business specific names
  for (final key in ['hotel_name', 'business_name', 'title', 'name', 'company_name']) {
    final val = vendor[key]?.toString().trim();
    if (val != null && val.isNotEmpty && val != 'null') {
      // If title is just the owner's personal name, skip it unless nothing else exists
      if (ownerName != null && ownerName.isNotEmpty && val.toLowerCase() == ownerName.toLowerCase()) {
        continue;
      }
      return val;
    }
  }

  // 2. Check first outlet name if present
  final modules = vendor['modules'] as List<dynamic>? ?? [];
  for (final mod in modules) {
    if (mod is Map) {
      final outlets = mod['outlets'] as List<dynamic>? ?? [];
      for (final o in outlets) {
        if (o is Map && o['name'] != null && o['name'].toString().trim().isNotEmpty) {
          return o['name'].toString().trim();
        }
      }
    }
  }

  // 3. Fallback to capitalized subdomain
  final slug = vendor['slug']?.toString() ?? vendor['subdomain']?.toString();
  if (slug != null && slug.isNotEmpty && slug != 'null') {
    final clean = slug.replaceAll(RegExp(r'[-_]'), ' ').trim();
    if (clean.isNotEmpty) {
      final cap = clean.split(' ').map((w) => w.isEmpty ? '' : '${w[0].toUpperCase()}${w.substring(1)}').join(' ');
      return cap.toLowerCase().contains('hotel') ? cap : '$cap Hotel';
    }
  }

  return 'Hotel & Resort';
}
