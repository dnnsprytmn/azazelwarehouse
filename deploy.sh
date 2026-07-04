#!/bin/bash
# ============================================================
# Deploy Script — AzazeL Warehouse
# Jalankan di VPS setelah upload file project
# ============================================================

set -e

echo "=== AzazeL Warehouse Deployment ==="
echo ""

# --- 1. Install dependencies ---
echo "[1/7] Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

# --- 2. Setup .env ---
echo "[2/7] Setting up .env..."
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate
    echo "  .env created. Edit database credentials before continuing!"
    echo "  Jalankan: nano .env"
    exit 1
fi

# --- 3. Optimize ---
echo "[3/7] Optimizing..."
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# --- 4. Migrate ---
echo "[4/7] Running migrations..."
php artisan migrate --force

# --- 5. Storage link ---
echo "[5/7] Creating storage link..."
php artisan storage:link

# --- 6. Permissions ---
echo "[6/7] Setting permissions..."
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# --- 7. Done ---
echo ""
echo "[7/7] Deployment complete!"
echo ""
echo "=== Checklist ==="
echo "[ ] Edit .env: DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD"
echo "[ ] Edit .env: APP_URL=https://yourdomain.com"
echo "[ ] Edit .env: APP_DEBUG=false"
echo "[ ] Edit .env: APP_ENV=production"
echo "[ ] Configure Nginx/Apache untuk public/ folder"
echo "[ ] Setup SSL (certbot)"
echo ""
