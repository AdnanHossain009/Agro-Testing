@echo off
echo.
echo ========================================
echo        AgroRobin Setup Script
echo ========================================
echo.

REM Check if MySQL is running
echo Checking MySQL connection...
mysql -u root -e "SELECT 1;" >nul 2>&1
if errorlevel 1 (
    echo ERROR: MySQL is not running!
    echo.
    echo Please start MySQL using XAMPP Control Panel:
    echo 1. Open XAMPP Control Panel from D:\xampp\xampp-control.exe
    echo 2. Click "Start" next to MySQL
    echo 3. Wait for MySQL to start (green background)
    echo 4. Run this setup script again
    echo.
    pause
    exit /b 1
)

echo MySQL is running! ✓
echo.

REM Create database
echo Creating database 'agro_robin'...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS agro_robin;"
if errorlevel 1 (
    echo ERROR: Failed to create database
    pause
    exit /b 1
)

echo Database created! ✓
echo.

REM Import database schema
echo Importing database schema...
mysql -u root agro_robin < "database\agro_robin.sql"
if errorlevel 1 (
    echo ERROR: Failed to import database schema
    pause
    exit /b 1
)

echo Database schema imported! ✓
echo.

REM Check Apache status
echo Checking Apache status...
netstat -an | find ":80 " >nul 2>&1
if errorlevel 1 (
    echo WARNING: Apache might not be running on port 80
    echo Please start Apache using XAMPP Control Panel if not already running
    echo.
) else (
    echo Apache is running! ✓
    echo.
)

echo ========================================
echo        Setup Complete!
echo ========================================
echo.
echo Your AgroRobin application is ready!
echo.
echo URLs:
echo   Homepage: http://localhost/AgroRobin/
echo   Admin Panel: http://localhost/AgroRobin/admin/dashboard.php
echo.
echo Default Admin Account:
echo   Email: admin@agrorobin.com
echo   Password: admin123
echo.
echo Next Steps:
echo 1. Open XAMPP Control Panel (if not already open)
echo 2. Ensure Apache and MySQL are both running
echo 3. Visit http://localhost/AgroRobin/ in your browser
echo 4. Test the application!
echo.
pause