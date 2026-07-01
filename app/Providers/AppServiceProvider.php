<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Blade;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind services
        $this->app->singleton(\App\Services\NotificationService::class);
        $this->app->singleton(\App\Services\TicketService::class);
    }

    public function boot(): void
    {
        // Use Bootstrap pagination
        Paginator::useBootstrapFive();

        // Register role middleware alias
        app('router')->aliasMiddleware('role', RoleMiddleware::class);

        // Blade helpers
        Blade::directive('rupiah', function ($expression) {
            return "<?php echo 'Rp' . number_format($expression, 0, ',', '.'); ?>";
        });
    }
}
