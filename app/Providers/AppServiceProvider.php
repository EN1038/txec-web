<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Login::class,
            \App\Listeners\LogSuccessfulLogin::class,
        );

        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Logout::class,
            \App\Listeners\LogSuccessfulLogout::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        require_once app_path('Helpers/ShortcodeHelper.php');

        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            return $user->hasRole('super_admin') ? true : null;
        });

        // Share $errors with all views (fallback for non-web middleware contexts)
        \Illuminate\Support\Facades\View::share('errors', new \Illuminate\Support\MessageBag);

        \Illuminate\Support\Facades\Blade::directive('readingTime', function ($expression) {
            return "<?php
                \$mins = (int) $expression;
                if (\$mins >= 60) {
                    \$h = floor(\$mins / 60);
                    \$m = \$mins % 60;
                    echo \$h . ' ชั่วโมง ' . (\$m > 0 ? \$m . ' นาที' : '');
                } else {
                    echo \$mins . ' นาที';
                }
            ?>";
        });

        \Illuminate\Support\Facades\Blade::directive('parseShortcodes', function ($expression) {
            return "<?php echo \\App\\Helpers\\ShortcodeHelper::parse($expression); ?>";
        });
    }
}
