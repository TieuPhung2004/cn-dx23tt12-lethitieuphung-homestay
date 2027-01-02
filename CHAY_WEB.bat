@echo off
chcp 65001 >nul
title Khoi dong Website Homestay TV (XAMPP Auto-Setup)
echo ==================================================================
echo   WEBSITE GIOI THIEU VA DAT PHONG HOMESTAY - HOMESTAY TV
echo   Sinh vien: Le Thi Tieu Phung - MSSV: 170123770 - Lop: DX23TT12
echo   Tu dong kiem tra XAMPP -> Dong bo code -> Bat Apache/MySQL
echo ==================================================================
echo.

if exist "C:\xampp\apache\bin\httpd.exe" goto :RUN_XAMPP

echo [THONG BAO] May tinh chua cai dat XAMPP (Apache + PHP + MySQL).
echo Script co the TU DONG cai dat XAMPP 8.2 qua winget hoac mo trang tai chinh thuc.
echo.
set /p CONFIRM="Ban co muon cai dat XAMPP ngay bay gio khong? (Y/N): "
if /i not "%CONFIRM%"=="Y" (
    echo Da huy. Vui long cai XAMPP tai https://www.apachefriends.org/ vao C:\xampp roi chay lai CHAY_WEB.bat.
    pause
    exit /b 0
)

net session >nul 2>&1
if %errorlevel% neq 0 (
    echo Dang yeu cau quyen Administrator de cai dat XAMPP...
    powershell -Command "Start-Process -FilePath '%~f0' -Verb RunAs"
    exit /b 0
)

where winget >nul 2>nul
if %errorlevel%==0 (
    echo [BUOC 1/3] Dang cai dat XAMPP 8.2 qua winget (vui long cho 2-5 phut)...
    winget install --id ApacheFriends.Xampp.8.2 -e --accept-package-agreements --accept-source-agreements
) else (
    echo Khong tim thay winget. Dang mo trang tai XAMPP chinh thuc...
    start "" "https://www.apachefriends.org/download.html"
    echo Vui long tai va cai dat XAMPP vao C:\xampp, sau do chay lai file CHAY_WEB.bat.
    pause
    exit /b 1
)

if not exist "C:\xampp\apache\bin\httpd.exe" (
    echo [LUU Y] Chua thay C:\xampp sau khi cai. Hay cho cai xong roi chay lai CHAY_WEB.bat.
    pause
    exit /b 1
)

:RUN_XAMPP
echo.
echo [1/3] Dang dong bo ma nguon vao C:\xampp\htdocs\homestay ...
if /i not "%~dp0"=="C:\xampp\htdocs\homestay\" (
    robocopy "%~dp0." "C:\xampp\htdocs\homestay" /E /XD .git thesis progress-report /NFL /NDL /NJH /NJS /NC /NS /NP >nul
)

echo [2/3] Dang khoi dong Apache va MySQL ...
tasklist /FI "IMAGENAME eq httpd.exe" 2>NUL | find /I /N "httpd.exe">NUL
if "%ERRORLEVEL%" neq "0" (
    start "" /MIN "C:\xampp\apache_start.bat"
)
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%" neq "0" (
    start "" /MIN "C:\xampp\mysql_start.bat"
)

timeout /t 4 /nobreak >nul
echo [3/3] Dang mo trinh duyet tai http://localhost/homestay ...
start "" "http://localhost/homestay"

echo.
echo ==================================================================
echo   HOAN TAT! WEB HOMESTAY TV DA SAN SANG TAI: http://localhost/homestay
echo   Lan dau mo web, he thong TU DONG tao CSDL `homestay_tv_db` va
echo   nap du lieu mau (khong can import tay trong phpMyAdmin).
echo.
echo   Tai khoan Quan tri (Admin) - co nut dien nhanh 1-Click tren man hinh Login:
echo     - Admin   : admin@homestaytv.vn  (hoac username: admin) / admin123
echo     - Le tan  : letan@homestaytv.vn  (hoac username: letan) / 123456
echo.
echo   Khi dung xong: bam file TAT_WEB.bat de tat gon Apache & MySQL.
echo ==================================================================
echo.
pause
