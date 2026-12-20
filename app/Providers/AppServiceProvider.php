<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // @tsh($amount) prints "TSh 150,000".
        Blade::directive('tsh', fn (string $amount) => "<?php echo 'TSh '.number_format((float) ($amount)); ?>");

        Paginator::defaultSimpleView('partials.pagination');
        Paginator::defaultView('partials.pagination');
    }
}
