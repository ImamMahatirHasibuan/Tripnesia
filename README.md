# 🌍 Tripnesia — Open Trip Travel Platform

Platform open trip berbasis **Laravel 12** yang production-ready: booking, pembayaran Midtrans dengan signature verification, e-ticket QR, multi-role, email notification via queue, auto-cancel expired booking, dan security hardening lengkap.

---

## ⚡ Instalasi Cepat (Laragon)

```bash
# 1. Letakkan folder tripnesia di: C:\laragon\www\tripnesia
cd C:\laragon\www\tripnesia

# 2. Install dependencies
composer install

# 3. Setup environment
copy .env.example .env
php artisan key:generate

# 4. Buat database "tripnesia" di phpMyAdmin Laragon

# 5. Migrasi + seeder
php artisan migrate --seed

# 6. Storage link
php artisan storage:link

# 7. Jalankan aplikasi
# Akses: http://tripnesia.test (atau http://localhost/tripnesia/public)
```

---

## 👤 Akun Default

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@tripnesia.id | password |
| **Tour Leader** | budi@tripnesia.id | password |
| **Customer** | rina@example.com | password |

---

## 🔑 Konfigurasi Wajib di .env

### Midtrans (Payment Gateway)
1. Buat akun di [midtrans.com](https://midtrans.com)
2. Masuk **Dashboard Sandbox** → Settings → Access Keys
3. Salin **Server Key** dan **Client Key**
4. Set di `.env`:
```env
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxx
MIDTRANS_IS_PRODUCTION=false
```
5. Daftarkan **Notification URL** di Midtrans Dashboard → Settings → Payment → Notification URL:
```
https://yourdomain.com/payment/notification
```

### Google OAuth (Opsional)
1. Buka [console.cloud.google.com](https://console.cloud.google.com)
2. APIs & Services → Credentials → Create OAuth 2.0 Client ID
3. Tambahkan Authorized redirect URI: `https://yourdomain.com/auth/google/callback`
4. Set di `.env`:
```env
GOOGLE_CLIENT_ID=your-client-id
GOOGLE_CLIENT_SECRET=your-client-secret
```

### Email (untuk Production)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com   # atau provider lain
MAIL_PORT=587
MAIL_USERNAME=noreply@tripnesia.id
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

---

## 🚀 Deploy ke Production (VPS)

```bash
# Upload project ke server, lalu:
bash deploy.sh
```

Script akan otomatis: install dependencies, migrate, seed, cache config, dan menampilkan instruksi Supervisor + Cron.

### Wajib setelah deploy:

**1. Cron Job** (untuk scheduler: auto-cancel booking, kirim reminder):
```bash
crontab -e
# Tambahkan:
* * * * * cd /var/www/tripnesia && php artisan schedule:run >> /dev/null 2>&1
```

**2. Queue Worker via Supervisor** (untuk kirim email & generate ticket di background):
```ini
# /etc/supervisor/conf.d/tripnesia.conf
[program:tripnesia-worker]
command=php /var/www/tripnesia/artisan queue:work --tries=3 --timeout=60 --sleep=3 --max-jobs=1000
directory=/var/www/tripnesia
autostart=true
autorestart=true
user=www-data
numprocs=2
stdout_logfile=/var/www/tripnesia/storage/logs/worker.log

# Reload supervisor:
supervisorctl reread && supervisorctl update && supervisorctl start tripnesia-worker:*
```

**3. Set production di .env:**
```env
APP_ENV=production
APP_DEBUG=false
QUEUE_CONNECTION=database
MIDTRANS_IS_PRODUCTION=true  # Ganti ke production key!
```

---

## 🔒 Security Features

| Fitur | Status | Detail |
|-------|--------|--------|
| Midtrans webhook signature verification | ✅ | SHA512 verify sebelum proses |
| CSRF exception untuk webhook | ✅ | Hanya `/payment/notification` |
| Rate limiting (login, register, checkout, promo) | ✅ | Throttle middleware per route |
| Race condition kuota booking | ✅ | `lockForUpdate()` di DB transaction |
| Idempotency webhook Midtrans | ✅ | Skip jika sudah diproses |
| Validasi file upload binary-level | ✅ | `getimagesize()` bukan hanya MIME |
| Security HTTP headers | ✅ | X-Frame, HSTS, nosniff, dll |
| HTTPS enforcement di production | ✅ | `URL::forceScheme('https')` |
| Email verified sebelum akses dashboard | ✅ | `MustVerifyEmail` interface |
| Reset verifikasi saat email diganti | ✅ | Email baru perlu verifikasi ulang |
| Unique constraint review di DB | ✅ | Tidak bisa double review per booking |
| Error pages custom (404/403/419/500/503) | ✅ | Branded Tripnesia |

---

## 📋 Scheduled Commands

| Command | Jadwal | Fungsi |
|---------|--------|--------|
| `bookings:cancel-expired` | Setiap 15 menit | Cancel booking pending >24 jam & kembalikan kuota |
| `bookings:send-reminders` | Setiap hari jam 08:00 | Email reminder H-7 dan H-1 sebelum keberangkatan |

---

## 📦 Queue Jobs

| Job | Trigger | Fungsi |
|-----|---------|--------|
| `GenerateTicketJob` | Setelah payment sukses | Generate QR code + PDF ticket secara async |
| `SendPaymentSuccessEmailJob` | Setelah ticket dibuat | Kirim email konfirmasi + link e-ticket |
| `BookingCreatedMail` | Setelah booking dibuat | Email reminder untuk bayar dalam 24 jam |
| `TripReminderMail` | Via SendTripReminders command | Email reminder H-7 dan H-1 |

---

## 📁 Struktur Folder

```
tripnesia/
├── app/
│   ├── Console/Commands/     → CancelExpiredBookings, SendTripReminders
│   ├── Exports/              → BookingsExport, RevenueExport
│   ├── Http/
│   │   ├── Controllers/Auth/ → Login, Register, Google, Password, Verification
│   │   ├── Controllers/Admin/→ Dashboard, Trip, Booking, User, Payment, Promo, Review, Report
│   │   ├── Controllers/Customer/ → Home, Trip, Booking, Wishlist, Review, Profile, Page
│   │   └── Controllers/TourLeader/ → Dashboard, Trip, Participant
│   ├── Jobs/                 → GenerateTicketJob, SendPaymentSuccessEmailJob
│   ├── Mail/                 → BookingCreatedMail, PaymentSuccessMail, TripReminderMail
│   ├── Middleware/           → RoleMiddleware, SecurityHeaders
│   ├── Models/               → User, Trip, Booking, Payment, Ticket, dll (13 models)
│   ├── Rules/                → SafeImageUpload (binary-level image validation)
│   └── Services/             → BookingService, TicketService, NotificationService, MidtransSignatureService
├── database/
│   ├── migrations/           → 7 migration files
│   └── seeders/              → DatabaseSeeder, UserSeeder, TripSeeder, PromoSeeder
├── resources/views/
│   ├── layouts/              → app.blade.php, admin.blade.php
│   ├── customer/             → home, trips, destinations, bookings, payment, profile, wishlist, reviews, pages
│   ├── admin/                → dashboard, trips, bookings, users, payments, promos, reviews, reports
│   ├── tourleader/           → dashboard, trips, participants
│   ├── auth/                 → login, register, verify, passwords/*
│   ├── emails/               → layout, booking-created, payment-success, trip-reminder
│   ├── errors/               → 404, 403, 419, 500, 503
│   └── pdf/                  → ticket.blade.php
├── routes/
│   ├── web.php               → Semua route dengan throttle middleware
│   └── console.php           → Scheduled commands
├── deploy.sh                 → One-command production deploy script
└── README.md
```

---

## 🛠️ Perintah Berguna

```bash
# Development
php artisan migrate:fresh --seed   # Reset DB + seeder ulang
php artisan queue:work             # Jalankan queue worker (development)
php artisan schedule:run           # Test scheduler manual
php artisan tinker                 # Laravel REPL

# Production
php artisan optimize               # Cache semua (config+route+view)
php artisan optimize:clear         # Clear semua cache
php artisan bookings:cancel-expired  # Test manual command
php artisan bookings:send-reminders  # Test manual reminder

# Monitoring queue
php artisan queue:monitor          # Monitor job queue
php artisan queue:retry all        # Retry semua failed jobs
```

---

> Built with ❤️ Laravel 12 + Bootstrap 5 | Production-ready dengan security hardening lengkap
