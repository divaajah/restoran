@echo off
set "PATH=C:\laragon\bin\nodejs\node-v20;C:\laragon\bin\nodejs\node-v20\node_modules\npm\bin;%PATH%"
cd /d "%~dp0"
if exist public\hot del public\hot
echo Membangun asset production...
call npm run build
if %ERRORLEVEL% EQU 0 (
    echo.
    echo Build selesai. Jalankan: php artisan serve
    echo CSS akan tampil tanpa perlu npm run dev.
) else (
    echo Build gagal.
)
pause
