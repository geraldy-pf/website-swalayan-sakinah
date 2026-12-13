<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        if (!$this->app->runningInConsole()) {
            $request = request();
            $host = strtolower((string) $request->getHost());
            $forwardedProto = strtolower((string) $request->header('x-forwarded-proto'));
            $forwardedSsl = strtolower((string) $request->header('x-forwarded-ssl'));
            $cfVisitor = (string) $request->header('cf-visitor');

            $isHttps = $request->isSecure()
                || $forwardedProto === 'https'
                || $forwardedSsl === 'on'
                || str_contains($cfVisitor, '"https"');

            if ($isHttps) {
                URL::forceScheme('https');
            }

            if (in_array($host, ['swalayan-sakinah.kesug.com', 'www.swalayan-sakinah.kesug.com'], true)) {
                config(['app.url' => ($isHttps ? 'https://' : 'http://') . $host]);
            }
        }
    }
}
