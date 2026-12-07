@echo off
title Setup & Jalankan ServisKomputer Pro (Laravel)
cd /d "%~dp0"

echo ========================================================
echo   SETUP & JALANKAN SERVIS KOMPUTER PRO (LARAVEL)
echo ========================================================
echo.

if not exist ".env" (
    echo [1/3] Membuat file .env...
    copy ".env.example" ".env" >nul
)

if not exist "vendor\autoload.php" (
    echo [2/3] Mengunduh paket vendor Laravel via Composer...
    echo       (Jika sudah punya folder vendor di servis-komputer-laravel, bisa copy saja ke sini)
    call composer install --no-interaction
) else (
    echo [2/3] Folder vendor Laravel sudah siap!
)

echo [3/3] Generate APP_KEY & Menjalankan Server Laravel...
call php artisan key:generate --force
echo.
echo Buka browser ke: http://127.0.0.1:8000
echo Pastikan database 'servis_komputer' sudah di-import di phpMyAdmin!
echo.
call php artisan serve
pause
