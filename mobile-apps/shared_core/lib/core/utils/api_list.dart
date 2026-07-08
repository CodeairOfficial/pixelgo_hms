/// Helpers for normalizing list-shaped API payloads.
///
/// Backend endpoints inconsistently return either a bare Eloquent Collection
/// (encoded as a JSON array) or a Laravel paginator object (encoded as
/// `{data: [...], current_page, last_page, ...}`). Naively doing
/// `response['orders']['data']` crashes with
/// "type 'String' is not a subtype of type 'int' of 'index'"
/// when the value is a List instead of a Map.
///
/// Use [asMapList] / [asList] to consume both shapes safely.
library;

/// Normalize a value into a list of `Map<String, dynamic>`.
///
/// Accepts:
///  - `List` — kept as-is, non-map entries dropped
///  - `Map` with a `data: [...]` key — Laravel paginator
///  - Any other `Map` — flattens `.values` (e.g. when PHP encoded an
///    associative array with stringified int keys as a JSON object)
///  - `null` / anything else — empty list
List<Map<String, dynamic>> asMapList(dynamic raw) {
  if (raw == null) return <Map<String, dynamic>>[];
  if (raw is List) {
    return raw
        .whereType<Map>()
        .map((e) => Map<String, dynamic>.from(e))
        .toList();
  }
  if (raw is Map) {
    final data = raw['data'];
    if (data is List) {
      return data
          .whereType<Map>()
          .map((e) => Map<String, dynamic>.from(e))
          .toList();
    }
    return raw.values
        .whereType<Map>()
        .map((e) => Map<String, dynamic>.from(e))
        .toList();
  }
  return <Map<String, dynamic>>[];
}

/// Looser variant — returns a `List<dynamic>` for callers that don't need
/// strict Map typing. Same accepted shapes as [asMapList].
List<dynamic> asList(dynamic raw) {
  if (raw == null) return const [];
  if (raw is List) return raw;
  if (raw is Map) {
    final data = raw['data'];
    if (data is List) return data;
    return raw.values.toList();
  }
  return const [];
}

/// Pull the current/last page from a paginator-shaped payload.
/// Returns `(currentPage, lastPage)`. If [raw] isn't paginator-shaped
/// or values are missing, both fall back to [defaultPage].
({int currentPage, int lastPage}) paginatorBounds(dynamic raw, {int defaultPage = 1}) {
  if (raw is Map) {
    final cp = int.tryParse(raw['current_page']?.toString() ?? '') ?? defaultPage;
    final lp = int.tryParse(raw['last_page']?.toString() ?? '') ?? cp;
    return (currentPage: cp, lastPage: lp);
  }
  return (currentPage: defaultPage, lastPage: defaultPage);
}
