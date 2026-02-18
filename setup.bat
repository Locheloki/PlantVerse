@echo off
REM PlantVerse Laravel Setup Script for Windows

echo ========================================
echo PlantVerse - Laravel Setup Helper
echo ========================================
echo.

REM Check PHP
echo Checking PHP installation...
php -v >nul 2>&1
if errorlevel 1 (
    echo [ERROR] PHP not found. Please install PHP 8.2+ from https://windows.php.net/
    echo Add PHP to your Windows PATH environment variable.
    pause
    exit /b 1
) else (
    echo [OK] PHP found
    php -v | find /v "" | head -1
)
echo.

REM Check Composer
echo Checking Composer installation...
composer --version >nul 2>&1
if errorlevel 1 (
    echo [ERROR] Composer not found. Please install from https://getcomposer.org/
    pause
    exit /b 1
) else (
    echo [OK] Composer found
    composer --version
)
echo.

REM Check MySQL
echo Checking MySQL installation...
mysql --version >nul 2>&1
if errorlevel 1 (
    echo [WARNING] MySQL not found in PATH. Install from https://dev.mysql.com/downloads/mysql/
) else (
    echo [OK] MySQL found
    mysql --version
)
echo.

REM Install dependencies
echo Installing composer dependencies...
composer install
if errorlevel 1 (
    echo [ERROR] Composer install failed
    pause
    exit /b 1
)
echo [OK] Dependencies installed
echo.

REM Generate key
echo Generating application key...
php artisan key:generate
echo [OK] Application key generated
echo.

REM Prompt for database setup
echo.
echo ========================================
echo Database Setup
echo ========================================
echo Please create the database manually:
echo.
echo 1. Open Command Prompt/PowerShell
echo 2. Run: mysql -u root -p
echo 3. Enter your MySQL password
echo 4. Run: CREATE DATABASE plantverse;
echo 5. Run: EXIT;
echo.
echo After creating the database, press any key...
pause

REM Run migrations
echo Running database migrations...
php artisan migrate
if errorlevel 1 (
    echo [ERROR] Migration failed. Check database connection in .env
    pause
    exit /b 1
)
echo [OK] Migrations completed
echo.

REM Seed database
echo Seeding database with demo data...
php artisan db:seed
echo [OK] Database seeded
echo.

REM Setup complete
echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo To start the application, run:
echo   php artisan serve
echo.
echo Then visit: http://localhost:8000
echo.
echo Demo User: demo@plantverse.com
echo.
pause
