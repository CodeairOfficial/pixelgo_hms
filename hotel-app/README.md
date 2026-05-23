# PixelGo HMS — Flutter Companion App

Flutter mobile app for the PixelGo Hotel Management System. Supports three roles: **admin**, **owner (vendor)**, and **guest**. Production backend: `https://pixelgo.live`.

## Setup

```bash
flutter pub get
```

## Configuring the API base URL

The base URL is injected at build time via `--dart-define`. There is no `.env` file — values come from the build command.

**Production:**
```bash
flutter run --dart-define=BASE_DOMAIN=https://pixelgo.live
flutter build apk --release --dart-define=BASE_DOMAIN=https://pixelgo.live
flutter build ios --release --dart-define=BASE_DOMAIN=https://pixelgo.live
```

**Staging:**
```bash
flutter build apk --release --dart-define=BASE_DOMAIN=https://staging.pixelgo.live
```

**Local Laravel server:**
```bash
flutter run --dart-define=BASE_DOMAIN=http://10.0.2.2:8000   # Android emulator
flutter run --dart-define=BASE_DOMAIN=http://localhost:8000  # iOS simulator
```

If `BASE_DOMAIN` is not passed, the default in `lib/core/config/app_config.dart` is used (`https://pixelgo.live`).

## Authentication

- Three roles select a different `/api/{admin,owner,user}/login` endpoint at login time.
- Token + role are stored in `flutter_secure_storage`. `ApiClient` picks the right `/api/{role}` base path from `user_role`.
- A 401 response from any endpoint clears storage and routes to `/login` via the global `ApiClient.onUnauthorized` hook.

## API versioning

Legacy endpoints live under `/api/{role}/...` and are subject to a sunset date (2027-06-30). New routes consumed by this app should target `/api/v1/{role}/...`. See `core/docs/api-versioning.md` in the Laravel repo.

## Push notifications

FCM tokens are registered automatically on app start. The endpoint chosen depends on the stored role:
- admin → `POST /api/admin/notification/update-fcm-token`
- guest → `POST /api/user/notifications/update-fcm-token`
- owner (default) → `POST /api/owner/notifications/update-fcm-token`

## Architecture notes

- **State:** Provider + ChangeNotifier (`AuthProvider`, etc.)
- **Routing:** GoRouter with role-based redirect in `lib/core/routes/app_router.dart`
- **HTTP:** Single `ApiClient` in `lib/core/api/api_client.dart` — uses `_getBaseUrl()` for role-scoped calls and `getRaw/postRaw` for absolute paths (e.g. `/api/v1/...`)
- **Reusable widgets:** `lib/core/widgets/state_widgets.dart` exports `EmptyState`, `ErrorState`, `ListSkeleton`

## Useful commands

```bash
flutter analyze         # static analysis
flutter test            # run tests
flutter build apk       # release Android build
flutter clean           # nuke build cache
```
