<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with('school', 'Your University');
        });

        Blade::directive('upper', function ($text) {
            return "<?php echo strtoupper($text); ?>";
        });

        Blade::directive('lower', function ($text) {
            return "<?php echo strtolower($text); ?>";
        });
    }
}