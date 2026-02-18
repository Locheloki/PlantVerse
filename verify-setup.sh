#!/bin/bash
# PlantVerse Laravel Setup Verification Script
# Run this script to verify your installation

echo "🌿 PlantVerse Setup Verification"
echo "================================="
echo ""

# Check PHP
echo "✓ Checking PHP..."
php -v | head -n 1

# Check Composer
echo ""
echo "✓ Checking Composer..."
composer --version

# Check if .env exists
echo ""
echo "✓ Checking .env file..."
if [ -f .env ]; then
    echo "  ✅ .env file exists"
else
    echo "  ❌ .env file missing - run: cp .env.example .env"
fi

# Check key
echo ""
echo "✓ Checking APP_KEY..."
if grep -q "APP_KEY=" .env; then
    echo "  ✅ APP_KEY configured"
else
    echo "  ❌ APP_KEY not set - run: php artisan key:generate"
fi

# Check database
echo ""
echo "✓ Checking Database..."
php artisan db

# Check migrations
echo ""
echo "✓ Checking Migrations..."
php artisan migrate:status | head -n 5

# Check routes
echo ""
echo "✓ Checking Routes..."
php artisan route:list | wc -l
echo "  Routes configured"

# List available services
echo ""
echo "✓ Available Services:"
if [ -f app/Services/GeminiService.php ]; then
    echo "  ✅ GeminiService"
fi

# Check controllers
echo ""
echo "✓ Controllers:"
ls -1 app/Http/Controllers/ | grep -v ".php:" | wc -l
echo "  Controllers found"

# Check views
echo ""
echo "✓ Views:"
find resources/views -name "*.blade.php" | wc -l
echo "  Blade templates found"

# Check Gemini API key
echo ""
echo "✓ Checking Gemini API..."
if grep -q "GEMINI_API_KEY=your_key" .env; then
    echo "  ⚠️  GEMINI_API_KEY not configured"
    echo "     Get one at: https://aistudio.google.com/app/apikey"
else
    echo "  ✅ GEMINI_API_KEY appears to be set"
fi

echo ""
echo "✓ Dependencies:"
composer show | head -n 1

echo ""
echo "✅ Setup verification complete!"
echo ""
echo "Next steps:"
echo "1. Verify database connection in .env"
echo "2. Run: php artisan migrate:fresh --seed"
echo "3. Set GEMINI_API_KEY if needed"
echo "4. Run: php artisan serve"
echo "5. Visit: http://localhost:8000"
