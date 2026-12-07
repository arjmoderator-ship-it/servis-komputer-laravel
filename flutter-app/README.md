# ServisPro Flutter App v1.1

Aplikasi native Android/iOS untuk manajemen servis komputer.

## Fitur Baru (v1.1)

- ✅ Login **Email/Password** real ke backend PHP (XAMPP)
- ✅ Login **Google** real (`google_sign_in`)
- ✅ Login **Facebook** real (`flutter_facebook_auth`)
- ✅ Dashboard statistik dari database
- ✅ Daftar Servis + filter + search
- ✅ Catat Servis Baru (form lengkap)
- ✅ Tracking Servis by kode
- ✅ Detail Servis + update status
- ✅ Inventory Sparepart
- ✅ Laporan (pendapatan, status, top merek)
- ✅ Profil + logout

## Setup Cepat

### 1. Backend (XAMPP)
Pastikan folder `servis-komputer-app` ada di:
```
C:\xampp\htdocs\servis-komputer-app
```
- Import `database/schema.sql` di phpMyAdmin
- Apache + MySQL running
- IP PC: **192.168.0.5** (sudah di-set di `api_service.dart`)

### 2. Flutter
```bash
cd flutter-app
flutter pub get
flutter run
```

### 3. Akun demo backend
```
Email   : admin@serviskomputer.com
Password: password
```

### 4. Google Sign-In (Android)
1. Buka [Google Cloud Console](https://console.cloud.google.com/)
2. Project yang sama (Client ID sudah ada di kode)
3. Tambahkan **OAuth Client ID tipe Android**:
   - Package name: `com.example.servispro` (atau sesuai `applicationId` di `android/app/build.gradle`)
   - SHA-1 debug:
     ```bash
     keytool -list -v -keystore ~/.android/debug.keystore -alias androiddebugkey -storepass android -keypass android
     ```
4. Pastikan juga Web Client ID tetap:
   `989609650884-48np8sqo3123kn8f7t26p6dsof1jenrr.apps.googleusercontent.com`

### 5. Facebook Login (Android)
1. [Facebook Developers](https://developers.facebook.com/) → App ID `1631991428604199`
2. Tambahkan platform Android:
   - Package name & Class name
   - Key Hashes (dari keytool)
3. Di `android/app/src/main/res/values/strings.xml` tambahkan:
```xml
<string name="facebook_app_id">1631991428604199</string>
<string name="fb_login_protocol_scheme">fb1631991428604199</string>
```
4. Di `AndroidManifest.xml` ikut dokumentasi `flutter_facebook_auth`.

### 6. HP & PC satu WiFi
HP harus bisa akses `http://192.168.0.5/servis-komputer-app/api/stats.php`
(buka di browser HP untuk tes).

## Struktur lib/
```
lib/
├── main.dart
├── models/servis_model.dart
├── screens/
│   ├── splash_screen.dart
│   ├── login_screen.dart
│   ├── home_screen.dart
│   ├── dashboard_screen.dart
│   ├── servis_list_screen.dart
│   ├── servis_detail_screen.dart
│   ├── catat_servis_screen.dart
│   ├── tracking_screen.dart
│   ├── inventory_screen.dart
│   ├── laporan_screen.dart
│   └── profile_screen.dart
├── services/
│   ├── api_service.dart      ← baseUrl = 192.168.0.5
│   └── auth_service.dart     ← Google + Facebook
└── utils/app_theme.dart
```

## API Mobile (PHP)
```
api/login.php
api/google-login.php
api/facebook-login.php
api/stats.php
api/servis.php
api/servis-detail.php
api/inventory.php
api/laporan.php
```

---
**ServisPro** © 2026 — RPL 1
