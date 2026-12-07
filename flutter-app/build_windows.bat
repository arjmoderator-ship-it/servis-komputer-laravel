@echo off
chcp 65001 >nul
title ServisPro — Build Windows EXE
cd /d "%~dp0"

echo ============================================
echo   ServisPro - Build EXE untuk Windows 10/11
echo ============================================
echo.

where flutter >nul 2>&1
if errorlevel 1 (
  echo [ERROR] Flutter belum terinstall atau belum ada di PATH.
  echo Install dari: https://docs.flutter.dev/get-started/install/windows
  pause
  exit /b 1
)

echo [1/5] Enable Windows desktop...
flutter config --enable-windows-desktop

echo [2/5] Generate platform windows (jika belum ada)...
if not exist "windows" (
  flutter create . --platforms=windows
)

echo [3/5] flutter pub get...
flutter pub get
if errorlevel 1 (
  echo [ERROR] pub get gagal
  pause
  exit /b 1
)

echo [4/5] Build release EXE...
flutter build windows --release
if errorlevel 1 (
  echo [ERROR] Build gagal. Pastikan Visual Studio 2022 + workload "Desktop development with C++" terpasang.
  pause
  exit /b 1
)

echo [5/5] Salin hasil ke folder dist-windows...
set OUT=dist-windows
if exist "%OUT%" rmdir /s /q "%OUT%"
mkdir "%OUT%"
xcopy /E /I /Y "build\windows\x64\runner\Release\*" "%OUT%\"

echo.
echo ============================================
echo   SELESAI
echo   File EXE: %CD%\%OUT%\servispro.exe
echo   (Jalankan servispro.exe — jangan pindahkan sendirian,
echo    bawa seluruh folder dist-windows)
echo ============================================
explorer "%OUT%"
pause
