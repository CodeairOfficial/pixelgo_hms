# PixelGo Guest app — local development

## Backend URL (S4-15)

The app talks to `AppConfig.baseDomain`, which defaults to
`https://pixelgo.live` (production). Nothing in the repo hardcodes a
local URL as the default.

For local development, pass the backend URL at build/run time:

```sh
# Android emulator — 10.0.2.2 is the emulator's gateway to the host.
# (Passing 127.0.0.1 also works: AppConfig rewrites it to 10.0.2.2 on Android.)
flutter run --dart-define=BASE_DOMAIN=http://10.0.2.2:8000

# Physical device on the same Wi-Fi — use the dev machine's LAN IP.
flutter run --dart-define=BASE_DOMAIN=http://192.168.1.10:8000

# Web / desktop — localhost reaches the host directly.
flutter run -d chrome --dart-define=BASE_DOMAIN=http://127.0.0.1:8000
```

The matching Laravel server:

```sh
cd core && php artisan serve --host=127.0.0.1 --port=8000
```

A VS Code launch config for the emulator case lives in
`.vscode/launch.json` ("PixelGo Guest (local backend)").

## Deep links (S4-12)

`pixelgo://booking/<number>`, `pixelgo://property/<id>`,
`pixelgo://offer/<code>`, `pixelgo://resort/<owner-id>` and the
`https://pixelgo.live/...` equivalents are routed by the `app_links`
listener in `lib/main.dart` through `DeepLinkService.parseToRoute`
into go_router. iOS registers the `pixelgo` URL scheme in
`ios/Runner/Info.plist`; Android intent-filters live in
`android/app/src/main/AndroidManifest.xml`.
