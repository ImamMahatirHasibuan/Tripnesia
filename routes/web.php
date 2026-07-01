<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Customer\PageController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\TripController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\WishlistController;
use App\Http\Controllers\Customer\ReviewController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\TripController as AdminTrip;
use App\Http\Controllers\Admin\BookingController as AdminBooking;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\PaymentController as AdminPayment;
use App\Http\Controllers\Admin\PromoController as AdminPromo;
use App\Http\Controllers\Admin\ReviewController as AdminReview;
use App\Http\Controllers\Admin\ReportController as AdminReport;
use App\Http\Controllers\TourLeader\DashboardController as LeaderDashboard;
use App\Http\Controllers\TourLeader\TripController as LeaderTrip;
use App\Http\Controllers\TourLeader\ParticipantController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/blog', [PageController::class, 'blog'])->name('blog.index');
Route::get('/destinasi', [TripController::class, 'destinations'])->name('destinations.index');
Route::get('/destinasi/{destination}', [TripController::class, 'destinationDetail'])->name('destinations.show');
Route::get('/open-trip', [TripController::class, 'index'])->name('trips.index');
Route::get('/trips/{slug}', [TripController::class, 'show'])->name('trips.show');

// Auth Routes — didefinisikan manual (bukan pakai Auth::routes() helper)
// agar middleware throttle bisa dipasang dengan presisi di route yang
// rawan brute force (login, register) tanpa risiko konflik nama route.
Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->middleware('throttle:login');

    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->middleware('throttle:register');

    Route::get('/password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:login')
        ->name('password.email');
    Route::get('/password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Email verification (dibutuhkan oleh MustVerifyEmail pada model User).
// Middleware auth/signed/throttle sudah didefinisikan di VerificationController itu sendiri.
Route::get('/email/verify', function () {
    return view('auth.verify');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', [App\Http\Controllers\Auth\VerificationController::class, 'verify'])
    ->name('verification.verify');

Route::post('/email/resend', [App\Http\Controllers\Auth\VerificationController::class, 'resend'])
    ->name('verification.resend');

// Google OAuth
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');

/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // Bookings
    Route::get('/trips/{trip}/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/trips/{trip}/book', [BookingController::class, 'store'])
        ->middleware('throttle:checkout')
        ->name('bookings.store');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::get('/bookings/{booking}/ticket', [BookingController::class, 'ticket'])->name('bookings.ticket');
    Route::get('/bookings/{booking}/ticket/pdf', [BookingController::class, 'ticketPdf'])->name('bookings.ticket.pdf');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{trip}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Reviews
    Route::get('/trips/{trip}/review', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/trips/{trip}/review', [ReviewController::class, 'store'])->name('reviews.store');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Trip history
    Route::get('/history', [BookingController::class, 'history'])->name('history');
});

/*
|--------------------------------------------------------------------------
| Payment Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::post('/payment/midtrans/token', [PaymentController::class, 'getToken'])
        ->middleware('throttle:checkout')
        ->name('payment.token');
    Route::get('/payment/{booking}/status', [PaymentController::class, 'status'])->name('payment.status');
});

// Midtrans notification (no auth needed, dipanggil server-to-server oleh Midtrans).
// Diproteksi via signature verification di controller + rate limit sebagai lapisan tambahan.
Route::post('/payment/notification', [PaymentController::class, 'notification'])
    ->middleware('throttle:payment-webhook')
    ->name('payment.notification');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Trips
    Route::resource('trips', AdminTrip::class);
    Route::post('/trips/{trip}/toggle-status', [AdminTrip::class, 'toggleStatus'])->name('trips.toggle-status');

    // Departures (nested under trips)
    Route::post('/trips/{trip}/departures', [AdminTrip::class, 'addDeparture'])->name('trips.departures.store');
    Route::delete('/trips/{trip}/departures/{departure}', [AdminTrip::class, 'deleteDeparture'])->name('trips.departures.destroy');

    // Bookings
    Route::get('/bookings', [AdminBooking::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminBooking::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{booking}/status', [AdminBooking::class, 'updateStatus'])->name('bookings.update-status');

    // Users
    Route::resource('users', AdminUser::class);
    Route::put('/users/{user}/role', [AdminUser::class, 'updateRole'])->name('users.update-role');

    // Payments
    Route::get('/payments', [AdminPayment::class, 'index'])->name('payments.index');
    Route::put('/payments/{payment}/verify', [AdminPayment::class, 'verify'])->name('payments.verify');
    Route::put('/payments/{payment}/refund', [AdminPayment::class, 'refund'])->name('payments.refund');

    // Promos
    Route::resource('promos', AdminPromo::class);

    // Reviews
    Route::get('/reviews', [AdminReview::class, 'index'])->name('reviews.index');
    Route::put('/reviews/{review}/approve', [AdminReview::class, 'approve'])->name('reviews.approve');
    Route::delete('/reviews/{review}', [AdminReview::class, 'destroy'])->name('reviews.destroy');

    // Reports
    Route::get('/reports', [AdminReport::class, 'index'])->name('reports.index');
    Route::get('/reports/bookings/pdf', [AdminReport::class, 'bookingsPdf'])->name('reports.bookings.pdf');
    Route::get('/reports/bookings/excel', [AdminReport::class, 'bookingsExcel'])->name('reports.bookings.excel');
    Route::get('/reports/revenue/pdf', [AdminReport::class, 'revenuePdf'])->name('reports.revenue.pdf');
    Route::get('/reports/revenue/excel', [AdminReport::class, 'revenueExcel'])->name('reports.revenue.excel');
});

/*
|--------------------------------------------------------------------------
| Tour Leader Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:tour_leader'])->prefix('tour-leader')->name('tourleader.')->group(function () {
    Route::get('/dashboard', [LeaderDashboard::class, 'index'])->name('dashboard');

    // Trips
    Route::get('/trips', [LeaderTrip::class, 'index'])->name('trips.index');
    Route::get('/trips/{trip}', [LeaderTrip::class, 'show'])->name('trips.show');
    Route::put('/trips/{trip}/status', [LeaderTrip::class, 'updateStatus'])->name('trips.update-status');
    Route::post('/trips/{trip}/documentation', [LeaderTrip::class, 'uploadDoc'])->name('trips.upload-doc');

    // Participants
    Route::get('/trips/{trip}/participants', [ParticipantController::class, 'index'])->name('participants.index');
    Route::put('/participants/{participant}/attendance', [ParticipantController::class, 'updateAttendance'])->name('participants.attendance');
    Route::get('/trips/{trip}/qr-checkin', [ParticipantController::class, 'qrCheckin'])->name('participants.qr-checkin');
    Route::post('/participants/checkin', [ParticipantController::class, 'checkin'])->name('participants.checkin');
});

/*
|--------------------------------------------------------------------------
| API Routes for AJAX
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('api')->name('api.')->group(function () {
    Route::get('/trips/search', [TripController::class, 'search'])->name('trips.search');
    Route::get('/promos/validate', [BookingController::class, 'validatePromo'])
        ->middleware('throttle:promo-check')
        ->name('promos.validate');
    Route::get('/notifications', function () {
        return response()->json(auth()->user()->notifications()->latest()->take(5)->get());
    })->name('notifications');
    Route::put('/notifications/{id}/read', function ($id) {
        auth()->user()->notifications()->find($id)?->update(['is_read' => true]);
        return response()->json(['success' => true]);
    })->name('notifications.read');
});
