#!/usr/bin/env pwsh
# PlantVerse Laravel Setup Script for PowerShell

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "PlantVerse - Laravel Setup Helper" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Check PHP
Write-Host "Checking PHP installation..." -ForegroundColor Yellow
try {
    $phpVersion = & php -v 2>$null | Select-Object -First 1
    Write-Host "[OK] PHP found" -ForegroundColor Green
    Write-Host $phpVersion
} catch {
    Write-Host "[ERROR] PHP not found. Please install PHP 8.2+ from https://windows.php.net/" -ForegroundColor Red
    Write-Host "Add PHP to your Windows PATH environment variable." -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}
Write-Host ""

# Check Composer
Write-Host "Checking Composer installation..." -ForegroundColor Yellow
try {
    $composerVersion = & composer --version 2>$null
    Write-Host "[OK] Composer found" -ForegroundColor Green
    Write-Host $composerVersion
} catch {
    Write-Host "[ERROR] Composer not found. Please install from https://getcomposer.org/" -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}
Write-Host ""

# Check MySQL
Write-Host "Checking MySQL installation..." -ForegroundColor Yellow
try {
    $mysqlVersion = & mysql --version 2>$null
    Write-Host "[OK] MySQL found" -ForegroundColor Green
    Write-Host $mysqlVersion
} catch {
    Write-Host "[WARNING] MySQL not found in PATH. Install from https://dev.mysql.com/downloads/mysql/" -ForegroundColor Yellow
}
Write-Host ""

# Install dependencies
Write-Host "Installing composer dependencies..." -ForegroundColor Yellow
& composer install
if ($LASTEXITCODE -ne 0) {
    Write-Host "[ERROR] Composer install failed" -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}
Write-Host "[OK] Dependencies installed" -ForegroundColor Green
Write-Host ""

# Generate key
Write-Host "Generating application key..." -ForegroundColor Yellow
& php artisan key:generate
Write-Host "[OK] Application key generated" -ForegroundColor Green
Write-Host ""

# Database setup prompt
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Database Setup" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Please create the database manually:" -ForegroundColor Yellow
Write-Host ""
Write-Host "1. Open Command Prompt or PowerShell"
Write-Host "2. Run: mysql -u root -p"
Write-Host "3. Enter your MySQL password"
Write-Host "4. Run: CREATE DATABASE plantverse;"
Write-Host "5. Run: EXIT;"
Write-Host ""
Read-Host "After creating the database, press Enter to continue"

# Run migrations
Write-Host "Running database migrations..." -ForegroundColor Yellow
& php artisan migrate
if ($LASTEXITCODE -ne 0) {
    Write-Host "[ERROR] Migration failed. Check database connection in .env" -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}
Write-Host "[OK] Migrations completed" -ForegroundColor Green
Write-Host ""

# Seed database
Write-Host "Seeding database with demo data..." -ForegroundColor Yellow
& php artisan db:seed
Write-Host "[OK] Database seeded" -ForegroundColor Green
Write-Host ""

# Setup complete
Write-Host "========================================" -ForegroundColor Green
Write-Host "Setup Complete!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "To start the application, run:" -ForegroundColor Cyan
Write-Host "  php artisan serve" -ForegroundColor White
Write-Host ""
Write-Host "Then visit: http://localhost:8000" -ForegroundColor Cyan
Write-Host ""
Write-Host "Demo User: demo@plantverse.com" -ForegroundColor Yellow
Write-Host ""
Read-Host "Press Enter to exit"
