#!/usr/bin/env bash
set -e
cd "$(dirname "$0")"
echo "==> flutter pub get"
flutter pub get
echo "==> Android APK"
flutter build apk --release || echo "Skip Android (SDK/device missing)"
echo "==> macOS"
flutter build macos --release || echo "Skip macOS (only on Mac)"
echo "==> Windows"
flutter build windows --release || echo "Skip Windows"
echo "Selesai. Cek folder build/"
