Android setup for Tijara (Capacitor)

Prerequisites
- Node.js & npm
- Java JDK (11+)
- Android Studio with Android SDK (platform tools)

Steps
1. From project root:

```bash
npm install
```

2. Initialize Capacitor (webDir points to the existing `mobile` folder):

```bash
npx cap init tijara-dz com.example.tijara --web-dir=mobile
```

3. Add Android platform:

```bash
npx cap add android
```

4. Install barcode scanner plugin (in the same project):

```bash
npm install @capacitor-community/barcode-scanner
npx cap sync
```

5. Copy web assets and open Android Studio:

```bash
npx cap copy
npx cap open android
```

6. In Android Studio:
- Ensure `android/app/src/main/AndroidManifest.xml` contains the camera permission:

```xml
<uses-permission android:name="android.permission.CAMERA" />
```

- If using Android 11+ you may need to request runtime camera permission from the app before scanning.

7. Using the plugin in your web code
- Create a small wrapper `mobile/js/capacitor-scanner.js` that calls the plugin. Example code is provided in this repository.

8. Notes
- `webDir` is set to `mobile`. Ensure `mobile/index.html` uses relative asset paths (no absolute `/tijara_dz/...`), or update paths before `npx cap copy`.
- Test on a real device for camera access; emulators may have limited camera support.
