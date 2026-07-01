<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jalankan setiap 15 menit untuk membatalkan booking pending yang sudah
// melewati batas waktu pembayaran 24 jam dan mengembalikan kuota trip.
Schedule::command('bookings:cancel-expired')
    ->everyFifteenMinutes()
    ->withoutOverlapping()
    ->onOneServer();

// Kirim email reminder H-7 dan H-1 setiap pagi jam 08:00
Schedule::command('bookings:send-reminders')
    ->dailyAt('08:00')
    ->withoutOverlapping()
    ->onOneServer();
