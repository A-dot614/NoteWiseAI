<?php

namespace App\Providers;

use App\Models\Summary;
use App\Policies\SummaryPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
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
        Gate::policy(Summary::class, SummaryPolicy::class);

        RateLimiter::for('summarize', function (Request $request) {
            return Limit::perMinute(15)
                ->by($request->ip().'|'.($request->user()?->id ?? 'guest'))
                ->response(function () {
                    if (request()->ajax() || request()->wantsJson()) {
                        return response()->json([
                            'message' => 'Too many summarization requests. Please try again shortly.',
                        ], 429);
                    }

                    return back()->withErrors([
                        'text' => 'Too many summarization requests. Please try again shortly.',
                    ]);
                });
        });

        RateLimiter::for('summarize.ai', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->ip().'|'.($request->user()?->id ?? 'guest'))
                ->response(function () {
                    if (request()->ajax() || request()->wantsJson()) {
                        return response()->json([
                            'message' => 'Too many AI summarization requests. Please try again shortly.',
                        ], 429);
                    }

                    return back()->withErrors([
                        'text' => 'Too many AI summarization requests. Please try again shortly.',
                    ]);
                });
        });
    }
}
