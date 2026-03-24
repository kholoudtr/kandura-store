<?php

namespace App\Providers;

use App\Models\Order;
use App\Observers\OrderObserver;
use Illuminate\Support\Facades\App;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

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
        Paginator::useBootstrapFive();
        $locale = Session::get('locale', 'en'); // fallback en
        App::setLocale($locale);

        Order::observe(OrderObserver::class);

       Gate::before(function ($user, $ability) {
        return $user->hasRole('super_admin') ? true : null;
    });

    // Rate Limits
    //60 request in one minute for every user.
    RateLimiter::for('global', function (\Illuminate\Http\Request $request) {
        return Limit::perMinute(60)->by($request->ip());
    });

    // for login 5 trying in one minute
    RateLimiter::for('login', function (\Illuminate\Http\Request $request) {
        return Limit::perMinute(5)->by($request->ip());
    });

    // 1000 request in one hour for every user
    RateLimiter::for('api', function (\Illuminate\Http\Request $request) {
        return Limit::perHour(1000)->by($request->user()?->id ?: $request->ip());
    });// use in web.php route middleware('throttle:global') && user in api.php :middleware(['throttle:api'])

    }
}
