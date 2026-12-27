@echo off
setlocal
title Sistem Absensi Wajah SMKN 1 Trimurjo - Launcher
echo =========================================================
echo   SISTEM ABSENSI WAJAH - SMK NEGERI 1 TRIMURJO
echo =========================================================
echo.

:: 1. Pastikan MySQL XAMPP berjalan di port 3306
netstat -ano | findstr ":3306 " | findstr "LISTENING" >nul
if errorlevel 1 (
    echo [1/4] Menyalakan MySQL XAMPP...
    start "MySQL XAMPP" /MIN C:\xampp\mysql_start.bat
    ping -n 5 127.0.0.1 >nul
) else (
    echo [1/4] MySQL sudah berjalan.
)

:: 2. Jalankan Python FastAPI Face Service di port 8001
netstat -ano | findstr ":8001 " | findstr "LISTENING" >nul
if errorlevel 1 (
    echo [2/4] Menyalakan Python InsightFace Service di port 8001...
    start "Face Service - SMKN 1 Trimurjo" /D "C:\xampp\htdocs\Capstone-project\face-service" /MIN python -m uvicorn main:app --host 127.0.0.1 --port 8001
    ping -n 5 127.0.0.1 >nul
) else (
    echo [2/4] Python Face Service sudah berjalan di port 8001.
)

:: 3. Jalankan Laravel Server di port 8002
netstat -ano | findstr ":8002 " | findstr "LISTENING" >nul
if errorlevel 1 (
    echo [3/4] Menyalakan Laravel Web App di port 8002...
    start "Laravel - SMKN 1 Trimurjo" /D "C:\xampp\htdocs\Capstone-project\laravel-app" /MIN C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8002
    ping -n 4 127.0.0.1 >nul
) else (
    echo [3/4] Laravel Web App sudah berjalan di port 8002.
)

:: 4. Jalankan Ngrok HTTPS Tunnel ke port 8002 (trycloudflare diblokir ISP)
netstat -ano | findstr ":4040 " | findstr "LISTENING" >nul
if errorlevel 1 (
    echo [4/4] Menyalakan Ngrok HTTPS Tunnel ke port 8002...
    start "Ngrok - SMKN 1 Trimurjo" /MIN ngrok http 8002
    ping -n 5 127.0.0.1 >nul
) else (
    echo [4/4] Ngrok Tunnel sudah berjalan.
)

set ONLINE_URL=
for /f "delims=" %%i in ('powershell -NoProfile -Command "try { (Invoke-RestMethod 'http://127.0.0.1:4040/api/tunnels').tunnels[0].public_url } catch { '' }"') do set ONLINE_URL=%%i

echo.
echo =========================================================
echo   SEMUA LAYANAN SIAP DIGUNAKAN!
echo   - Link Laptop Lokal : http://127.0.0.1:8002
if not "%ONLINE_URL%"=="" (
    echo   - Link Online HTTPS : %ONLINE_URL%
    echo %ONLINE_URL%| clip
    echo   - Link online otomatis disalin ke clipboard, siap paste ke WA
) else (
    echo   - Link Online HTTPS : Cek http://127.0.0.1:4040
)
echo   - Face API Lokal    : http://127.0.0.1:8001/health
echo =========================================================
echo.
echo Catatan: Jangan tutup jendela server agar link tetap aktif.
echo.

start "" "http://127.0.0.1:8002"
endlocal
