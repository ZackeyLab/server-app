<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\LoginRateLimiter;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(LoginResponse::class, function () {
            return new class implements LoginResponse {
                public function toResponse($request)
                {
                    return redirect()
                        ->intended(config('fortify.home'))
                        ->with('success', 'ログインしました。');
                }
            };
        });
    }

    public function boot(): void
    {
        // ログイン画面
        Fortify::loginView(fn () => view('auth.login'));

        // ログイン試行回数の制限
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(
                app(LoginRateLimiter::class)->throttleKeyFor($request)
            );
        });
    }
}