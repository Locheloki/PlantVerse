# Quick Start Guide - PlantVerse Laravel

## 5-Minute Setup

### Step 1: Install Dependencies

```bash
cd d:\PlantVerse
composer install
```

### Step 2: Setup Environment

```bash
copy .env.example .env
# Edit .env with your database credentials
```

### Step 3: Generate Key

```bash
php artisan key:generate
```

### Step 4: Database Setup

```bash
# Create database in MySQL
mysql -u root -p
> CREATE DATABASE plantverse;
> EXIT;

# Run migrations
php artisan migrate

# Seed with demo data
php artisan db:seed
```

### Step 5: Set Gemini API Key

Edit `.env` and add:

```
GEMINI_API_KEY=your_key_here
```

Get your key from: https://aistudio.google.com/app/apikey

### Step 6: Start the Server

```bash
php artisan serve
```

Visit: http://localhost:8000

## Demo User

- Email: demo@plantverse.com
- Initial PVT: 450
- Plants: 5 pre-loaded plants with care schedules

## Key Routes

| Route          | Purpose              |
| -------------- | -------------------- |
| /              | Dashboard            |
| /my-plants     | Plant list           |
| /my-plants/add | Add new plant        |
| /milestones    | Achievement tracking |
| /shop          | Reward shop          |

## File Structure

```
PlantVerse/
├── app/Models/          - Database models
├── app/Http/Controllers - Page controllers
├── app/Services/        - GeminiService for AI
├── database/migrations  - Schema files
├── database/seeders     - Demo data
├── resources/views      - Blade templates
└── routes/web.php       - URL routes
```

## What's Included

✅ Full Laravel 11 setup
✅ 5 Database models with migrations
✅ 4 Page controllers (Dashboard, Plants, Milestones, Shop)
✅ 10+ Blade templates with TailwindCSS
✅ GeminiService for AI integration
✅ Database seeders with mock data
✅ Alpine.js for interactivity
✅ Responsive mobile design

## Next Steps

1. Test the dashboard
2. Add a plant from "My Plants"
3. Log care tasks
4. Check milestones progress
5. Visit shop to see rewards
6. Configure Gemini API for plant identification

## Common Commands

```bash
# Clear cache
php artisan cache:clear

# Run a specific migration
php artisan migrate --path=database/migrations/2026_02_05_000001_create_users_table.php

# Revert migrations
php artisan migrate:reset

# Fresh migration + seed
php artisan migrate:fresh --seed

# List all routes
php artisan route:list
```

## Troubleshooting

**Port 8000 already in use?**

```bash
php artisan serve --port=8001
```

**Database error?**

```bash
# Check connection
php artisan db

# Verify migrations
php artisan migrate:status
```

**Composer error?**

```bash
composer update
composer dump-autoload
```

## Architecture Notes

- **Models**: User, Plant, CareTask, Milestone, Reward
- **Controllers**: RESTful pattern with resource naming
- **Views**: Blade templates with TailwindCSS
- **Services**: GeminiService handles AI operations
- **Database**: Fully normalized with foreign keys

---

🌿 Happy planting! 🌱
