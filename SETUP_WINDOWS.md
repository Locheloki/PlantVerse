# PlantVerse - Complete Setup Instructions (Windows)

## Prerequisites Installation

### 1. Install PHP 8.2+

**Option A: Using Chocolatey (Recommended)**

```powershell
# Run PowerShell as Administrator
choco install php --version 8.2.0
```

**Option B: Manual Installation**

- Download from: https://windows.php.net/download/
- Extract to: `C:\php\`
- Add to PATH: `C:\php\`

### 2. Install Composer

**Official Installer** (Recommended)

- Download: https://getcomposer.org/download/
- Run the installer
- Follow on-screen instructions

**Verify Installation**:

```powershell
php -v
composer -v
```

### 3. Install MySQL

**Using Chocolatey**:

```powershell
choco install mysql
```

**Or Download**:

- https://dev.mysql.com/downloads/mysql/

**Verify**:

```powershell
mysql --version
```

---

## PlantVerse Setup (After Prerequisites)

### Step 1: Navigate to Project

```powershell
cd d:\PlantVerse
```

### Step 2: Install PHP Dependencies

```powershell
composer install
```

### Step 3: Generate Application Key

```powershell
php artisan key:generate
```

### Step 4: Create Database

```powershell
# Open MySQL
mysql -u root -p

# In MySQL console:
CREATE DATABASE plantverse;
EXIT;
```

### Step 5: Configure Database Connection

Edit `.env` file:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=plantverse
DB_USERNAME=root
DB_PASSWORD=yourpassword
```

### Step 6: Run Migrations

```powershell
php artisan migrate
```

### Step 7: Seed Database

```powershell
php artisan db:seed
```

### Step 8: Configure Gemini API (Optional)

```
GEMINI_API_KEY=your_api_key_from_https://aistudio.google.com/app/apikey
```

### Step 9: Start Development Server

```powershell
php artisan serve
```

**Visit**: http://localhost:8000

---

## Demo Credentials

- **Email**: demo@plantverse.com
- **Initial PVT**: 450
- **Pre-loaded Plants**: 5
- **Sample Data**: Complete

---

## Troubleshooting

### Composer Not Found

1. Download from https://getcomposer.org
2. Run installer
3. Restart PowerShell
4. Try `composer -v`

### PHP Not Found

1. Download PHP 8.2+ from https://windows.php.net
2. Extract to folder
3. Add to Windows PATH
4. Restart PowerShell
5. Try `php -v`

### MySQL Connection Error

1. Verify MySQL is running: `mysql -u root -p`
2. Check credentials in `.env`
3. Ensure database exists: `CREATE DATABASE plantverse;`

### Migration Fails

```powershell
# Check status
php artisan migrate:status

# Rollback and try again
php artisan migrate:reset
php artisan migrate --seed
```

### Port 8000 Already in Use

```powershell
php artisan serve --port=8001
```

---

## Quick Command Reference

```powershell
# Start development server
php artisan serve

# Database operations
php artisan migrate              # Run migrations
php artisan migrate:fresh        # Reset database
php artisan db:seed              # Seed data

# Debugging
php artisan tinker               # PHP REPL
php artisan route:list           # List all routes
php artisan cache:clear          # Clear cache

# Key generation
php artisan key:generate         # Generate APP_KEY
```

---

## File Structure Overview

```
d:\PlantVerse/
├── app/                 - Application code
│   ├── Http/Controllers - Page controllers
│   ├── Models/          - Database models
│   └── Services/        - GeminiService
├── bootstrap/           - Application bootstrap
├── config/              - Configuration files
├── database/            - Migrations & seeders
├── public/              - Web root
├── resources/           - Views & assets
├── routes/              - Route definitions
└── storage/             - Logs & cache
```

---

## Support

- **Laravel Docs**: https://laravel.com/docs
- **Blade Docs**: https://laravel.com/docs/blade
- **Gemini API**: https://ai.google.dev/

---

**Last Updated**: February 5, 2026
**Status**: Ready for Setup
