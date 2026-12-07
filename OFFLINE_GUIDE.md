# ServisPro — Mode Offline

## 1. Website (PWA Offline)

### Yang sudah disiapkan
- Service Worker (`sw.js`) menyimpan CSS/JS/gambar/halaman utama
- jQuery + Bootstrap **lokal** di `assets/vendor/` (tanpa CDN)
- Halaman `offline.html` jika jaringan putus
- `manifest.json` untuk install ke HP/desktop

### Cara pakai offline
1. Jalankan sekali **online** di browser (Chrome/Edge): buka `http://localhost/servis-komputer-app/`
2. Biarkan SW meng-cache aset
3. Opsional: Install app (ikon install di address bar)
4. Matikan Wi‑Fi → buka lagi: beranda & aset statis tetap bisa

### Catatan
- Data dinamis (login API, database) tetap butuh server PHP + MySQL
- Untuk demo total tanpa server: hanya tampilan home/denah dari cache

### XAMPP offline di laptop
- Install XAMPP di PC
- Copy folder `servis-komputer-app` ke `htdocs`
- Start Apache + MySQL
- Bisa dipakai tanpa internet (kecuali fitur yang panggil API luar)

---

## 2. Android (APK offline)

Di komputer yang ada Flutter SDK:

```bash
cd flutter-app
flutter pub get
flutter build apk --release
```

Hasil: `build/app/outputs/flutter-apk/app-release.apk`

Install ke HP (aktifkan “sumber tidak dikenal” jika perlu).

**APK jalan offline** untuk UI.  
Untuk data live, set base URL API di `lib/services/api_service.dart` ke IP lokal XAMPP (contoh `http://192.168.1.10/servis-komputer-app/api/`).

---

## 3. macOS (app offline)

```bash
cd flutter-app
flutter config --enable-macos-desktop
flutter create . --platforms=macos
flutter pub get
flutter build macos --release
```

Hasil: `build/macos/Build/Products/Release/servispro.app`  
(nama app mengikuti `pubspec.yaml`)

Buka `.app` di Mac — UI offline. API sama seperti Android (arahkan ke server lokal jika perlu).

---

## 4. Windows 10 (opsional)

Lihat `flutter-app/SETUP_WINDOWS10.md`

```bat
flutter create . --platforms=windows
flutter build windows --release
```

---

## Ringkas

| Platform | Artefak offline | Perintah utama |
|----------|-----------------|----------------|
| Web | PWA + vendor lokal | Buka sekali online, lalu cache |
| Android | `app-release.apk` | `flutter build apk --release` |
| macOS | `.app` | `flutter build macos --release` |
| Windows | `Release\*.exe` | `flutter build windows --release` |
