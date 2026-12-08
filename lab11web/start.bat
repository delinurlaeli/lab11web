@echo off
title Server Praktikum 11 - Lab10Web
echo Menjalankan PHP Server di http://localhost:8000 ...
start "" "http://localhost:8000"
where php >nul 2>nul
if %errorlevel%==0 (
    php -S localhost:8000 router.php
) else (
    C:\xampp\php\php.exe -S localhost:8000 router.php
)
pause
