<?php

namespace App\Providers;

use App\Models\Pesanan;
use App\Models\User;
use App\Policies\PesananPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::policy(Pesanan::class, PesananPolicy::class);
        Gate::define('kelola-toko', fn (User $user): bool => $user->isAdmin());

        // Pembatasan percobaan login (anti brute force): 5x/menit per kombinasi username + IP.
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(Str::lower((string) ($request->input('username') ?: $request->input('email'))).'|'.$request->ip());
        });

        // Pembatasan umum untuk API per token/IP.
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
