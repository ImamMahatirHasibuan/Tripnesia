#!/bin/bash
# ============================================================
# Tripnesia — Production Deploy Script
# Jalankan SATU KALI setelah upload project ke server:
#   bash deploy.sh
# ============================================================

set -e  # Stop jika ada error

# ---- Warna ----
RED='\033[0;31m'; GREEN='\033[0;32m'; YELLOW='\033[1;33m'; NC='\033[0m'

info()    { echo -e "${GREEN}[✓]${NC} $1"; }
warning() { echo -e "${YELLOW}[!]${NC} $1"; }
error()   { echo -e "${RED}[✗]${NC} $1"; exit 1; }

echo ""
echo "================================================================"
echo "   🌍  Tripnesia — Production Deploy"
echo "================================================================"
echo ""

# 1. Periksa .env
if [ ! -f ".env" ]; then
    warning ".env tidak ditemukan, menyalin dari .env.example..."
    cp .env.example .env
    error "Silakan edit .env terlebih dahulu (isi DB_PASSWORD, Midtrans key, dll) lalu jalankan script ini lagi."
fi

# 2. Pastikan APP_ENV = production
APP_ENV=$(grep "^APP_ENV=" .env | cut -d '=' -f2)
if [ "$APP_ENV" != "production" ]; then
    warning "APP_ENV saat ini: '$APP_ENV'. Untuk production, set APP_ENV=production di .env"
fi

# 3. Composer install (no dev)
info "Menginstal PHP dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

# 4. Generate app key jika belum ada
APP_KEY=$(grep "^APP_KEY=" .env | cut -d '=' -f2)
if [ -z "$APP_KEY" ]; then
    info "Generating application key..."
    php artisan key:generate
fi

# 5. Jalankan migrasi
info "Menjalankan database migrations..."
php artisan migrate --force

# 6. Storage link
info "Membuat symbolic link storage..."
php artisan storage:link

# 7. Seed data awal (hanya jika database kosong)
USER_COUNT=$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null | tail -1 || echo "0")
if [ "$USER_COUNT" = "0" ]; then
    info "Database kosong, menjalankan seeder..."
    php artisan db:seed --force
else
    warning "Database sudah berisi data, melewati seeder."
fi

# 8. Cache configuration untuk performance
info "Mengoptimasi konfigurasi..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 9. Set permission yang benar
info "Mengatur file permissions..."
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || \
    warning "Tidak bisa set owner www-data (tidak ada akses sudo). Set manual jika perlu."

# 10. Informasi cron untuk scheduler
echo ""
echo "================================================================"
echo "   📋  LANGKAH WAJIB SETELAH DEPLOY"
echo "================================================================"
echo ""
echo "1. CRON JOB — Tambahkan ke crontab server (crontab -e):"
echo "   * * * * * cd $(pwd) && php artisan schedule:run >> /dev/null 2>&1"
echo ""
echo "2. QUEUE WORKER — Gunakan Supervisor (/etc/supervisor/conf.d/tripnesia.conf):"
echo "   [program:tripnesia-worker]"
echo "   command=php $(pwd)/artisan queue:work --tries=3 --timeout=60 --sleep=3"
echo "   directory=$(pwd)"
echo "   autostart=true"
echo "   autorestart=true"
echo "   user=www-data"
echo "   numprocs=2"
echo "   stdout_logfile=$(pwd)/storage/logs/worker.log"
echo ""
echo "3. MIDTRANS NOTIFICATION URL — Set di Midtrans Dashboard:"
echo "   $(grep '^APP_URL=' .env | cut -d '=' -f2)/payment/notification"
echo ""
echo "================================================================"
echo "   🎉  Deploy selesai!"
echo "================================================================"
echo ""
