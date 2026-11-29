/// A6: deep links for every booking, property, and offer.
///
/// Supported links (both forms resolve to the same in-app route):
///   `pixelgo://booking/<booking-number>`   -> `/guest/booking/<number>`
///   `pixelgo://property/<outlet-id>`       -> `/discover/outlet/<id>`
///   `pixelgo://offer/<coupon-code>`        -> `/offer/<code>`
///   `pixelgo://resort/<owner-id>`          -> `/guest/resorts/<owner-id>`
///   `https://pixelgo.live/booking/<number>` (same paths, web fallback)
///
/// The Android intent-filter for the `pixelgo` scheme lives in
/// customer_app/android/app/src/main/AndroidManifest.xml. iOS
/// associated-domain / URL-scheme registration is still open (no iOS
/// URL types are registered yet) — see the delivery report.
class DeepLinkService {
  DeepLinkService._();

  /// Parse a link into an in-app route path, or null when it is not a
  /// PixelGo deep link.
  static String? parseToRoute(String link) {
    final trimmed = link.trim();
    if (trimmed.isEmpty) return null;

    Uri? uri;
    try {
      uri = Uri.parse(trimmed);
    } catch (_) {
      return null;
    }

    List<String> segments = uri.pathSegments;
    if (uri.scheme == 'pixelgo') {
      // pixelgo://booking/PB260101ABCD -> host=booking, path=/PB260101ABCD
      final host = uri.host;
      if (host.isNotEmpty) segments = [host, ...segments];
    } else if (uri.scheme != 'https' && uri.scheme != 'http') {
      return null;
    }

    if (segments.isEmpty) return null;
    switch (segments.first) {
      case 'booking':
        if (segments.length >= 2 && segments[1].isNotEmpty) {
          return '/guest/booking/${Uri.encodeComponent(segments[1])}';
        }
        return null;
      case 'property':
      case 'outlet':
        if (segments.length >= 2) return '/discover/outlet/${segments[1]}';
        return null;
      case 'offer':
        if (segments.length >= 2) return '/offer/${Uri.encodeComponent(segments[1])}';
        return null;
      case 'resort':
        if (segments.length >= 2) return '/guest/resorts/${segments[1]}';
        return null;
      default:
        return null;
    }
  }

  static String bookingLink(String bookingNumber) =>
      'pixelgo://booking/$bookingNumber';

  static String propertyLink(int outletId) => 'pixelgo://property/$outletId';

  static String offerLink(String code) => 'pixelgo://offer/$code';
}
