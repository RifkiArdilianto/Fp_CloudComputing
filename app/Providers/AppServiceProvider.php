<?php

namespace App\Providers;

use App\Contracts\ServerManagerInterface;
use App\Models\ServerSetting;
use App\Services\Server\MockServerManager;
use App\Services\Server\RemoteApiServerManager;
use Illuminate\Support\ServiceProvider;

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
        //
    }
}
