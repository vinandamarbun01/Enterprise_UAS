@echo off
title SmartStock UMKM Launcher
echo Membuka SmartStock UMKM...

:: Cek browser Chrome atau Edge untuk mode aplikasi
if exist "C:\Program Files\Google\Chrome\Application\chrome.exe" (
    start "" "C:\Program Files\Google\Chrome\Application\chrome.exe" --app="http://localhost/Enterprise/public/login"
    exit
)

if exist "C:\Program Files (x86)\Google\Chrome\Application\chrome.exe" (
    start "" "C:\Program Files (x86)\Google\Chrome\Application\chrome.exe" --app="http://localhost/Enterprise/public/login"
    exit
)

if exist "C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe" (
    start "" "C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe" --app="http://localhost/Enterprise/public/login"
    exit
)

:: Fallback jika lokasi browser berbeda
start http://localhost/Enterprise/public/login
exit

