# Setup Android untuk Google & Facebook Login

## 1. Setelah `flutter create` / project android ada

### Google Sign-In
```bash
# Dapatkan SHA-1
cd android
./gradlew signingReport
# atau
keytool -list -v -keystore ~/.android/debug.keystore -alias androiddebugkey -storepass android -keypass android
```
Tambahkan SHA-1 + package name di Google Cloud Console → Credentials → OAuth Android client.

### Facebook
Edit `android/app/src/main/res/values/strings.xml`:
```xml
<?xml version="1.0" encoding="utf-8"?>
<resources>
    <string name="app_name">ServisPro</string>
    <string name="facebook_app_id">1631991428604199</string>
    <string name="fb_login_protocol_scheme">fb1631991428604199</string>
    <string name="facebook_client_token">YOUR_CLIENT_TOKEN</string>
</resources>
```

Di `AndroidManifest.xml` (dalam `<application>`):
```xml
<meta-data android:name="com.facebook.sdk.ApplicationId" android:value="@string/facebook_app_id"/>
<meta-data android:name="com.facebook.sdk.ClientToken" android:value="@string/facebook_client_token"/>
```

Internet permission:
```xml
<uses-permission android:name="android.permission.INTERNET"/>
```

## 2. cleartext HTTP (karena API pakai http:// bukan https)
Di `android/app/src/main/AndroidManifest.xml` di tag `<application>`:
```xml
android:usesCleartextTraffic="true"
```

Atau buat `android/app/src/main/res/xml/network_security_config.xml`:
```xml
<?xml version="1.0" encoding="utf-8"?>
<network-security-config>
  <base-config cleartextTrafficPermitted="true" />
</network-security-config>
```

## 3. Jika folder android kosong
Jalankan di folder flutter-app:
```bash
flutter create . --project-name servispro --org com.servispro
flutter pub get
```
