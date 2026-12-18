<?php

namespace App\Providers;

use App\Contracts\ServerManagerInterface;
use App\Models\ServerSetting;
use App\Services\Server\MockServerManager;
use App\Services\Server\RemoteApiServerManager;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ServerManagerInterface::class, function () {
            $setting = ServerSetting::current();

            $driver = $setting?->driver ?: config('services.panel.driver', 'mock');

            if ($driver === 'api') {
                $url = $setting?->api_url ?: (string) config('services.panel.url', '');
                $token = $setting?->getPlainApiToken() ?: (string) config('services.panel.token', '');

                return new RemoteApiServerManager($url, $token);
            }

            return new MockServerManager();
        });
    }

    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request): array {
            $email = Str::lower((string) $request->input('email', ''));

            return [
                Limit::perMinute(5)->by($email.'|'.$request->ip()),
                Limit::perMinute(20)->by($request->ip()),
            ];
        });

        RateLimiter::for('register', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('forgot-password', function (Request $request): array {
            $email = Str::lower((string) $request->input('email', ''));

            return [
                Limit::perMinute(5)->by($email.'|'.$request->ip()),
                Limit::perMinute(15)->by($request->ip()),
            ];
        });

        RateLimiter::for('checkout', function (Request $request): Limit {
            $key = $request->user()?->getAuthIdentifier() ?: $request->ip();

            return Limit::perMinute(10)->by((string) $key);
        });

        RateLimiter::for('help', function (Request $request): Limit {
            $key = $request->user()?->getAuthIdentifier() ?: $request->ip();

            return Limit::perMinute(5)->by((string) $key);
        });
    }
}
