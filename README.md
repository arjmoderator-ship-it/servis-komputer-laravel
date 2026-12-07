# ServisPro (ServisKomputer Pro)
## Aplikasi Manajemen Servis Komputer — Web + Native (Android/iOS/Windows/macOS)

### Teknologi
- **Frontend**: HTML5, Bootstrap 5, AOS.js, Three.js (3D), Chart.js
- **Backend**: PHP 8 + MySQL (PDO)
- **Mobile**: Flutter (folder `flutter-app/`)
- **Desktop**: Windows (folder `windows-app/`)
- **Server**: XAMPP (Apache + MySQL + PHP)

---

### Cara Menjalankan di XAMPP

1. **Copy folder** `servis-komputer-app` ke `C:\xampp\htdocs\`
2. **Buka phpMyAdmin** → http://localhost/phpmyadmin
3. **Import database**:
   - Buat database baru atau langsung import file `database/schema.sql`
4. **Buka browser**:
   - http://localhost/servis-komputer-app/
5. **Login demo**:
   - Email: `admin@serviskomputer.com`
   - Password: `password`

---

### 20 Fitur yang Bisa Dijalankan

| No | Fitur | File |
|----|-------|------|
| 1 | Login & Register (Google + Facebook) | `pages/login.php` |
| 2 | Dashboard Admin | `pages/dashboard.php` |
| 3 | Catat Servis Baru | `pages/catat-servis.php` |
| 4 | Daftar Servis | `pages/daftar-servis.php` |
| 5 | Detail Servis | `pages/detail-servis.php` |
| 6 | Update Status Servis | `pages/update-status.php` |
| 7 | Inventory Sparepart | `pages/inventory.php` |
| 8 | Laporan Keuangan | `pages/laporan-keuangan.php` |
| 9 | Manajemen Pelanggan | `pages/pelanggan.php` |
| 10 | Notifikasi | `pages/notifikasi.php` |
| 11 | Feedback & Review | `pages/feedback.php` |
| 12 | Google Maps | `pages/maps.php` |
| 13 | Profil Pengguna | `pages/profil.php` |
| 14 | Riwayat Servis | `pages/riwayat.php` |
| 15 | Print Invoice | `pages/invoice.php` |
| 16 | Statistik & Grafik | `pages/statistik.php` |
| 17 | Backup & Restore | `pages/backup.php` |
| 18 | Settings | `pages/settings.php` |
| 19 | Tracking Servis | `pages/tracking.php` |
| 20 | Kontak Pengembang | `pages/kontak-pengembang.php` |

---

### Login Google & Facebook (sudah terpasang di kode)

Kode sudah memakai Client ID Google & App ID Facebook. Pastikan domain / package Anda terdaftar di console agar login benar-benar aktif di production.

### Login Google & Facebook Real

1. **Google**:
   - Buka [Google Cloud Console](https://console.cloud.google.com/)
   - Buat OAuth 2.0 Client ID (Web)
   - Ganti `YOUR_GOOGLE_CLIENT_ID` di `pages/login.php`

2. **Facebook**:
   - Buka [Facebook Developers](https://developers.facebook.com/)
   - Buat App → Ambil App ID
   - Ganti `YOUR_FACEBOOK_APP_ID` di `pages/login.php`

---

### Fitur 3D
- Laptop 3D interaktif (drag untuk putar)
- Auto-rotate + partikel
- Parallax saat scroll halaman
- Powered by **Three.js**

---

### Struktur Folder
```
servis-komputer-app/
├── index.php                 # Landing page + 3D hero
├── assets/
│   ├── css/style.css
│   └── js/main.js            # Three.js + AOS + animasi
├── pages/                    # 20 fitur (halaman terpisah)
├── api/                      # Backend PHP (login Google/FB, logout)
├── config/database.php
├── database/schema.sql
├── developer/                # Halaman identitas tiap anggota
├── flutter-app/              # Source Flutter (mobile)
└── windows-app/              # Versi Windows
```

---

### Download
- **Full Project**: Compress folder ini menjadi ZIP
- **Flutter**: Lihat `flutter-app/README.md`
- **Windows**: Lihat `windows-app/README.md`

Dibuat dengan Bootstrap 5 + AOS.js + Three.js + PHP + Flutter

---

### Flutter App (ServisPro) — Native Mobile & Desktop

Folder: `flutter-app/`

```bash
cd flutter-app
flutter pub get
flutter create .          # generate folder android/ios/windows/macos/web (sekali saja)
flutter run               # Android / iOS
flutter run -d windows    # Windows
flutter run -d macos      # macOS
flutter run -d chrome     # Web
```

Nama aplikasi: **ServisPro**
