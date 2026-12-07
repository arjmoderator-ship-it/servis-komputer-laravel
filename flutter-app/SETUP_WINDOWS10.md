# ServisPro — File EXE Windows 10/11

Server ini **tidak bisa** menghasilkan file `.exe` di Linux. EXE harus di-compile di PC Windows kamu.

## Persyaratan (sekali saja)
1. [Flutter SDK](https://docs.flutter.dev/get-started/install/windows)
2. [Visual Studio 2022](https://visualstudio.microsoft.com/) — centang workload **Desktop development with C++**
3. Git for Windows

## Cara build EXE (paling gampang)
1. Extract project, buka folder `flutter-app`
2. **Double-click** `build_windows.bat`
3. Tunggu selesai
4. Hasil ada di folder **`dist-windows\servispro.exe`**

## Cara manual
```bat
cd flutter-app
flutter config --enable-windows-desktop
flutter create . --platforms=windows
flutter pub get
flutter build windows --release
```
EXE: `build\windows\x64\runner\Release\servispro.exe`

## Penting
- Bagikan **seluruh folder** `Release` / `dist-windows`, bukan hanya file `.exe`
- Backend PHP (XAMPP) harus jalan jika fitur butuh API; sesuaikan `baseUrl` di `lib/services/api_service.dart`
- Mode offline: stats/inventory/servis list pakai cache lokal

## Uji tanpa build installer
```bat
flutter run -d windows
```
