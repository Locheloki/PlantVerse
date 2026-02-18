# Database Migrations Documentation

## Overview

This document describes all database migrations created for the PlantVerse Laravel application.

## Migration Timeline

### 1. Create Users Table (2026_02_05_000001)

**File**: `database/migrations/2026_02_05_000001_create_users_table.php`

**Columns**:

- `id` - Primary key (auto-incrementing)
- `name` - User's full name
- `email` - Unique email address
- `pvt_balance` - PlantVerse Token balance (integer)
- `on_time_care_percentage` - Care consistency percentage (0-100)
- `timestamps` - created_at and updated_at

**Relations**:

- One-to-Many: Plants
- One-to-Many: Milestones

---

### 2. Create Plants Table (2026_02_05_000002)

**File**: `database/migrations/2026_02_05_000002_create_plants_table.php`

**Columns**:

- `id` - Primary key
- `user_id` - Foreign key to users (on delete cascade)
- `name` - Plant name (e.g., "My Monstera")
- `species` - Botanical species (e.g., "Monstera deliciosa")
- `photo_url` - Path to stored plant photo (nullable)
- `care_consistency` - Percentage of on-time care (0-100)
- `is_neglected` - Boolean flag for neglected plants
- `timestamps` - created_at and updated_at

**Relations**:

- Many-to-One: User
- One-to-Many: CareTasks

---

### 3. Create Care Tasks Table (2026_02_05_000003)

**File**: `database/migrations/2026_02_05_000003_create_care_tasks_table.php`

**Columns**:

- `id` - Primary key
- `plant_id` - Foreign key to plants (on delete cascade)
- `type` - ENUM: 'Water' | 'Sunlight' | 'Fertilize'
- `frequency_days` - How often task should be done (days)
- `last_completed` - DateTime of last completion (ISO 8601)
- `timestamps` - created_at and updated_at

**Relations**:

- Many-to-One: Plant

**Example Data**:

```
Plant: Monstera
- Water: every 7 days
- Sunlight: every 1 day
- Fertilize: every 30 days
```

---

### 4. Create Milestones Table (2026_02_05_000004)

**File**: `database/migrations/2026_02_05_000004_create_milestones_table.php`

**Columns**:

- `id` - Primary key
- `user_id` - Foreign key to users (on delete cascade)
- `title` - Achievement name (e.g., "First Plant")
- `description` - Goal description
- `progress` - Current progress (integer)
- `target` - Target value to complete (integer)
- `is_completed` - Boolean completion flag
- `timestamps` - created_at and updated_at

**Relations**:

- Many-to-One: User

**Example Milestones**:

- First Plant (1/1) ✓ Completed
- Plant Collector (5/5) ✓ Completed
- Perfect Care (3/7) In Progress
- Plant Parent (5/10) In Progress
- Green Thumb: 450/500 PVT In Progress

---

### 5. Create Rewards Table (2026_02_05_000005)

**File**: `database/migrations/2026_02_05_000005_create_rewards_table.php`

**Columns**:

- `id` - Primary key
- `title` - Reward name (e.g., "Premium Soil")
- `description` - What the reward includes
- `pvt_cost` - Price in PVT tokens
- `icon` - Emoji or icon representation
- `image_hint` - Filename hint for image (nullable)
- `timestamps` - created_at and updated_at

**Relations**: None (global rewards, not user-specific)

**Example Rewards**:
| Title | Cost | Icon |
|-------|------|------|
| Premium Soil | 150 PVT | 🌱 |
| Plant Spray Bottle | 100 PVT | 💧 |
| Ceramic Pot | 200 PVT | 🏺 |
| Plant Stand | 300 PVT | 🎨 |

---

## Data Relationships

```
User (1) ──┬─→ (Many) Plant
           │
           └─→ (Many) Milestone

Plant (1) ──→ (Many) CareTask

Reward (No direct relationships - global records)
```

## Running Migrations

### Fresh Install

```bash
php artisan migrate
```

### With Seeding

```bash
php artisan migrate:fresh --seed
```

### Roll Back All

```bash
php artisan migrate:reset
```

### Roll Back One Batch

```bash
php artisan migrate:rollback
```

### Specific Migration

```bash
php artisan migrate --path=database/migrations/2026_02_05_000001_create_users_table.php
```

## Checking Migration Status

```bash
php artisan migrate:status
```

## Seeder Relationship

After migrations run, seeders populate:

1. **UserSeeder** → Creates 1 demo user
2. **PlantSeeder** → Creates 5 plants for that user
3. **CareTaskSeeder** → Creates 15 tasks (3 per plant)
4. **MilestoneSeeder** → Creates 5 milestones for that user
5. **RewardSeeder** → Creates 8 global rewards

---

## Demo Data

The included seeders create a complete demo environment:

**User**: demo@plantverse.com

- PVT Balance: 450
- Care Consistency: 85%

**Plants**: (5 total)

1. Monstera Deliciosa - 90% consistency
2. Pothos - 75% consistency
3. Snake Plant - 95% consistency
4. Fiddle Leaf Fig - 65% consistency (neglected)
5. ZZ Plant - 92% consistency

Each plant has 3 care tasks with varying frequencies and last completion dates.

---

## Future Migrations

When adding new features, follow this pattern:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('new_table', function (Blueprint $table) {
            $table->id();
            // Add columns
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('new_table');
    }
};
```

Name format: `YYYY_MM_DD_HHMMSS_description_in_snake_case`

---

Generated: 2026-02-05
Last Updated: 2026-02-05
