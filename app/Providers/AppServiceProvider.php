<?php

namespace App\Providers;

use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Support\Facades\Event;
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
        Event::listen(RequestHandled::class, function (RequestHandled $event): void {
            $response = $event->response;
            if (
                ! $this->app->environment('local')
                || ! $event->request->headers->has('X-Forwarded-Host')
                || ! str_contains((string) $response->headers->get('Content-Type'), 'text/html')
                || $response->headers->has('Content-Length')
            ) {
                return;
            }

            $content = $response->getContent();
            if (is_string($content)) {
                $response->headers->set('Content-Length', (string) strlen($content));
            }
        });
    }
}
