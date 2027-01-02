@echo off
chcp 65001 >nul
title Tat Website Homestay TV
echo ==================================================================
echo   DANG TAT WEBSITE HOMESTAY TV (APACHE VA MYSQL)
echo ==================================================================
echo.

taskkill /F /IM httpd.exe >nul 2>&1
if %errorlevel%==0 echo [OK] Da tat Apache (httpd.exe)

taskkill /F /IM mysqld.exe >nul 2>&1
if %errorlevel%==0 echo [OK] Da tat MySQL (mysqld.exe)

echo.
echo Da tat web an toan! Khi can chay lai, chi can nhan dup CHAY_WEB.bat.
echo.
pause
