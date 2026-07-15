<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('registration', function (Request $request): Limit {
            $email = mb_strtolower(trim((string) $request->input('email')));

            return Limit::perMinute(10)
                ->by('registration:'.$request->ip().':'.$email)
                ->response(fn () => response()->json([
                    'message' => 'Has realizado demasiados intentos de registro. Espera un minuto y vuelve a intentarlo.',
                ], 429));
        });

        RateLimiter::for('checkout', function (Request $request): Limit {
            $identity = $request->user()
                ? 'user:'.$request->user()->getAuthIdentifier()
                : 'ip:'.$request->ip();

            return Limit::perMinute(20)
                ->by('checkout:'.$identity)
                ->response(fn () => response()->json([
                    'message' => 'Has enviado demasiados pedidos de demostración. Espera un minuto y vuelve a intentarlo.',
                ], 429));
        });

        View::composer('layouts.storefront', function ($view): void {
            $navigationCategories = Category::query()
                ->with([
                    'subcategories' => fn ($query) => $query
                        ->where('active', true)
                        ->orderBy('name'),
                ])
                ->where('active', true)
                ->orderBy('name')
                ->get();

            $view->with('navigationCategories', $navigationCategories);
        });
    }
}
