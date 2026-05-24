Tijara Mobile - Build & Run (Android)

This document explains how to build the Tijara web app as an Android app using Capacitor.

Prerequisites
- Node.js (14+)
- npm
- Java JDK 11+
- Android Studio (with SDK & platform-tools)

Quick steps
1. From project root:

```bash
npm install
```

2. Initialize Capacitor (if not already):

```bash
npx cap init tijara-dz com.example.tijara --web-dir=mobile
```

3. Add Android platform:

```bash
npx cap add android
```

4. Install plugin and sync:

```bash
npm install @capacitor-community/barcode-scanner
npx cap sync
```

5. Prepare web assets and open Android Studio:

```bash
npx cap copy
npx cap open android
```

6. In Android Studio:
- Ensure `android/app/src/main/AndroidManifest.xml` contains `android.permission.CAMERA` and that runtime permission is requested.
- Build and run on a real device (recommended) or configure emulator camera passthrough.

7. Notes
- The app uses `mobile/index.html` as the webDir. Verify asset paths before `npx cap copy`.
- The scan button will attempt to use the native BarcodeScanner plugin; if unavailable it falls back to the browser `BarcodeDetector` API.
- For PWA behavior, the manifest is `assets/manifest.json` and service worker is `assets/sw.js`.

If you want, I can run `npm install` and the `npx cap` commands here (requires your confirmation).