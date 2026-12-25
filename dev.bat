@echo off
set "PATH=C:\laragon\bin\nodejs\node-v20;C:\laragon\bin\nodejs\node-v20\node_modules\npm\bin;%PATH%"
cd /d "%~dp0"
echo Menjalankan Vite dev server...
echo Biarkan terminal ini terbuka. Di terminal lain: php artisan serve
echo.
call npm run dev
echo.
echo Vite dihentikan. Menghapus public\hot agar CSS build dipakai lagi...
if exist public\hot del public\hot
pause
